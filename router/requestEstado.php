<?php
$peticionAjax = true;
require_once "../config/APP.php";
require_once "../config/session.php";
app_require_authenticated_session(true);
require_once "../controllers/estadoController.php";

$ins_estado = new estadoController();

if (isset($_POST['guardarEstado'])) {
    echo $ins_estado->add_estado_controller();
} elseif (isset($_POST['actualizarEstado'])) {
    echo $ins_estado->update_estado_controller();
} elseif (isset($_POST['cambiarEstadoGeo'])) {
    echo $ins_estado->change_status_estado_controller();
}