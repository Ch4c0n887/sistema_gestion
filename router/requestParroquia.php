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
    isset($_POST['guardarParroquia']) ||
    isset($_POST['actualizarParroquia']) ||
    isset($_POST['cambiarEstadoParroquia'])
) {
    require_once "../controllers/parroquiaController.php";
    $ins_parroquia = new parroquiaController();

    $respuesta = "";
    if (isset($_POST['guardarParroquia'])) {
        $respuesta = $ins_parroquia->add_parroquia_controller();
    } elseif (isset($_POST['actualizarParroquia'])) {
        $respuesta = $ins_parroquia->update_parroquia_controller();
    } elseif (isset($_POST['cambiarEstadoParroquia'])) {
        $respuesta = $ins_parroquia->change_status_parroquia_controller();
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