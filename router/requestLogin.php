<?php
    $peticionAjax = true;
    require_once "../config/APP.php";
    require_once "../config/session.php";
    app_start_session();

    if(isset($_POST['token']) && isset($_POST['usuario'])){
        if(file_exists("../controller/loginController.php")){
            require_once "../controller/loginController.php";
        }else{
            require_once "../controllers/loginController.php";
        }

        $ins_login = new loginController();
        $ins_login->log_out_controller();
    } elseif (isset($_GET['logout'])) {
        if (!empty($_SESSION['usuario_ea'])) {
            require_once "../models/mainModel.php";
            mainModel::registrar_movimiento_model(
                'Sesión',
                'Cierre de sesión',
                "El usuario '" . $_SESSION['usuario_ea'] . "' cerró sesión.",
                (string)($_SESSION['id_ea'] ?? '')
            );
        }
        app_end_session();
        header("Location: " . APP_URL . "login/", true, 303);
        exit();
    }

    http_response_code(405);
    exit();