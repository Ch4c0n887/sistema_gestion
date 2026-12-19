<?php
ob_start();
$peticionAjax = true;

require_once "../config/APP.php";
require_once "../config/session.php";

$esImportacion = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['importarBackup']));
app_require_authenticated_session($esImportacion);

require_once "../controllers/configuracionController.php";
$ins_config = new configuracionController();

if ($esImportacion) {
    $ins_config->importar_backup_controller();
}

$accion = strtolower(trim((string)($_GET['accion'] ?? $_POST['accion'] ?? '')));
if ($accion === 'backup') {
    $ins_config->descargar_backup_controller();
}

if (ob_get_length()) {
    ob_end_clean();
}
$destino = defined('APP_URL') ? APP_URL . 'configuracion/' : '../';
header('Location: ' . $destino, true, 303);
exit();