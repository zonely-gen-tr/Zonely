<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['supports_supportsuserlistcontroller_url'] = mvc_script_normalize((getControllers("Supports", "SupportsUserListController")), false);
    $__config['supports_supportsuseraddcontroller_url'] = mvc_script_normalize((getControllers("Supports", "SupportsUserAddController")), false);
    return $__config;
};
