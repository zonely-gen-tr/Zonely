[% server:prepare_history_csrf %]

<div id="historyActionCsrf" class="d-none">
    [% server:value_history_csrf %]
</div>

<div class="card shadow-sm history-payments-card">
    <div class="card-header align-items-center flex-wrap gap-4 py-5">
        <h3 class="card-title mb-0">[% text:payments_and %]</h3>

        <div class="card-toolbar d-flex flex-wrap gap-3 ms-auto">
            <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                [% text:selected_delete %] <span id="selectedCount"></span>
            </button>

            <button id="saveChangesBtn" class="btn btn-light-primary d-none">
                [% text:save_alternate %]
            </button>



            <select id="historyTypeFilter" class="form-select form-select-solid w-225px">
                <option value="payments">[% text:payment_fallback %]</option>
                <option value="renewals">[% text:and_product %]</option>
                <option value="credits">[% text:credit_upload_alternate %]</option>
                <option value="redemptions">[% text:fetch_alternate %]</option>
            </select>

            <input type="text" id="historySearch" class="form-control form-control-solid w-225px" placeholder="[% text:search %]">
            <button type="button" id="exportCsvBtn" class="btn btn-light-success">
                <i data-feather="download" class="me-2"></i>[% text:csv %]
            </button>
        </div>
    </div>

    <div class="card-body py-3">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle" id="historyTable">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th class="w-30px"></th>
                        <th class="w-35px">
                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                            </div>
                        </th>
                        <th class="w-70px">[% text:avatar %]</th>
                        <th>[% text:user %]</th>
                        <th class="min-w-180px">[% text:action %]</th>
                        <th class="min-w-120px">[% text:amount_secondary %]</th>
                        <th class="min-w-125px">[% text:detail %]</th>
                        <th class="min-w-140px">[% text:payment_method %]</th>
                        <th class="min-w-110px">[% text:status %]</th>
                        <th class="min-w-130px">[% text:date %]</th>
                        <th class="min-w-70px text-end" aria-label="[% text:actions %]"><span class="visually-hidden">[% text:actions %]</span></th>
                    </tr>
                </thead>
                <tbody class="fw-semibold text-gray-700"></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">[% text:deletion_confirmation %]</h3>
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><i data-feather="x"></i></button>
            </div>
            <div class="modal-body fs-5">
                [% text:selected_records_as %]
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">[% text:save_alternate %]</h3>
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% _("Kapat") %]"><i data-feather="x"></i></button>
            </div>
            <div class="modal-body fs-5">
                [% text:row_additional %]
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmSaveBtn" class="btn btn-primary">[% text:save %]</button>
            </div>
        </div>
    </div>
</div>

<div id="payment-view-container"></div>

[% style "Styles/Pages/main.histories.php" %]

[% script "Scripts/Pages/main.histories.php" bundle="data_table" %]
