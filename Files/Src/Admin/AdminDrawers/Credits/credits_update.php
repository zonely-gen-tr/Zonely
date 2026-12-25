[% server:if_get_id %]

    [% script "Scripts/Credits/credits_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="creditsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_credits_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_credits_edit_button" data-zonely-drawer-close="#drawer_credits_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:edit_additional %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_credits_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y">

                    <div class="border rounded p-4 mb-3 card col-12">
                        <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-creditupdate" role="tablist">
                            <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                href="#genel-creditupdate" role="tab">[% text:general %]</button></li>
                            <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                href="#fiyat-creditupdate" role="tab">[% text:crates_update_message %]</button></li>
                            <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                href="#limit-creditupdate" role="tab">[% text:crates_update_message_alternate %]</button></li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="genel-creditupdate" role="tabpanel">
                                <div class="row g-4 d-flex align-items-center">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">[% text:credit_name %]</label>
                                            <input type="text" name="creditupdate[name]" value="
                                                [% server:value_data_json %]
                                                " class="form-control" placeholder="[% text:credit_enter %]">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">[% text:credit %]</label>
                                            <input type="number" name="creditupdate[number]" value="
                                                [% server:value_data_json_primary %]
                                                " class="form-control" placeholder="[% text:enter_secondary %]">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">[% text:bonus %]</label>
                                            <input type="number" name="creditupdate[bonus]" value="
                                                [% server:value_data_json_secondary %]
                                                " class="form-control" placeholder="[% text:extra_bonus_enter %]">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group row mb-6 d-flex justify-content-end">
                                            <div class="col-sm-10 mt-6">
                                                <div id="image_input_0" class="image-input image-input-outline" style="width:100%;"
                                                    data-zonely-image-input="true">
                                                    <div class="image-input-wrapper d-flex align-items-center bg-light"
                                                        style="width: 100%; background: url(
                                                        [% server:value_data_json_alternate %]
                                                        );"></div>
                                                    <label
                                                        class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                        data-zonely-image-input-action="change">
                                                        <i class="fa fa-edit"></i>
                                                        <input type="file" name="creditupdate[image]" accept="image/*" hidden />
                                                        <input type="hidden" name="creditupdate[image_remove]" />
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
                                    <textarea class="form-control" name="creditupdate[details]" id="froala_0" data-toggle="textEditor">
                                        [% server:value_data_json_additional %]
                                    </textarea>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="fiyat-creditupdate" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">[% text:price %]</label>
                                    <input type="number" name="creditupdate[price]" value="
                                        [% server:value_data_json_extended %]
                                        " class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">[% text:credits_copy_message_alternate %]</label>
                                    <select name="creditupdate[discount_type]" class="form-control discount-type">
                                        <option value="none">[% text:none %]</option>
                                        <option value="unlimited"
                                            [% server:value_data_json_fallback %]
                                            >[% text:unlimited %]</option>
                                        <option value="limited"
                                            [% server:value_data_json_final %]
                                            >[% text:timed %]</option>
                                    </select>
                                    <input type="number" name="creditupdate[discounted_price]" value="
                                        [% server:value_data_json_detail %]
                                        " class="form-control mt-2 discount-value"
                                        placeholder="[% text:price_alternate %]"
                                        [% server:value_data_json_summary %]
                                        >
                                    <input type="text" name="creditupdate[discount_expiry]" value="
                                        [% server:value_data_json_current %]
                                        " class="form-control mt-2 discount-date-creditupdate"
                                        placeholder="[% text:end_date_alternate %]"
                                        [% server:value_data_json_next %]
                                        >
                                </div>
                            </div>
                            <div class="tab-pane fade" id="limit-creditupdate" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">[% text:stock_status %]</label>
                                    <select name="creditupdate[stock_type]" class="form-control stock-type">
                                        <option value="unlimited"
                                            [% server:value_data_json_previous %]
                                            >[% text:permanent %]</option>
                                        <option value="limited"
                                            [% server:additional_value_data_json %]
                                            >[% text:limited %]</option>
                                    </select>
                                    <input type="number" name="creditupdate[stock]" value="
                                        [% server:extended_additional_value_data_json %]
                                        " class="form-control mt-2 stock-value" placeholder="[% text:stock_alternate %]"
                                        [% server:extended_extended_additional_value_data_json %]
                                        >
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Credits/credits_update.php" bundle="runtime" %]

    [% script "Scripts/Credits/credits_update.php" bundle="data_table" %]

[% server:end_if_credits_update %]
