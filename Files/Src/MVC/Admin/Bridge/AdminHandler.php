<?php

require_once dirname(__DIR__, 2) . '/Bridge/RuntimeOverride.php';

if (!function_exists('zonely_mvc_clean_admin_inspect_output')) {
    function zonely_mvc_clean_admin_inspect_output($html)
    {
        $html = (string) $html;

        $scriptBlocks = array();
        $working = function_exists('zonely_mvc_protect_script_blocks')
            ? zonely_mvc_protect_script_blocks($html, $scriptBlocks)
            : $html;

        $working = preg_replace('/<!--(?!\[if\b)[\s\S]*?-->/', '', $working);
        $working = preg_replace_callback('~<style\b([^>]*)>([\s\S]*?)</style>~i', function ($match) {
            if (preg_match('/\sdata-zonely-theme-inline="1"/i', $match[1]))
                return $match[0];
            return '<style' . $match[1] . '>' . mvc_strip_browser_asset_comments($match[2], 'css') . '</style>';
        }, $working);

        $html = function_exists('zonely_mvc_restore_script_blocks')
            ? zonely_mvc_restore_script_blocks($working, $scriptBlocks)
            : $working;

        $html = preg_replace_callback('~<script\b([^>]*)>([\s\S]*?)</script>~i', function ($match) {
            $attrs = (string) $match[1];
            if (preg_match('/\ssrc\s*=|\sdata-zonely-(?:theme-script|runtime-client)="1"/i', $attrs))
                return $match[0];
            if (preg_match('/\btype\s*=\s*(["\']?)([^"\'\s>]+)\1/i', $attrs, $typeMatch)) {
                $type = strtolower(trim((string) $typeMatch[2]));
                if ($type !== '' && strpos($type, 'javascript') === false && strpos($type, 'ecmascript') === false && $type !== 'module') {
                    return $match[0];
                }
            }
            return '<script' . $attrs . '>' . mvc_strip_browser_asset_comments($match[2], 'js') . '</script>';
        }, $html);
        return $html;
    }
}

if (!function_exists('zonely_mvc_admin_handler')) {
    function zonely_mvc_admin_handler()
    {
        if (!function_exists('zonelyExternalizeRenderedHeadStyles')) {
            function zonelyExternalizeRenderedHeadStyles($html)
            {
                return (string) $html;
            }
        }
        if (!isset($GLOBALS['getAccount']) || !is_array($GLOBALS['getAccount'])) {
            $GLOBALS['getAccount'] = [];
        }
        require_once dirname(__DIR__, 2) . '/Services/NavigationRuntime.php';
        \Zonely\MVC\Services\NavigationRuntime::prepare();
        extract($GLOBALS, EXTR_SKIP);

        $previousMain = isset($_GET['main']) ? $_GET['main'] : null;
        $previousContainer = isset($_GET['container']) ? $_GET['container'] : null;

        $_GET['main'] = 'Handlers';
        $_GET['container'] = 'AdminHandlers';

        $zonelyMvcOutputLevel = ob_get_level();
        ob_start();
        try {
            require dirname(__DIR__, 2) . '/Bridge/Runtime/AdminHandlers.payload.php';
            $zonelyMvcRenderedHtml = (string) ob_get_clean();
            $zonelyMvcRenderedHtml = str_replace('/Files/Assets/admin-panel/start-update.js?v=3.0.2',
                '/Files/Assets/admin-panel/start-update.js?v=3.0.3-r1', $zonelyMvcRenderedHtml);
            require_once dirname(__DIR__, 2) . '/Services/TrafficRuntime.php';
            require_once dirname(__DIR__, 2) . '/Services/FeatherMarkup.php';
            $html = zonely_mvc_clean_admin_inspect_output(\Zonely\MVC\Services\NavigationRuntime::html($zonelyMvcRenderedHtml));
            echo \Zonely\MVC\Services\TrafficRuntime::decorate(\Zonely\MVC\Services\FeatherMarkup::render($html), 'admin');
        } catch (\Throwable $zonelyMvcRenderError) {
            while (ob_get_level() > $zonelyMvcOutputLevel) {
                @ob_end_clean();
            }
            throw $zonelyMvcRenderError;
        } finally {
            if ($previousMain === null) {
                unset($_GET['main']);
            } else {
                $_GET['main'] = $previousMain;
            }
            if ($previousContainer === null) {
                unset($_GET['container']);
            } else {
                $_GET['container'] = $previousContainer;
            }
        }
    }
}
