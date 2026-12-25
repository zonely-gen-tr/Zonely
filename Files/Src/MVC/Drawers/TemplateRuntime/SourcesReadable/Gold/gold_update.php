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
$product = $db->prepare("SELECT * FROM golds WHERE id = ?");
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
echo $getNotifications["name"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications["hookType"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications["hookType"] == 2) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications["hookType"] == 3) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'run_gold_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications["hookType"] == 1) ? 'style="display: block;"' : 'style="display: none;";'
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["credit"];
ZONELY_MVC_CODE,
    ],
    'run_gold_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications["hookType"] == 2) ? 'style="display: block;"' : 'style="display: none;";'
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

                                                            $storedJson = json_decode($getNotifications['jsonProduct'] ?? '{}', true);

                                                            $selectedEntry = null;
                                                            foreach (['plugin_data', 'skin_data', 'cosmetic_data', 'normal'] as $group) {
                                                                if (!empty($storedJson[$group])) {
                                                                    $selectedEntry = reset($storedJson[$group]);
                                                                    break;
                                                                }
                                                            }

                                                            if ($selectedEntry !== null) {
                                                                $pid   = $selectedEntry['product_id'];
                                                                $order = $selectedEntry['order'] ?? null;
                                                                $selectedValue = $order !== null
                                                                    ? "{$pid}:{$order}"
                                                                    : (string)$pid;
                                                            } else {
                                                                $selectedValue = null;
                                                            }

                                                            $visited = [];
ZONELY_MVC_CODE,
    ],
    'run_gold_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderTree($tree, $prodsByCat, 0, $visited, $selectedValue);
ZONELY_MVC_CODE,
    ],
    'run_gold_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications["hookType"] == 3) ? 'style="display: block;"' : 'style="display: none;";'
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
    'value_get_notifications_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications["host"] == $getProductCategories["id"]) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_product_categories_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProductCategories["title"];
ZONELY_MVC_CODE,
    ],
    'end_loop_gold_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["gold"];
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
                    echo $csrf->input('updateGolds');
ZONELY_MVC_CODE,
    ],
    'end_if_gold_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
