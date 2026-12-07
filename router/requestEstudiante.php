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
    isset($_POST['guardarEstudiante']) ||
    isset($_POST['actualizarEstudiante']) ||
    isset($_POST['cambiarEstadoEstudiante'])
) {
    require_once "../controllers/estudianteController.php";
    $ins_estudiante = new estudianteController();

    $respuesta = "";
    if (isset($_POST['guardarEstudiante'])) {
        $respuesta = $ins_estudiante->add_estudiante_controller();
    } elseif (isset($_POST['actualizarEstudiante'])) {
        $respuesta = $ins_estudiante->update_estudiante_controller();
    } elseif (isset($_POST['cambiarEstadoEstudiante'])) {
        $respuesta = $ins_estudiante->change_status_estudiante_controller();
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