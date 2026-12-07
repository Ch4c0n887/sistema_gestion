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

if (
    isset($_POST['guardarMunicipio']) ||
    isset($_POST['actualizarMunicipio']) ||
    isset($_POST['cambiarEstadoMunicipio'])
) {
    if (file_exists("../controllers/municipioController.php")) {
        require_once "../controllers/municipioController.php";
    } else {
        require_once "../controllers/municipioController.php";
    }

    $ins_municipio = new municipioController();
    $respuesta = "";

    if (isset($_POST['guardarMunicipio'])) {
        $respuesta = $ins_municipio->add_municipio_controller();
    } elseif (isset($_POST['actualizarMunicipio'])) {
        $respuesta = $ins_municipio->update_municipio_controller();
    } elseif (isset($_POST['cambiarEstadoMunicipio'])) {
        $respuesta = $ins_municipio->change_status_municipio_controller();
    }

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $respuesta;
    exit();
} else {
    ob_end_clean();
    $redirect = defined('APP_URL') ? APP_URL . "login/" : "../";
    header("Location: " . $redirect);
    exit();
}