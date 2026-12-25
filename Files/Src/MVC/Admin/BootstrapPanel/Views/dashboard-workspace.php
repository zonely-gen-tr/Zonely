<?php
$cardTitle = static function (string $label, string $glyph) use ($e, $icon): void { ?>
    <h2><span class="za-glyph"><?= $icon($glyph) ?></span><?= $e(\mvc_translate($label)) ?></h2>
<?php };
$cardLink = static function (string $route, string $label) use ($e, $icon): void { ?>
    <a href="/admin/<?= $e($route) ?>" class="btn za-icon-button" aria-label="<?= $e(\mvc_translate($label)) ?>" data-tip="<?= $e(\mvc_translate($label)) ?>"><?= $icon('external') ?></a>
<?php };
?>
<div class="row za-dashboard-grid za-dashboard-row" data-layout-grid="zn26OrderTertiary" data-dashboard-traffic>
    <div class="col-12 col-xl-8" data-card-key="geo-map" data-card-columns="8">
        <section class="card za-work-card h-100">
            <header class="card-header za-card-head"><?php $cardTitle('Ülkelere göre trafik', 'globe'); ?><small class="za-muted"><?= $e(\mvc_translate('Son 24 saat')) ?></small></header>
            <div class="card-body za-geo-shell">
                <div class="za-geo-map" data-geo-map role="group" aria-label="<?= $e(\mvc_translate('Ülkelere göre erişim haritası')) ?>"></div>
                <div class="za-dashboard-list" data-geo-ledger aria-label="<?= $e(\mvc_translate('En yoğun erişim ülkeleri')) ?>"></div>
            </div>
        </section>
    </div>
    <div class="col-12 col-xl-4" data-card-key="traffic" data-card-columns="4">
        <section class="card za-work-card h-100">
            <header class="card-header za-card-head"><?php $cardTitle('Trafik ve Güvenlik', 'shield'); ?><small class="za-muted" data-traffic-period hidden></small></header>
            <div class="card-body">
                <div class="za-traffic-key" aria-hidden="true"><span><?= $e(\mvc_translate('İstekler')) ?></span><span><?= $e(\mvc_translate('Engellenen')) ?></span></div>
                <div class="za-traffic-bars" data-traffic-chart role="group" aria-label="<?= $e(\mvc_translate('Trafik ve Güvenlik')) ?>"></div>
            </div>
        </section>
    </div>
</div>
<div class="row za-dashboard-grid za-dashboard-row" data-layout-grid="zn26OrderWorkspace">
    <div class="col-12 col-lg-6 col-xl-5" data-card-key="agenda" data-card-columns="5">
        <section class="card za-work-card h-100" data-agenda>
            <header class="card-header za-card-head"><?php $cardTitle('Ajanda', 'calendar'); ?>
                <div class="za-calendar-nav">
                    <button type="button" class="btn za-icon-button za-date-prev" data-calendar-step="-1" data-tip="<?= $e(\mvc_translate('Önceki ay')) ?>" aria-label="<?= $e(\mvc_translate('Önceki ay')) ?>"><?= $icon('chevron') ?></button>
                    <strong data-calendar-month aria-live="polite"></strong>
                    <button type="button" class="btn za-icon-button" data-calendar-step="1" data-tip="<?= $e(\mvc_translate('Sonraki ay')) ?>" aria-label="<?= $e(\mvc_translate('Sonraki ay')) ?>"><?= $icon('chevron') ?></button>
                </div>
            </header>
            <div class="card-body za-agenda-body">
                <div>
                    <div class="za-calendar-grid za-muted" data-calendar-weekdays aria-hidden="true"></div>
                    <div class="za-calendar-grid" data-calendar-days></div>
                </div>
                <div>
                    <div class="za-widget-caption"><strong data-agenda-title><?= $e(\mvc_translate('Yaklaşan görevler')) ?></strong><a href="/admin/schedules"><?= $e(\mvc_translate('Tümü')) ?></a></div>
                    <div class="za-dashboard-list" data-agenda-list aria-live="polite"></div>
                </div>
            </div>
        </section>
    </div>
    <div class="col-12 col-lg-6 col-xl-4" data-card-key="order-flow" data-card-columns="4">
        <section class="card za-work-card h-100" data-orders>
            <header class="card-header za-card-head"><?php $cardTitle('Sipariş Akışı', 'store'); $cardLink('orders', 'Siparişlere git'); ?></header>
            <div class="card-body">
                <dl class="za-mini-metrics za-well-metrics">
                    <div><dt><?= $e(\mvc_translate('Son kayıtlar')) ?></dt><dd data-order-total>—</dd></div>
                    <div><dt><?= $e(\mvc_translate('Aktif')) ?></dt><dd data-order-active>—</dd></div>
                    <div><dt><?= $e(\mvc_translate('Bekleyen')) ?></dt><dd data-order-pending>—</dd></div>
                </dl>
                <div class="za-order-chart" data-order-chart role="group" aria-label="<?= $e(\mvc_translate('Günlük sipariş hareketi')) ?>"></div>
                <div class="za-dashboard-list" data-order-list></div>
            </div>
        </section>
    </div>
    <div class="col-12 col-xl-3" data-card-key="quick-notes" data-card-columns="3">
        <section class="card za-work-card h-100" data-notes>
            <header class="card-header za-card-head"><?php $cardTitle('Not Defteri', 'edit'); ?></header>
            <div class="card-body">
                <form class="za-note-form" data-note-form>
                    <textarea class="form-control ze-plain-textarea" data-zonely-editor="plain" name="note" rows="3" maxlength="420" required aria-label="<?= $e(\mvc_translate('Not')) ?>" placeholder="<?= $e(\mvc_translate('Hızlı bir not yaz...')) ?>"></textarea>
                    <button class="btn za-button-neutral" type="submit"><?= $icon('plus') ?> <?= $e(\mvc_translate('Ekle')) ?></button>
                </form>
                <div class="za-dashboard-list" data-note-list aria-live="polite"></div>
            </div>
        </section>
    </div>
</div>
<div class="row za-dashboard-grid za-dashboard-row" data-layout-grid="zn26OrderOps">
    <div class="col-12 col-lg-6" data-card-key="turkiye-events" data-card-columns="6">
        <section class="card za-work-card h-100">
            <header class="card-header za-card-head"><?php $cardTitle('Özel Günler', 'calendar'); ?></header>
            <div class="card-body">
                <div class="za-event-spotlight"><div data-event-current></div>
                </div>
                <div class="za-dashboard-list za-events-list" data-event-list></div>
            </div>
        </section>
    </div>
    <div class="col-12 col-lg-6" data-card-key="staff-live-chat" data-card-columns="6">
        <section class="card za-work-card h-100" data-dashboard-chat>
            <header class="card-header za-card-head"><?php $cardTitle('Yetkili Canlı Sohbeti', 'message'); ?><span class="za-chat-unread" data-chat-unread hidden></span></header>
            <div class="card-body">
                <div class="za-chat-messages za-dashboard-list" data-chat-messages role="log"></div>
                <div class="za-chat-attachment" data-chat-attachment hidden></div>
                <form class="za-chat-form" data-chat-form autocomplete="off">
                    <input type="file" name="image" accept="image/*" data-zonely-native-file hidden>
                    <button class="btn za-icon-button" type="button" data-chat-attach data-tip="<?= $e(\mvc_translate('Görsel ekle')) ?>" aria-label="<?= $e(\mvc_translate('Görsel ekle')) ?>"><?= $icon('image') ?></button>
                    <textarea class="form-control ze-plain-textarea" data-zonely-editor="plain" name="message" rows="1" maxlength="2000" aria-label="<?= $e(\mvc_translate('Mesaj')) ?>" placeholder="<?= $e(\mvc_translate('Sohbete mesaj gönder...')) ?>"></textarea>
                    <button class="btn za-button-neutral" type="submit"><?= $e(\mvc_translate('Gönder')) ?></button>
                </form>
                <p class="za-status" data-chat-status role="status"></p>
            </div>
        </section>
    </div>
</div>
<div class="row za-dashboard-grid za-dashboard-row" data-layout-grid="zn26OrderBottom" data-dashboard-activity>
    <div class="col-12 col-lg-6 col-xl-3" data-card-key="top-users" data-card-columns="3">
        <section class="card za-work-card h-100">
            <header class="card-header za-card-head"><?php $cardTitle('Öne Çıkan Kullanıcılar', 'award'); ?></header>
            <div class="card-body za-dashboard-list" data-top-users></div>
        </section>
    </div>
    <div class="col-12 col-lg-6 col-xl-3" data-card-key="staff-users" data-card-columns="3">
        <section class="card za-work-card h-100">
            <header class="card-header za-card-head"><?php $cardTitle('Yetkililer', 'shield'); $cardLink('permissions', 'Yetkilileri yönet'); ?></header>
            <div class="card-body za-dashboard-list" data-staff-users></div>
        </section>
    </div>
    <div class="col-12 col-xl-6" data-card-key="recent-activity" data-card-columns="6">
        <section class="card za-work-card h-100">
            <header class="card-header za-card-head"><?php $cardTitle('Son Hareketler', 'clock'); $cardLink('supports', 'Desteklere git'); ?></header>
            <div class="card-body za-activity-columns">
                <div><h3><?= $e(\mvc_translate('Yeni kullanıcılar')) ?></h3><div class="za-dashboard-list" data-recent-users></div></div>
                <div><h3><?= $e(\mvc_translate('Destek talepleri')) ?></h3><div class="za-dashboard-list" data-recent-tickets></div></div>
            </div>
        </section>
    </div>
</div>
<footer class="za-layout-toolbar">
    <button type="button" class="btn za-button-neutral" data-layout-reset data-tip="<?= $e(\mvc_translate('Alanları ilk haline döndür')) ?>"><?= $icon('reset') ?> <?= $e(\mvc_translate('Alanları sıfırla')) ?></button>
    <span class="visually-hidden" data-layout-status role="status"></span>
</footer>
<template data-layout-tools>
    <div class="za-layout-tools">
        <button type="button" class="btn za-icon-button za-layout-handle" draggable="true" data-layout-handle data-tip="<?= $e(\mvc_translate('Kartı taşı veya boyutlandır')) ?>" aria-label="<?= $e(\mvc_translate('Kartı taşı veya boyutlandır')) ?>" aria-expanded="false"><?= $icon('move') ?></button>
        <div class="za-layout-menu" data-layout-menu hidden>
            <?php foreach (['previous' => 'Önceki konuma taşı', 'next' => 'Sonraki konuma taşı', 'narrower' => 'Daralt', 'wider' => 'Genişlet', 'shorter' => 'Kısalt', 'taller' => 'Uzat'] as $key => $label): ?>
                <button type="button" data-layout-command="<?= $key ?>"><?= $e(\mvc_translate($label)) ?></button>
            <?php endforeach; ?>
        </div>
    </div>
</template>
