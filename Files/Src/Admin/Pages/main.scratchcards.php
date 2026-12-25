[% server:prepare_csrf %]

[% script "Scripts/Pages/main.scratchcards.php" bundle="runtime" %]

[% style "Styles/Pages/main.scratchcards.php" %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_main_scratchcards_message %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_scratchcards_add_button">[% text:scratch_and_win %] [% text:add %]</button>
                <button id="deleteSelectedScratchcardsBtn" class="btn btn-light-danger d-none">
                    [% text:delete_other %] <span id="selectedScratchcardsCount"></span>
                </button>
                <button id="saveScratchcardsOrderBtn" class="btn btn-light-primary d-none">[% text:changes_save_secondary %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="scratchcardsSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="scratchcardsTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;"></th>
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllScratchcardsCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-200px">[% text:scratch_and_win %]</th>
                    <th class="min-w-140px">[% text:status %]</th>
                    <th class="min-w-120px">[% text:admin_main_scratchcards_message_alternate %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-120px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="confirmScratchcardsDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:delete_want_sure_question %]</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmScratchcardsDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmScratchcardsSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:changes_save_secondary %]</p>
                            <p class="mt-3 fs-5">[% text:save_variant %]</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmScratchcardsSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

<form id="scratchcardsCreateForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_scratchcards_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_scratchcards_add_button"
        data-zonely-drawer-close="#drawer_scratchcards_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '1100px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_scratchcards_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_scratchcards_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" data-scratchcard-reward-scope style="max-height: calc(100vh - 150px);">
                <div class="border rounded p-4 mb-3 card col-12">
                    <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-scratchcards" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#genel-scratchcards" role="tab">
                                [% text:general %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#fiyat-scratchcards" role="tab">
                                [% text:crates_update_message %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#reward-scratchcards" role="tab">
                                [% text:rewards %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#limit-scratchcards" role="tab">
                                [% text:crates_update_message_alternate %]
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="genel-scratchcards" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">[% text:scratchcards_update_name %]</label>
                                        <input type="text" class="form-control" name="name" placeholder="[% text:admin_main_scratchcards_enter %]">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="fiyat-scratchcards" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label">[% text:advertising_package_update_message %]</label>
                                <select class="form-control scratchcard-pricing-type" name="pricing_type">
                                    <option value="FREE">[% text:free %]</option>
                                    <option value="PAID">[% text:advertising_package_update_message_alternate %]</option>
                                </select>
                            </div>
                            <div class="mb-3 scratchcard-price-wrap d-none">
                                <label class="form-label">[% text:scratchcards_update_message %]</label>
                                <input type="number" step="0.01" min="0" class="form-control scratchcard-price-input" name="price_amount" placeholder="[% text:fee %]">
                            </div>
                        </div>

                        <div class="tab-pane fade" id="reward-scratchcards" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h5 class="mb-1">[% text:rewards %]</h5>
                                </div>
                                <button type="button" class="btn btn-sm btn-light-primary" data-scratchcard-reward-add>[% text:add_secondary %]</button>
                            </div>

                            <template data-scratchcard-reward-template>
                                <div class="scratchcard-reward-item p-4 mb-4">
                                    <div class="row g-4 align-items-end">
                                        <div class="col-md-1 text-center">
                                            <button type="button" class="btn btn-icon btn-light scratchcard-reward-handle"><i class="fa fa-bars"></i></button>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                            <select class="form-select scratchcard-reward-type" data-field="type">
                                                <option value="CREDIT">[% text:credit %]</option>
                                                <option value="PRODUCT">[% text:product %]</option>
                                                <option value="COMMAND">[% text:command_alternate %]</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 scratchcard-reward-credit-wrap">
                                            <label class="form-label">[% text:credit_amount %]</label>
                                            <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" placeholder="[% text:credit %]">
                                        </div>
                                        <div class="col-md-4 scratchcard-reward-product-wrap d-none">
                                            <label class="form-label">[% text:product_select %]</label>
                                            <select class="form-select" data-field="product_id">
                                                <option value="">[% text:product_select %]</option>

                                                [% server:prepare_visited_products %]
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">[% text:crates_update_message_extended %]</label>
                                            <input type="number" step="0.01" min="0" class="form-control" data-field="chance" placeholder="[% text:crates_update_message_variant %]" value="1">
                                        </div>
                                        <div class="col-md-2 text-end">
                                            <button type="button" class="btn btn-light-danger" data-scratchcard-reward-remove>[% text:remove_title %]</button>
                                        </div>
                                    </div>
                                    <div class="row g-4 scratchcard-reward-variant-row scratchcard-reward-variant-wrap d-none">
                                        <div class="col-md-4 offset-md-4">
                                            <label class="form-label">[% text:sub_product %]</label>
                                            <select class="form-select" data-field="product_variant" disabled>
                                                <option value="">[% text:sub_product_select %]</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="scratchcard-reward-command-wrap d-none mt-4">
                                        <input type="hidden" data-field="servers_json" value="[]">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div></div>
                                            <button type="button" class="btn btn-sm btn-light-primary" data-scratchcard-command-server-add>[% text:server_add %]</button>
                                        </div>
                                        <div class="scratchcard-command-server-list d-flex flex-column gap-3"></div>
                                    </div>
                                </div>
                            </template>

                            <div data-scratchcard-reward-list></div>
                        </div>

                        <div class="tab-pane fade" id="limit-scratchcards" role="tabpanel">
                            <div class="mb-3">
                                <label class="form-label">[% text:crates_update_message_other %]</label>
                                <input type="text" class="form-control" name="open_interval" placeholder="[% text:crates_update_message_fallback %]">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">[% text:crates_update_crates_update_message %]</label>
                                <input type="number" step="1" min="0" class="form-control" name="usage_limit" placeholder="[% text:unlimited_tertiary %]" value="0">
                                <div class="text-muted fs-7 mt-2">[% text:unlimited_alternate %]</div>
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

<div id="scratchcards-update-container"></div>

[% script "Scripts/Pages/main.scratchcards.php" bundle="data_table" %]
