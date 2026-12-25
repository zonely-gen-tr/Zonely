<?php

return [
    'controller_url_products_coupons_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CouponsListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_coupons_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CouponsReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_coupons_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CouponsDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_coupons_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CouponsAddController");
ZONELY_DRAWER_CODE,
    ],
];
