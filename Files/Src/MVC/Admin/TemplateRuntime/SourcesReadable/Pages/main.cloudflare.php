<?php

return [
    'if_function_exists_get_merged_permissions_selected_get_merged_permis' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (function_exists('getMergedPermissionsSelected')) {
    getMergedPermissionsSelected($getAccount["id"], "addons");
}

if (!class_exists('CSRF')) {
    $zonelyCloudflareCsrfPath = defined('__ROOT__') ? (__ROOT__ . "/Files/Middlewares/csrf/csrf.php") : '';
    if ($zonelyCloudflareCsrfPath !== '' && is_file($zonelyCloudflareCsrfPath)) {
        require_once($zonelyCloudflareCsrfPath);
    }
}

$csrf = class_exists('CSRF') ? new CSRF('csrf-sessions', 'csrf-token') : null;

if (!function_exists('zonely_cloudflare_admin_controller_url')) {
    function zonely_cloudflare_admin_controller_url(string $container): string
    {
        if (function_exists('getControllers')) {
            return (string)getControllers('Cloudflare', $container);
        }

        return '/Files/Controllers/ControllersAll.php?' . http_build_query([
            'main' => 'Cloudflare',
            'container' => $container,
        ]);
    }
}

$cloudflareEndpoints = [
    'status' => zonely_cloudflare_admin_controller_url('status'),
    'connect' => zonely_cloudflare_admin_controller_url('connect'),
    'disconnect' => zonely_cloudflare_admin_controller_url('disconnect'),
    'sync' => zonely_cloudflare_admin_controller_url('sync'),
    'dnsList' => zonely_cloudflare_admin_controller_url('dns_list'),
    'dnsSave' => zonely_cloudflare_admin_controller_url('dns_save'),
    'dnsDelete' => zonely_cloudflare_admin_controller_url('dns_delete'),
    'cachePurge' => zonely_cloudflare_admin_controller_url('cache_purge'),
    'settingUpdate' => zonely_cloudflare_admin_controller_url('setting_update'),
    'guardbanUpdate' => zonely_cloudflare_admin_controller_url('guardban_update'),
    'guardbanAction' => zonely_cloudflare_admin_controller_url('guardban_action'),
    'minecraftPreview' => zonely_cloudflare_admin_controller_url('minecraft_preview'),
    'minecraftApply' => zonely_cloudflare_admin_controller_url('minecraft_apply'),
    'turnstile' => zonely_cloudflare_admin_controller_url('turnstile'),
];

$cloudflareTemplateParams = [
    'name' => 'Zonely Cloudflare Panel',
    'accountId' => '*',
    'zoneId' => 'all',
    'permissionGroupKeys' => json_encode([
        ['key' => 'zone', 'type' => 'read'],
        ['key' => 'dns', 'type' => 'edit'],
        ['key' => 'cache_purge', 'type' => 'purge'],
        ['key' => 'zone_settings', 'type' => 'edit'],
        ['key' => 'firewall_services', 'type' => 'edit'],
        ['key' => 'analytics', 'type' => 'read'],
    ], JSON_UNESCAPED_SLASHES),
];

$cloudflareTokenTemplateUrl = 'https://dash.cloudflare.com/profile/api-tokens?' . http_build_query($cloudflareTemplateParams);
$cloudflareEndpointsJson = json_encode($cloudflareEndpoints, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$cloudflareTokenTemplateJson = json_encode($cloudflareTokenTemplateUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$cloudflareCurrentHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$cloudflareCurrentHost = preg_replace('/:\d+$/', '', $cloudflareCurrentHost);
$cloudflareCurrentHostJson = json_encode($cloudflareCurrentHost, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf ? $csrf->input('cloudflareAction') : '';
ZONELY_MVC_CODE,
    ],
];
