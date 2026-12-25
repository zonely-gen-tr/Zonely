<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_afklisturl'] = mvc_script_normalize((json_encode($afkListUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), true);
    $__config['json_afkcreateurl'] = mvc_script_normalize((json_encode($afkCreateUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), true);
    $__config['json_afkdeleteurl'] = mvc_script_normalize((json_encode($afkDeleteUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), true);
    $__config['json_afkcommandurl'] = mvc_script_normalize((json_encode($afkCommandUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), true);
    return $__config;
};
