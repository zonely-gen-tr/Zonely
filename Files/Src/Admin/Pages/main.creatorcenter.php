[% server:prepare_csrf %]

[% style "Styles/Pages/main.creatorcenter.php" %]

<div class="creator-admin" id="creatorAdmin_[% server:value_creator_ui_uid %]" data-ui-version="26">
    <section class="cc-overview">
    <div class="cc-page-header d-flex flex-wrap align-items-center justify-content-between gap-4 mb-6">
        <div>
            <h1 class="mb-1">[% text:content_other %]</h1>
        </div>
        <div class="d-flex flex-wrap gap-3">
            <button type="button" class="btn btn-light-primary" data-cc-score-open>[% text:admin_main_creatorcenter_message %]</button>
            <button type="button" class="btn btn-primary" data-cc-add-open>[% text:content_add %]</button>
        </div>
    </div>

    <div class="cc-shell">
        <aside class="cc-side">
            <div class="cc-side-grid">
                <div class="cc-stat">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                        <div class="text-muted fw-bold">[% text:pending_secondary %]</div>
                        <i data-feather="clock" class="text-warning"></i>
                    </div>
                    <div class="cc-stat-value" data-count="pending">0</div>
                </div>
            </div>
        </aside>
        <div class="cc-content">
            <ul class="nav nav-tabs mb-3" style="border-bottom:0 !important;" role="tablist">
                <li class="nav-item"><button class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#cc_submissions_[% server:value_creator_ui_uid_additional %]" type="button">[% text:content_alternate %]</button></li>
                <li class="nav-item"><button class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#cc_creators_[% server:value_creator_ui_uid_fallback %]" type="button">[% text:and_additional %]</button></li>
                <li class="nav-item"><button class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#cc_settings_[% server:value_creator_ui_uid_detail %]" type="button">[% text:settings_alternate %]</button></li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="cc_submissions_[% server:value_creator_ui_uid_additional %]">
                    <div class="cc-panel">
                        <div class="cc-panel-head flex-wrap">
                            <div>
                                <h3 class="mb-1">[% text:admin_main_creatorcenter_message_alternate %]</h3>

                            </div>
                            <div class="d-flex flex-wrap gap-3 ms-auto">
                                <select class="form-select form-select-solid w-175px" data-cc-status-filter>
                                    <option value="">[% text:admin_main_creatorcenter_message_secondary %]</option>
                                    <option value="pending">[% text:pending_approval %]</option>
                                    <option value="approved">[% text:published %]</option>
                                    <option value="rejected">[% text:rejected %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="cc-panel-body p-0">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle mb-0" id="ccSubmissionsTable_[% server:value_creator_ui_uid_extended %]" data-cc-submissions-table>
                                    <thead><tr class="text-gray-500 fw-bold fs-7 text-uppercase">
                                            <th class="ps-6">[% text:preview %]</th>
                                            <th>[% text:user %]</th>
                                            <th>[% text:content %]</th>
                                            <th>[% text:status %]</th>
                                            <th>[% text:date %]</th>
                                            <th class="text-end pe-6 cc-actions-col">[% text:actions %]</th>
                                        </tr></thead>
                                    <tbody data-cc-submissions-body></tbody>
                                </table>
                            </div>
                            <div class="cc-empty d-none" data-cc-submissions-empty>[% text:content_not_found %]</div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="cc_creators_[% server:value_creator_ui_uid_fallback %]">
                    <div class="cc-panel">
                        <div class="cc-panel-head">
                            <div><h3 class="mb-1">[% text:content_creators %]</h3></div>
                        </div>
                        <div class="cc-panel-body p-0">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle mb-0" id="ccCreatorsTable_[% server:value_creator_ui_uid_final %]" data-cc-creators-table>
                                    <thead><tr class="text-gray-500 fw-bold fs-7 text-uppercase">
                                            <th class="ps-6">[% text:user %]</th>
                                            <th>[% text:admin_main_creatorcenter_message_tertiary %]</th>
                                            <th>[% text:admin_main_creatorcenter_message_additional %]</th>
                                            <th>[% text:rewards %]</th>
                                            <th class="text-end pe-6 cc-actions-col">[% text:actions %]</th>
                                        </tr></thead>
                                    <tbody data-cc-creators-body></tbody>
                                </table>
                            </div>
                            <div class="cc-empty d-none" data-cc-creators-empty>[% text:yet_user_none %]</div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="cc_settings_[% server:value_creator_ui_uid_detail %]">
                    <form class="cc-panel" data-cc-settings-form>
                        <div class="cc-panel-head"><div><h3 class="mb-1">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</h3></div></div>
                        <div class="cc-panel-body">
                            <div class="cc-switch-row d-flex align-items-center justify-content-between gap-4">
                                <div><div class="fw-bold">[% text:content_fallback %]</div><div class="text-muted fs-7">[% text:content_and_content %]</div></div>
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="enabled" value="1"></div>
                            </div>
                            <div class="cc-switch-row d-flex align-items-center justify-content-between gap-4">
                                <div><div class="fw-bold">[% text:admin_secondary %]</div><div class="text-muted fs-7">[% text:content_and_added %]</div></div>
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="approval_required" value="1"></div>
                            </div>

                            <div class="row g-5 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">[% text:admin_main_creatorcenter_content %]</label>
                                    <input class="form-control form-control-solid" type="number" min="0" max="100000" name="points_per_approved" value="10">
                                    <div class="text-muted fs-8 mt-2">[% text:or_content %]</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">[% text:admin_main_creatorcenter_message_extended %]</label>
                                    <input class="form-control form-control-solid" type="number" min="1" max="1000" name="daily_limit" value="3">
                                </div>
                            </div>

                            <div class="separator my-7"></div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
                                <div>
                                    <h3 class="mb-0">[% text:rewards %]</h3>
                                </div>
                                <button type="button" class="btn btn-light-primary" data-cc-add-reward>[% text:add_secondary %]</button>
                            </div>

                            <div class="cc-reward-builder" data-cc-rewards-list></div>
                            <div class="cc-reward-empty d-none" data-cc-rewards-empty>[% text:yet_not_added %]</div>
                        </div>
                        <div class="card-footer d-flex justify-content-end position-relative" style="z-index:5;">
                            <button type="button" class="btn btn-primary position-relative" style="z-index:6;pointer-events:auto;" data-cc-save-settings>[% text:save %]</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    </section>

    <div class="modal fade cc-add-modal" id="cc_add_content_[% server:value_creator_ui_uid_summary %]" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <form data-cc-add-form>
                    <div class="modal-header">
                        <div>
                            <h3 class="mb-1 fs-4">[% text:content_add %]</h3>

                        </div>
                        <button type="button" class="btn btn-sm btn-icon btn-light cc-modal-close" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><i data-feather="x"></i></button>
                    </div>
                    <div class="modal-body py-7 px-lg-10">
                        <div class="mb-6">
                            <label class="form-label required fw-bold">[% text:user %]</label>
                            <select class="form-select form-select-transparent" name="user_id" data-placeholder="..." data-cc-user-select>
                                <option value=""></option>
                            </select>
                            <div class="form-text">[% text:and_extended %]</div>
                        </div>
                        <div class="mb-6">
                            <label class="form-label required fw-bold">[% text:youtube_or_tiktok_link %]</label>
                            <input type="url" class="form-control form-control-solid" name="url" maxlength="1000" placeholder="https://..." required>
                        </div>
                        <div class="mb-6">
                            <label class="form-label fw-bold">[% text:content_title %]</label>
                            <input type="text" class="form-control form-control-solid" name="title" maxlength="255" placeholder="[% text:automatic_title_used_if_left_blank %]">
                        </div>
                        <div>
                            <label class="form-label fw-bold">[% text:admin_main_creatorcenter_message_variant %]</label>
                            <input type="number" class="form-control form-control-solid" name="points" min="0" max="100000" value="0">
                            <div class="form-text">[% text:content_and_limit %]</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                        <button type="submit" class="btn btn-primary" data-cc-add-submit>[% text:admin_main_creatorcenter_admin_main_creatorcenter_content %]</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade cc-add-modal" id="cc_grant_score_[% server:value_creator_ui_uid_current %]" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-600px">
            <div class="modal-content">
                <form data-cc-score-form>
                    <div class="modal-header">
                        <h3 class="mb-0 fs-4">[% text:admin_main_creatorcenter_message_other %]</h3>
                        <button type="button" class="btn btn-sm btn-icon btn-light cc-modal-close" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><i data-feather="x"></i></button>
                    </div>
                    <div class="modal-body py-7 px-lg-10">
                        <div class="mb-6">
                            <label class="form-label required fw-bold">[% text:user %]</label>
                            <select class="form-select form-select-transparent" name="user_id" data-placeholder="..." data-cc-score-user-select>
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="mb-6">
                            <label class="form-label required fw-bold">[% text:admin_main_creatorcenter_message_fallback %]</label>
                            <input type="number" class="form-control form-control-solid" name="amount" min="1" max="1000000" value="10" required>
                            <div class="form-text">[% text:admin_main_creatorcenter_admin_main_creatorcenter_message %]</div>
                        </div>
                        <div>
                            <label class="form-label fw-bold">[% text:operation_variant %]</label>
                            <input type="text" class="form-control form-control-solid" name="note" maxlength="255" placeholder="[% text:admin_main_creatorcenter_admin_main_creatorcenter_admin_main_creatorcenter_admin_main_creatorcenter_admin_main_creatorcenter_message %]">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                        <button type="submit" class="btn btn-primary" data-cc-score-submit>[% text:admin_main_creatorcenter_add %]</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade cc-preview-modal" id="cc_preview_modal_[% server:value_creator_ui_uid_next %]" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="mb-0 text-truncate pe-4" data-cc-preview-title>[% text:content %]</h3>
                    <button type="button" class="btn btn-sm btn-icon btn-light cc-modal-close" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><i data-feather="x"></i></button>
                </div>
                <div class="modal-body"><div class="cc-preview-shell" data-cc-preview-body></div></div>
                <div class="modal-footer justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3" data-cc-preview-user></div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge badge-light-primary"><span data-cc-preview-like-count>0</span> [% text:admin_main_creatorcenter_admin_main_creatorcenter_admin_main_creatorcenter_message %]</span>
                        <a class="btn btn-light-primary" data-cc-preview-like target="_blank" rel="noopener"><span data-cc-preview-like-text>[% text:on_platform_like %]</span></a>
                        <a class="btn btn-light" data-cc-preview-comment target="_blank" rel="noopener">[% text:leave_comment %]</a>
                        <a class="btn btn-primary" data-cc-preview-open target="_blank" rel="noopener">[% text:admin_main_creatorcenter_admin_main_creatorcenter_admin_main_creatorcenter_admin_main_creatorcenter_message %]</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <select class="d-none" data-cc-product-options-template tabindex="-1" aria-hidden="true">
        [% server:value_creator_product_options_html %]
    </select>
    <form class="d-none" data-cc-csrf>
        [% server:value_csrf %]
    </form>
</div>

[% script "Scripts/Pages/main.creatorcenter.php" bundle="data_table" %]
