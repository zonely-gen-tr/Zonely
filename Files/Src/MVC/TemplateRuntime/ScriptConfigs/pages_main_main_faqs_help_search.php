<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    if (!function_exists('mvc_fragment')) { require_once __ROOT__ . '/Files/Src/MVC/bootstrap.php'; }
    $__mvcFragmentVars = mvc_fragment('Pages/Main/main.faqs/data/load_help_depth2', get_defined_vars());
    if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
    unset($__mvcFragmentVars);
    $__config['json_depth'] = mvc_script_normalize((json_encode($depth2)), true);
    return $__config;
};
