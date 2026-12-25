<?php

return [
    'controller_url_products_categories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CategoriesListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_categories_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_categories_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CategoriesReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_categories_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CategoriesDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_categories_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
];
