<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['logout_logoutusercontroller_url'] = mvc_script_normalize((json_encode(getControllers('Logout', 'LogoutUserController'))), true);
    return $__config;
};
