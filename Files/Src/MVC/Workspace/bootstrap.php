<?php

if (!defined('ZONELY_MVC_WORKSPACE_BOOTSTRAPPED')) {
    define('ZONELY_MVC_WORKSPACE_BOOTSTRAPPED', true);
    require_once dirname(__DIR__) . '/Core/Autoloader.php';
    \Zonely\MVC\Core\Autoloader::register(dirname(__DIR__));
    \Zonely\MVC\Workspace\Core\Runtime::boot();
    require_once __DIR__ . '/Engine/runtime.php';
    if (!class_exists('ZonelyTemplateManager')) {
        require_once __DIR__ . '/Engine/TemplateManager.php';
    }
    if (!class_exists('ZonelyTemplateModuleManager')) {
        require_once __DIR__ . '/Engine/ModuleManager.php';
    }
}
