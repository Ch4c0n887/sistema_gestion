<?php
require_once "./config/APP.php";
require_once "./controllers/viewController.php";
/*INSTANCIA DE CONTROLADOR DE VISTA */
$template=new viewController();
//carga la plantilla
$template->get_template_controller();
