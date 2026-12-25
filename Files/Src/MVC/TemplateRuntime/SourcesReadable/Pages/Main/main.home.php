<?php

return [
    'prepare_elvyn_hero' => ['kind' => 'php', 'code' => <<<'ELVYN'
$elvynHeroImage = mvc_settings_asset_url((array)($getSettings ?? []), 'headerBg', 'headerBgType', 'header');
$elvynServerAddress = trim((string)($getSettings['ingameServer'] ?? '')) ?: trim((string)($getSettings['serverIP'] ?? ''));
$elvynAddons = is_array($addons ?? null) ? $addons : json_decode((string)($addons ?? $getSettings['addons'] ?? ''), true);
$elvynShowServer = (int)($elvynAddons['ingame'] ?? 0) === 1 && $elvynServerAddress !== '';
ELVYN
    ],
    'value_elvyn_featured_class' => ['kind' => 'echo', 'code' => '$isFirstBroadcast ? " elvyn-featured-news" : ""'],
    'if_elvyn_hero_image' => ['kind' => 'php', 'code' => 'if ($elvynHeroImage !== ""):'],
    'value_elvyn_hero_image' => ['kind' => 'echo', 'code' => 'mvc_e($elvynHeroImage)'],
    'end_elvyn_hero_image' => ['kind' => 'php', 'code' => 'endif;'],
    'if_elvyn_server' => ['kind' => 'php', 'code' => 'if ($elvynShowServer):'],
    'value_elvyn_server_address' => ['kind' => 'echo', 'code' => 'mvc_e($elvynServerAddress)'],
    'end_elvyn_server' => ['kind' => 'php', 'code' => 'endif;'],
    'prepare_dovra_home' => ['kind' => 'php', 'code' => <<<'DOVRA'
$dovraNewsSlides = [];
if (!in_array(strtolower(mvc_theme_current_name()), ['dovra', 'auvra', 'elvyn', 'veyra', 'orbix', 'kestrel', 'astromo'], true) && isWidgetActive('announcements')) {
    foreach ($broadcastRows as $news) {
        $publishedAt = strtotime((string)($news['date_timeout'] ?? ''));
        if ($publishedAt !== false && $publishedAt > time()) continue;
        $image = mvc_asset_file_component($news['image_id'] ?? '');
        $extension = mvc_asset_file_component($news['image_type'] ?? '');
        if ($image === '' || $extension === '') continue;
        $dovraNewsSlides[] = [
            'name' => strip_tags((string)_((string)($news['title'] ?? ''))),
            'content' => limitText(strip_tags((string)($news['content'] ?? '')), 140),
            'dovra_image' => '/Files/Assets/img/broadcasts/' . rawurlencode($image) . '.' . rawurlencode($extension),
            'dovra_url' => '/broadcast/' . (int)$news['id'] . '/' . rawurlencode((string)($news['slug'] ?? '')),
            'dovra_date' => strtotime((string)($news['created_at'] ?? '')),
        ];
        if (count($dovraNewsSlides) === 3) break;
    }
}
if ($dovraNewsSlides) $sliders = $dovraNewsSlides;
$dovraDiscordUrl = trim((string)($getSettings['discord'] ?? ''));
$dovraDiscordGuild = trim((string)($getSettings['discordIDwidget'] ?? ''));
$dovraDatePart = static function ($timestamp, string $format): string {
    if ($timestamp === false) return '';
    $locale = (string)($_SESSION['language'] ?? 'en_US');
    if ($format === 'M' && class_exists('IntlDateFormatter')) {
        $formatter = new IntlDateFormatter($locale, IntlDateFormatter::NONE, IntlDateFormatter::NONE, date_default_timezone_get(), null, 'MMM');
        $localized = $formatter->format($timestamp);
        if ($localized !== false) return mvc_e($localized);
    }
    if ($format === 'M' && str_starts_with($locale, 'tr')) {
        return ['Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara'][(int)date('n', $timestamp) - 1];
    }
    return date($format, $timestamp);
};
DOVRA
    ],
    'prepare_dovra_slide' => ['kind' => 'php', 'code' => <<<'DOVRA'
$imagePath = $item['dovra_image'] ?? ('/Files/Assets/img/home/sliders/' . rawurlencode((string)($item['image'] ?? '')) . '.' . rawurlencode((string)($item['image_type'] ?? '')));
DOVRA
    ],
    'if_dovra_news_slide' => ['kind' => 'php', 'code' => 'if (isset($item["dovra_url"])):'],
    'value_dovra_slide_date' => ['kind' => 'echo', 'code' => '$dovraDatePart($item["dovra_date"], "d") . " " . $dovraDatePart($item["dovra_date"], "M")'],
    'value_dovra_slide_url' => ['kind' => 'echo', 'code' => 'mvc_e($item["dovra_url"])'],
    'end_dovra_news_slide' => ['kind' => 'php', 'code' => 'endif;'],
    'value_dovra_news_day' => ['kind' => 'echo', 'code' => '$dovraDatePart(strtotime((string)($getBroadcasts["created_at"] ?? "")), "d")'],
    'value_dovra_news_month' => ['kind' => 'echo', 'code' => '$dovraDatePart(strtotime((string)($getBroadcasts["created_at"] ?? "")), "M")'],
    'if_dovra_discord' => ['kind' => 'php', 'code' => 'if (filter_var($dovraDiscordUrl, FILTER_VALIDATE_URL) && preg_match("~^https?://~i", $dovraDiscordUrl)):'],
    'if_dovra_discord_count' => ['kind' => 'php', 'code' => 'if (preg_match("/^[0-9]{15,22}$/D", $dovraDiscordGuild)):'],
    'end_dovra_discord_count' => ['kind' => 'php', 'code' => 'endif;'],
    'end_dovra_discord' => ['kind' => 'php', 'code' => 'endif;'],
    'value_dovra_order_avatar' => ['kind' => 'echo', 'code' => 'mvc_e($userId > 0 ? (getUserAvatar($userId) ?: "/Files/Assets/img/user/steve.png") : "/Files/Assets/img/user/steve.png")'],
    'value_dovra_credit_avatar' => ['kind' => 'echo', 'code' => 'mvc_e(getUserAvatar((int)$row["kullaniciID"]) ?: "/Files/Assets/img/user/steve.png")'],

    'value_serverip_data_ip' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($getSettings["ingameServer"] ?? $getSettings["serverIP"] ?? ""), ENT_QUOTES, "UTF-8") ',
    ],
    'value_serverip' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($getSettings["ingameServer"] ?? $getSettings["serverIP"] ?? ""), ENT_QUOTES, "UTF-8") ',
    ],
    'value_logo_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(mvc_settings_asset_url((array)($getSettings ?? []), "logo", "logoType", "logo"), ENT_QUOTES, "UTF-8") ',
    ],
    'value_teamname_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($teamName ?? $getSettings["team"] ?? ""), ENT_QUOTES, "UTF-8") ',
    ],
    'value_discordurl_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($getSettings["discord"] ?? ""), ENT_QUOTES, "UTF-8") ',
    ],
    'value_discordid_data_discord_id' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($getSettings["discordIDwidget"] ?? ""), ENT_QUOTES, "UTF-8") ',
    ],
    'value_online_players' => [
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
    'value_teamname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($teamName ?? $getSettings["team"] ?? ""), ENT_QUOTES, "UTF-8") ',
    ],
    'value_serverip_data_players' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($serverIP ?? $getSettings["ingameServer"] ?? $getSettings["serverIP"] ?? ""), ENT_QUOTES, "UTF-8") ',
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
    'prepare_widgetsbytype_sliders_broadcastrows_catrows_catmap' => [
        'kind' => 'php',
        'code' => '$runtimeDb = isset($db) && is_object($db) ? $db : (($GLOBALS[\'db\'] ?? null));
$widgetsByType = array();
$widgetSnapshot = $GLOBALS[\'__ZONELY_HOME_WIDGET_SNAPSHOT__\'] ?? null;

if ($runtimeDb && ($widgetSnapshot[\'db\'] ?? null) === $runtimeDb) {
    foreach (array_keys($widgetSnapshot[\'types\']) as $name) {
        $widgetType = trim((string)$name);
        if ($widgetType !== \'\') $widgetsByType[$widgetType] = true;
    }
} elseif ($runtimeDb && is_object($runtimeDb)) {
    try {
        $widgetRows = $runtimeDb->query("SELECT widget_type, is_passive FROM widgets ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC");
        if ($widgetRows) {
            foreach ($widgetRows as $widgetRow) {
                if ((int)($widgetRow[\'is_passive\'] ?? 0) === 1) continue;
                $widgetType = trim((string)($widgetRow[\'widget_type\'] ?? \'\'));
                if ($widgetType !== \'\') $widgetsByType[$widgetType] = true;
            }
        }
    } catch (Throwable $e) {
        $widgetsByType = array();
    }
}

if (!$widgetsByType && isset($GLOBALS[\'__WIDGETS_BY_TYPE__\']) && is_array($GLOBALS[\'__WIDGETS_BY_TYPE__\'])) {
    $widgetsByType = $GLOBALS[\'__WIDGETS_BY_TYPE__\'];
}
$GLOBALS[\'__WIDGETS_BY_TYPE__\'] = $widgetsByType;

if (!function_exists(\'isWidgetActive\')) {
    function isWidgetActive($type)
    {
        return !empty(($GLOBALS[\'__WIDGETS_BY_TYPE__\'] ?? array())[$type]);
    }
}

$sliders = isset($sliders) && is_array($sliders) ? $sliders : (array)mvc_data(\'sliders\', array());
$homePriorityImage = isset($homePriorityImage)
    ? (string)$homePriorityImage
    : (string)mvc_data(\'homePriorityImage\', \'\');
if (!$sliders && isset($GLOBALS[\'__ZONELY_HOME_SLIDERS__\']) && is_array($GLOBALS[\'__ZONELY_HOME_SLIDERS__\'])) {
    $sliders = $GLOBALS[\'__ZONELY_HOME_SLIDERS__\'];
}
$sliderReadComplete = $runtimeDb && ($GLOBALS[\'__ZONELY_HOME_SLIDERS_DB__\'] ?? null) === $runtimeDb;
if (!$sliders && !$sliderReadComplete && $runtimeDb && is_object($runtimeDb)) {
    try {
        $sliders = $runtimeDb->query("SELECT * FROM sliders ORDER BY row_order IS NULL, row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $sliders = array();
    }
}

$broadcastRows = isset($broadcastRows) && is_array($broadcastRows) ? $broadcastRows : (array)mvc_data(\'broadcastRows\', array());
if (!$broadcastRows && $runtimeDb && is_object($runtimeDb)) {
    try {
        $broadcastSql = "SELECT N.*, (SELECT COUNT(*) FROM broadcastscomments BC WHERE BC.broadcastsID = N.id AND BC.status = 1) AS comments_count FROM broadcasts N INNER JOIN userslist A ON N.userid = A.id";
        $broadcastParams = array();
        $homeCategory = function_exists(\'get\') ? get(\'category\') : ($_GET[\'category\'] ?? null);
        $homeTag = function_exists(\'get\') ? get(\'tag\') : ($_GET[\'tag\'] ?? null);
        if ($homeCategory) {
            $broadcastSql .= " WHERE N.slug = ? ";
            $broadcastParams[] = $homeCategory;
        } elseif ($homeTag) {
            $broadcastSql = "SELECT N.*, (SELECT COUNT(*) FROM broadcastscomments BC WHERE BC.broadcastsID = N.id AND BC.status = 1) AS comments_count FROM broadcasts N INNER JOIN broadcaststags NT ON N.id = NT.broadcastsID INNER JOIN userslist A ON N.userid = A.id WHERE NT.slug = ?";
            $broadcastParams[] = $homeTag;
        }
        $broadcastSql .= " ORDER BY CASE WHEN N.row_order IS NULL THEN 1 ELSE 0 END, N.row_order ASC, N.id DESC LIMIT 24";
        $broadcastStmt = $runtimeDb->prepare($broadcastSql);
        $broadcastStmt->execute($broadcastParams);
        $broadcastRows = $broadcastStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $broadcastRows = array();
    }
}

$catRows = isset($catRows) && is_array($catRows) ? $catRows : (array)mvc_data(\'catRows\', array());
if (!$catRows && $runtimeDb && is_object($runtimeDb)) {
    try {
        $catRows = $runtimeDb->query("SELECT id, name, color FROM broadcastscategories")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $catRows = array();
    }
}

$catMap = array();
foreach ($catRows as $row) {
    $catMap[(int)$row[\'id\']] = array(
        \'name\' => $row[\'name\'],
        \'color\' => $row[\'color\']
    );
}

if (!function_exists(\'zonelyHomeFormatCurrencyCredit\')) {
    function zonelyHomeFormatCurrencyCredit($amount): string
    {
        global $db, $getSettings;

        $creditAmount = max(0.0, (float)$amount);
        $creditName = trim((string)($getSettings[\'cashName\'] ?? _(\'Kredi\')));
        if ($creditName === \'\') {
            $creditName = _(\'Kredi\');
        }

        $activeCode = strtoupper(trim((string)($_COOKIE[\'active_currency\'] ?? \'TRY\')));
        $activeCode = preg_replace(\'/[^A-Z0-9_-]/\', \'\', $activeCode);
        if ($activeCode === \'\') {
            $activeCode = \'TRY\';
        }

        static $currencyCache = [];
        if (!array_key_exists($activeCode, $currencyCache)) {
            $currencyCache[$activeCode] = null;
            if (isset($db) && is_object($db)) {
                try {
                    $stmt = $db->prepare(\'SELECT code, rate, symbol FROM currencies WHERE code = ? AND is_active = 1 LIMIT 1\');
                    $stmt->execute([$activeCode]);
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (is_array($row)) {
                        $currencyCache[$activeCode] = $row;
                    }
                } catch (Throwable $e) {
                    $currencyCache[$activeCode] = null;
                }
            }
        }

        $currency = $currencyCache[$activeCode];
        $rate = is_array($currency) ? (float)($currency[\'rate\'] ?? 1) : 1.0;
        if ($rate <= 0) {
            $rate = 1.0;
        }

        $code = is_array($currency)
            ? strtoupper(trim((string)($currency[\'code\'] ?? $activeCode)))
            : $activeCode;
        if ($code === \'\') {
            $code = \'TRY\';
        }

        $symbol = mvc_currency_symbol(
            $code,
            is_array($currency) ? ($currency[\'symbol\'] ?? \'\') : \'\'
        );

        $moneyAmount = number_format($creditAmount * $rate, zonelyPriceDisplayDecimals(), \',\', \'.\');
        if (zonelyHideCurrencySymbol()) {
            return trim($moneyAmount . \' \' . htmlspecialchars($creditName, ENT_QUOTES, \'UTF-8\'));
        }
        $moneyText = $code === \'TRY\'
            ? $moneyAmount . \' \' . htmlspecialchars($symbol, ENT_QUOTES, \'UTF-8\')
            : htmlspecialchars($symbol, ENT_QUOTES, \'UTF-8\') . \' \' . $moneyAmount;

        return trim($moneyText . \' \' . htmlspecialchars($creditName, ENT_QUOTES, \'UTF-8\'));
    }
}

',
    ],
    'if_not_empty_sliders' => [
        'kind' => 'php',
        'code' => 'if (!empty($sliders)): ',
    ],
    'loop_sliders_as_index_item' => [
        'kind' => 'php',
        'code' => 'foreach ($sliders as $index => $item): ',
    ],
    'value_index_slide_index' => [
        'kind' => 'echo',
        'code' => ' $index ',
    ],
    'value_index_css_class' => [
        'kind' => 'echo',
        'code' => ' $index === 0 ? \'active\' : \'\' ',
    ],
    'value_index_aria_current' => [
        'kind' => 'echo',
        'code' => ' $index === 0 ? \'true\' : \'false\' ',
    ],
    'value_item_name_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(strip_tags((string)($item[\'name\'] ?? (\'Slide \' . ($index + 1)))), ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_sliders_as_index_item' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'loop_sliders_as_index_item_primary' => [
        'kind' => 'php',
        'code' => 'foreach ($sliders as $index => $item): ',
    ],
    'prepare_imagepath' => [
        'kind' => 'php',
        'code' => '                    $imagePath = "/Files/Assets/img/home/sliders/" . $item[\'image\'] . "." . $item[\'image_type\'];
                    ',
    ],
    'value_index' => [
        'kind' => 'echo',
        'code' => ' $index === 0 ? \' active\' : \'\' ',
    ],
    'value_imagepath_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($imagePath, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_item_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(strip_tags((string)($item[\'name\'] ?? \'\')), ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_index_primary' => [
        'kind' => 'echo',
        'code' => ' $index === 0 ? \'fetchpriority="high" loading="eager"\' : \'loading="lazy"\' ',
    ],
    'if_not_empty_item_name' => [
        'kind' => 'php',
        'code' => 'if (!empty($item[\'name\'])): ',
    ],
    'value_index_tertiary' => [
        'kind' => 'echo',
        'code' => ' $index === 0 ? \'<h1 class="zn-slide-title">\' : \'<h2 class="zn-slide-title">\' ',
    ],
    'value_item_name' => [
        'kind' => 'echo',
        'code' => ' filteredContent($item[\'name\']) ',
    ],
    'value_index_alternate' => [
        'kind' => 'echo',
        'code' => ' $index === 0 ? \'</h1>\' : \'</h2>\' ',
    ],
    'end_not_empty_item_name' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_item_content' => [
        'kind' => 'php',
        'code' => 'if (!empty($item[\'content\'])): ',
    ],
    'value_item_content' => [
        'kind' => 'echo',
        'code' => ' filteredContent($item[\'content\']) ',
    ],
    'end_not_empty_item_content' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_sliders_as_index_item_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'if_count_sliders' => [
        'kind' => 'php',
        'code' => 'if (count($sliders) > 1): ',
    ],
    'end_count_sliders' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_not_empty_sliders' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_iswidgetactive_announcements' => [
        'kind' => 'php',
        'code' => 'if (isWidgetActive("announcements")): ',
    ],
    'prepare_visiblebroadcastindex' => [
        'kind' => 'php',
        'code' => '$visibleBroadcastIndex = 0; ',
    ],
    'loop_broadcastrows_as_getbroadcasts' => [
        'kind' => 'php',
        'code' => 'foreach ($broadcastRows as $getBroadcasts): ',
    ],
    'prepare_rawtimeout_isscheduled_timeoutts_isfirstbroadcast_visiblebroadcastindex_catid' => [
        'kind' => 'php',
        'code' => '                        $rawTimeout = trim((string)($getBroadcasts[\'date_timeout\'] ?? \'\'));
                        $isScheduled = $rawTimeout !== \'\'
                            && $rawTimeout !== \'0000-00-00\'
                            && $rawTimeout !== \'0000-00-00 00:00:00\';

                        if ($isScheduled) {
                            $timeoutTs = strtotime($rawTimeout);
                            if ($timeoutTs !== false && $timeoutTs > time()) continue;
                        }

                        $isFirstBroadcast = $visibleBroadcastIndex === 0;
                        $visibleBroadcastIndex++;

                        $catId = (int)($getBroadcasts["category"] ?? 0);
                        $cat = $catId && isset($catMap[$catId]) ? $catMap[$catId] : null;
                        $imagePath = "/Files/Assets/img/broadcasts/" .
                            $getBroadcasts[\'image_id\'] . "." .
                            $getBroadcasts[\'image_type\'];
                        ',
    ],
    'value_getbroadcasts_id_url' => [
        'kind' => 'echo',
        'code' => ' (int)$getBroadcasts["id"] ',
    ],
    'value_getbroadcasts_slug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getBroadcasts["slug"], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_imagepath' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($imagePath, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_getbroadcasts_title_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(strip_tags((string)$getBroadcasts[\'title\']), ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_isfirstbroadcast' => [
        'kind' => 'echo',
        'code' => ' $isFirstBroadcast ? \'eager\' : \'lazy\' ',
    ],
    'value_isfirstbroadcast_primary' => [
        'kind' => 'echo',
        'code' => ' $isFirstBroadcast ? \'fetchpriority="high"\' : \'\' ',
    ],
    'if_cat' => [
        'kind' => 'php',
        'code' => 'if ($cat): ',
    ],
    'value_cat_color' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cat[\'color\'] ?: \'var(--zn-primary)\', ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_cat_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_($cat[\'name\']), ENT_QUOTES, \'UTF-8\') ',
    ],
    'else_cat' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_cat' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getbroadcasts_views' => [
        'kind' => 'echo',
        'code' => ' (int)($getBroadcasts["views"] ?? 0) ',
    ],
    'value_getbroadcasts_commentscount' => [
        'kind' => 'echo',
        'code' => ' (int)($getBroadcasts["comments_count"] ?? 0) ',
    ],
    'value_getbroadcasts_created_kick' => [
        'kind' => 'echo',
        'code' => ' convertTime($getBroadcasts["created_at"], 2) ',
    ],
    'value_getbroadcasts_title' => [
        'kind' => 'echo',
        'code' => ' _($getBroadcasts["title"]) ',
    ],
    'value_getbroadcasts_content' => [
        'kind' => 'echo',
        'code' => ' emoji(limitText(strip_tags($getBroadcasts["content"]), 100)) ',
    ],
    'value_getbroadcasts_id' => [
        'kind' => 'echo',
        'code' => ' (int)$getBroadcasts["id"] ',
    ],
    'value_getbroadcasts_slug' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getBroadcasts["slug"], ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_broadcastrows_as_getbroadcasts' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_iswidgetactive_announcements' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_iswidgetactive_last_orders' => [
        'kind' => 'php',
        'code' => 'if (isWidgetActive("last_orders")): ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.home/data/load_order_limit\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_lastordersrows' => [
        'kind' => 'php',
        'code' => 'if ($lastOrdersRows): ',
    ],
    'loop_lastordersrows_as_row' => [
        'kind' => 'php',
        'code' => 'foreach ($lastOrdersRows as $row): ',
    ],
    'prepare_displaylabel_mvcfragmentvars_versionrow_plugindata_order' => [
        'kind' => 'php',
        'code' => '$displayLabel = trim((string)($row["name"] ?? \'\'));
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.home/data/load_last_version\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                                $lastVersion->execute([(int)$row["urunumunmagazaID"]]);
                                $versionRow = $lastVersion->fetch(PDO::FETCH_ASSOC);
                                if (!empty($versionRow[\'version\'])) {
                                    $displayLabel .= \' \' . $versionRow[\'version\'];
                                }

                                $pluginData = json_decode($row["plugin_data"] ?? \'[]\', true);
                                $order = (int)($row["minecraft"] ?? 0);
                                if (is_array($pluginData)) {
                                    foreach ($pluginData as $item) {
                                        if ((int)($item["order"] ?? -1) === $order && !empty($item["name"])) {
                                            $displayLabel = $item["name"];
                                            break;
                                        }
                                    }
                                }

                                $skins = json_decode($row["skin_data"] ?? \'[]\', true);
                                if (is_array($skins) && !empty($skins[0])) {
                                    $first = $skins[0];
                                    $displayLabel = (string)($first[\'mcname\'] ?? $first[\'name\'] ?? $displayLabel);
                                }

                                $cosmetics = json_decode($row["cosmetic_data"] ?? \'[]\', true);
                                if (is_array($cosmetics) && !empty($cosmetics[0][\'name\'])) {
                                    $displayLabel = (string)$cosmetics[0][\'name\'];
                                }

                                $userId = (int)($row[\'kullaniciID\'] ?? 0);

                                $categoryName = trim((string)($row[\'categoryName\'] ?? \'\'));
                                $parentCategoryName = trim((string)($row[\'parentCategoryName\'] ?? \'\'));

                                if ($parentCategoryName !== \'\' && $categoryName !== \'\') {
                                    $categoryLabel = $parentCategoryName . \' / \' . $categoryName;
                                } elseif ($categoryName !== \'\') {
                                    $categoryLabel = $categoryName;
                                } else {
                                    $categoryLabel = \'\';
                                }

                                $orderLabel = $displayLabel;
                                            ',
    ],
    'value_row_licenselectreatedat_row_licenselectreatedat' => [
        'kind' => 'echo',
        'code' => ' !empty($row["licenseCreatedAt"]) ? date("H:i", strtotime($row["licenseCreatedAt"])) : \'-\' ',
    ],
    'value_userid' => [
        'kind' => 'echo',
        'code' => ' $userId > 0 ? getUserProfileLinkTwo($userId) : \'-\' ',
    ],
    'value_categorylabel_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($categoryLabel !== \'\' ? $categoryLabel : \'-\', ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_categorylabel' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($categoryLabel !== \'\' ? $categoryLabel : \'-\', ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_orderlabel_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($orderLabel, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_orderlabel' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($orderLabel, ENT_QUOTES, \'UTF-8\') . ((int)($row["widgetRepeatCount"] ?? 1) > 1 ? \' <small class="text-body-secondary text-nowrap" data-widget-repeat="order">×\' . (int)$row["widgetRepeatCount"] . \'</small>\' : \'\') ',
    ],
    'end_lastordersrows_as_row' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_lastordersrows' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_lastordersrows' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_iswidgetactive_last_credit_loaders' => [
        'kind' => 'php',
        'code' => 'if (isWidgetActive("last_credit_loaders")): ',
    ],
    'text_latest_credit_loaders' => [
        'kind' => 'echo',
        'code' => ' _("Son") . " " . $getSettings["cashName"] . " " . _("Yükleyenler") ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.home/data/load_credit_limit\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_creditleader' => [
        'kind' => 'php',
        'code' => 'if ($creditLeader): ',
    ],
    'text_top_credit_loader' => [
        'kind' => 'echo',
        'code' => ' _("En Çok") . " " . htmlspecialchars((string)($getSettings["cashName"] ?? _("Kredi")), ENT_QUOTES, \'UTF-8\') . " " . _("Yükleyen"); ',
    ],
    'value_creditleader_user_id' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo((int)$creditLeader["kullaniciID"]) ',
    ],
    'value_creditleader_totalprice' => [
        'kind' => 'echo',
        'code' => ' zonelyHomeFormatCurrencyCredit((float)$creditLeader["totalPrice"]) ',
    ],
    'text_credit' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($getSettings["cashName"] ?? _("Kredi")), ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_creditleader' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_lastcreditrows' => [
        'kind' => 'php',
        'code' => 'if ($lastCreditRows): ',
    ],
    'loop_lastcreditrows_as_row' => [
        'kind' => 'php',
        'code' => 'foreach ($lastCreditRows as $row): ',
    ],
    'value_row_created_at_humanized_row_created_at_humanized' => [
        'kind' => 'echo',
        'code' => ' !empty($row["olusturulmaTarihsel"]) ? date("H:i", strtotime($row["olusturulmaTarihsel"])) : \'-\' ',
    ],
    'value_row_user_id' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo((int)$row["kullaniciID"]) . ((int)($row["widgetRepeatCount"] ?? 1) > 1 ? \' <small class="text-body-secondary text-nowrap" data-widget-repeat="credit">×\' . (int)$row["widgetRepeatCount"] . \'</small>\' : \'\') ',
    ],
    'value_row_price' => [
        'kind' => 'echo',
        'code' => ' zonelyHomeFormatCurrencyCredit((float)$row["price"]) ',
    ],
    'value_getsettings_cashname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getSettings["cashName"], ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_lastcreditrows_as_row' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_lastcreditrows' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_lastcreditrows' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_iswidgetactive_top_credit_loaders' => [
        'kind' => 'php',
        'code' => 'if (isWidgetActive("top_credit_loaders")): ',
    ],
    'text_top_total_credit_loaders' => [
        'kind' => 'echo',
        'code' => ' _("Toplamda En Çok") . " " . $getSettings["cashName"] . " " . _("Yükleyenler") ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.home/data/load_top_limit\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_topcreditrows' => [
        'kind' => 'php',
        'code' => 'if ($topCreditRows): ',
    ],
    'loop_topcreditrows_as_index_row' => [
        'kind' => 'php',
        'code' => 'foreach ($topCreditRows as $index => $row): ',
    ],
    'value_index_detail' => [
        'kind' => 'echo',
        'code' => ' (int)$index + 1 ',
    ],
    'value_row_user_id_primary' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo((int)$row["kullaniciID"]) ',
    ],
    'value_row_totalprice' => [
        'kind' => 'echo',
        'code' => ' zonelyHomeFormatCurrencyCredit((float)$row["totalPrice"]) ',
    ],
    'text_credit_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($getSettings["cashName"] ?? _("Kredi")), ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_topcreditrows_as_index_row' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_topcreditrows' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_topcreditrows' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'community_home_widgets' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \Zonely\MVC\Services\CommunityPresentation::homeWidgets();
ZONELY_COMMUNITY_CODE
    ],

    'community_home_short_widgets' => ['kind'=>'php','code'=>"require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \Zonely\MVC\Services\CommunityPresentation::homeWidgets('short');"],
    'community_home_wide_widgets' => ['kind'=>'php','code'=>"require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \Zonely\MVC\Services\CommunityPresentation::homeWidgets('wide');"],
];
