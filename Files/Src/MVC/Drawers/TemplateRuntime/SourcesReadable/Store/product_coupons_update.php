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
    'prepare_product_coupons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$productCoupons = $db->prepare("SELECT * FROM productcoupons WHERE id = ?");
    $productCoupons->execute(array(get("id")));
    $getProductCoupon = $productCoupons->fetch();
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCoupon["name"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_expiry_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["expiry_at"] == '1000-01-01 00:00:00') ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_expiry_at_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["expiry_at"] != '1000-01-01 00:00:00') ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_expiry_at_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["expiry_at"] == '1000-01-01 00:00:00') ? "display: none;" : "display: block;";
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_expiry_at_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["expiry_at"] != '1000-01-01 00:00:00') ? $getProductCoupon["expiry_at"] : null;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_piece' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["piece"] == 0) ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_piece_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["piece"] != 0) ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_piece_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["piece"] == 0) ? "display: none;" : "display: block;";
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_piece_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["piece"] != 0) ? $getProductCoupon["piece"] : null;
ZONELY_DRAWER_CODE,
    ],
    'if_get_product_coupon_piece_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($getProductCoupon["piece"] != 0) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_productcouponslasts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$productcouponslasts = $db->prepare("SELECT * FROM productcouponslasts WHERE coupon_id = ?");
                                    $productcouponslasts->execute(array($getProductCoupon["id"]));
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_piece_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (max($getProductCoupon["piece"] - $productcouponslasts->rowCount() . _(' adet'), 0));
ZONELY_DRAWER_CODE,
    ],
    'end_product_coupons_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_discount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getProductCoupon["discount"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["products"] == "0") ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_products_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon["products"] != "0") ? 'selected="selected"' : null;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_products_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($getProductCoupon['products'] == "0") ? 'display: none;' : 'display: block;';
ZONELY_DRAWER_CODE,
    ],
    'prepare_cid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$cid = get("id");
                                    $rawJson = ($getProductCoupon['products'] != 0)
                                        ? $getProductCoupon['products']
                                        : '';
ZONELY_DRAWER_CODE,
    ],
    'value_cid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $cid;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_product_coupon_products_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getProductCoupon['products'] ?: '');
ZONELY_DRAWER_CODE,
    ],
    'value_cid_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $cid;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'csrf_update_product_coupons_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('updateProductCoupons');
ZONELY_DRAWER_CODE,
    ],
    'end_product_coupons_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
