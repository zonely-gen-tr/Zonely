<?php

return [
    'prepare_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$settings = $db->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
$getSettings = $settings->fetch(PDO::FETCH_ASSOC) ?: [];
$addons = json_decode((string)($getSettings["addons"] ?? ''), true);
if (!is_array($addons)) $addons = [];
$addons += ['smmPanel' => 0];

$zonelyAvailableProductVariants = [];
try {
    $zonelyVariantStmt = $db->query("\n        SELECT\n            v.id,\n            v.name,\n            v.identifier,\n            v.type,\n            (\n                SELECT COUNT(*)\n                FROM variant_options vo\n                WHERE vo.variant_id = v.id\n            ) AS option_count\n        FROM variants v\n        ORDER BY\n            CASE WHEN v.row_order IS NULL THEN 1 ELSE 0 END,\n            v.row_order ASC,\n            v.id DESC\n    ");
    $zonelyAvailableProductVariants = $zonelyVariantStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $zonelyAvailableProductVariants = [];
}

$zonelyDecodeProductSalesValue = static function ($value) {
    if (is_array($value)) {
        return $value;
    }
    if (!is_string($value) || trim($value) === '') {
        return [];
    }
    $decoded = json_decode(html_entity_decode($value, ENT_QUOTES, 'UTF-8'), true);
    return is_array($decoded) ? $decoded : [];
};
ZONELY_MVC_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM products WHERE id = ?");
    $product->execute(array(get("id")));
    $getProduct = $product->fetch();
    $isMinecraft = ($getProduct["productType"] ?? 'software') === 'minecraft';
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_current_product_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isMinecraft ? 'minecraft' : 'software';
ZONELY_MVC_CODE,
    ],
    'prepare_account_info' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$accountInfo = $db->prepare("SELECT P.*, A.* FROM products P INNER JOIN userslist A ON A.id = P.developerID WHERE P.developerID = ?");
                        $accountInfo->execute(array($getProduct["developerID"]));
                        $getAccountInfo = $accountInfo->fetch();
ZONELY_MVC_CODE,
    ],
    'prepare_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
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
ZONELY_MVC_CODE,
    ],
    'run_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderCategoryTree($tree, 0, $getProduct["categoryID"] ?? null);
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'end_if_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'value_get_account_info' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(!empty($getAccountInfo['nick']) ? $getAccountInfo['nick'] : $getAccountInfo['subname'] . ' ' . limitedSubNames(strip_tags($getAccountInfo['lastname']), 1), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["developerID"];
ZONELY_MVC_CODE,
    ],
    'value_get_account_info_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(
                                                                !empty($getAccountInfo['nick'])
                                                                    ? $getAccountInfo['nick']
                                                                    : $getAccountInfo['subname'] . ' ' . limitedSubNames(strip_tags($getAccountInfo['lastname']), 1),
                                                                ENT_QUOTES,
                                                                'UTF-8'
                                                            );
ZONELY_MVC_CODE,
    ],
    'else_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_product_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["name"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["init"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["details"];
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_get_product_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["image_id"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["image_type"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["contents"];
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'request_id_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'request_id_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_get_product_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["versions"];
ZONELY_MVC_CODE,
    ],
    'request_id_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_get_product_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["tags"];
ZONELY_MVC_CODE,
    ],
    'request_id_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_get_product_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["gamemodes"];
ZONELY_MVC_CODE,
    ],
    'value_get_product_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["fork"];
ZONELY_MVC_CODE,
    ],
    'end_if_product_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] == 1):
ZONELY_MVC_CODE,
    ],
    'prepare_provider_options_endpoint' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$providerOptionsEndpoint = getControllers("SMM", "ProviderSelectOptionsController");
$providerServicesEndpoint = getControllers("SMM", "ProviderSelectServicesController");

$selectedServiceType = (isset($getProduct["service_type"]) && (string) $getProduct["service_type"] === "provider")
    ? "provider"
    : "manual";
$selectedProviderId = isset($getProduct["provider_id"]) ? (int) $getProduct["provider_id"] : 0;
$selectedProviderServiceId = isset($getProduct["provider_service_id"]) ? (string) $getProduct["provider_service_id"] : "";
$selectedMinQuantity = isset($getProduct["min_quantity"]) ? (string) $getProduct["min_quantity"] : "";
$selectedMaxQuantity = isset($getProduct["max_quantity"]) ? (string) $getProduct["max_quantity"] : "";
ZONELY_MVC_CODE,
    ],
    'value_selected_service_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($selectedServiceType, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_selected_provider_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedProviderId > 0 ? $selectedProviderId : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_provider_service_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($selectedProviderServiceId, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_selected_min_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($selectedMinQuantity, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_selected_max_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($selectedMaxQuantity, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_selected_service_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedServiceType === "manual" ? "selected" : "";
ZONELY_MVC_CODE,
    ],
    'value_selected_service_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedServiceType === "provider" ? "selected" : "";
ZONELY_MVC_CODE,
    ],
    'value_selected_min_quantity_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($selectedMinQuantity, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_selected_max_quantity_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($selectedMaxQuantity, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_if_product_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'request_id_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_get_product_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["paidFreeStatus"] == 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'value_get_product_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["paidFreeStatus"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'end_if_product_update_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'request_id_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["paidFreeStatus"] == 0) ? "display: none;" : "display: block;";
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["downloadURL"];
ZONELY_MVC_CODE,
    ],
    'additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["paidFreeStatus"] == 1) ? "display: none;" : "display: block;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["price"];
ZONELY_MVC_CODE,
    ],
    'extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountedPrice"] == 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountedPrice"] != 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountedPrice"] == 0) ? "display: none;" : "display: block;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountedPrice"] != 0) ? $getProduct["discountedPrice"] : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountexpiry_at"] == '1000-01-01 00:00:00') ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountexpiry_at"] != '1000-01-01 00:00:00') ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountexpiry_at"] == '1000-01-01 00:00:00') ? "display: none;" : "display: block;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["discountexpiry_at"] != '1000-01-01 00:00:00') ? $getProduct["discountexpiry_at"] : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["stock"] == -1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["stock"] == 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["stock"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["stock"] == -1) ? "display: none;" : "display: block;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["stock"] != -1) ? $getProduct["stock"] : null;
ZONELY_MVC_CODE,
    ],
    'prepare_product2' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product2 = $db->prepare("SELECT * FROM image WHERE productid = ?");
                                    $product2->execute([get("id")]);
                                    $mevcutResimler = $product2->fetchAll(PDO::FETCH_ASSOC);
                                    echo '<script>var mevcutResimler = ' . json_encode($mevcutResimler) . ';</script>';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_some_array' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$someArray = json_decode(str_replace('&quot;', '"', $getProduct["videos"]), true);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_some_array_as_key_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($someArray as $key => $value) :
ZONELY_MVC_CODE,
    ],
    'prepare_some_array2' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$someArray2 = json_decode(str_replace('&quot;', '"', $getProduct["videosImage"]), true);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_some_array2_as_key_values' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($someArray2 as $key => $values) :
ZONELY_MVC_CODE,
    ],
    'if_value_id_values_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($value["id"] == $values["id"]) :
ZONELY_MVC_CODE,
    ],
    'value_values' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $values["value"];
ZONELY_MVC_CODE,
    ],
    'value_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $value["value"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'end_if_product_update_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_loop_product_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["entry"];
ZONELY_MVC_CODE,
    ],
    'value_zonely_decode_product_sales_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(json_encode(array_values(array_unique(array_map('intval', $zonelyDecodeProductSalesValue($getProduct['variant_ids'] ?? $getProduct['variantIDs'] ?? $getProduct['variants'] ?? '[]')))), JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_zonely_decode_product_sales_value_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(json_encode($zonelyDecodeProductSalesValue($getProduct['product_questions'] ?? $getProduct['productQuestions'] ?? '[]'), JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_zonely_decode_product_sales_value_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(json_encode($zonelyDecodeProductSalesValue($getProduct['extra_services'] ?? $getProduct['extraServices'] ?? '[]'), JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_stmt_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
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
ZONELY_MVC_CODE,
    ],
    'run_product_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderCategoryTree($tree, 0, $getProduct["categoryID"] ?? null);
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] == 2) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] == 3) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] == 4) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] != 1) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'prepare_skin_data' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$skinData = json_decode($getProduct["skin_data"], true);
                        $selectedSkinAffiliation = $skinData[0] ?? [];
                        $cosmeticData = json_decode($getProduct["cosmetic_data"], true);
                        $selectedCosmetic = $cosmeticData[0] ?? [];
                        $jsonString = base64_decode((string) ($selectedSkinAffiliation["texture_value"] ?? ''), true);
                        $data = json_decode((string) $jsonString, true);
                        $textureUrl = (string) ($data['textures']['SKIN']['url'] ?? '');
                        $skinUrl = preg_match('~^https?://textures\.minecraft\.net/texture/[a-f0-9]+$~iD', $textureUrl)
                            ? preg_replace('~^http:~i', 'https:', $textureUrl) : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] != 2) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["name"];
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["image"];
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["details"];
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["price"];
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["discounted_price"];
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["discounted_price"];
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['stock_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['stock_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_skin_affiliation_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["stock"];
ZONELY_MVC_CODE,
    ],
    'additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['stock_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["sale_duration"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] != 3) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["name"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation["type"] ?? 'file') === 'file' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation["type"] ?? 'file') === 'name' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation["type"] ?? 'file') === 'file' ? 'd-none' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["mcname"];
ZONELY_MVC_CODE,
    ],
    'value_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $skinUrl;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["details"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["price"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["discounted_price"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["discounted_price"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['discount_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['stock_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['stock_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedSkinAffiliation["stock"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedSkinAffiliation['stock_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getProduct["gametype"] != 4) ? 'style="display:none;"' : null;
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedCosmetic["cosmetic_id"];
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedCosmetic["cosmetic_type"];
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic["name"]);
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedCosmetic["cosmetic_id"];
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedCosmetic["cosmetic_type"];
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic["details"]);
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic["price"]);
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic['discount_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic['discount_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedCosmetic["discounted_price"];
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic['discount_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selectedCosmetic["discounted_price"];
ZONELY_MVC_CODE,
    ],
    'value_selected_cosmetic_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic['discount_type'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'additional_value_selected_cosmetic' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic['stock_type'] === 'unlimited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_selected_cosmetic' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic['stock_type'] === 'limited') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_selected_cosmetic' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($selectedCosmetic['stock'] != 'limited') ? 'style="display:none;"' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id' => [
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
                    echo $csrf->input('updateProducts');
ZONELY_MVC_CODE,
    ],
    'prepare_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$servers = $db->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    $pluginData     = json_decode($getProduct["plugin_data"], true);
    $pluginFeatures = json_decode($getProduct["plugin_features"], true);
ZONELY_MVC_CODE,
    ],
    'prepare_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$skinUrl = getControllers("Skin", "FullSkin") . "&player=" . getMinecraftRealName($getAccount["id"]);
ZONELY_MVC_CODE,
    ],
    'end_if_product_update_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
