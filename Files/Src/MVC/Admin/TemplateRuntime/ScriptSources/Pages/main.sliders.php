<?php

return [
    'controller_url_sliders_sliders_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Sliders", "SlidersAddController");
ZONELY_MVC_CODE,
    ],
    'controller_url_sliders_sliders_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Sliders", "SlidersListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_sliders_sliders_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Sliders", "SlidersReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_sliders_sliders_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Sliders", "SlidersDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
