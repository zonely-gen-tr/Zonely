<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.credit-give/prepare/addons_csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.credit-give/headers/send_location\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_addons_creditgive_equal_not_has_addons_creditgive' => [
        'kind' => 'php',
        'code' => 'if ($addons["creditGive"] == 1 || !isset($addons["creditGive"])): ',
    ],
    'text_send' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["cashName"] . _(\' Gönder\'); ',
    ],
    'value_getsettings_cashname' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["cashName"]; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'sendCredit\'); ',
    ],
    'end_addons_creditgive_equal_not_has_addons_creditgive' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
