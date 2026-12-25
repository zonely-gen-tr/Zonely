<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['banneds_punishmentslistcontroller_url'] = mvc_script_normalize((getControllers("Banneds", "PunishmentsListController")), false);
    $__config['banneds_allpunishmentslistcontroller_url'] = mvc_script_normalize(getControllers("Banneds", "AllPunishmentsListController"), false);
    return $__config;
};
