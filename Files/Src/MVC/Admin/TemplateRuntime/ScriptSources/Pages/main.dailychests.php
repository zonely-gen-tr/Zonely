<?php

return [
    'value_product_variant_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($productVariantMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_plugin_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($pluginServers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_daily_chests_daily_chests_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("DailyChests", "DailyChestsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_daily_chests_daily_chests_logs_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("DailyChests", "DailyChestsLogsController");
ZONELY_MVC_CODE,
    ],
    'controller_url_daily_chests_daily_chests_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("DailyChests", "DailyChestsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_daily_chests_daily_chests_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("DailyChests", "DailyChestsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_daily_chests_daily_chests_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("DailyChests", "DailyChestsAddController");
ZONELY_MVC_CODE,
    ],
];
