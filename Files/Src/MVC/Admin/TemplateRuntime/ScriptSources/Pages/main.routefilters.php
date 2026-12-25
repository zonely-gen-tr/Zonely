<?php

return [
    'controller_url_route_filters_route_filters_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("RouteFilters", "RouteFiltersListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_route_filters_route_filters_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("RouteFilters", "RouteFiltersReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_route_filters_route_filters_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("RouteFilters", "RouteFiltersDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_route_filters_route_filters_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("RouteFilters", "RouteFiltersAddController");
ZONELY_MVC_CODE,
    ],
];
