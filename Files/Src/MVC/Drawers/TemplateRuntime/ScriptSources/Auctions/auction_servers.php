<?php

return [
    'controller_url_auctions_auctions_servers_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Auctions", "AuctionsServersListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_auctions_auctions_servers_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Auctions", "AuctionsServersAddController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_auctions_auctions_servers_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Auctions", "AuctionsServersReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_auctions_auctions_servers_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Auctions", "AuctionsServersDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_auctions_auctions_servers_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Auctions", "AuctionsServersAddController");
ZONELY_DRAWER_CODE,
    ],
];
