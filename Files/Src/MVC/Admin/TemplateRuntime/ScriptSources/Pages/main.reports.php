<?php

return [
    'controller_url_reports_reports_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Reports", "ReportsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_reports_reports_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Reports", "ReportsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_reports_reports_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Reports", "ReportsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
