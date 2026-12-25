<?php

return [
    'run_admin_main_updates' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "upgrades");
ZONELY_MVC_CODE,
    ],
    'if_get_target_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'guncelleme') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'prepare_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategories = $db->query('SELECT id, name FROM productcategories')->fetchAll(PDO::FETCH_ASSOC);
$productsByCategory = [];
foreach ($db->query('SELECT id, name, categoryID FROM products')->fetchAll(PDO::FETCH_ASSOC) as $productRow) {
    $productsByCategory[$productRow['categoryID']][] = $productRow;
}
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
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $productsByCategory[$getCategories['id']] ?? [];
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
    'end_loop_admin_main_updates' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_updates_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');
            echo $csrf->input('insertUpdates');
ZONELY_MVC_CODE,
    ],
    'else_admin_main_updates' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_updates_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_updates' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_updates_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_updates_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_updates_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
