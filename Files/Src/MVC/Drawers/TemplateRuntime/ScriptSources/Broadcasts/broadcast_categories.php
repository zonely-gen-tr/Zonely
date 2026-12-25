<?php

return [
    'controller_url_broadcasts_categories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Broadcasts", "CategoriesListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_broadcasts_categories_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Broadcasts", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_broadcasts_categories_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Broadcasts", "CategoriesReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_broadcasts_categories_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Broadcasts", "CategoriesDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_broadcasts_categories_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Broadcasts", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
];
