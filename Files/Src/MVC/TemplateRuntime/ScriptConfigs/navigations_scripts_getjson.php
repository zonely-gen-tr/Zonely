<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['addons_game'] = mvc_script_normalize((strtolower(trim((string)($addons["game"] ?? "")))), false);
    $__config['getsettings_ingameserver'] = mvc_script_normalize((addslashes((string)($getSettings["ingameServer"] ?? ""))), false);
    return $__config;
};
