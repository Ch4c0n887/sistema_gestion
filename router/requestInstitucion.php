<?php
ob_start();
$peticionAjax = true;

if (file_exists("../config/APP.php")) {
    require_once "../config/APP.php";
} elseif (file_exists("../config/app.php")) {
    require_once "../config/app.php";
}
require_once "../config/session.php";
app_require_authenticated_session(true);

if (
    isset($_POST['guardarInstitucion']) ||
    isset($_POST['actualizarInstitucion']) ||
    isset($_POST['cambiarEstadoInstitucion'])
) {
    require_once "../controllers/institucionController.php";
    $ins_inst = new institucionController();

    $respuesta = "";
    if (isset($_POST['guardarInstitucion'])) {
        $respuesta = $ins_inst->add_institucion_controller();
    } elseif (isset($_POST['actualizarInstitucion'])) {
        $respuesta = $ins_inst->update_institucion_controller();
    } elseif (isset($_POST['cambiarEstadoInstitucion'])) {
        $respuesta = $ins_inst->change_status_institucion_controller();
    }

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $respuesta;
    exit();
} else {
    ob_end_clean();
    $redirect = defined('APP_URL') ? APP_URL . "login/" : "../";
    header("Location: " . $redirect);
    exit();
}