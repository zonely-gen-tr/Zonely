<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.password-change/headers/send_location\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.password-change/prepare/addons_csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_has_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'if (isset($getAccount["discord_id"])) : ',
    ],
    'elseif_has_getaccount_google_avatar' => [
        'kind' => 'php',
        'code' => 'elseif (isset($getAccount["google_avatar"])) : ',
    ],
    'else_has_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_has_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'changePassword\'); ',
    ],
];
