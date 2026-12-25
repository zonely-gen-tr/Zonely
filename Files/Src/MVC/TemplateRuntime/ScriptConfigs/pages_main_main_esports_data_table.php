<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_zeisdetailpage'] = mvc_script_normalize((json_encode($zeIsDetailPage ? 'detail' : 'list', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    $__config['json_zetournament'] = mvc_script_normalize((json_encode($zeTournament, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    return $__config;
};
