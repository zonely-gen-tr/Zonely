<?php

require_once __DIR__ . '/../../../../I18n/Runtime.php';

if (!function_exists('zseo_get')) {
    function zseo_get(string $key, $default = '')
    {
        if (function_exists('get')) {
            $value = get($key);
            return $value !== null ? $value : $default;
        }
        return $_GET[$key] ?? $default;
    }

    function zseo_trim($value, int $max = 0): string
    {
        $text = trim((string) $value);
        if ($max > 0) {
            $text = function_exists('mb_substr') ? mb_substr($text, 0, $max, 'UTF-8') : substr($text, 0, $max);
        }
        return $text;
    }

    function zseo_plain($value, int $max = 180): string
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text);
        return zseo_trim($text, $max);
    }

    function zseo_bool($value): bool
    {
        if (is_bool($value))
            return $value;
        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'on', 'yes'], true);
    }

    function zseo_site_url(array $settings): string
    {
        $configured = zseo_trim($settings['siteURL'] ?? '');
        if ($configured !== '')
            return rtrim($configured, '/');
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
        if (strpos($host, ',') !== false)
            $host = trim(explode(',', $host)[0]);
        return $scheme . '://' . trim($host, '/');
    }

    function zseo_abs_url(string $url, array $settings): string
    {
        $url = zseo_trim($url);
        if ($url === '')
            return '';
        if (preg_match('#^https?://#i', $url))
            return $url;
        return zseo_site_url($settings) . '/' . ltrim($url, '/');
    }

    function zseo_current_url(array $settings): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        return zseo_site_url($settings) . '/' . ltrim($uri, '/');
    }

    function zseo_settings_favicon(array $settings): string
    {
        if (!empty($settings['favicon']) && !empty($settings['faviconType'])) {
            return '/Files/Assets/img/favicon/' . $settings['favicon'] . '.' . $settings['faviconType'];
        }
        return '';
    }

    function zseo_settings_logo(array $settings): string
    {
        if (!empty($settings['logo']) && !empty($settings['logoType'])) {
            return '/Files/Assets/img/logo/' . $settings['logo'] . '.' . $settings['logoType'];
        }
        return '';
    }

    function zseo_keywords($value): string
    {
        $raw = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $tags = [];
            foreach ($decoded as $item) {
                if (is_array($item)) {
                    $tags[] = zseo_trim($item['value'] ?? ($item['name'] ?? ''), 64);
                } else {
                    $tags[] = zseo_trim($item, 64);
                }
            }
            return implode(', ', array_filter(array_unique($tags)));
        }
        return zseo_trim(preg_replace('/\s+/', ' ', str_replace(['[', ']', '"'], ' ', $raw)), 500);
    }

    function zseo_apply_placeholders($value, array $context): string
    {
        return strtr((string) $value, [
            '%site_title%' => (string) ($context['site_title'] ?? ''),
            '%site_name%' => (string) ($context['site_name'] ?? ''),
            '%page_title%' => (string) ($context['page_title'] ?? ''),
            '%description%' => (string) ($context['description'] ?? ''),
        ]);
    }

    function zseo_current_cc_lang(): string
    {
        $selLocale = (string) ($_SESSION['countryFlags'] ?? '');
        $ccLang = strtolower(substr($selLocale, 0, 2));
        $supported = [
            'cs',
            'de',
            'en',
            'es',
            'fr',
            'hi',
            'hu',
            'it',
            'ja',
            'nb',
            'nl',
            'pl',
            'pt',
            'ro',
            'ru',
            'sv',
            'tr',
            'vi',
            'zh',
        ];

        if ($ccLang === '') {
            $ccLang = 'tr';
        }
        if (!in_array($ccLang, $supported, true)) {
            $ccLang = 'en';
        }

        return $ccLang;
    }

    function zseo_label_text(string $tr, string $en): string
    {
        if (zseo_current_cc_lang() === 'tr') {
            return function_exists('_') ? _($tr) : $tr;
        }

        return $en;
    }

    function zseo_route_label_dataset(): array
    {
        return [
            'main.home' => [\mvc_i18n_label('ui_778110244710205c'), 'Home'],
            'main.forks' => [\mvc_i18n_label('ui_73885be0e226635a'), 'Forks'],
            'profiles.goldbanks' => [\mvc_i18n_label('ui_4ca0a17b94bbbe9a'), 'Gold Bank'],
            'main.page.premium' => ['Premium', 'Premium'],
            'main.games' => [\mvc_i18n_label('ui_b26e44e30dbe480c'), 'Games'],
            'main.seasons' => [\mvc_i18n_label('ui_d4c25eeefd2a3476'), 'Seasons'],
            'main.user' => [\mvc_i18n_label('ui_bf65aa04bd88111d'), 'Profile'],
            'main.suggestions' => [\mvc_i18n_label('ui_98dc8ca637ee1e80'), 'Suggestions'],
            'main.consultations' => [\mvc_i18n_label('ui_8c8c0aaff0730618'), 'Consultations'],
            'main.auctions' => [\mvc_i18n_label('ui_eae48e4a5f49bc5e'), 'Auctions'],
            'profiles.home' => [\mvc_i18n_label('ui_7e34e8a3c7d6ded2'), 'Account'],
            'profiles.afkbot' => ['AFK Bot', 'AFK Bot'],
            'profiles.choosetowin' => [\mvc_i18n_label('ui_150aa2595463e0c6'), 'Choose To Win'],
            'profiles.advertising' => [\mvc_i18n_label('ui_99da9c6e62bfd64a'), 'Advertising'],
            'profiles.credit-give' => [\mvc_i18n_label('ui_f9cf33e7663951ab'), 'Give Credit'],
            'profiles.password-change' => [\mvc_i18n_label('ui_57b610da8f50692d'), 'Password Change'],
            'profiles.social' => [\mvc_i18n_label('ui_2c2372f99aef4af9'), 'Social'],
            'profiles.spintowin' => [\mvc_i18n_label('ui_ce19c5fc7426356a'), 'Spin To Win'],
            'profiles.update' => [\mvc_i18n_label('ui_da4d4840186e7d8a'), 'Update Profile'],
            'main.special.pages' => [\mvc_i18n_label('ui_bd8a47e2b757dbae'), 'Custom Page'],
            'entries.login' => [\mvc_i18n_label('ui_43e812b3480c3325'), 'Login'],
            'entries.register' => [\mvc_i18n_label('ui_eabf29e77deae6f2'), 'Register'],
            'entries.recover' => [\mvc_i18n_label('ui_86ce4737ff57ed8c'), 'Recovery'],
            'entries.logout' => [\mvc_i18n_label('ui_ca3a213d66b035b0'), 'Logout'],
            'main.broadcasts.list' => [\mvc_i18n_label('ui_5d703a435fc13db5'), 'Broadcasts'],
            'main.broadcasts.view' => [\mvc_i18n_label('ui_5eb8b5e576d778cf'), 'Broadcast Detail'],
            'main.videos' => [\mvc_i18n_label('ui_fe072f2a29d719dd'), 'Videos'],
            'main.skins' => ['Skinler', 'Skins'],
            'main.campaigns' => [\mvc_i18n_label('ui_379351fd37d73d80'), 'Campaigns'],
            'main.zonelypay' => ['ZonelyPay', 'ZonelyPay'],
            'main.punishments' => [\mvc_i18n_label('ui_918da396ca8659b3'), 'Punishments'],
            'main.staffs' => ['Ekip', 'Staff'],
            'main.status' => [\mvc_i18n_label('ui_1a6c32306196cf8a'), 'Status'],
            'main.banned' => [\mvc_i18n_label('ui_20d43f829e6cb8d0'), 'Banned'],
            'blocked' => [\mvc_i18n_label('ui_060fa201b4360976'), 'Blocked'],
            'main.appeals.list' => [\mvc_i18n_label('ui_49c535cf42b1283b'), 'Appeals List'],
            'profiles.appeals' => [\mvc_i18n_label('ui_351b6ecc665f8da8'), 'My Appeals'],
            'profiles.redemptions' => ['Kodlar', 'Redemptions'],
            'main.votepage' => [\mvc_i18n_label('ui_1ac6ba509838fce7'), 'Vote'],
            'main.web-join' => [\mvc_i18n_label('ui_f5d7bb18acb2135d'), 'Web Join'],
            'main.crates' => [\mvc_i18n_label('ui_471fdaa7fe31da07'), 'Crates'],
            'main.scratchcards' => [\mvc_i18n_label('ui_e6bc602622edf10a'), 'Scratch Cards'],
            'main.credits' => [\mvc_i18n_label('ui_fe9db77b0dca2052'), 'Credits'],
            'main.giveaways' => [\mvc_i18n_label('ui_53ece4877b8eb565'), 'Giveaways'],
            'main.faqs' => [\mvc_i18n_label('ui_69b72030571a02f4'), 'Help'],
            'profiles.credits' => ['Krediler', 'Credits'],
            'main.shop' => [\mvc_i18n_label('ui_1f723e48e4af1c79'), 'Shop'],
            'profiles.livesupports' => [\mvc_i18n_label('ui_f26f3e791a67cbc9'), 'Support'],
            'main.verify' => [\mvc_i18n_label('ui_97e686caa1b4c3e7'), 'Verify'],
            'main.esports' => ['E-Spor', 'Esports'],
            'main.maintenance' => [\mvc_i18n_label('ui_567b2113d15387ce'), 'Maintenance'],
            'main.page.terms' => [\mvc_i18n_label('ui_4c0df5880d87861d'), 'Terms'],
            'profiles.domains' => ['Domainler', 'Domains'],
            'main.license.check' => ['Lisans Kontrol', 'License Check'],
            'profiles.logs' => [\mvc_i18n_label('ui_fe5186b5014c1028'), 'Logs'],
            'main.votes' => [\mvc_i18n_label('ui_2c46895092bbfe73'), 'Introductions'],
            'profiles.myproducts' => [\mvc_i18n_label('ui_64feb5fc394d7f4f'), 'My Products'],
            'profiles.mycosmetics' => [\mvc_i18n_label('ui_78577ff2ae94c333'), 'My Cosmetics'],
            'main.page.error' => [\mvc_i18n_label('ui_b238ae9a42c43818'), 'Error Page'],
        ];
    }

    function zseo_human_route(string $route): string
    {
        if ($route === '__global__')
            return 'Zonely';
        $dataset = zseo_route_label_dataset();
        if (isset($dataset[$route])) {
            return zseo_label_text((string) $dataset[$route][0], (string) $dataset[$route][1]);
        }
        $label = preg_replace('/^(main|profiles|entries)\./', '', $route);
        $label = str_replace(['.', '-', '_'], ' ', (string) $label);
        $label = preg_replace('/\s+/', ' ', trim($label));
        return $label !== '' ? ucwords($label) : $route;
    }

    function zseo_fetch_row($db, string $route, ?bool $v2Visible = null): array
    {
        try {
            if ($v2Visible === null) {
                $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/prepare_table_exists_query', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $exists->execute(['seo_settings_v2']);
                $v2Visible = (bool) $exists->fetchColumn();
            }
            if ($v2Visible) {
                $global = [];
                $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_global_seo_setting', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $globalStmt->execute(['__global__']);
                $global = $globalStmt->fetch(PDO::FETCH_ASSOC) ?: [];

                if (!empty($global) && zseo_bool($global['global_mode'] ?? false)) {
                    return $global;
                }
                $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_route_seo_setting_alternate', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $stmt->execute([$route]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return $row ?: $global;
            }
        } catch (Throwable $ignored) {
        }

        try {
            $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_seo_setting', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $stmt->execute([$route]);
            $legacy = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($legacy) {
                $legacy['title_suffix'] = '';
                $legacy['embed_color'] = '#5865f2';
                $legacy['keywords'] = '';
                $legacy['robots'] = 'index,follow';
                return $legacy;
            }
        } catch (Throwable $ignored) {
        }

        return [];
    }

    function zseo_table_exists($db, string $table): bool
    {
        try {
            $table = str_replace('`', '', $table);
            $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/check_dynamic_table', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            return $stmt !== false;
        } catch (Throwable $ignored) {
            return false;
        }
    }

    function zseo_has_active_global($db): bool
    {
        try {
            if (!zseo_table_exists($db, 'seo_settings_v2'))
                return false;
            $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/check_route_seo_setting', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $stmt->execute(['__global__']);
            return (bool) $stmt->fetchColumn();
        } catch (Throwable $ignored) {
            return false;
        }
    }

    function zseo_resolve_db($loggedDbCandidate, $dbCandidate)
    {
        $candidates = [];

        if (is_object($loggedDbCandidate) && method_exists($loggedDbCandidate, 'prepare') && method_exists($loggedDbCandidate, 'query')) {
            $candidates[] = $loggedDbCandidate;
        }
        if (is_object($dbCandidate) && method_exists($dbCandidate, 'prepare') && method_exists($dbCandidate, 'query')) {
            $alreadyAdded = false;
            foreach ($candidates as $candidate) {
                if ($candidate === $dbCandidate) {
                    $alreadyAdded = true;
                    break;
                }
            }
            if (!$alreadyAdded)
                $candidates[] = $dbCandidate;
        }

        foreach ($candidates as $candidate) {
            if (zseo_has_active_global($candidate)) {
                return $candidate;
            }
        }

        foreach ($candidates as $candidate) {
            if (zseo_table_exists($candidate, 'seo_settings_v2')) {
                return $candidate;
            }
        }

        if (!empty($candidates)) {
            return $candidates[0];
        }

        throw new RuntimeException(\mvc_i18n_label('ui_5be602d54b74437c'));
    }

    function zseo_fetch_global_row($db, &$v2Visible = null): array
    {
        $v2Visible = null;
        try {
            $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/prepare_table_exists_query_secondary', get_defined_vars());
            if (is_array($__mvcFragmentVars)) {
                extract($__mvcFragmentVars, EXTR_OVERWRITE);
            }
            unset($__mvcFragmentVars);

            $executed = $exists->execute(['seo_settings_v2']);
            $visible = $exists->fetchColumn();
            // Reuse metadata only for this connection and this title calculation.
            if ($executed && $db instanceof \PDO && $exists instanceof \PDOStatement) {
                try {
                    if ($exists->errorCode() === '00000' && !$db->inTransaction()) {
                        $v2Visible = (bool) $visible;
                    }
                } catch (\Throwable $ignored) {
                    $v2Visible = null;
                }
            }
            if ($visible) {
                $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_global_seo_setting_secondary', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $globalStmt->execute(['__global__']);
                return $globalStmt->fetch(PDO::FETCH_ASSOC) ?: [];
            }
        } catch (Throwable $ignored) {
        }

        return [];
    }

    function zseo_fetch_route_row($db, string $route, ?bool $v2Visible = null): array
    {
        try {
            if ($v2Visible === null) {
                $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/prepare_table_exists_query_alternate', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $exists->execute(['seo_settings_v2']);
                $v2Visible = (bool) $exists->fetchColumn();
            }
            if ($v2Visible) {
                $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_route_seo_setting', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $stmt->execute([$route]);
                return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
            }
        } catch (Throwable $ignored) {
        }

        return [];
    }

    function zseo_dynamic_context($db, string $route, array $settings): array
    {
        $dynamic = [];

        if ($route === 'main.broadcasts.view' && zseo_get('id') !== '') {
            try {
                $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_broadcast', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $stmt->execute([zseo_get('id')]);
                $broadcast = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($broadcast) {
                    $dynamic['title'] = zseo_trim($broadcast['title'] ?? '', 180);
                    $dynamic['description'] = zseo_plain($broadcast['content'] ?? '', 180);
                    if (!empty($broadcast['image_id']) && !empty($broadcast['image_type'])) {
                        $dynamic['image'] = '/Files/Assets/img/broadcasts/' . $broadcast['image_id'] . '.' . $broadcast['image_type'];
                    }
                    $slug = zseo_trim($broadcast['slug'] ?? zseo_get('slug'));
                    if ($slug !== '') {
                        $dynamic['canonical_url'] = '/broadcast/' . (int) $broadcast['id'] . '/' . $slug;
                    }
                    $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_tag_stmt', get_defined_vars());
                    if (is_array($__mvcFragmentVars)) {
                        extract($__mvcFragmentVars, EXTR_OVERWRITE);
                    }
                    unset($__mvcFragmentVars);

                    $tagStmt->execute([(int) $broadcast['id']]);
                    $tags = [];
                    foreach ($tagStmt->fetchAll(PDO::FETCH_ASSOC) ?: [] as $tag) {
                        $name = zseo_trim($tag['name'] ?? '', 64);
                        if ($name !== '')
                            $tags[] = $name;
                    }
                    if (!empty($tags))
                        $dynamic['keywords'] = implode(', ', array_unique($tags));
                }
            } catch (Throwable $ignored) {
            }
        }

        if ($route === 'main.consultations') {
            try {
                if (zseo_get('categoryslug') !== '' && zseo_get('id') !== '' && zseo_get('slug') !== '') {
                    $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_consultation', get_defined_vars());
                    if (is_array($__mvcFragmentVars)) {
                        extract($__mvcFragmentVars, EXTR_OVERWRITE);
                    }
                    unset($__mvcFragmentVars);

                    $stmt->execute([zseo_get('id'), zseo_get('slug')]);
                    $topic = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($topic) {
                        $dynamic['title'] = zseo_trim($topic['name'] ?? '', 180);
                        $dynamic['description'] = zseo_plain($topic['content'] ?? ($topic['section_content'] ?? ''), 180);
                        if (!empty($topic['section_image_id']) && !empty($topic['section_image_type'])) {
                            $dynamic['image'] = '/Files/Assets/img/consultations/sections/' . $topic['section_image_id'] . '.' . $topic['section_image_type'];
                        }
                        $dynamic['canonical_url'] = '/consultations/' . zseo_trim(zseo_get('categoryslug'), 120) . '/' . (int) $topic['id'] . '/' . zseo_trim($topic['slug'] ?? zseo_get('slug'), 120);
                        $dynamic['keywords'] = implode(', ', array_filter([$topic['name'] ?? '', $topic['section_name'] ?? '', 'forum', \mvc_i18n_label('ui_885ab4a4485e743a')]));
                    }
                } elseif (zseo_get('categories') !== '') {
                    $__mvcFragmentVars = mvc_fragment('Navigations/titles/data/load_consultationssection', get_defined_vars());
                    if (is_array($__mvcFragmentVars)) {
                        extract($__mvcFragmentVars, EXTR_OVERWRITE);
                    }
                    unset($__mvcFragmentVars);

                    $stmt->execute([zseo_get('categories')]);
                    $section = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($section) {
                        $dynamic['title'] = zseo_trim($section['name'] ?? '', 180);
                        $dynamic['description'] = zseo_plain($section['content'] ?? '', 180);
                        if (!empty($section['image_id']) && !empty($section['image_type'])) {
                            $dynamic['image'] = '/Files/Assets/img/consultations/sections/' . $section['image_id'] . '.' . $section['image_type'];
                        }
                        $dynamic['canonical_url'] = '/consultations/categories/' . zseo_trim($section['slug'] ?? zseo_get('categories'), 120);
                        $dynamic['keywords'] = implode(', ', array_filter([$section['name'] ?? '', 'forum', \mvc_i18n_label('ui_885ab4a4485e743a')]));
                    }
                }
            } catch (Throwable $ignored) {
            }
        }

        return $dynamic;
    }
}

$inheritedRoute = isset($route) ? zseo_trim((string) $route, 190) : '';
$requestRoute = zseo_trim((string) zseo_get('route', ''), 190);

if ($inheritedRoute !== '') {
    $route = $inheritedRoute;
} elseif ($requestRoute !== '') {
    $route = $requestRoute;
} else {
    $route = 'main.home';
}

$settings = is_array($getSettings ?? null) ? $getSettings : [];

if (
    empty($settings['siteURL']) &&
    isset($siteURL) &&
    trim((string) $siteURL) !== ''
) {
    $settings['siteURL'] = rtrim(trim((string) $siteURL), '/');
}

$seoDb = zseo_resolve_db(
    (isset($loggedDb) ? $loggedDb : null),
    (isset($db) ? $db : null)
);

$zseoTableVisibleForTitle = null;
$globalSeoRow = zseo_fetch_global_row($seoDb, $zseoTableVisibleForTitle);
$pageSeoRow = zseo_fetch_route_row($seoDb, $route, $zseoTableVisibleForTitle);
$dynamicSeo = zseo_dynamic_context($seoDb, $route, $settings);

$usingGlobalMode = !empty($globalSeoRow) &&
    zseo_bool($globalSeoRow['global_mode'] ?? false);

require_once __ROOT__ . '/Files/Src/MVC/Services/SeoDiscoveryService.php';
$discoverySeo = !$usingGlobalMode ? \Zonely\MVC\Services\SeoDiscoveryService::context($seoDb, $route) : [];
$dynamicSeo += $discoverySeo;

if ($usingGlobalMode) {
    $seoRow = $globalSeoRow;
} elseif (!empty($pageSeoRow)) {
    $seoRow = $pageSeoRow;
} elseif (!empty($globalSeoRow)) {
    $seoRow = $globalSeoRow;
} else {
    $seoRow = zseo_fetch_row($seoDb, $route, $zseoTableVisibleForTitle);
}
unset($zseoTableVisibleForTitle);

$siteTitle = zseo_trim($settings['team'] ?? 'Zonely', 255);
$siteHeadline = zseo_trim($settings['slogan'] ?? '', 255);
if ($siteHeadline === '')
    $siteHeadline = $siteTitle;
$defaultDescription = zseo_trim($settings['desc'] ?? _('Zonely web deneyimi.'), 180);
$fallbackPageTitle = zseo_trim(zseo_human_route($route), 180);
$placeholderContext = [
    'site_title' => $siteHeadline,
    'site_name' => $siteTitle,
    'page_title' => zseo_trim($dynamicSeo['title'] ?? ($pageSeoRow['title'] ?? $fallbackPageTitle), 180),
    'description' => zseo_trim($dynamicSeo['description'] ?? ($pageSeoRow['description'] ?? $defaultDescription), 180),
];
if ($placeholderContext['page_title'] === '')
    $placeholderContext['page_title'] = $siteTitle;
if ($placeholderContext['description'] === '')
    $placeholderContext['description'] = $defaultDescription;
$suffix = zseo_trim(zseo_apply_placeholders($seoRow['title_suffix'] ?? $siteTitle, $placeholderContext), 255);

$titleTemplate = zseo_trim($seoRow['title'] ?? '', 1000);
if ($titleTemplate !== '') {
    $baseTitle = zseo_trim(zseo_apply_placeholders($titleTemplate, $placeholderContext), 255);
} else {
    $resolvedPageTitle = zseo_trim($placeholderContext['page_title'] ?? $fallbackPageTitle, 180);
    $baseTitle = $siteTitle;

    if ($resolvedPageTitle !== '' && $resolvedPageTitle !== $siteTitle) {
        $baseTitle .= ' - ' . $resolvedPageTitle;
    }

    $baseTitle = zseo_trim($baseTitle, 255);
}

$hasExplicitPageTitle = !empty($pageSeoRow['title']) || (($seoRow['route'] ?? '') === $route && !empty($seoRow['title']));
if (!$usingGlobalMode && !empty($dynamicSeo['title']) && (empty($discoverySeo['title']) || !$hasExplicitPageTitle)) {
    $seoTitle = $dynamicSeo['title'] . ($suffix !== '' ? ' • ' . $suffix : '');
} else {
    $seoTitle = $baseTitle;
    if ($suffix !== '' && $suffix !== $baseTitle && strpos($seoTitle, $suffix) === false) {
        $seoTitle .= ' • ' . $suffix;
    }
}

$descriptionSource = (!$usingGlobalMode && !empty($dynamicSeo['description']) && (empty($discoverySeo['description']) || empty($pageSeoRow['description'])))
    ? $dynamicSeo['description']
    : ($seoRow['description'] ?? $defaultDescription);
$seoDescription = zseo_trim(zseo_apply_placeholders($descriptionSource, $placeholderContext), 180);
if ($seoDescription === '')
    $seoDescription = $defaultDescription;

$settingsLogo = zseo_settings_logo($settings);
$settingsFavicon = zseo_settings_favicon($settings);

$exactRouteImage = zseo_trim($pageSeoRow['image'] ?? '', 1000);
$effectiveSeoImage = zseo_trim($seoRow['image'] ?? '', 1000);
$globalSeoImage = zseo_trim($globalSeoRow['image'] ?? '', 1000);
$dynamicSeoImage = zseo_trim(!$usingGlobalMode ? ($dynamicSeo['image'] ?? '') : '', 1000);

if ($usingGlobalMode) {
    $seoImage = $effectiveSeoImage !== '' ? $effectiveSeoImage : $globalSeoImage;
} elseif ($exactRouteImage !== '') {
    $seoImage = $exactRouteImage;
} elseif ($dynamicSeoImage !== '') {
    $seoImage = $dynamicSeoImage;
} elseif ($effectiveSeoImage !== '') {
    $seoImage = $effectiveSeoImage;
} else {
    $seoImage = $globalSeoImage;
}

$seoHasLargeImage = $seoImage !== '';

if ($seoImage === '') {
    $seoImage = zseo_trim(
        (trim((string) ($seoRow['embed_logo'] ?? '')) !== '' ? $seoRow['embed_logo'] : '')
            ?: (trim((string) ($globalSeoRow['embed_logo'] ?? '')) !== '' ? $globalSeoRow['embed_logo'] : '')
            ?: $settingsLogo,
        1000
    );
}
if ($seoImage === '') {
    $seoImage = '/default-image.jpg';
}

$favicon = $settingsFavicon;
if (($globalSeoRow['favicon_source'] ?? 'settings') === 'custom' && !empty($globalSeoRow['favicon_url'])) {
    $favicon = zseo_trim($globalSeoRow['favicon_url'], 1000);
}
if (($seoRow['favicon_source'] ?? 'settings') === 'custom' && !empty($seoRow['favicon_url'])) {
    $favicon = zseo_trim($seoRow['favicon_url'], 1000);
}

$canonical = zseo_trim((!$usingGlobalMode ? ($dynamicSeo['canonical_url'] ?? '') : '') ?: ($seoRow['canonical_url'] ?? ''), 1000);
if ($canonical === '')
    $canonical = zseo_current_url($settings);
$keywordSource = (!$usingGlobalMode && !empty($dynamicSeo['keywords']))
    ? $dynamicSeo['keywords']
    : ($seoRow['keywords'] ?? zseo_keywords($settings['tags'] ?? ''));
$keywords = zseo_trim(zseo_apply_placeholders($keywordSource, $placeholderContext), 700);
$robots = zseo_trim($seoRow['robots'] ?? 'index,follow', 80);
if (str_starts_with($route, 'profiles.') || str_starts_with($route, 'entries.'))
    $robots = 'noindex,follow';
$themeColor = zseo_trim($seoRow['embed_color'] ?? '#5865f2', 16);
$embedLogo = zseo_trim($seoRow['embed_logo'] ?? '', 1000);
if ($embedLogo === '')
    $embedLogo = zseo_trim($globalSeoRow['embed_logo'] ?? '', 1000);
if ($embedLogo === '')
    $embedLogo = $settingsLogo;

if (($settings["installStatus"] ?? 1) != 1) {
    $seoTitle = "Zonely " . _("Yazılımı • Kurulum Sayfası");
    $seoDescription = "Zonely " . _("kurulum ekranı");
    $seoImage = "/default-install.jpg";
    $seoHasLargeImage = true;
}

$seoCardType = $seoHasLargeImage ? 'summary_large_image' : 'summary';
$seoImageAbs = zseo_abs_url($seoImage, $settings);
$faviconAbs = zseo_abs_url($favicon, $settings);
$canonicalAbs = zseo_abs_url($canonical, $settings);
$embedLogoAbs = zseo_abs_url($embedLogo, $settings);
$globalControlsRow = !empty($globalSeoRow) ? $globalSeoRow : $seoRow;
$pageMarqueeEnabled = zseo_bool($seoRow['title_marquee_enabled'] ?? false);
$pageNotificationEnabled = zseo_bool($seoRow['title_notification_enabled'] ?? false) || zseo_bool($seoRow['favicon_badge_enabled'] ?? false);
if ($pageMarqueeEnabled) {
    $globalControlsRow['title_marquee_enabled'] = 1;
    $globalControlsRow['title_marquee_speed'] = $seoRow['title_marquee_speed'] ?? ($globalControlsRow['title_marquee_speed'] ?? 900);
    $globalControlsRow['title_marquee_separator'] = $seoRow['title_marquee_separator'] ?? ($globalControlsRow['title_marquee_separator'] ?? ' • ');
}
if ($pageNotificationEnabled) {
    $globalControlsRow['title_notification_enabled'] = $seoRow['title_notification_enabled'] ?? 0;
    $globalControlsRow['favicon_badge_enabled'] = $seoRow['favicon_badge_enabled'] ?? 0;
    $globalControlsRow['favicon_badge_poll'] = $seoRow['favicon_badge_poll'] ?? 0;
}
$globalControlsRow['rss_enabled'] = (zseo_bool($seoRow['rss_enabled'] ?? false) || zseo_bool($globalControlsRow['rss_enabled'] ?? false)) ? 1 : 0;
$notificationEnabled = zseo_bool($globalControlsRow['title_notification_enabled'] ?? false) || zseo_bool($globalControlsRow['favicon_badge_enabled'] ?? false);
$marqueeEnabled = zseo_bool($globalControlsRow['title_marquee_enabled'] ?? false);
$rssEnabled = zseo_bool($globalControlsRow['rss_enabled'] ?? false);
$rssUrl = zseo_abs_url('/Files/Controllers/ControllersAll.php?main=SeoRss', $settings);

$seoAuthor = zseo_trim($settings['author'] ?? '', 160);
if ($seoAuthor === '' || preg_match('/^or[çc]un\s+d[öo]nmez$/iu', $seoAuthor)) {
    $seoAuthor = 'Zonely';
}
$seoLocaleMap = [
    'tr' => 'tr_TR',
    'en' => 'en_US',
    'de' => 'de_DE',
    'fr' => 'fr_FR',
    'es' => 'es_ES',
    'it' => 'it_IT',
    'pt' => 'pt_PT',
    'ru' => 'ru_RU',
    'nl' => 'nl_NL',
    'pl' => 'pl_PL',
    'cs' => 'cs_CZ',
    'hu' => 'hu_HU',
    'ro' => 'ro_RO',
    'sv' => 'sv_SE',
    'nb' => 'nb_NO',
    'vi' => 'vi_VN',
    'hi' => 'hi_IN',
    'ja' => 'ja_JP',
    'zh' => 'zh_CN',
];
$seoLocale = $seoLocaleMap[zseo_current_cc_lang()] ?? 'tr_TR';

$faviconPath = (string) (parse_url($faviconAbs, PHP_URL_PATH) ?: '');
$faviconExt = strtolower(pathinfo($faviconPath, PATHINFO_EXTENSION));
$faviconMime = [
    'ico' => 'image/x-icon',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'webp' => 'image/webp',
    'gif' => 'image/gif',
    'svg' => 'image/svg+xml',
][$faviconExt] ?? 'image/x-icon';
