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
$productCategory = $db->prepare("SELECT PC.* FROM productcategories PC WHERE PC.id = ?");
    $productCategory->execute(array(get("id")));
    $getProductCategory = $productCategory->fetch();
ZONELY_DRAWER_CODE,
    ],
    'prepare_zonely_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$zonelyData = json_decode($getProductCategory["gui"] ?? '{}', true);
    $showInGame    = !empty($zonelyData["showInGame"]) ? true : false;
    $zonelyTitle   = htmlspecialchars($zonelyData["title"] ?? '', ENT_QUOTES);
    $zonelyDesc    = htmlspecialchars($zonelyData["description"] ?? '', ENT_QUOTES);
    $zonelyIcon    = htmlspecialchars($zonelyData["icon"] ?? '', ENT_QUOTES);
    $zonelyModelId = htmlspecialchars($zonelyData["modelId"] ?? '', ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getProductCategory["name"], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'prepare_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$stmt = $db->query("SELECT * FROM productcategories ORDER BY parentID, name");
                                            $flatCats = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                            $catsById = [];
                                            foreach ($flatCats as $cat) {
                                                $cat['children'] = [];
                                                $catsById[$cat['id']] = $cat;
                                            }
                                            $tree = [];
                                            foreach ($catsById as $id => $cat) {
                                                if (!empty($cat['parentID']) && isset($catsById[$cat['parentID']])) {
                                                    $catsById[$cat['parentID']]['children'][] = &$catsById[$id];
                                                } else {
                                                    $tree[] = &$catsById[$id];
                                                }
                                            }
ZONELY_DRAWER_CODE,
    ],
    'run_product_categories_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
renderCategoryTree($tree, 0, $getProductCategory["parentID"] ?? null);
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getProductCategory["content"], ENT_QUOTES);
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_id"];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_type"];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_id"];
ZONELY_DRAWER_CODE,
    ],
    'value_product_category_image_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCategory["image_type"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_show_in_game' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $showInGame ? 'checked' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_show_in_game_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $showInGame ? 'block' : 'none';
ZONELY_DRAWER_CODE,
    ],
    'value_zonely_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $zonelyTitle;
ZONELY_DRAWER_CODE,
    ],
    'value_zonely_desc' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $zonelyDesc;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_zonely_model_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $zonelyModelId;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'csrf_update_product_categories_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('updateProductCategories');
ZONELY_DRAWER_CODE,
    ],
    'end_product_categories_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
