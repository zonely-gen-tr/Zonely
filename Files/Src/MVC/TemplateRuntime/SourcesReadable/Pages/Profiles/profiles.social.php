<?php

return [
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.social/headers/send_location\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.social/prepare/addons_csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_is_null_addons_social_addons_social_equal' => [
        'kind' => 'php',
        'code' => 'if (is_null($addons["social"]) || $addons["social"] == 1): ',
    ],
    'value_getprofiles_discord_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["discord"]; ',
    ],
    'value_getprofiles_location_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["location"]; ',
    ],
    'value_getprofiles_instagram_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["instagram"]; ',
    ],
    'value_getprofiles_facebook_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["facebook"]; ',
    ],
    'value_getprofiles_twitter_field_value' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["twitter"]; ',
    ],
    'value_getprofiles_signature' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["imza"]; ',
    ],
    'value_getprofiles_info' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["info"]; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'socialEdit\'); ',
    ],
    'end_is_null_addons_social_addons_social_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
