<?php

return [
    'controller_url_supports_categories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "CategoriesListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_categories_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_categories_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "CategoriesReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_categories_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "CategoriesDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_categories_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
];
