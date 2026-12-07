<?php
    require_once __DIR__ . '/../config/session.php';

    if($peticionAjax){
        if(file_exists("../models/loginModel.php")){
            require_once "../models/loginModel.php";
        }else{
            require_once "../models/loginModel.php";
        }
    }else{
        if(file_exists("./models/loginModel.php")){
            require_once "./models/loginModel.php";
        }else{
            require_once "./models/loginModel.php";
        }
    }

    class loginController extends loginModel{

        /*== Controlador para iniciar sesion ==*/
        public function log_in_controller(){
            /*== Limpiando los campos ==*/
            $username = mainModel::clean_string($_POST['username_login'] ?? '');
            $password = mainModel::clean_string($_POST['password_login'] ?? '');

            /*== Verificando campos vacios ==*/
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
                exit();
            }

            /*== Verificando integridad de los datos ==*/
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
                exit();
            }elseif(mainModel::verificar_datos("[a-zA-Z0-9ñÑ$@.-]{7,35}", $password)){
                echo '
                <script>
                    Swal.fire({
                        title: "Ocurrió un error inesperado",
                        text: "La CLAVE no coincide con el formato solicitado",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                </script>
                ';
                exit();
            }

            /*== Comprobando si el usuario existe ==*/
            $datosLogin = [
                "username" => $username,
                "password" => mainModel::encryption($password)
            ];

            $checkLogin = loginModel::log_in_model($datosLogin);

            if($checkLogin->rowCount() == 1){
                $row = $checkLogin->fetch(PDO::FETCH_ASSOC);

                /*== Generando una nueva sesion ==*/
                app_start_session();
                session_regenerate_id(true);
                $_SESSION['id_ea'] = $row['usuario_id'];
                $_SESSION['nombre_ea'] = $row['usuario_nombre']." ".$row['usuario_apellido'];
                $_SESSION['usuario_ea'] = $row['usuario_username'];
                $_SESSION['rol_ea'] = $row['usuario_rol'];
                $_SESSION['token_ea'] = bin2hex(random_bytes(32));

                if(headers_sent()){
                    echo "<script> window.location.href='".APP_URL."dashboard/'; </script>";
                    exit();
                }else{
                    return header('Location: '.APP_URL.'dashboard/');
                }
            }else{
                echo '
                <script>
                    Swal.fire({
                        title: "Ocurrió un error inesperado",
                        text: "El NOMBRE DE USUARIO o la CLAVE son incorrectos, o la cuenta está inactiva",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                </script>
                ';
                exit();
            }
        } // Fin del controlador log_in_controller

        /*== Forzar cierre de sesion ==*/
        public function force_log_out_controller(){
            app_end_session();
            if(headers_sent()){
                echo "<script> window.location.href='".APP_URL."login/'; </script>";
                exit();
            }else{
                return header('Location: '.APP_URL.'login/');
            }
        } // Fin del controlador force_log_out_controller

        /*== Cierre de sesion via AJAX ==*/
        public function log_out_controller(){
            app_start_session();
            $token = mainModel::decryption($_POST['token'] ?? '');
            $usuario = mainModel::decryption($_POST['usuario'] ?? '');

            if(isset($_SESSION['token_ea']) && isset($_SESSION['usuario_ea']) && hash_equals((string)$_SESSION['token_ea'], (string)$token) && hash_equals((string)$_SESSION['usuario_ea'], (string)$usuario)){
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
        } // Fin del controlador log_out_controller

    }