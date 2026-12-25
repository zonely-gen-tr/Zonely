<?php

return [
    'controller_url_reviews_reviews_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Reviews", "ReviewsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_reviews_reviews_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Reviews", "ReviewsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_reviews_reviews_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Reviews", "ReviewsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
