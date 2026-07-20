<?php

require_once "./models/viewModel.php";

class viewController extends viewModel{
    /*controlador de plantilla*/
    public function get_template_controller(){
        return require_once "./views/template.php";
    }
    /*controlado de <vista  */
    public function get_view_controller(){
        if(isset($_GET['views'])){
            $route=explode("/", $_GET['views']);
            $response=viewModel::get_view_model($route[0]);
        }else{ 
            $response="login";
        }
        return $response;
    }
}