<?php

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/RuntimeOverride.php';
if (!function_exists('zonely_mvc_is_sandbox_demo_host')) {
    $__p2Unit = '@boot';
    require dirname(__DIR__, 3) . '/Controllers/ControllersAll.php';
}
if (zonely_mvc_is_sandbox_demo_host()) {
    require_once __DIR__ . '/Runtime/SandboxDemoRuntime.php';
}
if (!function_exists("p2_load_ZonelyGuestCheckout")) {
    $__p2Unit = "@boot";
    require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
}
\p2_load_ZonelyGuestCheckout();
if (!function_exists("p2_load_ZonelyBilling")) {
    $__p2Unit = "@boot";
    require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
}
\p2_load_ZonelyBilling();
require_once dirname(__DIR__) . '/Support/ThemePaletteBridge.php';

if (!function_exists('zonely_mvc_main_handler')) {
    function zonely_mvc_main_handler()
    {
        if (!isset($GLOBALS['getAccount']) || !is_array($GLOBALS['getAccount'])) {
            $GLOBALS['getAccount'] = [];
        }
        if (!isset($GLOBALS['themeName']) || !is_string($GLOBALS['themeName']) || trim($GLOBALS['themeName']) === '') {
            $GLOBALS['themeName'] = function_exists('mvc_active_theme_name') ? mvc_active_theme_name() : '';
        }
        require_once dirname(__DIR__) . '/Services/NavigationRuntime.php';
        $zonelyTiming_mvc_navigation = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_navigation') : 0;
        try {
            $navigationScope = \Zonely\MVC\Services\NavigationRuntime::prepare();
        } finally {
            if ($zonelyTiming_mvc_navigation)
                ZonelyRequestTiming::end('mvc_navigation', $zonelyTiming_mvc_navigation);
        }
        if ($navigationScope === 'admin') {
            require_once dirname(__DIR__) . '/Admin/Bridge/AdminHandler.php';
            zonely_mvc_admin_handler();
            return;
        }
        $routeDisabled = $navigationScope === 'disabled';
        if ($routeDisabled) {
            $_GET['route'] = $_REQUEST['route'] = 'main.page.error';
            header('Cache-Control: private, no-store');
            http_response_code(404);
        } else {
            if (($_GET['route'] ?? '') === 'entries.logout') {
                require_once dirname(__DIR__) . '/Services/AccountLogout.php';
                \Zonely\MVC\Services\AccountLogout::end($GLOBALS['db']);
                $home = zonely_mvc_is_sandbox_demo_host() && zonely_mvc_sandbox_demo_is_inner_preview()
                    ? '/?zsd_preview=1'
                    : '/';
                header('Cache-Control: private, no-store');
                header('Location: ' . $home, true, 303);
                return;
            }
        }

        if (($_GET['route'] ?? '') === 'main.user') {
            if (!headers_sent())
                header('Cache-Control: private, no-store');
            if (!zonelyPublicProfilesEnabled()) {
                $_GET['route'] = 'main.page.error';
                http_response_code(404);
            }
        }
        extract($GLOBALS, EXTR_SKIP);

        if (($_GET['route'] ?? '') === 'profiles.credits' &&
                ($_GET['action'] ?? '') === 'charge' &&
                ($_GET['guest-checkout'] ?? '') === '1' &&
                empty($getAccount['id']) &&
                ZonelyGuestCheckout::enabled((array) ($getSettings ?? []))) {
            header('Cache-Control: private, no-store');
            $GLOBALS['zonelyGuestOrderPayment'] = true;
        }

        if (!$routeDisabled &&
                ($_GET['route'] ?? '') === 'main.credits' &&
                in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true) &&
                empty($getAccount['id'])) {
            $_SESSION['next'] = '/credit/go';
            header('Cache-Control: private, no-store');
            header('Location: /login?next=%2Fcredit%2Fgo', true, 302);
            return;
        }

        $billingEnabled = ZonelyBilling::enabled((array) ($getSettings ?? []));
        if (($_GET['route'] ?? '') === ZonelyBilling::ROUTE) {
            header('Cache-Control: private, no-store');
            if (!$billingEnabled) {
                $_GET['route'] = $_REQUEST['route'] = 'main.page.error';
                $routeDisabled = true;
                http_response_code(404);
            } elseif (empty($getAccount['id'])) {
                header('Location: /login', true, 303);
                return;
            } else {
                require_once dirname(__DIR__, 3) . '/Middlewares/csrf/csrf.php';
                $GLOBALS['zonelyBillingCsrf'] = new CSRF('csrf-sessions', 'csrf-token');
                $GLOBALS['zonelyBillingProfile'] = ZonelyBilling::handleProfile($db, $getAccount, $GLOBALS['zonelyBillingCsrf']);
            }
        }
        if ($billingEnabled && ($_GET['route'] ?? '') === 'profiles.credits') {
            header('Cache-Control: private, no-store');
        }

        if (!headers_sent()) {
            header('Speculation-Rules: "/Files/Src/MVC/Http/Endpoints/speculation-rules.php"');
        }

        if (function_exists('mvc_theme_guard_report_maybe_serve') && mvc_theme_guard_report_maybe_serve()) {
            return;
        }

        if (function_exists('mvc_theme_asset_controller_maybe_serve') && mvc_theme_asset_controller_maybe_serve()) {
            return;
        }

        $entryPath = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
        if (in_array($entryPath, ['/login', '/register'], true) &&
                in_array($_GET['route'] ?? '', ['entries.login', 'entries.register'], true) &&
                ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' &&
                empty($getAccount['id']) &&
                empty($_SESSION['login'])) {
            if (zonely_mvc_is_sandbox_demo_host()) {
                require_once __DIR__ . '/SandboxDemoAuth.php';
                if (\Zonely\MVC\Bridge\SandboxDemoAuth::handle((array) ($getSettings ?? []))) {
                    return;
                }
            } else {
                $entryAddons = $getSettings['addons'] ?? [];
                if (is_string($entryAddons))
                    $entryAddons = json_decode($entryAddons, true);
                if ((int) ($entryAddons['ingame'] ?? 0) === 1 &&
                        strtolower(trim((string) ($entryAddons['game'] ?? $getSettings['game'] ?? ''))) === 'gtavi') {
                    header('Cache-Control: private, no-store');
                    header('Location: /cfx-router', true, 302);
                    return;
                }
            }
        }

        if (!$routeDisabled &&
                function_exists('zonely_mvc_sandbox_demo_should_render') &&
                zonely_mvc_sandbox_demo_should_render()) {
            if (!headers_sent())
                http_response_code(200);
            echo zonely_mvc_sandbox_demo_shell();
            return;
        }

        $zonelyProtectionPolicy = null;
        $zonelyProtectionTheme = function_exists('mvc_theme_current_name') ? mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? '');
        if ($zonelyProtectionTheme !== '' && class_exists('Zonely\MVC\Workspace\Services\ThemeProtectionService')) {
            $zonelyProtectionDomain = function_exists('mvc_request_domain') ? mvc_request_domain() : (string) ($_SERVER['HTTP_HOST'] ?? '');
            $zonelyTiming_mvc_protection = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_protection') : 0;
            try {
                $zonelyProtectionPolicy = \Zonely\MVC\Workspace\Services\ThemeProtectionService::runtimePolicy($zonelyProtectionTheme, $zonelyProtectionDomain);
            } finally {
                if ($zonelyTiming_mvc_protection)
                    ZonelyRequestTiming::end('mvc_protection', $zonelyTiming_mvc_protection);
            }
            if (!empty($zonelyProtectionPolicy['public']) && !empty($zonelyProtectionPolicy['encryptionEnabled']) && empty($zonelyProtectionPolicy['owner']) && empty($zonelyProtectionPolicy['authorized'])) {
                if (!headers_sent()) {
                    http_response_code(403);
                    header('Cache-Control: no-store, max-age=0');
                    header('X-Robots-Tag: noindex, nofollow');
                }
                echo ('<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . htmlspecialchars(\mvc_i18n_label('ui_cda118df1e556f42'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</title></head><body></body></html>');
                return;
            }
            if (!empty($zonelyProtectionPolicy['protectedDelivery']) && !headers_sent()) {
                header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
                header('Pragma: no-cache');
            }
        }

        $previousMain = isset($_GET['main']) ? $_GET['main'] : null;
        $previousContainer = isset($_GET['container']) ? $_GET['container'] : null;

        $_GET['main'] = 'Handlers';
        $_GET['container'] = 'MainHandlers';

        $zonelyHadBundleCapture = array_key_exists('__zonely_theme_request_bundle_capture', $GLOBALS);
        $zonelyOldBundleCapture = $zonelyHadBundleCapture ? $GLOBALS['__zonely_theme_request_bundle_capture'] : null;
        $zonelyHadRequestAssets = array_key_exists('__zonely_theme_request_assets', $GLOBALS);
        $zonelyOldRequestAssets = $zonelyHadRequestAssets ? $GLOBALS['__zonely_theme_request_assets'] : null;
        $GLOBALS['__zonely_theme_request_bundle_capture'] = true;
        $GLOBALS['__zonely_theme_request_assets'] = array();

        $zonelyThemeReadSnapshot = null;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
            $zonelyReadLocator = mvc_theme_locator();
            if (method_exists($zonelyReadLocator, 'beginRenderSnapshot')) {
                $zonelyThemeReadSnapshot = $zonelyReadLocator;
                $zonelyThemeReadSnapshot->beginRenderSnapshot();
            }
        }
        $zonelyMvcOutputLevel = ob_get_level();
        ob_start();
        try {
            $zonelyTiming_mvc_payload = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_payload') : 0;
            try {
                require __DIR__ . '/Runtime/MainHandlers.payload.php';
            } finally {
                if ($zonelyTiming_mvc_payload)
                    ZonelyRequestTiming::end('mvc_payload', $zonelyTiming_mvc_payload);
            }
            $zonelyMvcRenderedHtml = (string) ob_get_clean();
            if (function_exists('zonely_mvc_normalize_rendered_theme_identity')) {
                $zonelyTiming_mvc_identity = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_identity') : 0;
                try {
                    $zonelyMvcRenderedHtml = zonely_mvc_normalize_rendered_theme_identity($zonelyMvcRenderedHtml);
                } finally {
                    if ($zonelyTiming_mvc_identity)
                        ZonelyRequestTiming::end('mvc_identity', $zonelyTiming_mvc_identity);
                }
            }
            if (is_array($zonelyProtectionPolicy) && !empty($zonelyProtectionPolicy['protectedDelivery']) && !empty($zonelyProtectionPolicy['encryptionEnabled'])) {
                $guardDomain = strtolower((string) ($zonelyProtectionPolicy['domain'] ?? ''));
                $guardHash = 2166136261;
                for ($i = 0, $len = strlen($guardDomain); $i < $len; $i++) {
                    $guardHash ^= ord($guardDomain[$i]);
                    $guardHash = ($guardHash * 16777619) & 0xffffffff;
                }
                if ($guardHash < 0)
                    $guardHash += 4294967296;
                $guardReportUrl = function_exists('mvc_theme_guard_report_url') ? mvc_theme_guard_report_url($zonelyProtectionTheme, $zonelyProtectionPolicy) : '';
                $guardReportJs = json_encode((string) $guardReportUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                if (!is_string($guardReportJs))
                    $guardReportJs = '""';
                $guard = '<script data-zonely-license-host-guard="1">(function(){var E=' . sprintf('%u', $guardHash) . ',R=' . $guardReportJs . ';function H(v){v=String(v||"").toLowerCase().replace(/^www\./,"");var h=2166136261>>>0;for(var i=0;i<v.length;i++){h^=v.charCodeAt(i);h=Math.imul(h,16777619)>>>0;}return h>>>0;}if(H(location.hostname)!==E){if(R){var A=location.protocol==="file:"?"local-file":(location.hostname||"unknown"),U=R+"&attempt="+encodeURIComponent(A)+"&proto="+encodeURIComponent(location.protocol||"")+"&r="+Date.now(),S=false;try{if(navigator.sendBeacon)S=navigator.sendBeacon(U,"");}catch(e){}if(!S){try{var I=new Image();I.src=U+"&transport=image";}catch(e){}}}try{document.documentElement.innerHTML="";}catch(e){}setTimeout(function(){try{location.replace("about:blank");}catch(e){}},180);}})();</script>';
                if (stripos($zonelyMvcRenderedHtml, '<head') !== false)
                    $zonelyMvcRenderedHtml = preg_replace('/(<head\b[^>]*>)/i', '$1' . $guard, $zonelyMvcRenderedHtml, 1);
                else
                    $zonelyMvcRenderedHtml = $guard . $zonelyMvcRenderedHtml;
            }
            $zonelyTiming_mvc_bundles = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_bundles') : 0;
            try {
                $zonelyMvcRenderedHtml = zonely_mvc_bundle_public_theme_assets($zonelyMvcRenderedHtml);
            } finally {
                if ($zonelyTiming_mvc_bundles)
                    ZonelyRequestTiming::end('mvc_bundles', $zonelyTiming_mvc_bundles);
            }
            $zonelyTiming_mvc_palette = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_palette') : 0;
            try {
                $zonelyMvcRenderedHtml = zonely_mvc_inject_theme_palette(
                    $zonelyMvcRenderedHtml,
                    (array) ($getSettings ?? $GLOBALS['getSettings'] ?? []),
                    (string) ($themeName ?? $GLOBALS['themeName'] ?? '')
                );
            } finally {
                if ($zonelyTiming_mvc_palette)
                    ZonelyRequestTiming::end('mvc_palette', $zonelyTiming_mvc_palette);
            }
            $zonelyTiming_mvc_sections = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_sections') : 0;
            try {
                $zonelyMvcRenderedHtml = preg_replace(
                    '/<!--\s*ZONELY:SECTION\s+(?:BEGIN|END|BLOCK)\b[^>]*-->/i',
                    '',
                    (string) $zonelyMvcRenderedHtml
                );
            } finally {
                if ($zonelyTiming_mvc_sections)
                    ZonelyRequestTiming::end('mvc_sections', $zonelyTiming_mvc_sections);
            }
            if (function_exists('zonely_mvc_inject_sandbox_demo_runtime')) {
                $zonelyTiming_mvc_sandbox = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_sandbox') : 0;
                try {
                    $zonelyMvcRenderedHtml = zonely_mvc_inject_sandbox_demo_runtime(
                        $zonelyMvcRenderedHtml,
                        isset($_GET['route']) ? (string) $_GET['route'] : null
                    );
                } finally {
                    if ($zonelyTiming_mvc_sandbox)
                        ZonelyRequestTiming::end('mvc_sandbox', $zonelyTiming_mvc_sandbox);
                }
            }
            $zonelyTiming_mvc_navigation_html = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_navigation_html') : 0;
            try {
                $zonelyMvcRenderedHtml = \Zonely\MVC\Services\NavigationRuntime::html($zonelyMvcRenderedHtml);
            } finally {
                if ($zonelyTiming_mvc_navigation_html)
                    ZonelyRequestTiming::end('mvc_navigation_html', $zonelyTiming_mvc_navigation_html);
            }
            require_once dirname(__DIR__) . '/Services/AuditLogService.php';
            $zonelyTiming_mvc_audit = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_audit') : 0;
            try {
                \Zonely\MVC\Services\AuditLogService::maintenance();
            } finally {
                if ($zonelyTiming_mvc_audit)
                    ZonelyRequestTiming::end('mvc_audit', $zonelyTiming_mvc_audit);
            }
            require_once dirname(__DIR__) . '/Services/TrafficRuntime.php';
            $zonelyTiming_mvc_traffic = class_exists('ZonelyRequestTiming', false) ? ZonelyRequestTiming::begin('mvc_traffic') : 0;
            try {
                $zonelyMvcRenderedHtml = \Zonely\MVC\Services\TrafficRuntime::decorate($zonelyMvcRenderedHtml);
            } finally {
                if ($zonelyTiming_mvc_traffic)
                    ZonelyRequestTiming::end('mvc_traffic', $zonelyTiming_mvc_traffic);
            }
            if ($routeDisabled && !headers_sent())
                http_response_code(404);
            if (is_string($zonelyMvcRenderedHtml) && !$routeDisabled) {
                $guestCheckoutEnabled = empty($getAccount['id']) && ZonelyGuestCheckout::enabled((array) ($getSettings ?? []));
                if ($billingEnabled || $guestCheckoutEnabled || ($_GET['route'] ?? '') === 'profiles.credits') {
                    $zonelyMvcRenderedHtml = ZonelyBilling::assets($zonelyMvcRenderedHtml);
                }
                if ($guestCheckoutEnabled) {
                    $zonelyMvcRenderedHtml = ZonelyGuestCheckout::assets($zonelyMvcRenderedHtml);
                }
            }
            require_once dirname(__DIR__) . '/Services/FeatherMarkup.php';
            $zonelyMvcRenderedHtml = mvc_ghostcraft_preload_base_style((string) $zonelyMvcRenderedHtml);
            $zonelyMvcRenderedHtml = mvc_ghostcraft_optimize_storefront_images($zonelyMvcRenderedHtml);
            $zonelyMvcRenderedHtml = mvc_ghostcraft_share_spa_head($zonelyMvcRenderedHtml);
            $zonelyMvcRenderedHtml = mvc_ghostcraft_first_paint($zonelyMvcRenderedHtml, !empty($getAccount['id']));
            echo \Zonely\MVC\Services\FeatherMarkup::render($zonelyMvcRenderedHtml);
        } catch (\Throwable $zonelyMvcRenderError) {
            while (ob_get_level() > $zonelyMvcOutputLevel) {
                @ob_end_clean();
            }
            throw $zonelyMvcRenderError;
        } finally {
            if ($zonelyThemeReadSnapshot !== null)
                $zonelyThemeReadSnapshot->endRenderSnapshot();
            if ($zonelyHadBundleCapture)
                $GLOBALS['__zonely_theme_request_bundle_capture'] = $zonelyOldBundleCapture;
            else
                unset($GLOBALS['__zonely_theme_request_bundle_capture']);
            if ($zonelyHadRequestAssets)
                $GLOBALS['__zonely_theme_request_assets'] = $zonelyOldRequestAssets;
            else
                unset($GLOBALS['__zonely_theme_request_assets']);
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
