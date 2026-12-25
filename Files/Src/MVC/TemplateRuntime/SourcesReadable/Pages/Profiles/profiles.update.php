<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.update/headers/send_location\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.update/prepare/addons_csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getaccount_email_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getAccount["email"]; ',
    ],
    'if_addons_privateavatars_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["privateAvatars"] == 1): ',
    ],
    'value_getaccount_id' => [
        'kind' => 'php',
        'code' => 'echo getUserAvatar($getAccount["id"]); ',
    ],
    'value_getaccount_id_primary' => [
        'kind' => 'php',
        'code' => 'echo getProfileHeader($getAccount["id"]); ',
    ],
    'value_getaccount_id_tertiary' => [
        'kind' => 'php',
        'code' => 'echo getProfileBody($getAccount["id"]); ',
    ],
    'end_addons_privateavatars_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_addonssettings_istfaon' => [
        'kind' => 'php',
        'code' => '        $addonsSettings = json_decode($getSettings["addons"], true);
        $isTfaOn = ($getAccount["tfa_status"] == 1);
        ',
    ],
    'if_addonssettings_tfa_status_equal' => [
        'kind' => 'php',
        'code' => 'if (($addonsSettings["tfa_status"] ?? 0) == 1): ',
    ],
    'value_istfaon' => [
        'kind' => 'php',
        'code' => 'echo $isTfaOn ? \'checked="checked"\' : null; ',
    ],
    'value_istfaon_css_class' => [
        'kind' => 'php',
        'code' => 'echo $isTfaOn ? \'is-on\' : \'\'; ',
    ],
    'value_istfaon_aria_checked' => [
        'kind' => 'php',
        'code' => 'echo $isTfaOn ? \'true\' : \'false\'; ',
    ],
    'end_addonssettings_tfa_status_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getaccount_realsubname_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getAccount["realsubname"]; ',
    ],
    'value_getaccount_lastname_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getAccount["lastname"]; ',
    ],
    'if_has_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'if (isset($getAccount["discord_id"])): ',
    ],
    'elseif_has_getaccount_google_avatar' => [
        'kind' => 'php',
        'code' => 'elseif (isset($getAccount["google_avatar"])): ',
    ],
    'else_has_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_has_getaccount_discord_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'updateuserslist\'); ',
    ],
];
