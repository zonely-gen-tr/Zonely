<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['register_registeraddcontroller_url'] = mvc_script_normalize((getControllers("Register", "RegisterAddController")), false);
    return $__config;
};
