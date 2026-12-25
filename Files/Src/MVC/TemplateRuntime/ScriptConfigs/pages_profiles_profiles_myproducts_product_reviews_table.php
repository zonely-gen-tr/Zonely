<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['reviews_reviewsuserlistcontroller_url'] = mvc_script_normalize((getControllers("Reviews", "ReviewsUserListController")), false);
    $__config['reviews_reviewsuserdeleteselectedcontroller_url'] = mvc_script_normalize((getControllers("Reviews", "ReviewsUserDeleteSelectedController")), false);
    return $__config;
};
