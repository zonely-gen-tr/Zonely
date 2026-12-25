<?php

return [
    'run_admin_main_banneds' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "engellemeler");
ZONELY_MVC_CODE,
    ],
];
