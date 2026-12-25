<?php

return [
    'controller_url_bettings_bettings_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Bettings", "BettingsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_bettings_bettings_logs_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Bettings", "BettingsLogsController");
ZONELY_MVC_CODE,
    ],
    'controller_url_bettings_bettings_distribute_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Bettings", "BettingsDistributeController");
ZONELY_MVC_CODE,
    ],
    'controller_url_bettings_bettings_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Bettings", "BettingsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_bettings_bettings_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Bettings", "BettingsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_bettings_bettings_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Bettings", "BettingsAddController");
ZONELY_MVC_CODE,
    ],
];
