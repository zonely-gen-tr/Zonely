[% server:prepare_csrf %]
<div class="d-none" id="bettingsDistributeTokenWrap">
    [% server:value_csrf %]
</div>

<div class="card ze-bettings-card">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_main_bettings_message %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_bettings_add_button">[% text:match %] [% text:add %]</button>
                <button id="deleteSelectedBettingsBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedBettingsCount"></span>
                </button>
                <button id="saveBettingsOrderBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="bettingsSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="bettingsTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;"></th>
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllBettingsCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-220px">[% text:match %]</th>
                    <th class="min-w-220px">[% text:and_tertiary %]</th>
                    <th class="min-w-180px">[% text:statistics %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-180px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="bettingsLogsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:records_secondary %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-row-bordered align-middle mb-0">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th>[% text:user %]</th>
                                <th>[% text:action %]</th>
                                <th>[% text:detail %]</th>
                                <th>[% text:date %]</th>
                            </tr>
                        </thead>
                        <tbody id="bettingsLogsBody">
                            <tr><td colspan="4" class="text-center py-8">[% text:registration_not_found %]</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmBettingsDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:sure_question %]</h1>
                                    <div class="fw-bold fs-3">[% text:selected_tertiary %]</div>
                                </div>
                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                    <button type="button" id="confirmBettingsDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmBettingsSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:ordering_tertiary %]</h1>
                                    <div class="fw-bold fs-3">[% text:admin_main_bettings_message_secondary %]</div>
                                </div>
                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                    <button type="button" id="confirmBettingsSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="bettingsCreateForm" action="" method="post">
    <div id="drawer_bettings_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_bettings_add_button"
        data-zonely-drawer-close="#drawer_bettings_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '900px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_bettings_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_bettings_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
                <div class="row g-6">
                    <div class="col-md-12">
                        <label class="form-label">[% text:title_tertiary %]</label>
                        <input type="text" class="form-control" name="name" placeholder="[% text:title_enter_variant %]">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:bettings_update_message %]</label>
                        <input type="text" class="form-control" name="home_team" placeholder="[% text:admin_main_bettings_name %]">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:bettings_update_message_alternate %]</label>
                        <input type="text" class="form-control" name="away_team" placeholder="[% text:admin_main_bettings_name %]">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:bettings_update_message_secondary %]</label>
                        <input type="number" step="0.01" min="1.01" class="form-control" name="odd_home" value="1.75">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:bettings_update_message_tertiary %]</label>
                        <input type="number" step="0.01" min="1.01" class="form-control" name="odd_away" value="1.75">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:minimum %]</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" name="min_bet" value="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:bettings_update_message_additional %]</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" name="max_bet" value="50">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:bettings_update_message_extended %]</label>
                        <input type="datetime-local" class="form-control" name="starts_at">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">[% text:status %]</label>
                        <select class="form-select" name="status">
                            <option value="OPEN">[% text:open_extended %]</option>
                            <option value="IN_PROGRESS">[% text:admin_main_bettings_message_tertiary %]</option>
                            <option value="WAITING_RESULT">[% text:result_alternate %]</option>
                            <option value="FINISHED">[% text:admin_main_bettings_message_additional %]</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">[% text:bettings_update_message_variant %]</label>
                        <select class="form-select" name="winner_side">
                            <option value="">[% text:not_selected_alternate %]</option>
                            <option value="HOME">[% text:bettings_update_message %]</option>
                            <option value="AWAY">[% text:bettings_update_message_alternate %]</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <div class="d-flex gap-3">
                    [% server:value_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="bettings-update-container"></div>

[% script "Scripts/Pages/main.bettings.php" bundle="data_table" %]
