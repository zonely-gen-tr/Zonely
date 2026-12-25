<?php

return [
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo mvc_asset_file_component($getSettings['logo'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png');
ZONELY_MVC_CODE,
    ],
    'controller_url_settings_general_settings_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Settings", "GeneralSettingsUpdateController");
ZONELY_MVC_CODE,
    ],
];
