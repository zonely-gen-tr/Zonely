<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['setup_installcontroller_url'] = mvc_script_normalize((getControllers('Setup', 'InstallController')), false);
    return $__config;
};
