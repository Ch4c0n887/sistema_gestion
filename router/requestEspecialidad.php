<?php
ob_start();
$peticionAjax = true;
if (file_exists("../config/APP.php")) require_once "../config/APP.php";
elseif (file_exists("../config/app.php")) require_once "../config/app.php";
require_once "../config/session.php";
app_require_authenticated_session(true);

if (
    isset($_POST['guardarEspecialidad']) ||
    isset($_POST['actualizarEspecialidad']) ||
    isset($_POST['cambiarEstadoEspecialidad'])
) {
    require_once "../controllers/especialidadController.php";
    $ins_esp = new especialidadController();
    $res = "";
    if (isset($_POST['guardarEspecialidad'])) $res = $ins_esp->add_especialidad_controller();
    elseif (isset($_POST['actualizarEspecialidad'])) $res = $ins_esp->update_especialidad_controller();
    elseif (isset($_POST['cambiarEstadoEspecialidad'])) $res = $ins_esp->change_status_especialidad_controller();

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $res;
    exit();
}