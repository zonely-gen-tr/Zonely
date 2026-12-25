<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['hosting_hostingusergoldaddcontroller_url'] = mvc_script_normalize((getControllers("Hosting", "HostingUserGoldAddController")), false);
    $__config['hosting_hostinguseraddcontroller_url'] = mvc_script_normalize((getControllers("Hosting", "HostingUserAddController")), false);
    return $__config;
};
