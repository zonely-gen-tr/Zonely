<?php

return [
    'run_if_function_exists_zonelyincludeoverrideforroute_basename' => [
        'kind' => 'php',
        'code' => '',
    ],
    'prepare_widgetsbytype_mvcfragmentvars_type_mvcfragmentvars_footerparents' => [
        'kind' => 'php',
        'code' => 'if (!isset($GLOBALS[\'__WIDGETS_BY_TYPE__\'])) {
    $widgetsByType = [];
    try {
$__mvcFragmentVars = mvc_fragment(\'Navigations/footer/data/load_widget_rows\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        if ($widgetRows) {
            foreach ($widgetRows as $row) {
                if ((int)($row[\'is_passive\'] ?? 0) === 1) continue;
                $type = trim((string)($row[\'widget_type\'] ?? \'\'));
                if ($type !== \'\') $widgetsByType[$type] = true;
            }
        }
    } catch (Exception $e) {
    }
    $GLOBALS[\'__WIDGETS_BY_TYPE__\'] = $widgetsByType;
}

if (!function_exists(\'isWidgetActive\')) {
    function isWidgetActive($type)
    {
        return !empty(($GLOBALS[\'__WIDGETS_BY_TYPE__\'] ?? [])[$type]);
    }
}
$__mvcFragmentVars = mvc_fragment(\'Navigations/footer/data/load_footer_menus\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);


$footerParents  = array_values(array_filter($footermenus, static fn($m) => empty($m[\'parent_id\'])));
$footerChildren = array_values(array_filter($footermenus, static fn($m) => !empty($m[\'parent_id\'])));
$footerChildMap = [];
foreach ($footerChildren as $child) {
    $footerChildMap[(int)$child[\'parent_id\']][] = $child;
}

if (!function_exists(\'znFooterSocialUrl\')) {
    function znFooterSocialUrl($value, $platform)
    {
        $value = trim((string)$value);
        if ($value === \'\' || $value === \'#\') return null;
        $value = html_entity_decode($value, ENT_QUOTES, \'UTF-8\');
        if (preg_match(\'~^https?://~i\', $value)) return $value;
        if (substr($value, 0, 2) === \'//\') return \'https:\' . $value;

        $handle = ltrim($value, \'@\');
        switch ($platform) {
            case \'facebook\': return \'https://facebook.com/\' . $handle;
            case \'twitter\': return \'https://x.com/\' . $handle;
            case \'instagram\': return \'https://instagram.com/\' . $handle;
            case \'youtube\': return \'https://youtube.com/\' . $handle;
            case \'discord\': return \'https://discord.gg/\' . $handle;
        }

        return null;
    }
}

$socialMap = [
    \'youtube\'   => [\'label\' => \'YouTube\', \'icon\' => \'youtube\'],
    \'facebook\'  => [\'label\' => \'Facebook\', \'icon\' => \'facebook\'],
    \'twitter\'   => [\'label\' => \'X\', \'icon\' => \'twitter\'],
    \'discord\'   => [\'label\' => \'Discord\', \'icon\' => \'message-circle\'],
    \'instagram\' => [\'label\' => \'Instagram\', \'icon\' => \'instagram\'],
];

$socialItems = [];
foreach ($socialMap as $key => $meta) {
    $url = znFooterSocialUrl($getSettings[$key] ?? \'\', $key);
    if ($url) {
        $socialItems[] = [
            \'url\' => $url,
            \'label\' => $meta[\'label\'],
            \'icon\' => $meta[\'icon\']
        ];
    }
}


if (!function_exists(\'znOrvixFooterIcon\')) {
    function znOrvixFooterIcon($icon, $label = \'\', $link = \'\'): string
    {
        $raw = strtolower(trim((string)$icon));
        $name = \'\';

        if (preg_match(\'/(?:fa|bi|mdi)-([a-z0-9-]+)/\', $raw, $match)) {
            $name = $match[1];
        } elseif (preg_match(\'/^[a-z0-9-]+$/\', $raw)) {
            $name = $raw;
        }

        $aliases = [
            \'comments\' => \'message-circle\',
            \'comment\' => \'message-square\',
            \'envelope\' => \'mail\',
            \'gavel\' => \'tool\',
            \'money\' => \'credit-card\',
            \'newspaper\' => \'file-text\',
            \'question-circle\' => \'help-circle\',
            \'store\' => \'shopping-bag\',
            \'user-circle\' => \'user\',
            \'x-twitter\' => \'twitter\'
        ];
        $name = $aliases[$name] ?? $name;

        $allowed = array_fill_keys([
            \'activity\', \'archive\', \'book-open\', \'bookmark\', \'calendar\', \'credit-card\', \'file-text\',
            \'folder\', \'globe\', \'help-circle\', \'home\', \'layers\', \'life-buoy\', \'link\', \'mail\',
            \'message-circle\', \'message-square\', \'package\', \'play-circle\', \'settings\', \'shield\',
            \'shopping-bag\', \'shopping-cart\', \'star\', \'tool\', \'twitter\', \'user\', \'user-plus\', \'users\', \'youtube\'
        ], true);

        if (isset($allowed[$name])) {
            return \'<i data-feather="\' . $name . \'" aria-hidden="true"></i>\';
        }

        $context = (string)$label . \' \' . (string)$link;
        if (function_exists(\'iconv\')) {
            $transliterated = iconv(\'UTF-8\', \'ASCII//TRANSLIT//IGNORE\', $context);
            if ($transliterated !== false) {
                $context = $transliterated;
            }
        }
        $context = strtolower($context);

        $contextIcons = [
            \'ana sayfa\' => \'home\',
            \'home\' => \'home\',
            \'istisare\' => \'message-circle\',
            \'consultation\' => \'message-circle\',
            \'forum\' => \'message-square\',
            \'oneri\' => \'message-square\',
            \'suggest\' => \'message-square\',
            \'destek\' => \'life-buoy\',
            \'support\' => \'life-buoy\',
            \'yardim\' => \'help-circle\',
            \'help\' => \'help-circle\',
            \'magaza\' => \'shopping-bag\',
            \'market\' => \'shopping-bag\',
            \'oyun\' => \'play-circle\',
            \'game\' => \'play-circle\',
            \'youtube\' => \'youtube\',
            \'x.com\' => \'twitter\',
            \'twitter\' => \'twitter\',
            \'haber\' => \'file-text\',
            \'duyuru\' => \'file-text\',
            \'blog\' => \'book-open\',
            \'iletisim\' => \'mail\',
            \'contact\' => \'mail\',
            \'kural\' => \'shield\',
            \'rule\' => \'shield\',
            \'sozlesme\' => \'file-text\',
            \'terms\' => \'file-text\',
            \'gizlilik\' => \'shield\',
            \'privacy\' => \'shield\',
            \'kayit\' => \'user-plus\',
            \'register\' => \'user-plus\',
            \'profil\' => \'user\',
            \'profile\' => \'user\',
            \'hesap\' => \'user\',
            \'account\' => \'user\',
            \'kredi\' => \'credit-card\',
            \'credit\' => \'credit-card\',
            \'ekip\' => \'users\',
            \'team\' => \'users\',
            \'download\' => \'archive\',
            \'dosya\' => \'folder\'
        ];

        foreach ($contextIcons as $needle => $featherIcon) {
            if (strpos($context, $needle) !== false) {
                return \'<i data-feather="\' . $featherIcon . \'" aria-hidden="true"></i>\';
            }
        }

        if ($raw !== \'\') {
            $safe = preg_replace(\'/[^a-zA-Z0-9\\-\\_\\s]/\', \'\', (string)$icon);
            $safe = trim((string)$safe);
            if ($safe !== \'\') {
                $safeAttr = htmlspecialchars($safe, ENT_QUOTES, \'UTF-8\');
                return \'<i data-stored-icon="\' . $safeAttr . \'" aria-hidden="true"></i>\';
            }
        }

        $fallbackIcons = [\'link\', \'bookmark\', \'layers\', \'package\', \'globe\', \'star\'];
        $fallbackIndex = (int)(sprintf(\'%u\', crc32($context)) % count($fallbackIcons));
        return \'<i data-feather="\' . $fallbackIcons[$fallbackIndex] . \'" aria-hidden="true"></i>\';
    }
}

$footerLogo = mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], \'logo\', \'logoType\', \'logo\');
$teamName = (string)($getSettings[\'team\'] ?? \'\');
$footerDesc = trim((string)($getSettings[\'desc\'] ?? \'\'));
$recentUsers = [];
if (isWidgetActive("last_registers")) {
$__mvcFragmentVars = mvc_fragment(\'Navigations/footer/data/load_recent_users\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

}
$__mvcFragmentVars = mvc_fragment(\'Navigations/footer/data/count_users\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

',
    ],
    'if_iswidgetactive_last_registers' => [
        'kind' => 'php',
        'code' => 'if (isWidgetActive("last_registers")): ',
    ],
    'value_totalusers' => [
        'kind' => 'php',
        'code' => <<<'PHP'
$footerUsers = (int)$totalUsers;
$footerLocale = mvc_i18n_language_tag();
$footerCount = class_exists(NumberFormatter::class)
    ? (new NumberFormatter($footerLocale, NumberFormatter::DECIMAL))->format($footerUsers)
    : false;
echo htmlspecialchars($footerCount !== false ? $footerCount
    : number_format($footerUsers, 0, '', str_starts_with($footerLocale, 'tr') ? '.' : ','), ENT_QUOTES, 'UTF-8');
PHP,
    ],
    'limit_ovrix_footer_recent_users' => ['kind' => 'php', 'code' => '$recentUsers = array_slice($recentUsers, 0, 5);'],
    'result_recent_registration_date' => [
        'kind' => 'php',
        'code' => <<<'PHP'
if (!empty($user['registration_timestamp'])) {
    $footerRegistrationTimestamp = (int)$user['registration_timestamp'];
    $footerRelative = (string)convertTime($footerRegistrationTimestamp);
    echo '<time class="small text-body-secondary" datetime="' . gmdate('c', $footerRegistrationTimestamp)
        . '" data-zonely-relative-time="' . $footerRegistrationTimestamp . '">'
        . htmlspecialchars($footerRelative, ENT_QUOTES, 'UTF-8') . '</time>';
}
PHP
    ],
    'loop_recentusers_as_user' => [
        'kind' => 'php',
        'code' => 'foreach ($recentUsers as $user): ',
    ],
    'prepare_uid_avatar_frame' => [
        'kind' => 'php',
        'code' => '                $uid = (int)$user[\'id\'];
                $avatar = getUserAvatar($uid) ?: \'/Files/Assets/img/steve.png\';
                $frame = getUserAvatarFrameUrl($uid) ?: \'\';
                ',
    ],
    'value_uid_user_id' => [
        'kind' => 'echo',
        'code' => ' $uid ',
    ],
    'value_uid_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(strip_tags(getUserProfileLinkTwo($uid)), ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_avatar_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatar, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_frame_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($frame !== \'\'): ',
    ],
    'value_frame_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($frame, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_frame_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_uid' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo($uid) ',
    ],
    'end_recentusers_as_user' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_iswidgetactive_last_registers' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_teamname_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($teamName, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_footerlogo_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($footerLogo, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_teamname_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($teamName, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_footerdesc_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($footerDesc !== \'\'): ',
    ],
    'value_footerdesc' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($footerDesc, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_footerdesc_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_socialitems' => [
        'kind' => 'php',
        'code' => 'if (!empty($socialItems)): ',
    ],
    'prepare_astromo_footer_socials' => ['kind' => 'php', 'code' => '$socialItems = mvc_theme_social_items((array)($getSettings ?? []));'],
    'loop_socialitems_as_social' => [
        'kind' => 'php',
        'code' => 'foreach ($socialItems as $social): ',
    ],
    'value_social_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($social[\'url\'], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_social_label_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($social[\'label\'], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_social_icon_data_feather' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($social[\'icon\'], ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_socialitems_as_social' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_not_empty_socialitems' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'text_regional_preferences_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_(\'Bölgesel tercihler\'), ENT_QUOTES, \'UTF-8\') ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/footer/data/load_currencies\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                            foreach ($currencies as $currency):
                            ',
    ],
    'value_currency_cpay_field_value' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($currency["code"], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_cookie_active_currency_cpay' => [
        'kind' => 'echo',
        'code' => ' ($_COOKIE["active_currency"] ?? \'\') === $currency["code"] ? \'selected\' : \'\' ',
    ],
    'value_currency_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($currency["label"], ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_prepare_widgetsbytype_mvcfragmentvars_type_mvcfragmentvars_footerparents' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'text_language_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_(\'Dil\'), ENT_QUOTES, \'UTF-8\') ',
    ],
    'loop_footerparents_as_index_parent' => [
        'kind' => 'php',
        'code' => 'foreach ($footerParents as $index => $parent): ',
    ],
    'value_parent_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_($parent["title"]), ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_not_empty_footerchildmap_parent_id' => [
        'kind' => 'php',
        'code' => 'if (!empty($footerChildMap[(int)$parent[\'id\']])): ',
    ],
    'loop_parent_id_as_child' => [
        'kind' => 'php',
        'code' => 'foreach ($footerChildMap[(int)$parent[\'id\']] as $child): ',
    ],
    'prepare_ismodal' => [
        'kind' => 'php',
        'code' => '$isModal = (($child[\'menu_type\'] ?? \'\') === \'modal\'); ',
    ],
    'value_child_link_url' => [
        'kind' => 'echo',
        'code' => ' $isModal ? \'#\' : htmlspecialchars($child["link"], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_child_id_child_target' => [
        'kind' => 'echo',
        'code' => ' $isModal
                                   ? \'data-bs-toggle="modal" data-bs-target="#zonely_footer_modal_\' . (int)$child[\'id\'] . \'"\'
                                   : \'target="\' . htmlspecialchars($child["target"] ?? \'_self\', ENT_QUOTES, \'UTF-8\') . \'"\' ',
    ],
    'value_child_icon' => [
        'kind' => 'echo',
        'code' => ' znOrvixFooterIcon($child["icon"] ?? "", $child[\'title\'] ?? \'\', $child[\'link\'] ?? \'\') ',
    ],
    'value_child_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_($child["title"]), ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_parent_id_as_child' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_not_empty_footerchildmap_parent_id' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'prepare_ismodal_primary' => [
        'kind' => 'php',
        'code' => '$isModal = (($parent[\'menu_type\'] ?? \'\') === \'modal\'); ',
    ],
    'value_parent_link_url' => [
        'kind' => 'echo',
        'code' => ' $isModal ? \'#\' : htmlspecialchars($parent["link"], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_parent_id_parent_target' => [
        'kind' => 'echo',
        'code' => ' $isModal
                               ? \'data-bs-toggle="modal" data-bs-target="#zonely_footer_modal_\' . (int)$parent[\'id\'] . \'"\'
                               : \'target="\' . htmlspecialchars($parent["target"] ?? \'_self\', ENT_QUOTES, \'UTF-8\') . \'"\' ',
    ],
    'value_parent_icon' => [
        'kind' => 'echo',
        'code' => ' znOrvixFooterIcon($parent["icon"] ?? "", $parent[\'title\'] ?? \'\', $parent[\'link\'] ?? \'\') ',
    ],
    'value_parent_title_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_($parent["title"]), ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_not_empty_footerchildmap_parent_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_footerparents_as_index_parent' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'result_date' => [
        'kind' => 'echo',
        'code' => ' date("Y") ',
    ],
    'value_teamname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($teamName, ENT_QUOTES, \'UTF-8\') ',
    ],
    'result_htmlspecialchars' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(defined(\'CURRENT_VERSION\') ? CURRENT_VERSION : \'0.0.0\', ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_getsettings_dmcastatus_equal' => [
        'kind' => 'php',
        'code' => 'if ((int)($getSettings["dmcaStatus"] ?? 0) === 1): ',
    ],
    'value_server_http_host_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($_SERVER[\'HTTP_HOST\'] ?? \'\', ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_getsettings_dmcastatus_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_activelang_name_flag_ison' => [
        'kind' => 'php',
        'code' => '        if (session_status() === PHP_SESSION_NONE
            && !(function_exists(\'mvc_public_render_session_read_only\') && mvc_public_render_session_read_only())) {
            @session_start();
        }
$__mvcFragmentVars = mvc_fragment(\'Navigations/footer/data/load_languages\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);


        $activeLang = (string)($_SESSION[\'countryFlags\'] ?? \'\');

        foreach ($langs as $lang):
            $name = (string)($lang[\'name\'] ?? \'\');
            $flag = (string)($lang[\'flag\'] ?? \'\');
            $isOn = (int)($lang[\'is_active\'] ?? 1) === 1;
        ',
    ],
    'value_ison_name_activelang_css_class' => [
        'kind' => 'echo',
        'code' => ' ($isOn && $name === $activeLang) ? \' is-active\' : \'\' ',
    ],
    'value_name_data_country_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($name, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_flag_data_country_flag' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($flag, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_ison' => [
        'kind' => 'echo',
        'code' => ' $isOn ? \'\' : \'disabled\' ',
    ],
    'value_flag_field_value' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($flag, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($name, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_prepare_mvcfragmentvars_activelang_name_flag_ison' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
];
