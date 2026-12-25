[% server:run_admin_main_settings_view %]

[% style "Styles/Pages/main.settings.view.php" %]

<div class="sq-settings-hub">
    <header class="sq-settings-hub-head">
        <div>
            <h2>[% _("Ayarlar") %]</h2>
        </div>
        <div class="sq-settings-head-icon"><i data-feather="sliders"></i></div>
    </header>

    <div class="sq-settings-grid">
        <a href="/admin/theme-selector" data-spa="1" onclick="loadPage('/admin/theme-selector'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="layout"></i></div>
            <div class="settings-card-copy"><h3>[% _("Temalar") %]</h3><p>[% _("Tema ve önizleme") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/page-builder" data-spa="1" onclick="loadPage('/admin/page-builder'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="edit-3"></i></div>
            <div class="settings-card-copy"><h3>[% _("Sayfa Yaratıcı") %]</h3><p>[% _("Sayfa düzeni") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/settings" data-spa="1" onclick="loadPage('/admin/settings'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="settings"></i></div>
            <div class="settings-card-copy"><h3>[% _("Sistem Ayarları") %]</h3><p>[% _("Genel tercihler") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/waf" data-spa="1" onclick="loadPage('/admin/waf'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="shield"></i></div>
            <div class="settings-card-copy"><h3>[% _("Güvenlik Duvarı") %]</h3><p>[% _("WAF ve trafik") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/database" data-spa="1" onclick="loadPage('/admin/database'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="database"></i></div>
            <div class="settings-card-copy"><h3>[% _("Veritabanı") %]</h3><p>[% _("Bağlantı ve bakım") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/cloudflare" data-spa="1" onclick="loadPage('/admin/cloudflare'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="cloud"></i></div>
            <div class="settings-card-copy"><h3>[% _("Cloudflare") %]</h3><p>[% _("DNS ve güvenlik") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/addons" data-spa="1" onclick="loadPage('/admin/addons'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="plus-square"></i></div>
            <div class="settings-card-copy"><h3>[% _("Eklentiler") %]</h3><p>[% _("Modül yönetimi") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/ai-insights" data-spa="1" onclick="loadPage('/admin/ai-insights'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="cpu"></i></div>
            <div class="settings-card-copy"><h3>[% _("Asistan") %]</h3><p>[% _("AI araçları") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/page" data-spa="1" onclick="loadPage('/admin/page'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="git-branch"></i></div>
            <div class="settings-card-copy"><h3>[% _("Koşullar") %]</h3><p>[% _("Erişim kuralları") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/payment" data-spa="1" onclick="loadPage('/admin/payment'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="credit-card"></i></div>
            <div class="settings-card-copy"><h3>[% _("Ödeme Yöntemleri") %]</h3><p>[% _("Sağlayıcı ayarları") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/tracker" data-spa="1" onclick="loadPage('/admin/tracker'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="help-circle"></i></div>
            <div class="settings-card-copy"><h3>[% _("Katılım Soruları") %]</h3><p>[% _("Kayıt soruları") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/currencies" data-spa="1" onclick="loadPage('/admin/currencies'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="dollar-sign"></i></div>
            <div class="settings-card-copy"><h3>[% _("Para Birimleri") %]</h3><p>[% _("Kur ve gösterim") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/languages" data-spa="1" onclick="loadPage('/admin/languages'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="globe"></i></div>
            <div class="settings-card-copy"><h3>[% _("Diller") %]</h3><p>[% _("Dil ve çeviriler") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/logs" data-spa="1" onclick="loadPage('/admin/logs'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="activity"></i></div>
            <div class="settings-card-copy"><h3>[% _("Geçmişler") %]</h3><p>[% _("Yönetim hareketleri") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/schedules" data-spa="1" onclick="loadPage('/admin/schedules'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="calendar"></i></div>
            <div class="settings-card-copy"><h3>[% _("Zamanlayıcı") %]</h3><p>[% _("Planlı görevler") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/apikeys" data-spa="1" onclick="loadPage('/admin/apikeys'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="key"></i></div>
            <div class="settings-card-copy"><h3>[% _("API Anahtarı") %]</h3><p>[% _("Harici erişim") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/convert" data-spa="1" onclick="loadPage('/admin/convert'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="shuffle"></i></div>
            <div class="settings-card-copy"><h3>[% _("Dönüştürme") %]</h3><p>[% _("Veri taşıma") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/upgrade" data-spa="1" onclick="loadPage('/admin/upgrade'); return false;" class="settings-card">
            <div class="settings-card-icon"><i data-feather="upload-cloud"></i></div>
            <div class="settings-card-copy"><h3>[% _("Yükseltmeler") %]</h3><p>[% _("Sürüm ve güncelleme") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
        <a href="/admin/treas" data-spa="1" onclick="loadPage('/admin/treas'); return false;" class="settings-card">
            <div class="settings-card-icon"><img src="/Files/Assets/img/extras/treas.png" alt="" width="25" height="25" style="object-fit:contain"></div>
            <div class="settings-card-copy"><h3>[% _("Treas Hosting") %]</h3><p>[% _("Hizmetler ve API bağlantısı") %]</p></div>
            <span class="settings-card-open"><i data-feather="chevron-right"></i></span>
        </a>
    </div>
</div>