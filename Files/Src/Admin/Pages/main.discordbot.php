[% server:prepare_panel_scheme %]

<style>
    #discordBotSettingsPage {
        --discord-accent: #5865f2;
        --discord-accent-soft: color-mix(in srgb, var(--discord-accent) 13%, transparent);
        background: var(--sq-bg-body, #111214);
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        border-radius: 18px;
        overflow: hidden;
    }

    #discordBotSettingsPage .discordbot-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        min-height: 92px;
        padding: 22px 26px;
        background: var(--sq-bg-sidebar, #17181b);
        border-bottom: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
    }

    #discordBotSettingsPage .discordbot-page-heading,
    #discordBotSettingsPage .discordbot-panel-heading {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    #discordBotSettingsPage .discordbot-page-icon,
    #discordBotSettingsPage .discordbot-panel-icon,
    #discordBotSettingsPage .discordbot-help-icon,
    #discordBotSettingsPage .discordbot-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }

    #discordBotSettingsPage .discordbot-page-icon {
        width: 44px;
        height: 44px;
        margin-right: 14px;
        border-radius: 12px;
        color: #fff;
        background: var(--discord-accent);
        box-shadow: 0 8px 24px color-mix(in srgb, var(--discord-accent) 24%, transparent);
    }

    #discordBotSettingsPage .discordbot-page-icon svg { width: 21px; height: 21px; }
    #discordBotSettingsPage .discordbot-page-title { color: var(--sq-text-main, #f5f5f6); font-size: 20px; line-height: 1.25; }
    #discordBotSettingsPage .discordbot-page-subtitle { margin-top: 4px; color: var(--sq-text-muted, #92959d); font-size: 12px; }

    #discordBotSettingsPage .discordbot-page-status {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 0 0 auto;
    }

    #discordBotSettingsPage .discordbot-status-label {
        color: var(--sq-text-muted, #92959d);
        font-size: 12px;
        font-weight: 600;
    }

    #discordBotSettingsPage #selectedGuildBadge {
        display: inline-flex;
        align-items: center;
        min-height: 34px;
        padding: 7px 12px !important;
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        border-radius: 9px;
        color: var(--sq-text-main, #f5f5f6);
        background: var(--sq-bg-soft, #202226);
        font-size: 12px;
    }

    #discordBotSettingsPage > .card-body {
        padding: 22px !important;
        background: var(--sq-bg-body, #111214);
        border-top: 0 !important;
    }

    #discordBotSettingsPage .discordbot-connection-grid {
        display: grid;
        grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    #discordBotSettingsPage .discordbot-panel {
        min-width: 0;
        background: var(--sq-bg-sidebar, #17181b);
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        border-radius: 14px;
        overflow: hidden;
        box-shadow: none;
    }

    #discordBotSettingsPage .discordbot-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        min-height: 66px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
    }

    #discordBotSettingsPage .discordbot-panel-icon {
        width: 34px;
        height: 34px;
        margin-right: 10px;
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        border-radius: 9px;
        color: var(--sq-text-muted, #92959d);
        background: var(--sq-bg-soft, #202226);
    }

    #discordBotSettingsPage .discordbot-panel-icon svg { width: 17px; height: 17px; }
    #discordBotSettingsPage .discordbot-panel-title { margin: 0; color: var(--sq-text-main, #f5f5f6); font-size: 14px; font-weight: 700; }
    #discordBotSettingsPage .discordbot-panel-caption { margin-top: 2px; color: var(--sq-text-muted, #92959d); font-size: 11px; }
    #discordBotSettingsPage .discordbot-panel-body { padding: 17px; }

    #discordBotSettingsPage #discordAddBotBtn {
        min-height: 34px;
        flex-shrink: 0;
        white-space: nowrap;
        padding: 7px 11px;
        border: 1px solid color-mix(in srgb, var(--discord-accent) 52%, transparent);
        border-radius: 9px;
        color: #fff;
        background: var(--discord-accent);
        box-shadow: none;
        font-size: 12px;
    }

    #discordBotSettingsPage #discordAddBotBtn:hover { filter: brightness(1.08); }
    #discordBotSettingsPage #discordAddBotBtn svg { width: 15px; height: 15px; }

    #discordBotSettingsPage .discordbot-field-label {
        display: block;
        margin-bottom: 8px;
        color: var(--sq-text-main, #f5f5f6);
        font-size: 12px;
        font-weight: 650;
    }

    #discordBotSettingsPage .discordbot-token-control {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: stretch;
        gap: 8px;
    }

    #discordBotSettingsPage #guildLinkTokenValue {
        min-width: 0;
        height: 40px;
        padding: 0 12px;
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .1));
        border-radius: 9px;
        color: var(--sq-text-main, #f5f5f6);
        background: var(--sq-input-bg, #1d1f23);
        box-shadow: none;
    }

    #discordBotSettingsPage .discordbot-token-actions { display: flex; gap: 6px; }
    #discordBotSettingsPage .discordbot-token-actions .btn {
        min-width: 70px;
        height: 40px;
        padding: 0 11px;
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        border-radius: 9px;
        box-shadow: none;
        font-size: 12px;
    }

    #discordBotSettingsPage #copyLinkTokenBtn { color: var(--sq-text-main, #f5f5f6); background: var(--sq-bg-soft, #202226); }
    #discordBotSettingsPage #resetLinkBtn { color: #ee6b75; background: color-mix(in srgb, #d7424f 10%, transparent); }
    #discordBotSettingsPage .discordbot-token-actions .btn:disabled { opacity: .48; }

    #discordBotSettingsPage .discordbot-link-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
    }
    #discordBotSettingsPage .discordbot-token-control:not(.d-none) + .discordbot-link-row { margin-top: 10px; }
    #discordBotSettingsPage .discordbot-link-row .btn { font-size: 12px; padding: 6px 10px; border-radius: 8px; }
    #discordBotSettingsPage #resetLinkBtn:not(.discordbot-disconnect) { color: var(--sq-text-main, #f5f5f6); background: var(--sq-bg-soft, #202226); }
    #discordBotSettingsPage .discordbot-token-status {
        flex: 1 1 180px;
        color: var(--sq-text-muted, #92959d);
        font-size: 11px;
        line-height: 1.5;
    }

    #discordBotSettingsPage .discordbot-help-box {
        display: grid;
        grid-template-columns: 34px minmax(0, 1fr);
        gap: 11px;
        margin-top: 15px;
        padding: 12px;
        border: 1px solid color-mix(in srgb, var(--discord-accent) 26%, var(--sq-border, rgba(255, 255, 255, .08)));
        border-radius: 10px;
        background: var(--discord-accent-soft);
    }

    #discordBotSettingsPage .discordbot-help-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        color: var(--discord-accent);
        background: color-mix(in srgb, var(--discord-accent) 14%, var(--sq-bg-sidebar, #17181b));
    }

    #discordBotSettingsPage .discordbot-help-icon svg { width: 16px; height: 16px; }
    #discordBotSettingsPage .discordbot-help-title { color: var(--sq-text-main, #f5f5f6); font-size: 12px; font-weight: 700; }
    #discordBotSettingsPage .discordbot-help-text { margin-top: 2px; color: var(--sq-text-muted, #92959d); font-size: 11px; line-height: 1.5; }

    #discordBotSettingsPage #discordGuildList { margin: -5px; }
    #discordBotSettingsPage #discordGuildList > * { padding: 5px; }
    #discordBotSettingsPage #discordGuildList [data-guild-card] {
        height: 100%;
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08)) !important;
        border-radius: 10px;
        background: var(--sq-bg-soft, #202226);
        box-shadow: none;
        transition: border-color .18s ease, background-color .18s ease, transform .18s ease;
    }

    #discordBotSettingsPage #discordGuildList [data-guild-card]:hover {
        border-color: color-mix(in srgb, var(--discord-accent) 42%, var(--sq-border, rgba(255, 255, 255, .08))) !important;
        transform: translateY(-1px);
    }

    #discordBotSettingsPage #discordGuildList [data-guild-card].border-primary {
        border-color: var(--discord-accent) !important;
        background: color-mix(in srgb, var(--discord-accent) 8%, var(--sq-bg-soft, #202226));
    }

    #discordBotSettingsPage #discordGuildList [data-guild-card] .card-body { padding: 13px !important; }

    #discordBotSettingsPage .discordbot-empty-state {
        min-height: 124px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 18px;
        border: 1px dashed var(--sq-border, rgba(255, 255, 255, .12));
        border-radius: 10px;
        color: var(--sq-text-muted, #92959d);
        background: color-mix(in srgb, var(--sq-bg-soft, #202226) 58%, transparent);
        text-align: center;
        font-size: 12px;
        line-height: 1.55;
    }

    #discordBotSettingsPage .discordbot-empty-state.d-none { display: none !important; }
    #discordBotSettingsPage .discordbot-empty-icon {
        width: 38px;
        height: 38px;
        margin-bottom: 9px;
        border-radius: 10px;
        color: var(--sq-text-muted, #92959d);
        background: var(--sq-bg-soft, #202226);
    }

    #discordBotSettingsPage .discordbot-empty-icon svg { width: 18px; height: 18px; }

    #discordBotSettingsPage #botSettingsForm > .card {
        margin-bottom: 16px !important;
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        border-radius: 14px;
        background: var(--sq-bg-sidebar, #17181b);
        box-shadow: none;
        overflow: hidden;
    }

    #discordBotSettingsPage #botSettingsForm > .card > .card-header {
        min-height: 58px;
        padding: 0 17px;
        border-bottom: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        background: transparent;
    }

    #discordBotSettingsPage #botSettingsForm > .card > .card-body { padding: 17px !important; }
    #discordBotSettingsPage #botSettingsForm .card .card {
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .08));
        border-radius: 10px;
        background: var(--sq-bg-soft, #202226);
        box-shadow: none;
    }

    #discordBotSettingsPage #botSettingsForm :is(.form-control, .form-select) {
        border: 1px solid var(--sq-border, rgba(255, 255, 255, .1));
        color: var(--sq-text-main, #f5f5f6);
        background-color: var(--sq-input-bg, #1d1f23);
        box-shadow: none;
    }

    #discordBotSettingsPage #botSettingsForm :is(.form-control, .form-select):focus {
        border-color: color-mix(in srgb, var(--discord-accent) 62%, var(--sq-border, rgba(255, 255, 255, .1)));
    }

    #discordBotSettingsPage #botSettingsForm label,
    #discordBotSettingsPage #botSettingsForm .fw-bold,
    #discordBotSettingsPage #botSettingsForm :is(h3, h4, h5, h6) { color: var(--sq-text-main, #f5f5f6) !important; }
    #discordBotSettingsPage #botSettingsForm :is(.text-muted, .text-gray-500, .text-gray-600, .text-gray-700, .text-gray-800) { color: var(--sq-text-muted, #92959d) !important; }

    #discordBotSettingsPage .discordbot-token-status,
    #discordBotSettingsPage .discordbot-panel-caption,
    #discordBotSettingsPage .discordbot-help-text { font-size: 12px; line-height: 1.5; }
    #discordBotSettingsPage .discordbot-panel-head { flex-wrap: wrap; }
    #discordBotSettingsPage .discordbot-panel-heading { flex: 1 1 190px; }
    #discordBotSettingsPage .discordbot-connection-grid:has(+ #botSettingsForm.d-none) { margin-bottom: 0; }
    #discordBotSettingsPage #discordGuildList [data-guild-card] { overflow-wrap: anywhere; }
    @media (max-width: 991.98px) {
        #discordBotSettingsPage .discordbot-connection-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 767.98px) {
        #discordBotSettingsPage .discordbot-page-header { align-items: flex-start; padding: 18px; flex-direction: column; }
        #discordBotSettingsPage .discordbot-page-status { width: 100%; justify-content: space-between; }
        #discordBotSettingsPage > .card-body { padding: 14px !important; }
        #discordBotSettingsPage .discordbot-token-control { grid-template-columns: 1fr; }
        #discordBotSettingsPage .discordbot-token-actions .btn { flex: 1; }
    }
</style>

<div class="card show mb-5 mb-xl-10 discordbot-settings-page" id="discordBotSettingsPage">
    <div class="discordbot-page-header">
        <div class="discordbot-page-heading">
            <div class="discordbot-page-icon">
                <i data-feather="message-circle"></i>
            </div>
            <div>
                <h3 class="discordbot-page-title fw-bold m-0">[% _("Discord botu") %]</h3>
            </div>
        </div>

        <div class="discordbot-page-status flex-wrap">

            <span class="badge badge-light-secondary fw-bold px-4 py-3" id="selectedGuildBadge">[% _("Bağlı değil") %]</span>
        </div>
    </div>

    <div class="card-body">
        <div class="discordbot-connection-grid">
            <section class="discordbot-panel discordbot-token-panel">
                <div class="discordbot-panel-head">
                    <div class="discordbot-panel-heading">
                        <div class="discordbot-panel-icon"><i data-feather="link-2"></i></div>
                        <div>
                            <h4 class="discordbot-panel-title">[% _("Sunucuyu bağla") %]</h4>
                            <div class="discordbot-panel-caption">[% _("Zonely botunu Discord sunucunuza ekleyin.") %]</div>
                        </div>
                    </div>

                    <a
                        href="https://discord.com/oauth2/authorize?client_id=1444836178871193654&amp;scope=bot&amp;permissions=2147483656"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-sm d-inline-flex align-items-center gap-2"
                        id="discordAddBotBtn"
                        >
                        <i data-feather="external-link"></i>
                        <span>[% _("Botu ekle") %]</span>
                    </a>
                </div>

                <div class="discordbot-panel-body">
                    <label class="discordbot-field-label d-none" for="guildLinkTokenValue">[% _("Eşleştirme kodu") %]</label>

                    <div class="discordbot-token-control d-none">
                        <input
                            type="password"
                            class="form-control"
                            id="guildLinkTokenValue"
                            value=""
                            readonly
                            autocomplete="off"
                            >

                        <div class="discordbot-token-actions">
                            <button type="button" class="btn" id="copyLinkTokenBtn" disabled>[% _("Kopyala") %]</button>

                        </div>
                    </div>

                    <div class="discordbot-link-row">
                        <span class="discordbot-token-status" id="guildLinkStatusText" role="status"></span>
                        <button type="button" class="btn btn-sm btn-light d-none" id="retryLinkBtn">[% _("Tekrar dene") %]</button>
                        <button type="button" class="btn btn-sm d-none" id="resetLinkBtn" disabled>[% _("Yeni kod al") %]</button>
                    </div>

                    <div class="discordbot-help-box">
                        <div class="discordbot-help-icon"><i data-feather="info"></i></div>
                        <div>
                            <div class="discordbot-help-title">[% _("Nasıl bağlanır?") %]</div>
                            <div class="discordbot-help-text">[% text:copy_and_discord_authorized %]</div>
                        </div>
                    </div>

                    <div class="d-none" id="selectedGuildLabel"></div>
                </div>
            </section>

            <section class="discordbot-panel discordbot-server-panel">
                <div class="discordbot-panel-head">
                    <div class="discordbot-panel-heading">
                        <div class="discordbot-panel-icon"><i data-feather="server"></i></div>
                        <div>
                            <h4 class="discordbot-panel-title">[% _("Sunucularım") %]</h4>
                            <div class="discordbot-panel-caption">[% _("Ayarlarını düzenlemek istediğiniz sunucuyu seçin.") %]</div>
                        </div>
                    </div>
                </div>

                <div class="discordbot-panel-body">
                    <div class="row g-0" id="discordGuildList"></div>

                    <div class="discordbot-empty-state d-none" id="discordEmptyState">
                        <div class="discordbot-empty-icon"><i data-feather="inbox"></i></div>
                        <span>[% _("Henüz bağlı bir sunucunuz yok.") %]</span>
                    </div>
                </div>
            </section>
        </div>

        <form id="botSettingsForm" class="form d-none">
            <input type="hidden" name="guild_id" id="selectedGuildInput">

            <div class="card show mb-8">
                <div class="card-header">
                    <div class="card-title">
                        <h4 class="fw-bold m-0">[% text:general_settings %]</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-6">
                        <div class="col-lg-6">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Komut ön eki") %]</label>
                            <input type="text" class="form-control form-control-solid" name="prefix" placeholder="[% _("Örnek z!") %]">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Dil") %]</label>
                            <select class="form-select form-select-solid" name="lang">
                                <option value="en">[% _("English") %]</option>
                                <option value="tr">[% text:admin_main_discordbot_message_tertiary %]</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Üye giriş kanalı") %]</label>
                            <input type="text" class="form-control form-control-solid" name="join_log_id" placeholder="[% _("Kanal kimliği") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Moderasyon kayıt kanalı") %]</label>
                            <input type="text" class="form-control form-control-solid" name="mod_log_id" placeholder="[% _("Kanal kimliği") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Destek kayıt kanalı") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_log_id" placeholder="[% _("Kanal kimliği") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Destek ekibi rolü") %]</label>
                            <input type="text" class="form-control form-control-solid" name="support_role_id" placeholder="[% _("Rol kimliği") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Yeni üye rolü") %]</label>
                            <input type="text" class="form-control form-control-solid" name="autorole_id" placeholder="[% _("Rol kimliği") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Otomatik etiket") %]</label>
                            <input type="text" class="form-control form-control-solid" name="autotag" placeholder="[% _("Örnek Zonely") %]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card show mb-8">
                <div class="card-header">
                    <div class="card-title">
                        <h4 class="fw-bold m-0">[% text:admin_main_discordbot_message_additional %]</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-5">
                        <div class="col-md-4">
                            <div class="card show">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="fw-bold text-gray-800">[% _("Moderasyon") %]</div>
                                        <div class="text-muted fs-8">[% _("Yasaklama, susturma ve işlem kayıtları.") %]</div>
                                    </div>

                                    <div class="form-check form-switch form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" id="enable_moderation" name="enable_moderation" checked>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card show">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="fw-bold text-gray-800">[% text:support_system %]</div>
                                        <div class="text-muted fs-8">[% _("Destek taleplerini yönetin.") %]</div>
                                    </div>

                                    <div class="form-check form-switch form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" id="enable_ticket" name="enable_ticket" checked>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card show">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="fw-bold text-gray-800">[% _("Oyunlar") %]</div>
                                        <div class="text-muted fs-8">[% text:admin_main_discordbot_message_variant %]</div>
                                    </div>

                                    <div class="form-check form-switch form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" id="enable_games" name="enable_games" checked>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card show">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="fw-bold text-gray-800">[% _("Seviye sistemi") %]</div>
                                        <div class="text-muted fs-8">[% _("XP ve seviye takibi.") %]</div>
                                    </div>

                                    <div class="form-check form-switch form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" id="enable_levels" name="enable_levels" checked>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card show">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="fw-bold text-gray-800">[% _("Radyo") %]</div>
                                        <div class="text-muted fs-8">[% text:admin_main_discordbot_message_other %]</div>
                                    </div>

                                    <div class="form-check form-switch form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" id="enable_radio" name="enable_radio" checked>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card show mb-8">
                <div class="card-header">
                    <div class="card-title">
                        <h4 class="fw-bold m-0">[% _("Radyo ayarları") %]</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-6">
                        <div class="col-md-6">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Yayın adresi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="radio_url" placeholder="https://...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Radyo kanalı") %]</label>
                            <input type="text" class="form-control form-control-solid" name="radio_channel_id" placeholder="[% _("Kanal kimliği") %]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card show mb-8">
                <div class="card-header">
                    <div class="card-title">
                        <h4 class="fw-bold m-0">[% _("Destek talepleri") %]</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-6">
                        <div class="col-md-6">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Destek kategorisi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_category_id" placeholder="[% _("Kategori kimliği") %]">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Otomatik kapatma süresi") %]</label>
                            <input type="number" class="form-control form-control-solid" name="ticket_auto_close_min" placeholder="[% _("Dakika") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Devralma düğmesi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_button_claim" placeholder="[% _("Devral") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Kapatma düğmesi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_button_close" placeholder="[% _("Kapat") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Yönlendirme düğmesi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_button_route" placeholder="[% text:admin_main_discordbot_message_secondary %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Yasaklama düğmesi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_button_ban" placeholder="[% _("Yasakla") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Ekleme düğmesi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_button_add" placeholder="[% _("Ekle") %]">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fs-6 fw-bold text-gray-700 mb-2">[% _("Silme düğmesi") %]</label>
                            <input type="text" class="form-control form-control-solid" name="ticket_button_remove" placeholder="[% _("Sil") %]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end pt-3">
                <button type="submit" class="btn btn-primary" id="saveSettingsBtn" disabled>
                    <span class="indicator-label">[% _("Ayarları kaydet") %]</span>
                    <span class="indicator-progress">
                        [% _("Kaydediliyor...") %]
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

[% script "Scripts/Pages/main.discordbot.php" bundle="search" %]
