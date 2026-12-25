<?php

return [
    'privacy_notice' => ['kind'=>'php','code'=>''],
    'prepare_default_auth_background' => ['kind' => 'php', 'code' => '$headerBgUrl = mvc_settings_image_url((array)($getSettings ?? []), \'header\');'],
    'prepare_brandtitle_headerbgname_headerbgtype_headerbgurl_authlogourl' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) {
  load("/profile");
}

$brandTitle = $getSettings["team"];

$headerBgName = $getSettings["headerBg"] ?? \'\';
$headerBgType = $getSettings["headerBgType"] ?? \'\';

        $headerBgUrl = $getSettings["headerBg"] ? \'/Files/Assets/img/header/\' . $getSettings["headerBg"] . \'.\' . $getSettings["headerBgType"] : \'https://wallpapercg.com/media/ts_orig/33032.webp\';
$authLogoUrl = mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], \'logo\', \'logoType\', \'logo\');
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
    'if_get_id_get_token' => [
        'kind' => 'php',
        'code' => 'if (get("id") && get("token")) : ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.recover/prepare/csrf_get_check_token\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_checktoken_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($checkToken->rowCount() > 0) : ',
    ],
    'request_id_field_value' => [
        'kind' => 'php',
        'code' => 'echo get(\'id\'); ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.recover/csrf/recover_account_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'else_checktoken_rowcount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load("/login"); ',
    ],
    'end_checktoken_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_get_id_get_token' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'if_getsettings_maillogin_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["maillogin"] == 1): ',
    ],
    'end_getsettings_maillogin_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_usernamelogin_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["usernamelogin"] == 1): ',
    ],
    'end_getsettings_usernamelogin_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.recover/csrf/send_email_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'end_get_id_get_token' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
