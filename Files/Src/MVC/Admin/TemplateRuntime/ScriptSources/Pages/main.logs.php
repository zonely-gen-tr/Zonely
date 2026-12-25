<?php

return [
    'controller_url_sqllogs_sqllogs_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SQLLogs", "SQLLogsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_sqllogs_sqllogs_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SQLLogs", "SQLLogsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_sqllogs_sqllogs_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SQLLogs", "SQLLogsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_logs_sql_logs_restore_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Logs', 'SqlLogsRestoreController');
ZONELY_MVC_CODE,
    ],
];
