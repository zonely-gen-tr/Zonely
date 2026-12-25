<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['carts_cartview_url'] = mvc_script_normalize((addslashes(getControllers('Carts', 'CartView'))), false);
    return $__config;
};
