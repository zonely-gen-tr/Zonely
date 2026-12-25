<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['recover_recoverupdatecontroller_url'] = mvc_script_normalize((getControllers("Recover", "RecoverUpdateController")), false);
    $__config['recover_recoveraddcontroller_url'] = mvc_script_normalize((getControllers("Recover", "RecoverAddController")), false);
    return $__config;
};
