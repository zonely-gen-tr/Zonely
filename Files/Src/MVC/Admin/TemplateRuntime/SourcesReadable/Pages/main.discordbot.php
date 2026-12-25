<?php

return [
    'prepare_panel_scheme' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$panelScheme = getenv('ZONELY_PANEL_SCHEME');

if ($panelScheme) {
    $panelScheme = strtolower($panelScheme) === 'http' ? 'http' : 'https';
} else {
    $panelScheme = 'https';
}

$panelHost = getenv('ZONELY_PANEL_HOST');

if ($panelHost) {
    $panelHost = preg_replace('~^https?://~i', '', trim($panelHost));
}

if (empty($panelHost)) {
    $panelHost = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'zonely.gen.tr');
}

$panelBaseUrl = rtrim($panelScheme . '://' . $panelHost, '/');

$controllerBaseUrl = getenv('ZONELY_CONTROLLER_BASE') ?: 'https://zonely.gen.tr';
$controllerBaseUrl = preg_match('~^https?://~i', $controllerBaseUrl) ? $controllerBaseUrl : ('https://' . $controllerBaseUrl);
$controllerBaseUrl = rtrim($controllerBaseUrl, '/');

$botSettingsEndpoint = getenv('ZONELY_BOT_SETTINGS_ENDPOINT') ?: ($controllerBaseUrl . '/Files/Controllers/ControllersAll.php');

if (defined('ZONELY_PANEL_PREVIEW') && ZONELY_PANEL_PREVIEW) {
    $botSettingsEndpoint = '';
}

$currentSiteUserId = '';

if (isset($getAccount) && is_array($getAccount)) {
    $currentSiteUserId = trim((string)($getAccount['id'] ?? ''));
}
ZONELY_MVC_CODE,
    ],
];
