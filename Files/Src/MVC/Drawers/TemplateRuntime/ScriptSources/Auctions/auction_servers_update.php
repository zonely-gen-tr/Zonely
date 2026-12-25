<?php

return [
    'value_zonely_icon' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $zonelyIcon;
ZONELY_DRAWER_CODE,
    ],
    'controller_url_auctions_auctions_servers_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Auctions", "AuctionsServersUpdateController");
ZONELY_DRAWER_CODE,
    ],
];
