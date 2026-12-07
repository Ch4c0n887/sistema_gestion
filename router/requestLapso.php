<?php
ob_start();
$peticionAjax = true;
if (file_exists("../config/APP.php")) require_once "../config/APP.php";
elseif (file_exists("../config/app.php")) require_once "../config/app.php";
require_once "../config/session.php";
app_require_authenticated_session(true);

if (
    isset($_POST['guardarLapso']) ||
    isset($_POST['actualizarLapso']) ||
    isset($_POST['cambiarEstadoLapso']) ||
    isset($_POST['migrarEstudiantesLapso'])
) {
    require_once "../controllers/lapsoController.php";
    $ins_lapso = new lapsoController();
    $res = "";
    if (isset($_POST['guardarLapso'])) $res = $ins_lapso->add_lapso_controller();
    elseif (isset($_POST['actualizarLapso'])) $res = $ins_lapso->update_lapso_controller();
    elseif (isset($_POST['cambiarEstadoLapso'])) $res = $ins_lapso->change_status_lapso_controller();
    elseif (isset($_POST['migrarEstudiantesLapso'])) $res = $ins_lapso->migrar_estudiantes_controller();

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $res;
    exit();
}