<?php
$today = new DateTimeImmutable('today');
$start = $today->modify('-30 days');
$localDashboard = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']);
$dashboardEndpoint = $localDashboard
    ? mvc_endpoint_url('admin_graphics_dashboard')
    : getControllers('Handlers', 'AdminHandlers') . '&zonely_graphics_api=1';
$host = strtolower((string)parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'), PHP_URL_HOST));
$host = preg_replace('/^www\./', '', $host);
$dashboardAddons = json_decode((string)($settings['addons'] ?? ''), true) ?: [];
$gameServer = trim((string)($settings['ingameServer'] ?? ''));
$showPlayers = $localDashboard || (int)($dashboardAddons['ingame'] ?? 0) === 1 || $gameServer !== ''
    || ((function_exists('zonely_mvc_is_sandbox_demo_host') && \zonely_mvc_is_sandbox_demo_host()) && !in_array((string)($_COOKIE['demoSelector'] ?? ''), ['2', '6'], true));
$metrics = [
    ['kpi-revenue', 'total_revenue_formatted', 'Net gelir', 'overview', 'Seçili dönem', 'compare_revenue_pct'],
    ['kpi-transactions', 'total_count', 'İşlemler', 'activity', 'Seçili dönem', 'compare_count_pct'],
    ['kpi-users', 'total_users', 'Kullanıcılar', 'users', null, 'new_users'],
    ['kpi-support', 'open', 'Açık destek', 'message', null, 'total'],
];
?>
<section data-dashboard data-endpoint="<?= $e($dashboardEndpoint) ?>"
    data-card-move-label="<?= $e(\mvc_translate('Kartı taşı veya boyutlandır')) ?>"
    data-role-endpoint="<?= $e(getControllers('Perms', 'PermsRoleUsersController')) ?>"
    data-schedule-endpoint="<?= $e(getControllers('Schedules', 'SchedulesController')) ?>"
    data-chat-endpoint="<?= $e($localDashboard ? getControllers('Dashboard', 'Chat') : mvc_endpoint_url('admin_live_chat')) ?>"
    data-chat-upload="<?= $e($localDashboard ? getControllers('Dashboard', 'ChatUpload') : mvc_endpoint_url('image_upload')) ?>"
    data-account-id="<?= (int)($account['id'] ?? 0) ?>"
    <?= $localDashboard ? 'data-local-preview' : '' ?>>
    <h1 class="visually-hidden"><?= $e($title) ?></h1>
    <p class="visually-hidden" data-dashboard-status role="status"></p>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-2 za-dashboard-grid" data-layout-grid="zn26OrderKpis">
        <?php foreach ($metrics as [$card, $key, $label, $glyph, $subtext, $subtitle]): ?>
            <div class="col" data-card-key="<?= $e($card) ?>" data-card-columns="3"><article class="card za-kpi h-100">
                <div class="za-kpi-head"><span><?= $e(\mvc_translate($label)) ?></span><span class="za-glyph"><?= $icon($glyph) ?></span></div>
                <strong data-metric="<?= $key ?>">—</strong>
                <div class="za-kpi-foot">
                    <?php if ($subtext): ?><small><?= $e(\mvc_translate($subtext)) ?></small><?php endif; ?>
                    <small data-metric="<?= $subtitle ?>" data-metric-context="<?= $key ?>">—</small>
                </div>
            </article></div>
        <?php endforeach; ?>
    </div>
    <div class="row g-2 za-dashboard-grid za-dashboard-row" data-layout-grid="zn26OrderPrimary">
        <div class="col-12 col-xl-8" data-card-key="live-analysis" data-card-columns="8">
            <section class="card za-chart-card h-100">
                <header class="card-header za-card-head">
                    <h2><span class="za-glyph"><?= $icon('activity') ?></span><?= $e(\mvc_translate('Performans')) ?></h2>
                    <div class="za-chart-tools">
                        <button class="za-weather" type="button" data-weather data-tip="<?= $e(\mvc_translate('Hava durumu ve yerel saat')) ?>">
                            <span class="za-glyph"><?= $icon('cloud') ?></span>
                            <span><strong data-weather-value>--°C · <?= $e(\mvc_translate('Hava')) ?></strong><small data-weather-clock></small></span>
                        </button>
                        <div class="za-chart-legend">
                            <?php foreach (['revenue' => 'Gelir', 'purchase_total' => 'Satış', 'counts' => 'İşlem'] as $key => $legend): ?>
                                <button type="button" data-dashboard-series="<?= $key ?>" data-tip="<?= $e(\mvc_translate($legend) . ' · ' . \mvc_translate('Seriyi göster veya gizle')) ?>" aria-pressed="true"><?= $e(\mvc_translate($legend)) ?></button>
                            <?php endforeach; ?>
                        </div>
                        <div class="za-date-controls">
                            <button class="za-date-prev" type="button" data-period-move="-1" data-tip="<?= $e(\mvc_translate('Önceki dönem')) ?>" aria-label="<?= $e(\mvc_translate('Önceki dönem')) ?>"><?= $icon('chevron') ?></button>
                            <button type="button" data-period-open data-tip="<?= $e(\mvc_translate('Tarih aralığı seç')) ?>" aria-label="<?= $e(\mvc_translate('Tarih aralığı seç')) ?>"><?= $e($start->format('d.m.y') . ' - ' . $today->format('d.m.y')) ?></button>
                            <button type="button" data-period-move="1" data-tip="<?= $e(\mvc_translate('Sonraki dönem')) ?>" aria-label="<?= $e(\mvc_translate('Sonraki dönem')) ?>"><?= $icon('chevron') ?></button>
                        </div>
                    </div>
                </header>
                <div class="card-body za-chart-body">
                    <div class="za-chart-key" aria-hidden="true"><span>Gelir</span><span>Satış</span><span>İşlem</span></div>
                    <div class="za-chart-area">
                        <div class="za-chart-ticks" data-chart-left aria-hidden="true"></div>
                        <div class="za-chart" data-dashboard-chart role="group" aria-label="<?= $e(\mvc_translate('Dönem grafiği')) ?>"></div>
                        <div class="za-chart-ticks" data-chart-right aria-hidden="true"></div>
                        <div class="za-chart-axis" data-dashboard-axis aria-hidden="true"></div>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-12 col-xl-4" data-card-key="pulse" data-card-columns="4">
            <section class="card h-100">
                <header class="card-header za-card-head"><h2><span class="za-glyph"><?= $icon('spark') ?></span><?= $e(\mvc_translate('Dönem Nabzı')) ?></h2></header>
                <dl class="card-body za-pulse">
                    <?php foreach ([
                        ['avg_order_formatted', 'Ortalama işlem', 'Ürün satışı', 'purchase_units'],
                        ['success_rate', 'Başarılı işlem', 'Seçili dönemde', null],
                        ['refund_rate', 'İade oranı', 'Toplam işleme göre', null],
                        ['compare_revenue_pct', 'Gelir ivmesi', 'En güçlü gün', 'top_day_label'],
                    ] as [$key, $label, $caption, $captionKey]): ?>
                        <div><dt><?= $e(\mvc_translate($label)) ?></dt><dd data-metric="<?= $key ?>">—</dd>
                            <small><?= $e(\mvc_translate($caption)) ?> <?php if ($captionKey): ?><b data-metric="<?= $captionKey ?>"></b><?php endif; ?></small>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </section>
        </div>
    </div>
    <div class="row g-2 za-dashboard-grid za-dashboard-row" data-layout-grid="zn26OrderSecondaryV2">
        <div class="col-12 col-md-6 col-xl-4" data-card-key="sales-shares" data-card-columns="4">
            <section class="card za-widget h-100">
                <header class="card-header za-card-head">
                    <h2><span class="za-glyph"><?= $icon('target') ?></span><?= $e(\mvc_translate('Ürün Satışları')) ?></h2>
                    <strong><span data-metric="purchase_units">—</span> <?= $e(\mvc_translate('adet')) ?></strong>
                </header>
                <div class="card-body">
                    <div class="za-sales-bar" data-dashboard-sales-bar role="group" aria-label="<?= $e(\mvc_translate('Satış dağılımı')) ?>"></div>
                    <ol class="za-products" data-dashboard-products></ol>
                </div>
            </section>
        </div>
        <div class="col-12 col-md-6 col-xl-4" data-card-key="auth-activity" data-card-columns="4">
            <section class="card za-widget h-100">
                <header class="card-header za-card-head"><h2><span class="za-glyph"><?= $icon('users') ?></span><?= $e(\mvc_translate('Kullanıcı Aktivitesi')) ?></h2><strong data-metric="total_users">—</strong></header>
                <div class="card-body">
                    <div class="za-heatmap" data-dashboard-heatmap role="group" aria-label="<?= $e(\mvc_translate('Kayıt aktivitesi')) ?>"></div>
                    <dl class="za-mini-metrics">
                        <div><dt><?= $e(\mvc_translate('Yeni kayıt')) ?></dt><dd data-metric="registrations">—</dd></div>
                        <div><dt><?= $e(\mvc_translate('Giriş')) ?></dt><dd data-metric="login_count">—</dd></div>
                        <div><dt><?= $e(\mvc_translate('Tekil giriş')) ?></dt><dd data-metric="unique_logins">—</dd></div>
                    </dl>
                </div>
            </section>
        </div>
        <?php if ($showPlayers): ?>
        <div class="col-12 col-md-6 col-xl-4" data-card-key="auth-insights" data-card-columns="4">
            <section class="card za-widget h-100" data-player-pulse data-game="<?= $e($dashboardAddons['game'] ?? 'minecraft') ?>"
                data-server="<?= $e($gameServer) ?>" data-hytale="<?= $e(mvc_endpoint_url('hytale_status')) ?>"
                <?= !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) ? 'data-local-preview' : '' ?>>
                <header class="card-header za-card-head"><h2><span class="za-glyph"><?= $icon('activity') ?></span><?= $e(\mvc_translate('Anlık Oyuncular')) ?></h2></header>
                <div class="card-body">
                    <div class="za-player-summary">
                        <div class="za-player-gauge">
                            <svg viewBox="0 0 220 130" aria-hidden="true"><path d="M18 110a92 92 0 0 1 184 0" pathLength="100"/><path d="M18 110a92 92 0 0 1 184 0" pathLength="100" data-player-fill/><line x1="110" y1="110" x2="110" y2="36" transform="rotate(-90 110 110)" data-player-needle/><circle cx="110" cy="110" r="5"/></svg>
                            <strong data-player-online>—</strong><span><?= $e(\mvc_translate('Çevrimiçi')) ?></span>
                        </div>
                        <dl class="za-player-capacity">
                            <div><dt><?= $e(\mvc_translate('Doluluk')) ?></dt><dd data-player-load>—</dd></div>
                            <div><dt><?= $e(\mvc_translate('Kapasite')) ?></dt><dd data-player-capacity>—</dd></div>
                        </dl>
                    </div>
                    <small class="za-muted"><?= $e(\mvc_translate('Son 24 saat')) ?></small>
                    <div class="za-player-history" data-player-history><?= $e(\mvc_translate('Veri yok')) ?></div>
                    <dl class="za-mini-metrics za-player-metrics">
                        <div><dt><?= $e(\mvc_translate('24 sa. tepe')) ?></dt><dd data-player-peak>—</dd></div>
                        <div><dt><?= $e(\mvc_translate('Değişim')) ?></dt><dd data-player-delta>—</dd></div>
                        <div><dt><?= $e(\mvc_translate('Son kontrol')) ?></dt><dd data-player-updated>—</dd></div>
                    </dl>
                </div>
            </section>
        </div>
        <?php endif; ?>
        <div class="col-12" data-card-key="support-state" data-card-columns="12">
            <section class="card za-dashboard-support">
                <header class="card-header za-card-head"><h2><span class="za-glyph"><?= $icon('message') ?></span><?= $e(\mvc_translate('Destek Durumu')) ?></h2><strong data-metric="total">—</strong></header>
                <div class="card-body">
                    <div class="za-support-bars" data-support-bars></div>
                    <dl class="za-mini-metrics za-support-metrics">
                        <div><dt><?= $e(\mvc_translate('Ort. kapanma')) ?></dt><dd data-metric="avg_close_label">—</dd></div>
                        <div><dt><?= $e(\mvc_translate('Kapanan')) ?></dt><dd data-metric="closed">—</dd></div>
                    </dl>
                </div>
            </section>
        </div>
    </div>
    <?php require __DIR__ . '/dashboard-workspace.php'; ?>
    <dialog class="za-drawer za-confirm" data-period-dialog aria-labelledby="za-period-title">
        <form class="za-period" data-dashboard-range>
            <header class="za-drawer-head"><h2 id="za-period-title"><?= $e(\mvc_translate('Tarih Aralığı')) ?></h2></header>
            <div class="za-drawer-body">
                <label class="form-label"><?= $e(\mvc_translate('Başlangıç')) ?><input class="form-control" type="date" name="start" required value="<?= $e($start->format('Y-m-d')) ?>"></label>
                <label class="form-label"><?= $e(\mvc_translate('Bitiş')) ?><input class="form-control" type="date" name="end" required value="<?= $e($today->format('Y-m-d')) ?>"></label>
                <p class="za-status" data-period-error role="status"></p>
            </div>
            <footer class="za-drawer-actions">
                <button type="button" class="btn btn-outline-secondary" data-period-close><?= $e(\mvc_translate('Vazgeç')) ?></button>
                <button class="btn btn-primary" type="submit"><?= $e(\mvc_translate('Uygula')) ?></button>
            </footer>
        </form>
    </dialog>
</section>
