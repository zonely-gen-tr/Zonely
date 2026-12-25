<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['registerhassourcetracker'] = mvc_script_normalize(($registerHasSourceTracker ? 'true' : 'false'), true);
    $__config['registerhashunt'] = mvc_script_normalize(($registerHasHunt ? 'true' : 'false'), true);
    return $__config;
};
