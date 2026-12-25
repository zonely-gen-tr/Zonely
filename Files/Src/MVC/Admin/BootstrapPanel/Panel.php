<?php

declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

require_once dirname(__DIR__, 2) . '/I18n/Runtime.php';

final class Panel
{
    private const DISCOUNT_PATH = '/admin/shop/discounts';
    private const COUPONS_PATH = '/admin/shop/coupons';
    private const QUICK_ANSWERS_PATH = '/admin/supports/quick-answers';
    private const MAIL_BULK_PATH = '/admin/mail/bulk';
    private const MAIL_SETTINGS_PATH = '/admin/mail/settings';

    private const USER_ACTIONS = [
        '/admin/users/forms/drawer_banneds_add' => ['current-page', 'Ceza Ver', 'engellemeler', 'shield'],
        '/admin/users/forms/drawer_credit_give' => ['current-page', 'Kredi Ver', 'users', 'wallet'],
        '/admin/users/forms/drawer_licenses_add' => ['order-create', 'Ürün Ver', 'users', 'box'],
    ];

    private const PAGES = [
        'graphics' => ['dashboard', '/admin/graphics', 'Maliyet Analizi', 'dashboard', null],
        'shopsettings' => ['shop-settings', '/admin/shopsettings', 'Mağaza Ayarları', 'store', 'shopsettings'],
        'routefilters' => ['routes', '/admin/route-filters', 'Rota Filtreleri', 'appearance', 'routefilters'],
        'shop' => ['products', '/admin/shop', 'Ürünler', 'store', 'products'],
        'orders' => ['orders-list', '/admin/licenses', 'Siparişler', 'store', 'licenses'],
    ];

    private static function currentNavigation(array $permissions, int $accountId, array $addons): array
    {
        $navigation = require __DIR__ . '/Navigation.php';
        $links = [];
        foreach ($navigation as [,,, $entries]) {
            foreach ($entries as $entry)
                $links[$entry[0]] = $entry;
        }
        foreach ([
            ['areas', 'Alanlar', 'areas', 'layout'],
            ['meeting', 'Toplantı', 'meetings', 'overview'],
            ['tracker', 'Katılım Soruları', 'routefilters', 'help'],
            ['currencies', 'Para Birimleri', 'currencies', 'wallet'],
            ['specialpages', 'Özel Sayfalar', 'specialpages', 'file'],
            ['addons', 'Eklentiler', 'addons', 'grid'],
            ['ai-insights', 'Asistan', 'ai', 'chip'],
            ['page', 'Koşullar', 'pages', 'file'],
            ['updates', 'Güncellemeler', 'updates', 'activity'],
            ['references', 'Referanslar', 'references', 'users'],
            ['cloudflare', 'Cloudflare', 'addons', 'shield'],
            ['apikeys', 'API Anahtarı', 'apikeys', 'hash'],
            ['treas', 'Treas Hosting', 'settings', 'server'],
        ] as $entry) {
            $links[$entry[0]] = $entry;
        }
        if (in_array('traffic', $permissions, true) || in_array('logs', $permissions, true)) {
            $links['traffic'] = ['traffic', 'Ziyaretçiler', null, 'activity'];
        }
        if (\zonely_admin_can_manage_player_bug_reports($accountId, true)) {
            $links['oyuncu-hata-bildirimleri'] = ['oyuncu-hata-bildirimleri', 'Oyuncu Hata Bildirimleri', 'addons', 'flag'];
            $navigation['support'][3][] = $links['oyuncu-hata-bildirimleri'];
        }
        if (self::isLiveThemes() && $accountId === 1) {
            $lotteryDirectory = __ROOT__ . '/Files/Src/MVC/LotteryReview';
            if (is_file($lotteryDirectory . '/addon-status.php')) {
                require_once $lotteryDirectory . '/addon-status.php';
                if (\zonelyLotteryAddonInstalled()) {
                    $locale = str_replace('-', '_', \mvc_i18n_language_tag());
                    $labels = json_decode((string) file_get_contents($lotteryDirectory . '/module-copy.json'), true);
                    $title = $labels[$locale]['title'] ?? $labels['en_US']['title'] ?? 'Lottery';
                    $links['lottery'] = ['lottery', $title, null, 'tag'];
                }
            }
        } elseif (!self::isLiveThemes() && function_exists('zonelyLotteryText')) {
            $links['lottery'] = ['lottery', \zonelyLotteryText('Piyango'), 'games', 'tag'];
        }
        $navigation['users'][2] = 'Üye Ayarları';
        $navigation['settings'][2] = '';
        foreach ([
            'users' => ['users', 'permissions', 'tasks', 'banneds', 'areas', 'meeting', 'polls', 'tracker'],
            'store' => ['statistics', 'smm', 'payment', 'servers', 'shop', 'shop/coupons', 'shop/discounts', 'advertising', 'licenses', 'histories', 'packets', 'redemptions', 'campaigns', 'creditdisplay', 'goals', 'variants', 'gold', 'currencies', 'updates', 'shopsettings'],
            'content' => ['broadcasts', 'notifications', 'consultation', 'suggestions', 'creatorcenter', 'references', 'specialpages'],
            'appearance' => ['widgets', 'templates', 'template-changes', 'outdated-templates', 'images', 'cursors', 'health-check', 'languages', 'route-filters'],
            'misc' => ['spintowin', 'choosetowin', 'games', 'votes', 'sliders', 'popups', 'crates', 'scratch', 'mysteryboxes', 'hunt', 'bettings', 'dailychests', 'roadmaps', 'seasons', 'giveaway', 'lottery', 'minigames', 'auctions', 'status'],
        ] as $group => $slugs) {
            $navigation[$group][3] = [];
            foreach ($slugs as $slug) {
                if (isset($links[$slug]))
                    $navigation[$group][3][] = $links[$slug];
            }
        }
        $navigation['settings'][3] = [];
        foreach ([
            'Ayarlar' => ['settings', 'page'],
            'Site Görünümü' => ['theme-selector', 'page-builder'],
            'Altyapı ve Güvenlik' => ['database', 'waf', 'cloudflare', 'traffic', 'logs', 'schedules', 'upgrade'],
            'Entegrasyonlar' => ['addons', 'ai-insights', 'apikeys', 'treas'],
        ] as $heading => $slugs) {
            foreach ($slugs as $slug) {
                if (isset($links[$slug]))
                    $navigation['settings'][3][] = [...$links[$slug], $heading];
            }
        }
        foreach (self::USER_ACTIONS as $actionPath => [, $label, $permission, $glyph]) {
            $navigation['users'][3][] = [substr($actionPath, strlen('/admin/')), $label, $permission, $glyph, 'Üye İşlemleri'];
        }
        $enabled = static fn(string $key): bool => (int) ($addons[$key] ?? 0) === 1;
        $ingame = $enabled('ingame');
        $smm = $enabled('smmPanel');
        $moduleVisibility = [
            'smm' => $smm,
            'advertising' => $enabled('advertising'),
            'creditdisplay' => !$enabled('tebexStoreStatus') && !$enabled('shopierStatus'),
            'gold' => $enabled('goldStatus'),
            'games' => $ingame,
            'servers' => $ingame,
            'votes' => $ingame,
            'auctions' => $ingame,
            'references' => !$smm && !$ingame,
            'updates' => !$smm && !$ingame,
            'reports' => $enabled('reportsystem'),
            'spintowin' => $enabled('spin_to_win'),
            'choosetowin' => $enabled('choose_to_win'),
            'crates' => $enabled('crates'),
            'scratch' => $enabled('scratch'),
            'mysteryboxes' => $enabled('mysteryboxes'),
            'hunt' => $enabled('hunt'),
            'bettings' => $enabled('bettings'),
            'dailychests' => $enabled('dailychests'),
            'cursors' => $enabled('cursors'),
        ];
        foreach ($navigation as &$section) {
            $section[3] = array_values(array_filter(
                $section[3], static fn(array $link): bool => $moduleVisibility[$link[0]] ?? true
            ));
        }
        unset($section);
        return $navigation;
    }

    private static function currentPage(string $path, array $navigation): ?array
    {
        if (!preg_match('~^/admin/([a-z0-9-]+)(?:/[a-zA-Z0-9_.-]+)*/?$~D', $path, $match))
            return null;
        if (\zonely_admin_canonical_route($match[1]) === 'graphics')
            return null;
        if ($path === '/admin/lottery' && defined('ZONELY_LOTTERY_REVIEW'))
            return ['/admin/lottery', \mvc_translate('Piyango'), 'misc', null];
        if (rtrim($path, '/') === self::MAIL_SETTINGS_PATH)
            return ['/admin/mail', 'Mail Ayarları', 'mail', 'mail'];
        if (rtrim($path, '/') === self::MAIL_BULK_PATH)
            return ['/admin/mail', 'Toplu Mail Gönder', 'mail', 'mail'];
        foreach ($navigation as $group => [,,, $links]) {
            foreach ($links as [$slug, $label, $permission]) {
                $base = '/admin/' . $slug;
                if ($path === $base || str_starts_with($path, $base . '/'))
                    return [$base, $label, $group, $permission];
            }
        }
        $name = \zonely_admin_canonical_route($match[1]);
        if (!\zonely_admin_resolve_page_file($match[1]))
            return null;
        return ['/admin/' . $match[1], \zonely_admin_route_label($name), 'misc', null];
    }

    private static function isLiveThemes(): bool
    {
        $host = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''), 2)[0]);
        return $host === 'themes.zonely.gen.tr';
    }

    public static function isRequested(): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET')
            return false;

        $url = $_SERVER['REQUEST_URI'] ?? '';
        $path = rtrim((string) parse_url($url, PHP_URL_PATH), '/');
        if (!preg_match('~^/admin(?:/|$)~D', $path) || $path === '/admin/logout')
            return false;

        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $mode = $query['panel'] ?? null;
        if (isset($query['zonely_setup_status']) || isset($query['zonely_graphics_api']))
            return false;
        if ($mode === null &&
            ($_SERVER['HTTP_X_ZONELY_SPA'] ?? '') === '1' &&
            ($_SERVER['HTTP_X_ZONELY_PANEL'] ?? '') !== '1' &&
            ($_SERVER['HTTP_X_ZONELY_PREFETCH'] ?? '') !== '1')
            return false;

        return $mode === null || $mode === 'bootstrap';
    }

    public static function render(string $route, array $account, array $settings, array $permissions, $db, callable $renderPage, ?array $addons = null): bool
    {
        $requestPath = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
        $cleanPanelUrls = empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']);
        $panelQuery = $cleanPanelUrls ? '' : '?panel=bootstrap';
        $currentPreview = $cleanPanelUrls ||
            ($_GET['current'] ?? '') === '1' ||
            (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) && $requestPath === '/admin/shopsettings');
        if ($currentPreview && !$cleanPanelUrls)
            $panelQuery .= '&current=1';
        if ($requestPath === '/admin/hosting' || str_starts_with($requestPath, '/admin/hosting/')) {
            header('Location: /admin/shop' . $panelQuery);
            return true;
        }
        if ($currentPreview) {
            $destination = match (rtrim($requestPath, '/')) {
                '/admin/convert', '/admin/database/transfer' => '/admin/database' . $panelQuery . '#dbmTransferPane',
                default => match (explode('/', $requestPath)[2] ?? '') {
                    'dns' => '/admin/settings' . $panelQuery,
                    'reviews', 'introductions' => '/admin/broadcasts' . $panelQuery,
                    default => null,
                },
            };
            if ($destination !== null) {
                header('Location: ' . $destination);
                return true;
            }
        }
        $addons ??= json_decode((string) ($settings['addons'] ?? ''), true) ?: [];
        $currentNavigation = $currentPreview
            ? self::currentNavigation($permissions, (int) ($account['id'] ?? 0), $addons)
            : [];
        $isDiscountPage = $requestPath === self::DISCOUNT_PATH ||
            ($requestPath === '/admin/graphics' && ($_GET['islem'] ?? '') === 'toplu-indirim');
        $isQuickAnswersPage = $currentPreview && rtrim($requestPath, '/') === self::QUICK_ANSWERS_PATH;
        $isCouponsPage = in_array(rtrim($requestPath, '/'), [
            self::COUPONS_PATH,
            self::COUPONS_PATH . '/forms/drawer_coupons_list',
        ], true);
        $userAction = self::USER_ACTIONS[rtrim($requestPath, '/')] ?? null;
        $isOrderCreate = $requestPath === '/admin/licenses/create';
        $currentPage = $currentPreview &&
            !$isDiscountPage &&
            !$userAction &&
            !$isOrderCreate &&
            !preg_match('~^/admin/route-filters(?:/|$)~D', $requestPath) ? self::currentPage($requestPath, $currentNavigation) : null;
        if ($requestPath === '/admin/upgrade') {
            if (!in_array('settings', $permissions, true) || !in_array('upgrades', $permissions, true)) {
                http_response_code(403);
                return true;
            }
            if (($_SERVER['HTTP_X_ZONELY_RELEASE_NOTES'] ?? '') === '1' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
                require_once __DIR__ . '/ReleaseNotes.php';
                ReleaseNotes::respond();
                return true;
            }
            $page = ['upgrade', $requestPath, 'Yükseltmeler', 'settings', 'upgrades'];
        } elseif ($userAction) {
            [$actionView, $actionLabel, $actionPermission] = $userAction;
            $page = [$actionView, $requestPath, $actionLabel, 'users', $actionPermission];
            $parentPath = rtrim($requestPath, '/');
        } elseif ($isOrderCreate) {
            $page = ['order-create', $requestPath, 'Sipariş Oluştur', 'store', 'licenses'];
            $parentPath = '/admin/licenses';
        } elseif ($isDiscountPage) {
            $page = ['bulk-discount', $requestPath, 'Toplu İndirim', 'store', 'products'];
            $parentPath = self::DISCOUNT_PATH;
        } elseif ($isQuickAnswersPage) {
            $page = ['current-page', self::QUICK_ANSWERS_PATH, 'Hızlı Cevaplar', 'support', 'support'];
        } elseif ($isCouponsPage) {
            $page = ['current-page', $requestPath, 'Ürün Kuponları', 'store', 'products'];
        } else {
            $page = $currentPage
                ? ['current-page', $requestPath, ...array_slice($currentPage, 1)]
                : (self::PAGES[\zonely_admin_canonical_route($route)] ?? null);
        }
        if (!$page) {
            return false;
        }
        [$view, $path, $label, $group, $permission] = $page;
        if ($permission !== null && !in_array($permission, $permissions, true)) {
            return false;
        }

        require_once __DIR__ . '/Release.php';
        if ($db instanceof \PDO && in_array('settings', $permissions, true)) {
            Release::initialize($db);
        }
        header('Cache-Control: private, no-store');
        header('Vary: X-Zonely-Panel', false);
        header('X-Zonely-Panel: bootstrap');
        if ($currentPreview && ($_SERVER['HTTP_X_ZONELY_PANEL_ASSETS'] ?? '') === '1') {
            header('X-Zonely-Panel-Assets: bootstrap');
            header('Vary: X-Zonely-Panel-Assets', false);
            require __DIR__ . '/Views/current-assets.php';
            return true;
        }

        $title = \mvc_translate($label);
        $e = [self::class, 'escape'];
        $icon = [self::class, 'icon'];
        if ($userAction) {
            $pageContent = '';
            $back = '/admin/users' . $panelQuery;
            if ($actionView === 'order-create' && $db instanceof \PDO) {
                parse_str((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY), $orderParameters);
                $targetUser = $orderParameters['user'] ?? null;
                if (is_string($targetUser) && preg_match('/^[1-9][0-9]{0,17}$/D', $targetUser)) {
                    $recipientStatement = $db->prepare('SELECT id, nick AS username FROM userslist WHERE id = ?');
                    $recipientStatement->execute([$targetUser]);
                    $orderRecipient = $recipientStatement->fetch(\PDO::FETCH_ASSOC) ?: null;
                    if ($orderRecipient)
                        $back = '/admin/users/forms/users-view/' . $orderRecipient['id'] . $panelQuery;
                }
            }
            $punishmentForm = str_ends_with($parentPath, '/drawer_banneds_add');
            $creditForm = str_ends_with($parentPath, '/drawer_credit_give');
        } elseif ($isOrderCreate) {
            $back = '/admin/licenses' . $panelQuery;
        } elseif ($isQuickAnswersPage) {
            $parentPath = self::QUICK_ANSWERS_PATH;
            $pageContent = '';
        } elseif ($isCouponsPage) {
            $parentPath = self::COUPONS_PATH;
            $pageContent = '';
        } elseif ($currentPage && $view !== 'upgrade') {
            $parentPath = $currentPage[0];
            if ($requestPath === '/admin/auctions/servers/create') {
                $title = \mvc_translate('Sunucu Ekle');
                $renderPage = static function () use ($account, $settings, $db): bool {
                    require_once __ROOT__ . '/Files/Src/MVC/Drawers/bootstrap.php';
                    $markup = \Zonely\MVC\Drawers\Core\DrawerKernel::instance()->renderer()->render('auction_servers', [
                        'getAccount' => $account,
                        'getAdmin' => $account,
                        'getSettings' => $settings,
                        'db' => $db,
                        '__drawer_scope' => 'admin',
                    ] + $GLOBALS);
                    echo '<div class="za-auction-server-page">', $markup, '</div>';
                    return true;
                };
            }
            if (preg_match('~^/admin/shop/forms/(category-create|category-edit|category-copy)(?:/([1-9][0-9]{0,17}))?/?$~D', $requestPath, $category)) {
                require_once __ROOT__ . '/Files/Src/MVC/Admin/Support/EditorPage.php';
                $renderPage = static fn(): bool => \Zonely\MVC\Admin\Support\EditorPage::renderProductCategory(
                    $category[1], $category[2] ?? null, ['getAccount' => $account, 'getAdmin' => $account, 'getSettings' => $settings, 'db' => $db]
                );
            }
            $punishmentForm = rtrim($requestPath, '/') === '/admin/banneds/forms/drawer_banneds_add';
            if ($punishmentForm)
                $title = \mvc_translate('Kullanıcıyı Engelle');
            $transfer = $parentPath === '/admin/database' && in_array('convert', $permissions, true)
                ? self::captureCurrentPage('/admin/convert', static fn() => $renderPage('convert'))
                : null;
            $pageContent = $punishmentForm ? '' : self::captureCurrentPage($requestPath, $renderPage);
            if ($transfer !== null && $pageContent !== null) {
                $transferLabel = $e(\mvc_translate('Veri Aktarımı'));
                $pageContent = strtr($pageContent, [
                    '<!-- dbm-transfer-tab -->' => '<li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light btn-color-muted" id="dbmTransferTab" data-bs-toggle="tab" data-bs-target="#dbmTransferPane" role="tab" aria-controls="dbmTransferPane">' . $transferLabel . '</button></li>',
                    '<!-- dbm-transfer-pane -->' => '<section class="tab-pane fade" id="dbmTransferPane" role="tabpanel" aria-labelledby="dbmTransferTab">' . $transfer . '</section>',
                ]);
            }
            if ($pageContent === null) {
                http_response_code(404);
                $pageContent = '<p role="status">' . $e(\mvc_translate('Sayfa bulunamadı.')) . '</p>';
            }
        }
        if ($view === 'orders-list') {
            require_once __DIR__ . '/OrderActions.php';
            parse_str((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY), $query);
            $back = '/admin/licenses?' . http_build_query(['panel' => 'bootstrap'] + array_filter(
                array_intersect_key($query, array_flip(['aranan', 'adet', 'sayfa'])), 'is_string'
            ));
            $operation = is_string($query['islem'] ?? null) ? $query['islem'] : '';
            $operationConfig = OrderActions::ACTIONS[$operation] ?? null;
            if ($operation === 'ekle') {
                $view = 'order-create';
            } elseif ($operationConfig && in_array($operation, ['delete', 'reorder'], true)) {
                $view = 'order-operation';
                $orderIds = OrderActions::ids($query['kayitlar'] ?? null);
                $order = null;
                if (!$orderIds)
                    http_response_code(404);
            } elseif ($operationConfig || array_key_exists('siparis', $query)) {
                $orderId = OrderActions::id($query['siparis'] ?? null);
                $order = false;
                if ($orderId && $db instanceof \PDO) {
                    require_once __DIR__ . '/OrderDetails.php';
                    [$order, $loadError] = \ov_load_order($db, $orderId);
                }
                $view = $operationConfig ? 'order-operation' : 'order-detail';
                $orderIds = $order ? [$orderId] : [];
                if (!$order)
                    http_response_code(empty($loadError) ? 404 : 503);
            }
        }
        if ($view === 'products') {
            require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
            $productsCsrf = new \CSRF('csrf-sessions', 'csrf-token');
            require_once __DIR__ . '/ProductEditor.php';
            parse_str((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY), $query);
            $productAction = $query['islem'] ?? '';
            if (is_string($productAction) && isset(ProductEditor::ACTIONS[$productAction])) {
                $productId = (int) filter_var($query['urun'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $productEditor = ProductEditor::load($db, $productAction, $productId, $settings);
                $view = 'product-form';
                if ($productAction !== 'ekle' && !$productEditor['product'])
                    http_response_code(404);
            } elseif (is_string($productAction) && isset(ProductEditor::CATEGORY_ACTIONS[$productAction])) {
                $categoryId = (int) filter_var($query['kategori'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $category = $productAction !== 'kategori-ekle' ? ProductEditor::loadCategory($db, $categoryId) : null;
                $categoryOptions = ProductEditor::categories(ProductEditor::categoryRows($db), $productAction === 'kategori-duzenle' ? $categoryId : 0);
                $view = 'category-form';
                if ($productAction !== 'kategori-ekle' && !$category)
                    http_response_code(404);
            }
        }
        $partial = ($_SERVER['HTTP_X_ZONELY_PANEL'] ?? '') === '1' ||
            ($currentPreview && ($_SERVER['HTTP_X_ZONELY_SPA'] ?? '') === '1');
        $views = __DIR__ . '/Views';
        if ($partial) {
            if ($currentPreview)
                header('Vary: X-Zonely-SPA', false);
            require $views . '/page.php';
            return true;
        }

        $navigation = $currentPreview ? $currentNavigation : (require __DIR__ . '/Navigation.php');
        $migrated = [...array_column(self::PAGES, 1), self::DISCOUNT_PATH, self::COUPONS_PATH];
        if ($currentPreview) {
            foreach ($navigation as [,,, $links]) {
                foreach ($links as [$slug])
                    $migrated[] = '/admin/' . $slug;
            }
        }
        $dashboardUrl = '/admin/graphics' . $panelQuery;
        foreach ($navigation as &$item) {
            $item[3] = array_values(array_filter($item[3], static fn(array $link): bool =>
                ($link[2] === null || in_array($link[2], $permissions, true)) &&
                ($link[0] !== 'upgrade' || in_array('settings', $permissions, true))));
        }
        unset($item);
        require $views . '/shell.php';
        return true;
    }

    private static function captureCurrentPage(string $path, callable $renderPage): ?string
    {
        $requestUri = $_SERVER['REQUEST_URI'];
        $requestQuery = $_SERVER['QUERY_STRING'] ?? '';
        $get = $_GET;
        parse_str((string) parse_url($requestUri, PHP_URL_QUERY), $query);
        unset($query['panel'], $query['current'], $_GET['panel'], $_GET['current']);
        $_SERVER['QUERY_STRING'] = http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $_SERVER['REQUEST_URI'] = $path . ($_SERVER['QUERY_STRING'] !== '' ? '?' . $_SERVER['QUERY_STRING'] : '');

        ob_start();
        try {
            $found = $renderPage();
            return $found ? (string) ob_get_contents() : null;
        } finally {
            ob_end_clean();
            $_GET = $get;
            $_SERVER['REQUEST_URI'] = $requestUri;
            $_SERVER['QUERY_STRING'] = $requestQuery;
        }
    }

    public static function escape($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function icon(string $name): string
    {
        $paths = [
            'overview' => 'M3 3v18h18M7 14l4-5 4 3 5-6',
            'store' => 'M2 3h2l3 12h12l2-9H5M9 20h.01M18 20h.01',
            'route' => 'M5 5h14M5 12h14M5 19h14M8 3v4m8 3v4m-6 3v4',
            'box' => 'M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4m-9 4v10',
            'wallet' => 'M3 6h17v13H3zM3 6l13-3v3m0 7h4',
            'users' => 'M3 20v-2a5 5 0 0 1 5-5h3a5 5 0 0 1 5 5v2M17 13c3 0 4 2 4 5v2M9 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm7-6a3 3 0 0 1 0 6',
            'message' => 'M3 4h18v13H10l-5 4v-4H3zM7 9h10M7 13h7',
            'settings' => 'M4 6h16M4 12h16M4 18h16M8 4v4m8 2v4m-6 2v4',
            'menu' => 'M4 6h16M4 12h16M4 18h16',
            'moon' => 'M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z',
            'sun' => 'M17 12a5 5 0 1 1-10 0 5 5 0 0 1 10 0ZM12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72 1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42',
            'droplet' => 'm12 2.69 5.66 5.66a8 8 0 1 1-11.31 0L12 2.69z',
            'external' => 'M13 4h7v7m0-7l-9 9m7 1v6H4V6h6',
            'plus' => 'M12 5v14M5 12h14',
            'close' => 'm6 6 12 12M6 18 18 6',
            'search' => 'M15 15l5 5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z',
            'help' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM9 9a3 3 0 1 1 4 2.8c-.8.3-1 1.2-1 2.2m0 3h.01',
            'life' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Zm-6 0a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM5 5l4 4m6 6 4 4m0-14-4 4m-6 6-4 4',
            'mail' => 'M3 5h18v14H3zM3 6l9 7 9-7',
            'bell' => 'M18 8a6 6 0 0 0-12 0c0 7-3 8-3 8h18s-3-1-3-8m-8 12a2 2 0 0 0 4 0',
            'edit' => 'm4 17-1 4 4-1L20 7l-3-3L4 17zm10-10 3 3M11 21h10',
            'chip' => 'M6 6h12v12H6zM9 9h6v6H9zM9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4',
            'file' => 'M5 3h9l5 5v13H5zM14 3v5h5M8 12h8m-8 4h8',
            'layout' => 'M3 4h18v16H3zM3 9h18m-12 0v11',
            'grid' => 'M3 3h7v7H3zm11 0h7v7h-7zM3 14h7v7H3zm11 0h7v7h-7z',
            'filter' => 'M3 4h18l-7 8v7l-4 2v-9z',
            'activity' => 'M2 12h5l3-8 4 16 3-8h5',
            'target' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Zm-5 0a5 5 0 1 1-10 0 5 5 0 0 1 10 0Zm-5 0h.01',
            'circle' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z',
            'layers' => 'm2 8 10-5 10 5-10 5zm0 4 10 5 10-5M2 16l10 5 10-5',
            'play' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Zm-12-4 6 4-6 4z',
            'check' => 'm8 12 3 3 10-10M20 12v8H4V4h11',
            'image' => 'M3 4h18v16H3zM3 16l5-5 4 4 3-3 6 6M15 8h.01',
            'map' => 'm3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3zm6-3v15m6-12v15',
            'calendar' => 'M4 5h16v16H4zM4 10h16M8 3v4m8-4v4',
            'gift' => 'M3 8h18v4H3zM5 12v9h14v-9M12 8v13m0-13c-8 0-8-5-4-5 2 0 4 2 4 5Zm0 0c8 0 8-5 4-5-2 0-4 2-4 5Z',
            'tag' => 'M3 3h9l9 9-9 9-9-9zM8 8h.01',
            'truck' => 'M2 4h13v12H2zm13 5h4l3 3v4h-7M6 20h.01M18 20h.01',
            'flag' => 'M4 22V3c5-4 9 4 16 0v11c-7 4-11-4-16 0',
            'hash' => 'M9 3 6 21M18 3l-3 18M3 9h18M3 15h18',
            'heart' => 'M12 20 4 12C-1 7 6 1 12 7c6-6 13 0 8 5Z',
            'send' => 'm2 10 20-8-8 20-4-8zm8 4L22 2',
            'server' => 'M3 4h18v6H3zm0 10h18v6H3zM7 7h.01M7 17h.01',
            'shield' => 'm12 2 8 3v6c0 5-3 8-8 11-5-3-8-6-8-11V5z',
            'more' => 'M5 12h.01M12 12h.01M19 12h.01',
            'chevron' => 'm9 6 6 6-6 6',
            'spark' => 'm13 2-9 12h7l-1 8 10-12h-7z',
            'cloud' => 'M7 18a5 5 0 1 1 1.5-9.8 6 6 0 0 1 11 2.5 3.7 3.7 0 0 1-1.2 7.3Z',
            'globe' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM2 12h20m-10-10c5 5 5 15 0 20m0-20c-5 5-5 15 0 20',
            'award' => 'M18 9a6 6 0 1 1-12 0 6 6 0 0 1 12 0ZM8 14l-2 8 6-3 6 3-2-8',
            'clock' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Zm-10-6v6l4 3',
            'move' => 'M12 2v20M2 12h20M9 5l3-3 3 3M5 9l-3 3 3 3m4 4 3 3 3-3m4-4 3-3-3-3',
            'upgrade' => 'M12 16V3m-5 5 5-5 5 5M4 15v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4',
            'reset' => 'M4 11a8 8 0 1 1 2 7m-2-7V5m0 6h6',
        ];
        return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'
            . $paths[$name] . '"/></svg>';
    }
}
