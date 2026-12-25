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
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$product = $db->prepare("SELECT * FROM products WHERE id = ?");
$product->execute(array(get("id")));
$getProduct = $product->fetch();






$globalDiscountRate = max(0, min(100, (int)($getSettings["globaldiscounts"] ?? 0)));
$globalDiscountExpiry = trim((string)($getSettings["globaldiscountsexpiry_at"] ?? ""));

$globalDiscountIsPermanent = (
    $globalDiscountExpiry === ""
    || $globalDiscountExpiry === "1000-01-01 00:00:00"
);

$globalDiscountExpiryTimestamp = $globalDiscountIsPermanent
    ? false
    : strtotime($globalDiscountExpiry);

$globalDiscountExpired = !$globalDiscountIsPermanent && (
    $globalDiscountExpiryTimestamp === false
    || $globalDiscountExpiryTimestamp <= time()
);

$globalDiscountPanelEnabled = (
    $globalDiscountRate > 0
    && !$globalDiscountExpired
);
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_global_discount_panel_enabled' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (!$globalDiscountPanelEnabled) ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_global_discount_panel_enabled_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($globalDiscountPanelEnabled) ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_global_discount_panel_enabled_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (!$globalDiscountPanelEnabled) ? "display: none;" : "display: block;";
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscounts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscounts"] > 0) ? $getSettings["globaldiscounts"] : null;
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscountsexpiry_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscountsexpiry_at"] == '1000-01-01 00:00:00') ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscountsexpiry_at_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscountsexpiry_at"] != '1000-01-01 00:00:00') ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscountsexpiry_at_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscountsexpiry_at"] == '1000-01-01 00:00:00') ? "display: none;" : "display: block;";
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscountsexpiry_at_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscountsexpiry_at"] != '1000-01-01 00:00:00') ? $getSettings["globaldiscountsexpiry_at"] : null;
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscounts_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscountsProducts"] == "0") ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscounts_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscountsProducts"] != "0") ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscounts_product_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getSettings["globaldiscountsProductStatus"] != "0") ? "display: none;" : "display: block;";
ZONELY_DRAWER_CODE,
    ],
    'prepare_cid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$cid = "1323212";
                                $rawJson = ($getSettings['globaldiscountsProducts'] != 0)
                                    ? $getSettings['globaldiscountsProducts']
                                    : '';
ZONELY_DRAWER_CODE,
    ],
    'value_cid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $cid;
ZONELY_DRAWER_CODE,
    ],
    'value_settings_globaldiscounts_products_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getSettings['globaldiscountsProducts'] ?: '');
ZONELY_DRAWER_CODE,
    ],
    'value_cid_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $cid;
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                $csrf = new CSRF('csrf-sessions', 'csrf-token');
                echo $csrf->input('discount');
ZONELY_DRAWER_CODE,
    ],
];
