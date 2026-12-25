<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['login_loginaddcontroller_url'] = mvc_script_normalize((getControllers("Login", "LoginAddController")), false);
    return $__config;
};
