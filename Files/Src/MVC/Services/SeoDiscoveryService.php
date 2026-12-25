<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class SeoDiscoveryService
{
    private static function plain($s, int $n = 180): string
    {
        return mb_substr(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $s), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? ''), 0, $n);
    }

    private static function row($db, string $table, int $id, array $columns): array
    {
        if (!$id)
            return [];
        if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])) {
            foreach ($GLOBALS['demoData'][$table] ?? [] as $r)
                if ((int) $r['id'] === $id)
                    return $r;
            return [];
        }
        $s = $db->prepare('SELECT `' . implode('`,`', $columns) . '` FROM `' . $table . '` WHERE id=? LIMIT 1');
        $s->execute([$id]);
        return $s->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    public static function context($db, string $route): array
    {
        $get = fn($k) => function_exists('get') ? \get($k) : ($_GET[$k] ?? null);
        $title = '';
        $description = '';
        try {
            if ($route === 'main.shop') {
                if ((int) $get('productid') > 0) {
                    $r = self::row($db, 'products', (int) $get('productid'), ['id', 'name', 'details', 'contents']);
                    $title = $r['name'] ?? '';
                    $description = $r['details'] ?? $r['contents'] ?? '';
                } elseif ($get('server') || $get('category')) {
                    $slug = (string) ($get('category') ?: $get('server'));
                    if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])) {
                        $r = [];
                        foreach ($GLOBALS['demoData']['productcategories'] ?? [] as $v)
                            if (($v['slug'] ?? '') === $slug)
                                $r = $v;
                    } else {
                        $s = $db->prepare('SELECT name,content FROM productcategories WHERE slug=? LIMIT 1');
                        $s->execute([$slug]);
                        $r = $s->fetch(\PDO::FETCH_ASSOC) ?: [];
                    }
                    $title = $r['name'] ?? '';
                    $description = $r['content'] ?? '';
                } else
                    $title = \mvc_i18n_label('ui_1f723e48e4af1c79');
            } elseif ($route === 'main.seasons') {
                $r = self::row($db, 'seasons', (int) $get('season'), ['id', 'title', 'season_active']);
                $title = isset($r['season_active']) && !$r['season_active'] ? '' : ($r['title'] ?? \mvc_i18n_label('ui_d4c25eeefd2a3476'));
            } elseif ($route === 'main.special.pages') {
                $r = self::row($db, 'specialpages', (int) $get('id'), ['id', 'name', 'content']);
                $title = $r['name'] ?? '';
                $description = $r['content'] ?? '';
            } else
                $title = ['main.games' => \mvc_i18n_label('ui_b26e44e30dbe480c'), 'main.broadcasts.list' => \mvc_i18n_label('ui_5d703a435fc13db5'), 'main.consultations' => \mvc_i18n_label('ui_fd36436116ce0e26'), 'main.faqs' => \mvc_i18n_label('ui_86ad8c28a42aa5e6'), 'main.status' => \mvc_i18n_label('ui_1a6c32306196cf8a'), 'main.polls' => \mvc_i18n_label('ui_90d50b29bd7787f2'), 'main.season-pass' => 'Sezon Bileti'][$route] ?? '';
        } catch (\Throwable $e) {
            error_log('[SEO discovery] ' . $e->getMessage());
            return [];
        }
        $out = [];
        if (self::plain($title) !== '')
            $out['title'] = self::plain($title);
        if (self::plain($description) !== '')
            $out['description'] = self::plain($description);
        return $out;
    }

    public static function xml($db, array $settings, string $root): string
    {
        $site = rtrim(trim((string) ($settings['siteURL'] ?? $settings['siteurl'] ?? '')), '/');
        if ($site === '' && class_exists(\PremiumLocal::class, false)) {
            $licensedHost = \PremiumLocal::license()['domainAdress'] ?? '';
            if ($licensedHost !== '')
                $site = 'https://' . $licensedHost;
        }
        $parts = parse_url($site);
        if (!$parts || !in_array($parts['scheme'] ?? '', ['http', 'https'], true) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass']) || str_contains($site, "\n"))
            throw new \RuntimeException(\mvc_i18n_label('ui_a34192ce4ee70ecf'));
        $seoRows = [];
        try {
            if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']))
                $seoRows = $GLOBALS['demoData']['seo_settings_v2'] ?? [];
            else
                $seoRows = $db->query('SELECT route,robots,global_mode FROM seo_settings_v2 WHERE is_active=1')->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
        }
        $seoRows = array_column($seoRows, null, 'route');
        $paths = [];
        $filters = [];
        try {
            require_once __DIR__ . '/NavigationService.php';
            $navigation = new NavigationService($root, $db, !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) ? $root . '/demo/navigation-state.json' : null);
            $filters = $navigation->filters();
        } catch (\Throwable $e) {
            error_log('[Sitemap routes] ' . $e->getMessage());
        }
        $link = static function ($p) use ($filters) {
            foreach ($filters as $f) {
                $values = RouteCatalog::match($f['lastUrl'], $p);
                if ($values !== null)
                    return RouteCatalog::fill($f['newUrl'], $values);
            }
            return $p;
        };
        $add = function (string $path, ?string $date = null) use (&$paths, $site, $link, $seoRows) {
            $route = match (true) {
                str_starts_with($path, '/shop') => 'main.shop',
                str_starts_with($path, '/broadcast/') => 'main.broadcasts.view',
                str_starts_with($path, '/consultations/') => 'main.consultations',
                str_starts_with($path, '/pages/') => 'main.special.pages',
                str_starts_with($path, '/seasons/') => 'main.seasons',
                default => 'main.home'
            };
            $global = $seoRows['__global__'] ?? [];
            $row = !empty($global['global_mode']) ? $global : ($seoRows[$route] ?? $global);
            if (preg_match('/(?:^|[,\s])noindex(?:$|[,\s])/i', (string) ($row['robots'] ?? '')))
                return;
            if (count($paths) >= 50000)
                return;
            $url = $site . $link($path);
            $last = null;
            if ($date && substr($date, 0, 4) >= '1970') {
                try {
                    $d = new \DateTimeImmutable($date);
                    if ($d->getTimestamp() <= time() + 300)
                        $last = $d->format('c');
                } catch (\Throwable $e) {
                }
            }
            $paths[$url] = $last;
        };
        $rows = function (string $table, array $columns) use ($db) {
            if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']))
                return $GLOBALS['demoData'][$table] ?? [];
            try {
                return $db->query('SELECT `' . implode('`,`', $columns) . '` FROM `' . $table . '` ORDER BY id LIMIT 50000')->fetchAll(\PDO::FETCH_ASSOC);
            } catch (\Throwable $e) {
                if ((string) $e->getCode() !== '42S02')
                    error_log('[Sitemap ' . $table . '] ' . $e->getMessage());
                return [];
            }
        };
        $slug = fn($v) => is_string($v) && preg_match('/^[a-zA-Z0-9_-]+$/D', $v);
        $addons = $settings['addons'] ?? [];
        if (is_string($addons))
            $addons = json_decode($addons, true) ?: [];
        $add('/');
        $add('/shop');
        $cats = [];
        foreach ($rows('productcategories', ['id', 'slug', 'created_at']) as $r)
            if ($slug($r['slug'] ?? null)) {
                $cats[(int) $r['id']] = $r['slug'];
                $add('/shop/' . $r['slug'], $r['created_at'] ?? null);
            }
        foreach ($rows('products', ['id', 'categoryID', 'slug', 'created_at']) as $r)
            if (isset($cats[(int) $r['categoryID']]) && $slug($r['slug'] ?? null))
                $add('/shop/' . $cats[(int) $r['categoryID']] . '/' . (int) $r['id'] . '/' . $r['slug'], $r['created_at'] ?? null);
        foreach ($rows('broadcasts', ['id', 'slug', 'created_at', 'updated_at']) as $r)
            if ($slug($r['slug'] ?? null))
                $add('/broadcast/' . (int) $r['id'] . '/' . $r['slug'], max($r['updated_at'] ?? '', $r['created_at'] ?? '') ?: null);
        $sections = [];
        foreach ($rows('consultationssections', ['id', 'slug']) as $r)
            if ($slug($r['slug'] ?? null))
                $sections[(int) $r['id']] = $r['slug'];
        foreach ($rows('consultations', ['id', 'categoryid', 'slug', 'created_at', 'updated_at']) as $r)
            if (isset($sections[(int) $r['categoryid']]) && $slug($r['slug'] ?? null))
                $add('/consultations/' . $sections[(int) $r['categoryid']] . '/' . (int) $r['id'] . '/' . $r['slug'], max($r['updated_at'] ?? '', $r['created_at'] ?? '') ?: null);
        foreach ($rows('specialpages', ['id', 'tag', 'created_at']) as $r)
            if ($slug($r['tag'] ?? null))
                $add('/pages/' . (int) $r['id'] . '/' . $r['tag'], $r['created_at'] ?? null);
        if (!empty($addons['ingame']))
            foreach ($rows('seasons', ['id', 'season_active', 'created_at', 'updated_at']) as $r)
                if (!empty($r['season_active']))
                    $add('/seasons/' . (int) $r['id'], max($r['updated_at'] ?? '', $r['created_at'] ?? '') ?: null);
        $escape = fn($v) => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($paths as $url => $date)
            $xml .= '<url><loc>' . $escape($url) . '</loc>' . ($date ? '<lastmod>' . $escape($date) . '</lastmod>' : '') . '</url>';
        return $xml . '</urlset>';
    }
}
