<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['banneds_muteslistcontroller_url'] = mvc_script_normalize((getControllers("Banneds", "MutesListController")), false);
    return $__config;
};
