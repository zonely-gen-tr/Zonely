<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "settings");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$host = $_SERVER['HTTP_HOST'] ?? 'default';
$domain = PremiumLocal::host($host);

$siteKey = strtolower(trim($host));
$siteKey = preg_replace('/[^a-z0-9._-]+/', '-', $siteKey);
$siteKey = trim($siteKey, '-.');
if ($siteKey === '') $siteKey = 'default';
$siteKey = substr($siteKey, 0, 120);

if (!function_exists('wafEndpointUrl')) {
    function wafEndpointUrl(string $container, string $siteKey): string
    {
        $base = function_exists('getControllers')
            ? getControllers("Waf", $container)
            : "/Files/Controllers/ControllersAll.php?main=Waf&container={$container}";
        $separator = strpos($base, '?') === false ? '?' : '&';
        return $base . $separator . 'site=' . urlencode($siteKey);
    }
}

$wafEndpoints = [
    'stats'        => wafEndpointUrl("WafDashboardStatsController", $siteKey),
    'guard'        => wafEndpointUrl("WafGuardController", $siteKey),
    'local' => PremiumLocal::get('waf') === '',
    'getSettings'  => wafEndpointUrl("WafDomainSettingsGetController", $siteKey),
    'saveSettings' => wafEndpointUrl("WafDomainSettingsSaveController", $siteKey),
    'discordTest'  => wafEndpointUrl("WafDiscordTestController", $siteKey),
];

$wafCsrfToken = $csrf->string('wafSettings');
ZONELY_MVC_CODE,
    ],
];
