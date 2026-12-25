<?php

return [
    'value_ui_i18n_runtime' => ['kind'=>'php','code'=>'echo \\mvc_i18n_js_runtime();'],
    'value_admin_i18n_language' => ['kind'=>'php','code'=>'echo htmlspecialchars(mvc_i18n_language_tag(), ENT_QUOTES, \'UTF-8\');'],

    'render_admin_drawer_route_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$endpoints = require __ROOT__ . '/Files/Src/MVC/Config/endpoints.php';
$publicDrawers = [];
foreach ($endpoints as $entry) {
    if (!empty($entry['drawer']) && !empty($entry['public'])) {
        $publicDrawers[] = $entry['public'];
    }
}
echo '<script id="zonely-admin-drawer-endpoints" type="application/json">'
    . json_encode($publicDrawers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>';
ZONELY_MVC_CODE,
    ],
    'value_admin_navigation_context' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$__zonelyAdminNavigationContext = zonely_admin_navigation_context(
    is_array($getSettings ?? null) ? $getSettings : [],
    is_array($getAccount ?? null) ? $getAccount : [],
    is_array($getAdmin ?? null) ? $getAdmin : [],
    is_array($addons ?? null) ? $addons : [],
    $db ?? null
);
echo json_encode($__zonelyAdminNavigationContext, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
unset($__zonelyAdminNavigationContext);
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["desc"];
ZONELY_MVC_CODE,
    ],
    'value_site_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $siteURL;
ZONELY_MVC_CODE,
    ],
    'value_site_url_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $siteURL;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["team"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["favicon"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["faviconType"];
ZONELY_MVC_CODE,
    ],
];
