<?php

return [
    'if_shop_product_list' => [
        'kind' => 'php',
        'code' => 'if (!isset($zonelyShopEditor)):',
    ],
    'if_shop_product_create' => [
        'kind' => 'php',
        'code' => 'if (($zonelyShopEditor ?? null) === "create"):',
    ],
    'end_if_shop_editor' => [
        'kind' => 'php',
        'code' => 'endif;',
    ],
    'prepare_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "products");
$shopAddons = json_decode((string) ($getSettings['addons'] ?? '{}'), true);
$addons = (is_array($shopAddons) ? $shopAddons : []) + ['smmPanel' => 0];

$zonelyAvailableProductVariants = [];
if (($zonelyShopEditor ?? null) === 'create') try {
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
    'if_get_target_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'product') :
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
$stmt = $db->query("SELECT * FROM productcategories ORDER BY parentID, name");
                                        $shopCategoryRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                        $catsById = [];
                                        foreach ($shopCategoryRows as $cat) {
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
    'run_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderCategoryTree($tree);
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop' => [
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
    'else_admin_main_shop' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getProduct["
                  details"];
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_secondary' => [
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
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_1_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["smmPanel"] != 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_stmt_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$shopCategoryRows ??= $db->query('SELECT * FROM productcategories ORDER BY parentID, name')->fetchAll(PDO::FETCH_ASSOC);

                                        $catsById = [];
                                        foreach ($shopCategoryRows as $cat) {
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
    'run_admin_main_shop_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderCategoryTree($tree);
ZONELY_MVC_CODE,
    ],
    'value_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $skinUrl;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                        $csrf = new CSRF('csrf-sessions', 'csrf-token');
                        echo $csrf->input('insertProducts');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shop_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_addons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$addons = json_decode($getSettings["addons"], true);
ZONELY_MVC_CODE,
    ],
    'prepare_skin_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$skinUrl = getControllers("Skin", "FullSkin") . "&player=Steve";
ZONELY_MVC_CODE,
    ],
];
