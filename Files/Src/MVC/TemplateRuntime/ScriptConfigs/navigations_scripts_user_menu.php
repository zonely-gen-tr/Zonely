<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['carts_cartsuserlist_url'] = mvc_script_normalize((getControllers("Carts", "CartsUserList")), false);
    return $__config;
};
