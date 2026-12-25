<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "products");
ZONELY_DRAWER_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_product_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$productCategory = $db->prepare("SELECT PC.* FROM auctionservers PC WHERE PC.id = ?");
    $productCategory->execute(array(get("id")));
    $getProductCategory = $productCategory->fetch();
ZONELY_DRAWER_CODE,
    ],
    'prepare_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$servers = $db
                                    ->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")
                                    ->fetchAll(PDO::FETCH_ASSOC);
                                $currentServer = $getProductCategory['server_id'] ?? null;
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
    'value_srv_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $srv['id'] == $currentServer ? 'selected' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_srv_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($srv['name'], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'end_loop_auction_servers_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getProductCategory['name'], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getProductCategory['content'], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory['image_id'];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory['image_type'];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory['image_id'];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory['image_type'];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_gui' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCategory['gui'] && json_decode($getProductCategory['gui'], true)['showInGame'] ?? 0) ? 'checked' : '';
ZONELY_DRAWER_CODE,
    ],
    'prepare_z' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($getProductCategory['gui']) {
                                                            $z = json_decode($getProductCategory['gui'], true);
                                                            echo htmlspecialchars($z['title'] ?? '', ENT_QUOTES);
                                                        }
ZONELY_DRAWER_CODE,
    ],
    'prepare_z_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($getProductCategory['gui']) {
                                                                                            $z = json_decode($getProductCategory['gui'], true);
                                                                                            echo htmlspecialchars($z['description'] ?? '', ENT_QUOTES);
                                                                                        }
ZONELY_DRAWER_CODE,
    ],
    'prepare_z_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($getProductCategory['gui']) {
                                                            $z = json_decode($getProductCategory['gui'], true);
                                                            echo htmlspecialchars($z['modelId'] ?? '', ENT_QUOTES);
                                                        }
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'csrf_copy_product_auctions_servers_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('copyProductAuctionsServers');
ZONELY_DRAWER_CODE,
    ],
    'end_auction_servers_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
