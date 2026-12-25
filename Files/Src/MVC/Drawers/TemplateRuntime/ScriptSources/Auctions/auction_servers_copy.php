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
    'end_auction_servers_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'controller_url_auctions_auctions_servers_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Auctions", "AuctionsServersCopyController");
ZONELY_DRAWER_CODE,
    ],
];
