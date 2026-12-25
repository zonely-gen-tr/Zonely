<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['consultations_consultationsmainselecttionslistcontroller_url'] = mvc_script_normalize((getControllers("Consultations", "ConsultationsMainSectionsListController")), false);
    $__config['request_categories'] = mvc_script_normalize((get("categories")), false);
    return $__config;
};
