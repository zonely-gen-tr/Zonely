[% server:run_admin_main_livesupports %]

[% server:if_get_target_support %]

    [% server:if_get_action_get_all %]

<div class="card shadow-sm" data-ze-group-catalog="[% server:value_group_catalog %]" data-ze-group-reorder-url="[% server:value_group_reorder_url %]" data-ze-group-catalog-url="[% endpoint:support_categories %]">
            <div class="card-header align-items-center">
                <h3 class="card-title mb-0" id="supportsCardTitle">[% text:latest_support_records %]</h3>

                <div class="card-toolbar flex-row-fluid justify-content-end">
                    <div class="d-flex align-items-center justify-content-end flex-wrap my-1 gap-2">
                        <button id="deleteSelectedBtn" type="button" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>

                        <button id="saveChangesBtn" type="button" class="btn btn-light-primary d-none">
                            [% text:changes_save %]
                        </button>

                        <select id="supportsTypeSelect" class="form-select form-select-solid form-select-sm" style="width: 185px;">
                            <option value="general" selected>[% text:general_support %]</option>
                            <option value="premium">[% text:customer_support %]</option>
                        </select>

                        <select id="supportsStatusSelect" class="form-select form-select-solid form-select-sm" style="width: 155px;">
                            <option value="">[% text:admin_main_creatorcenter_message_secondary %]</option>
                            <option value="[% text:admin_main_livesupports_message %]">[% text:admin_main_livesupports_message %]</option>
                            <option value="[% text:admin_main_livesupports_message_alternate %]">[% text:admin_main_livesupports_message_alternate %]</option>
                            <option value="[% text:user_response %]">[% text:user_response %]</option>
                            <option value="[% text:support_update_message %]">[% text:support_update_message %]</option>
                            <option value="[% text:admin_main_livesupports_message_secondary %]">[% text:admin_main_livesupports_message_secondary %]</option>
                        </select>

                        <div class="position-relative" style="width: 220px;">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 top-50 translate-middle-y">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input
                                type="text"
                                id="supportsSearch"
                                class="form-control form-control-solid form-control-sm ps-14"
                                placeholder="[% text:search %]"
                                autocomplete="off"
                                />
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body py-2">
                <table class="table table-row-bordered align-middle" id="supportsTable">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width: 0 !important;"></th>
                            <th style="width: 0 !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% text:avatar %]</th>
                            <th class="min-w-50px">[% text:account %]</th>
                            <th>[% text:support_title %]</th>
                            <th>[% text:support_category %]</th>
                            <th>[% text:support_status %]</th>
                            <th>[% text:publish_date %]</th>
                            <th class="min-w-100px">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle"></tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]</p>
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
                        <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                    </div>
                </div>
            </div>
        </div>

        [% script "Scripts/Pages/main.livesupports.php" bundle="data_table" %]


    [% server:else_admin_main_livesupports %]

        [% server:run_admin_main_livesupports_primary %]

    [% server:end_if_admin_main_livesupports %]
[% server:else_admin_main_livesupports_primary %]

    [% server:run_admin_main_livesupports_secondary %]
[% server:end_if_admin_main_livesupports_primary %]

