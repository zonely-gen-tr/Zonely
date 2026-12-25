<?php
require_once __DIR__.'/../../../I18n/Runtime.php';


return [
    'render_public_ui_runtime' => ['kind' => 'php', 'code' => 'require_once __ROOT__ . \'/Files/Src/MVC/Support/PublicThemeUi.php\'; echo zonely_public_ui_inline(\'runtime\');'],
    'render_public_ui_scroll' => ['kind' => 'php', 'code' => 'require_once __ROOT__ . \'/Files/Src/MVC/Support/PublicThemeUi.php\'; echo zonely_public_ui_inline(\'scroll\');'],
    'render_public_ui_components' => ['kind' => 'php', 'code' => 'require_once __ROOT__ . \'/Files/Src/MVC/Support/PublicThemeUi.php\'; echo zonely_public_ui_inline(\'components\');'],
    'render_public_ui_countries' => ['kind' => 'php', 'code' => 'require_once __ROOT__ . \'/Files/Src/MVC/Support/PublicThemeUi.php\'; echo zonely_public_ui_inline(\'countries\');'],
    'render_public_ui_widgets' => ['kind' => 'php', 'code' => 'require_once __ROOT__ . \'/Files/Src/MVC/Support/PublicThemeUi.php\'; echo zonely_public_ui_inline(\'widgets\');'],
    'value_ui_i18n_runtime' => ['kind'=>'php','code'=>'echo \\mvc_i18n_js_runtime();'],
    'value_i18n_language' => ['kind'=>'php','code'=>'echo htmlspecialchars(mvc_i18n_language_tag(), ENT_QUOTES, \'UTF-8\');'],
    'attr_page_layout' => [
        'kind' => 'php',
        'code' => 'echo \' data-zonely-page-layout="\' . ((!empty($zonelyIsHomeRequest) || ($route ?? null) === \'main.home\') ? \'home\' : \'inner\') . \'"\';',
    ],

    'value_initial_color_theme' => [
        'kind' => 'echo',
        'code' => 'json_encode(isset($themesArray[\'defaultTheme\']) ? ($themesArray[\'defaultTheme\'] == 2 ? \'dark\' : \'light\') : null)',
    ],
    'prepare_ztplinc' => [
        'kind' => 'php',
        'code' => '    if (($__ztplInc = mvc_theme_compiled_once(__ROOT__ . "/Files/Src/Views/Themes/" . $themeName . "/Navigations/titles.php")) !== null) { require $__ztplInc; }
    ',
    ],
    'if_zonelyhomepriorityimage_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($zonelyHomePriorityImage !== \'\'): ',
    ],
    'value_zonelyhomepriorityimage_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($zonelyHomePriorityImage, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_zonelyhomepriorityimage_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_zonelyishomerequest' => [
        'kind' => 'php',
        'code' => 'if ($zonelyIsHomeRequest): ',
    ],
    'else_zonelyishomerequest' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_zonelyishomerequest' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_zonelyishomerequest_primary' => [
        'kind' => 'php',
        'code' => 'if ($zonelyIsHomeRequest): ',
    ],
    'else_zonelyishomerequest_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_zonelyishomerequest_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_require_once' => [
        'kind' => 'php',
        'code' => '        { $__p2Unit = "Files/Handlers/ThemesHandlers.php"; require __ROOT__."/Files/Controllers/ControllersAll.php"; }
        ',
    ],
    'prepare_ovrixcashnameforcss' => [
        'kind' => 'php',
        'code' => '$ovrixCashNameForCss = addcslashes((string)($getSettings["cashName"] ?? \\mvc_i18n_label(\'ui_fe9db77b0dca2052\')), "\\\\\\"\\n\\r\\f"); ',
    ],
    'value_ovrixcashnameforcss' => [
        'kind' => 'echo',
        'code' => ' $ovrixCashNameForCss; ',
    ],
    'if_not_zonelyishomerequest' => [
        'kind' => 'php',
        'code' => 'if (!$zonelyIsHomeRequest): ',
    ],
    'end_not_zonelyishomerequest' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_headerbg' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["headerBg"]): ',
    ],
    'value_getsettings_headerbg' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["headerBg"]; ',
    ],
    'value_getsettings_headerbgtype' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["headerBgType"]; ',
    ],
    'end_getsettings_headerbg' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_themesarray_headersettings_equal' => [
        'kind' => 'php',
        'code' => 'if ($themesArray["headerSettings"] == 1): ',
    ],
    'if_themesarray_userheader_equal' => [
        'kind' => 'php',
        'code' => 'if ($themesArray["userHeader"] == 1): ',
    ],
    'else_themesarray_userheader_equal' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_themesarray_userheader_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_themesarray_headersettings_equal' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'if_themesarray_userheader_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($themesArray["userHeader"] == 0): ',
    ],
    'end_themesarray_userheader_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_themesarray_headersettings_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_ingame_game_ctagames' => [
        'kind' => 'php',
        'code' => '    $ingame = isset($addons[\'ingame\']) ? (int)$addons[\'ingame\'] : 0;
    $game   = strtolower(trim((string)($addons[\'game\'] ?? \'\')));

    $ctaGames = [\'csgo\', \'rust\', \'arksurvival\', \'garrysmod\', \'unturned\'];

    if ($ingame === 1 && in_array($game, $ctaGames, true)) : ',
    ],
    'end_prepare_ztplinc' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_has_adminstatus_addons_visitorsupport_equal' => [
        'kind' => 'php',
        'code' => 'if (!isset($adminStatus) && (int)($addons["visitorsupport"] ?? 0) === 1): ',
    ],
    'end_not_has_adminstatus_addons_visitorsupport_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getsettings_css' => [
        'kind' => 'php',
        'code' => 'echo $getSettings["css"]; ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Navigations/head/prepare/show_source_tracker_show_hunt_source_tracker_enabled\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_showsourcetracker' => [
        'kind' => 'php',
        'code' => 'if ($showSourceTracker): ',
    ],
    'end_showsourcetracker' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_showhunt' => [
        'kind' => 'php',
        'code' => 'if ($showHunt): ',
    ],
    'end_showhunt' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Navigations/head/prepare/show_cursor_cursor_host_cursor_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_showcursor' => [
        'kind' => 'php',
        'code' => 'if ($showCursor): ',
    ],
    'end_showcursor' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
