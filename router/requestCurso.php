<?php
$peticionAjax = true;
require_once ("../config/APP.php");
require_once "../config/session.php";
app_require_authenticated_session(true);

if(isset($_POST['guardarCurso']) || isset($_POST['deshabilitarCurso']) || isset($_POST['actualizarCurso'])){
    
    require_once ("../controllers/cursoController.php"); 
    $cursoController = new cursoController();

    /*--------- Registrar curso ---------*/
    if(isset($_POST['guardarCurso']) && isset($_POST['codigo_curso'])){
        $cursoController->add_curso_controller();
    }
    
    /*--------- Deshabilitar / Cambiar estado curso ---------*/
    if(isset($_POST['deshabilitarCurso']) && isset($_POST['id_curso_desh'])){
        $cursoController->deshabilitar_curso_controller();
    }

    /*--------- Actualizar curso ---------*/
    if(isset($_POST['actualizarCurso']) && isset($_POST['id_curso_up'])){
        $cursoController->update_curso_controller();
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