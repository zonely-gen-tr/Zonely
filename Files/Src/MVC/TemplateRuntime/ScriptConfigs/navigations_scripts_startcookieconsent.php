<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['cclang'] = mvc_script_normalize((htmlspecialchars($ccLang, ENT_QUOTES, 'UTF-8')), false);
    $__config['getsettings_team'] = mvc_script_normalize((htmlspecialchars($getSettings['team'] ?? 'Zonely', ENT_QUOTES, 'UTF-8')), false);
    return $__config;
};
