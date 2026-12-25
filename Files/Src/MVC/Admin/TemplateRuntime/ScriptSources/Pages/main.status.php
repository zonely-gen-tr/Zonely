<?php

return [
    'controller_url_status_status_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Status", "StatusListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_status_status_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Status", "StatusReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_status_status_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Status", "StatusDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_status_status_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Status", "StatusAddController");
ZONELY_MVC_CODE,
    ],
];
