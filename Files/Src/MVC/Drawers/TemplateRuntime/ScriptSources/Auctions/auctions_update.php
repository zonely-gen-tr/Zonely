<?php

return [
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'controller_url_auctions_auctions_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Auctions", "AuctionsUpdateController");
ZONELY_MVC_CODE,
    ],
];
