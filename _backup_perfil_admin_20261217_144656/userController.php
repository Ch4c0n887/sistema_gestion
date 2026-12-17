<?php
    if(isset($peticionAjax) && $peticionAjax){
        if(file_exists("../model/userModel.php")){
            require_once "../model/userModel.php";
        }else{
            require_once "../models/userModel.php";
        }
    }else{
        if(file_exists("./model/userModel.php")){
            require_once "./model/userModel.php";
        }else{
            require_once "./models/userModel.php";
        }
    }

    class userController extends userModel {

        private function user_alert($alert, $title, $text, $type){
            if(ob_get_length()){
                ob_clean();
            }
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                "Alerta" => $alert,
                "Titulo" => $title,
                "Texto" => $text,
                "Tipo" => $type
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        /*== Controlador para obtener los roles activos ==*/
        public function obtener_roles_controller(){
            return $this->obtener_roles_model()->fetchAll(PDO::FETCH_ASSOC);
        }

        public function obtener_preguntas_seguridad_controller(){
            return self::security_question_catalog();
        }

        public function obtener_historial_movimientos_controller($limite = 500){
            if(function_exists('app_require_history_access')){
                app_require_history_access(false);
            }
            try {
                return $this->list_history_model($limite)->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable $e) {
                return [];
            }
        }

        private function preparar_preguntas_seguridad($suffix, $required){
            $questions = [];
            $selectedIds = [];
            $inputs = [];
            $hasAnyValue = false;
            for($index = 1; $index <= 3; $index++){
                $questionInput = $_POST["Pregunta{$index}_{$suffix}"] ?? "";
                $answerInput = $_POST["Respuesta{$index}_{$suffix}"] ?? "";
                $questionId = filter_var($questionInput, FILTER_VALIDATE_INT);
                $answer = is_string($answerInput) ? trim($answerInput) : "";
                if($questionInput !== "" || $answer !== ""){
                    $hasAnyValue = true;
                }
                $inputs[$index] = ["question_id" => $questionId, "answer" => $answer];
            }

            if(!$required && !$hasAnyValue){
                return null;
            }

            $questionCatalog = $this->obtener_preguntas_seguridad_controller();
            for($index = 1; $index <= 3; $index++){
                $questionId = $inputs[$index]["question_id"];
                $answer = $inputs[$index]["answer"];
                if($questionId === false || $questionId < 1 || $answer === "" || mb_strlen($answer, "UTF-8") > 100){
                    $this->user_alert("simple", "Preguntas incompletas", "Selecciona tres preguntas distintas y responde cada una con hasta 100 caracteres.", "warning");
                }
                if(!isset($questionCatalog[$questionId])){
                    $this->user_alert("simple", "Pregunta inválida", "Selecciona una pregunta disponible en la lista.", "warning");
                }
                $selectedIds[] = $questionId;
                $answerHash = password_hash(self::security_answer_digest($answer), PASSWORD_DEFAULT);
                if($answerHash === false){
                    throw new RuntimeException("No se pudieron proteger las respuestas de seguridad.");
                }
                $questions["pregunta_{$index}"] = $questionId;
                $questions["respuesta_{$index}_hash"] = $answerHash;
            }

            if(count(array_unique($selectedIds)) !== 3){
                $this->user_alert("simple", "Preguntas repetidas", "Debes elegir tres preguntas de seguridad diferentes.", "warning");
            }
            return $questions;
        }

        /*== Controlador para agregar un usuario ==*/
        public function add_user_controller(){
            if(function_exists('app_require_administrator')){
                app_require_administrator(true);
            }

            $nombre = $this->clean_string($_POST['Nombres_reg'] ?? '');
            $apellido = $this->clean_string($_POST['Apellidos_reg'] ?? '');
            $email = $this->clean_string($_POST['Email_reg'] ?? '');
            $telefono = $this->clean_string($_POST['Telefono_reg'] ?? '');
            $rol = $this->clean_string($_POST['Rol_reg'] ?? '');
            $username = $this->clean_string($_POST['Username_reg'] ?? '');
            $password = $this->clean_string($_POST['Password_reg'] ?? '');
            $password2 = $this->clean_string($_POST['Password_confirm_reg'] ?? '');

            if($nombre == "" || $apellido == "" || $email == "" || $telefono == "" || $rol == "" || $username == "" || $password == "" || $password2 == ""){
                $this->user_alert("simple", "Ocurrió un error inesperado", "No has llenado todos los campos que son obligatorios", "error");
            }

            if($this->verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,30}", $nombre)){
                $this->user_alert("simple", "Ocurrió un error inesperado", "El Campo Nombre solo permite letras (entre 3 y 30 caracteres)", "error");
            }

            if($this->verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,30}", $apellido)){
                $this->user_alert("simple", "Ocurrió un error inesperado", "El Campo Apellido solo permite letras (entre 3 y 30 caracteres)", "error");
            }

            if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 30){
                $this->user_alert("simple", "Ocurrió un error inesperado", "Ha ingresado un correo no válido (máximo 30 caracteres)", "error");
            }

            if($this->verificar_datos("[0-9+]{7,15}", $telefono)){
                $this->user_alert("simple", "Ocurrió un error inesperado", "El Campo Teléfono debe tener entre 7 y 15 dígitos numéricos", "error");
            }

            $rol_id = filter_var($rol, FILTER_VALIDATE_INT);
            if($rol_id === false || $this->active_role_model($rol_id)->rowCount() !== 1){
                $this->user_alert("simple", "Ocurrió un error inesperado", "Seleccione un rol de usuario válido y activo", "error");
            }

            if($this->verificar_datos("[a-zA-Z0-9]{1,35}", $username)){
                $this->user_alert("simple", "Ocurrió un error inesperado", "El Campo Usuario solo permite letras y números (1 a 35 caracteres)", "error");
            }

            if($this->user_exists_model($email, $username, 0)->rowCount() > 0){
                $this->user_alert("simple", "Usuario duplicado", "El correo electrónico o el nombre de usuario ya se encuentra registrado en el sistema", "error");
            }

            if($this->verificar_datos("[a-zA-Z0-9ñÑ$@.-]{7,35}", $password) || $this->verificar_datos("[a-zA-Z0-9ñÑ$@.-]{7,35}", $password2)){
                $this->user_alert("simple", "Ocurrió un error inesperado", "Las contraseñas deben tener entre 7 y 35 caracteres válidos", "error");
            }

            if($password !== $password2){
                $this->user_alert("simple", "Ocurrió un error inesperado", "Las contraseñas no coinciden", "error");
            }

            $securityQuestions = $this->preparar_preguntas_seguridad("reg", true);
            $passwordHash = $this->encryption($password);
            $estatus = 1;
            $data = [
                "Nombre" => $nombre,
                "Apellido" => $apellido,
                "Email" => $email,
                "Telefono" => $telefono,
                "Rol" => $rol_id,
                "Username" => $username,
                "Password" => $passwordHash,
                "Estatus" => $estatus,
                "SecurityQuestions" => $securityQuestions
            ];

            $resultado = $this->add_user_model($data);

            if($resultado['stmt']->rowCount() == 1){
                $rolNombre = (string)($this->role_description_model($rol_id) ?: $rol_id);
                self::registrar_movimiento_model(
                    'Usuarios',
                    'Registrar',
                    "Se creó el usuario '$username' ($nombre $apellido) con rol $rolNombre.",
                    (string)$resultado['id']
                );
                $this->user_alert("limpiar", "Usuario registrado", "El usuario se ha registrado con éxito", "success");
            }else{
                $this->user_alert("simple", "Ocurrió un error inesperado", "No se ha podido registrar el usuario", "error");
            }
        }

        private function render_users_rows($usuarios, $modo = 'activos'){
            if(!$usuarios){
                $textoVacio = $modo === 'inactivos'
                    ? 'No hay usuarios inactivos en este momento.'
                    : 'No hay usuarios activos registrados.';
                return '<tr><td colspan="6" class="text-center text-muted py-4">' . $textoVacio . '</td></tr>';
            }

            $tabla = '';
            $appUrl = defined('APP_URL') ? APP_URL : '';
            $usuarioActual = (int)($_SESSION['id_ea'] ?? 0);

            foreach($usuarios as $usuario){
                $id = (int)$usuario['usuario_id'];
                $activo = (int)$usuario['usuario_estatus'] === 1;
                $bloqueado = (int)($usuario['usuario_bloqueado'] ?? 0) === 1;
                $estado = $activo ? 'Activo' : 'Inactivo';
                $badge = $activo ? 'bg-success' : 'bg-secondary';
                $badgeBloqueo = $bloqueado
                    ? '<small class="badge bg-danger text-white d-block mt-1">Bloqueado - Recovery</small>'
                    : '';
                $datos = htmlspecialchars(
                    json_encode($usuario, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT),
                    ENT_QUOTES,
                    'UTF-8'
                );
                $idEsc = htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8');
                $protectedUser = $id === 1 || $id === $usuarioActual;
                $nuevoEstatus = $activo ? 0 : 1;
                $btnEstadoClass = $activo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                $btnEstadoIcon = $activo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';
                $btnEstadoTitle = $activo ? 'Deshabilitar usuario' : 'Habilitar usuario';

                $btnEditar = '';
                if($modo === 'activos'){
                    $btnEditar = '
                            <button type="button" class="btn btn-accion-editar"
                                    data-usuario="' . $datos . '" data-toggle="modal" data-target="#ModalModificarUsuario"
                                    onclick="cargarDatosUpdateUsuario(this)" title="Modificar" aria-label="Modificar usuario">
                                <i class="mdi mdi-pencil"></i>
                            </button>';
                }

                $tabla .= '
                <tr>
                    <td><span class="badge badge-light border text-dark font-weight-bold">' . htmlspecialchars($usuario['usuario_username'], ENT_QUOTES, 'UTF-8') . '</span></td>
                    <td>
                        <span class="font-weight-bold text-dark">' . htmlspecialchars($usuario['usuario_nombre'] . ' ' . $usuario['usuario_apellido'], ENT_QUOTES, 'UTF-8') . '</span>
                        <small class="d-block text-muted">' . htmlspecialchars($usuario['usuario_email'], ENT_QUOTES, 'UTF-8') . '</small>
                    </td>
                    <td>' . htmlspecialchars($usuario['usuario_telefono'] ?? '—', ENT_QUOTES, 'UTF-8') . '</td>
                    <td>' . htmlspecialchars($usuario['rol_descripcion'] ?? 'Sin rol', ENT_QUOTES, 'UTF-8') . '</td>
                    <td class="text-center"><span class="badge ' . $badge . ' text-white px-2 py-1">' . $estado . '</span>' . $badgeBloqueo . '</td>
                    <td class="text-center">
                        <div class="acciones-grupo">
                            <button type="button" class="btn btn-accion-ver"
                                    data-usuario="' . $datos . '" data-toggle="modal" data-target="#ModalConsultaUsuario"
                                    onclick="cargarDatosConsultaUsuario(this)" title="Visualizar" aria-label="Visualizar usuario">
                                <i class="mdi mdi-eye"></i>
                            </button>' . $btnEditar . '
                            <form class="FormularioAjax d-inline" action="' . $appUrl . 'router/requestUser.php" method="POST" data-form="update">
                                <input type="hidden" name="actualizarEstatusUsuario" value="1">
                                <input type="hidden" name="usuario_id" value="' . $idEsc . '">
                                <input type="hidden" name="usuario_estatus" value="' . $nuevoEstatus . '">
                                <button type="submit" class="btn btn-accion-estado ' . $btnEstadoClass . '" title="' . $btnEstadoTitle . '" aria-label="' . $btnEstadoTitle . '"' . ($protectedUser ? ' disabled' : '') . '>
                                    <i class="mdi ' . $btnEstadoIcon . '"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>';
            }

            return $tabla;
        }

        public function list_users_controller(){
            if(function_exists('app_require_administrator')){
                app_require_administrator(true);
            }
            $usuarios = $this->list_users_model()->fetchAll(PDO::FETCH_ASSOC);
            return $this->render_users_rows($usuarios, 'activos');
        }

        public function list_inactive_users_controller(){
            if(function_exists('app_require_administrator')){
                app_require_administrator(true);
            }
            $usuarios = $this->list_inactive_users_model()->fetchAll(PDO::FETCH_ASSOC);
            return $this->render_users_rows($usuarios, 'inactivos');
        }

        public function obtener_metricas_usuarios_controller(){
            $metricas = $this->user_metrics_model()->fetch(PDO::FETCH_ASSOC);
            return [
                'total' => (int)($metricas['total'] ?? 0),
                'activos' => (int)($metricas['activos'] ?? 0),
                'inactivos' => (int)($metricas['inactivos'] ?? 0),
                'roles' => (int)($metricas['roles'] ?? 0)
            ];
        }

        public function get_user_controller($id){
            return $this->get_user_model($id)->fetch(PDO::FETCH_ASSOC);
        }

        public function get_profile_controller(){
            return $this->get_user_controller((int)($_SESSION['id_ea'] ?? 0));
        }

        public function update_profile_controller(){
            $id = (int)($_SESSION['id_ea'] ?? 0);
            $nombre = $this->clean_string($_POST['Nombres_reg'] ?? '');
            $apellido = $this->clean_string($_POST['Apellidos_reg'] ?? '');
            $email = $this->clean_string($_POST['Email_reg'] ?? '');
            $telefono = $this->clean_string($_POST['Telefono_reg'] ?? '');
            $username = $this->clean_string($_POST['Username_reg'] ?? '');

            if($id < 1 || $nombre == "" || $apellido == "" || $email == "" || $telefono == "" || $username == ""){
                $this->user_alert("simple", "Datos incompletos", "Completa todos los campos obligatorios.", "error");
            }

            if($this->verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,30}", $nombre) || $this->verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,30}", $apellido)){
                $this->user_alert("simple", "Datos inválidos", "El nombre y el apellido deben tener entre 3 y 30 caracteres.", "error");
            }

            if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 30){
                $this->user_alert("simple", "Correo inválido", "Ingresa un correo electrónico válido de hasta 30 caracteres.", "error");
            }

            if($this->verificar_datos("[0-9+]{7,15}", $telefono) || $this->verificar_datos("[a-zA-Z0-9]{1,35}", $username)){
                $this->user_alert("simple", "Datos inválidos", "Verifica el formato del teléfono y del nombre de usuario.", "error");
            }

            if(!$this->get_user_model($id)->fetch(PDO::FETCH_ASSOC)){
                $this->user_alert("simple", "Cuenta no encontrada", "No se encontró la cuenta asociada a esta sesión.", "error");
            }

            if($this->user_exists_model($email, $username, $id)->rowCount() > 0){
                $this->user_alert("simple", "Datos ya registrados", "El correo o nombre de usuario ya pertenece a otra cuenta.", "error");
            }

            $updated = $this->update_profile_model([
                "ID" => $id,
                "Nombre" => $nombre,
                "Apellido" => $apellido,
                "Email" => $email,
                "Telefono" => $telefono,
                "Username" => $username
            ]);

            if($updated){
                $_SESSION['usuario_ea'] = $username;
                $_SESSION['nombre_ea'] = $nombre." ".$apellido;
                self::registrar_movimiento_model('Perfil', 'Actualizar perfil', "Actualizó sus datos personales ($username).", (string)$id);
                $this->user_alert("recargar", "Perfil actualizado", "Tus datos personales se actualizaron correctamente.", "success");
            }

            $this->user_alert("simple", "Error", "No se pudieron actualizar tus datos personales.", "error");
        }

        public function update_profile_password_controller(){
            $id = (int)($_SESSION['id_ea'] ?? 0);
            $currentPassword = $this->clean_string($_POST['CurrentPassword_reg'] ?? '');
            $newPassword = $this->clean_string($_POST['NewPassword_reg'] ?? '');
            $confirmPassword = $this->clean_string($_POST['ConfirmPassword_reg'] ?? '');

            if($id < 1 || $currentPassword == "" || $newPassword == "" || $confirmPassword == ""){
                $this->user_alert("simple", "Datos incompletos", "Completa todos los campos de contraseña.", "error");
            }

            if($this->verificar_datos("[a-zA-Z0-9ñÑ$@.-]{7,35}", $newPassword)){
                $this->user_alert("simple", "Contraseña inválida", "La nueva contraseña debe tener entre 7 y 35 caracteres.", "error");
            }

            if($newPassword !== $confirmPassword){
                $this->user_alert("simple", "Las contraseñas no coinciden", "Confirma correctamente la nueva contraseña.", "error");
            }

            if($currentPassword === $newPassword){
                $this->user_alert("simple", "Contraseña sin cambios", "La nueva contraseña debe ser diferente a la actual.", "error");
            }

            if($this->verify_profile_password_model($id, $this->encryption($currentPassword))->rowCount() !== 1){
                $this->user_alert("simple", "Contraseña actual incorrecta", "Verifica tu contraseña actual e inténtalo nuevamente.", "error");
            }

            $updated = $this->update_profile_password_model($id, $this->encryption($newPassword));
            if($updated){
                session_regenerate_id(true);
                self::registrar_movimiento_model('Perfil', 'Cambiar contraseña', "El usuario cambió su propia contraseña.", (string)$id);
                $this->user_alert("recargar", "Contraseña actualizada", "Tu contraseña se cambió correctamente.", "success");
            }

            $this->user_alert("simple", "Error", "No se pudo actualizar la contraseña.", "error");
        }

        public function update_user_controller(){
            if(function_exists('app_require_administrator')){
                app_require_administrator(true);
            }
            $id = filter_var($_POST['usuario_id'] ?? '', FILTER_VALIDATE_INT);
            $nombre = $this->clean_string($_POST['Nombres_reg'] ?? '');
            $apellido = $this->clean_string($_POST['Apellidos_reg'] ?? '');
            $email = $this->clean_string($_POST['Email_reg'] ?? '');
            $telefono = $this->clean_string($_POST['Telefono_reg'] ?? '');
            $rol = filter_var($_POST['Rol_reg'] ?? '', FILTER_VALIDATE_INT);
            $username = $this->clean_string($_POST['Username_reg'] ?? '');
            $estatus = filter_var($_POST['usuario_estatus'] ?? '1', FILTER_VALIDATE_INT);
            $password = $this->clean_string($_POST['Password_up'] ?? '');
            $passwordConfirm = $this->clean_string($_POST['Password_confirm_up'] ?? '');

            if($id === false || $id < 1 || $nombre == "" || $apellido == "" || $email == "" || $telefono == "" || $rol === false || !in_array($estatus, [0, 1], true) || $username == ""){
                $this->user_alert("simple", "Datos incompletos", "Completa todos los campos obligatorios.", "error");
            }

            if(($id === 1 || $id === (int)($_SESSION['id_ea'] ?? 0)) && $estatus === 0){
                $this->user_alert("simple", "Operación no permitida", "No puedes desactivar esta cuenta.", "error");
            }

            if(!$this->get_user_model($id)->fetch(PDO::FETCH_ASSOC)){
                $this->user_alert("simple", "Usuario no encontrado", "El usuario seleccionado no existe.", "error");
            }

            if($this->verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,30}", $nombre) || $this->verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,30}", $apellido)){
                $this->user_alert("simple", "Datos inválidos", "El nombre y el apellido deben tener entre 3 y 30 caracteres.", "error");
            }

            if(!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 30){
                $this->user_alert("simple", "Correo inválido", "Ingresa un correo electrónico válido.", "error");
            }

            if($this->verificar_datos("[0-9+]{7,15}", $telefono) || $this->verificar_datos("[a-zA-Z0-9]{1,35}", $username)){
                $this->user_alert("simple", "Datos inválidos", "Verifica el formato del teléfono y del nombre de usuario.", "error");
            }

            if($this->user_exists_model($email, $username, $id)->rowCount() > 0){
                $this->user_alert("simple", "Usuario duplicado", "El correo o nombre de usuario ya está registrado.", "error");
            }

            if($this->active_role_model($rol)->rowCount() !== 1){
                $this->user_alert("simple", "Rol inválido", "Selecciona un rol activo.", "error");
            }

            if($password !== '' || $passwordConfirm !== ''){
                if($password === '' || $password !== $passwordConfirm){
                    $this->user_alert("simple", "Contraseña inválida", "Las contraseñas nuevas deben coincidir.", "error");
                }
                if($this->verificar_datos("[a-zA-Z0-9ñÑ$@.-]{7,35}", $password)){
                    $this->user_alert("simple", "Contraseña inválida", "La contraseña debe tener entre 7 y 35 caracteres válidos.", "error");
                }
            }

            $datosActualizacion = [
                "ID" => $id,
                "Nombre" => $nombre,
                "Apellido" => $apellido,
                "Email" => $email,
                "Telefono" => $telefono,
                "Rol" => $rol,
                "Username" => $username,
                "Estatus" => $estatus
            ];
            if($password !== ''){
                $datosActualizacion['Password'] = $this->encryption($password);
            }
            $securityQuestions = $this->preparar_preguntas_seguridad("up", false);
            if($securityQuestions !== null){
                $datosActualizacion['SecurityQuestions'] = $securityQuestions;
            }

            $updated = $this->update_user_model($datosActualizacion);

            if($updated){
                if($id === (int)($_SESSION['id_ea'] ?? 0)){
                    $_SESSION['nombre_ea'] = $nombre . " " . $apellido;
                    $_SESSION['usuario_ea'] = $username;
                    $_SESSION['rol_ea'] = $rol;
                    $_SESSION['rol_nombre_ea'] = (string)$this->role_description_model($rol);
                    session_regenerate_id(true);
                }

                $estadoTxt = $estatus === 1 ? 'Activo' : 'Inactivo';
                self::registrar_movimiento_model(
                    'Usuarios',
                    'Modificar',
                    "Se actualizaron los datos del usuario '$username' ($nombre $apellido, estado: $estadoTxt).",
                    (string)$id
                );

                $this->user_alert("recargar", "Usuario actualizado", "Los datos del usuario se actualizaron correctamente.", "success");
            }

            $this->user_alert("simple", "Error", "No se pudo actualizar el usuario.", "error");
        }

        public function update_user_status_controller(){
            if(function_exists('app_require_administrator')){
                app_require_administrator(true);
            }
            $id = filter_var($_POST['usuario_id'] ?? '', FILTER_VALIDATE_INT);
            $status = filter_var($_POST['usuario_estatus'] ?? '', FILTER_VALIDATE_INT);

            if($id === false || $id < 1 || !in_array($status, [0, 1], true)){
                $this->user_alert("simple", "Datos inválidos", "No se pudo modificar el estatus del usuario.", "error");
            }

            if($id === 1 || $id === (int)($_SESSION['id_ea'] ?? 0)){
                $this->user_alert("simple", "Operación no permitida", "No puedes deshabilitar esta cuenta.", "error");
            }

            $usuarioObj = $this->get_user_model($id)->fetch(PDO::FETCH_ASSOC);
            if(!$usuarioObj){
                $this->user_alert("simple", "Usuario no encontrado", "El usuario seleccionado no existe.", "error");
            }

            $updated = $this->update_user_status_model($id, $status);
            if($updated){
                $accion = $status === 1 ? 'Habilitar' : 'Deshabilitar';
                $estadoTxt = $status === 1 ? 'habilitado (Activo)' : 'deshabilitado (Inactivo)';
                self::registrar_movimiento_model(
                    'Usuarios',
                    $accion,
                    "El usuario '" . $usuarioObj['usuario_username'] . "' (" . $usuarioObj['usuario_nombre'] . " " . $usuarioObj['usuario_apellido'] . ") fue $estadoTxt.",
                    (string)$id
                );
                $this->user_alert("recargar", "Estatus actualizado", "El usuario ha sido $estadoTxt correctamente.", "success");
            }

            $this->user_alert("simple", "Error", "No se pudo modificar el estatus del usuario.", "error");
        }
    
        private function eliminar_archivo_foto_anterior($rutaRelativa){
            $rutaRelativa = ltrim(str_replace('\\', '/', (string)$rutaRelativa), '/');
            if($rutaRelativa === '' || strpos($rutaRelativa, 'views/assets/images/profiles/') !== 0){
                return;
            }
            $baseDir = realpath(dirname(__DIR__) . '/views/assets/images/profiles');
            $fullPath = realpath(dirname(__DIR__) . '/' . $rutaRelativa);
            if($baseDir && $fullPath && strpos($fullPath, $baseDir) === 0 && is_file($fullPath)){
                @unlink($fullPath);
            }
        }

        public function update_profile_photo_controller(){
            $id = (int)($_SESSION['id_ea'] ?? 0);
            if($id < 1){
                $this->user_alert("simple", "Sesión inválida", "Vuelve a iniciar sesión para actualizar tu foto.", "error");
            }

            $usuario = $this->get_user_model($id)->fetch(PDO::FETCH_ASSOC);
            if(!$usuario){
                $this->user_alert("simple", "Cuenta no encontrada", "No se encontró el usuario de la sesión actual.", "error");
            }

            if(!isset($_FILES['foto_perfil']) || !is_array($_FILES['foto_perfil'])){
                $this->user_alert("simple", "Sin imagen", "Selecciona una imagen antes de guardar.", "warning");
            }

            $archivo = $_FILES['foto_perfil'];
            $errorCode = (int)($archivo['error'] ?? UPLOAD_ERR_NO_FILE);
            if($errorCode === UPLOAD_ERR_NO_FILE){
                $this->user_alert("simple", "Sin imagen", "Selecciona una imagen JPG, PNG o WEBP.", "warning");
            }
            if($errorCode === UPLOAD_ERR_INI_SIZE || $errorCode === UPLOAD_ERR_FORM_SIZE){
                $this->user_alert("simple", "Archivo muy grande", "La imagen supera el tamaño máximo permitido (3 MB).", "warning");
            }
            if($errorCode !== UPLOAD_ERR_OK){
                $this->user_alert("simple", "Error de carga", "No se pudo subir la imagen seleccionada.", "error");
            }

            $maxBytes = 3 * 1024 * 1024;
            if((int)($archivo['size'] ?? 0) <= 0 || (int)$archivo['size'] > $maxBytes){
                $this->user_alert("simple", "Tamaño no permitido", "La imagen debe pesar máximo 3 MB.", "warning");
            }

            $tmpPath = (string)($archivo['tmp_name'] ?? '');
            if($tmpPath === '' || !is_uploaded_file($tmpPath) || @getimagesize($tmpPath) === false){
                $this->user_alert("simple", "Archivo inválido", "El archivo seleccionado no es una imagen válida.", "error");
            }

            $mime = '';
            if(function_exists('finfo_open')){
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if($finfo){
                    $mime = (string)finfo_file($finfo, $tmpPath);
                    finfo_close($finfo);
                }
            }
            if($mime === ''){
                $info = @getimagesize($tmpPath);
                $mime = (string)($info['mime'] ?? '');
            }

            $extensiones = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];
            if(!isset($extensiones[$mime])){
                $this->user_alert("simple", "Formato no compatible", "Solo se permiten imágenes en formato JPG, PNG o WEBP.", "warning");
            }

            $carpetaRel = 'views/assets/images/profiles';
            $carpetaAbs = dirname(__DIR__) . '/' . $carpetaRel;
            if(!is_dir($carpetaAbs) && !@mkdir($carpetaAbs, 0755, true)){
                $this->user_alert("simple", "Error de servidor", "No se pudo crear la carpeta de imágenes de perfil.", "error");
            }

            $nombreArchivo = 'user_' . $id . '_' . bin2hex(random_bytes(8)) . '.' . $extensiones[$mime];
            $destinoAbs = $carpetaAbs . '/' . $nombreArchivo;
            $rutaRelativa = $carpetaRel . '/' . $nombreArchivo;

            if(!move_uploaded_file($tmpPath, $destinoAbs)){
                $this->user_alert("simple", "Error al guardar", "No se pudo guardar la imagen en el servidor.", "error");
            }

            $fotoAnterior = (string)($usuario['usuario_foto'] ?? '');
            $this->update_profile_photo_model($id, $rutaRelativa);
            $this->eliminar_archivo_foto_anterior($fotoAnterior);
            $_SESSION['foto_ea'] = $rutaRelativa;

            self::registrar_movimiento_model(
                'Perfil',
                'Cambiar foto',
                "El usuario '" . ($usuario['usuario_username'] ?? '') . "' actualizó su foto de perfil.",
                (string)$id
            );

            $this->user_alert("recargar", "Foto actualizada", "Tu foto de perfil se actualizó correctamente.", "success");
        }

        public function delete_profile_photo_controller(){
            $id = (int)($_SESSION['id_ea'] ?? 0);
            if($id < 1){
                $this->user_alert("simple", "Sesión inválida", "Vuelve a iniciar sesión para continuar.", "error");
            }

            $usuario = $this->get_user_model($id)->fetch(PDO::FETCH_ASSOC);
            if(!$usuario){
                $this->user_alert("simple", "Cuenta no encontrada", "No se encontró el usuario de la sesión actual.", "error");
            }

            $fotoAnterior = (string)($usuario['usuario_foto'] ?? '');
            $this->update_profile_photo_model($id, null);
            $this->eliminar_archivo_foto_anterior($fotoAnterior);
            $_SESSION['foto_ea'] = '';

            self::registrar_movimiento_model(
                'Perfil',
                'Restaurar foto',
                "El usuario '" . ($usuario['usuario_username'] ?? '') . "' restauró su foto de perfil por defecto.",
                (string)$id
            );

            $this->user_alert("recargar", "Foto restaurada", "Se restauró la imagen de perfil predeterminada.", "success");
        }
    }
