<?php
$peticionAjax = true;
require_once ("../config/APP.php");
require_once "../config/session.php";
app_require_authenticated_session(true);

if(isset($_POST['guardarMotor']) || isset($_POST['deshabilitarMotor']) || isset($_POST['actualizarMotor'])){
    
    require_once ("../controllers/motorController.php"); 
    $motorController = new motorController();

    /*--------- Registrar motor ---------*/
    if(isset($_POST['guardarMotor']) && isset($_POST['codigo'])){
        $motorController->add_motor_controller();
    }
    
    /*--------- Deshabilitar / Cambiar estado motor ---------*/
    if(isset($_POST['deshabilitarMotor']) && isset($_POST['codigo_motor_desh'])){
        $motorController->deshabilitar_motor_controller();
    }

    /*--------- Actualizar motor ---------*/
    if(isset($_POST['actualizarMotor']) && isset($_POST['codigo_motor_up'])){
        $motorController->update_motor_controller();
    }
} else {
    $alert = [
        "Alerta" => "simple",
        "Titulo" => "Ocurrió un error inesperado",
        "Texto" => "Petición no válida o no autorizada",
        "Tipo" => "error"
    ];
    echo json_encode($alert);
    exit();
}