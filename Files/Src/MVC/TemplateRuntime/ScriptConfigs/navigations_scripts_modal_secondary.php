<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['condition_getsettings_installstatus_not_equal'] = (bool) ($getSettings["installStatus"] != 0);
    return $__config;
};
