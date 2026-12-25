<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_pagebrowsertitle'] = mvc_script_normalize((json_encode($pageBrowserTitle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    return $__config;
};
