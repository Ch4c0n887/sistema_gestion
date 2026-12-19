<?php

// Ruta base del sistema
const APP_URL = "/sistema_gestion/";

if (!defined('APP_PUBLIC_URL')) {
    $envPublicUrl = getenv('APP_PUBLIC_URL');
    if ($envPublicUrl !== false && trim($envPublicUrl) !== '') {
        define('APP_PUBLIC_URL', rtrim(trim($envPublicUrl), '/') . '/');
    } else {
        $forwardedHost  = trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_HOST'] ?? ''))[0]);
        $host           = $forwardedHost !== '' ? $forwardedHost : (string)($_SERVER['HTTP_HOST'] ?? '');
        $forwardedProto = strtolower(trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
        $isHttps        = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
                          || $forwardedProto === 'https';

        if ($host !== '') {
            define('APP_PUBLIC_URL', ($isHttps ? 'https' : 'http') . '://' . $host . APP_URL);
        } else {
            define('APP_PUBLIC_URL', 'http://localhost' . APP_URL);
        }
    }
}

const APP_NAME = "sistema_gestion";
const LANG = "es";

const APP_EMAIL = "";
const APP_ENAIL = APP_EMAIL;
const APP_PASSWORD = "";

const APP_COUNTRY = "";
const APP_ADDRESS = "";

const APP_FIELD_OBLIGATORY = '&nbsp;&nbsp;';

date_default_timezone_set("America/Caracas");

if (is_file(__DIR__ . '/audit.php')) {
    require_once __DIR__ . '/audit.php';
}