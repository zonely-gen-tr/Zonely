<?php

return [
    'controller_url_golds_golds_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Golds", "GoldsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_golds_golds_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Golds", "GoldsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_golds_golds_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Golds", "GoldsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_golds_golds_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Golds", "GoldsAddController");
ZONELY_MVC_CODE,
    ],
];
