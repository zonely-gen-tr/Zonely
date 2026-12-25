<?php

namespace Zonely\MVC\Services;

final class AccountStateRuntime
{
    public const VERSION = '20261202.3';

    public static function script(string $relative, string $bundle, string $source): string
    {
        require_once __DIR__ . '/SharedUiRuntime.php';
        $source = SharedUiRuntime::script($relative, $bundle, $source);
        if ($relative === 'Scripts/runtime-client.php' && $bundle === 'runtime') {
            require_once __DIR__ . '/AccountStatusBadge.php';
            $styles = file_get_contents(__DIR__ . '/../Views/Account/support.css') . "\n" . AccountStatusBadge::legacyStyles();
            $css = json_encode($styles, JSON_HEX_TAG | JSON_HEX_AMP);
            return $source . "\n" . file_get_contents(__DIR__ . '/../Views/Account/state.js')
                . "\n(function(){if(document.getElementById('zonely-shared-support-style'))return;var s=document.createElement('style');s.id='zonely-shared-support-style';s.textContent=" . $css . ";document.head.appendChild(s);})();\n";
        }
        if (strpos($source, 'function spaPrefetchKey(') !== false) {
            $needle = 'return url.origin + url.pathname + url.search;';
            $replacement = 'if (window.ZonelyAccountState && window.ZonelyAccountState.isDynamic(url)) return "";' . "\n        " . $needle;
            $source = str_replace($needle, $replacement, $source);
            return str_replace("document.addEventListener('zonely:auth-changed', function() {",
                "document.addEventListener('zonely:account-invalidated', function() {\n"
                    . "        __spaPrefetchCache.clear();\n"
                    . "        if (__spaPrefetchController) __spaPrefetchController.abort();\n"
                    . "    });\n    document.addEventListener('zonely:auth-changed', function() {", $source);
        }
        return $source;
    }
}
