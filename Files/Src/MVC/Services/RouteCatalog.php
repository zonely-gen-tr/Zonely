<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

require_once __DIR__ . '/NavigationRoutePolicy.php';

final class RouteCatalog
{
    private array $routes = [];
    private array $pendingRules = [];
    private array $nativeAdminRules = [];

    public function __construct(string $root)
    {
        $source = is_file($root . '/.htaccess') ? $root . '/.htaccess' : $root . '/demo/zonely.htaccess';
        $preview = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) ? ($GLOBALS['visualConfig']['workspace'] ?? '') : '';
        $files = [$source];
        if ($preview !== '')
            $files[] = $preview . '/demo/zonely.htaccess';
        foreach (array_unique($files) as $file) {
            if (!is_file($file))
                continue;
            $this->pendingRules[] = [$file === $source, file($file, FILE_IGNORE_NEW_LINES) ?: []];
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET'
            || ($_GET['main'] ?? '') !== 'Handlers' || ($_GET['container'] ?? '') !== 'MainHandlers') {
            $this->loadRules();
        }
    }

    private function loadRules(): void
    {
        if (!$this->pendingRules) return;
        $rules = $this->pendingRules;
        $this->pendingRules = [];
        foreach ($rules as [$primary, $lines]) {
            foreach ($lines as $line) {
                if (!preg_match('~^\s*RewriteRule\s+(\S+)\s+(\S+)~i', $line, $m))
                    continue;
                $target = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
                parse_str((string) parse_url($target, PHP_URL_QUERY), $query);
                if (($query['main'] ?? '') !== 'Handlers' || !in_array($query['container'] ?? '', ['MainHandlers', 'AdminHandlers'], true) || empty($query['route']))
                    continue;
                if (str_contains((string) $query['route'], '$'))
                    continue;
                $scope = $query['container'] === 'AdminHandlers' ? 'admin' : 'theme';
                if ($scope === 'admin' && $primary && str_starts_with($m[1], '^admin')) {
                    $this->nativeAdminRules[] = [$m[1], $query, preg_match('/(?:\[|,)NC(?:,|\])/i', $line) === 1];
                }
                $pattern = ltrim($m[1], '^/');
                $pattern = preg_replace('~(?:\(\/\?\)|/\?)?\$$~', '', $pattern);
                $pattern = preg_replace('~(?:\(\/\?\)|/\?)$~', '', $pattern);
                $index = 0;
                $params = [];
                $template = preg_replace_callback('~\((\[[^\]]+\][+*]?|[^()]*)\)~', function ($c) use (&$index, &$params, $query) {
                    $index++;
                    $key = preg_match('~[a-zA-Z]~', $c[1]) ? 'slug' : 'value' . $index;
                    foreach ($query as $k => $v)
                        if ($v === '$' . $index) {
                            $key = preg_replace('/[^A-Za-z0-9_]/', '', (string) $k);
                            break;
                        }
                    while (isset($params[$key]))
                        $key .= '_';
                    $params[$key] = $c[1];
                    return '{' . $key . '}';
                }, $pattern);
                $literal = preg_replace('/\{[A-Za-z0-9_]+\}/', '', $template);
                if (preg_match('~[\[\]()*+?|^$]~', $literal))
                    continue;
                $template = '/' . ltrim(str_replace('\\-', '-', $template), '/');
                $template = rtrim($template, '/') ?: '/';
                if (!$primary && !in_array($template, ['/lottery', '/lottery/game', '/admin/lottery'], true))
                    continue;
                $key = $scope . ':' . $template;
                if (isset($this->routes[$key]))
                    continue;
                $name = self::label((string) $query['route'], $template);
                $this->routes[$key] = ['key' => $key, 'name' => $name, 'scope' => $scope, 'path' => $template, 'canonical' => $template, 'parameters' => array_keys($params), 'constraints' => $params, 'query' => $query, 'ignoreCase' => preg_match('/(?:\[|,)NC(?:,|\])/i', $line) === 1];
            }
        }
    }

    private static function label(string $route, string $path): string
    {
        if (in_array($route, ['main.lottery', 'main.lottery.game'], true) && function_exists('zonelyLotteryText')) {
            return \zonelyLotteryText('Piyango');
        }
        static $catalog = [];
        $language = \mvc_i18n_language_tag();
        if (!isset($catalog[$language])) {
            $labels = ['main.home' => \mvc_i18n_label('ui_778110244710205c'), 'main.shop' => \mvc_i18n_label('ui_1f723e48e4af1c79'), 'main.games' => \mvc_i18n_label('ui_b26e44e30dbe480c'), 'main.seasons' => \mvc_i18n_label('ui_d4c25eeefd2a3476'), 'profiles.home' => \mvc_i18n_label('ui_cd850b665b041d38'), 'main.user' => \mvc_i18n_label('ui_6fe6feb2b46713e3'), 'profiles.spintowin' => \mvc_i18n_label('ui_d18ad46ea94988ce'), 'main.special.pages' => \mvc_i18n_label('ui_bd8a47e2b757dbae'), 'main.auctions' => \mvc_i18n_label('ui_d8b6ac610b927903'), 'main.consultations' => \mvc_i18n_label('ui_fd36436116ce0e26'), 'main.suggestions' => \mvc_i18n_label('ui_98dc8ca637ee1e80'), 'main.punishments' => \mvc_i18n_label('ui_918da396ca8659b3'), 'main.videos' => \mvc_i18n_label('ui_fe072f2a29d719dd'), 'main.broadcasts.list' => \mvc_i18n_label('ui_5d703a435fc13db5'), 'entries.login' => \mvc_i18n_label('ui_a8ce5f9249142675'), 'entries.register' => \mvc_i18n_label('ui_12f22ca7fb4e390e'), 'main.giveaway' => \mvc_i18n_label('ui_53ece4877b8eb565'), 'main.routefilters' => \mvc_i18n_label('ui_5c81e5486c5c1fb7'), 'main.themes' => \mvc_i18n_label('ui_566990e6678fa353'), 'main.shopsettings' => \mvc_i18n_label('ui_4973baba2b9dfa1c')];
            $more = ['advertising' => \mvc_i18n_label('ui_c9f2764251d01cc9'), 'afkbot' => 'AFK Botu', 'appeals' => \mvc_i18n_label('ui_cc28de80018d5736'), 'appeals.list' => \mvc_i18n_label('ui_49c535cf42b1283b'), 'banned' => \mvc_i18n_label('ui_3a1bec98574dc000'), 'blocked' => \mvc_i18n_label('ui_b307b2fb0edb8f61'), 'broadcasts.view' => \mvc_i18n_label('ui_9e4a3175dff68a44'), 'campaigns' => \mvc_i18n_label('ui_379351fd37d73d80'), 'choosetowin' => \mvc_i18n_label('ui_e56f29c9c71e5904'), 'choosetowin.list' => \mvc_i18n_label('ui_e56f29c9c71e5904'), 'consultations' => \mvc_i18n_label('ui_fd36436116ce0e26'), 'crates' => \mvc_i18n_label('ui_471fdaa7fe31da07'), 'credits' => \mvc_i18n_label('ui_1f4e094cda85e729'), 'credit-give' => \mvc_i18n_label('ui_f9cf33e7663951ab'), 'dailychests' => \mvc_i18n_label('ui_9351dd1faf4ca73a'), 'esports' => 'Espor', 'forks' => \mvc_i18n_label('ui_e7816eef5037af58'), 'golds' => \mvc_i18n_label('ui_4ca0a17b94bbbe9a'), 'goldbanks' => \mvc_i18n_label('ui_4ca0a17b94bbbe9a'), 'goals' => \mvc_i18n_label('ui_ef276cb048ebbaa2'), 'help' => \mvc_i18n_label('ui_86ad8c28a42aa5e6'), 'hunt' => \mvc_i18n_label('ui_63d1ceb3f87acb0f'), 'lottery' => 'Piyango', 'minigames' => 'Minigame', 'mysteryboxes' => \mvc_i18n_label('ui_30109d866b7904c0'), 'password-change' => \mvc_i18n_label('ui_57b610da8f50692d'), 'polls' => \mvc_i18n_label('ui_90d50b29bd7787f2'), 'premium' => 'Premium', 'page.premium' => 'Premium', 'recover' => \mvc_i18n_label('ui_7ad222d8da128bc3'), 'redemptions' => 'Kod Kullan', 'rewardgames' => \mvc_i18n_label('ui_69b3888317602221'), 'roadmaps' => \mvc_i18n_label('ui_456519be96226621'), 'scratchcards' => \mvc_i18n_label('ui_e6bc602622edf10a'), 'season-pass' => 'Sezon Bileti', 'skins' => 'Skinler', 'social' => 'Sosyal Hesaplar', 'spintowin' => \mvc_i18n_label('ui_d18ad46ea94988ce'), 'staffs' => \mvc_i18n_label('ui_3bd094b618396f5b'), 'status' => \mvc_i18n_label('ui_1a6c32306196cf8a'), 'tasks' => \mvc_i18n_label('ui_03fed37094c3f69e'), 'terms' => \mvc_i18n_label('ui_4c0df5880d87861d'), 'update' => \mvc_i18n_label('ui_39f278352bf0a031'), 'votepage' => \mvc_i18n_label('ui_a753fe6504113179'), 'web-join' => \mvc_i18n_label('ui_d70edb90d6bcca16'), 'settings' => \mvc_i18n_label('ui_3c5de2b2a4be5044'), 'settings.view' => \mvc_i18n_label('ui_3c5de2b2a4be5044'), 'general.settings' => \mvc_i18n_label('ui_ad5773d3f594539c'), 'creatorcenter' => 'Creator Center', 'livesupports' => \mvc_i18n_label('ui_227cda4cd8e14694'), 'templates' => \mvc_i18n_label('ui_bde9d853e801c837'), 'templatechanges' => \mvc_i18n_label('ui_8d103efffc9ccbef'), 'languages' => \mvc_i18n_label('ui_7d3cb33b0f7c4a64'), 'payments' => \mvc_i18n_label('ui_e1342995d230ce66'), 'orders' => \mvc_i18n_label('ui_089acc68b3fb952b'), 'users' => \mvc_i18n_label('ui_c5e4f45634977f84'), 'news' => \mvc_i18n_label('ui_5d703a435fc13db5'), 'mail' => \mvc_i18n_label('ui_4f12708a81bbf5f0'), 'webhooks' => \mvc_i18n_label('ui_d186f07f0581d048'), 'logs' => \mvc_i18n_label('ui_fe5186b5014c1028'), 'backups' => 'Yedekler', 'permissions' => \mvc_i18n_label('ui_6617063dcfaebcba'), 'servers' => \mvc_i18n_label('ui_f04dc1122cbbd80a'), 'seo' => 'SEO', 'healths' => \mvc_i18n_label('ui_f6b73e1768809cb3'), 'module' => \mvc_i18n_label('ui_c2ba2ff2ea7595d4'), 'addons' => \mvc_i18n_label('ui_dfd4c71b9d0e6593'), 'productcategories' => \mvc_i18n_label('ui_3a4fb5b6a8ab1818'), 'variants' => \mvc_i18n_label('ui_86220c3a77d052fd'), 'packets' => \mvc_i18n_label('ui_6b1cf4defaa99237'), 'coupons' => 'Kuponlar', 'discounts' => \mvc_i18n_label('ui_6590a5abe94afc57'), 'currencies' => \mvc_i18n_label('ui_e44f08f36ff5e1b8'), 'checks' => \mvc_i18n_label('ui_cbc85ad36a9c15b7'), 'widgets' => \mvc_i18n_label('ui_e6e3cc1e722449ed'), 'sliders' => \mvc_i18n_label('ui_5873ad062882ce79'), 'seasons' => \mvc_i18n_label('ui_d4c25eeefd2a3476'), 'smm' => \mvc_i18n_label('ui_bc273032a070482a'), 'faq' => \mvc_i18n_label('ui_b5d8d38cb2ee06ff'), 'faqs' => \mvc_i18n_label('ui_b5d8d38cb2ee06ff'), 'notifications' => \mvc_i18n_label('ui_fdaadee74a4b88a4'), 'schedules' => \mvc_i18n_label('ui_111bca12c4d1d18c'), 'popup' => \mvc_i18n_label('ui_96bde61776daae28'), 'special.pages' => \mvc_i18n_label('ui_ab7e607376e37b8e'), 'reviews' => \mvc_i18n_label('ui_2a9a5e97b7987269'), 'statistics' => \mvc_i18n_label('ui_67612f204282948a'), 'graphics' => \mvc_i18n_label('ui_8343d313d494d1a0'), 'auctionservers' => \mvc_i18n_label('ui_43fb146aee9c2fad'), 'shopsettings' => \mvc_i18n_label('ui_4973baba2b9dfa1c'), 'supportsettings' => \mvc_i18n_label('ui_71a47e48f45f4b37')];
            $paths = ['/profile/notifications' => 'Bildirimlerim', '/profile/mail' => \mvc_i18n_label('ui_f5e1c4b16e6f3a74'), '/profile/social' => \mvc_i18n_label('ui_057438d1ea71e229'), '/profile/update' => \mvc_i18n_label('ui_b3758927c43e5ba8'), '/terms/privacy' => \mvc_i18n_label('ui_80244c6309484389'), '/terms/register' => \mvc_i18n_label('ui_f1c76772cc3051cd'), '/terms/sale' => \mvc_i18n_label('ui_90dde4a03b55edd4'), '/punishments/bans' => \mvc_i18n_label('ui_61e7cc6b7f03080a'), '/punishments/mutes' => 'Susturmalar', '/punishments/kicks' => \mvc_i18n_label('ui_5507e2b5c977aa3e'), '/admin/themes' => \mvc_i18n_label('ui_1eea6b52ff80060f'), '/admin/page-builder' => \mvc_i18n_label('ui_566990e6678fa353'), '/profile/afkbot' => 'AFK Botu', '/profile/spin-to-win' => \mvc_i18n_label('ui_d18ad46ea94988ce'), '/profile/choose-to-win' => \mvc_i18n_label('ui_e56f29c9c71e5904')];
            $catalog[$language] = [$labels, $more, $paths];
        }
        [$labels, $more, $paths] = $catalog[$language];
        $short = preg_replace('/^(main|profiles|entries)\./', '', $route);
        $label = $labels[$route] ?? $more[$short] ?? ucwords(str_replace(['.', '-', '_'], ' ', $short));
        if ($route === 'main.home' && $path !== '/')
            $label = str_starts_with($path, '/category/') ? 'Duyuru Kategorisi' : (str_starts_with($path, '/tag/') ? 'Duyuru Etiketi' : \mvc_i18n_label('ui_5d703a435fc13db5'));
        $label = $paths[$path] ?? $label;
        return $label;
    }

    public function all(array $filters = []): array
    {
        $this->loadRules();
        $routes = array_values($this->routes);
        foreach ($routes as &$r)
            foreach ($filters as $f)
                if (($f['kind'] ?? 'alias') === 'alias' && ($f['lastUrl'] ?? '') === $r['canonical']) {
                    $r['path'] = $f['newUrl'];
                    if (!empty($f['name']))
                        $r['name'] = $f['name'];
                    break;
                }
        unset($r);
        foreach ($filters as $f)
            if (($f['kind'] ?? 'alias') === 'redirect' && NavigationRoutePolicy::path((string) $f['lastUrl']))
                $routes[] = ['key' => 'redirect:' . $f['id'], 'name' => $f['name'] ?: \mvc_i18n_label('ui_22a69bfa426d7e33'), 'scope' => 'theme', 'kind' => 'redirect', 'path' => $f['newUrl'], 'canonical' => $f['lastUrl'], 'parameters' => [], 'constraints' => [], 'query' => []];
        usort($routes, fn($a, $b) => [$a['scope'], $a['name'], $a['path']] <=> [$b['scope'], $b['name'], $b['path']]);
        return $routes;
    }

    public function find(string $path): ?array
    {
        $this->loadRules();
        foreach ($this->routes as $r)
            if ($r['canonical'] === $path)
                return $r;
        return null;
    }

    public function canDisable(string $canonical, array $filters): bool
    {
        $this->loadRules();
        if ($canonical === '/404' || !NavigationRoutePolicy::path($canonical, false, true))
            return false;
        if (isset($this->routes['theme:' . $canonical])) {
            return $this->routes['theme:' . $canonical]['query']['route'] !== 'entries.logout';
        }
        foreach ($filters as $filter) {
            if (($filter['kind'] ?? 'alias') === 'redirect' && $filter['lastUrl'] === $canonical)
                return true;
        }
        return false;
    }

    public function isDisabled(string $path, array $filters, array $disabledRoutes): bool
    {
        $this->loadRules();
        if (!$disabledRoutes)
            return false;
        $path = preg_replace('~/+~', '/', rawurldecode($path));
        if (!NavigationRoutePolicy::path($path))
            return false;

        foreach ($disabledRoutes as $canonical => $disabled) {
            if (!$disabled)
                continue;
            $route = $this->routes['theme:' . $canonical] ?? null;
            if ($route === null) {
                if (rtrim($path, '/') === $canonical && $this->canDisable($canonical, $filters))
                    return true;
                continue;
            }
            if (self::routeValues($route, $canonical, $path, $route['ignoreCase']) !== null)
                return true;
            foreach ($filters as $filter) {
                if (($filter['kind'] ?? 'alias') === 'alias' &&
                    $filter['lastUrl'] === $canonical &&
                    self::routeValues($route, $filter['newUrl'], $path) !== null)
                    return true;
            }
        }
        return false;
    }

    public static function match(string $pattern, string $path, bool $ignoreCase = false): ?array
    {
        $keys = [];
        $regex = preg_quote($pattern, '~');
        $regex = preg_replace_callback('~\\\\\{([A-Za-z0-9_]+)\\\\\}~', function ($m) use (&$keys) {
            $keys[] = $m[1];
            return '([^/?#]+)';
        }, $regex);
        if (!preg_match('~^' . $regex . '/?$~D' . ($ignoreCase ? 'i' : ''), $path, $matches))
            return null;
        $values = [];
        foreach ($keys as $i => $key)
            $values[$key] = rawurldecode($matches[$i + 1]);
        return $values;
    }

    public static function fill(string $template, array $values): string
    {
        return preg_replace_callback('/\{([A-Za-z0-9_]+)\}/', function ($m) use ($values) {
            if (!isset($values[$m[1]]) || trim((string) $values[$m[1]]) === '')
                throw new \InvalidArgumentException($m[1] . \mvc_i18n_label('ui_edf131b3c0fd199e'));
            return rawurlencode((string) $values[$m[1]]);
        }, $template);
    }

    private static function routeValues(array $route, string $template, string $path, bool $ignoreCase = false): ?array
    {
        $values = self::match($template, $path, $ignoreCase);
        if ($values === null)
            return null;
        foreach ($route['constraints'] as $key => $constraint) {
            if (!isset($values[$key]) || !preg_match('~^(?:' . $constraint . ')$~D' . ($ignoreCase ? 'i' : ''), $values[$key]))
                return null;
        }
        return $values;
    }

    public function nativeAdmin(string $path): ?array
    {
        $this->loadRules();
        foreach ($this->nativeAdminRules as [$pattern, $query, $ignoreCase]) {
            $regex = '~' . str_replace('~', '\~', $pattern) . '~D' . ($ignoreCase ? 'i' : '');
            if (preg_match($regex, ltrim($path, '/'), $matches) !== 1)
                continue;
            foreach ($query as &$value) {
                $value = preg_replace_callback('/\$([1-9])/', static fn($part) => $matches[(int) $part[1]] ?? '', $value);
            }
            unset($value);
            return ['scope' => 'admin', 'canonical' => $path, 'query' => $query];
        }
        return null;
    }

    public function resolve(string $path, array $filters): ?array
    {
        if (!NavigationRoutePolicy::path($path, str_starts_with(strtolower($path), '/admin/')))
            return null;
        foreach ($filters as $f) {
            if (($f['kind'] ?? 'alias') !== 'alias')
                continue;
            $values = self::match((string) $f['newUrl'], $path);
            if ($values === null)
                continue;
            $r = $this->find((string) $f['lastUrl']);
            if (!$r)
                continue;
            foreach ($r['constraints'] as $key => $constraint)
                if (!isset($values[$key]) || !preg_match('~^(?:' . $constraint . ')$~D', $values[$key]))
                    continue 2;
            $query = $r['query'];
            foreach ($query as &$v)
                $v = preg_replace_callback('/\$([0-9]+)/', fn($m) => $values[$r['parameters'][(int) $m[1] - 1]] ?? '', $v);
            unset($v);
            return ['query' => $query, 'scope' => $r['scope'], 'canonical' => self::fill($r['canonical'], $values)];
        }
        return null;
    }

    public function link(string $url, array $filters): string
    {
        if (!str_starts_with($url, '/') || str_starts_with($url, '//'))
            return $url;
        $path = (string) parse_url($url, PHP_URL_PATH);
        $suffix = substr($url, strlen($path));
        foreach ($filters as $f) {
            if (($f['kind'] ?? 'alias') !== 'alias')
                continue;
            $values = self::match((string) $f['lastUrl'], $path);
            if ($values !== null)
                return self::fill($f['newUrl'], $values) . $suffix;
        }
        return $url;
    }
}
