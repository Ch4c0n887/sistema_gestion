<?php
class viewmodel{ 
    /*------modelo obtener vista--------*/
    protected static function get_view_model($view){ 
        $whiteList=[
            "dashboard",
            "planilla",
            "estudiante",
            "motor",
            "programa",
            "",
            "profesor",
            "profesor-curso",
            "profesores",
            "especialidades",
            "lapso",
            "inscritos",
            "archivados",
            "egreso",
            "curso",
            "estado",
            "municipio",
            "parroquia",
            "institucion",
            "grado-instruccion",
            "lugar-trabajo",
            "area-conocimiento",
            "user-list",
            "user-add",
            "user-inactive",
            "user-history",
            "perfil",
            "configuracion"
        ];
        if(in_array($view, $whiteList)){
            if(is_file("./views/content/".$view."-view.php")){
                $content="./views/content/".$view."-view.php";
            }else{
                $content="404";
            }
        }elseif($view=="login" || $view=="index"){
            $content="login";
        }elseif($view=="recovery"){
            $content="recovery";
        }else{
            $content="404";
        }
        return $content;
    }
}