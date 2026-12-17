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

if (isset($_POST['guardarCurso']) || isset($_POST['deshabilitarCurso']) || isset($_POST['actualizarCurso'])) {
    require_once "../controllers/cursoController.php";
    $cursoController = new cursoController();

    if (isset($_POST['guardarCurso'])) {
        $cursoController->add_curso_controller();
    } elseif (isset($_POST['deshabilitarCurso']) && isset($_POST['id_curso_desh'])) {
        $cursoController->deshabilitar_curso_controller();
    } elseif (isset($_POST['actualizarCurso']) && isset($_POST['id_curso_up'])) {
        $cursoController->update_curso_controller();
    }
}

ob_clean();
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    "Alerta" => "simple",
    "Titulo" => "Ocurrió un error inesperado",
    "Texto"  => "Petición no válida o no autorizada.",
    "Tipo"   => "error"
], JSON_UNESCAPED_UNICODE);
exit();