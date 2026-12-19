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

        $forwardedProto = strtolower(trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
        $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && strtolower($_SERVER['HTTPS']) !== 'off')
            || $forwardedProto === 'https';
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

        if ($isAuthenticated && app_refresh_current_role()) {
            return;
        }

        app_end_session();
        if ($jsonResponse) {
            if (ob_get_length()) {
                ob_clean();
            }
            http_response_code(401);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'Alerta' => 'redireccionar',
                'Titulo' => 'Sesión cerrada',
                'Texto' => 'Tu sesión expiró o la cuenta fue desactivada. Inicia sesión nuevamente.',
                'Tipo' => 'warning',
                'URL' => defined('APP_URL') ? APP_URL . 'login/' : '../'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $loginUrl = defined('APP_URL') ? APP_URL . 'login/' : '../';
        header('Location: ' . $loginUrl, true, 303);
        exit();
    }

    function app_normalize_role_name($roleName)
    {
        $roleName = trim((string)$roleName);
        if ($roleName === '') {
            return '';
        }
        return function_exists('mb_strtolower')
            ? mb_strtolower($roleName, 'UTF-8')
            : strtolower($roleName);
    }

    function app_is_administrator()
    {
        $roleName = app_normalize_role_name($_SESSION['rol_nombre_ea'] ?? '');
        if ($roleName !== '') {
            return $roleName === 'administrador';
        }

        return (int)($_SESSION['rol_ea'] ?? 0) === 1;
    }

    function app_is_main_admin()
    {
        $id = (int)($_SESSION['id_ea'] ?? 0);
        $username = app_normalize_role_name($_SESSION['usuario_ea'] ?? '');
        return $id === 1 || $username === 'admin';
    }

    function app_can_view_history()
    {
        $roleName = app_normalize_role_name($_SESSION['rol_nombre_ea'] ?? '');
        if ($roleName !== '') {
            return in_array($roleName, ['administrador', 'director', 'administrativo'], true);
        }

        return in_array((int)($_SESSION['rol_ea'] ?? 0), [1, 5, 6], true);
    }

    function app_refresh_current_role($force = false)
    {
        static $cachedUserId = null;

        if (empty($_SESSION['id_ea'])) {
            $cachedUserId = null;
            return false;
        }

        $currentId = (int)$_SESSION['id_ea'];
        if (!$force && $cachedUserId === $currentId) {
            return true;
        }

        require_once __DIR__ . '/SERVER.php';
        $connection = new PDO('mysql:host=' . SERVER . ';dbname=' . DB . ';charset=utf8mb4', USER, PASS);
        $query = $connection->prepare(
            "SELECT u.usuario_rol, u.usuario_estatus, u.usuario_username, r.rol_descripcion
            FROM usuario u
            INNER JOIN rol r ON r.rol_id=u.usuario_rol
            WHERE u.usuario_id=:ID AND r.rol_estatus=1
            LIMIT 1"
        );
        $query->bindValue(':ID', $currentId, PDO::PARAM_INT);
        $query->execute();
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if (!$user || (int)$user['usuario_estatus'] !== 1) {
            $cachedUserId = null;
            app_end_session();
            return false;
        }

        $_SESSION['rol_ea'] = (int)$user['usuario_rol'];
        $_SESSION['rol_nombre_ea'] = (string)$user['rol_descripcion'];
        $_SESSION['usuario_ea'] = (string)$user['usuario_username'];
        $cachedUserId = $currentId;
        return true;
    }

    function app_require_administrator($jsonResponse = false)
    {
        app_start_session();
        if (app_refresh_current_role() && app_is_administrator()) {
            return;
        }

        http_response_code(403);
        if ($jsonResponse) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'Alerta' => 'simple',
                'Titulo' => 'Acceso denegado',
                'Texto' => 'Solo el administrador puede gestionar usuarios.',
                'Tipo' => 'error'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $dashboardUrl = defined('APP_URL') ? APP_URL . 'dashboard/' : '../';
        header('Location: ' . $dashboardUrl, true, 303);
        exit();
    }

    function app_require_main_admin($jsonResponse = false)
    {
        app_start_session();
        if (app_refresh_current_role() && app_is_main_admin()) {
            return;
        }

        http_response_code(403);
        if ($jsonResponse) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'Alerta' => 'simple',
                'Titulo' => 'Acceso restringido',
                'Texto' => 'Solo el usuario ADMIN principal tiene permisos para desactivar o habilitar otros usuarios.',
                'Tipo' => 'error'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $dashboardUrl = defined('APP_URL') ? APP_URL . 'dashboard/' : '../';
        header('Location: ' . $dashboardUrl, true, 303);
        exit();
    }

    function app_require_history_access($jsonResponse = false)
    {
        app_start_session();
        if (app_refresh_current_role() && app_can_view_history()) {
            return;
        }

        http_response_code(403);
        if ($jsonResponse) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'Alerta' => 'simple',
                'Titulo' => 'Acceso denegado',
                'Texto' => 'No tienes permisos para consultar el historial de movimientos.',
                'Tipo' => 'error'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        $dashboardUrl = defined('APP_URL') ? APP_URL . 'dashboard/' : '../';
        header('Location: ' . $dashboardUrl, true, 303);
        exit();
    }
}