<?php

return [
    'run_admin_main_reports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "reports");
ZONELY_MVC_CODE,
    ],
    'if_get_target_reports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") === 'reports') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") === 'getAll') :
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_reports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_reports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_reports_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_reports_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
