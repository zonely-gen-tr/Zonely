<?php

return [
    'run_admin_main_seo' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "seo");
ZONELY_MVC_CODE,
    ],
];
