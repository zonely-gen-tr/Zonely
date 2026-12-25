<?php

return [
    'controller_url_support_centers_support_center_categories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCenterCategoriesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_centers_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCentersListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_centers_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCentersReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_centers_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCentersDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_support_centers_support_centers_add_article_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SupportCenters", "SupportCentersAddArticleController");
ZONELY_MVC_CODE,
    ],
];
