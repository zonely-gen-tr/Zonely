<?php

return [
    'value_global_discount_expired' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $globalDiscountExpired ? 'true' : 'false';
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_product_discounts_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "ProductDiscountsAddController");
ZONELY_DRAWER_CODE,
    ],
];
