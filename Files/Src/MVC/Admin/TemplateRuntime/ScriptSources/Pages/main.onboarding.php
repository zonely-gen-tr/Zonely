<?php

return [
    'value_setup_initial_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($setupInitialStatus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_admin_main_onboarding' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ZONELY_SETUP_DEBUG ? "true" : "false";
ZONELY_MVC_CODE,
    ],
];
