<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['logs_logslistcontroller_url'] = mvc_script_normalize((getControllers("Logs", "LogsListController")), false);
    return $__config;
};
