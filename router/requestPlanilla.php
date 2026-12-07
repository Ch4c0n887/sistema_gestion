<?php
ob_start();
$peticionAjax = true;

if (file_exists("../config/APP.php")) require_once "../config/APP.php";
elseif (file_exists("../config/app.php")) require_once "../config/app.php";
require_once "../config/session.php";
app_require_authenticated_session(true);

if (
    isset($_POST['guardarPlanilla']) ||
    isset($_POST['actualizarPlanilla']) ||
    isset($_POST['cambiarEstadoPlanilla'])
) {
    require_once "../controllers/planillaController.php";
    $ins_pl = new planillaController();
    $res = "";

    if (isset($_POST['guardarPlanilla'])) {
        $res = $ins_pl->add_planilla_controller();
    } elseif (isset($_POST['actualizarPlanilla'])) {
        $res = $ins_pl->update_planilla_controller();
    } elseif (isset($_POST['cambiarEstadoPlanilla'])) {
        $res = $ins_pl->change_status_planilla_controller();
    }

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $res;
    exit();
} else {
    ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        "Alerta" => "simple",
        "Titulo" => "Solicitud no reconocida",
        "Texto"  => "No se recibieron datos válidos para procesar la planilla.",
        "Tipo"   => "error"
    ]);
    exit();
}