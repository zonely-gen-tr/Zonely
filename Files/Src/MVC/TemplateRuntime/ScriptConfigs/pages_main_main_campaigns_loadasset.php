<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['targettimestamp'] = mvc_script_normalize(((int)$targetTimestamp), true);
    return $__config;
};
