<?php
    $peticionAjax = true;
    require_once "../config/APP.php";
    require_once "../config/session.php";
    app_start_session();

    header("Content-Type: application/json; charset=utf-8");

    $csrfInput = $_POST["csrf_token"] ?? "";
    $csrfToken = is_string($csrfInput) ? $csrfInput : "";
    if(!isset($_SESSION["recovery_csrf"])
        || !is_string($_SESSION["recovery_csrf"])
        || !hash_equals($_SESSION["recovery_csrf"], $csrfToken)
    ){
        http_response_code(400);
        echo json_encode([
            "Alerta" => "simple",
            "Titulo" => "Solicitud vencida",
            "Texto" => "Recarga la página e inténtalo nuevamente.",
            "Tipo" => "error"
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }

    $actionInput = $_POST["recovery_action"] ?? "";
    $action = is_string($actionInput) ? $actionInput : "";
    if(!in_array($action, ["request", "reset"], true)){
        http_response_code(400);
        echo json_encode([
            "Alerta" => "simple",
            "Titulo" => "Solicitud inválida",
            "Texto" => "No se pudo procesar la solicitud.",
            "Tipo" => "error"
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }

    require_once "../controllers/recoveryController.php";
    $ins_recovery = new recoveryController();

    if($action === "request"){
        $emailInput = $_POST["recovery_email"] ?? "";
        $result = $ins_recovery->request_password_reset_controller(
            is_string($emailInput) ? $emailInput : ""
        );
    }else{
        $tokenInput = $_POST["reset_token"] ?? "";
        $passwordInput = $_POST["new_password"] ?? "";
        $confirmationInput = $_POST["confirm_password"] ?? "";
        $result = $ins_recovery->reset_password_controller(
            is_string($tokenInput) ? $tokenInput : "",
            is_string($passwordInput) ? $passwordInput : "",
            is_string($confirmationInput) ? $confirmationInput : ""
        );
    }

    $isSuccess = $result["status"] === "success";
    echo json_encode([
        "Alerta" => $action === "reset" && $isSuccess ? "redireccionar" : "simple",
        "Titulo" => $isSuccess ? "Solicitud procesada" : "Error",
        "Texto" => $result["message"],
        "Tipo" => $isSuccess ? "success" : "error",
        "URL" => APP_URL . "login/"
    ], JSON_UNESCAPED_UNICODE);
    exit();