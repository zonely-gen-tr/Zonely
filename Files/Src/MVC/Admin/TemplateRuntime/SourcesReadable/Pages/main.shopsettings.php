<?php

return [
    'checked_hideCurrencySymbol' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_SETTING'
echo zonelyHideCurrencySymbol($getSettings ?? null) ? 'checked' : '';
ZONELY_SETTING,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "shopsettings");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
if (!function_exists("p2_load_ZonelyBilling")) { $__p2Unit = "@boot"; require __ROOT__."/Files/Controllers/ControllersAll.php"; } \p2_load_ZonelyBilling();
$csrf = new CSRF('csrf-sessions', 'csrf-token');
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ((int)($getSettings["directPurchaseStatus"] ?? 0) === 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'guest_direct_purchase_checked' => [
        'kind' => 'php',
        'code' => 'echo (int)($getSettings["guestDirectPurchaseStatus"] ?? 0) === 1 ? "checked" : "";',
    ],
    'billing_information_checked' => [
        'kind' => 'php',
        'code' => 'echo ZonelyBilling::enabled($getSettings ?? []) ? "checked" : "";',
    ],
    'guest_direct_purchase_hidden' => [
        'kind' => 'php',
        'code' => 'echo (int)($getSettings["directPurchaseStatus"] ?? 0) === 1 ? "" : "hidden";',
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["creditbonus"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["creditbonus"] == 0) ? "display: none;" : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["creditbonus"] != 0) ? $getSettings["creditbonus"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["minPay"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["maxPay"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["commission"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["commission"] == 0) ? "display: none;" : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["commission"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["cashback"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["cashback"] == 0) ? "display: none;" : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashback"];
ZONELY_MVC_CODE,
    ],
    'additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["shopURLStatus"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["shopURLStatus"] == 0) ? "display: none;" : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["shopURLStatus"] != 0) ? $getSettings["shopURL"] : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["popularProducts"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["filters"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo zonelyPriceDisplayDecimals($getSettings ?? []) === 0 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["phoneCheck"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["addressCheck"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["tcCheck"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["dtCheck"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["shopMailSend"] != 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings['licenseStatus'] === '1') ? null : "display: none;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["aidatStatus"] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'if_get_settings_license_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["licenseStatus"]):
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["aidatStatus"] === '1' && $getSettings["licenseStatus"] === '1') ? null : "display: none;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["aidatSuresi"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["aidatSuresi"] == 2) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["aidatSuresi"] == 3) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["aidatSuresi"] == 4) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["aidatStatus"] === '1' && $getSettings["licenseStatus"] === '1') ? null : "display: none;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["payAidat"];
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_shopsettings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateShopSettings');
ZONELY_MVC_CODE,
    ],
];
