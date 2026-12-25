<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['buys_productupgrade_url'] = mvc_script_normalize((getControllers("Buys", "ProductUpgrade")), false);
    return $__config;
};
