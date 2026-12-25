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
$product = $db->prepare("SELECT * FROM updates WHERE id = ?");
    $product->execute(array(get("id")));
    $getProduct = $product->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_account_info' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$accountInfo = $db->prepare("SELECT * FROM userslist WHERE id = ?");
                    $accountInfo->execute(array($getProduct["userid"]));
                    $getAccountInfo = $accountInfo->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategories = $db->query("SELECT * FROM productcategories");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_categories_as_get_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($productCategories as $getCategories) :
ZONELY_MVC_CODE,
    ],
    'value_get_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getCategories["name"];
ZONELY_MVC_CODE,
    ],
    'value_get_categories_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getCategories["id"];
ZONELY_MVC_CODE,
    ],
    'prepare_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM products WHERE categoryID = ?");
                                        $product->execute(array($getCategories["id"]));
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_as_get_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($product as $getProducts) :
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
    'end_loop_updates_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_loop_updates_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_product_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM products WHERE categoryID = ?");
                                $product->execute(array(0));
ZONELY_MVC_CODE,
    ],
    'if_product_row_count_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($product->rowCount() > 0) :
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_as_get_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($product as $getProducts) :
ZONELY_MVC_CODE,
    ],
    'value_get_products_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["id"];
ZONELY_MVC_CODE,
    ],
    'value_get_products_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (($getProducts["productid"] == $getProductCategories["id"]) ? 'selected="selected"' : null);
ZONELY_MVC_CODE,
    ],
    'value_get_products_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProducts["name"];
ZONELY_MVC_CODE,
    ],
    'end_loop_updates_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_if_updates_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["version"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["content"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["content"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["downloadURL"];
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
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
                    echo $csrf->input('updateUpdates');
ZONELY_MVC_CODE,
    ],
    'end_if_updates_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
