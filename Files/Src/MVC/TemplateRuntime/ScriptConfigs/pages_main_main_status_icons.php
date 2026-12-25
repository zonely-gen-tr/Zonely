<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['status_statuschecklistcontroller_url'] = mvc_script_normalize((getControllers("Status", "StatusCheckListController")), false);
    return $__config;
};
