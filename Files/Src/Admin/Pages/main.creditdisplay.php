[% server:prepare_csrf %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:latest_credit_records %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_credits_add_button">[% text:credit %] [% text:add %]</button>
                <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="sonkrediler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="sonkrediler">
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
                    <th>[% text:areas_copy_message %]</th>
                    <th>[% text:price %]</th>
                    <th>[% text:credit %]</th>
                    <th>[% text:stock %]</th>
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
<form id="creditsForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_credits_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_credits_add_button" data-zonely-drawer-close="#drawer_credits_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:credit_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_credits_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">

                <div class="border rounded p-4 mb-3 card col-12">
                    <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-credit" role="tablist">
                        <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                            href="#genel-credit" role="tab">[% text:general %]</button></li>
                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                            href="#fiyat-credit" role="tab">[% text:crates_update_message %]</button></li>
                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                            href="#limit-credit" role="tab">[% text:crates_update_message_alternate %]</button></li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="genel-credit" role="tabpanel">
                            <div class="row g-4 d-flex align-items-center">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">[% text:credit_name %]</label>
                                        <input type="text" name="credit[name]" class="form-control" placeholder="[% text:credit_enter %]">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">[% text:credit %]</label>
                                        <input type="number" name="credit[number]" class="form-control" placeholder="[% text:enter_secondary %]">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">[% text:bonus %]</label>
                                        <input type="number" name="credit[bonus]" class="form-control" placeholder="[% text:extra_bonus_enter %]">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row mb-6 d-flex justify-content-end">
                                        <div class="col-sm-10 mt-6">
                                            <div id="image_input_0" class="image-input image-input-outline" style="width:100%;"
                                                data-zonely-image-input="true">
                                                <div class="image-input-wrapper d-flex align-items-center bg-light"
                                                    style="width: 100%; background: none;"></div>
                                                <label
                                                    class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-zonely-image-input-action="change">
                                                    <i class="fa fa-edit"></i>
                                                    <input type="file" name="credit[image]" accept="image/*" hidden />
                                                    <input type="hidden" name="credit[image_remove]" />
                                                </label>
                                                <span
                                                    class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-zonely-image-input-action="cancel">
                                                    <i class="fa fa-trash"></i>
                                                </span>
                                                <span
                                                    class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-zonely-image-input-action="remove">
                                                    <i class="fa fa-remove"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="form-label">[% text:credits_copy_message %]</label>
                                <textarea class="form-control" name="credit[details]" id="froala_0" data-toggle="textEditor"></textarea>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="fiyat-credit" role="tabpanel">
                            <div class="mb-3">
                                <label>[% text:price %]</label>
                                <input type="number" name="credit[price]" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">[% text:credits_copy_message_alternate %]</label>
                                <select name="credit[discount_type]" class="form-control discount-type">
                                    <option value="none">[% text:none %]</option>
                                    <option value="unlimited">[% text:unlimited %]</option>
                                    <option value="limited">[% text:timed %]</option>
                                </select>
                                <input type="number" name="credit[discounted_price]" class="form-control mt-2 discount-value"
                                    placeholder="[% text:price_alternate %]" style="display:none;">
                                <input type="text" name="credit[discount_expiry]" class="form-control mt-2 discount-date-credit"
                                    placeholder="[% text:end_date_alternate %]" style="display:none;">
                            </div>
                        </div>
                        <div class="tab-pane fade" id="limit-credit" role="tabpanel">
                            <div class="mb-3">
                                <label>[% text:stock_status %]</label>
                                <select name="credit[stock_type]" class="form-control stock-type">
                                    <option value="unlimited">[% text:permanent %]</option>
                                    <option value="limited">[% text:limited %]</option>
                                </select>
                                <input type="number" name="credit[stock]" class="form-control mt-2 stock-value" placeholder="[% text:stock_alternate %]"
                                    style="display:none;">
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                [% server:value_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.creditdisplay.php" bundle="runtime" %]

[% script "Scripts/Pages/main.creditdisplay.php" bundle="data_table" %]

<div id="update-container"></div>
<div id="copy-container"></div>

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
