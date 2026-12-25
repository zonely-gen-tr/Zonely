<?php

return [
    'controller_url_auctions_auctions_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Auctions", "AuctionsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_auctions_auctions_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Auctions", "AuctionsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_auctions_auctions_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Auctions", "AuctionsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
