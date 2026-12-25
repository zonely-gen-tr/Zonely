<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_next'] = mvc_script_normalize((json_encode($next)), true);
    return $__config;
};
