<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['request_id'] = mvc_script_normalize((addslashes(get('id'))), false);
    $__config['request_token'] = mvc_script_normalize((addslashes(get('token'))), false);
    return $__config;
};
