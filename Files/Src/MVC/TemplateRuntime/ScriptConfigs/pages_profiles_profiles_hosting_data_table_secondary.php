<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['hosting_hostinguserlistcontroller_url'] = mvc_script_normalize((getControllers("Hosting", "HostingUserListController")), false);
    $__config['getsettings_pterodactyl_url'] = mvc_script_normalize(($getSettings["PTERODACTYL_URL"]), false);
    return $__config;
};
