[% server:prepare_account %]
[% server:if_get_target_license %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_order_records %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button class="btn btn-light-info" id="drawer_licenses_add_button">[% text:order %] [% text:create %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sonlisanslar_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body py-2">
                <table class="table table-row-bordered ze-orders-table" id="sonlisanslar">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:44px;min-width:44px;max-width:44px;"></th>
                            <th style="width:48px;min-width:48px;max-width:48px;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th style="width:64px;min-width:64px;max-width:64px;"></th>
                            <th class="ze-order-buyer">[% text:account %]</th>
                            <th class="ze-order-product">[% text:product %]</th>
                            <th class="text-center">[% text:total_alternate %]</th>
                            <th class="text-center">[% text:payment_method %]</th>
                            <th class="text-center">[% text:status %]</th>

                            [% server:if_addons_smm_panel_0_1 %]
                                <th class="text-center ze-order-smm">[% text:admin_main_orders_message_tertiary %]</th>

                            [% server:end_if_admin_main_orders %]
                            <th class="text-center">[% text:users_view_users_view_users_view_users_view_users_view_users_view_message %]</th>
                            <th class="text-center ze-order-date">[% text:date %]</th>
                            <th class="text-center ze-order-actions">[% text:actions %]</th>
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
                                    <p class="mt-3 fs-5">[% text:selected_delete_want_sure_question_tertiary %]</p>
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

        [% style "Styles/Pages/main.orders.php" %]

        [% script "Scripts/Pages/main.orders.php" bundle="data_table" %]

        <div id="order-view-container"></div>
        <div id="move-products-token" class="d-none">
            [% server:value_csrf %]
        </div>

    [% server:end_if_admin_main_orders_primary %]
[% server:else_admin_main_orders %]

    [% server:run_admin_main_orders %]
[% server:end_if_admin_main_orders_secondary %]
