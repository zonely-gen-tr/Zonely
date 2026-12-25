<?php

return [
    'controller_url_pays_pays_test_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Pays", "PaysTestController");
ZONELY_MVC_CODE,
    ],

    'controller_url_pays_pays_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Pays", "PaysListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_pays_pays_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Pays", "PaysAddController");
ZONELY_MVC_CODE,
    ],
    'controller_url_pays_pays_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Pays", "PaysReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_pays_pays_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Pays", "PaysDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
