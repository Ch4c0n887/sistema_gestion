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

if (isset($_POST['guardarMotor']) || isset($_POST['deshabilitarMotor']) || isset($_POST['actualizarMotor'])) {
    require_once "../controllers/motorController.php";
    $motorController = new motorController();

    if (isset($_POST['guardarMotor'])) {
        $motorController->add_motor_controller();
    } elseif (isset($_POST['deshabilitarMotor']) && isset($_POST['codigo_motor_desh'])) {
        $motorController->deshabilitar_motor_controller();
    } elseif (isset($_POST['actualizarMotor']) && isset($_POST['codigo_motor_up'])) {
        $motorController->update_motor_controller();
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