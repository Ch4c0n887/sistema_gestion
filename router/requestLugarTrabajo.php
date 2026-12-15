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
    isset($_POST['guardarLugarTrabajo']) ||
    isset($_POST['actualizarLugarTrabajo']) ||
    isset($_POST['cambiarEstadoLugarTrabajo'])
) {
    require_once "../controllers/lugarTrabajoController.php";
    $controller = new lugarTrabajoController();

    if (isset($_POST['guardarLugarTrabajo'])) {
        $respuesta = $controller->add_lugar_trabajo_controller();
    } elseif (isset($_POST['actualizarLugarTrabajo'])) {
        $respuesta = $controller->update_lugar_trabajo_controller();
    } else {
        $respuesta = $controller->change_status_lugar_trabajo_controller();
    }

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $respuesta;
    exit();
}

ob_end_clean();
$redirect = defined('APP_URL') ? APP_URL . "login/" : "../";
header("Location: " . $redirect);
exit();
