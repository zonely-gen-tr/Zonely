<?php

return [
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], 'logo', 'logoType', 'logo'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_MVC_CODE,
    ],
];
