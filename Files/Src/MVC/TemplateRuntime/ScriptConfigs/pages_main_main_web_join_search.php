<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_zewebclientrequesturi'] = mvc_script_normalize((json_encode($zeWebClientRequestUri, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), true);
    return $__config;
};
