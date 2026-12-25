[% server:prepare_csrf %]

[% style "Styles/Pages/main.mail.php" %]

<div class="d-none" id="googleMailActionTokenWrap">
    [% server:value_csrf %]
</div>
<div class="d-none" id="mailSettingsActionTokenWrap">
    [% server:value_csrf_primary %]
</div>

<div class="google-mail-app card shadow-sm" id="googleMailApp">
    <div class="card-body p-0">
        <div id="googleMailLoading" class="h-100 d-flex align-items-center justify-content-center text-muted">
            <span class="spinner-border spinner-border-sm me-2"></span>[% text:google_email %]...
        </div>

        <div id="googleMailDisconnected" class="gm-empty-state m-8 p-8 text-center d-none">
            <h4 class="mb-2">[% text:email_linked_insufficient %]</h4>
            <p class="text-muted mb-5">[% text:google_or_a %]</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <button type="button" class="btn btn-primary" id="googleMailEmptyConnectBtn">[% text:google_with_alternate %]</button>
                <button type="button" class="btn btn-light-primary" id="googleMailEmptySettingsBtn">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</button>
            </div>
        </div>

        <div id="googleMailStandaloneTemplates" class="d-none"></div>
        <div id="googleMailConnected" class="d-none h-100">
            <div class="gm-layout">
                <aside class="gm-sidebar" aria-labelledby="gm-sidebar-title">
                    <h2 class="gm-sidebar-title" id="gm-sidebar-title">[% _("Mail") %]</h2>
                    <ul class="nav gm-nav" role="tablist" aria-labelledby="gm-sidebar-title">
                        <li class="nav-item">
                            <button type="button" class="nav-link gm-nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#googleMailInboxPane">
                                <i data-feather="inbox" aria-hidden="true"></i><span>[% text:inbox %]</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link gm-nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#googleMailSentPane">
                                <i data-feather="send" aria-hidden="true"></i><span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link gm-nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#googleMailComposePane">
                                <i data-feather="edit-3" aria-hidden="true"></i><span>[% text:email_write %]</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link gm-nav-link btn btn-active-light btn-color-muted" id="googleMailBulkOpenNavBtn">
                                <i data-feather="users" aria-hidden="true"></i><span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link gm-nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#googleMailTemplatesPane">
                                <i data-feather="file-text" aria-hidden="true"></i><span>[% _("Mail Şablonları") %]</span>
                            </button>
                        </li>
                        <li class="nav-item" data-panel-mail-settings hidden>
                            <button type="button" class="nav-link gm-nav-link btn btn-active-light btn-color-muted googleMailSettingsTrigger">
                                <i data-feather="settings" aria-hidden="true"></i><span>[% _("Mail Ayarları") %]</span>
                            </button>
                        </li>
                    </ul>
                </aside>

                <section class="gm-main">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="googleMailInboxPane">
                            <div class="gm-pane">
                                <div class="gm-pane-header card-header">
                                    <h4 class="gm-pane-title">[% text:inbox %]</h4>
                                    <div class="gm-toolbar">
                                        <div class="gm-toolbar-left">
                                            <input type="text" class="form-control form-control-sm form-control-solid gm-toolbar-search" id="googleMailInboxSearch" placeholder="[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]">
                                        </div>
                                        <div class="gm-toolbar-right">
                                            <button type="button" class="btn btn-sm btn-light-primary gm-toolbar-btn" id="googleMailInboxRefreshBtn">
                                                <span>[% text:users_view_message_additional %]</span>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-light-secondary gm-toolbar-btn googleMailSettingsTrigger" id="googleMailSettingsBtn">
                                                <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="gm-table-wrap table-responsive">
                                    <table class="table table-row-bordered align-middle mb-0 gm-mail-table" id="googleMailInboxTable">
                                        <thead>
                                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                <th style="width:42px;">
                                                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                                                        <input type="checkbox" class="form-check-input" id="googleMailInboxSelectAll">
                                                    </div>
                                                </th>
                                                <th class="min-w-220px" style="width:220px;">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</th>
                                                <th class="min-w-720px">[% text:topic_content %]</th>
                                                <th class="min-w-120px" style="width:120px;">[% text:actions %]</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fw-bold text-gray-600 align-middle" id="googleMailInboxBody">
                                            <tr><td colspan="4" class="text-center text-muted py-8">[% text:loading_secondary %]...</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="googleMailSentPane">
                            <div class="gm-pane">
                                <div class="gm-pane-header card-header">
                                    <h4 class="gm-pane-title">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</h4>
                                    <div class="gm-toolbar">
                                        <div class="gm-toolbar-left">
                                            <input type="text" class="form-control form-control-sm form-control-solid gm-toolbar-search" id="googleMailSentSearch" placeholder="[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]">
                                        </div>
                                        <div class="gm-toolbar-right">
                                            <button type="button" class="btn btn-sm btn-light-primary gm-toolbar-btn" id="googleMailSentRefreshBtn">
                                                <span>[% text:users_view_message_additional %]</span>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-light-secondary gm-toolbar-btn googleMailSettingsTrigger" id="googleMailSentSettingsBtn">
                                                <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="gm-table-wrap table-responsive">
                                    <table class="table table-row-bordered align-middle mb-0 gm-mail-table" id="googleMailSentTable">
                                        <thead>
                                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                <th style="width:42px;">
                                                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                                                        <input type="checkbox" class="form-check-input" id="googleMailSentSelectAll">
                                                    </div>
                                                </th>
                                                <th class="min-w-220px" style="width:220px;">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</th>
                                                <th class="min-w-720px">[% text:topic_content %]</th>
                                                <th class="min-w-120px" style="width:120px;">[% text:actions %]</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fw-bold text-gray-600 align-middle" id="googleMailSentBody">
                                            <tr><td colspan="4" class="text-center text-muted py-8">[% text:yet_alternate %]</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="googleMailTemplatesPane">
                            <div class="gm-pane">
                                <div class="gm-pane-header card-header">
                                    <h4 class="gm-pane-title">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</h4>
                                </div>
                                <p class="gm-template-description">[% _("Hesap, mağaza ve destek e-postalarının içeriğini düzenleyin.") %]</p>
                                <form id="googleMailTemplatesForm" class="gm-template-panel" action="" method="post" enctype="multipart/form-data">
                                    <ul class="nav nav-tabs nav-pills gm-template-tabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button type="button" class="nav-link active btn btn-active-light" data-bs-toggle="tab" data-bs-target="#googleMailTemplatePasswordPane" role="tab">
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-5 fw-bold">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                                                    <span class="fs-7 text-start text-muted">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</span>
                                                </span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button type="button" class="nav-link btn btn-active-light" data-bs-toggle="tab" data-bs-target="#googleMailTemplateTfaPane" role="tab">
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-5 fw-bold">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                                                    <span class="fs-7 text-start text-muted">[% text:qr_email %]</span>
                                                </span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button type="button" class="nav-link btn btn-active-light" data-bs-toggle="tab" data-bs-target="#googleMailTemplateVerifyPane" role="tab">
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-5 fw-bold">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</span>
                                                    <span class="fs-7 text-start text-muted">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</span>
                                                </span>
                                            </button>
                                        </li>
                                        [% server:render_transaction_mail_tabs %]
                                    </ul>

                                    <div class="tab-content gm-template-editor" id="googleMailTemplatesTabContent">
                                        <div class="tab-pane fade show active" id="googleMailTemplatePasswordPane" role="tabpanel">
                                            <label class="form-label fw-bolder">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</label>
                                            <textarea id="textareapasswdtemplate" class="form-control form-control-solid" data-toggle="textEditor" name="passwdtemplate" placeholder="[% text:for_tertiary %]">
                                                [% server:value_get_settings %]
                                            </textarea>
                                            <div class="gm-template-tokens text-muted fs-7">
                                                <small><strong>[% text:user %] [% text:name_placeholder %]:</strong> %username%</small>
                                                <small><strong>[% text:admin_main_email_admin_main_email_link %]:</strong> %url%</small>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="googleMailTemplateTfaPane" role="tabpanel">
                                            <label class="form-label fw-bolder">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</label>
                                            <textarea id="textareatfatemplate" class="form-control form-control-solid" data-toggle="textEditor" name="tfatemplate" placeholder="[% text:for_additional %]">
                                                [% server:value_get_settings_primary %]
                                            </textarea>
                                            <div class="gm-template-tokens text-muted fs-7">
                                                <small><strong>[% text:user %] [% text:name_placeholder %]:</strong> %username%</small>
                                                <small><strong>[% text:admin_main_email_admin_main_email_admin_main_email_link %]:</strong> %url%</small>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="googleMailTemplateVerifyPane" role="tabpanel">
                                            <label class="form-label fw-bolder">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</label>
                                            <textarea id="textareaverifytemplate" class="form-control form-control-solid" data-toggle="textEditor" name="verifytemplate" placeholder="[% text:email_for %]">
                                                [% server:value_get_settings_secondary %]
                                            </textarea>
                                            <div class="gm-template-tokens text-muted fs-7">
                                                <small><strong>[% text:user %] [% text:name_placeholder %]:</strong> %username%</small>
                                                <small><strong>[% text:email_link %]:</strong> %url%</small>
                                            </div>
                                        </div>
                                        [% server:render_transaction_mail_templates %]
                                    </div>

                                    [% server:value_csrf_secondary %]
                                    <div class="gm-template-save-footer">
                                        <button type="submit" class="btn btn-primary" id="googleMailTemplatesSaveBtn" name="updateSettings">[% text:save_additional %]</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="googleMailComposePane">
                            <div class="gm-pane">
                                <div class="gm-pane-header card-header">
                                    <h4 class="gm-pane-title">[% text:email_write %]</h4>
                                </div>
                                <form id="googleMailComposeForm" class="row g-5 gm-compose-panel">
                                    <div class="col-lg-7">
                                        <label class="form-label">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="googleMailComposeTo" name="to" placeholder="[% _("ornek@gmail.com, ikinci@gmail.com") %]" required>
                                            <button type="button" class="btn btn-light-primary" id="googleMailAddUserRecipientBtn">[% text:admin_main_email_add %]</button>
                                        </div>
                                        <div class="form-text">[% text:maximum_address_for_or %]</div>
                                    </div>
                                    <div class="col-lg-5">
                                        <label class="form-label">[% text:topic %]</label>
                                        <input type="text" class="form-control" id="googleMailComposeSubject" name="subject" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">[% text:message %]</label>
                                        <textarea class="form-control gm-froala-editor" id="googleMailComposeMessage" name="message" rows="14" data-gm-editor="compose" required></textarea>
                                    </div>
                                    <div class="col-12 gm-compose-actions">
                                        <button type="button" class="btn btn-light-primary" id="googleMailOpenBulkBtn">[% text:email_send %]</button>
                                        <button type="submit" class="btn btn-primary" id="googleMailSendBtn">[% text:send %]</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<div class="gm-bulk-bar d-none" id="googleMailBulkBar">
    <span class="gm-bulk-label" id="googleMailBulkCount">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</span>
    <button type="button" class="btn btn-sm btn-light-warning" id="googleMailInboxArchiveSelectedBtn">
        <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
        <span id="googleMailInboxArchiveCount"></span>
    </button>
    <button type="button" class="btn btn-sm btn-light-danger" id="googleMailInboxDeleteSelectedBtn">
        <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
        <span id="googleMailInboxDeleteCount"></span>
    </button>
    <button type="button" class="btn btn-sm btn-light-danger d-none" id="googleMailSentDeleteSelectedBtn">
        <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
        <span id="googleMailSentDeleteCount"></span>
    </button>
    <button type="button" class="btn btn-sm btn-light" id="googleMailClearSelectionBtn">
        <span>[% text:product_copy_message_alternate %]</span>
    </button>
</div>

<div class="modal fade" id="googleMailConnectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:google_email_alternate %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-5">[% text:incoming_and_email_for_google %]</p>
                <button type="button" class="btn btn-primary w-100" id="googleMailConnectBtn">[% text:google_with_secondary %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="googleMailUserRecipientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:email_add %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <label class="form-label fw-semibold">[% text:user_search_alternate %]</label>
                <select id="googleMailUserRecipientSelect" class="form-select"></select>
                <div class="small text-muted mt-2">[% text:max_selected_address %]</div>
                <div class="gm-user-mail-preview alert alert-light mt-4 mb-0" id="googleMailUserRecipientPreview">[% text:user_not_selected %]</div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                <button type="button" class="btn btn-primary" id="googleMailAddSelectedUserEmailBtn" disabled>[% text:admin_main_email_admin_main_email_add %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="googleMailBulkModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <form id="googleMailBulkForm">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">[% text:email_send %]</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light-primary">
                        [% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]
                    </div>
                    <div class="row g-5">
                        <div class="col-12">
                            <label class="form-label" for="googleMailBulkSubject">[% text:topic %]</label>
                            <input type="text" class="form-control" id="googleMailBulkSubject" name="subject" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="googleMailBulkMessage">[% text:message %]</label>
                            <textarea class="form-control form-control-solid" id="googleMailBulkMessage" name="message" rows="12" data-toggle="textEditor"></textarea>
                        </div>
                        <div class="col-12 d-none" id="googleMailBulkProgressWrap">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-bold" id="googleMailBulkProgressText">[% text:main_minigames_icons_ready_alternate %]...</span>
                                <span class="text-muted" id="googleMailBulkProgressStats">0 / 0</span>
                            </div>
                            <div class="progress h-10px">
                                <div class="progress-bar" id="googleMailBulkProgressBar" role="progressbar" style="width:0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                            </div>
                            <div class="row g-3 mt-3">
                                <div class="col-md-4"><div class="alert alert-success py-3 mb-0"><strong id="googleMailBulkSentCount">0</strong> [% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</div></div>
                                <div class="col-md-4"><div class="alert alert-warning py-3 mb-0"><strong id="googleMailBulkSkippedCount">0</strong> [% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</div></div>
                                <div class="col-md-4"><div class="alert alert-danger py-3 mb-0"><strong id="googleMailBulkFailedCount">0</strong> [% text:error_variant %]</div></div>
                            </div>
                            <div class="gm-bulk-progress-log mt-4" id="googleMailBulkLog"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" id="googleMailBulkCloseBtn" data-back-label="[% _("Geri dön") %]">[% text:close %]</button>
                    <button type="submit" class="btn btn-primary" id="googleMailBulkStartBtn">[% text:admin_main_email_message_alternate %]</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="drawer_google_mail_message"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'100%','md':'1200px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_google_mail_message_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y gm-message-drawer">
            <div class="gm-drawer-content">
                <div class="gm-message-summary">
                    <div class="gm-drawer-sender">
                        <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5NiIgaGVpZ2h0PSI5NiIgdmlld0JveD0iMCAwIDY0IDY0Ij48cmVjdCB3aWR0aD0iNjQiIGhlaWdodD0iNjQiIGZpbGw9IiM0MzUzNmQiLz48dGV4dCB4PSIzMiIgeT0iNDEiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZvbnQtZmFtaWx5PSJBcmlhbCxzYW5zLXNlcmlmIiBmb250LXNpemU9IjI1IiBmb250LXdlaWdodD0iNjAwIiBmaWxsPSJ3aGl0ZSI+TTwvdGV4dD48L3N2Zz4=" class="gm-message-avatar" id="googleMailMessageAvatar" alt="">
                        <div class="min-w-0">
                            <div class="fw-bolder text-gray-900 text-truncate" id="googleMailMessageSenderName">-</div>
                            <div class="text-muted fs-7 text-truncate" id="googleMailMessageSenderEmail">-</div>
                        </div>
                    </div>
                    <div class="gm-message-summary-title" id="googleMailMessageSubject">-</div>
                    <div class="text-muted fs-7 gm-message-meta mt-2" id="googleMailMessageMeta">-</div>
                </div>
                <ul class="nav nav-tabs nav-line-tabs mb-5 d-none" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active btn btn-active-light btn-color-muted" id="googleMailPreviewTab" data-bs-toggle="tab" data-bs-target="#googleMailPreviewPane" type="button" role="tab">[% text:view_alternate %]</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn btn-active-light btn-color-muted" id="googleMailSourceTab" data-bs-toggle="tab" data-bs-target="#googleMailSourcePane" type="button" role="tab">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="googleMailPreviewPane" role="tabpanel">
                        <div id="googleMailMessageLoading" class="text-center text-muted py-8">
                            <span class="spinner-border spinner-border-sm me-2"></span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]...
                        </div>
                        <iframe class="gm-message-frame d-none" id="googleMailMessageFrame" referrerpolicy="no-referrer" sandbox="allow-popups allow-popups-to-escape-sandbox"></iframe>
                        <pre class="gm-message-source bg-light rounded p-5 mb-0 d-none" id="googleMailPlainBody"></pre>
                        <div class="mt-5 d-none" id="googleMailImagesWrap">
                            <div class="fw-bold mb-3">[% text:images_alternate %]</div>
                            <div class="gm-message-images" id="googleMailImages"></div>
                        </div>
                        <div class="mt-5 d-none" id="googleMailAttachmentsWrap">
                            <div class="fw-bold mb-3">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</div>
                            <div class="gm-attachment-list" id="googleMailAttachments"></div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="googleMailSourcePane" role="tabpanel">
                        <pre class="gm-message-source bg-light rounded p-5 mb-0" id="googleMailMessageSource">[% text:loading_secondary %]...</pre>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer gm-drawer-footer">
            <div class="gm-message-actions">
                <button type="button" class="btn btn-sm btn-light-warning gm-message-action-btn d-none" id="googleMailMessageArchiveBtn">
                    <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                </button>
                <button type="button" class="btn btn-sm btn-light-info gm-message-action-btn d-none" id="googleMailMessageReadBtn">
                    <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                </button>
                <button type="button" class="btn btn-sm btn-light-info gm-message-action-btn d-none" id="googleMailMessageUnreadBtn">
                    <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                </button>
                <button type="button" class="btn btn-sm btn-light-danger gm-message-action-btn" id="googleMailMessageTrashBtn">
                    <span>[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                </button>
                <button type="button" class="btn btn-sm btn-light-primary gm-message-action-btn" id="googleMailReplyToggleBtn">
                    <span>[% text:answer_write %]</span>
                </button>
            </div>
            <form id="googleMailReplyForm" class="row g-3 gm-reply-panel d-none">
                <div class="col-12">
                    <label class="form-label">[% text:response_address %]</label>
                    <input type="text" class="form-control form-control-sm" id="googleMailReplyTo" readonly>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:answer_alternate %]</label>
                    <textarea class="form-control form-control-sm gm-froala-editor" id="googleMailReplyMessage" name="message" rows="4" data-gm-editor="reply" required></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-sm btn-primary" id="googleMailReplySendBtn">[% text:response_send %]</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="googleMailConfirmActionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 900px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3" id="googleMailConfirmActionTitle">[% text:operation_fallback %]</p>
                            <p class="mt-3 fs-5 mb-0" id="googleMailConfirmActionText">[% text:admin_main_email_operation %]</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="googleMailConfirmActionBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="googleMailDisconnectConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 900px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</p>
                            <p class="mt-3 fs-5 mb-0">[% text:google_email_want_sure_question %]</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="googleMailConfirmDisconnectBtn" class="btn btn-light-danger">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="googleMailSettingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <form id="googleMailSettingsForm" data-back-label="[% _("Geri dön") %]">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_email %]</h5>
                        <div class="text-muted fs-7" id="googleMailSettingsCurrentProvider">-</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-5 mb-6">
                        <div class="col-lg-6">
                            <label class="gm-settings-provider d-flex gap-3">
                                <input class="form-check-input" type="radio" name="provider" value="google" id="googleMailProviderGoogle">
                                <span>
                                    <span class="fw-bolder d-block mb-1">[% text:google_email_secondary %]</span>
                                    <span class="text-muted fs-7" id="googleMailSettingsGoogleSummary">[% text:linked_google_account_with_send %]</span>
                                </span>
                            </label>
                        </div>
                        <div class="col-lg-6">
                            <label class="gm-settings-provider d-flex gap-3">
                                <input class="form-check-input" type="radio" name="provider" value="smtp" id="googleMailProviderSmtp">
                                <span>
                                    <span class="fw-bolder d-block mb-1">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</span>
                                    <span class="text-muted fs-7">[% text:manually_account_with_send %]</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="gm-settings-panel gm-settings-google d-none">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                            <div>
                                <div class="text-muted fs-7 text-uppercase fw-bolder mb-1">[% text:google_account_alternate %]</div>
                                <div class="fw-bolder" id="googleMailSettingsGoogleEmail">-</div>
                                <div class="text-muted fs-7" id="googleMailSettingsGoogleStatus">-</div>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-light-info" id="googleMailSettingsGoogleConnectBtn">[% text:google_with_alternate %]</button>
                                <button type="button" class="btn btn-light-danger" id="googleMailSettingsDisconnectBtn">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</button>
                            </div>
                        </div>
                    </div>

                    <div class="gm-settings-panel gm-settings-smtp d-none">
                        <div class="fw-bolder mb-4">[% text:admin_main_email_admin_main_email_update %]</div>
                        <div class="row g-5">
                            <div class="col-md-6">
                                <label class="form-label">[% text:server_fallback %]</label>
                                <input type="text" class="form-control" name="server" id="googleMailSmtpServer" placeholder="smtp.example.com">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">[% text:port %]</label>
                                <input type="number" class="form-control" name="port" id="googleMailSmtpPort" placeholder="587">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">[% text:admin_main_cloudflare_message_tertiary %]</label>
                                <select class="form-select" name="secure" id="googleMailSmtpSecure">
                                    <option value="0">[% text:none %]</option>
                                    <option value="1">[% _("SSL") %]</option>
                                    <option value="2">[% _("TLS") %]</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</label>
                                <input type="email" class="form-control" name="username" id="googleMailSmtpUsername" placeholder="mail@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">[% text:user_name_tertiary %]</label>
                                <input type="text" class="form-control" name="name" id="googleMailSmtpName" placeholder="mail@example.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</label>
                                <input type="password" class="form-control" name="passwd" id="googleMailSmtpPasswd" autocomplete="new-password">
                                <div class="text-muted fs-7 mt-2" id="googleMailSmtpPassHint"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    <button type="submit" class="btn btn-primary" id="googleMailSettingsSaveBtn">[% text:save %]</button>
                </div>
            </form>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.mail.php" bundle="data_table" %]

[% script "Scripts/Pages/main.mail.php" bundle="runtime" %]

