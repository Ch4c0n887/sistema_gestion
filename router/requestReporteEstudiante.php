<?php
    $peticionAjax = true;
    require_once "../config/APP.php";
    require_once "../config/session.php";
    app_require_authenticated_session();
    if (!app_refresh_current_role()) {
        $loginUrl = defined("APP_URL") ? APP_URL . "login/" : "../";
        header("Location: " . $loginUrl, true, 303);
        exit();
    }

    if (isset($_GET['cod_planilla']) || isset($_GET['cedula']) || $_SERVER['REQUEST_METHOD'] === 'POST') {
        $cod_planilla_req = $_POST['cod_planilla'] ?? ($_GET['cod_planilla'] ?? 0);
        $num_curso_req    = $_POST['num_curso']    ?? ($_GET['num_curso'] ?? 1);
        $cedula_req       = $_POST['cedula']       ?? ($_GET['cedula'] ?? '');
        $modo_req         = $_POST['modo']         ?? ($_GET['modo'] ?? 'editar');

        require_once "../report/reporte-estudiante.php";
    } else {
        header("Location: " . APP_URL . "inscritos/");
        exit();
    }