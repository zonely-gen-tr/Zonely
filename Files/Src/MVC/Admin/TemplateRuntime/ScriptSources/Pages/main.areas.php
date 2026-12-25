<?php

return [
    'controller_url_areas_areas_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Areas", "AreasListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_areas_areas_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Areas", "AreasReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_areas_areas_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Areas", "AreasDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_areas_areas_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Areas", "AreasAddController");
ZONELY_MVC_CODE,
    ],
];
