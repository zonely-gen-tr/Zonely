[% server:run_admin_main_reports %]
[% server:if_get_target_reports %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:reports %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button id="deleteSelectedReportsBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedReportsCount"></span>
                        </button>
                        <button id="saveReportsOrderBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="reportsSearch" class="form-control form-control-solid ps-14 min-w-250px" placeholder="[% text:report_player %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="reportsTable">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:0 !important;"></th>
                            <th style="width:0 !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllReportsCheckbox" />
                                </div>
                            </th>
                            <th class="min-w-220px">[% text:report_update_message_variant %]</th>
                            <th class="min-w-220px">[% text:report_update_message_other %]</th>
                            <th class="min-w-260px">[% text:reason %]</th>
                            <th class="min-w-120px">[% text:status %]</th>
                            <th class="min-w-180px">[% text:date %]</th>
                            <th class="min-w-120px text-end">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle"></tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="confirmReportsDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:selected_delete_want_sure_question_additional %]</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmReportsDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="confirmReportsSaveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                                    <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmReportsSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="reports-drawer-container"></div>

        [% script "Scripts/Pages/main.reports.php" bundle="data_table" %]

    [% server:end_if_admin_main_reports %]
[% server:else_admin_main_reports %]

    [% server:run_admin_main_reports_primary %]
[% server:end_if_admin_main_reports_primary %]
