[% server:prepare_csrf %]

[% script "Scripts/Pages/main.dailychests.php" bundle="runtime" %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:daily_reward_crates %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_dailychests_add_button">[% text:daily_crate %] [% text:add %]</button>
                <button id="deleteSelectedDailyChestsBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedDailyChestsCount"></span>
                </button>
                <button id="saveDailyChestsOrderBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="dailychestsSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="dailychestsTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;"></th>
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllDailyChestsCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-220px">[% text:daily_crate %]</th>
                    <th class="min-w-220px">[% text:reward_pool %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-150px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="dailychestsLogsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:records_tertiary %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-row-bordered align-middle mb-0">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th>[% text:user %]</th>
                                <th>[% text:date %]</th>
                                <th>[% text:result %]</th>
                                <th>[% text:reward %]</th>
                                <th>[% text:type_tertiary %]</th>
                                <th>[% text:admin_main_dailychests_message %]</th>
                            </tr>
                        </thead>
                        <tbody id="dailychestsLogsBody">
                            <tr><td colspan="6" class="text-center text-muted py-8">[% text:registration_not_found %]</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDailyChestsDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:sure_question %]</h1>
                                    <div class="text-muted fw-bold fs-3">[% text:selected_records_alternate %]</div>
                                </div>
                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                    <button type="button" id="confirmDailyChestsDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDailyChestsSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:ordering_tertiary %]</h1>
                                    <div class="text-muted fw-bold fs-3">[% text:admin_main_dailychests_message_alternate %]</div>
                                </div>
                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                    <button type="button" id="confirmDailyChestsSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="dailychestsCreateForm" action="" method="post">
    <div id="drawer_dailychests_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_dailychests_add_button"
        data-zonely-drawer-close="#drawer_dailychests_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '1100px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_dailychests_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_dailychests_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" data-dailychest-reward-scope style="max-height: calc(100vh - 150px);">
                <div class="border rounded p-4 mb-3 card col-12">
                    <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-dailychests" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#genel-dailychests" role="tab">
                                [% text:general %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#fiyat-dailychests" role="tab">
                                [% text:crates_update_message %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#reward-dailychests" role="tab">
                                [% text:rewards %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#gosterim-dailychests" role="tab">
                                [% text:view_alternate %]
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="genel-dailychests" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">[% text:name_secondary %]</label>
                                        <input type="text" class="form-control" name="name" placeholder="[% text:admin_main_dailychests_enter %]">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="alert alert-light-primary mb-0">
                                        [% text:user_by_a %]
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="fiyat-dailychests" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label">[% text:advertising_package_update_message %]</label>
                                <select class="form-control dailychest-pricing-type" name="pricing_type">
                                    <option value="FREE">[% text:free %]</option>
                                    <option value="PAID">[% text:advertising_package_update_message_alternate %]</option>
                                </select>
                            </div>
                            <div class="mb-3 dailychest-price-wrap d-none">
                                <label class="form-label">[% text:dailychests_update_message %]</label>
                                <input type="number" step="0.01" min="0" class="form-control dailychest-price-input" name="price_amount" placeholder="[% text:fee %]">
                            </div>
                        </div>

                        <div class="tab-pane fade" id="reward-dailychests" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h5 class="mb-1">[% text:rewards %]</h5>
                                </div>
                                <button type="button" class="btn btn-sm btn-light-primary" data-dailychest-reward-add>[% text:add_secondary %]</button>
                            </div>

                            <template data-dailychest-reward-template>
                                <div class="dailychest-reward-item p-4 mb-4">
                                    <div class="row g-4 align-items-end">
                                        <div class="col-md-1 text-center">
                                            <button type="button" class="btn btn-icon btn-light dailychest-reward-handle"><i class="fa fa-bars"></i></button>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                            <select class="form-select dailychest-reward-type" data-field="type">
                                                <option value="CREDIT">[% text:credit %]</option>
                                                <option value="PRODUCT">[% text:product %]</option>
                                                <option value="COMMAND">[% text:command_alternate %]</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 dailychest-reward-credit-wrap">
                                            <label class="form-label">[% text:credit_amount %]</label>
                                            <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" placeholder="[% text:credit %]">
                                        </div>
                                        <div class="col-md-4 dailychest-reward-product-wrap d-none">
                                            <label class="form-label">[% text:product_select %]</label>
                                            <select class="form-select" data-field="product_id">
                                                <option value="">[% text:product_select %]</option>

                                                [% server:prepare_visited_products %]
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">[% text:dailychests_update_message_alternate %]</label>
                                            <input type="number" step="0.01" min="0" class="form-control" data-field="chance" placeholder="[% text:crates_update_message_variant %]" value="1">
                                        </div>
                                        <div class="col-md-2 text-end">
                                            <button type="button" class="btn btn-light-danger" data-dailychest-reward-remove>[% text:remove_title %]</button>
                                        </div>
                                    </div>
                                    <div class="row g-4 dailychest-reward-variant-row dailychest-reward-variant-wrap d-none">
                                        <div class="col-md-4 offset-md-4">
                                            <label class="form-label">[% text:sub_product %]</label>
                                            <select class="form-select" data-field="product_variant" disabled>
                                                <option value="">[% text:sub_product_select %]</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="dailychest-reward-command-wrap d-none mt-4">
                                        <input type="hidden" data-field="servers_json" value="[]">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div></div>
                                            <button type="button" class="btn btn-sm btn-light-primary" data-dailychest-command-server-add>[% text:server_add %]</button>
                                        </div>
                                        <div class="dailychest-command-server-list d-flex flex-column gap-3"></div>
                                    </div>
                                </div>
                            </template>

                            <div data-dailychest-reward-list></div>
                        </div>

                        <div class="tab-pane fade" id="gosterim-dailychests" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label d-block">[% text:show_secondary %]</label>
                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                        <input type="hidden" name="show_history" value="0">
                                        <input class="form-check-input" type="checkbox" name="show_history" value="1" checked>
                                        <span class="form-check-label ms-3">[% text:latest_show %]</span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label d-block">[% text:latest_information %]</label>
                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                        <input type="hidden" name="show_last_opened" value="0">
                                        <input class="form-check-input" type="checkbox" name="show_last_opened" value="1" checked>
                                        <span class="form-check-label ms-3">[% text:latest_show_alternate %]</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <div class="d-flex gap-3">
                    [% server:value_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="dailychests-update-container"></div>

[% script "Scripts/Pages/main.dailychests.php" bundle="data_table" %]
