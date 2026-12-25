<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['banneds_warningslistcontroller_url'] = mvc_script_normalize((getControllers("Banneds", "WarningsListController")), false);
    return $__config;
};
