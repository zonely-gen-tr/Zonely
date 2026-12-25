[% server:prepare_csrf %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:latest_application_records_alternate %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button type="button" class="btn btn-light-info" id="drawer_appeals_add_button">[% text:application_secondary %] [% text:add %]</button>
                <button type="button" id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button type="button" id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="muracaatlar_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="muracaatlar">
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
                    <th>[% text:application_name %]</th>
                    <th>[% text:application_alternate %]</th>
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
<form id="appealsForm" class="ze-appeal-form" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_appeals_add" class="bg-white drawer drawer-end ze-appeal-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_appeals_add_button" data-zonely-drawer-close="#drawer_appeals_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '860px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:application_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_appeals_add_close" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y ze-appeal-form-body">

                <div class="mb-5">
                    <label for="appealsAddTitle" class="form-label">[% text:title %]</label>
                    <input type="text" id="appealsAddTitle" class="form-control" name="title" placeholder="[% text:title_enter_additional %]">
                </div>
                <div class="mb-5">
                    <label for="appealsAddDescription" class="form-label">[% text:description %]</label>
                    <textarea id="appealsAddDescription" class="form-control" data-toggle="textEditor" name="description" placeholder="[% text:appeal_enter %]"></textarea>
                </div>
                <div class="form-check form-switch form-check-custom form-check-solid mb-7">
                    <input class="form-check-input" type="checkbox" id="appealsAddReapply" name="reapply" checked>
                    <label class="form-check-label" for="appealsAddReapply">[% text:appeals_copy_message_extended %]</label>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 ze-question-list-head">
                    <h5 class="mb-0">[% text:questions %]</h5>
                    <button type="button" class="btn btn-light-info" onclick="addQuestion()">[% text:add_alternate %]</button>
                </div>
                <div id="questionList" class="sortable-list ze-question-list" style="gap: 20px;"></div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                [% server:value_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.appeals.php" bundle="runtime" %]

[% script "Scripts/Pages/main.appeals.php" bundle="data_table" %]

<div id="appeals-object-container"></div>
<div id="update-container"></div>
<div id="copy-container"></div>

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
