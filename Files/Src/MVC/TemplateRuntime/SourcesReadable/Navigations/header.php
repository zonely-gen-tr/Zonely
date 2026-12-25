<?php

return [
    'if_auvra_server' => ['kind' => 'php', 'code' => '
        $serverIp = trim((string)($getSettings["ingameServer"] ?? $getSettings["serverIP"] ?? ""));
        if ((int)($addons["ingame"] ?? 0) === 1 && $serverIp !== ""):
    '],
    'end_auvra_server' => ['kind' => 'php', 'code' => 'endif;'],
    'value_theme_discord_showcase_attr' => ['kind' => 'echo', 'code' => '!empty($discordShowcase) ? " data-discord-showcase" : ""'],
    'if_auvra_discord_count' => ['kind' => 'php', 'code' => 'if (preg_match("/^[0-9]{15,22}$/D", $discordId)):'],
    'end_auvra_discord_count' => ['kind' => 'php', 'code' => 'endif;'],
    'prepare_dovra_header' => ['kind' => 'php', 'code' => <<<'DOVRA'
$dovraSocials = [];
$dovraShowcase = strcasecmp((string)($_SERVER['HTTP_HOST'] ?? ''), 'themes.zonely.gen.tr') === 0;
$dovraSocialBases = ['twitter' => 'https://x.com/', 'instagram' => 'https://instagram.com/', 'youtube' => 'https://youtube.com/', 'facebook' => 'https://facebook.com/', 'discord' => 'https://discord.gg/'];
$dovraShowcaseSocials = ['youtube' => 'https://www.youtube.com/@zonelygen', 'discord' => 'https://discord.gg/5GYcPGEkhG'];
foreach (['twitter' => ['X', 'twitter'], 'instagram' => ['Instagram', 'instagram'], 'youtube' => ['YouTube', 'youtube'], 'facebook' => ['Facebook', 'facebook'], 'discord' => ['Discord', 'message-circle']] as $key => [$label, $icon]) {
    $url = trim(html_entity_decode((string)($getSettings[$key] ?? ''), ENT_QUOTES, 'UTF-8'));
    if ($url === '' || $url === '/' . $key || $url === '#') {
        $url = $dovraShowcase ? ($dovraShowcaseSocials[$key] ?? '') : '';
    } elseif (str_starts_with($url, '//')) {
        $url = 'https:' . $url;
    } elseif (preg_match('~^@?[a-z0-9_.-]+$~iD', $url)) {
        $url = $dovraSocialBases[$key] . ltrim($url, '@');
    }
    if (preg_match('~^https?://~i', $url) && filter_var($url, FILTER_VALIDATE_URL)) {
        $dovraSocials[] = [$url, $label, $icon];
    }
}
DOVRA
    ],
    'value_dovra_showcase_attribute' => ['kind' => 'echo', 'code' => '$dovraShowcase ? " data-dovra-showcase" : ""'],
    'loop_dovra_socials' => ['kind' => 'php', 'code' => 'foreach ($dovraSocials as [$socialUrl, $socialLabel, $socialIcon]):'],
    'value_dovra_social_url' => ['kind' => 'echo', 'code' => 'mvc_e($socialUrl)'],
    'value_dovra_social_label' => ['kind' => 'echo', 'code' => 'mvc_e($socialLabel)'],
    'value_dovra_social_icon' => ['kind' => 'echo', 'code' => 'mvc_e($socialIcon)'],
    'value_dovra_active' => [
        'kind' => 'echo',
        'code' => '($active || ($parentLink === "/" && $currentRoute === "main.home") || $currentRoute === "main.".$routeKey) ? " active" : ""',
    ],
    'value_dovra_child_icon' => ['kind' => 'echo', 'code' => <<<'DOVRA'
(function () use ($child, $childHref) {
    $icon = (string)($child['icon'] ?? '');
    if (preg_match('/(?:^|\s)(?:fa-|bi-)?database(?:\s|$)/i', $icon)) {
        return '<i data-feather="database" aria-hidden="true"></i>';
    }

    return znOrvixMenuIcon($icon, $child['title'] ?? '', $childHref);
})()
DOVRA
    ],
    'end_dovra_socials' => ['kind' => 'php', 'code' => 'endforeach;'],

    'prepare_decpayd_addons_mvcfragmentvars_currentroute' => [
        'kind' => 'php',
        'code' => 'if (is_string($addons ?? null)) {
    $decoded = json_decode($addons, true);
    $addons = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : [];
} elseif (!is_array($addons ?? null)) {
    $addons = [];
}

$addons[\'notifications\'] = (int)($addons[\'notifications\'] ?? 0);
$addons[\'inboxes\']       = (int)($addons[\'inboxes\'] ?? 0);
$addons[\'ingame\']        = (int)($addons[\'ingame\'] ?? 0);
$addons[\'credit_load\']   = (int)($addons[\'credit_load\'] ?? 0);
$__mvcFragmentVars = mvc_fragment(\'Navigations/header/data/load_menus\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);


$currentRoute = function_exists(\'get\') ? (string)(get("route") ?? \'\') : \'\';
$parents  = array_values(array_filter($menus, static fn($m) => empty($m[\'parent_id\'])));
$children = array_values(array_filter($menus, static fn($m) => !empty($m[\'parent_id\'])));

$childMap = [];
foreach ($children as $child) {
    $pid = (string)$child[\'parent_id\'];
    $childMap[$pid][] = $child;
}

if (!function_exists(\'znOrvixMenuIcon\')) {
    function znOrvixMenuIcon($icon, $label = \'\', $link = \'\'): string
    {
        $raw = strtolower(trim((string)$icon));
        $name = \'\';
        $styleTokens = [\'fa\', \'fas\', \'far\', \'fal\', \'fab\', \'fad\', \'fa-solid\', \'fa-regular\', \'fa-light\', \'fa-brands\', \'bi\', \'mdi\'];

        if (preg_match(\'/(?:fa|bi|mdi)-([a-z0-9-]+)/\', $raw, $match)) {
            $name = $match[1];
        } else {
            foreach (preg_split(\'/\\s+/\', $raw, -1, PREG_SPLIT_NO_EMPTY) as $token) {
                if (in_array($token, $styleTokens, true)) {
                    continue;
                }

                if (preg_match(\'/^[a-z0-9-]+$/\', $token)) {
                    $name = $token;
                }
            }
        }

        $aliases = [
            \'address-card\' => \'user\',
            \'arrow-circle-right\' => \'arrow-right-circle\',
            \'bars\' => \'menu\',
            \'calendar-o\' => \'calendar\',
            \'cart-plus\' => \'shopping-cart\',
            \'circle-play\' => \'play-circle\',
            \'comment\' => \'message-square\',
            \'comment-o\' => \'message-square\',
            \'comments\' => \'message-circle\',
            \'comments-o\' => \'message-circle\',
            \'dashboard\' => \'activity\',
            \'envelope\' => \'mail\',
            \'envelope-o\' => \'mail\',
            \'file-arrow-down\' => \'download-cloud\',
            \'file-code\' => \'code\',
            \'file-code-o\' => \'code\',
            \'file-image\' => \'image\',
            \'file-image-o\' => \'image\',
            \'file-lines\' => \'file-text\',
            \'file-o\' => \'file\',
            \'file-text-o\' => \'file-text\',
            \'folder-o\' => \'folder\',
            \'folder-open\' => \'folder\',
            \'folder-open-o\' => \'folder\',
            \'gamepad\' => \'play-circle\',
            \'gavel\' => \'tool\',
            \'gear\' => \'settings\',
            \'gears\' => \'settings\',
            \'hammer\' => \'tool\',
            \'lightbulb\' => \'sun\',
            \'lightbulb-o\' => \'sun\',
            \'list-alt\' => \'list\',
            \'money\' => \'credit-card\',
            \'newspaper\' => \'file-text\',
            \'newspaper-o\' => \'file-text\',
            \'paper-plane\' => \'send\',
            \'pencil\' => \'edit-3\',
            \'question-circle\' => \'help-circle\',
            \'question-circle-o\' => \'help-circle\',
            \'rectangle-list\' => \'list\',
            \'shopping-basket\' => \'shopping-cart\',
            \'sign-in\' => \'log-in\',
            \'sign-out\' => \'log-out\',
            \'screwdriver-wrench\' => \'tool\',
            \'store\' => \'shopping-bag\',
            \'tachometer\' => \'activity\',
            \'user-circle\' => \'user\',
            \'user-circle-o\' => \'user\',
            \'user-o\' => \'user\',
            \'video-camera\' => \'video\',
            \'wrench\' => \'tool\',
            \'youtube-play\' => \'youtube\'
        ];

        $name = $aliases[$name] ?? $name;
        $allowed = array_fill_keys([
            \'activity\', \'archive\', \'arrow-right\', \'arrow-right-circle\', \'award\', \'bell\', \'book-open\', \'bookmark\',
            \'calendar\', \'check-circle\', \'chevron-down\', \'code\', \'credit-card\', \'download\', \'download-cloud\', \'edit-3\',
            \'external-link\', \'file\', \'file-text\', \'folder\', \'globe\', \'heart\', \'help-circle\', \'home\', \'image\', \'info\',
            \'layers\', \'layout\', \'life-buoy\', \'list\', \'log-in\', \'log-out\', \'mail\', \'menu\', \'message-circle\',
            \'message-square\', \'package\', \'play\', \'play-circle\', \'search\', \'send\', \'settings\', \'shield\', \'shopping-bag\',
            \'shopping-cart\', \'star\', \'sun\', \'tag\', \'tool\', \'upload-cloud\', \'user\', \'user-plus\', \'users\', \'video\', \'youtube\'
        ], true);

        if (!isset($allowed[$name]) || $name === \'circle\') {
            $context = (string)$label . \' \' . (string)$link;
            if (function_exists(\'iconv\')) {
                $transliterated = iconv(\'UTF-8\', \'ASCII//TRANSLIT//IGNORE\', $context);
                if ($transliterated !== false) {
                    $context = $transliterated;
                }
            }
            $context = strtolower($context);
            $semanticFallbacks = [
                \'istisare\' => \'message-circle\',
                \'consultation\' => \'message-circle\',
                \'sezon\' => \'calendar\',
                \'season\' => \'calendar\'
            ];
            foreach ($semanticFallbacks as $needle => $featherIcon) {
                if (strpos($context, $needle) !== false) {
                    return \'<i data-feather="\' . $featherIcon . \'" aria-hidden="true"></i>\';
                }
            }

            /*
             * Keep the database value available to the theme-wide icon bridge.
             * Some valid Font Awesome names (clock, align-justify, brands, etc.)
             * are not part of this small Feather allowlist. Replacing them here
             * with "circle" destroys the information before the browser can map it.
             */
            $storedIcon = trim((string)$icon);
            $safeStoredIcon = preg_replace(\'/[^a-zA-Z0-9\\-\\_\\s]/\', \'\', $storedIcon);
            $safeStoredIcon = trim((string)$safeStoredIcon);

            if ($safeStoredIcon !== \'\') {
                $safeAttr = htmlspecialchars($safeStoredIcon, ENT_QUOTES, \'UTF-8\');
                $classAttr = \'\';

                if (preg_match(\'/(?:^|\\s)(?:fa|fas|far|fal|fab|fad|fa-solid|fa-regular|fa-light|fa-thin|fa-duotone|fa-brands|bi|mdi)(?:\\s|$)|(?:^|\\s)(?:fa|bi|mdi)-[a-z0-9-]+(?:\\s|$)/i\', $safeStoredIcon)) {
                    $classAttr = \' class="\' . $safeAttr . \'"\';
                }

                return \'<i\' . $classAttr . \' data-stored-icon="\' . $safeAttr . \'" aria-hidden="true"></i>\';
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
                \'minigame\' => \'play-circle\',
                \'oyun\' => \'play-circle\',
                \'icerik\' => \'video\',
                \'content\' => \'video\',
                \'creator\' => \'video\',
                \'video\' => \'video\',
                \'youtube\' => \'youtube\',
                \'dosya\' => \'folder\',
                \'file\' => \'folder\',
                \'download\' => \'download-cloud\',
                \'mezat\' => \'tool\',
                \'auction\' => \'tool\',
                \'oneri\' => \'message-square\',
                \'suggest\' => \'message-square\',
                \'recommend\' => \'message-square\',
                \'istisare\' => \'message-circle\',
                \'consultation\' => \'message-circle\',
                \'sezon\' => \'calendar\',
                \'season\' => \'calendar\',
                \'destek\' => \'life-buoy\',
                \'support\' => \'life-buoy\',
                \'yardim\' => \'help-circle\',
                \'help\' => \'help-circle\',
                \'sayfa\' => \'layout\',
                \'page\' => \'layout\',
                \'magaza\' => \'shopping-bag\',
                \'market\' => \'shopping-bag\',
                \'haber\' => \'file-text\',
                \'duyuru\' => \'file-text\',
                \'blog\' => \'book-open\',
                \'forum\' => \'message-square\',
                \'iletisim\' => \'mail\',
                \'contact\' => \'mail\',
                \'kural\' => \'shield\',
                \'rule\' => \'shield\',
                \'sozlesme\' => \'file-text\',
                \'terms\' => \'file-text\',
                \'privacy\' => \'shield\',
                \'profil\' => \'user\',
                \'profile\' => \'user\',
                \'hesap\' => \'user\',
                \'account\' => \'user\',
                \'kredi\' => \'credit-card\',
                \'credit\' => \'credit-card\',
                \'ekip\' => \'users\',
                \'team\' => \'users\'
            ];

            $name = \'circle\';
            foreach ($contextIcons as $needle => $featherIcon) {
                if (strpos($context, $needle) !== false) {
                    $name = $featherIcon;
                    break;
                }
            }

            if ($name === \'circle\') {
                $fallbackIcons = [\'link\', \'bookmark\', \'layers\', \'package\', \'globe\', \'star\'];
                $fallbackIndex = (int)(sprintf(\'%u\', crc32($context)) % count($fallbackIcons));
                $name = $fallbackIcons[$fallbackIndex];
            }
        }

        return \'<i data-feather="\' . $name . \'" aria-hidden="true"></i>\';
    }
}

$rawGame = strtolower(trim((string)($addons[\'game\'] ?? \'\')));
$gameKey = in_array($rawGame, [\'minecraft\',\'fivem\',\'gtavi\',\'roblox\',\'rust\',\'unturned\',\'arksurvival\',\'garrysmod\',\'csgo\'], true)
    ? $rawGame
    : \'\';

if ($addons[\'ingame\'] === 1) {
    if ($gameKey === \'\') $gameKey = \'minecraft\';

    switch ($gameKey) {
        case \'fivem\':
        case \'gtavi\':
            $loginUrl = \'/cfx-router\';
            break;
        case \'roblox\':
            $loginUrl = \'/roblox-router\';
            break;
        case \'rust\':
        case \'unturned\':
        case \'arksurvival\':
        case \'garrysmod\':
        case \'csgo\':
            $loginUrl = \'/steam-router\';
            break;
        default:
            $loginUrl = \'/login\';
            break;
    }
} else {
    $loginUrl = \'/login\';
}

$spaAllowed = ($loginUrl === \'/login\');
$logoSettings = is_array($getSettings ?? null) ? $getSettings : [];
$logo = mvc_settings_asset_url($logoSettings, \'logo\', \'logoType\', \'logo\');
$logoHeader = $logo;
$logoFile = function_exists(\'mvc_asset_file_component\') ? mvc_asset_file_component($logoSettings[\'logo\'] ?? \'\') : \'\';
if ($logoFile !== \'\') {
    $logoHeaderFile = __ROOT__ . \'/Files/Assets/img/logo/\' . $logoFile . \'-header.webp\';
    if (is_file($logoHeaderFile)) {
        $logoHeader = \'/Files/Assets/img/logo/\' . rawurlencode($logoFile . \'-header\') . \'.webp\';
    }
}
$serverIp   = trim((string)($getSettings[\'ingameServer\'] ?? \'play.zonely.gen.tr\'));
$discordUrl = trim((string)($getSettings[\'discord\'] ?? \'\'));
$discordId  = trim((string)($getSettings[\'discordIDwidget\'] ?? \'\'));
$teamName   = (string)($getSettings[\'team\'] ?? \'Zonely\');
$headerBgName = preg_replace(\'/[^a-zA-Z0-9_-]/\', \'\', (string)($getSettings[\'headerBg\'] ?? \'\'));
$headerBgType = preg_replace(\'/[^a-zA-Z0-9]/\', \'\', (string)($getSettings[\'headerBgType\'] ?? \'\'));
$headerBgUrl = ($headerBgName !== \'\' && $headerBgType !== \'\')
    ? \'/Files/Assets/img/header/\' . $headerBgName . \'.\' . $headerBgType
    : \'\';

$globalDiscount = max(0, (int)($getSettings[\'globaldiscounts\'] ?? 0));
$expiryDate = trim((string)($getSettings[\'globaldiscountsexpiry_at\'] ?? \'\'));
$isUnlimited = ($expiryDate === \'\' || $expiryDate === \'1000-01-01 00:00:00\');
$expiryTimestamp = !$isUnlimited ? strtotime($expiryDate) : null;
$expiryOk = $isUnlimited || ($expiryTimestamp !== false && $expiryTimestamp > time());
$allProductsSelected = trim((string)($getSettings[\'globaldiscountsProducts\'] ?? \'0\')) === \'0\';
$globalDiscountActive = $globalDiscount > 0 && $expiryOk && $allProductsSelected;
',
    ],
    'if_globaldiscountactive' => [
        'kind' => 'php',
        'code' => 'if ($globalDiscountActive): ',
    ],
    'value_isunlimited_expirytimestamp_data_discount_expiry' => [
        'kind' => 'echo',
        'code' => ' (!$isUnlimited && $expiryTimestamp !== false) ? (int)$expiryTimestamp : 0 ',
    ],
    'value_globaldiscount' => [
        'kind' => 'echo',
        'code' => ' (int)$globalDiscount ',
    ],
    'end_globaldiscountactive' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_ingame_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons[\'ingame\'] === 1): ',
    ],
    'if_headerbgurl_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($headerBgUrl !== \'\'): ',
    ],
    'value_headerbgurl' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($headerBgUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_headerbgurl_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_serverip_data_ip' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($serverIp, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_serverip_data_players' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($serverIp, ENT_QUOTES, \'UTF-8\') ',
    ],
    'attr_gtavi_players_ready' => [
        'kind' => 'php',
        'code' => <<<'GTAVI_COUNT_CODE'
require_once __ROOT__ . '/Files/Src/MVC/Services/GtaViBridge.php';
if (\Zonely\MVC\Services\GtaViBridge::selected((array) ($getSettings ?? []))) {
    echo ' data-znx-players-loaded="1"';
}
GTAVI_COUNT_CODE,
    ],
    'value_gtavi_players' => [
        'kind' => 'php',
        'code' => <<<'GTAVI_COUNT_CODE'
require_once __ROOT__ . '/Files/Src/MVC/Services/GtaViBridge.php';
$siteSettings = (array) ($getSettings ?? []);
if (\Zonely\MVC\Services\GtaViBridge::selected($siteSettings)) {
    $players = isset($db) && $db instanceof \PDO ? \Zonely\MVC\Services\GtaViBridge::websiteCount($db, $siteSettings) : null;
    echo $players ?? '—';
} else {
    echo strcasecmp(mvc_theme_current_name(), 'Ovrix') === 0 ? '—' : '0';
}
GTAVI_COUNT_CODE,
    ],
    'value_norix_online_players' => [
        'kind' => 'php',
        'code' => <<<'GTAVI_COUNT_NUMERIC'
require_once __ROOT__ . '/Files/Src/MVC/Services/GtaViBridge.php';
$siteSettings = (array) ($getSettings ?? []);
if (\Zonely\MVC\Services\GtaViBridge::selected($siteSettings)) {
    echo (isset($db) && $db instanceof \PDO ? \Zonely\MVC\Services\GtaViBridge::websiteCount($db, $siteSettings) : null) ?? '0';
} else {
    echo max(0, (int) ($serverIPData['players'] ?? $serverip_data['players'] ?? 0));
}
GTAVI_COUNT_NUMERIC,
    ],
    'value_serverip' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($serverIp) ',
    ],
    'value_teamname_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($teamName, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_logo_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($logoHeader, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_teamname_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($teamName, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_discordurl_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($discordUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_astromo_discord' => [
        'kind' => 'php',
        'code' => <<<'DISCORD_STATUS'
$discordUrl = mvc_theme_social_items((array)($getSettings ?? []))['discord']['url'] ?? '';
$discordShowcase = false;
if ($discordUrl === '' && !preg_match('/^[0-9]{15,22}$/D', $discordId)) {
    require_once __ROOT__ . '/Files/Src/MVC/Services/DiscordWidgetService.php';
    if (\Zonely\MVC\Services\DiscordWidgetService::isShowcaseHost()) {
        $discordId = \Zonely\MVC\Services\DiscordWidgetService::SHOWCASE_GUILD;
        $discordUrl = \Zonely\MVC\Services\DiscordWidgetService::SHOWCASE_INVITE;
        $discordShowcase = true;
    }
}
if ($discordUrl === '' && preg_match('/^[0-9]{15,22}$/D', $discordId)) {
    $discordUrl = 'https://discord.com/widget?id=' . $discordId;
}
if ($discordUrl !== ''):
DISCORD_STATUS
        ,
    ],
    'prepare_astromo_socials' => ['kind' => 'php', 'code' => <<<'ASTROMO_SOCIALS'
$astromoSocials = mvc_theme_social_items((array)($getSettings ?? []));
$discordUrl = $astromoSocials['discord']['url'] ?? '';
ASTROMO_SOCIALS
    ],
    'loop_astromo_socials' => ['kind' => 'php', 'code' => 'foreach ($astromoSocials as $astromoSocial):'],
    'end_astromo_socials' => ['kind' => 'php', 'code' => 'endforeach;'],
    'value_astromo_social_url' => ['kind' => 'echo', 'code' => 'mvc_e($astromoSocial["url"])'],
    'value_astromo_social_label' => ['kind' => 'echo', 'code' => 'mvc_e($astromoSocial["label"])'],
    'value_astromo_social_icon' => ['kind' => 'echo', 'code' => 'mvc_e($astromoSocial["icon"])'],
    'end_astromo_discord' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_discordid_data_discord_id' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($discordId, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_teamname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($teamName) ',
    ],
    'value_serverip_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($serverIp, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_addons_ingame_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'loop_parents_as_parent' => [
        'kind' => 'php',
        'code' => 'foreach ($parents as $parent): ',
    ],
    'prepare_parentid_haschildren_parentlink_routekey_active_currentroute' => [
        'kind' => 'php',
        'code' => '                $parentId = (string)$parent[\'id\'];
                $hasChildren = !empty($childMap[$parentId]);
                $parentLink = (string)($parent[\'link\'] ?? \'#\');
                $parentIsModal = (($parent[\'menu_type\'] ?? \'\') === \'modal\');
                $parentHref = $parentIsModal ? \'#\' : $parentLink;
                $routeKey = ltrim($parentLink, \'/\');
                $active = ($currentRoute === $routeKey) || ($parentLink === \'/\' && $currentRoute === \'\');
                ',
    ],
    'if_haschildren' => [
        'kind' => 'php',
        'code' => 'if ($hasChildren): ',
    ],
    'value_active_css_class' => [
        'kind' => 'echo',
        'code' => ' $active ? \' active\' : \'\' ',
    ],
    'value_parent_icon_parent_title' => [
        'kind' => 'echo',
        'code' => ' znOrvixMenuIcon($parent["icon"] ?? "", $parent[\'title\'] ?? \'\', $parentLink) ',
    ],
    'value_parent_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_((string)$parent[\'title\']), ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_parent_title_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_((string)$parent[\'title\']), ENT_QUOTES, \'UTF-8\') ',
    ],
    'loop_childmap_parentid_as_child' => [
        'kind' => 'php',
        'code' => 'foreach ($childMap[$parentId] as $child): ',
    ],
    'prepare_ismodal_childhref' => [
        'kind' => 'php',
        'code' => '                                    $isModal = (($child[\'menu_type\'] ?? \'\') === \'modal\');
                                    $childHref = $isModal ? \'#\' : (string)($child[\'link\'] ?? \'#\');
                                    ',
    ],
    'value_childhref_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($childHref, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_child_id_child_target' => [
        'kind' => 'echo',
        'code' => ' $isModal
                                           ? \'data-bs-toggle="modal" data-bs-target="#zonely_modal_\' . (int)$child[\'id\'] . \'"\'
                                           : \'target="\' . htmlspecialchars($child[\'target\'] ?? \'_self\', ENT_QUOTES, \'UTF-8\') . \'"\' ',
    ],
    'value_child_icon_child_title' => [
        'kind' => 'echo',
        'code' => ' znOrvixMenuIcon($child["icon"] ?? "", $child[\'title\'] ?? \'\', $childHref) ',
    ],
    'value_child_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_((string)$child[\'title\']), ENT_QUOTES, \'UTF-8\') ',
    ],
    'if_not_empty_child_description' => [
        'kind' => 'php',
        'code' => 'if (!empty($child[\'description\'])): ',
    ],
    'value_child_description' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_((string)$child[\'description\']), ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_not_empty_child_description' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_childmap_parentid_as_child' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_haschildren' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_active' => [
        'kind' => 'echo',
        'code' => ' $active ? \' active\' : \'\' ',
    ],
    'value_parentlink_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($parentHref, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_parent_target' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($parent[\'target\'] ?? \'_self\', ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_parent_modal_attrs' => [
        'kind' => 'echo',
        'code' => ' $parentIsModal
                               ? \'data-bs-toggle="modal" data-bs-target="#zonely_modal_\' . (int)$parent[\'id\'] . \'"\'
                               : \'\' ',
    ],
    'value_parent_full_navigation' => [
        'kind' => 'echo',
        'code' => ' rtrim($parentHref, "/") === "/discord" ? \'data-no-spa="1"\' : \'\' ',
    ],
    'value_parent_icon_parent_title_primary' => [
        'kind' => 'echo',
        'code' => ' znOrvixMenuIcon($parent["icon"] ?? "", $parent[\'title\'] ?? \'\', $parentLink) ',
    ],
    'value_parent_title_tertiary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_((string)$parent[\'title\']), ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_haschildren' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_parents_as_parent' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'prepare_host_issandbox' => [
        'kind' => 'php',
        'code' => '            $host = strtolower($_SERVER[\'HTTP_HOST\'] ?? \'\');
            $isSandbox = (function_exists(\'zonely_mvc_is_sandbox_demo_host\') && zonely_mvc_is_sandbox_demo_host());
            ',
    ],
    'if_not_issandbox_function_exists_iswidgetactive_header_search' => [
        'kind' => 'php',
        'code' => 'if (!$isSandbox && function_exists(\'isWidgetActive\') && isWidgetActive("header_search")): ',
    ],
    'end_not_issandbox_function_exists_iswidgetactive_header_search' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_notifications_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons[\'notifications\'] === 1): ',
    ],
    'end_addons_notifications_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_addons_inboxes_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons[\'inboxes\'] === 1): ',
    ],
    'end_addons_inboxes_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_loginurl_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($loginUrl, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_spaallowed' => [
        'kind' => 'echo',
        'code' => ' $spaAllowed ? \'\' : \'data-no-spa="1"\' ',
    ],
    'if_loginurl_equal_login_getsettings_registerstatus_equal_addons' => [
        'kind' => 'php',
        'code' => 'if ($loginUrl === \'/login\' && (int)($getSettings["registerStatus"] ?? 0) === 1 && $addons[\'ingame\'] === 1): ',
    ],
    'end_loginurl_equal_login_getsettings_registerstatus_equal_addons' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Navigations/header/data/load_currencies\', get_defined_vars());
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
    'end_prepare_decpayd_addons_mvcfragmentvars_currentroute' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],

 'discord_header_status' => ['kind'=>'php','code'=>"require __ROOT__.'/Files/Src/MVC/Views/Community/discord-header.php';"],
];
