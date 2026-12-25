<div class="developer-page developer-page--account developer-page--afkbot" data-developer-view="profiles.afkbot">
[% server:prepare_mvcfragmentvars_next_mvcfragmentvars_afkaddons_decpaydafkaddons %]
<section class="card card-body afkbot-disabled-page">
                <h1 class="h5">[% text:afk_bot_system_is_currently_disabled %]</h1>
                <p class="mb-0 text-body-secondary">[% text:enable_minecraft_afk_bot_addon_to_use_this_feature %]</p>
            </section>

[% server:prepare_csrf_afklisturl_afkcreateurl_afkdeleteurl_afkcommandurl_afkfixedserver %]


<section class="afkbot-shell zn-afkbot-page developer-afk-console">
                    <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h1 class="h3 mb-0">[% text:afk_my_bots %]</h1>
                        <div class="d-flex flex-wrap gap-2 afkbot-lower-actions">
                            <button type="button" class="btn btn-primary" data-afk-bulk-toggle>
                                <i data-afk-bulk-icon data-feather="play" data-developer-action-icon aria-hidden="true"></i>
                                <span data-afk-bulk-label>[% text:all_start %]</span>
                            </button>
                            <button type="button" class="btn btn-primary" data-afk-create-open>[% text:new_bot_create %]</button>
                        </div>
                    </header>
                    <div class="row g-4" data-afk-layout>
                        <aside class="col-12 col-lg-4 afkbot-bots-col" data-afk-bots-col>
                            <div class="card">
                                <header class="card-header py-3 d-flex justify-content-between align-items-center gap-2">
                                    <h2 class="h5 mb-0">[% text:bots %]</h2>
                                    <span class="badge text-bg-secondary"><span data-afk-stat="used">0</span>/<span data-afk-stat="limit">10</span></span>
                                </header>
                                <div class="list-group list-group-flush" data-afk-list>
                                    <div class="list-group-item text-body-secondary">[% text:loading_bots %]</div>
                                </div>
                            </div>
                        </aside>

<div class="col-12 col-lg-8 afkbot-detail-col" data-afk-detail-col>
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <img class="afkbot-avatar afkbot-avatar-lg" data-afk-detail-avatar alt="">
                                <div class="min-w-0">
                                    <h3 class="card-title fw-bolder mb-1 text-truncate" data-afk-detail-title>[% text:bot_choose %]</h3>
                                    <div class="text-muted fs-7" data-afk-detail-status></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div data-afk-empty class="text-muted py-4 text-center">[% text:no_bot_selected_yet %]</div>
                            <div data-afk-detail style="display:none;">
                                <div class="afkbot-action-strip mb-3" data-afk-toolbar style="display:none;">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                        <ul class="nav nav-tabs afkbot-detail-nav">
                                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#afkTerminalPane" type="button"><i data-developer-icon="terminal" aria-hidden="true"></i><span>[% text:terminal %]</span></button></li>
                                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#afkInventoryPane" type="button"><i data-developer-icon="box-seam" aria-hidden="true"></i><span>[% text:inventory %]</span></button></li>
                                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#afkPasswordPane" type="button"><i data-developer-icon="key" aria-hidden="true"></i><span>[% text:password %]</span></button></li>
                                        </ul>
                                        <div class="d-flex flex-wrap gap-2 ms-auto">
                                            <button class="btn btn-sm btn-success" data-afk-action="start" data-afk-online-hide><i class="fa fa-play me-1"></i>[% text:start_alternate %]</button>
                                            <button class="btn btn-sm btn-warning" data-afk-action="restart" data-afk-running-show><i class="fa fa-sync me-1"></i>[% text:restart_start %]</button>
                                            <button class="btn btn-sm btn-danger" data-afk-action="stop" data-afk-running-show><i class="fa fa-stop me-1"></i>[% text:stop %]</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="afkTerminalPane">
                                        <div class="afkbot-terminal-wrap mb-3">
                                            <button class="btn btn-sm btn-outline-light afkbot-terminal-clean" type="button" data-afk-clear-chat title="[% text:clear_terminal %]">
                                                <i data-developer-icon="trash" aria-hidden="true"></i>
                                            </button>
                                            <div class="afkbot-terminal rounded p-3" tabindex="0" aria-label="[% text:terminal %]" data-empty-message="[% text:registration_not_found %]" data-afk-terminal></div>
                                        </div>
                                        <div class="afkbot-console-bar" data-afk-running-show>
                                            <div class="d-flex flex-column gap-3">
                                                <div class="input-group input-group-sm">
                                                    <input class="form-control" data-afk-chat placeholder="[% text:enter_message_or_command %]">
                                                    <button class="btn btn-primary" type="button" aria-label="[% text:enter_message_or_command %]" data-afk-chat-send><i data-developer-icon="arrow-right-circle" aria-hidden="true"></i></button>
                                                </div>
                                                <div class="afkbot-console-commands">
                                                    <button class="btn btn-light-primary btn-sm" type="button" data-afk-quick="home">[% text:home_alternate %]</button>
                                                    <button class="btn btn-light-primary btn-sm" type="button" data-afk-quick="sethome">[% text:sethome %]</button>
                                                    <button class="btn btn-light-primary btn-sm" type="button" data-afk-quick="spawn">[% text:spawn %]</button>
                                                    <div class="input-group input-group-sm">
                                                        <input class="form-control" data-afk-tpa-target placeholder="[% text:player_name %]">
                                                        <button class="btn btn-light-primary" type="button" data-afk-quick="tpa">[% text:tpa %]</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-lg-end">
                                                <button class="btn btn-primary btn-sm" type="button" data-afk-automation-open>
                                                    <i data-developer-icon="chat-square" aria-hidden="true"></i><span class="ms-2">[% text:automatic_message %]</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="afkInventoryPane">
                                        <div class="afkbot-inventory" data-afk-inventory-grid></div>
                                    </div>
                                    <div class="tab-pane fade" id="afkPasswordPane">
                                        <div class="row justify-content-center">
                                            <div class="col-lg-8">
                                                <label class="form-label">[% text:bot_password %]</label>
                                                <div class="input-group input-group-sm afkbot-copy-field">
                                                    <input class="form-control" data-afk-detail-password readonly>
                                                    <button class="btn btn-primary" type="button" data-afk-copy-password>[% text:copy %]</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

<div class="d-none" data-afk-csrf-holder>[% server:value_csrf %]</div>

[% script "Scripts/Profiles/profiles.afkbot.php" bundle="icons" config="pages_profiles_profiles_afkbot_icons"  %]
</div>
