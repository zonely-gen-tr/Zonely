<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['creatoruiuid'] = mvc_script_normalize(($creatorUiUid), false);
    $__config['json_creatorcontrollerurl'] = mvc_script_normalize((json_encode($creatorControllerUrl, JSON_UNESCAPED_SLASHES)), true);
    $__config['json_creatorrolescontrollerurl'] = mvc_script_normalize((json_encode($creatorRolesControllerUrl, JSON_UNESCAPED_SLASHES)), true);
    $__config['json_creatorpublicrolecatalog'] = mvc_script_normalize((json_encode($creatorPublicRoleCatalog, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    $__config['creatoruiuid_primary'] = mvc_script_normalize(($creatorUiUid), false);
    $__config['creatoruiuid_tertiary'] = mvc_script_normalize(($creatorUiUid), false);
    return $__config;
};
