<?php
    require_once __DIR__ . '/../config/session.php';

    if(isset($peticionAjax) && $peticionAjax){
        require_once "../models/loginModel.php";
    }else{
        require_once "./models/loginModel.php";
    }

    class loginController extends loginModel{

        /*== Controlador para iniciar sesion ==*/
        public function log_in_controller(){
            $username = mainModel::clean_string($_POST['username_login'] ?? '');
            $password = mainModel::clean_string($_POST['password_login'] ?? '');

            if($username == "" || $password == ""){
                echo '
                <script>
                    Swal.fire({
                        title: "Ocurrió un error inesperado",
                        text: "No has llenado todos los campos que son requeridos",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                </script>
                ';
                return;
            }

            if(mainModel::verificar_datos("[a-zA-Z0-9]{1,35}", $username)){
                echo '
                <script>
                    Swal.fire({
                        title: "Ocurrió un error inesperado",
                        text: "El NOMBRE DE USUARIO no coincide con el formato solicitado",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                </script>
                ';
                return;
            }
            if(strlen($password) > 255){
                $password = substr($password, 0, 255);
            }

            $datosLogin = [
                "username" => $username,
                "password" => mainModel::encryption($password)
            ];

            $resultadoLogin = loginModel::authenticate_user_model($datosLogin);

            if(($resultadoLogin['status'] ?? '') === 'authenticated'){
                $row = $resultadoLogin;

                app_start_session();
                session_regenerate_id(true);
                $_SESSION['id_ea'] = $row['usuario_id'];
                $_SESSION['nombre_ea'] = $row['usuario_nombre']." ".$row['usuario_apellido'];
                $_SESSION['usuario_ea'] = $row['usuario_username'];
                $_SESSION['rol_ea'] = $row['usuario_rol'];
                $_SESSION['rol_nombre_ea'] = $row['rol_descripcion'] ?? '';
                $_SESSION['foto_ea'] = (string)($row['usuario_foto'] ?? '');
                $_SESSION['token_ea'] = bin2hex(random_bytes(32));

                self::registrar_movimiento_model(
                    'Sesión',
                    'Inicio de sesión',
                    "El usuario '" . $row['usuario_username'] . "' inició sesión en el sistema.",
                    (string)$row['usuario_id'],
                    [
                        'usuario_id' => (int)$row['usuario_id'],
                        'usuario_username' => $row['usuario_username'],
                        'usuario_nombre' => trim($row['usuario_nombre'] . ' ' . $row['usuario_apellido'])
                    ]
                );

                if(headers_sent()){
                    echo "<script> window.location.href='".APP_URL."dashboard/'; </script>";
                    exit();
                }else{
                    return header('Location: '.APP_URL.'dashboard/');
                }
            }else{
                $blocked = ($resultadoLogin['status'] ?? '') === 'blocked';
                if($blocked){
                    self::registrar_movimiento_model(
                        'Seguridad',
                        'Cuenta bloqueada',
                        "La cuenta '$username' fue bloqueada tras alcanzar el límite de intentos fallidos.",
                        $username,
                        [
                            'usuario_id' => null,
                            'usuario_username' => $username,
                            'usuario_nombre' => $username
                        ]
                    );
                }

                $message = $blocked
                    ? "La cuenta fue bloqueada por 4 intentos fallidos. Usa Recuperación para responder tus preguntas de seguridad y desbloquearla."
                    : "El nombre de usuario o la contraseña son incorrectos, o la cuenta está inactiva.";
                echo '
                <script>
                    Swal.fire({
                        title: "'.($blocked ? 'Cuenta bloqueada' : 'No se pudo iniciar sesión').'",
                        text: "'.$message.'",
                        icon: "'.($blocked ? 'warning' : 'error').'",
                        confirmButtonText: "Aceptar"
                    });
                </script>
                ';
                return;
            }
        }

        /*== Forzar cierre de sesion ==*/
        public function force_log_out_controller(){
            app_end_session();
            if(headers_sent()){
                echo "<script> window.location.href='".APP_URL."login/'; </script>";
                exit();
            }else{
                return header('Location: '.APP_URL.'login/');
            }
        }

        /*== Cierre de sesion via AJAX ==*/
        public function log_out_controller(){
            app_start_session();
            $token = mainModel::decryption($_POST['token'] ?? '');
            $usuario = mainModel::decryption($_POST['usuario'] ?? '');

            if(isset($_SESSION['token_ea']) && isset($_SESSION['usuario_ea']) && hash_equals((string)$_SESSION['token_ea'], (string)$token) && hash_equals((string)$_SESSION['usuario_ea'], (string)$usuario)){
                self::registrar_movimiento_model(
                    'Sesión',
                    'Cierre de sesión',
                    "El usuario '" . $_SESSION['usuario_ea'] . "' cerró sesión.",
                    (string)($_SESSION['id_ea'] ?? '')
                );
                app_end_session();
                $alert = [
                    "Alerta" => "redireccionar",
                    "URL" => APP_URL."login/"
                ];
            }else{
                $alert = [
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto" => "No se pudo cerrar la sesión en el sistema",
                    "Tipo" => "error"
                ];
            }
            echo json_encode($alert, JSON_UNESCAPED_UNICODE);
            exit();
        }
    }