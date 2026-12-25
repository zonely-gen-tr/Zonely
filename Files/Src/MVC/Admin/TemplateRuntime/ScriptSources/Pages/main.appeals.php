<?php

return [
    'controller_url_appeals_appeals_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Appeals", "AppealsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_appeals_appeals_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Appeals", "AppealsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_appeals_appeals_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Appeals", "AppealsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_appeals_appeals_object_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Appeals", "AppealsObjectReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_appeals_appeals_object_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Appeals", "AppealsObjectDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_appeals_appeals_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Appeals", "AppealsAddController");
ZONELY_MVC_CODE,
    ],
];
