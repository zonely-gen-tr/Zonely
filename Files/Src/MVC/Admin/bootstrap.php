<?php

if (!defined('ZONELY_MVC_ADMIN_BOOTSTRAPPED')) {
    define('ZONELY_MVC_ADMIN_BOOTSTRAPPED', true);
    if (!defined('ZONELY_MVC_BOOTSTRAPPED'))
        require_once dirname(__DIR__) . '/bootstrap.php';
}
if (!function_exists('mvc_admin_renderer')) {
    function mvc_admin_renderer()
    {
        static $renderer = null;
        if ($renderer === null)
            $renderer = new \Zonely\MVC\Admin\Core\AdminRenderer(__DIR__);
        return $renderer;
    }
}
if (!function_exists('mvc_admin_compiled_path')) {
    function mvc_admin_compiled_path($legacyAdminFile)
    {
        return mvc_admin_renderer()->prepareLegacyPath($legacyAdminFile, false);
    }
}
if (!function_exists('mvc_admin_compiled_once')) {
    function mvc_admin_compiled_once($legacyAdminFile)
    {
        return mvc_admin_renderer()->prepareLegacyPath($legacyAdminFile, true);
    }
}
