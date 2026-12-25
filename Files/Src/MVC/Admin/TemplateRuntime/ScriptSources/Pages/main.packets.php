<?php

return [
    'controller_url_packets_packets_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Packets", "PacketsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_packets_packets_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Packets", "PacketsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_packets_packets_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Packets", "PacketsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_packets_packets_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Packets", "PacketsAddController");
ZONELY_MVC_CODE,
    ],
];
