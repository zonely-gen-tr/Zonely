<?php

return [
    'controller_url_filters_filters_histories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Filters", "FiltersHistoriesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_filters_filters_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Filters", "FiltersController");
ZONELY_MVC_CODE,
    ],
    'controller_url_filters_filters_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Filters", "FiltersController");
ZONELY_MVC_CODE,
    ],
    'controller_url_filters_tebex_refund_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Filters", "TebexRefundController");
ZONELY_MVC_CODE,
    ],
];
