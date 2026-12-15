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
    isset($_POST['guardarProfesor']) ||
    isset($_POST['actualizarProfesor']) ||
    isset($_POST['cambiarEstadoProfesor']) ||
    isset($_POST['asignarCursoProfesor']) ||
    isset($_POST['actualizarAsignacionCurso']) ||
    isset($_POST['cambiarEstadoAsignacionCurso'])
) {
    require_once "../controllers/profesorController.php";
    $ins_profesor = new profesorController();
    $res = "";

    if (isset($_POST['guardarProfesor'])) {
        $res = $ins_profesor->add_profesor_controller();
    } elseif (isset($_POST['actualizarProfesor'])) {
        $res = $ins_profesor->update_profesor_controller();
    } elseif (isset($_POST['cambiarEstadoProfesor'])) {
        $res = $ins_profesor->change_status_profesor_controller();
    } elseif (isset($_POST['asignarCursoProfesor'])) {
        $res = $ins_profesor->asignar_curso_profesor_controller();
    } elseif (isset($_POST['actualizarAsignacionCurso'])) {
        $res = $ins_profesor->update_asignacion_curso_controller();
    } elseif (isset($_POST['cambiarEstadoAsignacionCurso'])) {
        $res = $ins_profesor->change_status_asignacion_curso_controller();
    }

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $res;
    exit();
} else {
    ob_end_clean();
    $redirect = defined('APP_URL') ? APP_URL . "login/" : "../";
    header("Location: " . $redirect);
    exit();
}