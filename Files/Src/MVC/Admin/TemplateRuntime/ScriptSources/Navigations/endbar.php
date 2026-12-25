<?php

return [
    'value_zonely_setup_endbar_initial_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($zonelySetupEndbarInitialStatus, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_admin_endbar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ZONELY_SETUP_ENDBAR_DEBUG ? "true" : "false";
ZONELY_MVC_CODE,
    ],
];
