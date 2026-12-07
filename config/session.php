<?php

if (!function_exists('app_start_session')) {
    function app_start_session()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', '0');
        session_name('EA');

        $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && strtolower($_SERVER['HTTPS']) !== 'off';
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }

    function app_end_session()
    {
        app_start_session();
        app_send_private_headers();

        $_SESSION = [];
        $params = session_get_cookie_params();
        $cookie = [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax'
        ];
        if ($params['domain'] !== '') {
            $cookie['domain'] = $params['domain'];
        }
        setcookie(session_name(), '', $cookie);
        session_destroy();
    }

    function app_send_private_headers()
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
    }

    function app_require_authenticated_session($jsonResponse = false)
    {
        app_start_session();
        app_send_private_headers();

        $isAuthenticated = isset($_SESSION['id_ea'], $_SESSION['usuario_ea'], $_SESSION['token_ea'])
            && (int)$_SESSION['id_ea'] > 0
            && $_SESSION['usuario_ea'] !== ''
            && $_SESSION['token_ea'] !== '';

        if ($isAuthenticated) {
            return;
        }

        app_end_session();
        if ($jsonResponse) {
            http_response_code(401);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'Alerta' => 'simple',
                'Titulo' => 'Sesión cerrada',
                'Texto' => 'Inicia sesión nuevamente para continuar.',
                'Tipo' => 'warning'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $loginUrl = defined('APP_URL') ? APP_URL . 'login/' : '../';
        header('Location: ' . $loginUrl, true, 303);
        exit();
    }
}
