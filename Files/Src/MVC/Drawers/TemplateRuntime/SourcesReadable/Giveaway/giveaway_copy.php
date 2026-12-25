<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM giveaway WHERE id = ?");
    $product->execute(array(get("id")));
    $getGiveaways = $product->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["name"];
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["description"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["image"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["image_type"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["image"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["image_type"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["limitedUsers"];
ZONELY_MVC_CODE,
    ],
    'prepare_query' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$query = $db->prepare("SELECT GP.*, A.* FROM giveawayproducts GP INNER JOIN userslist A ON A.id = GP.userid WHERE GP.hookID = ? ORDER BY GP.id ASC");
                    $query->execute(array(get("id")));
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategories = $db->query("SELECT id, name FROM productcategories");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_categories_as_get_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($productCategories as $getProductCategories):
ZONELY_MVC_CODE,
    ],
    'prepare_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT id, name FROM products WHERE categoryID = ?");
                                                                    $product->execute(array($getProductCategories["id"]));
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_as_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($product as $getProducts):
ZONELY_MVC_CODE,
    ],
    'value_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["id"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'request_id_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_product_categories_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategories = $db->query("SELECT * FROM hostingnodes");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_categories_as_get_product_categories_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($productCategories as $getProductCategories):
ZONELY_MVC_CODE,
    ],
    'value_get_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategories["id"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_categories_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategories["title"];
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'request_id_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_query_as_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($query as $getGiveawayProducts):
ZONELY_MVC_CODE,
    ],
    'extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(
    !empty($getGiveawayProducts['nick'])
        ? $getGiveawayProducts['nick']
        : $getGiveawayProducts['subname'] . ' ' . limitedSubNames(strip_tags($getGiveawayProducts['lastname']), 1),
    ENT_QUOTES,
    'UTF-8'
);
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["userid"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(
    !empty($getGiveawayProducts['nick'])
        ? $getGiveawayProducts['nick']
        : $getGiveawayProducts['subname'] . ' ' . limitedSubNames(strip_tags($getGiveawayProducts['lastname']), 1),
    ENT_QUOTES,
    'UTF-8'
);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] == 5) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] == 2) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] == 3) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] == 4) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] != 5) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["zonelyCredit"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["winners"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] != 1) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'prepare_product_categories_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategories = $db->query("SELECT id, name FROM productcategories");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_categories_as_get_product_categories_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($productCategories as $getProductCategories):
ZONELY_MVC_CODE,
    ],
    'prepare_product_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT id, name FROM products WHERE categoryID = ?");
                                                                        $product->execute(array($getProductCategories["id"]));
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_as_get_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($product as $getProducts):
ZONELY_MVC_CODE,
    ],
    'value_get_products_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["id"];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_products_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["licenseID"] == $getProducts["id"]) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_products_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["winners"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] != 2) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'prepare_product_categories_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategories = $db->query("SELECT * FROM hostingnodes");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_categories_as_get_product_categories_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($productCategories as $getProductCategories):
ZONELY_MVC_CODE,
    ],
    'value_get_product_categories_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategories["id"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["nodeID"] == $getProductCategories["id"]) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_product_categories_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategories["title"];
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["otherPrice"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["winners"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] != 3) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["gold"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["winners"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getGiveawayProducts["hookType"] != 4) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["name"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["imageURL"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["otherPrice"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayProducts["winners"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$data = json_decode($getGiveaways["servers"], true);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_data_as_get_giveaway_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($data as $getGiveawayServers):
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayServers['discord_id'];
ZONELY_MVC_CODE,
    ],
    'value_get_giveaway_servers_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveawayServers['discord_url'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'end_loop_giveaway_copy_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["startDate"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_giveaways_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGiveaways["expiry_at"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('copyGiveaways');
ZONELY_MVC_CODE,
    ],
    'end_if_giveaway_copy' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
