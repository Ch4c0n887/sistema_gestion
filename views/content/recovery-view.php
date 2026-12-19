<?php
require_once "./config/APP.php";
require_once "./controllers/recoveryController.php";

$clearSecurityRecoverySession = function () {
    unset(
        $_SESSION["recovery_security_user"],
        $_SESSION["recovery_security_identity"],
        $_SESSION["recovery_security_questions"],
        $_SESSION["recovery_security_attempts"],
        $_SESSION["recovery_security_verified_user"],
        $_SESSION["recovery_security_verified_at"]
    );
};

if(isset($_GET["reset-security"]) && $_GET["reset-security"] === "1"){
    $clearSecurityRecoverySession();
}
if(isset($_SESSION["recovery_security_verified_at"])
    && (int)$_SESSION["recovery_security_verified_at"] < time() - 600){
    $clearSecurityRecoverySession();
}
if(!isset($_SESSION["recovery_csrf"]) || !is_string($_SESSION["recovery_csrf"])){
    $_SESSION["recovery_csrf"] = bin2hex(random_bytes(32));
}

$recovery = new recoveryController();
$feedback = null;
$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";
$actionInput = $_POST["recovery_action"] ?? "";
$action = $requestMethod === "POST" && is_string($actionInput) ? $actionInput : "";
$resetTokenInput = $_GET["token"] ?? $_POST["reset_token"] ?? "";
$resetToken = is_string($resetTokenInput) ? $resetTokenInput : "";
$resetMode = $resetToken !== "";
$securityRecovery = false;
$securityQuestions = [];
$securityResetComplete = false;
$selectedRecoveryMethod = "email";

if($requestMethod === "POST"){
    $csrfTokenInput = $_POST["csrf_token"] ?? "";
    $csrfToken = is_string($csrfTokenInput) ? $csrfTokenInput : "";
    if(!hash_equals($_SESSION["recovery_csrf"], $csrfToken)){
        $feedback = [
            "status" => "danger",
            "message" => "La solicitud expiró. Recarga la página e inténtalo nuevamente."
        ];
    }elseif($action === "request"){
        $selectedRecoveryMethod = "email";
        $clearSecurityRecoverySession();
        $emailInput = $_POST["recovery_email"] ?? "";
        $feedback = $recovery->request_password_reset_controller(
            is_string($emailInput) ? $emailInput : ""
        );
    }elseif($action === "reset"){
        $passwordInput = $_POST["new_password"] ?? "";
        $confirmationInput = $_POST["confirm_password"] ?? "";
        $feedback = $recovery->reset_password_controller(
            $resetToken,
            is_string($passwordInput) ? $passwordInput : "",
            is_string($confirmationInput) ? $confirmationInput : ""
        );
        if(($feedback["status"] ?? "") === "success"){
            $clearSecurityRecoverySession();
        }
    }elseif($action === "security_lookup"){
        $selectedRecoveryMethod = "questions";
        $clearSecurityRecoverySession();
        $identityInput = $_POST["recovery_identity"] ?? "";
        $identity = is_string($identityInput) ? $identityInput : "";
        $recoveryData = $recovery->get_security_questions_controller($identity);
        if($recoveryData && count($recoveryData["questions"]) === 2){
            $_SESSION["recovery_security_user"] = $recoveryData["user_id"];
            $_SESSION["recovery_security_identity"] = $identity;
            $_SESSION["recovery_security_questions"] = $recoveryData["questions"];
            $_SESSION["recovery_security_attempts"] = 0;
            $securityQuestions = $recoveryData["questions"];
        }else{
            $feedback = [
                "status" => "info",
                "message" => "No se pudo mostrar la recuperación. Verifica los datos o contacta al administrador."
            ];
        }
    }elseif($action === "security_verify"){
        $selectedRecoveryMethod = "questions";
        $userId = (int)($_SESSION["recovery_security_user"] ?? 0);
        $storedQuestions = is_array($_SESSION["recovery_security_questions"] ?? null)
            ? $_SESSION["recovery_security_questions"]
            : [];
        $intentosPrevios = (int)($_SESSION["recovery_security_attempts"] ?? 0);

        if($userId < 1 || count($storedQuestions) !== 2 || $intentosPrevios >= 4){
            $clearSecurityRecoverySession();
            $securityQuestions = [];
            $feedback = [
                "status" => "danger",
                "message" => "Superaste el límite de 4 intentos fallidos o la sesión expiró. Vuelve a buscar tu cuenta para generar nuevas preguntas."
            ];
        }else{
            $expectedSlots = array_map(function ($q) {
                return (int)($q["slot"] ?? 0);
            }, $storedQuestions);

            $answers = [];
            for($index = 1; $index <= 2; $index++){
                $answerInput = $_POST["security_answer_{$index}"] ?? "";
                $answers[$index] = is_string($answerInput) ? $answerInput : "";
            }

            $feedback = $recovery->verify_security_answers_controller($userId, $answers, $expectedSlots);
            if(($feedback["status"] ?? "") === "success"){
                $_SESSION["recovery_security_attempts"] = 0;
                $_SESSION["recovery_security_verified_user"] = $userId;
                $_SESSION["recovery_security_verified_at"] = time();
            }else{
                $intentosActuales = $intentosPrevios + 1;
                $_SESSION["recovery_security_attempts"] = $intentosActuales;
                if($intentosActuales >= 4){
                    $clearSecurityRecoverySession();
                    $securityQuestions = [];
                    $feedback = [
                        "status" => "danger",
                        "message" => "Alcanzaste el máximo de 4 intentos fallidos. Por seguridad, vuelve a solicitar nuevas preguntas."
                    ];
                }else{
                    $restantes = 4 - $intentosActuales;
                    $feedback["message"] = rtrim((string)$feedback["message"], ".") . ". Te quedan {$restantes} intento(s).";
                    $securityQuestions = $storedQuestions;
                }
            }
        }
    }elseif($action === "security_reset"){
        $selectedRecoveryMethod = "questions";
        $verifiedUserId = (int)($_SESSION["recovery_security_verified_user"] ?? 0);
        $verifiedAt = (int)($_SESSION["recovery_security_verified_at"] ?? 0);
        if($verifiedUserId < 1 || $verifiedAt < time() - 600){
            $clearSecurityRecoverySession();
            $feedback = [
                "status" => "danger",
                "message" => "La verificación expiró. Vuelve a responder las preguntas de seguridad."
            ];
        }else{
            $passwordInput = $_POST["new_password"] ?? "";
            $confirmationInput = $_POST["confirm_password"] ?? "";
            $feedback = $recovery->reset_password_with_security_controller(
                $verifiedUserId,
                is_string($passwordInput) ? $passwordInput : "",
                is_string($confirmationInput) ? $confirmationInput : ""
            );
            if(($feedback["status"] ?? "") === "success"){
                $clearSecurityRecoverySession();
                $securityResetComplete = true;
            }
        }
    }else{
        $clearSecurityRecoverySession();
        $feedback = [
            "status" => "danger",
            "message" => "No se pudo procesar la solicitud."
        ];
    }
}

$securityRecoveryUser = (int)($_SESSION["recovery_security_user"] ?? 0);
$verifiedSecurityUser = (int)($_SESSION["recovery_security_verified_user"] ?? 0);
$verifiedSecurityAt = (int)($_SESSION["recovery_security_verified_at"] ?? 0);
$securityResetAuthorized = $securityRecoveryUser > 0
    && $verifiedSecurityUser === $securityRecoveryUser
    && $verifiedSecurityAt >= time() - 600;

if($securityRecoveryUser > 0 && $securityQuestions === [] && !$securityResetComplete){
    if(is_array($_SESSION["recovery_security_questions"] ?? null) && count($_SESSION["recovery_security_questions"]) === 2){
        $securityQuestions = $_SESSION["recovery_security_questions"];
    }else{
        $identityForQuestions = $_SESSION["recovery_security_identity"] ?? "";
        if(is_string($identityForQuestions) && $identityForQuestions !== ""){
            $recoveryData = $recovery->get_security_questions_controller($identityForQuestions);
            if($recoveryData && count($recoveryData["questions"]) === 2){
                $_SESSION["recovery_security_questions"] = $recoveryData["questions"];
                $securityQuestions = $recoveryData["questions"];
            }
        }
    }
}

$securityRecovery = $securityRecoveryUser > 0 && count($securityQuestions) === 2 && !$securityResetAuthorized;
$resetTokenValid = $resetMode && $recovery->is_valid_reset_token_controller($resetToken);
$selectedRecoveryMethod = $selectedRecoveryMethod === "questions"
    || $securityRecovery
    || $securityResetAuthorized
    ? "questions"
    : $selectedRecoveryMethod;
?>
<div class="container-scroller">
  <div class="container-fluid page-body-wrapper full-page-wrapper">
    <div class="content-wrapper d-flex align-items-center auth" style="background-color: #F7F1E1;">
      <div class="row flex-grow">
        <div class="col-lg-4 col-md-6 col-sm-8 mx-auto">
          <div class="auth-form-light text-left p-4 p-sm-5 shadow-sm" style="background-color: #FAF1E2; border: 1px solid #E6DEC8; border-radius: 10px;">
            <div class="text-center mb-3">
              <a class="brand-logo" href="<?php echo APP_URL; ?>login/">
                <img src="<?php echo APP_URL; ?>views/assets/images/brand_icons/1000780653.jpg" alt="Logo">
              </a>
            </div>

            <?php if($feedback !== null): ?>
              <div class="alert alert-<?php echo htmlspecialchars($feedback["status"], ENT_QUOTES, "UTF-8"); ?> small" role="status" aria-live="polite">
                <?php echo htmlspecialchars($feedback["message"], ENT_QUOTES, "UTF-8"); ?>
              </div>
            <?php endif; ?>

            <?php if($securityResetComplete && !$resetMode): ?>
              <h4 class="text-center font-weight-bold text-dark mb-1">Contraseña actualizada</h4>
              <h6 class="font-weight-normal text-muted text-center mb-4"><?php echo htmlspecialchars($feedback["message"] ?? "La contraseña se actualizó correctamente.", ENT_QUOTES, "UTF-8"); ?></h6>
              <a class="btn btn-primary w-100" href="<?php echo APP_URL; ?>login/">
                <i class="mdi mdi-login mr-1" aria-hidden="true"></i> Volver al inicio de sesión
              </a>

            <?php elseif($resetMode): ?>
              <?php if($feedback !== null && $action === "reset" && $feedback["status"] === "success"): ?>
                <h4 class="text-center font-weight-bold text-dark mb-1">Contraseña actualizada</h4>
                <h6 class="font-weight-normal text-muted text-center mb-4">Ya puedes ingresar con tu nueva contraseña.</h6>
                <a class="btn btn-primary w-100" href="<?php echo APP_URL; ?>login/">
                  <i class="mdi mdi-login mr-1" aria-hidden="true"></i> Volver al inicio de sesión
                </a>

              <?php elseif($resetTokenValid): ?>
                <h4 class="text-center font-weight-bold text-dark mb-1">Crear nueva contraseña</h4>
                <h6 class="font-weight-normal text-muted text-center mb-4">Elige una contraseña de entre 7 y 35 caracteres.</h6>
                <form class="pt-2" action="<?php echo APP_URL; ?>recovery/?token=<?php echo rawurlencode($resetToken); ?>" method="POST" autocomplete="off">
                  <input type="hidden" name="recovery_action" value="reset">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["recovery_csrf"], ENT_QUOTES, "UTF-8"); ?>">
                  <input type="hidden" name="reset_token" value="<?php echo htmlspecialchars($resetToken, ENT_QUOTES, "UTF-8"); ?>">

                  <div class="form-group mb-3">
                    <label class="text-dark font-weight-bold" for="newPassword">Nueva contraseña</label>
                    <input
                      type="password"
                      class="form-control form-control-lg"
                      id="newPassword"
                      name="new_password"
                      placeholder="Mínimo 7 caracteres"
                      minlength="7"
                      maxlength="35"
                      pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                      autocomplete="new-password"
                      style="background-color: #F9F3E3; border: 1px solid #DFD6BE;"
                      required
                    >
                  </div>

                  <div class="form-group mb-4">
                    <label class="text-dark font-weight-bold" for="confirmPassword">Confirmar nueva contraseña</label>
                    <input
                      type="password"
                      class="form-control form-control-lg"
                      id="confirmPassword"
                      name="confirm_password"
                      placeholder="Repite la nueva contraseña"
                      minlength="7"
                      maxlength="35"
                      pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                      autocomplete="new-password"
                      style="background-color: #F9F3E3; border: 1px solid #DFD6BE;"
                      required
                    >
                  </div>

                  <div class="mt-3">
                    <button class="btn btn-primary w-100" type="submit">
                      <i class="mdi mdi-content-save mr-1" aria-hidden="true"></i> Guardar contraseña
                    </button>
                  </div>
                </form>

              <?php else: ?>
                <h4 class="text-center font-weight-bold text-dark mb-1">Enlace no válido o vencido</h4>
                <h6 class="font-weight-normal text-muted text-center mb-4">Solicita un nuevo enlace para recuperar el acceso a tu cuenta.</h6>
                <a class="btn btn-primary w-100" href="<?php echo APP_URL; ?>recovery/">
                  <i class="mdi mdi-refresh mr-1" aria-hidden="true"></i> Solicitar otro enlace
                </a>
              <?php endif; ?>

            <?php else: ?>
              <h4 class="text-center font-weight-bold text-dark mb-1">Recuperar acceso</h4>
              <h6 class="font-weight-normal text-muted text-center mb-4">Elige cómo quieres restablecer tu contraseña.</h6>

              <details class="mb-3" <?php echo $selectedRecoveryMethod === "email" ? "open" : ""; ?>>
                <summary class="font-weight-bold text-dark py-2">Restablecer por correo electrónico</summary>
                <p class="small text-muted mt-2">Te enviaremos un enlace de un solo uso para crear una contraseña nueva.</p>
                <form class="pt-2" action="<?php echo APP_URL; ?>recovery/" method="POST" autocomplete="off">
                  <input type="hidden" name="recovery_action" value="request">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["recovery_csrf"], ENT_QUOTES, "UTF-8"); ?>">
                  <div class="form-group mb-4">
                    <label class="text-dark font-weight-bold" for="recoveryEmail">Correo electrónico asociado a la cuenta</label>
                    <input type="email" class="form-control form-control-lg" id="recoveryEmail" name="recovery_email"
                      placeholder="usuario@correo.com" maxlength="80" autocomplete="email"
                      style="background-color: #F9F3E3; border: 1px solid #DFD6BE;" required>
                  </div>
                  <button class="btn btn-primary w-100" type="submit">
                    <i class="mdi mdi-email-outline mr-1" aria-hidden="true"></i> Enviar enlace de recuperación
                  </button>
                </form>
              </details>

              <details class="mb-3" <?php echo $selectedRecoveryMethod === "questions" ? "open" : ""; ?>>
                <summary class="font-weight-bold text-dark py-2">Restablecer con preguntas de seguridad</summary>
                <p class="small text-muted mt-2">Confirma tu identidad respondiendo dos preguntas seleccionadas aleatoriamente de tu cuenta.</p>
                <?php if($securityResetAuthorized): ?>
                  <form class="pt-2" action="<?php echo APP_URL; ?>recovery/" method="POST" autocomplete="off">
                    <input type="hidden" name="recovery_action" value="security_reset">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["recovery_csrf"], ENT_QUOTES, "UTF-8"); ?>">
                    <div class="form-group mb-3">
                      <label class="text-dark font-weight-bold" for="securityNewPassword">Nueva contraseña</label>
                      <input type="password" class="form-control form-control-lg" id="securityNewPassword" name="new_password"
                        placeholder="Mínimo 7 caracteres" minlength="7" maxlength="35" pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                        autocomplete="new-password" style="background-color: #F9F3E3; border: 1px solid #DFD6BE;" required>
                    </div>
                    <div class="form-group mb-4">
                      <label class="text-dark font-weight-bold" for="securityConfirmPassword">Confirmar nueva contraseña</label>
                      <input type="password" class="form-control form-control-lg" id="securityConfirmPassword" name="confirm_password"
                        placeholder="Repite la nueva contraseña" minlength="7" maxlength="35" pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                        autocomplete="new-password" style="background-color: #F9F3E3; border: 1px solid #DFD6BE;" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">
                      <i class="mdi mdi-content-save mr-1" aria-hidden="true"></i> Guardar nueva contraseña
                    </button>
                  </form>
                  <a class="d-block text-center small mt-3" href="<?php echo APP_URL; ?>recovery/?reset-security=1">Empezar de nuevo</a>
                <?php elseif($securityRecovery): ?>
                  <form class="pt-2 mb-3" action="<?php echo APP_URL; ?>recovery/" method="POST" autocomplete="off">
                    <input type="hidden" name="recovery_action" value="security_verify">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["recovery_csrf"], ENT_QUOTES, "UTF-8"); ?>">
                    <?php foreach($securityQuestions as $index => $question): ?>
                      <?php $answerIndex = $index + 1; ?>
                      <div class="form-group mb-3">
                        <label class="text-dark font-weight-bold" for="securityAnswer<?php echo $answerIndex; ?>">
                          <?php echo $answerIndex . '. ' . htmlspecialchars($question["text"], ENT_QUOTES, "UTF-8"); ?>
                        </label>
                        <input type="text" class="form-control form-control-lg" id="securityAnswer<?php echo $answerIndex; ?>"
                          name="security_answer_<?php echo $answerIndex; ?>" maxlength="100" autocomplete="off" required
                          style="background-color: #F9F3E3; border: 1px solid #DFD6BE;">
                      </div>
                    <?php endforeach; ?>
                    <button class="btn btn-primary w-100" type="submit">
                      <i class="mdi mdi-shield-check-outline mr-1" aria-hidden="true"></i> Verificar respuestas
                    </button>
                  </form>
                  <a class="d-block text-center small" href="<?php echo APP_URL; ?>recovery/?reset-security=1">Usar otra cuenta</a>
                <?php else: ?>
                  <form class="pt-2 mb-3" action="<?php echo APP_URL; ?>recovery/" method="POST" autocomplete="off">
                    <input type="hidden" name="recovery_action" value="security_lookup">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["recovery_csrf"], ENT_QUOTES, "UTF-8"); ?>">
                    <div class="form-group mb-3">
                      <label class="text-dark font-weight-bold" for="recoveryIdentity">Nombre de usuario o correo</label>
                      <input type="text" class="form-control form-control-lg" id="recoveryIdentity" name="recovery_identity"
                        placeholder="Nombre de usuario o correo" maxlength="80" autocomplete="username"
                        style="background-color: #F9F3E3; border: 1px solid #DFD6BE;" required>
                    </div>
                    <button class="btn btn-outline-primary w-100" type="submit">
                      <i class="mdi mdi-help-circle-outline mr-1" aria-hidden="true"></i> Mostrar 2 preguntas de seguridad
                    </button>
                  </form>
                <?php endif; ?>
              </details>
            <?php endif; ?>

            <div class="text-center mt-4 pt-2 border-top" style="border-color: #E6DEC8 !important;">
              <a href="<?php echo APP_URL; ?>login/" class="text-dark font-weight-bold small">
                <i class="mdi mdi-arrow-left mr-1" aria-hidden="true"></i> Volver al inicio de sesión
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>