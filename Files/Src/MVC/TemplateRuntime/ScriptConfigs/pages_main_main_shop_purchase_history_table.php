<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['updates_updatesproductlistcontroller_url'] = mvc_script_normalize((getControllers("Updates", "UpdatesProductListController")), false);
    $__config['request_productid'] = mvc_script_normalize((get("productid")), false);
    return $__config;
};
