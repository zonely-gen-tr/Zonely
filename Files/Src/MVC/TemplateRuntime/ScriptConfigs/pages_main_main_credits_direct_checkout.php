<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['condition_remoteprovider_equal_shopier'] = (bool) ($remoteProvider === 'shopier');
    $__config['condition_remoteprovider_equal_tebex'] = (bool) ($remoteProvider === 'tebex');
    return $__config;
};
