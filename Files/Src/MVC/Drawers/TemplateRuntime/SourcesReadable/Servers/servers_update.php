<?php

return [
    'value_websender_relay_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(\Zonely\MVC\Services\WebsenderConnection::siteUrl((array)($getSettings ?? [])), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'websender_server_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int) get('id');
ZONELY_MVC_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM plugin_servers WHERE id = ?");
    $product->execute(array(get("id")));
    $getNotifications = $product->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string) $getNotifications["name"], ENT_QUOTES, "UTF-8");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["plugin_id"] == 2 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["plugin_id"] == 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["plugin_id"] == 5 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["plugin_id"] == 3 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["plugin_id"] == 4 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string) $getNotifications["ip"], ENT_QUOTES, "UTF-8");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int) $getNotifications["port"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string) $getNotifications["password"], ENT_QUOTES, "UTF-8");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo in_array((int) $getNotifications["plugin_id"], [2, 3, 4], true) ? htmlspecialchars((string) $getNotifications["password"], ENT_QUOTES, "UTF-8") : "";
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateServers');
ZONELY_MVC_CODE,
    ],
    'end_if_servers_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
