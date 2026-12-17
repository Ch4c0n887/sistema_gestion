<?php
require_once dirname(__DIR__) . "/models/recoveryModel.php";
require_once dirname(__DIR__) . "/config/APP.php";

class recoveryController extends recoveryModel{

    public function security_questions_controller(): array{
        return self::security_question_catalog();
    }

    public function get_security_questions_controller(string $identifier): ?array{
        $identifier = trim($identifier);
        if($identifier === "" || mb_strlen($identifier, "UTF-8") > 80){
            return null;
        }

        $user = $this->find_security_recovery_model($identifier);
        if(!$user || empty($user["pregunta_1"]) || empty($user["pregunta_2"]) || empty($user["pregunta_3"])){
            return null;
        }

        $catalog = $this->security_questions_controller();
        $allQuestions = [];
        for($slot = 1; $slot <= 3; $slot++){
            $questionId = (int)$user["pregunta_{$slot}"];
            if(!isset($catalog[$questionId])){
                return null;
            }
            $allQuestions[] = [
                "slot" => $slot,
                "id"   => $questionId,
                "text" => $catalog[$questionId]
            ];
        }

        // Selección aleatoria de exactamente 2 preguntas usando random_int
        for($i = count($allQuestions) - 1; $i > 0; $i--){
            $j = random_int(0, $i);
            $tmp = $allQuestions[$i];
            $allQuestions[$i] = $allQuestions[$j];
            $allQuestions[$j] = $tmp;
        }
        $selectedTwo = array_slice($allQuestions, 0, 2);

        return [
            "user_id"   => (int)$user["usuario_id"],
            "questions" => $selectedTwo
        ];
    }

    public function verify_security_answers_controller(int $userId, array $answers, array $expectedSlots = []): array{
        if($userId < 1 || count($expectedSlots) !== 2){
            return ["status" => "danger", "message" => "No se pudo validar la recuperación. Vuelve a solicitar las preguntas."];
        }

        $slotsValidos = [];
        foreach($expectedSlots as $slot){
            $slotInt = (int)$slot;
            if(!in_array($slotInt, [1, 2, 3], true) || in_array($slotInt, $slotsValidos, true)){
                return ["status" => "danger", "message" => "La sesión de preguntas es inválida. Vuelve a iniciar el proceso."];
            }
            $slotsValidos[] = $slotInt;
        }

        $savedAnswers = $this->get_security_answers_model($userId);
        if(!$savedAnswers){
            return ["status" => "danger", "message" => "No hay preguntas de seguridad configuradas para esta cuenta. Contacta al administrador."];
        }

        $answersMatch = true;
        foreach($slotsValidos as $idx => $slot){
            $answer = $answers[$idx + 1] ?? "";
            if(!is_string($answer) || trim($answer) === "" || mb_strlen($answer, "UTF-8") > 100){
                return ["status" => "danger", "message" => "Responde las dos preguntas de seguridad para continuar."];
            }
            $answerHash = $savedAnswers["respuesta_{$slot}_hash"] ?? "";
            $answersMatch = password_verify(self::security_answer_digest($answer), $answerHash) && $answersMatch;
        }

        if(!$answersMatch){
            return ["status" => "danger", "message" => "Las respuestas no coinciden. Verifícalas e inténtalo nuevamente."];
        }

        return ["status" => "success", "message" => "Respuestas verificadas. Ahora establece una contraseña nueva."];
    }

    public function reset_password_with_security_controller(int $userId, string $password, string $confirmation): array{
        if($userId < 1){
            return ["status" => "danger", "message" => "La sesión de recuperación expiró. Vuelve a validar tus preguntas."];
        }

        $validation = $this->validate_new_password($password, $confirmation);
        if($validation !== null){
            return $validation;
        }

        try{
            if(!$this->reset_password_with_security_model($userId, $this->encryption($password))){
                return ["status" => "danger", "message" => "No se pudo actualizar la contraseña. Vuelve a validar tus preguntas."];
            }
            self::registrar_movimiento_model(
                'Recuperación',
                'Restablecer contraseña',
                "Se restableció la contraseña mediante 2 preguntas de seguridad aleatorias (usuario #$userId).",
                (string)$userId,
                [
                    'usuario_id' => $userId,
                    'usuario_username' => 'Usuario #' . $userId,
                    'usuario_nombre' => 'Recuperación por preguntas'
                ]
            );
        }catch(PDOException $exception){
            error_log("Security-question password reset could not access the database.");
            return ["status" => "danger", "message" => "No se pudo actualizar la contraseña en este momento. Inténtalo más tarde."];
        }

        return ["status" => "success", "message" => "Tu contraseña se actualizó correctamente. Ya puedes iniciar sesión."];
    }

    /*== Solicitar enlace de recuperacion ==*/
    public function request_password_reset_controller(string $email): array{
        $email = trim($email);
        if(mb_strlen($email, "UTF-8") > 80 || !filter_var($email, FILTER_VALIDATE_EMAIL)){
            return [
                "status" => "danger",
                "message" => "Ingresa un correo electrónico válido."
            ];
        }

        $mailConfig = $this->get_recovery_mail_config();
        if($mailConfig === null){
            return [
                "status" => "danger",
                "message" => "El servicio de correo de recuperación no está configurado. Contacta al administrador."
            ];
        }

        try{
            $user = $this->find_recovery_user_model($email);
            if($user){
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash("sha256", $token);

                if($this->save_reset_token_model((int)$user["usuario_id"], $tokenHash)){
                    $resetUrl = APP_PUBLIC_URL . "recovery/?token=" . rawurlencode($token);
                    if(!$this->send_recovery_email($user["usuario_email"], $resetUrl, $mailConfig)){
                        $this->delete_reset_token_model((int)$user["usuario_id"], $tokenHash);
                        return [
                            "status" => "danger",
                            "message" => "No se pudo enviar el correo de recuperación. Inténtalo más tarde o contacta al administrador."
                        ];
                    }
                }
            }
        }catch(PDOException $exception){
            error_log("Password recovery request could not access the database.");
            return [
                "status" => "danger",
                "message" => "No se pudo procesar la solicitud en este momento. Inténtalo más tarde."
            ];
        }

        return [
            "status" => "success",
            "message" => "Si existe una cuenta asociada a ese correo, recibirás un enlace para restablecer la contraseña. El enlace vence en 30 minutos."
        ];
    }

    /*== Verificar si el token es valido ==*/
    public function is_valid_reset_token_controller(string $token): bool{
        if(!preg_match("/\\A[a-f0-9]{64}\\z/", $token)){
            return false;
        }

        return $this->is_valid_reset_token_model(hash("sha256", $token));
    }

    /*== Restablecer la contraseña con el token ==*/
    public function reset_password_controller(string $token, string $password, string $confirmation): array{
        if(!preg_match("/\\A[a-f0-9]{64}\\z/", $token)){
            return [
                "status" => "danger",
                "message" => "El enlace de recuperación no es válido o ya venció."
            ];
        }

        $validation = $this->validate_new_password($password, $confirmation);
        if($validation !== null){
            return $validation;
        }

        $tokenHash = hash("sha256", $token);
        try{
            $passwordUpdated = $this->reset_password_model($tokenHash, $this->encryption($password));
        }catch(PDOException $exception){
            error_log("Password recovery reset could not access the database.");
            return [
                "status" => "danger",
                "message" => "No se pudo actualizar la contraseña en este momento. Inténtalo más tarde."
            ];
        }

        if(!$passwordUpdated){
            return [
                "status" => "danger",
                "message" => "El enlace de recuperación no es válido o ya venció."
            ];
        }

        self::registrar_movimiento_model(
            'Recuperación',
            'Restablecer contraseña',
            "Se restableció una contraseña mediante enlace de correo electrónico.",
            null,
            [
                'usuario_id' => null,
                'usuario_username' => 'Recuperación Correo',
                'usuario_nombre' => 'Enlace de recuperación'
            ]
        );

        return [
            "status" => "success",
            "message" => "Tu contraseña se actualizó correctamente. Ya puedes iniciar sesión."
        ];
    }

    private function validate_new_password(string $password, string $confirmation): ?array{
        if(!preg_match("/\\A[a-zA-Z0-9ñÑ$@.-]{7,35}\\z/", $password)){
            return [
                "status" => "danger",
                "message" => "La contraseña debe tener entre 7 y 35 caracteres: letras, números, $, @, punto o guion."
            ];
        }

        if($password !== $confirmation){
            return [
                "status" => "danger",
                "message" => "Las contraseñas no coinciden."
            ];
        }

        return null;
    }

    private function get_recovery_mail_config(): ?array{
        $mailerPath = dirname(__DIR__) . "/vendor/autoload.php";
        $mailConfigPath = dirname(__DIR__) . "/config/MAIL.php";

        if(!is_file($mailerPath) || !is_file($mailConfigPath)){
            error_log("Password recovery dependencies or MAIL.php config not found.");
            return null;
        }

        try{
            $mailConfig = require $mailConfigPath;
        }catch(RuntimeException $exception){
            error_log("Password recovery mail configuration could not be loaded.");
            return null;
        }

        if(!is_array($mailConfig)){
            error_log("Password recovery mail configuration is invalid.");
            return null;
        }

        $encryption = strtolower($mailConfig["encryption"] ?? "");

        if(($mailConfig["host"] ?? "") === ""
            || ($mailConfig["username"] ?? "") === ""
            || ($mailConfig["password"] ?? "") === ""
            || !filter_var($mailConfig["from_email"] ?? "", FILTER_VALIDATE_EMAIL)
            || !in_array($encryption, ["tls", "ssl"], true)
            || ($mailConfig["port"] ?? 0) < 1
            || ($mailConfig["port"] ?? 0) > 65535
        ){
            error_log("Password recovery SMTP is not configured correctly.");
            return null;
        }

        return $mailConfig;
    }

    /*== Envio de correo via PHPMailer SMTP ==*/
    private function send_recovery_email(string $email, string $resetUrl, array $mailConfig): bool{
        require_once dirname(__DIR__) . "/vendor/autoload.php";
        $encryption = strtolower($mailConfig["encryption"]);

        try{
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $mailConfig["host"];
            $mail->SMTPAuth = true;
            $mail->Username = $mailConfig["username"];
            $mail->Password = $mailConfig["password"];
            $mail->SMTPSecure = $encryption === "ssl"
                ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
                : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $mailConfig["port"];
            $mail->Timeout = 15;
            $mail->CharSet = "UTF-8";
            $mail->setFrom($mailConfig["from_email"], $mailConfig["from_name"] ?? "Soporte");
            $mail->addAddress($email);
            $mail->Subject = "Recuperación de contraseña";
            $mail->Body = "Hola,\n\n"
                . "Recibimos una solicitud para restablecer la contraseña de tu cuenta.\n"
                . "Abre este enlace antes de 30 minutos para elegir una nueva contraseña:\n\n"
                . $resetUrl . "\n\n"
                . "Si no solicitaste este cambio, puedes ignorar este mensaje.";
            $mail->send();
            return true;
        }catch(\PHPMailer\PHPMailer\Exception $exception){
            error_log("Password recovery email could not be sent through SMTP.");
            return false;
        }
    }
}