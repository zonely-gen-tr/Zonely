<?php

return [
    'if_get_product_category_gui' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($getProductCategory['gui']) :
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_gui' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode(
                            json_decode($getProductCategory['gui'], true)['icon'] ?? ''
                        );
ZONELY_DRAWER_CODE,
    ],
    'end_product_categories_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'controller_url_products_categories_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Products", "CategoriesCopyController");
ZONELY_DRAWER_CODE,
    ],
];
