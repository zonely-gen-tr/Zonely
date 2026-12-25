<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['getaccount_id'] = mvc_script_normalize(((int)$getAccount['id']), true);
    $__config['json_output_content'] = mvc_script_normalize((json_encode((string)($getSettings['cashName'] ?? ''), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    $__config['pays_paysuserlistcontainer_url'] = mvc_script_normalize((getControllers("Pays", "PaysUserListContainer")), false);
    $__config['supports_supportsuserlistcontroller_url'] = mvc_script_normalize((getControllers("Supports", "SupportsUserListController")), false);
    $__config['usersview_userorderslistcontroller_url'] = mvc_script_normalize((getControllers("UsersView", "UserOrdersListController")), false);
    $__config['usersview_usercreditslistcontroller_url'] = mvc_script_normalize((getControllers("UsersView", "UserCreditsListController")), false);
    $__config['usersview_userappealslistcontroller_url'] = mvc_script_normalize((getControllers("UsersView", "UserAppealsListController")), false);
    $__config['usersview_usersessionslistcontroller_url'] = mvc_script_normalize((getControllers("UsersView", "UserSessionsListController")), false);
    return $__config;
};
