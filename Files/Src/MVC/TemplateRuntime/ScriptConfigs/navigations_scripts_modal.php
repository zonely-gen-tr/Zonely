<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['popup_id'] = mvc_script_normalize(((int)$popup['id']), true);
    return $__config;
};
