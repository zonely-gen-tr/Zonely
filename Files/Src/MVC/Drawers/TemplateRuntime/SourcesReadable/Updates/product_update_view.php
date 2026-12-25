<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
if (!isset($getAccount["id"])) {
    load("/404");
}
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
$productCategory = $db->prepare("SELECT U.*, P.*, U.id as guncellemeID, U.downloadURL as indirmeLink FROM updates U INNER JOIN products P ON U.productid = P.id WHERE U.id = ?");
    $productCategory->execute(array(get("id")));
    $getGremoryProducts = $productCategory->fetch();
ZONELY_DRAWER_CODE,
    ],
    'value_gremory_products_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts["name"];
ZONELY_DRAWER_CODE,
    ],
    'value_gremory_products_version' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts["version"];
ZONELY_DRAWER_CODE,
    ],
    'value_gremory_products_image_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts["image_id"] . '.' . $getGremoryProducts["image_type"];
ZONELY_DRAWER_CODE,
    ],
    'value_gremory_products_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts["content"];
ZONELY_DRAWER_CODE,
    ],
    'value_gremory_products_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts["name"];
ZONELY_DRAWER_CODE,
    ],
    'value_gremory_products_version_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts["version"];
ZONELY_DRAWER_CODE,
    ],
    'value_gremory_products_details' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getGremoryProducts["details"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                                        $csrf = new CSRF('csrf-sessions', 'csrf-token');
                                        echo $csrf->input('updateDownloads');
ZONELY_DRAWER_CODE,
    ],
    'end_product_update_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
