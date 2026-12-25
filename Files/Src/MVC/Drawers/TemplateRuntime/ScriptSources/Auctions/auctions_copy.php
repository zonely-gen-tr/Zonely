<?php

return [
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'controller_url_auctions_auctions_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Auctions", "AuctionsCopyController");
ZONELY_MVC_CODE,
    ],
];
