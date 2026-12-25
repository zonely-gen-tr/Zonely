<?php

return [
    'controller_url_suggestions_categories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Suggestions", "CategoriesListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_suggestions_categories_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Suggestions", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_suggestions_categories_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Suggestions", "CategoriesReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_suggestions_categories_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Suggestions", "CategoriesDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_suggestions_categories_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Suggestions", "CategoriesAddController");
ZONELY_DRAWER_CODE,
    ],
];
