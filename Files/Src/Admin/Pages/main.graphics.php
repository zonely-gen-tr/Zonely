[% style "Styles/Pages/main.graphics.php" %]

[% server:prepare_graphics_host %]

<div id="zn-dashboard-root" class="zn26-dashboard col-12">
    <div id="zn-top-dashboard-grid" class="zn26-kpi-grid zn-sortable-grid" data-sort-key="zn26OrderKpis">
        <article class="zn26-kpi zn-metric-card zn-apanel" data-panel-id="kpi-revenue">
            <div class="zn26-kpi-top"><span>[% _("Net gelir") %]</span><i data-feather="trending-up" class="zn-feather"></i></div>
            <strong id="zn-live-total-credit">-</strong>
            <div class="zn26-kpi-foot"><span id="zn-live-credit-sub">[% _("Seçili dönem") %]</span><span id="zn-revenue-change" class="zn26-delta">—</span></div>
        </article>
        <article class="zn26-kpi zn-metric-card zn-apanel" data-panel-id="kpi-transactions">
            <div class="zn26-kpi-top"><span>[% _("İşlemler") %]</span><i data-feather="activity" class="zn-feather"></i></div>
            <strong id="zn-live-total-count">-</strong>
            <div class="zn26-kpi-foot"><span id="zn-live-count-sub">[% _("Seçili dönem") %]</span><span id="zn-count-change" class="zn26-delta">—</span></div>
        </article>
        <article class="zn26-kpi zn-metric-card zn-apanel" data-panel-id="kpi-users">
            <div class="zn26-kpi-top"><span>[% _("Kullanıcılar") %]</span><i data-feather="users" class="zn-feather"></i></div>
            <strong id="zn-live-total-users">-</strong>
            <div class="zn26-kpi-foot"><span id="zn-live-users-sub">[% _("Yeni kayıt -") %]</span><span class="zn26-mini-value">[% _("Dönem") %]</span></div>
        </article>
        <article class="zn26-kpi zn-metric-card zn-apanel" data-panel-id="kpi-support">
            <div class="zn26-kpi-top"><span>[% _("Açık destek") %]</span><i data-feather="message-circle" class="zn-feather"></i></div>
            <strong id="zn-live-peak-day">-</strong>
            <div class="zn26-kpi-foot"><span id="zn-live-support-sub">[% _("Toplam talep -") %]</span></div>
        </article>
    </div>

    <div class="zn26-primary-grid zn-sortable-grid" data-sort-key="zn26OrderPrimary">
        <section class="zn26-panel zn26-performance zn-apanel" data-panel-id="live-analysis">
            <header class="zn26-panel-head">
                <div class="zn26-titleline">
                    <span class="zn26-title-icon"><i data-feather="activity" class="zn-feather"></i></span>
                    <h2>[% _("Performans") %]</h2>
                </div>
                <div class="zn26-performance-tools">
                    <div class="zn26-weather-compact" aria-label="[% _("Hava durumu") %]">
                        <span class="zn26-weather-icon"><i data-feather="cloud" class="zn-feather"></i></span>
                        <span class="zn26-weather-copy">
                            <strong id="zn-weather-temp">[% _("--°C") %]</strong>
                            <small id="zn-weather-time">--:--</small>
                        </span>
                    </div>
                    <div class="zn26-legend" aria-label="[% _("Grafik açıklaması") %]">
                        <span><i class="zn26-key is-primary"></i>[% _("Gelir") %]</span>
                        <span><i class="zn26-key is-muted"></i>[% _("Satış") %]</span>
                        <span><i class="zn26-key is-success"></i>[% _("İşlem") %]</span>
                    </div>
                    <div class="zn26-range zn-live-toolbar" aria-label="[% _("Tarih aralığı") %]">
                        <button class="zn26-icon-btn zn-live-date-btn" id="btn-prev-date" type="button" title="[% _("Önceki dönem") %]"><i data-feather="chevron-left" class="zn-feather"></i></button>
                        <input type="text" id="date-range-picker" class="zn26-range-input zn-live-date-input" readonly aria-label="[% _("Tarih aralığı") %]" />
                        <button class="zn26-icon-btn zn-live-date-btn" id="btn-next-date" type="button" title="[% _("Sonraki dönem") %]"><i data-feather="chevron-right" class="zn-feather"></i></button>
                    </div>
                </div>
            </header>
            <div class="zn26-chart-wrap">
                <div id="zn-live-chart" aria-label="[% _("Performans grafiği") %]" aria-busy="true"></div>
                <div class="zn26-chart-placeholder" aria-hidden="true"></div>
                <div class="zn26-chart-status" role="status">
                    <span data-chart-loading>[% _("Grafik yükleniyor") %]</span>
                    <span data-chart-error hidden>[% _("Grafik yüklenemedi") %]</span>
                </div>
            </div>
        </section>

        <aside class="zn26-panel zn26-pulse-panel zn-apanel" data-panel-id="pulse">
            <header class="zn26-panel-head">
                <div class="zn26-titleline">
                    <span class="zn26-title-icon"><i data-feather="zap" class="zn-feather"></i></span>
                    <h2>[% _("Dönem Nabzı") %]</h2>
                </div>
            </header>
            <div class="zn26-pulse-list">
                <div class="zn26-pulse-row"><span>[% _("Ortalama işlem") %]</span><strong id="zn-pulse-average">-</strong><small id="zn-pulse-purchases">[% _("Ürün satışı -") %]</small></div>
                <div class="zn26-pulse-row"><span>[% _("Başarılı işlem") %]</span><strong id="zn-pulse-success">-</strong><small>[% _("Seçili dönemde") %]</small></div>
                <div class="zn26-pulse-row"><span>[% _("İade oranı") %]</span><strong id="zn-pulse-refund">-</strong><small>[% _("Toplam işleme göre") %]</small></div>
                <div class="zn26-pulse-row"><span>[% _("Gelir ivmesi") %]</span><strong id="zn-pulse-revenue-change">-</strong><small>[% _("En güçlü gün") %] <b id="zn-pulse-top-day">-</b></small></div>
            </div>
        </aside>
    </div>

    <div class="zn26-secondary-grid zn-sortable-grid" data-sort-key="zn26OrderSecondaryV2">
        <section class="zn26-panel zn-apanel" data-panel-id="sales-shares">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="pie-chart" class="zn-feather"></i></span><h2>[% _("Ürün Satışları") %]</h2></div>
                <strong id="zn-sales-total" class="zn26-head-value">-</strong>
            </header>
            <div class="zn26-panel-body">
                <div id="zn-sales-segments" class="zn26-segment-bar" aria-label="[% _("Satış dağılımı") %]"></div>
                <div id="zn-sales-legend" class="zn26-ranked-list"></div>
            </div>
        </section>

        <section class="zn26-panel zn-apanel" data-panel-id="auth-activity">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="users" class="zn-feather"></i></span><h2>[% _("Kullanıcı Aktivitesi") %]</h2></div>
                <span id="zn-auth-total" class="zn26-head-value">-</span>
            </header>
            <div class="zn26-panel-body">
                <div id="zn-auth-heatmap" class="zn26-heatmap" aria-label="[% _("Kullanıcı aktivite ısı haritası") %]"></div>
                <div class="zn26-inline-stats">
                    <div><span>[% _("Yeni kayıt") %]</span><strong id="zn-auth-new">-</strong></div>
                    <div><span>[% _("Giriş") %]</span><strong id="zn-auth-login">-</strong></div>
                    <div><span>[% _("Tekil giriş") %]</span><strong id="zn-auth-unique">-</strong></div>
                </div>
            </div>
        </section>

        [% server:if_graphics_game_marketing %]
        <section class="zn26-panel zn-apanel zn26-player-pulse" data-panel-id="auth-insights">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="radio" class="zn-feather"></i></span><h2>[% _("Anlık Oyuncular") %]</h2></div>
            </header>
            <div class="zn26-panel-body">
                <div class="zn26-player-speed">
                    <div class="zn26-player-gauge" aria-label="[% _("Anlık oyuncu doluluğu") %]">
                        <svg viewBox="0 0 220 126" aria-hidden="true">
                            <path class="zn26-player-gauge-track" pathLength="100" d="M18 110 A92 92 0 0 1 202 110"></path>
                            <path id="zn-player-gauge-value" class="zn26-player-gauge-value" pathLength="100" d="M18 110 A92 92 0 0 1 202 110"></path>
                            <line id="zn-player-gauge-needle" class="zn26-player-gauge-needle" x1="110" y1="110" x2="110" y2="32"></line>
                            <circle class="zn26-player-gauge-hub" cx="110" cy="110" r="6"></circle>
                        </svg>
                        <div class="zn26-player-gauge-value-copy">
                            <strong id="zn-player-current">-</strong>
                            <span>[% _("Çevrimiçi") %]</span>
                        </div>
                    </div>
                    <div class="zn26-player-live-copy">
                        <div class="zn26-player-live-metric">
                            <span>[% _("Doluluk") %]</span>
                            <strong id="zn-player-load">-</strong>
                        </div>
                        <div class="zn26-player-live-metric">
                            <span>[% _("Kapasite") %]</span>
                            <strong id="zn-player-capacity">-</strong>
                        </div>
                    </div>
                </div>
                <div class="zn26-player-trend">
                    <div class="zn26-player-trend-head"><span>[% _("Son 24 saat") %]</span></div>
                    <div id="zn-player-history" class="zn26-player-history" aria-label="[% _("Oyuncu sayısı geçmişi") %]"></div>
                </div>
                <div class="zn26-player-stats">
                    <div><span>[% _("24 sa. tepe") %]</span><strong id="zn-player-peak">-</strong></div>
                    <div><span>[% _("Değişim") %]</span><strong id="zn-player-delta">-</strong></div>
                    <div><span>[% _("Son kontrol") %]</span><strong id="zn-player-updated">-</strong></div>
                </div>
            </div>
        </section>

        [% server:end_if_graphics_game_marketing %]
        <section class="zn26-panel zn-apanel" data-panel-id="support-state">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="message-circle" class="zn-feather"></i></span><h2>[% _("Destek Durumu") %]</h2></div>
                <span id="zn-support-total" class="zn26-head-value">-</span>
            </header>
            <div class="zn26-panel-body">
                <div id="zn-support-bars" class="zn26-status-bars"></div>
                <div class="zn26-inline-stats two">
                    <div><span>[% _("Ort. kapanma") %]</span><strong id="zn-support-avg">-</strong></div>
                    <div><span>[% _("Kapanan") %]</span><strong id="zn-support-closed">-</strong></div>
                </div>
            </div>
        </section>
    </div>

    <div class="zn26-tertiary-grid zn-sortable-grid" data-sort-key="zn26OrderTertiary">
        <section class="zn26-panel zn-apanel" data-panel-id="geo-map">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="globe" class="zn-feather"></i></span><h2>[% _("Ülkelere göre trafik") %]</h2></div>
            </header>
            <div class="zn26-panel-body zn26-geo-shell">
                <div id="zn-geo-chart"></div>
                <div class="zn-geo-ledger" id="zn-geo-ledger" aria-label="[% _("En yoğun erişim ülkeleri") %]"></div>
            </div>
        </section>

        <section class="zn26-panel zn-apanel" data-panel-id="traffic">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="shield" class="zn-feather"></i></span><h2>[% _("Trafik ve Güvenlik") %]</h2></div>
                <span id="zn-traffic-sub" class="zn26-head-note">[% _("Son 24 saat") %]</span>
            </header>
            <div class="zn26-panel-body">
                <div id="zn-traffic-chart"></div>
            </div>
        </section>
    </div>

    <div class="zn26-workspace-grid zn-sortable-grid" data-sort-key="zn26OrderWorkspace">
        <section class="zn26-panel zn26-agenda-panel zn-apanel" data-panel-id="agenda">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="calendar" class="zn-feather"></i></span><h2>[% _("Ajanda") %]</h2></div>
                <div class="zn26-calendar-nav" aria-label="[% _("Takvim ayı") %]">
                    <button type="button" id="zn-agenda-prev" class="zn26-icon-btn" aria-label="[% _("Önceki ay") %]"><i data-feather="chevron-left" class="zn-feather"></i></button>
                    <strong id="zn-agenda-month">-</strong>
                    <button type="button" id="zn-agenda-next" class="zn26-icon-btn" aria-label="[% _("Sonraki ay") %]"><i data-feather="chevron-right" class="zn-feather"></i></button>
                </div>
            </header>
            <div class="zn26-agenda-body">
                <div class="zn26-mini-calendar" aria-label="[% _("Aylık takvim") %]">
                    <div class="zn26-weekdays" aria-hidden="true"><span>[% _("Pzt") %]</span><span>[% _("Sal") %]</span><span>[% _("Çar") %]</span><span>[% _("Per") %]</span><span>[% _("Cum") %]</span><span>[% _("Cmt") %]</span><span>[% _("Paz") %]</span></div>
                    <div id="zn-agenda-calendar" class="zn26-calendar-days"></div>
                </div>
                <div class="zn26-agenda-side">
                    <div class="zn26-subhead"><span>[% _("Yaklaşan görevler") %]</span><a href="/admin/schedules" data-spa="1" onclick="loadPage('/admin/schedules'); return false;" class="zn26-link">[% _("Tümü") %]</a></div>
                    <div id="zn-agenda-list" class="zn26-agenda-list"><div class="zn26-empty">[% _("Yükleniyor...") %]</div></div>
                </div>
            </div>
        </section>

        <section class="zn26-panel zn26-orders-panel zn-apanel" data-panel-id="order-flow">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="shopping-bag" class="zn-feather"></i></span><h2>[% _("Sipariş Akışı") %]</h2></div>
                <a href="/admin/licenses" data-spa="1" onclick="loadPage('/admin/licenses'); return false;" class="zn26-link zn26-link-icon" title="[% _("Siparişlere git") %]" aria-label="[% _("Siparişlere git") %]"><i data-feather="arrow-up-right" class="zn-feather"></i></a>
            </header>
            <div class="zn26-panel-body zn26-order-flow-body">
                <div class="zn26-order-summary">
                    <div><span>[% _("Son kayıtlar") %]</span><strong id="zn-order-total">-</strong></div>
                    <div><span>[% _("Aktif") %]</span><strong id="zn-order-active">-</strong></div>
                    <div><span>[% _("Bekleyen") %]</span><strong id="zn-order-pending">-</strong></div>
                </div>
                <div id="zn-order-bars" class="zn26-order-bars" aria-label="[% _("Günlük sipariş hareketi") %]"></div>
                <div id="zn-order-recent" class="zn26-order-recent"><div class="zn26-empty">[% _("Yükleniyor...") %]</div></div>
            </div>
        </section>

        <section class="zn26-panel zn26-notes-panel zn-apanel" data-panel-id="quick-notes">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="edit-3" class="zn-feather"></i></span><h2>[% _("Not Defteri") %]</h2></div>
            </header>
            <div class="zn26-notes-compose">
                <textarea id="zn-note-input" class="ze-plain-textarea" data-zonely-editor="plain" rows="3" maxlength="420" placeholder="Hızlı bir not yaz..."></textarea>
                <div class="zn26-notes-compose-foot"><button type="button" id="zn-note-add" class="zn26-note-add"><i data-feather="plus" class="zn-feather"></i><span>[% _("Ekle") %]</span></button></div>
            </div>
            <div id="zn-notes-list" class="zn26-notes-list"></div>
        </section>
    </div>

    <div class="zn26-ops-grid zn-sortable-grid" data-sort-key="zn26OrderOps">
        <section class="zn26-panel zn26-events-panel zn-apanel" data-panel-id="turkiye-events">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="calendar" class="zn-feather"></i></span><h2>[% _("Özel Günler") %]</h2></div>
            </header>
            <div class="zn26-panel-body">
                <div id="zn-event-list" class="zn26-event-list"><div class="zn26-empty">[% _("Yükleniyor...") %]</div></div>
            </div>
        </section>

        <section class="zn26-panel zn26-staff-chat-panel zn-apanel" data-panel-id="staff-live-chat">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="message-circle" class="zn-feather"></i></span><h2>[% _("Yetkili Canlı Sohbeti") %]</h2></div>
                <span id="zn-staff-chat-unread" class="zn26-chat-unread" hidden>[% _("0 yeni") %]</span>
            </header>
            <div class="zn26-chat-shell">
                <div id="zn-staff-chat-messages" class="zn26-chat-messages" aria-live="polite"><div class="zn26-empty">[% _("Mesajlar yükleniyor...") %]</div></div>
                <div id="zn-staff-chat-attachment" class="zn26-chat-attachment" hidden></div>
                <form id="zn-staff-chat-form" class="zn26-chat-form" autocomplete="off" data-demo-native-submit="1">
                    <input type="file" id="zn-staff-chat-file" accept="image/*" hidden>
                    <button type="button" id="zn-staff-chat-image" class="zn26-chat-icon-btn" title="[% _("Görsel ekle") %]" aria-label="[% _("Görsel ekle") %]"><i data-feather="image" class="zn-feather"></i></button>
                    <textarea id="zn-staff-chat-input" class="ze-plain-textarea" data-zonely-editor="plain" rows="1" maxlength="2000" placeholder="[% _("Sohbete mesaj gönder...") %]"></textarea>
                    <button type="submit" id="zn-staff-chat-send" class="zn26-chat-send"><i data-feather="send" class="zn-feather"></i><span>[% _("Gönder") %]</span></button>
                </form>
            </div>
        </section>
    </div>

    <div class="zn26-bottom-grid zn-sortable-grid" data-sort-key="zn26OrderBottom">
        <section class="zn26-panel zn-apanel" data-panel-id="top-users">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="award" class="zn-feather"></i></span><h2>[% _("Öne Çıkan Kullanıcılar") %]</h2></div>
            </header>
            <div class="zn26-panel-body"><div id="zn-top-users" class="zn26-top-users"></div></div>
        </section>

        <section class="zn26-panel zn-apanel" data-panel-id="staff-users">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="shield" class="zn-feather"></i></span><h2>[% _("Yetkililer") %]</h2></div>
                <a href="/admin/permissions" data-spa="1" onclick="loadPage('/admin/permissions'); return false;" class="zn26-link zn26-link-icon" title="[% _("Yetkilileri yönet") %]" aria-label="[% _("Yetkilileri yönet") %]"><i data-feather="arrow-up-right" class="zn-feather"></i></a>
            </header>
            <div class="zn26-panel-body"><div id="zn-staff-users" class="zn26-staff-list"><div class="zn26-empty">[% _("Yükleniyor...") %]</div></div></div>
        </section>

        <section class="zn26-panel zn-apanel" data-panel-id="recent-activity">
            <header class="zn26-panel-head compact">
                <div class="zn26-titleline"><span class="zn26-title-icon"><i data-feather="clock" class="zn-feather"></i></span><h2>[% _("Son Hareketler") %]</h2></div>
                <a onclick="if (!window.__cfRLUnblockHandlers) return false; loadPage('/admin/supports');" class="zn26-link zn26-link-icon" title="[% _("Desteklere git") %]" aria-label="[% _("Desteklere git") %]"><i data-feather="arrow-up-right" class="zn-feather"></i></a>
            </header>
            <div class="zn26-activity-columns">
                <div class="zn26-activity-block">
                    <div class="zn26-subhead"><span>[% _("Yeni kullanıcılar") %]</span><i data-feather="users" class="zn-feather"></i></div>
                    <div id="zn-recent-users-tbody" class="zn26-activity-list"><div class="zn26-empty">[% _("Yükleniyor...") %]</div></div>
                </div>
                <div class="zn26-activity-block">
                    <div class="zn26-subhead"><span>[% _("Destek talepleri") %]</span><i data-feather="message-square" class="zn-feather"></i></div>
                    <div id="zn-supports-tbody" class="zn26-activity-list"><div class="zn26-empty">[% _("Yükleniyor...") %]</div></div>
                </div>
            </div>
        </section>
    </div>

    <div class="zn26-layout-toolbar" aria-label="[% _("Panel araçları") %]">
        <button type="button" id="zn-analytics-reset" class="zn26-layout-reset" title="[% _("Alanları ilk haline döndür") %]">
            <i data-feather="rotate-ccw" class="zn-feather"></i>
            <span>[% _("Alanları sıfırla") %]</span>
        </button>
    </div>
</div>

<div id="update-container"></div>
<div id="users-container"></div>

[% script "Scripts/Pages/main.graphics.php" bundle="runtime" %]
[% script "Scripts/Pages/main.graphics.php" bundle="search" %]
[% script "Scripts/Pages/main.graphics.php" bundle="search_primary" %]
