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
    isset($_POST['guardarLapso']) ||
    isset($_POST['actualizarLapso']) ||
    isset($_POST['cambiarEstadoLapso']) ||
    isset($_POST['migrarEstudiantesLapso']) ||
    isset($_POST['reactivarArchivado']) ||
    isset($_POST['archivarInscrito'])
) {
    require_once "../controllers/lapsoController.php";
    $ins_lapso = new lapsoController();
    $res = "";

    if (isset($_POST['guardarLapso'])) {
        $res = $ins_lapso->add_lapso_controller();
    } elseif (isset($_POST['actualizarLapso'])) {
        $res = $ins_lapso->update_lapso_controller();
    } elseif (isset($_POST['cambiarEstadoLapso'])) {
        $res = $ins_lapso->change_status_lapso_controller();
    } elseif (isset($_POST['migrarEstudiantesLapso'])) {
        $res = $ins_lapso->migrar_estudiantes_controller();
    } elseif (isset($_POST['archivarInscrito'])) {
        $res = $ins_lapso->archivar_inscrito_controller();
    } elseif (isset($_POST['reactivarArchivado'])) {
        $res = $ins_lapso->reactivar_archivado_controller();
    }

    if (ob_get_length()) {
        ob_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo $res;
    exit();
}

if (ob_get_length()) {
    ob_clean();
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    "Alerta" => "simple",
    "Titulo" => "Solicitud inválida",
    "Texto"  => "No se recibió una operación válida para Lapsos.",
    "Tipo"   => "error"
], JSON_UNESCAPED_UNICODE);
exit();