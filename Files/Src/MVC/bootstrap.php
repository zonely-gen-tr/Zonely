<?php

if (($_GET['main'] ?? '') === 'Handlers' &&
        ($_GET['container'] ?? '') === 'MainHandlers' &&
        ($_GET['zonely_websender_relay'] ?? '') === '1') {
    if (isset($db) && $db instanceof \PDO && !(($GLOBALS['db'] ?? null) instanceof \PDO)) {
        $GLOBALS['db'] = $db;
    }
    $GLOBALS['__ZONELY_WEBSENDER_CONTROLLER_RELAY__'] = true;
    require __DIR__ . '/Http/Endpoints/websender-relay.php';
    exit;
}

$zonelyMvcKernelReady = isset($GLOBALS['zonelyMvc']) &&
    is_object($GLOBALS['zonelyMvc']) &&
    method_exists($GLOBALS['zonelyMvc'], 'fragments');

if (!$zonelyMvcKernelReady && empty($GLOBALS['__ZONELY_MVC_BOOTING__'])) {
    $GLOBALS['__ZONELY_MVC_BOOTING__'] = true;
    if (!defined('ZONELY_MVC_BOOTSTRAPPED')) {
        define('ZONELY_MVC_BOOTSTRAPPED', true);
    }

    $mvcRoot = __DIR__;
    require_once $mvcRoot . '/Core/Autoloader.php';
    \Zonely\MVC\Core\Autoloader::register($mvcRoot);

    require_once $mvcRoot . '/Support/helpers.php';

    $mvcRouteValue = '';
    if (isset($route) && $route !== '') {
        $mvcRouteValue = (string) $route;
    } elseif (function_exists('get')) {
        $runtimeRoute = get('route');
        if ($runtimeRoute !== null) {
            $mvcRouteValue = (string) $runtimeRoute;
        }
    } elseif (isset($_GET['route'])) {
        $mvcRouteValue = (string) $_GET['route'];
    }

    $zonelyMvc = new \Zonely\MVC\Core\Kernel($mvcRoot);
    $GLOBALS['zonelyMvc'] = $zonelyMvc;
    $zonelyMvc->boot($mvcRouteValue);

    $mvcPreparedData = $zonelyMvc->context()->all();
    if (!empty($mvcPreparedData)) {
        extract($mvcPreparedData, EXTR_SKIP);
    }

    unset($GLOBALS['__ZONELY_MVC_BOOTING__']);
}

unset($zonelyMvcKernelReady);
