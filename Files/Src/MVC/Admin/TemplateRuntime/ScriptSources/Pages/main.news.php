<?php

return [
    'controller_url_comments_comments_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Comments", "CommentsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_comments_comments_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Comments", "CommentsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_comments_comments_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Comments", "CommentsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_broadcasts_broadcasts_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("broadcasts", "broadcastsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_broadcasts_broadcasts_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("broadcasts", "broadcastsAddController");
ZONELY_MVC_CODE,
    ],
    'controller_url_broadcasts_broadcasts_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("broadcasts", "broadcastsCopyController");
ZONELY_MVC_CODE,
    ],
    'controller_url_broadcasts_broadcasts_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("broadcasts", "broadcastsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_broadcasts_broadcasts_edit_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("broadcasts", "broadcastsEditController");
ZONELY_MVC_CODE,
    ],
    'controller_url_broadcasts_broadcasts_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("broadcasts", "broadcastsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_broadcasts_broadcasts_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("broadcasts", "broadcastsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
