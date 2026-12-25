<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['condition_themesarray_breadcrumbs_equal'] = (bool) ((int)($themesArray['breadcrumbs'] ?? 0) === 1);
    $__config['condition_addons_notifications_equal_addons_inboxes_equal'] = (bool) ((int)($addons["notifications"] ?? 0) === 1 || (int)($addons["inboxes"] ?? 0) === 1);
    $__config['condition_has_addons_ingame_addons_ingame_equal'] = (bool) (isset($addons['ingame']) && (int)$addons['ingame'] === 0);
    $__config['addons_launcher'] = mvc_script_normalize(((int)($addons['launcher'] ?? 0)), true);
    $__config['json_addons_game'] = mvc_script_normalize((json_encode((($addons['game'] ?? '') !== '' ? strtolower(trim((string)$addons['game'])) : 'minecraft'), JSON_UNESCAPED_UNICODE)), true);
    $__config['json_getsettings_team'] = mvc_script_normalize((json_encode(($getSettings['team'] ?? '') . ' • ', JSON_UNESCAPED_UNICODE)), true);
    $__config['headerprofile_headerprofilecontroller_url'] = mvc_script_normalize((json_encode(getControllers("HeaderProfile", "HeaderProfileController"), JSON_UNESCAPED_UNICODE)), true);
    $__config['json_getsettings_cashname'] = mvc_script_normalize((json_encode($getSettings["cashName"] ?? '', JSON_UNESCAPED_UNICODE)), true);
    return $__config;
};
