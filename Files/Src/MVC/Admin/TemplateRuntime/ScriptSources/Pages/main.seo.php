<?php

return [
    'run_admin_main_seo' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SEOSettings", "SEOSettingsListController")
ZONELY_MVC_CODE,
    ],
    'run_admin_main_seo_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SEOSettings", "SEOSettingsSaveController")
ZONELY_MVC_CODE,
    ],
];
