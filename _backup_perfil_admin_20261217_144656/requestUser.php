<?php
    ob_start();
    $peticionAjax = true;
    header('Content-Type: application/json; charset=UTF-8');

    require_once "../config/APP.php";
    require_once "../config/session.php";
    app_require_authenticated_session(true);

    $adminOperation = isset($_POST['guardarUsuario'])
        || isset($_POST['actualizarUsuario'])
        || isset($_POST['actualizarEstatusUsuario'])
        || isset($_POST['usuario_id']);
    if($adminOperation){
        app_require_administrator(true);
    }

    if(
        isset($_POST['actualizarFotoPerfil']) ||
        isset($_POST['eliminarFotoPerfil']) ||
        isset($_POST['guardarUsuario']) ||
        isset($_POST['actualizarUsuario']) ||
        isset($_POST['actualizarPerfil']) ||
        isset($_POST['actualizarPasswordPerfil']) ||
        isset($_POST['actualizarEstatusUsuario']) ||
        isset($_POST['Nombres_reg']) ||
        isset($_POST['CurrentPassword_reg'])
    ){
        try {
            if(file_exists("../controller/userController.php")){
                require_once "../controller/userController.php";
            }else{
                require_once "../controllers/userController.php";
            }

            $ins_user = new userController();

            /*== 0. Foto de perfil de la sesión actual ==*/
            if(isset($_POST['actualizarFotoPerfil'])){
                $ins_user->update_profile_photo_controller();
            }
            elseif(isset($_POST['eliminarFotoPerfil'])){
                $ins_user->delete_profile_photo_controller();
            }
            /*== 1. Agregar nuevo usuario ==*/
            elseif(isset($_POST['guardarUsuario']) || (isset($_POST['Nombres_reg']) && isset($_POST['Password_reg']))){
                $ins_user->add_user_controller();
            }
            /*== 2. Actualizar datos de un usuario ==*/
            elseif(isset($_POST['actualizarUsuario']) || (isset($_POST['usuario_id']) && isset($_POST['Nombres_reg']))){
                $ins_user->update_user_controller();
            }
            /*== 3. Actualizar perfil de la sesión actual ==*/
            elseif(isset($_POST['actualizarPerfil']) || (isset($_POST['Nombres_reg']) && !isset($_POST['usuario_id']) && !isset($_POST['Password_reg']))){
                $ins_user->update_profile_controller();
            }
            /*== 4. Actualizar contraseña del perfil actual ==*/
            elseif(isset($_POST['actualizarPasswordPerfil']) || isset($_POST['CurrentPassword_reg'])){
                $ins_user->update_profile_password_controller();
            }
            /*== 5. Deshabilitar / Habilitar un usuario (Activo / Inactivo) ==*/
            elseif(isset($_POST['actualizarEstatusUsuario']) || (isset($_POST['usuario_id']) && isset($_POST['usuario_estatus']))){
                $ins_user->update_user_status_controller();
            }
        } catch (Throwable $e) {
            if(ob_get_length()){
                ob_clean();
            }
            error_log('User request failed: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error en el servidor",
                "Texto" => "No se pudo completar la operación solicitada.",
                "Tipo" => "error"
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }
    }else{
        http_response_code(400);
        echo json_encode([
            "Alerta" => "simple",
            "Titulo" => "Solicitud inválida",
            "Texto" => "No se recibió una operación válida.",
            "Tipo" => "error"
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }