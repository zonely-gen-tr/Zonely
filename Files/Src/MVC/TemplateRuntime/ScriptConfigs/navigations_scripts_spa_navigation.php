<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['getsettings_cashname'] = mvc_script_normalize((addslashes($getSettings["cashName"])), false);
    return $__config;
};
