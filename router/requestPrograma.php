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

if (isset($_POST['guardarPrograma']) || isset($_POST['deshabilitarPrograma']) || isset($_POST['actualizarPrograma'])) {
    require_once "../controllers/programaController.php";
    $programaController = new programaController();

    if (isset($_POST['guardarPrograma'])) {
        $programaController->add_programa_controller();
    } elseif (isset($_POST['deshabilitarPrograma']) && isset($_POST['codigo_programa_desh'])) {
        $programaController->deshabilitar_programa_controller();
    } elseif (isset($_POST['actualizarPrograma']) && isset($_POST['codigo_programa_up'])) {
        $programaController->update_programa_controller();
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