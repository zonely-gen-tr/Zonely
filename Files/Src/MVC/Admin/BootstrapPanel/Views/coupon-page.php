<?php
require_once __ROOT__ . '/Files/Src/MVC/Drawers/bootstrap.php';
$couponContext = [
    'getAccount' => $account,
    'getAdmin' => $account,
    'getSettings' => $settings,
    'db' => $db,
    '__drawer_scope' => 'admin',
] + $GLOBALS;
$couponMarkup = \Zonely\MVC\Drawers\Core\DrawerKernel::instance()->renderer()->render('product_coupons', $couponContext);
$couponMarkup = preg_replace(
    '~<div id="drawer_coupons_list"[^>]*>~',
    '<div id="drawer_coupons_list" class="za-coupon-list">',
    $couponMarkup,
    1
) ?? $couponMarkup;
?>
<link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-table-controls.css?v=4">
<link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-coupons.css?v=1">
<section class="za-coupon-page">
    <?= $couponMarkup ?>
</section>
