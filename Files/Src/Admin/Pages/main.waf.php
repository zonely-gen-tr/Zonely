[% server:prepare_csrf %]
[% style "Styles/Pages/main.waf.php" %]
<div id="firewall" class="fw-panel">
    <header class="card shadow-sm mb-4">
        <div class="card-header border-0">
            <h3 class="card-title" id="guardHeading">Özel güvenlik duvarı</h3>
            <div class="card-toolbar">
                <ul class="nav nav-tabs mb-0 border-0" id="fwTabs" role="tablist" aria-label="Güvenlik duvarı">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active btn btn-active-light btn-color-muted" type="button" role="tab" id="fwStatsTab" data-bs-toggle="tab" data-bs-target="#fwStats" aria-controls="fwStats" aria-selected="true">Trafik</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn btn-active-light btn-color-muted" type="button" role="tab" id="fwIpTab" data-bs-toggle="tab" data-bs-target="#wafGuard" aria-controls="wafGuard" aria-selected="false" tabindex="-1">IP koruması</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn btn-active-light btn-color-muted" type="button" role="tab" id="fwWebTab" data-bs-toggle="tab" data-bs-target="#fwWeb" aria-controls="fwWeb" aria-selected="false" tabindex="-1">Web kuralları</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn btn-active-light btn-color-muted" type="button" role="tab" id="fwBrowserTab" data-bs-toggle="tab" data-bs-target="#fwBrowser" aria-controls="fwBrowser" aria-selected="false" tabindex="-1">Tarayıcı kontrolü</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn btn-active-light btn-color-muted" type="button" role="tab" id="fwEdgeTab" data-bs-toggle="tab" data-bs-target="#fwEdge" aria-controls="fwEdge" aria-selected="false" tabindex="-1">Harici WAF</button>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <div class="tab-content">
    <section class="tab-pane fade show active" id="fwStats" role="tabpanel" aria-labelledby="fwStatsTab">
        <div class="row g-4">
            <div class="col-12 col-xl-4">
    <div class="d-grid gap-4 h-100">

        <div class="card shadow-sm waf-card">
            <div class="card-header border-0 pt-4 pb-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <div id="wafTrafficHeading" class="fw-bold fs-4 mb-1 d-flex align-items-center gap-2">
                            [% text:max_active %]
                        </div>
                        <div id="wafTrafficNote" class="waf-muted">[% text:login_fallback %]</div>
                    </div>
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle waf-table waf-table-fixed mb-0">
                        <colgroup>
                            <col style="width: 40%;">
                            <col style="width: 30%;">
                            <col style="width: 30%;">
                        </colgroup>

                        <thead>
                            <tr>
                                <th class="py-3">
                                    <div id="wafGroupLabel" class="waf-table-label">[% text:admin_main_waf_admin_main_waf_message %]</div>
                                </th>
                                <th class="py-3 text-end">
                                    <div class="waf-table-label">[% text:admin_main_graphics_message_fallback %]</div>
                                </th>
                                <th class="py-3 text-end">
                                    <div class="waf-table-label">[% text:admin_main_graphics_admin_main_graphics_message %]</div>
                                </th>
                            </tr>
                        </thead>

                        <tbody id="wafTopDomainsBody">
                            <tr>
                                <td colspan="3" class="text-center waf-muted py-5">
                                    [% text:yet_none_secondary %]
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm waf-card h-100">
            <div class="card-header border-0 pt-4 pb-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <div class="fw-bold fs-4 mb-1 d-flex align-items-center gap-2">
                            [% text:summary %]
                        </div>
                        <div class="waf-muted">Son 24 saat</div>
                    </div>
                </div>
            </div>

            <div class="card-body pt-0 d-grid gap-3">
                <div class="waf-stat d-flex align-items-center justify-content-between">
                    <div class="fw-semibold d-flex align-items-center gap-2">
                        <i data-feather="shield-off" class="waf-feather text-danger"></i>
                        [% text:admin_main_waf_total %]
                    </div>
                    <strong id="wafBlockedTotal">0</strong>
                </div>

                <div id="wafBlockedBreakdown" class="d-grid gap-2"></div>
            </div>
        </div>

    </div>
</div>

<div class="col-12 col-xl-8">
    <div class="card shadow-sm waf-card h-100">
        <div class="card-header border-0 pt-4 pb-3">
            <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div><div class="fw-bold fs-4 mb-1">İstek trafiği</div><div class="waf-muted">Son 24 saat</div></div>            </div>
        </div>

        <div class="card-body pt-0">
            <div id="wafLoginChart" class="waf-chart-canvas" style="height:280px"></div>
        </div>
    </div>
</div>
        </div>
    </section>
    <section class="tab-pane fade" id="wafGuard" role="tabpanel" aria-labelledby="fwIpTab">
        <form id="guardRules" class="card shadow-sm" autocomplete="off">
            <div class="card-body fw-box">
            <fieldset disabled>
                <div class="fw-line">
                    <div class="fw-pair"><h4>Otomatik engelleme</h4>
                        <select class="form-select form-select-sm" id="guardStatus" aria-label="IP koruması" name="mode">
                            <option value="active">Etkin</option><option value="watch">Sadece izle</option><option value="off">Kapalı</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-light-primary fw-action">Kaydet</button>
                </div>
                <div class="fw-rule-grid">
                    <div class="fw-quad">
                        <label>Hatalı giriş<input class="form-control" type="number" name="login" min="0" max="50" required></label>
                        <label>Hatalı 2FA kodu<input class="form-control" type="number" name="otp" min="0" max="50" required></label>
                        <label id="guardWafRule">WAF ihlali<input class="form-control" type="number" name="waf" min="0" max="50" required></label>
                        <label>Takip süresi<span class="fw-unit"><input class="form-control" type="number" name="window" min="1" max="60" required><span>dk</span></span></label>
                    </div>
                    <div class="fw-quad fw-escalation">
                        <label class="fw-span">Engel türü<select class="form-select" name="repeat" id="guardRepeat"><option value="progressive">Tekrarlı</option><option value="fixed">Tekrarsız</option></select></label>
                        <label id="guardBase"><span id="guardBaseLabel">İlk engel süresi</span><span class="fw-unit"><input class="form-control" type="number" name="minutes" min="1" max="1440" required><span>dk</span></span></label>
                        <label id="guardCap">Üst sınır<span class="fw-unit"><input class="form-control" type="number" name="maxMinutes" min="1" max="1440" required><span>dk</span></span></label>
                    </div>
                </div>
            </fieldset>
            </div>
        </form>
        <div id="guardError" class="text-danger mt-2" role="alert" hidden></div>
        <div class="card shadow-sm fw-list">
          <div class="card-body fw-box">
            <div class="guard-filters">
    <div class="d-flex flex-wrap gap-2" role="group" aria-label="IP listeleri">
        <button class="btn btn-sm btn-light-primary" type="button" data-guard-list="bans" aria-pressed="true">Engeller <span id="guardCount"></span></button>
        <button class="btn btn-sm btn-light" type="button" data-guard-list="trusted" aria-pressed="false">Güvenilir IP’ler</button>
        <button class="btn btn-sm btn-light" type="button" data-guard-list="events" aria-pressed="false">Geçmiş</button>
    </div>
    <input type="search" class="form-control form-control-sm" id="guardSearch" placeholder="IP ara" aria-label="IP ara">
</div>
<form id="guardAccess" autocomplete="off">
    <fieldset disabled class="guard-access">
        <label>IP adresi<input class="form-control" name="ip" placeholder="IPv4 veya IPv6" required maxlength="45" spellcheck="false" autocapitalize="off"></label>
        <label id="guardDuration">Engel süresi<select class="form-select" name="duration"><option value="15">15 dakika</option><option value="60">1 saat</option><option value="1440">1 gün</option><option value="10080">7 gün</option><option value="0">Kalıcı</option></select></label>
        <button type="submit" id="guardAdd" class="btn btn-light-primary">Engelle</button>
    </fieldset>
</form>
<div id="guardRows" aria-live="polite"></div>
<div id="guardPager" class="guard-pager mt-3" hidden>
    <button type="button" class="btn btn-sm btn-light" id="guardPrev">Önceki</button>
    <span id="guardPage" class="text-muted"></span>
    <button type="button" class="btn btn-sm btn-light" id="guardNext">Sonraki</button>
</div>
          </div>
        </div>
    </section>
    <section class="tab-pane fade" id="fwWeb" role="tabpanel" aria-labelledby="fwWebTab">
        <div class="card shadow-sm">
          <div class="card-body fw-box">
            <div class="fw-line"><h4>İstek filtreleri</h4>
                <div class="fw-pair fw-connection"><span id="wafMode"></span>
                    <button type="button" data-waf-save-settings="true" class="btn btn-light-primary fw-action">Kaydet</button>
                </div>
            </div>
            <div class="fw-split">
                <div id="wafProtectionWeb" class="fw-switches">
                    <div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtL7">Ani istek artışını sınırla</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtL7" data-protection="l7_ddos" >
</div>
<div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtRate">Giriş ve kayıt sınırı</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtRate" data-protection="rate_limit" >
</div>
<div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtBot">Tarama araçlarını filtrele</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtBot" data-protection="bot_filter" >
</div>
<div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtCookie">Şüpheli çerezleri filtrele</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtCookie" data-protection="cookie_filter" >
</div>
<div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtManaged">Adres ve sorgu kuralları</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtManaged" data-protection="managed" >
</div>
<div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtXss">XSS filtresi</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtXss"  checked disabled>
</div>
<div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtSqli">SQL enjeksiyonu filtresi</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtSqli"  checked disabled>
</div>
                </div>
                <div class="fw-stack">
                    <h4>Discord bildirimleri</h4>
                    <label>Webhook adresi<input class="form-control" id="wafDiscordWebhook" type="password" autocomplete="new-password" placeholder="https://discord.com/api/webhooks/…"></label>
                    <label>Bildirim aralığı<span class="fw-unit"><input type="number" class="form-control" id="wafDiscordInterval" value="120" min="30" max="3600"><span>sn</span></span></label>
                    <button class="btn btn-light fw-test" type="button" id="wafDiscordTestBtn">Test bildirimi gönder</button>
                </div>
            </div>
        </div>
        </div>
    </section>
    <section class="tab-pane fade" id="fwEdge" role="tabpanel" aria-labelledby="fwEdgeTab">
        <div class="card shadow-sm mb-4">
            <div class="card-header border-0">
                <h3 class="card-title" id="edgeState" role="status">Harici WAF bağlı değil</h3>
                <div class="card-toolbar"><button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#p2Connectwaf" aria-haspopup="dialog"><svg class="fw-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a4.5 4.5 0 0 0 6.5 0l3-3a4.6 4.6 0 0 0-6.5-6.5L11 5.5 M14 11a4.5 4.5 0 0 0-6.5 0l-3 3a4.6 4.6 0 0 0 6.5 6.5l2-2"/></svg> Bağlantı</button></div>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body fw-box fw-split">
                <fieldset id="edgeWeb" class="fw-switches" data-edge-kind="layer7" disabled>
                    <legend class="fs-5 fw-semibold mb-2">Web</legend>
                    <div class="form-check form-switch form-check-custom form-check-solid fw-switch">
                        <label class="form-check-label" for="edgeL7">Layer 7 DDoS</label>
                        <input class="form-check-input" name="enabled" id="edgeL7" type="checkbox" role="switch">
                    </div>
                </fieldset>
                <div>
                    <fieldset id="edgeGame" class="fw-switches" data-edge-kind="game" disabled>
                        <legend class="fs-5 fw-semibold mb-2">Oyun</legend>
                        <div class="form-check form-switch form-check-custom form-check-solid fw-switch">
                            <label class="form-check-label" for="edgeEnable">Game WAF</label>
                            <input class="form-check-input" name="enabled" id="edgeEnable" type="checkbox" role="switch">
                        </div>
                        <div class="form-check form-switch form-check-custom form-check-solid fw-switch">
                            <label class="form-check-label" for="edgeProxy">Gerçek oyuncu IP’sini ilet</label>
                            <input class="form-check-input" name="proxy" id="edgeProxy" type="checkbox" role="switch" aria-description="PROXY desteğini açın ve yalnızca WAF IP’sine izin verin.">
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>
        <div class="fw-game-board mt-4" id="edgeRoutes" hidden>
            <form class="card shadow-sm" id="edgeEditor">
                <div class="card-body fw-box">
                    <fieldset id="edgeFields" class="fw-stack" disabled>
                        <div class="fw-line">
                            <h4>Oyun sunucuları</h4>
                            <button type="button" id="edgeAdd" class="btn btn-sm btn-light-primary">+ Sunucu ekle</button>
                        </div>
                        <div id="edgeNames" class="fw-pair" aria-label="Sunucu seç"></div>
                        <div id="edgeServer" class="fw-stack">
                            <div class="fw-quad">
                                <label>Alt alan adı
                                    <span class="edge-address"><input class="form-control" name="subdomain" maxlength="63" autocomplete="off" placeholder="play" required><span id="edgeDomain"></span></span>
                                </label>
                                <label id="edgeTargetWrap">Oyun sunucusu<select class="form-select" name="target"></select></label>
                            </div>
                            <div>
                                <div class="fw-line mb-2"><label for="edgeMotd1">Sunucu mesajı (MOTD)</label>
                                    <button class="btn btn-sm btn-light" type="button" id="edgeRemoveIcon" hidden>Simgeyi kaldır</button>
                                </div>
                                <div class="waf-motd-preview">
                                    <button type="button" class="waf-motd-icon" id="edgeChooseIcon" title="PNG simgesi seç" aria-label="Sunucu simgesi seç">
                                        <svg width="25" height="25" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="8" cy="9" r="1.5"/><path d="m4 18 5-5 3 3 4-5 5 6"/></svg>
                                        <img alt="" width="64" height="64" hidden>
                                    </button>
                                    <input type="file" accept="image/png" id="edgeFile" hidden>
                                    <div class="waf-motd-lines">
                                        <div class="waf-motd-line-wrap">
                                            <input class="waf-motd-line" name="motd_line1" id="edgeMotd1" maxlength="100" spellcheck="false" autocomplete="off" aria-label="MOTD birinci satır">
                                            <div aria-hidden="true" class="waf-motd-line waf-motd-render"></div>
                                        </div>
                                        <div class="waf-motd-line-wrap">
                                            <input class="waf-motd-line" name="motd_line2" id="edgeMotd2" maxlength="100" spellcheck="false" autocomplete="off" aria-label="MOTD ikinci satır">
                                            <div aria-hidden="true" class="waf-motd-line waf-motd-render"></div>
                                        </div>
                                    </div>
                                </div>
                                <div id="edgeColors" class="fw-pair mt-3" role="group" aria-label="Mesaj renkleri ve biçimleri"></div>
                            </div>
                            <div class="form-check form-switch form-check-custom form-check-solid fw-switch">
                                <label class="form-check-label" for="edgeOverride">Sunucu açıkken de göster</label>
                                <input class="form-check-input" id="edgeOverride" type="checkbox" role="switch" name="override">
                            </div>
                            <label>Çevrimdışı giriş mesajı<textarea class="form-control" rows="2" name="offline_message" maxlength="240" placeholder="Sunucuya bağlanılamadı."></textarea></label>
                        </div>
                        <div class="fw-line">
                            <button class="btn btn-light-danger" type="button" id="edgeRemove">Kaldır</button>
                            <span class="form-text" role="status" id="edgeNotice"></span>
                            <button class="btn btn-light-primary ms-auto" id="edgeSave" type="submit" disabled>Kaydet</button>
                        </div>
                    </fieldset>
                </div>
            </form>
            <div class="fw-stack">
                <div class="card shadow-sm"><div class="card-body fw-box">
                    <div class="fw-line"><h4>Oyun bağlantıları</h4></div>
                    <div id="edgeChart" class="waf-chart-canvas"></div>
                </div></div>
                <div class="card shadow-sm"><div class="card-body fw-box">
                    <div class="fw-line"><h4>DNS kaydı</h4></div>
                    <div class="fw-line mt-4"><strong id="edgeDNS"></strong><button class="btn btn-sm btn-light" type="button" id="edgeCopy">Kopyala</button></div>
                </div></div>
            </div>
        </div>
    </section>
    <section class="tab-pane fade" id="fwBrowser" role="tabpanel" aria-labelledby="fwBrowserTab">
        <div class="card shadow-sm">
          <div class="card-body fw-box">
            <div class="fw-line"><h4>Tarayıcı kontrolü</h4><button type="button" data-waf-save-settings="true" class="btn btn-light-primary fw-action">Kaydet</button></div>
            <div class="fw-split">
                <div class="fw-stack">
                    <div class="fw-switches">
                        <div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafProtJs">Tarayıcı kontrolünü etkinleştir</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafProtJs" data-protection="js_challenge" >
</div>
                        <div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafLoadingEnabled">Özel görünüm</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafLoadingEnabled"  >
</div>
                    </div>
                    <label>Başlık<input class="form-control" id="wafLoadingTitle" type="text"></label>
                    <label>Mesaj<textarea class="form-control" id="wafLoadingMessage" rows="2"></textarea></label>
                    <label>Alt metin<input class="form-control" id="wafLoadingSubtitle" type="text"></label>
                    <div class="fw-pair fw-logo">Logo <div id="wafLogoInput" class="image-input image-input-outline waf-logo-input" style="width:100%;" data-zonely-image-input="true">
    <div class="image-input-wrapper d-flex align-items-center bg-light" id="wafLogoPreview" style="width: 100%; background: none;"></div>
    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change">
        <i data-feather="edit-3"></i>
        <input type="file" id="wafLogoFile" accept="image/*" hidden />
        <input type="hidden" id="wafLoadingLogo" />
    </label>
    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel">
        <i data-feather="x"></i>
    </span>
    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove">
        <i data-feather="trash-2"></i>
    </span>
</div></div>
                    <div class="fw-colors">
                        <label>Arka plan<input class="form-control waf-color" id="wafLoadingBg" type="text" data-coloris></label>
                        <label>Metin<input class="form-control waf-color" id="wafLoadingText" type="text" data-coloris></label>
                        <label>Vurgu<input class="form-control waf-color" id="wafLoadingAccent" type="text" data-coloris></label>
                    </div>
                    <div class="waf-palette-list" id="wafPaletteList"></div>
                    <div class="fw-switches"><div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafLoadingSpinner">Yükleme animasyonu</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafLoadingSpinner"  >
</div></div>
                    <div id="wafCustomHtmlNav"><div class="form-check form-switch form-check-custom form-check-solid fw-switch">
    <label class="form-check-label" for="wafLoadingHtmlEnabled">Özel HTML</label>
    <input type="checkbox" role="switch" class="form-check-input" id="wafLoadingHtmlEnabled"  >
</div></div>
                    <div id="wafLoadingHtmlTab">
                        <label>HTML<textarea class="form-control waf-code" id="wafLoadingHtml" rows="8"></textarea></label>
                    </div>
                </div>
                <div class="fw-stack fw-preview">
                    <div class="fw-line"><h4>Önizleme</h4>
                        <button class="btn btn-sm btn-light" type="button" data-bs-toggle="modal" data-bs-target="#wafPreviewModal" aria-label="Önizlemeyi büyüt"><svg class="fw-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5 M15 4h5v5 M20 15v5h-5 M9 20H4v-5"/></svg> Büyüt</button>
                    </div>
                    <div id="wafLoadingPreview" class="waf-loading-preview">
                        <div id="wafPreviewCenter" class="waf-preview-center">
                            <img id="wafPreviewLogo" class="waf-preview-logo" style="display:none" alt="">
                            <div id="wafPreviewDots" class="waf-preview-dots" aria-hidden="true"><span class="waf-preview-dot"></span><span class="waf-preview-dot"></span><span class="waf-preview-dot"></span></div>
                            <h3 id="wafPreviewTitle" class="waf-preview-title"></h3>
                            <p id="wafPreviewMessage" class="waf-preview-sub"></p>
                            <p id="wafPreviewSubtitle" class="waf-preview-sub"></p>
                        </div>
                        <div id="wafLoadingHint" class="waf-preview-hint">Özel HTML etkin</div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>
    </div>
</div>
<div class="modal fade" id="wafPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-light">[% text:preview %]</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="[% _("Close") %]"></button>
            </div>
            <div class="modal-body">
                <div class="waf-loading-preview waf-loading-preview--modal" id="wafLoadingPreviewModal">
                    <div class="waf-preview-center" id="wafPreviewCenterModal">
                        <img class="waf-preview-logo" id="wafPreviewLogoModal" src="" alt="" style="display:none;">
                        <div class="waf-preview-dots" id="wafPreviewDotsModal" aria-hidden="true">
                            <span class="waf-preview-dot"></span><span class="waf-preview-dot"></span><span class="waf-preview-dot"></span>
                        </div>
                        <h1 class="waf-preview-title" id="wafPreviewTitleModal">[% text:in_progress_secondary %]</h1>
                        <p class="waf-preview-sub" id="wafPreviewMessageModal">[% text:admin_main_waf_message %]</p>
                        <p class="waf-preview-sub" id="wafPreviewSubtitleModal">[% text:operation_only_a_duration %]</p>
                        <div class="waf-preview-meta">
                            <div>[% text:admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_admin_main_waf_message %] <span id="wafPreviewCountryModal" class="waf-preview-mono">[% text:admin_main_waf_message_variant %]</span></div>
                            <div>[% _("Ray ID:") %] <span id="wafPreviewRayModal" class="waf-preview-mono">[% text:admin_main_waf_message_variant %]</span></div>
                        </div>
                    </div>
                    <div class="waf-preview-footer" id="wafPreviewFooterModal">[% text:waf_with %]</div>
                    <div class="waf-muted waf-preview-hint" id="wafLoadingHintModal" style="display:none;">[% text:html_extended %]</div>
                </div>
            </div>
        </div>
    </div>
</div>


[% style "Styles/Pages/main.graphics.php" %]
[% script "Scripts/Pages/main.graphics.php" bundle="runtime" %]
[% script "Scripts/Pages/main.waf.php" bundle="search" %]
<div class="modal fade" id="p2Connectwaf" tabindex="-1" aria-labelledby="p2Titlewaf" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
    <div class="modal-header"><h3 class="modal-title" id="p2Titlewaf">Harici WAF</h3>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button></div>
    <div class="modal-body" data-service-panel="waf">
      <div data-panel-body><div class="d-flex justify-content-center py-4" aria-hidden="true"><span class="spinner-border spinner-border-sm text-muted"></span></div></div>
      <div data-panel-status role="status" hidden></div>
    </div>
  </div></div>
</div>
