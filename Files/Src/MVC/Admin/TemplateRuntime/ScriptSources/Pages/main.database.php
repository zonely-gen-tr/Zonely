<?php

return [
    'value_database_manager_endpoints_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $databaseManagerEndpointsJson ?: '{}';
ZONELY_MVC_CODE,
    ],
    'value_database_manager_runtime_info_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $databaseManagerRuntimeInfoJson ?: '{}';
ZONELY_MVC_CODE,
    ],
    'value_database_manager_demo_mode_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $databaseManagerDemoModeJson;
ZONELY_MVC_CODE,
    ],
];
