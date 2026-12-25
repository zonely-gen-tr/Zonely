<?php

return [
    'value_group_catalog' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(json_encode($db->query('SELECT id, name FROM auctionservers ORDER BY CAST(row_order AS SIGNED), id')->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "auctions");
ZONELY_DRAWER_CODE,
    ],
    'prepare_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$servers = $db
                                ->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")
                                ->fetchAll(PDO::FETCH_ASSOC);
ZONELY_DRAWER_CODE,
    ],
    'loop_servers_as_srv' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($servers as $srv):
ZONELY_DRAWER_CODE,
    ],
    'value_srv_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($srv['id'], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'value_srv_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($srv['name'], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'end_loop_auction_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'csrf_insert_product_auctions_servers_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('insertProductAuctionsServers');
ZONELY_DRAWER_CODE,
    ],
];
