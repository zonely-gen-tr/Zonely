<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$settingsRow = launcherFetchSettingsRow($db);
$configRow = launcherFetchConfigRow($db);
$profileToken = launcherEnsureProfileToken($db, $configRow);
$ingameServer = $settingsRow['ingameServer'] ?? '';
$primaryColor = $configRow['primary_color'] ?? '#18181B';
$secondaryColor = $configRow['secondary_color'] ?? '#23232A';
$accentColor = $configRow['accent_color'] ?? '#00D1FF';
$textColor = $configRow['text_color'] ?? '#FFFFFF';
$siteLogoPath = null;
if (!empty($settingsRow['logo']) && !empty($settingsRow['logoType'])) {
    $siteLogoPath = '/Files/Assets/img/logo/' . $settingsRow['logo'] . '.' . $settingsRow['logoType'];
}
$backgroundUrl = $configRow['background_path'] ?? '';
$versionsDecoded = json_decode($configRow['versions_json'] ?? '[]', true);
if (!is_array($versionsDecoded)) {
    $versionsDecoded = [];
}
$versionsJson = htmlspecialchars(json_encode($versionsDecoded, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
$downloadUrl = mvc_endpoint_url('launchercontrollers') . '?endpoint=LauncherBinaryAPI&zone=DownloadController';
ZONELY_MVC_CODE,
    ],
    'value_download_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $downloadUrl;
ZONELY_MVC_CODE,
    ],
    'value_versions_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $versionsJson;
ZONELY_MVC_CODE,
    ],
    'value_ingame_server' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($ingameServer);
ZONELY_MVC_CODE,
    ],
    'value_profile_token' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($profileToken);
ZONELY_MVC_CODE,
    ],
    'value_primary_color' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($primaryColor);
ZONELY_MVC_CODE,
    ],
    'value_secondary_color' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($secondaryColor);
ZONELY_MVC_CODE,
    ],
    'value_accent_color' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($accentColor);
ZONELY_MVC_CODE,
    ],
    'value_text_color' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($textColor);
ZONELY_MVC_CODE,
    ],
    'if_empty_background_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($backgroundUrl)):
ZONELY_MVC_CODE,
    ],
    'value_background_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($backgroundUrl);
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_launcher' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
