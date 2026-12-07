<?php
$peticionAjax = true;
require_once ("../config/APP.php");
require_once "../config/session.php";
app_require_authenticated_session(true);

if(isset($_POST['guardarPrograma']) || isset($_POST['deshabilitarPrograma']) || isset($_POST['actualizarPrograma'])){
    
    require_once ("../controllers/programaController.php"); 
    $programaController = new programaController();

    /*--------- Registrar programa ---------*/
    if(isset($_POST['guardarPrograma']) && isset($_POST['nombre_programa'])){
        $programaController->add_programa_controller();
    }
    
    /*--------- Deshabilitar / Cambiar estado programa ---------*/
    if(isset($_POST['deshabilitarPrograma']) && isset($_POST['codigo_programa_desh'])){
        $programaController->deshabilitar_programa_controller();
    }

    /*--------- Actualizar programa ---------*/
    if(isset($_POST['actualizarPrograma']) && isset($_POST['codigo_programa_up'])){
        $programaController->update_programa_controller();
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