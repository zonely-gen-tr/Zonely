<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_skinurl'] = mvc_script_normalize((json_encode($skinUrl)), true);
    $__config['profileid'] = mvc_script_normalize(((int) $profileId), true);
    $__config['json_inventoryserversurl'] = mvc_script_normalize((json_encode($inventoryServersUrl, JSON_UNESCAPED_SLASHES)), true);
    $__config['json_inventoryfetchurl'] = mvc_script_normalize((json_encode($inventoryFetchUrl,   JSON_UNESCAPED_SLASHES)), true);
    return $__config;
};
