<?php
$peticionAjax = true;
require_once ("../config/APP.php");

/*--------- Instancia al controlador ---------*/
// Solo instanciamos el controlador si existe alguna petición válida
if(isset($_POST['guardarEstudiante']) || isset($_POST['eliminarEstudiante']) || isset($_POST['actualizarEstudiante'])){
    
    require_once ("../controllers/estudianteController.php"); 
    $estudianteController = new estudianteController();

    /*--------- Agregar un estudiante ---------*/
    if(isset($_POST['guardarEstudiante']) && isset($_POST['cedula'])){
        $estudianteController->add_estudiante_controller();
    }
    
    /*--------- Eliminar un estudiante ---------*/
    if(isset($_POST['eliminarEstudiante']) && isset($_POST['cedula_del'])){
        $estudianteController->delete_estudiante_controller();
    }

    /*--------- Editar un estudiante ---------*/
    if(isset($_POST['actualizarEstudiante']) && isset($_POST['cedula_up'])){
        $estudianteController->update_estudiante_controller();
    }
}