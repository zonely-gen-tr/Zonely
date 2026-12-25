<?php

return [
    'controller_url_carts_cart_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Carts", "CartView");
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings['cashName'];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings['cashName'];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings['cashName'];
ZONELY_MVC_CODE,
    ],
    'controller_url_buys_buy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Buys', 'Buy');
ZONELY_MVC_CODE,
    ],
    'if_get_products_software' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getProducts["software"]):
ZONELY_MVC_CODE,
    ],
    'end_if_packets_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
