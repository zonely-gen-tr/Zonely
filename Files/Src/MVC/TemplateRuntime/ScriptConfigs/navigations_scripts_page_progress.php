<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['licenses_licensesaddcontroller_url'] = mvc_script_normalize((getControllers("Licenses", "LicensesAddController")), false);
    $__config['banneds_bannedsaddcontroller_url'] = mvc_script_normalize((getControllers("Banneds", "BannedsAddController")), false);
    $__config['products_creditgivecontroller_url'] = mvc_script_normalize((getControllers("Products", "CreditGiveController")), false);
    return $__config;
};
