<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['condition_getaccount_id'] = (bool) ((is_array($getAccount ?? null) && !empty($getAccount['id'])) ? $getAccount['id'] : 0);
    $__config['condition_has_getaccount_discord_id_has_getaccount_google_avatar'] = (bool) (is_array($getAccount ?? null) && (isset($getAccount['discord_id']) || isset($getAccount['google_avatar'])));
    $__config['checkname_nickload_url'] = mvc_script_normalize((getControllers("CheckName", "NickLoad")), false);
    $__config['checkname_nickload_url_primary'] = mvc_script_normalize((getControllers("CheckName", "NickLoad")), false);
    return $__config;
};
