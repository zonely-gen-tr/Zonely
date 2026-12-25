<?php

return [
    'value_bot_settings_endpoint' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($botSettingsEndpoint, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_panel_base_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($panelBaseUrl, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_current_site_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentSiteUserId, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
];
