<?php

return [
    'controller_url_settings_general_settings_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode((!empty($getSettings["favicon"]) && !empty($getSettings["faviconType"])) ? "/Files/Assets/img/favicon/" . $getSettings["favicon"] . "." . $getSettings["faviconType"] . "?v=" . time() : "", JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode((string)($getSettings["team"] ?? "Zonely"), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode((string)($getSettings["slogan"] ?? ($getSettings["team"] ?? "Zonely")), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode((string)($getSettings["desc"] ?? ""), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_logo_anim_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($logoAnimHtml, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
ZONELY_MVC_CODE,
    ],
    'value_content_anim_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($contentAnimHtml, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
ZONELY_MVC_CODE,
    ],
    'value_palette_light' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(array_values(array_keys($paletteLight)));
ZONELY_MVC_CODE,
    ],
    'value_palette_dark' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(array_values(array_keys($paletteDark)));
ZONELY_MVC_CODE,
    ],
    'value_important_light' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(array_values(array_keys($importantLight)));
ZONELY_MVC_CODE,
    ],
    'value_important_dark' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(array_values(array_keys($importantDark)));
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'value_get_settings_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo mvc_asset_file_component($getSettings['logo'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_settings_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png');
ZONELY_MVC_CODE,
    ],
    'value_get_settings_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings['favicon'];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings['faviconType'];
ZONELY_MVC_CODE,
    ],
    'additional_controller_url_settings_general_settings_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sola kaydır"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Sağa kaydır"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Menü ekle"));
ZONELY_MVC_CODE,
    ],
    'value_admin_main_themes_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo addslashes(_("Menü ekle"));
ZONELY_MVC_CODE,
    ],
];
