<?php
ob_start();
$peticionAjax = true;
if (file_exists("../config/APP.php")) require_once "../config/APP.php";
elseif (file_exists("../config/app.php")) require_once "../config/app.php";
require_once "../config/session.php";
app_require_authenticated_session(true);

if (
    isset($_POST['guardarAreaConocimiento']) ||
    isset($_POST['actualizarAreaConocimiento']) ||
    isset($_POST['cambiarEstadoAreaConocimiento'])
) {
    require_once "../controllers/areaConocimientoController.php";
    $ins_ac = new areaConocimientoController();
    $res = "";
    if (isset($_POST['guardarAreaConocimiento'])) $res = $ins_ac->add_area_conocimiento_controller();
    elseif (isset($_POST['actualizarAreaConocimiento'])) $res = $ins_ac->update_area_conocimiento_controller();
    elseif (isset($_POST['cambiarEstadoAreaConocimiento'])) $res = $ins_ac->change_status_area_conocimiento_controller();

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $res;
    exit();
}