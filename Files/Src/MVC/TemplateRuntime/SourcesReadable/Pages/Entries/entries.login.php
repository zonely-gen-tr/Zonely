<?php

return [
    'privacy_notice' => ['kind'=>'php','code'=>''],
    'prepare_default_auth_background' => ['kind' => 'php', 'code' => '$headerBgUrl = mvc_settings_image_url((array)($getSettings ?? []), \'header\');'],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.login/prepare/login_redirect_and_addons\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_next_field_value' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($next, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_authspacoreurl_data_attr' => [
        'kind' => 'echo',
        'code' => ' \'\' ',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Entries/entries.login.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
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
    'if_getsettings_maillogin_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["maillogin"] == 1): ',
    ],
    'value_host_field_value' => [
        'kind' => 'php',
        'code' => 'echo ""; ',
    ],
    'end_getsettings_maillogin_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_usernamelogin_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["usernamelogin"] == 1): ',
    ],
    'value_host' => [
        'kind' => 'php',
        'code' => 'echo ""; ',
    ],
    'end_getsettings_usernamelogin_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_host_primary' => [
        'kind' => 'php',
        'code' => 'echo ""; ',
    ],
    'if_not_empty_addons_remember_me_addons_remember_me' => [
        'kind' => 'php',
    'code' => 'if (ZonelyPrivacy::days($getSettings)>0): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.login/render/remember_me_checked\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'else_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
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
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.login/csrf/login_input\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_addons' => [
        'kind' => 'php',
        'code' => '
$addons = json_decode($getSettings["addons"] ?? "{}", true);
if (!is_array($addons)) $addons = [];

$znEnabled=\ZonelySocialPrivacy::bridgeSecret($getSettings)!=="" ? \ZonelyPrivacy::activeServices($znDb) : [];
if(!function_exists("addon_on")){
function addon_on(array $addons, array $keys): bool {
  foreach ($keys as $k) {
    if (isset($addons[$k]) && (int)$addons[$k] === 1) return true;
  }
  return false;
}
}
',
    ],
    'if_addon_on_addons_google_verify_google_verify_google' => [
        'kind' => 'php',
        'code' => 'if (!empty($znEnabled["google"]) && addon_on($addons, ["google-verify", "google_verify", "google"])): ',
    ],
    'end_addon_on_addons_google_verify_google_verify_google' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addon_on_addons_discord_verify_discord_verify_discord' => [
        'kind' => 'php',
        'code' => 'if (!empty($znEnabled["discord"]) && addon_on($addons, ["discord-verify", "discord_verify", "discord"])): ',
    ],
    'end_addon_on_addons_discord_verify_discord_verify_discord' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addon_on_addons_steam_verify_steam_verify_steam' => [
        'kind' => 'php',
        'code' => 'if (!empty($znEnabled["steam"]) && addon_on($addons, ["steam-verify", "steam_verify", "steam"])): ',
    ],
    'end_addon_on_addons_steam_verify_steam_verify_steam' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addon_on_addons_cfx_verify_cfx_verify_fivem' => [
        'kind' => 'php',
        'code' => 'if (!empty($znEnabled["cfx"]) && addon_on($addons, ["cfx-verify", "cfx_verify", "fivem-verify", "fivem_verify", "cfx"])): ',
    ],
    'end_addon_on_addons_cfx_verify_cfx_verify_fivem' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addon_on_addons_microsoft_verify_microsoft_verify_microsoft' => [
        'kind' => 'php',
        'code' => 'if (!empty($znEnabled["microsoft"]) && addon_on($addons, ["microsoft-verify", "microsoft_verify", "microsoft"])): ',
    ],
    'end_addon_on_addons_microsoft_verify_microsoft_verify_microsoft' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addon_on_addons_xbox_verify_xbox_verify_xbox' => [
        'kind' => 'php',
        'code' => 'if (!empty($znEnabled["xbox"]) && addon_on($addons, ["xbox-verify", "xbox_verify", "xbox"])): ',
    ],
    'end_addon_on_addons_xbox_verify_xbox_verify_xbox' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Entries/entries.login/prepare/register_has_source_tracker_register_has_hunt_source_tracker_enabled\', get_defined_vars());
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
    'if_get_token_get_id' => [
        'kind' => 'php',
        'code' => 'if (get(\'token\') && get(\'id\')): ',
    ],
    'end_get_token_get_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
