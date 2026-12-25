[% server:if_function_exists_get_merged_permissions_selected_get_merged_permis %]

[% style "Styles/Pages/main.cloudflare.php" %]

<div class="d-none" id="cloudflareActionTokenWrap">
    [% server:value_csrf %]
</div>

<div class="zcf-app" id="zonelyCloudflareApp">
    <div class="zcf-shell">
        <main class="zcf-main">
            <div class="zcf-pane-wrap">
                <section class="zcf-pane active" data-zcf-pane-content="overview">
                    <div class="zcf-connect-card card zcf-hidden" id="zcfHeroConnect">
                        <div class="zcf-connect-empty card-body">
                            <h1 class="zcf-connect-title">[% text:linked_insufficient %]</h1>
                            <p class="zcf-connect-text">[% text:here_and %]</p>
                            <div class="zcf-connect-actions">
                                <button type="button" class="btn btn-primary" id="zcfHeroConnectBtn">[% text:with_tertiary %]</button>
                                <button type="button" class="btn btn-light" id="zcfConnectHelpBtn">[% text:admin_main_cloudflare_message %]</button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="zcf-pane" data-zcf-pane-content="domains">
                    <div class="zcf-card mb-3 zcf-domain-list" id="zcfDomainListCard">
                        <div class="zcf-card-title">
                            <h3>[% text:domain_name_not_found %]</h3>
                            <div class="zcf-actions">
                                <button type="button" class="btn btn-sm btn-light-primary" id="zcfFallbackSyncBtn">[% text:users_view_message_additional %]</button>
                            </div>
                        </div>
                        <div class="zcf-empty" id="zcfCurrentDomainEmpty">
                            [% text:only_domain_shows_domain_name_without_or_yet %]
                        </div>
                    </div>

                    <div class="zcf-domain-detail" id="zcfDomainWorkspace">
                        <div class="zcf-backbar">
                            <div class="zcf-backbar-title"><h3 id="zcfDomainPageTitle">-</h3><div class="zcf-muted zcf-hidden" id="zcfDomainPageMeta"></div></div>
                            <div class="zcf-actions">
                                <button type="button" class="btn btn-sm btn-light-primary" id="zcfWorkspaceSyncBtn">[% text:users_view_message_additional %]</button>
                            </div>
                        </div>

                        <ul class="nav nav-tabs mb-0 zcf-domain-tabs" style="border-bottom:0px !important;" id="zcfDomainTabs" role="tablist">
                            <li class="nav-item" role="presentation"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-zcf-domain-tab="summary" role="tab">[% text:general %]</button></li>
                            <li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-zcf-domain-tab="turnstile" role="tab">[% text:admin_main_cloudflare_message_alternate %]</button></li>
                            <li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-zcf-domain-tab="games" role="tab">[% text:game_alternate %]</button></li>
                            <li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-zcf-domain-tab="dns" role="tab">[% text:dns_alternate %]</button></li>
                            <li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-zcf-domain-tab="cache" role="tab">[% text:admin_main_cloudflare_message_secondary %]</button></li>
                            <li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-zcf-domain-tab="security" role="tab">[% text:admin_main_cloudflare_message_tertiary %]</button></li>
                            <li class="nav-item" role="presentation"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-zcf-domain-tab="guard" role="tab">[% text:admin_main_cloudflare_message_additional %]</button></li>
                        </ul>

                        <div class="zcf-domain-panel is-active" data-zcf-domain-panel="summary">
                            <div class="zcf-chart-grid mb-3">
                                <div class="zcf-card"><div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_message_extended %]</h3></div><div class="zcf-chart" id="zcfChartHealth"></div></div>
                                <div class="zcf-card"><div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_user %]</h3></div><div class="zcf-chart" id="zcfChartTraffic"></div></div>
                                <div class="zcf-card"><div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_message_variant %]</h3></div><div class="zcf-chart" id="zcfChartGuard"></div></div>
                            </div>

                            <div class="zcf-analytics-grid" id="zcfAnalyticsGrid"></div>

                            <div class="zcf-card mt-3" id="zcfNameserverCard">
                                <div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_message_other %]</h3></div>
                                <div class="zcf-muted" id="zcfNameserverInfo">-</div>
                            </div>
                        </div>

                        <div class="zcf-domain-panel" data-zcf-domain-panel="turnstile">
                            <div class="zcf-card mb-3" id="zcfTurnstileCard">
                                <div class="zcf-card-title">
                                    <h3>[% text:admin_main_cloudflare_message_alternate %]</h3>
                                </div>
                                <div class="zcf-form-grid">
                                    <div class="span-2">
                                        <label class="form-label" for="zcfTurnstileSiteKey">[% text:admin_main_cloudflare_message_fallback %]</label>
                                        <input type="text" class="form-control" id="zcfTurnstileSiteKey" autocomplete="off" placeholder="[% _("0x4AAAA...") %]">
                                    </div>
                                    <div class="span-2">
                                        <label class="form-label" for="zcfTurnstileSecretKey">[% text:admin_main_cloudflare_admin_main_cloudflare_message %]</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="zcfTurnstileSecretKey" autocomplete="new-password" placeholder="[% text:admin_main_cloudflare_admin_main_cloudflare_message %]">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="form-label" for="zcfTurnstileEnabled">[% text:status %]</label>
                                        <select class="form-select" id="zcfTurnstileEnabled">
                                            <option value="0">[% text:inactive %]</option>
                                            <option value="1">[% text:active %]</option>
                                        </select>
                                    </div>
                                    <div class="d-flex align-items-end">
                                        <button type="button" class="btn btn-light w-100" id="zcfTurnstileOpenBtn">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</button>
                                    </div>
                                    <div class="d-flex align-items-end">
                                        <button type="button" class="btn btn-primary w-100" id="zcfTurnstileSaveBtn">[% text:save %]</button>
                                    </div>
                                    <div class="span-4 zcf-turnstile-check zcf-hidden" id="zcfTurnstileCheck">
                                        <div id="zcfTurnstileWidget"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="zcf-domain-panel" data-zcf-domain-panel="dns">
                            <div class="zcf-card">
                                <div class="zcf-card-title"><h3>[% text:dns_records %]</h3><button type="button" class="btn btn-sm btn-light-primary" id="zcfDnsNewBtn">[% text:record %]</button></div>
                                <div class="zcf-table-wrap">
                                    <table class="table table-row-bordered align-middle zcf-table" id="zcfDnsTable">
                                        <thead><tr><th>[% text:type %]</th><th>[% text:areas_copy_message %]</th><th>[% text:content %]</th><th>[% _("TTL") %]</th><th>[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</th><th class="text-end">[% text:action %]</th></tr></thead>
                                        <tbody id="zcfDnsBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="zcf-domain-panel" data-zcf-domain-panel="cache">
                            <div class="zcf-card mb-3">
                                <div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h3></div>
                                <div class="zcf-form-grid">
                                    <div class="span-2"><label class="form-label">[% text:single_url %]</label><input type="url" class="form-control" id="zcfCacheUrl" placeholder="https://domain.com/dosya.css"></div>
                                    <div class="d-flex align-items-end"><button type="button" class="btn btn-light-warning w-100" id="zcfPurgeUrlBtn">[% text:url_other %]</button></div>
                                    <div class="d-flex align-items-end"><button type="button" class="btn btn-danger w-100" id="zcfPurgeAllBtn">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</button></div>
                                </div>
                            </div>
                            <div class="zcf-card">
                                <div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h3></div>
                                <div class="zcf-form-grid">
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><select class="form-select zcf-setting-control" data-setting="development_mode"><option value="off">[% text:offline %]</option><option value="on">[% text:open_alternate %]</option></select></div>
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><select class="form-select zcf-setting-control" data-setting="cache_level"><option value="basic">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="simplified">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="aggressive">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="bypass">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option></select></div>
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><select class="form-select zcf-setting-control" data-setting="browser_cache_ttl"><option value="0">[% text:server_extended %]</option><option value="3600">1 [% text:hour %]</option><option value="14400">4 [% text:hour %]</option><option value="86400">1 [% text:day_alternate %]</option><option value="31536000">1 [% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option></select></div>
                                </div>
                            </div>
                        </div>

                        <div class="zcf-domain-panel" data-zcf-domain-panel="security">
                            <div class="zcf-attack-card" id="zcfAttackCard">
                                <div>
                                    <div class="zcf-attack-title">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</div>
                                    <div class="zcf-attack-text" id="zcfAttackText">[% text:or_extra_shows_recommended %]</div>
                                </div>
                                <button type="button" class="btn btn-light-danger" id="zcfAttackToggleBtn" data-mode="on">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</button>
                            </div>

                            <div class="zcf-card">
                                <div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h3></div>
                                <div class="zcf-form-grid">
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><select class="form-select zcf-setting-control" data-setting="security_level"><option value="essentially_off">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="low">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="medium">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="high">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="under_attack">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option></select></div>
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><select class="form-select zcf-setting-control" data-setting="browser_check"><option value="off">[% text:offline %]</option><option value="on">[% text:open_alternate %]</option></select></div>
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><select class="form-select zcf-setting-control" data-setting="always_use_https"><option value="off">[% text:offline %]</option><option value="on">[% text:open_alternate %]</option></select></div>
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><select class="form-select zcf-setting-control" data-setting="automatic_https_rewrites"><option value="off">[% text:offline %]</option><option value="on">[% text:open_alternate %]</option></select></div>
                                </div>
                            </div>
                        </div>

                        <div class="zcf-domain-panel" data-zcf-domain-panel="guard">
                            <div class="zcf-card mb-3">
                                <div class="zcf-card-title"><h3>[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h3><span class="badge badge-light" id="zcfGuardModeBadge">[% text:inactive %]</span></div>
                                <div class="btn-group w-100 mb-3" role="group">
                                    <button type="button" class="btn btn-light-primary zcf-guard-mode-btn" data-mode="passive">[% text:inactive %]</button>
                                    <button type="button" class="btn btn-light zcf-guard-mode-btn" data-mode="suggestion">[% text:manually_alternate %]</button>
                                    <button type="button" class="btn btn-light-danger zcf-guard-mode-btn" data-mode="automatic">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</button>
                                </div>
                                <div class="zcf-form-grid">
                                    <div><label class="form-label">[% text:login_alternate %]</label><input type="number" class="form-control" id="zcfGuardFailedLogin" value="8"></div>
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><input type="number" class="form-control" id="zcfGuardForm" value="20"></div>
                                    <div><label class="form-label">[% text:request_secondary %]</label><input type="number" class="form-control" id="zcfGuardApi" value="120"></div>
                                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><input type="number" class="form-control" id="zcfGuardRisk" value="70"></div>
                                    <div class="span-2"><label class="form-label">[% text:ip_list %]</label><textarea class="form-control" id="zcfGuardTrustedIps" rows="3"></textarea></div>
                                    <div class="span-2"><label class="form-label">[% text:ip_list_alternate %]</label><textarea class="form-control" id="zcfGuardNeverIps" rows="3"></textarea></div>
                                </div>
                                <button type="button" class="btn btn-primary mt-3" id="zcfGuardSaveBtn">[% text:save %]</button>
                            </div>
                            <div class="zcf-card">
                                <div class="zcf-card-title"><h3>[% text:ip_list_secondary %]</h3><button type="button" class="btn btn-sm btn-light-danger" id="zcfOpenGuardActionBtn">[% text:manually_secondary %]</button></div>
                                <div class="zcf-table-wrap">
                                    <table class="table table-row-bordered align-middle zcf-table" id="zcfGuardTable">
                                        <thead><tr><th>[% _("IP") %]</th><th>[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</th><th>[% text:reason %]</th><th>[% text:admin_main_ai_insights_message_variant %]</th><th>[% text:duration %]</th><th class="text-end">[% text:action %]</th></tr></thead>
                                        <tbody id="zcfGuardBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="zcf-domain-panel" data-zcf-domain-panel="games">
                            <div class="zcf-game-layout">
                                <div class="zcf-game-list" id="zcfGameList"></div>
                                <div class="zcf-card">
                                    <div class="zcf-card-title"><h3>[% text:game_dns %]</h3><span class="badge badge-light" id="zcfSelectedGameLabel">[% _("Minecraft") %]</span></div>
                                    <div class="zcf-form-grid">
                                        <div><label class="form-label">[% text:sub_domain_name %]</label><input type="text" class="form-control" id="zcfGameHost" value="play"></div>
                                        <div class="span-2"><label class="form-label">[% text:server_ip %]</label><input type="text" class="form-control" id="zcfGameTarget" placeholder="203.0.113.10"></div>
                                        <div><label class="form-label">[% text:port %]</label><input type="number" class="form-control" id="zcfGamePort" value="25565"></div>
                                        <div class="span-4"><button type="button" class="btn btn-primary w-100" id="zcfGameApplyBtn">[% text:dns_record_create %]</button></div>
                                    </div>
                                    <div class="zcf-game-output mt-3" id="zcfGamePreview"><span class="zcf-muted">[% text:server_records %]</span></div>
                                    <div class="zcf-small-note mt-3">[% text:game_waf_with_panel_status_or_api_also %]</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="zcfTokenModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="zcfTokenForm">
            <div class="modal-header"><h5 class="modal-title">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
            <div class="modal-body">
                <label class="form-label" for="zcfTokenInput">[% text:link_code %]</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="zcfTokenInput" autocomplete="new-password" placeholder="[% text:code_extended %]" aria-describedby="zcfTokenInputFeedback">
                    <button class="btn btn-light" type="button" id="zcfToggleTokenBtn">[% text:show_additional %]</button>
                </div>
                <div class="invalid-feedback d-block zcf-hidden" id="zcfTokenInputFeedback">[% text:link_other %]</div>
            </div>
            <div class="modal-footer d-flex justify-content-between"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button><button type="button" class="btn btn-primary" id="zcfConnectTokenBtn">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="zcfConnectHelpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
            <div class="modal-body">
                <div class="zcf-help-steps">
                    <div class="zcf-help-step">
                        <div class="zcf-help-step-title">[% text:with_additional %]</div>
                        <div class="zcf-help-step-text">[% text:panel_login_alternate %]</div>
                    </div>
                    <div class="zcf-help-step">
                        <div class="zcf-help-step-title">[% text:code_variant %]</div>
                        <div class="zcf-help-step-text">[% text:required_ready_creation_complete %]</div>
                    </div>
                    <div class="zcf-help-step">
                        <div class="zcf-help-step-title">[% text:code_other %]</div>
                        <div class="zcf-help-step-text">[% text:link_code_alternate %]</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                <button type="button" class="btn btn-primary" id="zcfHelpStartBtn">[% text:with_tertiary %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="zcfDnsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content" id="zcfDnsForm">
            <div class="modal-header"><h5 class="modal-title" id="zcfDnsFormTitle">[% text:dns_record %]</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
            <div class="modal-body">
                <input type="hidden" id="zcfDnsRecordId">
                <div class="zcf-form-grid">
                    <div>
                        <label class="form-label">[% text:record_alternate %]</label>
                        <select class="form-select" id="zcfDnsType">
                            <option>[% _("A") %]</option>
                            <option>[% _("AAAA") %]</option>
                            <option>[% _("CNAME") %]</option>
                            <option>[% _("MX") %]</option>
                            <option>[% _("TXT") %]</option>
                            <option>[% _("SRV") %]</option>
                            <option>[% _("CAA") %]</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" id="zcfDnsNameLabel">[% text:areas_copy_message %]</label>
                        <input type="text" class="form-control" id="zcfDnsName" placeholder="@">
                    </div>
                    <div class="span-2">
                        <label class="form-label" id="zcfDnsContentLabel">[% text:address_tertiary %]</label>
                        <input type="text" class="form-control" id="zcfDnsContent" placeholder="192.0.2.10">
                    </div>
                    <div>
                        <label class="form-label">[% _("TTL") %]</label>
                        <select class="form-select" id="zcfDnsTtl">
                            <option value="1">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option>
                            <option value="300">5 [% text:minute %]</option>
                            <option value="3600">1 [% text:hour %]</option>
                            <option value="86400">24 [% text:hour %]</option>
                        </select>
                    </div>
                    <div id="zcfDnsPriorityWrap">
                        <label class="form-label" id="zcfDnsPriorityLabel">[% text:hunt_update_message_additional %]</label>
                        <input type="number" class="form-control" id="zcfDnsPriority" value="10">
                    </div>
                    <div id="zcfDnsServiceWrap" class="zcf-dns-extra zcf-hidden">
                        <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                        <input type="text" class="form-control" id="zcfDnsService" value="_minecraft" placeholder="[% _("_minecraft") %]">
                    </div>
                    <div id="zcfDnsProtoWrap" class="zcf-dns-extra zcf-hidden">
                        <label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label>
                        <select class="form-select" id="zcfDnsProto">
                            <option value="_tcp">[% _("TCP") %]</option>
                            <option value="_udp">[% _("UDP") %]</option>
                        </select>
                    </div>
                    <div id="zcfDnsWeightWrap" class="zcf-dns-extra zcf-hidden">
                        <label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label>
                        <input type="number" class="form-control" id="zcfDnsWeight" value="5">
                    </div>
                    <div id="zcfDnsPortWrap" class="zcf-dns-extra zcf-hidden">
                        <label class="form-label">[% text:port %]</label>
                        <input type="number" class="form-control" id="zcfDnsPort" value="25565">
                    </div>
                    <div id="zcfDnsCaaFlagWrap" class="zcf-dns-extra zcf-hidden">
                        <label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label>
                        <input type="number" class="form-control" id="zcfDnsCaaFlag" value="0">
                    </div>
                    <div id="zcfDnsCaaTagWrap" class="zcf-dns-extra zcf-hidden">
                        <label class="form-label">[% text:mysteryboxes_update_message_tertiary %]</label>
                        <select class="form-select" id="zcfDnsCaaTag">
                            <option value="issue">[% _("issue") %]</option>
                            <option value="issuewild">[% _("issuewild") %]</option>
                            <option value="iodef">[% _("iodef") %]</option>
                        </select>
                    </div>
                    <div class="d-flex align-items-end" id="zcfDnsProxyWrap">
                        <label class="form-check form-switch form-check-custom form-check-solid mb-3">
                            <input class="form-check-input" type="checkbox" id="zcfDnsProxied">
                            <span class="form-check-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</span>
                        </label>
                    </div>
                    <div class="span-4 zcf-small-note" id="zcfDnsTypeHelp"></div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button><button type="submit" class="btn btn-primary">[% text:save %]</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="zcfConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title" id="zcfConfirmTitle">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
            <div class="modal-body"><div class="text-muted fs-7" id="zcfConfirmText">-</div></div>
            <div class="modal-footer d-flex justify-content-between"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button><button type="button" class="btn btn-primary" id="zcfConfirmOkBtn">[% text:approve %]</button></div>
        </div>
    </div>
</div>

<div class="modal fade" id="zcfGuardActionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="zcfGuardActionForm">
            <div class="modal-header"><h5 class="modal-title">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
            <div class="modal-body">
                <div class="zcf-form-grid">
                    <div class="span-2"><label class="form-label">[% _("IP") %]</label><input type="text" class="form-control" id="zcfGuardIp" placeholder="198.51.100.15"></div>
                    <div><label class="form-label">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</label><input type="number" class="form-control" id="zcfGuardIpRisk" value="75"></div>
                    <div><label class="form-label">[% text:duration %]</label><select class="form-select" id="zcfGuardActionDuration"><option value="5m">5 [% text:minute %]</option><option value="15m">15 [% text:minute %]</option><option value="1h">1 [% text:hour %]</option><option value="6h">6 [% text:hour %]</option><option value="24h">24 [% text:hour %]</option><option value="manual">[% text:manually %]</option></select></div>
                    <div class="span-2"><label class="form-label">[% text:reason %]</label><input type="text" class="form-control" id="zcfGuardReason" value="[% text:manually_operation %]"></div>
                    <div class="span-2"><label class="form-label">[% text:admin_main_ai_insights_message_variant %]</label><select class="form-select" id="zcfGuardAction"><option value="watch">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="managed_challenge">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="challenge">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="block">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="permanent_block">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option><option value="trusted">[% text:ip_alternate %]</option></select></div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button><button type="submit" class="btn btn-light-danger" id="zcfGuardActionBtn">[% text:apply_alternate %]</button></div>
        </form>
    </div>
</div>

[% script "Scripts/Pages/main.cloudflare.php" bundle="data_table" %]
