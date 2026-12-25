[% server:run_admin_main_redemptions %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:latest_fetch_records %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_redemptions_add_button">[% text:fetch_secondary %] [% text:add %]</button>
                <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="soncekler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="soncekler">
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
                    <th>[% text:currency_update_message %]</th>
                    <th>[% text:amount %]</th>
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
<form id="redemptionsForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_redemptions_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_redemptions_add_button" data-zonely-drawer-close="#drawer_redemptions_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:fetch_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_redemptions_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">

                [% server:prepare_parts %]
                <div class="form-group row mb-6">
                    <label class="col-sm-2 col-form-label">[% text:voucher_code %]: <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <div class="input-group">
                            <input type="text" id="giftCodeInput" class="form-control" name="code" placeholder="[% text:redemptions_update_message %]" value="
                                [% server:value_admin_main_redemptions %]
                                ">
                            <button type="button" class="btn btn-light-primary" onclick="generateCode()">
                                <i data-feather="refresh-cw" class="me-1"></i> [% text:currency_update_message %] [% text:create %]
                            </button>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label class="col-sm-2 col-form-label">[% text:fetch %]</label>
                    <div class="col-sm-10">
                        <select id="selectDurationStatusAdd" class="form-control" name="duration_status">
                            <option value="0">[% text:unlimited %]</option>
                            <option value="1">[% text:timed %]</option>
                        </select>
                    </div>
                </div>

                <div id="durationBlock" class="form-group row mb-6" style="display: none;">
                    <div class="col-sm-10 offset-sm-2">
                        <input class="form-control form-control-solid" placeholder="[% text:end_date_alternate %]" name="duration" id="zonely_datepicker_duration" />
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label class="col-sm-2 col-form-label">[% text:reward %] [% text:type_alternate %]: <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <select id="rewardTypeSelect" class="form-control" name="reward_type" required>
                            <option value="product" selected>[% text:product %]</option>
                            <option value="credit">[% text:credit %]</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-6" id="productRewardWrapper">
                    <label class="col-sm-2 col-form-label">[% text:products %]:</label>
                    <div class="col-sm-10">
                        <select name="product_id"
                            class="form-select form-select-solid product-select"
                            data-control="select2" data-placeholder="[% text:make_a_selection %]">
                            <option></option>

                            [% server:prepare_stmt %]
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-6 d-none" id="creditRewardWrapper">
                    <label class="col-sm-2 col-form-label">[% text:credit %] [% text:amount_variant %]:</label>
                    <div class="col-sm-10">
                        <input type="number" min="1" step="1" name="credit" id="creditInput" class="form-control" placeholder="[% text:credit_as_enter %]">
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label class="col-sm-2 col-form-label">[% text:quantity %] [% text:type_alternate %]:</label>
                    <div class="col-sm-10">
                        <select class="form-control" name="stock_type">
                            <option value="unlimited">[% text:permanent %]</option>
                            <option value="limited">[% text:limited %]</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-6 d-none" id="stockCountWrapper">
                    <label class="col-sm-2 col-form-label">[% text:amount %]:</label>
                    <div class="col-sm-10">
                        <input type="number" name="stock" class="form-control" placeholder="[% text:as_enter %]">
                    </div>
                </div>

                [% script "Scripts/Pages/main.redemptions.php" bundle="search" %]

            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.redemptions.php" bundle="data_table" %]

<div id="update-container"></div>
<div id="copy-container"></div>
