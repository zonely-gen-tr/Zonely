[% server:run_admin_main_banneds %]
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">[% text:records_alternate %]</h3>
        <div class="card-toolbar d-flex gap-2 ms-auto justify-content-end flex-wrap ze-record-toolbar">
            <select id="historyTypeFilter" class="form-select form-select-solid w-200px">
                <option value="banneds">[% text:latest_bans %]</option>
                <option value="mutes">[% text:latest_extended %]</option>
                <option value="warnings">[% text:latest_variant %]</option>
            </select>
            <button type="button" class="btn btn-light-info" id="drawer_banneds_add_button">[% text:admin_main_banneds_message %]</button>
            <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">[% text:selected_delete %] <span id="selectedCount"></span></button>
            <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
            <input type="text" id="historySearch" class="form-control form-control-solid w-200px" placeholder="[% text:search %]">
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="historyTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th></th>
                    <th>
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                        </div>
                    </th>
                    <th>[% text:user %]</th>
                    <th>[% text:admin %]</th>
                    <th>[% text:reason %]</th>
                    <th>[% text:duration %]</th>
                    <th>[% text:publish_date %]</th>
                    <th>[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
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

[% script "Scripts/Pages/main.banneds.php" bundle="data_table" %]

<div id="update-container"></div>
<div id="copy-container"></div>
