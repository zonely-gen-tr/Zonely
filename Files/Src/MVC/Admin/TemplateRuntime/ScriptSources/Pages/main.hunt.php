<?php

return [
    'controller_url_hunt_hunt_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Hunt", "HuntListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_hunt_hunt_logs_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Hunt", "HuntLogsController");
ZONELY_MVC_CODE,
    ],
    'controller_url_hunt_hunt_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Hunt", "HuntReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_hunt_hunt_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Hunt", "HuntDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_hunt_hunt_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Hunt", "HuntAddController");
ZONELY_MVC_CODE,
    ],
];
