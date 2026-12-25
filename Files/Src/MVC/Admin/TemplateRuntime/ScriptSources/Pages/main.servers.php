<?php

return [
    'controller_token_servers_websender_admin_check' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo \Zonely\MVC\Services\WebsenderAdminCheckGuard::token();
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_websender_admin_check' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo \Zonely\MVC\Services\WebsenderConnection::siteUrl((array)($getSettings ?? [])) . '/Files/Src/MVC/Http/Endpoints/websender-admin-check.php';
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_websender_check_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "WebsenderCheckController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_zonely_core_check_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ZonelyCoreCheckController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_zonely_core_five_mcheck_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ZonelyCoreFiveMCheckController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_gtavi_check_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "GtaViBridgeCheckController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_zonely_core_rust_check_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ZonelyCoreRustCheckController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_rcon_check_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "RconCheckController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_servers_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ServersListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_servers_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ServersReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_servers_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ServersDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_servers_servers_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ServersAddController");
ZONELY_MVC_CODE,
    ],
];
