[% server:run_admin_main_goals %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:latest_records_additional %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_goals_add_button">[% text:target %] [% text:add %]</button>
                <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="sonhedefler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="sonhedefler">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0px !important;"></th>
                    <th style="width:0px !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                        </div>
                    </th>
                    <th>[% text:avatar %]</th>
                    <th class="min-w-50px">[% text:account %]</th>
                    <th>[% text:admin_main_goals_name %]</th>
                    <th>[% text:status %]</th>
                    <th>[% text:admin_main_goals_message %]</th>
                    <th>[% text:end_extended %]</th>
                    <th>[% text:publish_date %]</th>
                    <th class="min-w-100px">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle">
            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                            <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>
<form id="goalsForm" class="ze-admin-form" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_goals_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_goals_add_button" data-zonely-drawer-close="#drawer_goals_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_goals_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_goals_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">
                <div class="ze-admin-field ze-goal-switch-row">
                    <label class="form-label">[% text:active_secondary %]</label>
                    <div class="form-check form-switch form-check-custom form-check-solid">
                        <input type="checkbox" name="active" id="toggleActive" class="form-check-input" checked>
                    </div>
                </div>

                <div id="goalFields">
                    <div class="ze-admin-field">
                        <label class="form-label">[% text:title %]</label>
                        <input type="text" name="name" class="form-control" placeholder="[% _("Topluluk Hedefi") %]">
                    </div>

                    <div class="ze-admin-field">
                        <label class="form-label">[% text:description %]</label>
                        <textarea id="textareaDetails" class="form-control" data-toggle="textEditor" name="description" placeholder="[% text:admin_main_goals_message_alternate %]"></textarea>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6">
                            <div class="ze-admin-field h-100">
                                <label class="form-label">[% text:current %] [% text:value %]</label>
                                <div class="input-group">
                                    <input type="number" name="current" class="form-control" value="0">
                                    <span class="input-group-text">[% text:credit %]</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="ze-admin-field h-100">
                                <label class="form-label">[% text:target %] [% text:value %]</label>
                                <div class="input-group">
                                    <input type="number" name="target" class="form-control" value="100">
                                    <span class="input-group-text">[% text:credit %]</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ze-admin-field ze-goal-switch-row">
                        <label class="form-label">[% text:goals_copy_message %]</label>
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input type="checkbox" name="repeatable" class="form-check-input">
                        </div>
                    </div>

                    <div class="ze-admin-field ze-goal-switch-row">
                        <label class="form-label">[% text:open_variant %]</label>
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input type="checkbox" name="is_public" class="form-check-input">
                        </div>
                    </div>

                    <div class="ze-admin-field ze-goal-switch-row">
                        <label class="form-label">[% text:areas_copy_message_secondary %]</label>
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input type="checkbox" name="is_required" class="form-check-input">
                        </div>
                    </div>
                </div>

                [% script "Scripts/Pages/main.goals.php" bundle="initialize" %]

            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.goals.php" bundle="data_table" %]

<div id="update-container"></div>
<div id="copy-container"></div>

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
