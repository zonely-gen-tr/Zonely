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
    'controller_url_servers_websender_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo \Zonely\MVC\Services\WebsenderConnection::relayUrl((array)($getSettings ?? []));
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
    'controller_url_servers_servers_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Servers", "ServersUpdateController");
ZONELY_MVC_CODE,
    ],
];
