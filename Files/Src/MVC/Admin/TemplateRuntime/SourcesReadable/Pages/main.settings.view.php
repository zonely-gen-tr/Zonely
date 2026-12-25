<?php

return [
    'run_admin_main_settings_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "settings");
ZONELY_MVC_CODE,
    ],
];
