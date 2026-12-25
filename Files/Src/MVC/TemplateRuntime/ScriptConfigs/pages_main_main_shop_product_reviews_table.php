<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['reviews_reviewsproductlistcontroller_url'] = mvc_script_normalize((getControllers("Reviews", "ReviewsProductListController")), false);
    $__config['request_productid'] = mvc_script_normalize((get("productid")), false);
    return $__config;
};
