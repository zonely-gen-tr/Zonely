<?php $appearancePresets = require __DIR__ . '/appearance-presets.php'; ?>
<!doctype html>
<html lang="<?= $e(str_replace('_', '-', (string)($_SESSION['countryFlags'] ?? $_SESSION['language'] ?? 'tr_TR'))) ?>" data-bs-theme="dark" data-panel-navigation="rail-compact" data-zonely-bootstrap-panel<?= $cleanPanelUrls ? ' data-panel-clean-urls' : '' ?><?= $view === 'current-page' ? ' data-bootstrap-current-content' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= $e($title) ?></title>
    <?php if ($view==='dashboard' || rtrim((string)parse_url($_SERVER['REQUEST_URI']??'', PHP_URL_PATH),'/')==='/admin/users'): ?>
    <link rel="preload" as="image" href="/Files/Assets/css/lang/img/flags.png" type="image/png">
    <?php endif; ?>
    <link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-panel.css?v=51">
    <?php $panelMessages = ['Onun gölgesinde ışık ol.', 'Gücün sade hali.', 'Henüz not yok.', 'Yukarıdan hızlıca bir not ekleyebilirsin.', 'Hızlı not', 'Yaklaşan planlı görev yok.', 'Liste hazırlanıyor…', 'Kategorisiz', 'Bölümler hazırlanıyor…', 'Denetim', 'kayıt', 'giriş', 'satış', 'sipariş', '%s kayıt', '%s giriş', 'Yeni kayıt +%s', 'Toplam %s talep', 'Gelir', 'Satış', 'İşlem', 'Performans', 'Diğer', 'Kategori', 'Açık', 'Cevaplandı', 'Kullanıcı yanıtı', 'Kapalı']; ?>
    <?php array_push($panelMessages,
            'Hızlı bir not yaz...', 'Sohbete mesaj gönder...', '%s işlem', '%s görev', '%s yeni',
            '%s çevrimiçi', 'Sipariş #%s', 'Destek Talebi #%s', 'Site Sahibi', 'Notu sil',
            'İstekler', 'Seçilen gün', 'Konumunuz', 'Harita yüklenemedi.', 'Ülke verisi bulunamadı.', 'Son 14 gün', 'Son 24 saat', 'Trafik verisi yok',
            'Sohbet görseli', 'Gönderilecek görsel', 'Satış verisi yok.', 'Henüz işlem kaydı yok.', 'Yeni kullanıcı yok.',
            'Destek talebi yok.', 'Sipariş kaydı yok.', 'Bu gün için görev yok.', 'Kart düzeni kaydedildi.', 'Kart düzeni ilk hâline döndü.',
            'Bazı veriler yüklenemedi. Tarih aralığını tekrar uygulayın.', 'Başlangıç tarihi bitiş tarihinden sonra olamaz.', 'Ülkelere göre erişim haritası', 'Günlük trafik', 'Hava durumu ve yerel saat',
            'Seriyi göster veya gizle', 'Dönem grafiği', 'Kayıt aktivitesi', 'Açık hava', 'Az bulutlu',
            'Bulutlu', 'Sisli', 'Hafif kar', 'Kar', 'Kuvvetli kar',
            'Dolu', 'Kuvvetli dolu', 'Yükleniyor...', 'Çevrimiçi', 'Çevrimdışı',
            'Veri yüklenemedi.', 'Yetkili kullanıcı bulunamadı.', 'Engellenen', 'Planlı görev', 'Yetkili',
            'Henüz mesaj yok.', 'Kaldır', 'Görseli kaldır', 'Gönderiliyor…', 'Görsel yüklenemedi.',
            'Satış bilgileri yüklenemedi.', 'Yaklaşan görevler', 'Hava durumu', 'Parçalı bulutlu', 'Hafif çisenti',
            'Çisenti', 'Yoğun çisenti', 'Hafif yağmur', 'Yağmur', 'Kuvvetli yağmur',
            'Hafif sağanak', 'Sağanak', 'Kuvvetli sağanak', 'Gök gürültülü',
    ); ?>
    <?php $panelMessages = array_merge($panelMessages, ['Sürüm','Yükselt','Vazgeç','Yüklü','Önceki sürüm','Yeni sürüm','Sürüm notları','Sürümler alınamadı. Lütfen tekrar deneyin.','Sürümü yükseltmek istiyor musunuz?', 'Bağlantı kurulamadı.', 'Bir hata oluştu. Lütfen tekrar deneyin.']); ?>
    <script>window.ZonelyReleases = <?= json_encode(\Zonely\MVC\Admin\BootstrapPanel\Release::names()) ?>;window.ZonelyPanelLabels = <?= json_encode(array_combine($panelMessages, array_map('mvc_translate', $panelMessages)), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;</script>
    <?php if ($cleanPanelUrls && !empty($account['id']) && function_exists('getMergedPermissionsCheck')
        && getMergedPermissionsCheck((int)$account['id'], 'settings') === 'true'): ?>
    <script type="module" src="/Files/Assets/admin-panel/start-update.js?v=3.0.2"></script>
    <?php endif; ?>
    <?php if ($view === 'shop-settings'): ?>
    <script defer src="/Files/Assets/vendor/bootstrap-5.3.3/bootstrap.bundle.min.js"></script>
    <?php endif; ?>
    <script src="/Files/Assets/admin-panel/hizmetler.js?v=11"></script>
    <script defer src="/Files/Assets/admin-panel/catalog.js?v=2"></script>
    <script defer src="/Files/Assets/js/zonely-ui-components.js?v=2"></script>
    <script defer src="/Files/Assets/admin-panel/bootstrap-panel.js?v=3.0.1"></script>
    <script defer src="/Files/Assets/js/zonely-docs-help.js?v=20261206-bootstrap-2"></script>
    <script>
        try {
            const root = document.documentElement;
            const appearance = localStorage.getItem('zonely-admin-panel-appearance');
            const layout = localStorage.getItem('zonely-admin-panel-navigation');
            const secondary = localStorage.getItem('zonely-admin-panel-secondary');
            if (['top', 'rail', 'rail-compact'].includes(layout)) root.dataset.panelNavigation = layout;
            if (['show', 'hide'].includes(secondary)) root.dataset.panelSecondary = secondary;
            root.dataset.bsTheme = localStorage.getItem('zonely-admin-panel-theme') === 'light' ? 'light' : 'dark';
            if (/^[a-z]+$/.test(appearance ?? '')) root.dataset.panelAppearance = appearance;
        } catch {}
    </script>
    <style>
        <?php foreach ($appearancePresets as $id => [, $accent, $background, $navigationColor, $surface, $input]): ?>
            html[data-bs-theme="dark"][data-panel-appearance="<?= $id ?>"] {
                --za-bg: <?= $background ?>;
                --za-top: <?= $navigationColor ?>;
                --za-surface: <?= $surface ?>;
                --za-soft: <?= $input ?>;
                --za-well: color-mix(in srgb, <?= $input ?> 88%, white);
                --za-row: color-mix(in srgb, <?= $input ?> 94%, white);
            }
            html[data-panel-appearance="<?= $id ?>"] .za-shell {
                --za-accent: <?= $accent ?>;
            }
        <?php endforeach; ?>
    </style>
    <?php
    $progressRoot = __ROOT__ . '/Files/Src/Views/Themes/Default';
    \Zonely\MVC\TemplateRuntime\RuntimeContext::queue($progressRoot . '/Navigations/body.start.php', $progressRoot);
    \Zonely\MVC\TemplateRuntime\RuntimeContext::enterPending();
    try {
        $progressRuntime = mvc_theme_plain_script_bundle('Scripts/Global/head.php', 'page-progress');
    } finally {
        \Zonely\MVC\TemplateRuntime\RuntimeContext::leave();
    }
    ?>
    <script><?= mvc_theme_inline_script_payload($progressRuntime) ?></script>
    <?php
    $panelRoot = __ROOT__ . '/Files/Src/Admin';
    \Zonely\MVC\TemplateRuntime\RuntimeContext::queue($panelRoot . '/Navigations/head.php', $panelRoot);
    \Zonely\MVC\TemplateRuntime\RuntimeContext::enterPending();
    try {
        echo \mvc_theme_plain_script_tag('Scripts/Navigations/head.php', 'admin_native_dialog', '', $GLOBALS);
    } finally {
        \Zonely\MVC\TemplateRuntime\RuntimeContext::leave();
    }
    ?>
    <?php if ($currentPreview): ?>
        <script src="/Files/Assets/admin-panel/bootstrap-admin-polish.js?v=3" data-open-error="<?= $e(\mvc_translate('Bir hata oluştu. Lütfen tekrar deneyin.')) ?>"></script>
        <script src="/Files/Assets/admin-panel/bootstrap-current-pages.js?v=3.0.1"></script>
    <?php endif; ?>
    <?php if (in_array($view, ['current-page', 'bulk-discount'], true)) require $views . '/current-assets.php'; ?>
    <?php if ($currentPreview): ?>
        <link rel="stylesheet" href="/Files/Assets/admin-panel/bootstrap-admin-polish.css?v=4">
    <?php endif; ?>
</head>
<body class="za-shell"<?= $view === 'current-page' ? ' id="zonely_body"' : '' ?> data-panel-layout="<?= $e($view) ?>">
    <a class="visually-hidden-focusable za-skip" href="#zonely_content"><?= $e(\mvc_translate('İçeriğe geç')) ?></a>
    <div class="za-panel-notice" data-panel-notice hidden>
        <p class="mb-0" role="status" data-panel-notice-text></p>
        <button type="button" class="btn za-icon-button" data-panel-notice-close aria-label="<?= $e(\mvc_translate('Bildirimi Kapat')) ?>"><?= $icon('close') ?></button>
    </div>
    <nav class="za-topbar" aria-label="<?= $e(\mvc_translate('Yönetim bölümleri')) ?>">
        <?php foreach ($navigation as $key => [$heading, $glyph, , $links]): ?>
            <?php if (!$links) continue; ?>
            <?php if ($key === 'dashboard'): ?>
                <a class="za-top-link" href="<?= $e($dashboardUrl) ?>" data-panel-top-group="<?= $e($key) ?>" <?= $group === $key ? 'aria-current="page"' : '' ?> data-panel-link><?= $icon($glyph) ?><span><?= $e(\mvc_translate($heading)) ?></span></a>
            <?php elseif (!$navigation[$key][2] && count($links) === 1): ?>
                <?php $topPath = '/admin/' . $links[0][0]; ?>
                <a class="za-top-link" href="<?= $e($topPath . ($currentPreview ? $panelQuery : '')) ?>" data-panel-top-group="<?= $e($key) ?>" <?= $group === $key ? 'aria-current="page"' : '' ?> <?= $currentPreview ? 'data-panel-link' : '' ?>><?= $icon($glyph) ?><span><?= $e(\mvc_translate($heading)) ?></span></a>
            <?php else: ?>
                <button class="za-top-link" type="button" data-panel-group-choice="<?= $e($key) ?>" aria-controls="za-menu-<?= $e($key) ?>" aria-expanded="<?= $group === $key ? 'true' : 'false' ?>">
                    <?= $icon($glyph) ?><span><?= $e(\mvc_translate($heading)) ?></span>
                </button>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <div class="za-frame">
        <aside class="za-sidebar" aria-label="<?= $e(\mvc_translate('Yönetim menüsü')) ?>" data-panel-sidebar>
            <div class="za-mobile-groups">
                <label for="za-groups" class="visually-hidden"><?= $e(\mvc_translate('Yönetim bölümü')) ?></label>
                <select class="form-select" id="za-groups" data-panel-group-select>
                    <?php foreach ($navigation as $key => [$heading, , , $links]): ?>
                        <?php if ($links): ?><option value="<?= $e($key) ?>"><?= $e(\mvc_translate($heading)) ?></option><?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php foreach ($navigation as $key => [, , $heading, $links]): ?>
                <?php if (!$links) continue; ?>
                <nav class="za-section-links" aria-label="<?= $e(\mvc_translate($heading ?: $navigation[$key][0])) ?>" id="za-menu-<?= $e($key) ?>" data-panel-group="<?= $e($key) ?>" <?= $key === $group ? '' : 'hidden' ?>>
                    <?php if ($heading): ?><h2><?= $e(\mvc_translate($heading)) ?></h2><?php endif; ?>
                    <?php $previousSection = null; ?>
                    <?php foreach ($links as $entry): ?>
                        <?php [$slug, $text, , $glyph] = $entry; $section = $entry[4] ?? null; ?>
                        <?php if ($section !== null && $section !== $previousSection): ?>
                            <h3 class="za-section-subheading"><?= $e(\mvc_translate($section)) ?></h3>
                            <?php $previousSection = $section; ?>
                        <?php endif; ?>
                        <?php $href = '/admin/' . $slug; $localPage = in_array($href, $migrated, true); ?>
                        <a class="za-section-link<?= $href === ($parentPath ?? $path) ? ' active' : '' ?>"
                            href="<?= $e($href . ($localPage ? $panelQuery : '')) ?>"
                            <?= $href === ($parentPath ?? $path) ? 'aria-current="page"' : '' ?> <?= $localPage ? 'data-panel-link' : '' ?>>
                            <?= $icon($glyph) ?><span><?= $e(\mvc_translate($text)) ?></span>
                        </a>
                        <?php if ($key === 'support' && $slug === 'supports' && $currentPreview): ?>
                            <?php $quickAnswersPath = '/admin/supports/quick-answers'; ?>
                            <a class="za-section-link<?= $path === $quickAnswersPath ? ' active' : '' ?>"
                                href="<?= $e($quickAnswersPath . $panelQuery) ?>" data-panel-link
                                <?= $path === $quickAnswersPath ? 'aria-current="page"' : '' ?>>
                                <?= $icon('message') ?><span><?= $e(\mvc_translate('Hızlı Cevaplar')) ?></span>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            <?php endforeach; ?>
            <button class="za-section-collapse" type="button" data-panel-collapse aria-label="<?= $e(\mvc_translate('Yan menüyü kapat')) ?>">«</button>
        </aside>
        <div class="za-workspace">
            <header class="za-header">
                <button class="btn za-icon-button za-menu-toggle" type="button" data-panel-menu aria-expanded="false" aria-label="<?= $e(\mvc_translate('Menüyü aç')) ?>"><?= $icon('menu') ?></button>
                <a class="za-brand" href="<?= $e($dashboardUrl) ?>" data-panel-link><span class="fw-semibold"><?= $e(\mvc_translate('Yönetim')) ?></span></a>
                <nav class="za-breadcrumb" aria-label="<?= $e(\mvc_translate('Sayfa konumu')) ?>">
                    <a href="<?= $e($dashboardUrl) ?>" data-panel-link><?= $e(\mvc_translate('Yönetim')) ?></a>
                    <button type="button" data-panel-crumb-group hidden></button>
                    <strong data-panel-title><?= $e($view === 'dashboard' ? \mvc_translate('Kullanıcı Yönetimi') : $title) ?></strong>
                </nav>
                <div class="za-header-actions">
                    <button class="btn za-icon-button za-header-search" type="button" data-panel-search aria-label="<?= $e(\mvc_translate('Menü ara')) ?>"><?= $icon('search') ?></button>
                    <a class="btn za-icon-button" href="https://docs.zonely.gen.tr/" data-panel-docs target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" aria-label="<?= $e(\mvc_translate('Dokümantasyon')) ?>"><?= $icon('help') ?></a>
                    <a class="btn za-icon-button" href="<?= $e('/admin/supports' . ($currentPreview ? $panelQuery : '')) ?>" <?= $currentPreview ? 'data-panel-link' : '' ?> data-tip="<?= $e(\mvc_translate('Canlı Destek')) ?>" aria-label="<?= $e(\mvc_translate('Canlı Destek')) ?>"><?= $icon('life') ?></a>
                    <button class="btn za-icon-button" type="button" data-panel-theme aria-label="<?= $e(\mvc_translate('Açık veya koyu tema')) ?>">
                        <span data-theme-icon="sun"><?= $icon('sun') ?></span>
                        <span data-theme-icon="moon"><?= $icon('moon') ?></span>
                    </button>
                    <?php foreach ([
                        ['notification', 'bell', \mvc_translate('Bildirimler'), 'notifications-fetch.php', '/admin/notifications'],
                        ['sender', 'mail', \mvc_translate('Gelen Kutusu'), 'notifications-sent.php', '/admin/mail'],
                    ] as [$field, $glyph, $label, $endpoint, $allPath]):
                        $allUrl = $allPath . ($currentPreview ? $panelQuery : '');
                    ?>
                        <details class="za-activity-dropdown" data-panel-activity data-field="<?= $e($field) ?>"
                            data-list-url="<?= $e($allUrl) ?>" <?= $currentPreview ? 'data-activity-panel-links' : '' ?>
                            data-endpoint="/Files/Src/MVC/Http/Endpoints/<?= $e($endpoint) ?>"
                            data-empty-label="<?= $e(\mvc_translate('Henüz kayıt yok.')) ?>"
                            data-error-label="<?= $e(\mvc_translate('Liste yüklenemedi. Tekrar açmayı deneyin.')) ?>">
                            <summary class="btn za-icon-button" aria-label="<?= $e($label) ?>"><?= $icon($glyph) ?></summary>
                            <div class="za-activity-menu">
                                <h2><?= $e($label) ?> <small>· <?= $e(\mvc_translate('Son 5')) ?></small></h2>
                                <div data-panel-activity-list aria-live="polite"><p><?= $e(\mvc_translate('Yükleniyor…')) ?></p></div>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
                <button class="za-mobile-search" type="button" data-panel-search><?= $icon('search') ?><?= $e(\mvc_translate('Menü ara...')) ?></button>
            </header>
            <?php require $views . '/page.php'; ?>
            <footer class="za-footer" style="flex-wrap:wrap">
                <?php require $views . '/footer-tools.php'; ?>
                <a class="zn-admin-credit" data-no-spa="true" href="https://zonely.gen.tr/" target="_blank" rel="noopener noreferrer" style="margin-inline-start:auto;white-space:nowrap;font-size:13px;font-weight:400;color:var(--za-muted,inherit);text-decoration:none">Powered by Zonely</a>
            </footer>
        </div>
    </div>
    <button type="button" class="za-menu-backdrop" data-panel-menu-close hidden aria-label="<?= $e(\mvc_translate('Menüyü kapat')) ?>"></button>
    <dialog class="za-drawer za-confirm za-search-dialog" data-panel-search-dialog aria-labelledby="za-menu-search-label">
        <header class="za-drawer-head">
            <h2 id="za-menu-search-label"><?= $e(\mvc_translate('Menü ve sayfa bağlantıları')) ?></h2>
            <button class="btn za-icon-button" type="button" data-panel-search-close aria-label="<?= $e(\mvc_translate('Kapat')) ?>"><?= $icon('close') ?></button>
        </header>
        <div class="za-drawer-body">
            <input class="form-control" type="search" aria-label="<?= $e(\mvc_translate('Menü ara')) ?>" placeholder="<?= $e(\mvc_translate('Menü ara...')) ?>" data-panel-search-input autofocus>
            <div class="za-search-results" data-panel-search-results></div>
        </div>
    </dialog>
    <?php require $views . '/appearance-drawer.php'; ?>
</body>
</html>
