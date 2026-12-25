<?php

if (!defined('ZONELY_MVC_HTTP_RUNTIME_READY')) {
    define('ZONELY_MVC_HTTP_RUNTIME_READY', true);
    if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
        session_start();
    }
    $projectRoot = defined('__ROOT__') ? rtrim((string) __ROOT__, '/\\') : dirname(__DIR__, 4);
    $controllersAll = $projectRoot . '/Files/Controllers/ControllersAll.php';
    if (is_file($controllersAll) && !function_exists('getControllers')) {
        if (!defined('ZONELY_CONTROLLERS_RUNTIME_ONLY'))
            define('ZONELY_CONTROLLERS_RUNTIME_ONLY', true);
        $bufferLevel = ob_get_level();
        ob_start();
        try {
            if (!defined('ZONELY_CONTROLLER_STARTED'))
                require $controllersAll;
        } finally {
            while (ob_get_level() > $bufferLevel)
                ob_end_clean();
        }
    }
    require_once __DIR__ . '/shared-functions.php';
    if (!defined('__ROOT__'))
        define('__ROOT__', $projectRoot);

    if (!function_exists('_css_fix_alpha_commas')) {
        function _css_fix_alpha_commas($css)
        {
            $css = (string) $css;
            return preg_replace_callback(
                '~\\b((?:rgba|hsla)\\(\\s*[^(),]+,\\s*[^(),]+,\\s*[^(),]+,\\s*)([01]),([0-9]+)(\\s*\\))~i',
                static function ($match) {
                    return $match[1] . $match[2] . '.' . $match[3] . $match[4];
                },
                $css
            );
        }
    }

    $db = $GLOBALS['REAL_PDO_DB'] ?? $GLOBALS['db'] ?? null;
    if ($db instanceof PDO) {
        $GLOBALS['db'] = $db;
        if (empty($GLOBALS['loggedDb']))
            $GLOBALS['loggedDb'] = $db;
        if (empty($GLOBALS['getSettings']) || !is_array($GLOBALS['getSettings'])) {
            $settingsQuery = $db->query('SELECT * FROM settings ORDER BY id DESC LIMIT 1');
            $GLOBALS['getSettings'] = $settingsQuery ? ($settingsQuery->fetch(PDO::FETCH_ASSOC) ?: []) : [];
        }
        if (empty($GLOBALS['getAccount']['id']) && function_exists('getIP')) {
            $loginToken = (string) ($_COOKIE['rememberMe'] ?? $_SESSION['login'] ?? '');
            if ($loginToken !== '') {
                $accountQuery = $db->prepare('SELECT A.*, ASe.loginToken FROM userslist A
                    INNER JOIN userssesions ASe ON A.id = ASe.userid
                    WHERE ASe.loginToken = ? AND ASe.created_ip = ? AND ASe.expiry_at > ?
                    ORDER BY ASe.id DESC LIMIT 1');
                $accountQuery->execute([$loginToken, getIP(), date('Y-m-d H:i:s')]);
                $GLOBALS['getAccount'] = $accountQuery->fetch(PDO::FETCH_ASSOC) ?: [];
            }
        }
    }
    $getAccount = $GLOBALS['getAccount'] ?? [];
    $getSettings = $GLOBALS['getSettings'] ?? [];
}

if (!function_exists('zonely_admin_endpoint_authorized')) {
    function zonely_admin_endpoint_authorized(array $account): bool
    {
        if (empty($account['id']) || !function_exists('getMergedPermissions'))
            return false;
        $permissions = json_decode((string) getMergedPermissions((int) $account['id']), true);
        return is_array($permissions) && count($permissions) > 0;
    }
}
