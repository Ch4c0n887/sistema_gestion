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
    isset($_POST['guardarArea']) ||
    isset($_POST['actualizarArea']) ||
    isset($_POST['cambiarEstadoArea'])
) {
    require_once "../controllers/areaController.php";
    $ins_area = new areaController();
    $res = "";

    if (isset($_POST['guardarArea'])) {
        $res = $ins_area->add_area_controller();
    } elseif (isset($_POST['actualizarArea'])) {
        $res = $ins_area->update_area_controller();
    } elseif (isset($_POST['cambiarEstadoArea'])) {
        $res = $ins_area->change_status_area_controller();
    }

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $res;
    exit();
} else {
    ob_end_clean();
    $redirect = defined('APP_URL') ? APP_URL . "login/" : "../";
    header("Location: " . $redirect);
    exit();
}