<?php
require_once __DIR__.'/../I18n/Runtime.php';


if (!defined('ZONELY_MVC_DRAWERS_BOOTSTRAPPED')) {
    define('ZONELY_MVC_DRAWERS_BOOTSTRAPPED', true);

    require_once dirname(__DIR__) . '/Http/runtime.php';

    if (!class_exists('CSRF', false)) {
        $csrfBootstrap = rtrim((string)__ROOT__, '/\\') . '/Files/Middlewares/csrf/csrf.php';
        if (is_file($csrfBootstrap)) require_once $csrfBootstrap;
    }
    if (class_exists('CSRF') && (!isset($GLOBALS['csrf']) || !($GLOBALS['csrf'] instanceof CSRF))) {
        $GLOBALS['csrf'] = new CSRF('csrf-sessions', 'csrf-token');
    }

    $drawerRefererPath = (string)parse_url((string)($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_PATH);
    $adminDrawerRequest = strtolower((string)($_GET['scope'] ?? '')) === 'admin'
        || (bool)preg_match('~^/admin(?:/|$)~i', $drawerRefererPath);
    if ($adminDrawerRequest) {
        $GLOBALS['themeName'] = 'Admin';
    }

    $settings = isset($GLOBALS['getSettings']) && is_array($GLOBALS['getSettings'])
        ? $GLOBALS['getSettings'] : array();
    $addons = $settings['addons'] ?? array();
    if (is_string($addons)) {
        $decoded = json_decode($addons, true);
        $addons = is_array($decoded) ? $decoded : array();
    } elseif (!is_array($addons)) {
        $addons = array();
    }
    $GLOBALS['addons'] = $addons;
    $mvcBootstrap = dirname(__DIR__) . '/bootstrap.php';
    if (!defined('ZONELY_MVC_BOOTSTRAPPED') && is_file($mvcBootstrap)) {
        require_once $mvcBootstrap;
    }
    if (!isset($GLOBALS['themeName']) || trim((string)$GLOBALS['themeName']) === '') {
        $GLOBALS['themeName'] = function_exists('mvc_active_theme_name') ? mvc_active_theme_name() : '';
    }

    \Zonely\MVC\Drawers\Core\DrawerKernel::boot(__DIR__);
}

if (!function_exists('zonely_mvc_drawer_dispatch')) {
    function zonely_mvc_drawer_dispatch($key, $drawerScope = null)
    {
        $map = require __DIR__ . '/Config/drawers.php';
        $key = (string)$key;
        if (!isset($map[$key])) {
            http_response_code(404);
            return '';
        }

        $class = $map[$key]['controller'];
        if (!class_exists($class)) {
            http_response_code(500);
            return '';
        }

        if (class_exists('Zonely\\MVC\\TemplateRuntime\\RuntimeContext')) {
            \Zonely\MVC\TemplateRuntime\RuntimeContext::reset();
        }

        $scope = $GLOBALS;
        if (function_exists('mvc_data')) {
            $scope = array_merge($scope, (array)mvc_data());
        }
        $scope['_GET'] = $_GET;
        $scope['_POST'] = $_POST;
        $scope['_REQUEST'] = $_REQUEST;
        $scope['getSettings'] = $GLOBALS['getSettings'] ?? array();
        $scope['getAccount'] = $GLOBALS['getAccount'] ?? array();
        $scope['addons'] = $GLOBALS['addons'] ?? array();
        $scope['db'] = $GLOBALS['db'] ?? null;
        $scope['themeName'] = $GLOBALS['themeName'] ?? (function_exists('mvc_active_theme_name') ? mvc_active_theme_name() : '');

        $resolvedDrawerScope = strtolower(trim((string)$drawerScope));
        if ($resolvedDrawerScope !== 'admin') {
            $resolvedDrawerScope = 'theme';
            $referer = isset($_SERVER['HTTP_REFERER']) ? (string)$_SERVER['HTTP_REFERER'] : '';
            $refererPath = $referer !== '' ? (string)parse_url($referer, PHP_URL_PATH) : '';
            if ($refererPath !== '' && preg_match('~^/admin(?:/|$)~i', $refererPath)) {
                $resolvedDrawerScope = 'admin';
            }
        }
        $scope['__drawer_scope'] = $resolvedDrawerScope;

        try {
            $controller = new $class();
            return $controller->handle($scope);
        } catch (Throwable $error) {
            http_response_code(500);
            $errorRef = bin2hex(random_bytes(6));
            if (!headers_sent()) header('X-Zonely-Error-Ref: ' . $errorRef);
            error_log('[Zonely MVC Drawer] ref=' . $errorRef . ' key=' . $key . ': '
                . (string)$error);
            return '<div class="alert alert-danger" role="alert">'
                . \mvc_i18n_label('ui_913c9dfad27790d8') . htmlspecialchars($errorRef, ENT_QUOTES, 'UTF-8')
                . '</div>';
        }
    }
}
