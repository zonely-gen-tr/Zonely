<?php

return [
    'controller_url_support_centers_support_center_categories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCenterCategoriesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_center_categories_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCenterCategoriesAddController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_center_categories_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCenterCategoriesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_center_categories_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCenterCategoriesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_center_categories_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCenterCategoriesAddController");
ZONELY_MVC_CODE,
    ],
];
