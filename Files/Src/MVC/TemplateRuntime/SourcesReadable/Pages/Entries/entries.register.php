<?php

return [
    'privacy_notice' => ['kind'=>'php','code'=>''],
    'privacy_open' => ['kind'=>'php','code'=>'if ((int) ($getSettings["registerStatus"] ?? 0) === 1):'],
    'privacy_close' => ['kind'=>'php','code'=>'else: echo \'<div class="developer-entry-form" role="status">\'.htmlspecialchars(_(\'Kayıtlar şu an kapalıdır.\'), ENT_QUOTES, \'UTF-8\').\'</div>\'; endif;'],
    'prepare_default_auth_background' => ['kind' => 'php', 'code' => '$headerBgUrl = mvc_settings_image_url((array)($getSettings ?? []), \'header\');'],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.register/data/load_addons\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_authspacoreurl_data_attr' => [
        'kind' => 'echo',
        'code' => ' \'\' ',
    ],
    'if_headerbgurl' => [
        'kind' => 'php',
        'code' => 'if ($headerBgUrl): ',
    ],
    'value_headerbgurl_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($headerBgUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_headerbgurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_brandtitle' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($brandTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_brandtitle_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($brandTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_authlogourl_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($authLogoUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_brandtitle_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($brandTitle, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_getsettings_namelastnameregister_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["namelastnameregister"] == 1): ',
    ],
    'end_getsettings_namelastnameregister_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_usernameregister_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["usernameregister"] == 1): ',
    ],
    'end_getsettings_usernameregister_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'loop_areas_as_area' => [
        'kind' => 'php',
        'code' => 'foreach ($areas as $area): ',
    ],
    'value_area_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($area[\'name\']) ',
    ],
    'if_area_is_required_equal' => [
        'kind' => 'php',
        'code' => 'if ((int)$area[\'is_required\'] === 1): ',
    ],
    'end_area_is_required_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_area_type_equal_text' => [
        'kind' => 'php',
        'code' => 'if ($area[\'type\'] === \'text\'): ',
    ],
    'value_area_id_field_name' => [
        'kind' => 'echo',
        'code' => ' (int)$area[\'id\'] ',
    ],
    'value_area_description_placeholder' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($area[\'description\']) ',
    ],
    'value_area_is_required' => [
        'kind' => 'echo',
        'code' => ' ((int)$area[\'is_required\'] === 1) ? \'required\' : \'\' ',
    ],
    'elseif_area_type_equal_number' => [
        'kind' => 'php',
        'code' => 'elseif ($area[\'type\'] === \'number\'): ',
    ],
    'value_area_id' => [
        'kind' => 'echo',
        'code' => ' (int)$area[\'id\'] ',
    ],
    'value_area_description' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($area[\'description\']) ',
    ],
    'value_area_is_required_primary' => [
        'kind' => 'echo',
        'code' => ' ((int)$area[\'is_required\'] === 1) ? \'required\' : \'\' ',
    ],
    'end_area_type_equal_text' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_areas_as_area' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'if_getsettings_turnstilestatus_equal' => [
        'kind' => 'php',
        'code' => '\\p2_load_ZonelyPrivacy(); if (\\ZonelyPrivacy::turnstileKey($getSettings) !== ""): ',
    ],
    'value_getsettings_turnstilesitekey_data_sitekey' => [
        'kind' => 'php',
        'code' => 'echo \\ZonelyPrivacy::h(\\ZonelyPrivacy::turnstileKey($getSettings)); ',
    ],
    'end_getsettings_turnstilestatus_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.register/csrf/register_user_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.register/prepare/register_has_source_tracker_register_has_hunt_source_tracker_enabled\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getsettings_turnstilestatus_equal_primary' => [
        'kind' => 'php',
        'code' => '\\p2_load_ZonelyPrivacy(); if (\\ZonelyPrivacy::turnstileKey($getSettings) !== ""): ',
    ],
    'end_getsettings_turnstilestatus_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
