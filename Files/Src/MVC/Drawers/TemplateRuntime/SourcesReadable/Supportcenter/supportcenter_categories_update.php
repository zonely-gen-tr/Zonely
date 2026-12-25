<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategory = $db->prepare("SELECT * FROM helptopics WHERE id = ?");
    $productCategory->execute(array(get("id")));
    $getProductCategory = $productCategory->fetch();
ZONELY_MVC_CODE,
    ],
    'value_get_product_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategory["name"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_category_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategory["color"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_category_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getProductCategory["description"], ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_get_product_category_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategory["image_id"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_category_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategory["image_type"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_category_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategory["image_id"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_category_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategory["image_type"];
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateCategories');
ZONELY_MVC_CODE,
    ],
    'end_if_supportcenter_categories_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
