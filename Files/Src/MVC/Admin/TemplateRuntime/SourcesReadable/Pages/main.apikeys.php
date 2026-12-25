<?php

return [
    'run_admin_main_apikeys' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "apikeys");
ZONELY_MVC_CODE,
    ],
];
