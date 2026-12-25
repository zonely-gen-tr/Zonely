<?php

return [
    'run_admin_main_giveaways' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "giveaways");
ZONELY_MVC_CODE,
    ],
    'if_get_target_giveaway' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'giveaway') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'prepare_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$stmt = $db->query("
    SELECT id, parentID, name
    FROM productcategories
    ORDER BY parentID, row_order, name
  ");
                                  $catsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                  $byId = [];
                                  foreach ($catsRaw as $c) {
                                    $c['children'] = [];
                                    $byId[$c['id']] = $c;
                                  }
                                  $tree = [];
                                  foreach ($byId as $id => &$c) {
                                    if ((int)$c['parentID'] === 0) {
                                      $tree[$id] = &$c;
                                    } elseif (isset($byId[$c['parentID']])) {
                                      $byId[$c['parentID']]['children'][$id] = &$c;
                                    }
                                  }
                                  unset($c);

                                  $stmt = $db->query("
    SELECT id, name AS productName, categoryID, plugin_data, skin_data, cosmetic_data
    FROM products
  ");
                                  $allProds = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                  $prodsByCat = [];
                                  foreach ($allProds as $p) {
                                    $prodsByCat[(int)$p['categoryID']][] = $p;
                                  }

                                  renderTree($tree, $prodsByCat);
ZONELY_MVC_CODE,
    ],
    'prepare_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productCategories = $db->query("SELECT * FROM hostingnodes");
ZONELY_MVC_CODE,
    ],
    'loop_foreach_product_categories_as_get_product_categories' => [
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
    'end_loop_admin_main_giveaways' => [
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
            echo $csrf->input('insertGiveaways');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_giveaways' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_giveaways' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_giveaways_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_giveaways_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
