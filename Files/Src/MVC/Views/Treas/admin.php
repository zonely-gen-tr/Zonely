<?php
require_once __DIR__.'/../../I18n/Runtime.php';

require_once dirname(__DIR__, 2) . '/Services/TreasHostingService.php';
if (!\Zonely\MVC\Services\TreasHostingService::authorized($GLOBALS['getAccount'] ?? [])) {
    http_response_code(403);
    echo ('<div class="alert alert-danger">'.htmlspecialchars(\mvc_i18n_label('ui_3bfc81c61385daa6'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</div>');
    return;
}
$_SESSION['treas_csrf'] = $_SESSION['treas_csrf'] ?? bin2hex(random_bytes(24));
$treasEscape = static function ($text) { return htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$treasCatalog = [
    ['name' => 'Performans Sunucular', 'tag' => 'VDS / VPS', 'icon' => 'cpu', 'copy' => \mvc_i18n_label('ui_4db5ce0786823bda'), 'path' => '/sunucular/performans'],
    ['name' => 'Ekstrem Sunucular', 'tag' => \mvc_i18n_label('ui_b71d617235c41507'), 'icon' => 'zap', 'copy' => \mvc_i18n_label('ui_a0a201b6674f1f62'), 'path' => '/sunucular/ekstrem'],
    ['name' => 'Fiziksel Sunucular', 'tag' => \mvc_i18n_label('ui_ed7f39d1d2aaacc9'), 'icon' => 'server', 'copy' => \mvc_i18n_label('ui_314cb45aa284032c'), 'path' => '/sunucular/fiziksel'],
];
$treasDemo = !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) && ($_GET['__treas_demo'] ?? '1') !== '0';
$treasDemoState = $treasDemo ? [
    'demo' => true, 'connected' => true, 'webhookConnected' => true,
    'connectedAt' => '2026-10-20T10:00:00Z', 'keyHint' => '•••• DEMO', 'syncedAt' => gmdate('c'),
    'webhookLastEventAt' => gmdate('c', time() - 120),
    'services' => [
        ['id' => 'demo-survival', 'name' => 'Survival Sunucusu', 'productName' => 'Performans VDS', 'type' => 'VM', 'status' => 'ACTIVE', 'ipAddress' => '192.0.2.10', 'createdAt' => '2026-10-01T09:00:00Z', 'renewalDate' => gmdate('Y-m-d', strtotime('+30 days'))],
        ['id' => 'demo-lobby', 'name' => 'Lobi Sunucusu', 'productName' => 'Ekstrem VDS', 'type' => 'VM', 'status' => 'ACTIVE', 'ipAddress' => '192.0.2.11', 'createdAt' => '2026-10-05T09:00:00Z', 'renewalDate' => gmdate('Y-m-d', strtotime('+20 days'))],
        ['id' => 'demo-network', 'name' => 'Network Sunucusu', 'productName' => 'Fiziksel Sunucu', 'type' => 'PHYSICAL_SERVER', 'status' => 'ACTIVE', 'ipAddress' => '198.51.100.10', 'createdAt' => '2026-10-10T09:00:00Z', 'renewalDate' => gmdate('Y-m-d', strtotime('+10 days'))],
    ],
] : null;
$treasDemoOpen = $treasDemo && is_string($_GET['__treas_server'] ?? null) && in_array($_GET['__treas_server'], ['demo-survival', 'demo-lobby', 'demo-network'], true) ? $_GET['__treas_server'] : '';
?>
<style data-zonely-spa-style="treas-hosting"><?php readfile(__DIR__ . '/treas.css'); ?></style>
<section class="ztr-app" id="zonelyTreasApp" data-api="/Files/Src/MVC/Http/Endpoints/treas-hosting.php" data-csrf="<?= $treasEscape($_SESSION['treas_csrf']) ?>"<?php if ($treasDemo): ?> data-demo-state="<?= $treasEscape(json_encode($treasDemoState, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>" data-demo-open="<?= $treasEscape($treasDemoOpen) ?>"<?php endif; ?>>
    <header class="ztr-header">
        <div class="ztr-brand"><span class="ztr-brand-mark"><img src="/Files/Assets/img/extras/treas.png" width="36" height="36" alt=""></span><h1>Treas Hosting</h1><?php if ($treasDemo): ?><span class="ztr-demo-badge">Demo</span><?php endif; ?></div>
        <div class="ztr-actions"><button class="btn btn-primary" type="button" id="drawer_treas_connect_button" data-tr-connect><?= htmlspecialchars(\mvc_i18n_label('ui_e2f59c059bfbac2e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div>
    </header>
    <div data-tr-notice role="status" aria-live="polite" hidden></div>
    <nav class="ztr-tabs nav nav-tabs mb-3 border-0" role="tablist" aria-label="Treas Hosting"><button type="button" class="nav-link btn btn-active-light btn-color-muted active" id="treas-tab-discover" data-tr-tab="discover" role="tab" aria-controls="treas-panel-discover" aria-selected="true"><?= htmlspecialchars(\mvc_i18n_label('ui_d6bb9f3e629eca07'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><button type="button" class="nav-link btn btn-active-light btn-color-muted" id="treas-tab-services" data-tr-tab="services" role="tab" aria-controls="treas-panel-services" aria-selected="false" tabindex="-1">Hizmetlerim <span data-tr-count hidden>0</span></button></nav>

    <div data-tr-panel="discover" id="treas-panel-discover" role="tabpanel" aria-labelledby="treas-tab-discover">
        <div class="ztr-hero">
            <div class="ztr-hero-copy"><h2>Sunucunuzu Treas ile kurun.</h2><p><?= htmlspecialchars(\mvc_i18n_label('ui_43dc2ddfcad96787'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><div class="ztr-actions"><a class="btn btn-primary" href="https://www.treas.net.tr/" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(\mvc_i18n_label('ui_9fc30db421772c01'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> <span aria-hidden="true">↗</span></a><button type="button" class="btn btn-light" data-tr-open-connect><?= htmlspecialchars(\mvc_i18n_label('ui_8c8fb88ea643a4dd'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div></div>
            <div class="ztr-hero-visual" aria-hidden="true"><div class="ztr-server-stack"><div><span></span><span></span><b></b></div><div><span></span><span></span><b></b></div><div><span></span><span></span><b></b></div></div></div>
        </div>
        <div class="ztr-section-heading"><h2><?= htmlspecialchars(\mvc_i18n_label('ui_af4ee4f356b33f34'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2><a href="https://www.treas.net.tr/" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(\mvc_i18n_label('ui_bac9445ff6341efa'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> <span aria-hidden="true">↗</span></a></div>
        <div class="ztr-catalog">
            <?php foreach ($treasCatalog as $product): ?>
                <article class="ztr-product card"><div class="ztr-product-top"><span class="ztr-product-icon"><i data-feather="<?= $product['icon'] ?>"></i></span><span class="ztr-product-tag"><?= $treasEscape($product['tag']) ?></span></div><h3><?= $treasEscape($product['name']) ?></h3><p><?= $treasEscape($product['copy']) ?></p><a href="https://www.treas.net.tr<?= $treasEscape($product['path']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-light-primary"><?= htmlspecialchars(\mvc_i18n_label('ui_efa74a5f1f2c0dc3'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> <span aria-hidden="true">↗</span></a></article>
            <?php endforeach; ?>
        </div>
    </div>

    <div data-tr-panel="services" id="treas-panel-services" role="tabpanel" aria-labelledby="treas-tab-services" hidden>
        <div class="ztr-empty card" data-tr-unlinked><span class="ztr-empty-icon"><img src="/Files/Assets/img/extras/treas.png" width="40" height="40" alt=""></span><h2><?= htmlspecialchars(\mvc_i18n_label('ui_bb459b328177c48a'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2><p><?= htmlspecialchars(\mvc_i18n_label('ui_bf7eea145b9b7ab9'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><div class="ztr-actions"><button type="button" class="btn btn-primary" data-tr-open-connect><?= htmlspecialchars(\mvc_i18n_label('ui_f0b3418b20a89e11'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><a class="btn btn-light" href="https://www.treas.net.tr/" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars(\mvc_i18n_label('ui_9102efa8299989e8'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a></div></div>
        <div class="card ztr-services" data-tr-linked hidden>
            <div class="ztr-service-toolbar"><h2>Hizmetlerim</h2><div class="ztr-actions"><input type="search" class="form-control form-control-solid" data-tr-search aria-label="Hizmetlerde ara" placeholder="Hizmetlerde ara"><a class="btn btn-primary" href="https://www.treas.net.tr/" target="_blank" rel="noopener noreferrer">Hizmet Al ↗</a></div></div>
            <div class="table-responsive"><table id="treasServicesTable" class="table table-row-bordered align-middle"><thead><tr><th>Hizmet</th><th><?= htmlspecialchars(\mvc_i18n_label('ui_c3f90ee1ff0f5293'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th><th><?= htmlspecialchars(\mvc_i18n_label('ui_f70f033babae612d'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th><th><?= htmlspecialchars(\mvc_i18n_label('ui_1a6c32306196cf8a'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th><th><?= htmlspecialchars(\mvc_i18n_label('ui_0f144197b8302ca7'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th><th class="text-end"><?= htmlspecialchars(\mvc_i18n_label('ui_26086b20c3027bdd'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></th></tr></thead><tbody data-tr-rows></tbody></table></div>
        </div>
    </div>

    <div id="drawer_treas_connect" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_treas_connect_button" data-zonely-drawer-close="#drawer_treas_connect_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'96%', 'md':'540px'}"><div class="card rounded-0 w-100">
        <div class="card-header"><h2 class="card-title"><?= htmlspecialchars(\mvc_i18n_label('ui_e2f59c059bfbac2e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2><button type="button" class="btn btn-sm btn-icon btn-light" id="drawer_treas_connect_close" aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_8025c2941b975c10'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">×</button></div>
        <div class="card-body ztr-drawer-body">
            <div class="ztr-connection-states"><span class="ztr-status" data-tr-status><span></span><?= htmlspecialchars(\mvc_i18n_label('ui_cca5c9fcf9341f37'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span><span class="ztr-status is-connected" data-tr-webhook-status hidden><span></span><?= htmlspecialchars(\mvc_i18n_label('ui_43df00f97d1b6710'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></div>
            <div data-tr-api-setup><ol class="ztr-steps"><li><strong><?= htmlspecialchars(\mvc_i18n_label('ui_b0faffb7ae342125'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong><p>Listeleme için <code>servers:read</code>, güç işlemleri için <code>servers:power</code>, ad ve hostname için <code>servers:write</code>, rDNS için <code>network:write</code> izinlerini seçin.</p></li><li><strong>IP izni verin</strong><p><?= htmlspecialchars(\mvc_i18n_label('ui_96e4916c974c4c90'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p></li></ol>
            <a href="https://cp.treas.net.tr/client/account?tab=developer" target="_blank" rel="noopener noreferrer" class="btn btn-light-primary w-100 mb-6"><?= htmlspecialchars(\mvc_i18n_label('ui_e41b7a041e1a2fc9'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a>
            <form data-tr-form autocomplete="off"><label class="form-label fw-bold" for="treasApiKey"><?= htmlspecialchars(\mvc_i18n_label('ui_b71817d83d449e36'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></label><input class="form-control form-control-solid" type="password" id="treasApiKey" name="apiKey" autocomplete="new-password" spellcheck="false" placeholder="<?= htmlspecialchars(\mvc_i18n_label('ui_9ebdbef886afe2ad'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required maxlength="512"><p class="ztr-key-help"><?= htmlspecialchars(\mvc_i18n_label('ui_218a15541c039e96'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><div data-tr-form-notice role="status" aria-live="polite" hidden></div><button type="submit" class="btn btn-primary w-100" data-tr-save><?= htmlspecialchars(\mvc_i18n_label('ui_1d89b0382c7ad911'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></form></div>
            <div class="ztr-saved-connection" data-tr-saved hidden><strong><?= htmlspecialchars(\mvc_i18n_label('ui_8d284aa7f2e1a518'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong><p data-tr-key-hint></p><button type="button" class="btn btn-light-danger w-100" data-tr-disconnect><?= htmlspecialchars(\mvc_i18n_label('ui_76dbbf816f72744e'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><small>Treas hizmetleriniz etkilenmez.</small></div>
            <div class="ztr-webhook-connection" data-tr-webhook-summary hidden><div><strong>Webhook</strong><span class="ztr-status is-connected"><span></span><?= htmlspecialchars(\mvc_i18n_label('ui_1cdd3f7abeb32117'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></div><p data-tr-webhook-event></p></div>
        </div>
    </div></div>
    <div id="drawer_treas_detail" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#drawer_treas_detail_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'96%', 'md':'900px'}"><div class="card rounded-0 w-100">
        <div class="card-header"><h2 class="card-title"><?= htmlspecialchars(\mvc_i18n_label('ui_7278628cc43a63c8'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2><button type="button" class="btn btn-sm btn-icon btn-light" id="drawer_treas_detail_close" aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_8025c2941b975c10'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">×</button></div>
        <div class="card-body ztr-drawer-body">
            <div data-tr-manage-notice role="status" aria-live="polite" hidden></div>
            <p class="ztr-loading" data-tr-server-loading hidden><?= htmlspecialchars(\mvc_i18n_label('ui_1efa07c86bc40c17'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
            <div data-tr-server-view hidden>
                <div class="ztr-server-heading"><h3 data-tr-server-name></h3><span class="ztr-power-state" data-tr-power-state></span></div>
                <nav class="ztr-tabs nav nav-tabs mb-3 border-0" role="tablist" aria-label="<?= htmlspecialchars(\mvc_i18n_label('ui_5b76b6c95f849d34'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><button type="button" class="nav-link btn btn-active-light btn-color-muted active" data-tr-manage-tab="overview" role="tab" aria-selected="true" aria-controls="treas-server-overview" id="treas-server-tab-overview"><?= htmlspecialchars(\mvc_i18n_label('ui_078207ed8d40e776'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-tr-manage-tab="settings" role="tab" aria-selected="false" tabindex="-1" aria-controls="treas-server-settings" id="treas-server-tab-settings"><?= htmlspecialchars(\mvc_i18n_label('ui_3c5de2b2a4be5044'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></nav>
                <div data-tr-manage-panel="overview" id="treas-server-overview" role="tabpanel" aria-labelledby="treas-server-tab-overview">
                    <div class="ztr-power-actions"><button type="button" class="btn btn-light-primary" data-tr-power="on"><?= htmlspecialchars(\mvc_i18n_label('ui_55bf98abbcdbaf64'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><button type="button" class="btn btn-light" data-tr-power="graceful_reboot"><?= htmlspecialchars(\mvc_i18n_label('ui_f9e0c9d7dcee76c4'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button><button type="button" class="btn btn-light-danger" data-tr-power="shutdown"><?= htmlspecialchars(\mvc_i18n_label('ui_8025c2941b975c10'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div>
                    <div class="ztr-server-metrics" data-tr-server-metrics></div>
                    <div class="ztr-operation" data-tr-operation hidden></div>
                    <div data-tr-detail></div>
                </div>
                <div data-tr-manage-panel="settings" id="treas-server-settings" role="tabpanel" aria-labelledby="treas-server-tab-settings" hidden>
                    <form class="ztr-setting-form" data-tr-setting="rename"><label class="form-label fw-bold" for="treasServiceName"><?= htmlspecialchars(\mvc_i18n_label('ui_7f527aaab1a110f5'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></label><div><input class="form-control form-control-solid" id="treasServiceName" name="name" required maxlength="255"><button class="btn btn-primary" type="submit"><?= htmlspecialchars(\mvc_i18n_label('ui_33802c4b04c94b46'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div></form>
                    <form class="ztr-setting-form" data-tr-setting="hostname"><label class="form-label fw-bold" for="treasHostname">Hostname</label><div><input class="form-control form-control-solid" id="treasHostname" name="hostname" placeholder="survival.example.com" required maxlength="253"><button class="btn btn-primary" type="submit"><?= htmlspecialchars(\mvc_i18n_label('ui_33802c4b04c94b46'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div></form>
                    <form class="ztr-setting-form" data-tr-setting="rdns"><label class="form-label fw-bold" for="treasRdns">rDNS</label><div><input class="form-control form-control-solid" id="treasRdns" name="hostname" placeholder="server.example.com" required maxlength="253"><button class="btn btn-primary" type="submit"><?= htmlspecialchars(\mvc_i18n_label('ui_33802c4b04c94b46'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></button></div></form>
                </div>
            </div>
        </div>
    </div></div>
</section>
<script data-zonely-spa-replay="1" data-zonely-source="TreasHosting"><?php readfile(__DIR__ . '/treas.js'); ?></script>
