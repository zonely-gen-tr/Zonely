[% server:run_admin_main_golds %]
[% server:if_get_target_gold %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_products_records %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button class="btn btn-light-info" id="drawer_golds_add_button">[% text:product %] [% text:add %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="latest_gold_bank_products_search" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="latest_gold_bank_products">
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
                            <th>[% text:product %] [% text:name_placeholder %]</th>
                            <th>[% text:product %] [% text:admin_main_golds_message %]</th>
                            <th>[% text:admin_main_golds_message_alternate %]</th>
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
        <form id="goldsForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_golds_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_golds_add_button" data-zonely-drawer-close="#drawer_golds_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:product_add %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_golds_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="goldAddName" class="col-sm-2 col-form-label">[% text:product_name_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <input type="text" id="goldAddName" class="form-control" name="name" placeholder="[% text:product_name_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:product_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="table-responsive">
                                    <table id="myCustomTable2" class="table table-sm table-hover table-nowrap array-table">
                                        <thead>
                                            <tr>
                                                <th>[% text:product_secondary %]</th>
                                                <th>[% text:product_information_alternate %]</th>
                                                <th class="text-center pt-0 pb-0 align-middle"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">
                                                            <select class="form-control" name="type" data-placeholder="[% text:giveaway_copy_message_secondary %]" onchange="toggleAwardData(this)">

                                                                <option value="1">[% text:credit %]</option>
                                                                <option value="2">[% text:product %]</option>
                                                                <option value="3">[% text:server %]</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="creditData">
                                                        <div class="row d-flex justify-content-between">
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" name="credit" placeholder="[% text:credit_enter_alternate %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="productData" style="display: none;">
                                                        <div class="row d-flex justify-content-between">
                                                            <div class="col-12">
                                                                <select name="product_id"
                                                                    class="form-select form-select-solid product-select"
                                                                    data-control="select2" data-placeholder="[% text:make_a_selection %]">
                                                                    <option></option>

                                                                    [% server:prepare_stmt %]
                                                                </select>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="serverData" style="display: none;">
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <select class="form-control" name="host" data-placeholder="[% text:giveaway_copy_message_secondary %]">

                                                                    [% server:prepare_product_categories %]

                                                                    [% server:loop_foreach_product_categories_as_get_product_categories %]
                                                                        <option value="
                                                                            [% server:value_get_product_categories %]
                                                                            ">
                                                                            [% server:value_get_product_categories_primary %]
                                                                        </option>

                                                                    [% server:end_loop_admin_main_golds %]
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="goldAddAmount" class="col-sm-2 col-form-label">[% text:gold_amount %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <input type="number" id="goldAddAmount" class="form-control" name="gold" placeholder="[% text:gold_enter_alternate %]">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                    </div>
                </div>
            </div>
        </form>

        [% script "Scripts/Pages/main.golds.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:end_if_admin_main_golds %]
[% server:else_admin_main_golds %]

    [% server:run_admin_main_golds_primary %]
[% server:end_if_admin_main_golds_primary %]

[% script "Scripts/Pages/main.golds.php" bundle="runtime" %]
