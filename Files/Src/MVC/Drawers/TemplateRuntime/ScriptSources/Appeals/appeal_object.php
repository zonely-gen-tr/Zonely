<?php

return [
    'controller_url_appeals_appeals_object_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Appeals", "AppealsObjectListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_appeals_appeals_object_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Appeals", "AppealsObjectReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_appeals_appeals_object_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Appeals", "AppealsObjectDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
];
