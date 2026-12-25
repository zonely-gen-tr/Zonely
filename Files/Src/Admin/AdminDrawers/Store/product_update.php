[% server:prepare_settings %]

[% script "Scripts/Store/product_update.php" bundle="form_submit" %]

[% style "Styles/Store/product_update.php" %]

[% script "Scripts/Store/product_update.php" bundle="search" %]

[% script "Scripts/Store/product_update.php" bundle="runtime" %]

[% server:if_get_id %]

    [% script "Scripts/Store/product_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="productsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_products_edit" class="ze-admin-drawer sq-product-drawer zpm-product-popup" role="dialog" aria-modal="true" aria-label="[% _("Ürün düzenle") %]" aria-hidden="true" tabindex="-1" data-zonely-lazy-vendors="dropzone flatpickr tagify skinview" hidden>
            <div class="card rounded-0 w-100 sq-product-drawer-shell" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5 sq-product-drawer-header">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <span class="fs-4 fw-bolder text-gray-900 me-1 lh-1 zpm-modal-title">[% text:item_edit %]</span>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_products_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y sq-product-drawer-body">
                    <div class="mb-8 sq-product-type-switch" role="tablist" aria-label="[% _("Ürün tipi") %]" hidden style="display:none">
                        <button type="button" id="btnSoftware2" class="btn btn-lg btn-primary" data-product-type-switch="software" role="tab" aria-selected="true">[% text:product_copy_message_variant %]</button>
                        <button type="button" id="btnMinecraft2" class="btn btn-lg btn-outline-secondary" data-product-type-switch="minecraft" role="tab" aria-selected="false">[% text:game_in_game_alternate %]</button>
                    </div>
                    <div id="formSoftware2">

                        [% server:prepare_account_info %]
                        <div class="form-group row mb-6">
                            <label for="selectCategoryIDSoftware2" class="col-sm-2 col-form-label">[% text:category %]:</label>
                            <div class="col-sm-10">
                                <div class="product-categories">

                                    [% server:prepare_stmt %]
                                    <select id="selectCategoryIDSoftware2" name="categoryIDs"
                                        class="form-select form-select-solid product-select"
                                        data-control="select2">

                                        [% server:run_product_update %]
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="border rounded p-4 mb-3 card col-12" data-product-sales-scope id="product_sales_digital2">
                            <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-digital2" role="tablist">
                                <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted"
                                    data-bs-toggle="tab" href="#genel-digital2" role="tab">[% text:general %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                    data-bs-toggle="tab" href="#fiyat-digital2" role="tab">[% text:crates_update_message %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                    data-bs-toggle="tab" href="#limit-digital2" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                    data-bs-toggle="tab" href="#variants-digital2" role="tab">[% text:variants %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                    data-bs-toggle="tab" href="#questions-digital2" role="tab">[% text:questions %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                    data-bs-toggle="tab" href="#extras-digital2" role="tab">[% text:extra_services %]</button></li>

                                [% server:if_addons_smm_panel_1 %]
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#images-digital2" role="tab">[% text:product_copy_message_other %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#videos-digital2" role="tab">[% text:videos %]</button></li>

                                [% server:end_if_product_update %]
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="genel-digital2" role="tabpanel">
                                    <div class="row g-4 d-flex align-items-center">
                                        <div class="col-md-8">

                                            [% server:if_addons_smm_panel_1_primary %]
                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:developer %] <span
                                                        class="text-danger">*</span></label>
                                                    <select class="form-select form-select-transparent" data-zonely-select2="true" name="developerID" data-placeholder="
                                                        [% server:value_get_account_info %]
                                                        " id="zonely_docs_select2_users_
                                                        [% server:request_id_primary %]
                                                        ">
                                                        <option></option>
                                                        <option value="
                                                            [% server:value_get_product %]
                                                            " selected>
                                                            [% server:value_get_account_info_primary %]
                                                        </option>
                                                    </select>
                                                </div>

                                            [% server:else_product_update %]
                                                <input type="hidden" name="developerID" value="1" />

                                            [% server:end_if_product_update_primary %]
                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:product_name %] <span
                                                    class="text-danger">*</span></label>
                                                <input type="text" id="productEditName" class="form-control" name="name" value="
                                                    [% server:value_get_product_primary %]
                                                    " placeholder="[% text:product_enter_secondary %]">
                                            </div>
                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:product_additional %] <span
                                                    class="text-danger">*</span></label>
                                                <input type="text" id="productEditInit" class="form-control" name="init" value="
                                                    [% server:value_get_product_secondary %]
                                                    " placeholder="[% text:product_enter_tertiary %]">
                                            </div>

                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:product_extended %] <span
                                                    class="text-danger">*</span></label>
                                                <input type="text" id="productEditDetails" class="form-control" name="details" value="
                                                    [% server:value_get_product_alternate %]
                                                    " placeholder="[% text:product_enter_tertiary %]">
                                            </div>

                                            <div class="form-group row mb-6" id="rolesPickerWrap_
                                                [% server:request_id_secondary %]
                                                ">
                                                <label class="form-label">[% text:roles %]</label>

                                                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                                    <select id="rolesSelectOne_
                                                        [% server:request_id_alternate %]
                                                        " class="form-select form-select-sm" style="min-width:240px;"></select>

                                                    <button type="button" class="btn btn-light btn-sm" id="btnToggleAll_
                                                        [% server:request_id_additional %]
                                                        ">
                                                        [% text:select_extended %]
                                                    </button>

                                                    <span id="allSelectedHint_
                                                        [% server:request_id_extended %]
                                                        " class="badge bg-secondary-subtle text-dark-emphasis d-none">
                                                        [% text:product_copy_message_secondary %]
                                                    </span>
                                                </div>

                                                <div id="rolesPicked_
                                                    [% server:request_id_fallback %]
                                                    " class="d-flex flex-wrap gap-2"></div>
                                            </div>

                                            [% script "Scripts/Store/product_update.php" bundle="runtime_primary" %]

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group row mb-6 d-flex justify-content-center">
                                                <div class="col-sm-7 mt-6">
                                                    <div class="image-input image-input-outline giveaways-image" style="width:100%;" data-zonely-image-input="true" style="background-image: none">
                                                        <div class="image-input-wrapper d-flex align-items-center giveaways-image" style="width: 100%;height: 200px;background: url(/Files/Assets/img/store/products/
                                                            [% server:value_get_product_additional %]
                                                            .
                                                            [% server:value_get_product_extended %]
                                                            );"></div>
                                                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                                            <i class="fa fa-edit"></i>
                                                            <input type="file" name="image" value="" accept="image/*" />
                                                            <input type="hidden" name="avatar_remove" />
                                                        </label>
                                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                                            <i class="fa fa-trash"></i>
                                                        </span>
                                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                                            <i class="fa fa-remove"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="form-label">[% text:credits_copy_message %]</label>
                                        <textarea id="textareaDetails" class="form-control" data-toggle="textEditor" name="contents" placeholder="[% text:product_copy_enter %]">
                                            [% server:value_get_product_fallback %]
                                        </textarea>
                                    </div>
                                    <div class="row g-4 mt-3 justify-content-between">

                                        [% server:if_addons_smm_panel_1_secondary %]
                                            <div class="col-xl-6">
                                                <div class="form-group mb-6">
                                                    <label for="zonely_tagify_1_
                                                        [% server:request_id_final %]
                                                        " class="form-label">[% text:product_copy_message_fallback %]</label>
                                                    <input
                                                        class="form-control form-control-solid"
                                                        name="versions"
                                                        id="zonely_tagify_1_
                                                        [% server:request_id_detail %]
                                                        "
                                                        value="
                                                        [% server:value_get_product_final %]
                                                        "
                                                        placeholder="[% text:example %]: 1.21.1, 1.20.6">
                                                    <small class="form-text text-muted">[% text:maximum_for %]</small>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="form-group mb-6">
                                                    <label for="zonely_tagify_2_
                                                        [% server:request_id_summary %]
                                                        " class="form-label">[% text:seo %]</label>
                                                    <input
                                                        class="form-control form-control-solid"
                                                        name="tags"
                                                        value="
                                                        [% server:value_get_product_detail %]
                                                        "
                                                        id="zonely_tagify_2_
                                                        [% server:request_id_current %]
                                                        "
                                                        placeholder="[% _("minecraft, survival, economy…") %]">
                                                    <small class="form-text text-muted">[% text:maximum_for_alternate %]</small>
                                                </div>
                                            </div>
                                            <div class="col-xl-6">
                                                <div class="form-group mb-6">
                                                    <div class="input-group">
                                                        <span class="input-group-text">[% text:product_copy_product_copy_message %]</span>
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="gamemodesInput"
                                                            name="gamemodes"
                                                            value="
                                                            [% server:value_get_product_summary %]
                                                            "
                                                            placeholder="[% text:example %]: Creative, Survival, Spectator"
                                                            aria-describedby="gmHelp">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-6">
                                                    <div class="input-group">
                                                        <span class="input-group-text">[% text:product_copy_product_copy_product_copy_message %]</span>
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="forkInput"
                                                            name="fork"
                                                            value="
                                                            [% server:value_get_product_current %]
                                                            "
                                                            placeholder="[% text:example %]: Paper, Purpur, Spigot"
                                                            aria-describedby="forkHelp">
                                                    </div>
                                                </div>
                                            </div>

                                        [% server:end_if_product_update_secondary %]

                                        [% server:if_addons_smm_panel_1_alternate %]

                                            [% server:prepare_provider_options_endpoint %]

                                            <div
                                                class="row g-4"
                                                id="provider-select-update-root"
                                                data-selected-service-type="
                                                [% server:value_selected_service_type %]
                                                "
                                                data-selected-provider-id="
                                                [% server:value_selected_provider_id %]
                                                "
                                                data-selected-provider-service-id="
                                                [% server:value_selected_provider_service_id %]
                                                "
                                                data-selected-min-quantity="
                                                [% server:value_selected_min_quantity %]
                                                "
                                                data-selected-max-quantity="
                                                [% server:value_selected_max_quantity %]
                                                "
                                                >
                                                <div class="col-12">
                                                    <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                    <select class="form-select" name="service_type">
                                                        <option value="manual"
                                                            [% server:value_selected_service_type_primary %]
                                                            >[% text:manually %]</option>
                                                        <option value="provider"
                                                            [% server:value_selected_service_type_secondary %]
                                                            >[% text:provider %]</option>
                                                    </select>
                                                </div>

                                                <div class="col-12 d-none" data-role="provider-wrapper">
                                                    <label class="form-label">[% text:provider %]</label>
                                                    <select class="form-select" name="provider_id">
                                                        <option value="">[% text:select_tertiary %]</option>
                                                    </select>
                                                </div>

                                                <div class="col-12 d-none" data-role="service-wrapper">
                                                    <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                    <select class="form-select" name="provider_service_id">
                                                        <option value="">[% text:previously_select %]</option>
                                                    </select>
                                                </div>

                                                <div class="col-12 d-none" data-role="limits-wrapper">
                                                    <div class="row g-4">
                                                        <div class="col-md-6 col-12">
                                                            <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                            <input type="number" min="0" step="1" class="form-control" name="min_quantity" value="
                                                                [% server:value_selected_min_quantity_primary %]
                                                                " readonly>
                                                        </div>
                                                        <div class="col-md-6 col-12">
                                                            <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                            <input type="number" min="0" step="1" class="form-control" name="max_quantity" value="
                                                                [% server:value_selected_max_quantity_primary %]
                                                                " readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            [% script "Scripts/Store/product_update.php" bundle="search_primary" %]

                                        [% server:end_if_product_update_alternate %]
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="fiyat-digital2" role="tabpanel">
                                    <div class="form-group row mb-6">
                                        <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %] <span
                                            class="text-danger">*</span></label>
                                        <select id="selectPaidFree_
                                            [% server:request_id_next %]
                                            " class="form-control" data-zonely-select2="true" data-minimum-results-for-search="-1" name="paidFreeStatuses">
                                            <option></option>
                                            <option value="0"
                                                [% server:value_get_product_next %]
                                                >[% text:advertising_package_update_message_alternate %]</option>

                                            [% server:if_addons_smm_panel_1_additional %]
                                                <option value="1"
                                                    [% server:value_get_product_previous %]
                                                    >[% text:free %]</option>

                                            [% server:end_if_product_update_additional %]
                                        </select>
                                    </div>

                                    <div id="urlInputBlock_
                                        [% server:request_id_previous %]
                                        " style="
                                        [% server:additional_value_get_product %]
                                        ">
                                        <div class="form-group row mb-6">
                                            <label class="form-label">[% text:product_url %]</label>
                                            <input type="url" id="inputUrl" class="form-control" name="downloadURL" value="
                                                [% server:extended_additional_value_get_product %]
                                                " placeholder="[% text:url_enter_tertiary %]">
                                        </div>
                                    </div>
                                    <div id="paidFields_
                                        [% server:additional_request_id %]
                                        " style="
                                        [% server:extended_extended_additional_value_get_product %]
                                        ">
                                        <div class="product-price-modern-card mb-6">
                                            <div class="form-group row mb-4">
                                                <label class="form-label">[% text:price %]</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="number" id="inputPrice" class="form-control product-price-input" name="price" min="0" step="0.01" placeholder="[% text:product_enter_alternate %]" value="
                                                        [% server:extended_extended_extended_additional_value_get_product %]
                                                        ">
                                                </div>
                                                <div class="product-price-help">[% text:empty_instead_with %]</div>
                                            </div>

                                            <div class="form-group row mb-4">
                                                <label class="form-label">[% text:duet_user_update_message %]</label>
                                                <select id="selectDiscountStatus_
                                                    [% server:extended_additional_request_id %]
                                                    " class="form-control" data-zonely-select2="true" data-minimum-results-for-search="-1" name="discountStatus">
                                                    <option></option>
                                                    <option value="0"
                                                        [% server:extended_extended_extended_extended_additional_value_get_product %]
                                                        >[% text:none %]</option>
                                                    <option value="1"
                                                        [% server:extended_extended_extended_extended_extended_additional_value_get_product %]
                                                        >[% text:available %]</option>
                                                </select>
                                            </div>

                                            <div class="product-price-preview" data-price-preview="main"></div>
                                        </div>
                                        <div id="discountBlock_
                                            [% server:extended_extended_additional_request_id %]
                                            " style="
                                            [% server:extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                            ">
                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:price_additional %]</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="number" id="inputDiscountedPrice" class="form-control" name="discountedPrice" placeholder="[% text:product_copy_product_copy_enter %]" value="
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                        ">

                                                </div>
                                            </div>
                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                <select id="selectDiscountDurationStatus_
                                                    [% server:extended_extended_extended_additional_request_id %]
                                                    " class="form-control" data-zonely-select2="true" data-minimum-results-for-search="-1" name="discountDurationStatus">
                                                    <option></option>
                                                    <option value="0"
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                        >[% text:unlimited %]</option>
                                                    <option value="1"
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                        >[% text:timed %]</option>
                                                </select>
                                            </div>

                                            [% script "Scripts/Store/product_update.php" bundle="runtime_secondary" %]

                                            <div id="discountDurationBlock_
                                                [% server:extended_extended_extended_extended_additional_request_id %]
                                                " style="
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                ">
                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:date %]</label>
                                                    <div class="input-group">
                                                        <input class="form-control form-control-solid" value="
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                            " placeholder="[% text:click_placeholder %]!" name="discountDuration" id="zonely_datepicker_2
                                                            [% server:extended_extended_extended_extended_extended_additional_request_id %]
                                                            " />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="limit-digital2" role="tabpanel">
                                    <div class="form-group row mb-6">
                                        <label class="form-label">[% text:stock_status %]</label>
                                        <select id="selectStockStatus2_
                                            [% server:extended_extended_extended_extended_extended_extended_additional_request_id %]
                                            " class="form-control" data-zonely-select2="true" data-minimum-results-for-search="-1" name="stockStatus">
                                            <option></option>
                                            <option value="-1"
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                >[% text:permanent %]</option>
                                            <option value="0"
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                >[% text:none %]</option>
                                            <option value="1"
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                                >[% text:available %]</option>
                                        </select>
                                    </div>
                                    <div
                                        class="form-group row mb-6"
                                        id="stockBlock_
                                        [% server:extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                        " style="
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                        ">
                                        <label class="form-label">[% text:quantity %]</label>
                                        <input
                                            type="number"
                                            id="stockQuantity"
                                            name="stock"
                                            class="form-control"
                                            min="0"
                                            value="
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                            "
                                            placeholder="[% text:stock_count_enter %]" />
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="images-digital2" role="tabpanel">

                                    [% server:prepare_product2 %]
                                    <div class="form-group row mb-6">
                                        <label class="form-label">[% text:images_alternate %]</label>
                                        <div class="fv-row">
                                            <input type="hidden" name="resimler" id="dosyaListesiHidden2">
                                            <div class="dropzone" id="zonely_dropzonejs_example_2">
                                                <div class="dz-message needsclick">
                                                    <i class="ki-duotone ki-file-up fs-3x text-primary"><span class="path1"></span><span class="path2"></span></i>
                                                    <div class="ms-4">
                                                        <h3 class="fs-5 fw-bold text-gray-900 mb-1">[% text:here_or %]</h3>
                                                        <span class="fs-7 fw-semibold text-gray-500">[% text:unlimited_image_can_upload %]</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="videos-digital2" role="tabpanel">
                                    <div class="form-group row mb-6">
                                        <div class="col-sm-12">
                                            <div class="table-responsive">
                                                <table id="myCustomTableYoutube_
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                    " class="table table-sm table-hover table-nowrap array-table">
                                                    <thead>
                                                        <tr>
                                                            <th>[% text:url_tertiary %]</th>
                                                            <th>[% text:image_url %]</th>
                                                            <th class="text-center pt-0 pb-0 align-middle"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        [% server:prepare_some_array %]

                                                        [% server:loop_foreach_some_array_as_key_value %]

                                                            [% server:prepare_some_array2 %]

                                                            [% server:loop_foreach_some_array2_as_key_values %]

                                                                [% server:if_value_id_values_id %]
                                                                    <tr>
                                                                        <td>
                                                                            <input type="text" class="form-control" value="
                                                                                [% server:value_values %]
                                                                                " name="tableDataYoutube[]" placeholder="[% text:url_enter_additional %]">
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" class="form-control" value="
                                                                                [% server:value_value %]
                                                                                " name="videoImageUrls[]" placeholder="[% text:image_url_enter %]">
                                                                        </td>
                                                                        <td class="text-end align-middle">
                                                                            <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItemYoutube_
                                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                                                ">
                                                                                [% text:delete %]
                                                                            </button>
                                                                            <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItemYoutube_
                                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                                                ">
                                                                                [% text:add %]
                                                                            </button>
                                                                        </td>
                                                                    </tr>

                                                                [% server:end_if_product_update_extended %]

                                                            [% server:end_loop_product_update %]

                                                        [% server:end_loop_product_update_primary %]
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="required-digital2" role="tabpanel">
                                    <div class="form-group row mb-6">
                                        <label class="form-label">[% text:requirements %]</label>
                                        <textarea id="textareaContent2" class="form-control form-control-solid" name="entry" maxlength="155" placeholder="[% text:product_variant %]" rows="5">
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                        </textarea>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="variants-digital2" role="tabpanel">
                                    <input type="hidden" name="variantIDs" data-sales-input="variants" value="
                                        [% server:value_zonely_decode_product_sales_value %]
                                        ">
                                    <div data-sales-list="variants"></div>
                                </div>
                                <div class="tab-pane fade" id="questions-digital2" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center gap-3 mb-5">
                                        <h4 class="fw-bolder mb-0">[% text:questions %]</h4>
                                        <button type="button" class="btn btn-sm btn-light" data-sales-add="question">[% text:question_add %]</button>
                                    </div>
                                    <input type="hidden" name="productQuestions" data-sales-input="questions" value="
                                        [% server:value_zonely_decode_product_sales_value_primary %]
                                        ">
                                    <div data-sales-list="questions"></div>
                                </div>
                                <div class="tab-pane fade" id="extras-digital2" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center gap-3 mb-5">
                                        <h4 class="fw-bolder mb-0">[% text:extra_services %]</h4>
                                        <button type="button" class="btn btn-sm btn-light" data-sales-add="extra">[% text:service_add %]</button>
                                    </div>
                                    <input type="hidden" name="extraServices" data-sales-input="extras" value="
                                        [% server:value_zonely_decode_product_sales_value_secondary %]
                                        ">
                                    <div data-sales-list="extras"></div>
                                </div>
                            </div>
                        </div>

                        [% script "Scripts/Store/product_update.php" bundle="initialize" %]

                    </div>
                    <div id="formMinecraft2" style="display: none;">
                        <div class="form-group row mb-6">
                            <label for="selectCategoryIDMinecraft2" class="col-sm-2 col-form-label">[% text:category %]:</label>
                            <div class="col-sm-10">
                                <div class="product-categories">

                                    [% server:prepare_stmt_primary %]
                                    <select id="selectCategoryIDMinecraft2" name="categoryID"
                                        class="form-select form-select-solid product-select"
                                        data-control="select2">

                                        [% server:run_product_update_primary %]
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="maintype2" class="col-sm-2 col-form-label">[% text:appeals_copy_message %]:</label>
                            <div class="col-sm-10">
                                <div class="product-categories">
                                    <select id="maintype2" class="form-control product-fixed-type" name="maintype2" disabled>
                                        <option value="1"
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                            >[% text:product_other %]</option>
                                        <option value="3"
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                            >[% text:skin_secondary %]</option>
                                        <option value="2"
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                            >[% text:skin_alternate %]</option>
                                        <option value="4"
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                                            >[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div id="normalurunproduct2"
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                            >
                            <div id="comparisonWrapper2" class="zonely-comparison-wrapper" style="display: none;" hidden>
                                <div class="zonely-comparison-toolbar">
                                    <div class="zonely-comparison-title">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</div>
                                    <button type="button" id="addFeatureRow2" class="btn btn-sm btn-light-primary">[% text:product_copy_message_additional %] [% text:add %]</button>
                                </div>
                                <div class="zonely-comparison-body">
                                    <div id="comparisonContent2" class="zonely-comparison-content"></div>
                                </div>
                                <input type="hidden" name="comparisonFeatures2" id="comparisonFeatures2">
                            </div>
                            <div id="minecraftProductContainer">
                                <ul id="sortableProducts2" class="list-unstyled zonely-product-grid"></ul>

                                <button type="button" id="addProduct2" class="btn btn-light-primary mt-3">
                                    [% text:product_add %]
                                </button>
                            </div>
                        </div>

                        [% server:prepare_skin_data %]
                        <div id="tekliskinProduct2"
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                            >
                            <div class="border rounded p-4 mb-3 card col-12">
                                <div class="d-flex justify-content-between mb-2 align-items-center">
                                    <strong>[% text:skin_secondary %]</strong>
                                </div>
                                <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-oneskin" role="tablist">
                                    <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#genel2-oneskin" role="tab">[% text:general %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#fiyat2-oneskin" role="tab">[% text:crates_update_message %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#limit2-oneskin" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="genel2-oneskin" role="tabpanel">
                                        <div class="row g-4 d-flex align-items-center">
                                            <div class="col-md-7">
                                                <div class="mb-3">
                                                    <label class="form-label">[% text:product_name %]</label>
                                                    <input type="text" name="oneskins[name]" class="form-control" value="
                                                        [% server:extended_extended_additional_value_selected_skin_affiliation %]
                                                        " placeholder="[% text:product_name_enter_alternate %]">
                                                </div>
                                                <div class="form-group mb-5">
                                                    <label class="form-label fw-bold">[% text:skin_upload_type %]</label>
                                                    <select id="skinMode2" name="oneskins[type]" class="form-select form-select-solid">
                                                        <option value="file"
                                                            [% server:extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                            >[% text:upload_file %]</option>
                                                        <option value="name"
                                                            [% server:extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                            >[% text:upload_by_player_name %]</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-5
                                                    [% server:extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                    " id="nameInputGroup2">
                                                    <label class="form-label">[% text:player_name_alternate %]</label>
                                                    <input type="text" class="form-control" name="oneskins[mcname]" value="
                                                        [% server:extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                        " id="skinNameInput2" placeholder="[% text:license_skin_user_update_message %]: Zonely" />
                                                </div>
                                                <div class="form-group row mb-5" id="fileInputGroup2">
                                                    <label class="col-sm-5 col-form-label">[% text:skin_image_recommended %] <span class="text-danger">*</span></label>
                                                    <div class="col-sm-3">
                                                        <div class="image-input image-input-outline giveaways-image" style="width:100%;" data-zonely-image-input="true">
                                                            <div class="image-input-wrapper d-flex align-items-center giveaways-image" style="width: 100%; background-image: url(
                                                                [% server:value_skin_url %]
                                                                );"></div>

                                                            <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                data-zonely-image-input-action="change" data-bs-toggle="tooltip" title="[% text:change %]">
                                                                <i class="fa fa-edit"></i>
                                                                <input type="file" id="skinInput2" name="oneskins[image]" accept="image/*" hidden />
                                                                <input type="hidden" name="oneskins[image_remove]" />
                                                            </label>

                                                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" title="[% text:cancel_secondary %]">
                                                                <i class="fa fa-trash"></i>
                                                            </span>

                                                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                data-zonely-image-input-action="remove" data-bs-toggle="tooltip" title="[% text:remove_title %]">
                                                                <i class="fa fa-remove"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5 text-center">
                                                <div id="skin_container2" class="zonely-skin-preview-stage" data-skin-texture="[% server:value_skin_url %]"><span class="zonely-skin-preview-placeholder">[% _("3D skin yükleniyor...") %]</span></div>
                                                <div class="mt-4 d-flex justify-content-center gap-3" data-zonely-skin-animation-controls hidden>
                                                    <button type="button" class="btn btn-sm btn-light-warning" id="toggleWalk2" aria-pressed="true">[% _("Koşmayı durdur") %]</button>
                                                    <button type="button" class="btn btn-sm btn-light-success" id="toggleRotate2" aria-pressed="true">[% _("Dönmeyi durdur") %]</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <label class="form-label">[% text:credits_copy_message %]</label>
                                            <textarea class="form-control" name="oneskins[details]" id="productEditOneSkinDetails" data-toggle="textEditor">
                                                [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                            </textarea>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="fiyat2-oneskin" role="tabpanel">
                                        <div class="mb-3">
                                            <label>[% text:price %]</label>
                                            <input type="number" name="oneskins[price]" value="
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                " class="form-control product-price-input">
                                        </div>
                                        <div class="mb-3">
                                            <label>[% text:credits_copy_message_alternate %]</label>
                                            <select name="oneskins[discount_type]" class="form-control discount-type">
                                                <option value="none">[% text:none %]</option>
                                                <option value="unlimited"
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                    >[% text:unlimited %]</option>
                                                <option value="limited"
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                    >[% text:timed %]</option>
                                            </select>
                                            <input type="number" name="oneskins[discounted_price]" value="
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                " class="form-control mt-2 discount-value"
                                                placeholder="[% text:price_alternate %]"
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                >
                                            <input type="text" name="oneskins[discount_expiry]" value="
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                " class="form-control mt-2 discount-date-skin"
                                                placeholder="[% text:end_date_alternate %]"
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                >
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="limit2-oneskin" role="tabpanel">
                                        <div class="mb-3">
                                            <label>[% text:stock_status %]</label>
                                            <select name="oneskins[stock_type]" class="form-control stock-type">
                                                <option value="unlimited"
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                    >[% text:permanent %]</option>
                                                <option value="limited"
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                    >[% text:limited %]</option>
                                            </select>
                                            <input type="number" name="oneskins[stock]" class="form-control mt-2 stock-value" value="
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                " placeholder="[% text:stock_alternate %]"
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_selected_skin_affiliation %]
                                                >
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <div id="skinuyeligiProduct2"
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                            >
                            <div class="border rounded p-4 mb-3 card col-12">
                                <div class="d-flex justify-content-between mb-2 align-items-center">
                                    <strong>[% text:skin_alternate %]</strong>
                                </div>
                                <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-skin" role="tablist">
                                    <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#genel2-skin" role="tab">[% text:general %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#fiyat2-skin" role="tab">[% text:crates_update_message %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#limit2-skin" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="genel2-skin" role="tabpanel">
                                        <div class="row g-4 d-flex align-items-center">
                                            <div class="col-md-8">
                                                <div class="mb-3">
                                                    <label class="form-label">[% text:product_name %]</label>
                                                    <input type="text" name="skins[name]" class="form-control" value="
                                                        [% server:value_selected_skin_affiliation %]
                                                        " placeholder="[% text:product_name_enter_alternate %]">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group row mb-6 d-flex justify-content-end">
                                                    <div class="col-sm-10 mt-6">
                                                        <div id="image_input_0" class="image-input image-input-outline" style="width:100%;"
                                                            data-zonely-image-input="true">
                                                            <div class="image-input-wrapper d-flex align-items-center bg-light"
                                                                style="width: 100%; background: url(
                                                                [% server:value_selected_skin_affiliation_primary %]
                                                                );"></div>
                                                            <label
                                                                class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                data-zonely-image-input-action="change">
                                                                <i class="fa fa-edit"></i>
                                                                <input type="file" name="skins[image]" accept="image/*" hidden />
                                                                <input type="hidden" name="skins[image_remove]" />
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
                                            <textarea class="form-control" name="skins[details]" id="productEditSkinDetails" data-toggle="textEditor">
                                                [% server:value_selected_skin_affiliation_secondary %]
                                            </textarea>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="fiyat2-skin" role="tabpanel">
                                        <div class="mb-3">
                                            <label>[% text:price %]</label>
                                            <input type="number" name="skins[price]" value="
                                                [% server:value_selected_skin_affiliation_alternate %]
                                                " class="form-control product-price-input">
                                        </div>
                                        <div class="mb-3">
                                            <label>[% text:credits_copy_message_alternate %]</label>
                                            <select name="skins[discount_type]" class="form-control discount-type">
                                                <option value="none">[% text:none %]</option>
                                                <option value="unlimited"
                                                    [% server:value_selected_skin_affiliation_additional %]
                                                    >[% text:unlimited %]</option>
                                                <option value="limited"
                                                    [% server:value_selected_skin_affiliation_extended %]
                                                    >[% text:timed %]</option>
                                            </select>
                                            <input type="number" name="skins[discounted_price]" value="
                                                [% server:value_selected_skin_affiliation_fallback %]
                                                " class="form-control mt-2 discount-value"
                                                placeholder="[% text:price_alternate %]"
                                                [% server:value_selected_skin_affiliation_final %]
                                                >
                                            <input type="text" name="skins[discount_expiry]" value="
                                                [% server:value_selected_skin_affiliation_detail %]
                                                " class="form-control mt-2 discount-date-skin"
                                                placeholder="[% text:end_date_alternate %]"
                                                [% server:value_selected_skin_affiliation_summary %]
                                                >
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="limit2-skin" role="tabpanel">
                                        <div class="mb-3">
                                            <label>[% text:stock_status %]</label>
                                            <select name="skins[stock_type]" class="form-control stock-type">
                                                <option value="unlimited"
                                                    [% server:value_selected_skin_affiliation_current %]
                                                    >[% text:permanent %]</option>
                                                <option value="limited"
                                                    [% server:value_selected_skin_affiliation_next %]
                                                    >[% text:limited %]</option>
                                            </select>
                                            <input type="number" name="skins[stock]" class="form-control mt-2 stock-value" value="
                                                [% server:value_selected_skin_affiliation_previous %]
                                                " placeholder="[% text:stock_alternate %]"
                                                [% server:additional_value_selected_skin_affiliation %]
                                                >
                                        </div>
                                        <div class="mb-3">
                                            <label>[% text:timed %] [% text:product_copy_message_tertiary %]</label>
                                            <input type="number" name="skins[sale_duration]" value="
                                                [% server:extended_additional_value_selected_skin_affiliation %]
                                                " class="form-control" placeholder="[% text:example %]: 7">
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <div id="kozmetikProduct2"
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_product %]
                            >
                            <div class="border rounded p-4 mb-3 card col-12">
                                <div class="d-flex justify-content-between mb-2 align-items-center">
                                    <strong>[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</strong>
                                </div>
                                <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-cosmetic" role="tablist">
                                    <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#genel2-cosmetic" role="tab">[% text:general %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#fiyat2-cosmetic" role="tab">[% text:crates_update_message %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                        href="#limit2-cosmetic" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="genel2-cosmetic" role="tabpanel">
                                        <div class="row g-4 d-flex align-items-center" id="cosmetic-preview-wrapper2">
                                            <div class="col-md-8">
                                                <div class="mb-3">
                                                    <label class="cosmetic-select-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                    <select id="cosmetic-select" data-id="
                                                        [% server:value_selected_cosmetic %]
                                                        "
                                                        data-type="
                                                        [% server:value_selected_cosmetic_primary %]
                                                        " data-target="cosmetic-container" class="form-select"></select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">[% text:product_name %] [% text:popup_copy_message_alternate %]</label>
                                                    <input type="text" name="cosmetics[name]" value="
                                                        [% server:value_selected_cosmetic_secondary %]
                                                        " class="form-control" placeholder="[% text:product_name_enter_alternate %]">
                                                </div>
                                                <input type="hidden" name="cosmetics[selected]" id="cosmetics-selected2">
                                            </div>
                                            <div class="col-md-4 d-flex justify-content-center">
                                                <div id="cosmetic-container" data-id="
                                                    [% server:value_selected_cosmetic_alternate %]
                                                    "
                                                    data-type="
                                                    [% server:value_selected_cosmetic_additional %]
                                                    " class="cosmetic-container" style="position: relative; display:inline-block;  zoom:60%; height:400px; ">
                                                    <img id="lead-img"
                                                        src="/Files/Assets/img/lead.png"
                                                        alt="[% _("Lead") %]"
                                                        style="position:absolute; display:none; width:32px;height:78px;" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <label class="form-label">[% text:credits_copy_message %]</label>
                                            <textarea class="form-control" name="cosmetics[details]" id="productEditCosmeticDetails" data-toggle="textEditor">
                                                [% server:value_selected_cosmetic_extended %]
                                            </textarea>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="fiyat2-cosmetic" role="tabpanel">
                                        <div class="mb-3">
                                            <label>[% text:price %]</label>
                                            <input type="number" name="cosmetics[price]" value="
                                                [% server:value_selected_cosmetic_fallback %]
                                                " class="form-control product-price-input">
                                        </div>
                                        <div class="mb-3">
                                            <label>[% text:credits_copy_message_alternate %]</label>
                                            <select name="cosmetics[discount_type]" class="form-control discount-type">
                                                <option value="none">[% text:none %]</option>
                                                <option value="unlimited"
                                                    [% server:value_selected_cosmetic_final %]
                                                    >[% text:unlimited %]</option>
                                                <option value="limited"
                                                    [% server:value_selected_cosmetic_detail %]
                                                    >[% text:timed %]</option>
                                            </select>
                                            <input type="number" name="cosmetics[discounted_price]" value="
                                                [% server:value_selected_cosmetic_summary %]
                                                " class="form-control mt-2 discount-value"
                                                placeholder="[% text:price_alternate %]"
                                                [% server:value_selected_cosmetic_current %]
                                                >
                                            <input type="text" name="cosmetics[discount_expiry]" value="
                                                [% server:value_selected_cosmetic_next %]
                                                " class="form-control mt-2 discount-date-skin"
                                                placeholder="[% text:end_date_alternate %]"
                                                [% server:value_selected_cosmetic_previous %]
                                                >
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="limit2-cosmetic" role="tabpanel">
                                        <div class="mb-3">
                                            <label>[% text:stock_status %]</label>
                                            <select name="cosmetics[stock_type]" class="form-control stock-type">
                                                <option value="unlimited"
                                                    [% server:additional_value_selected_cosmetic %]
                                                    >[% text:permanent %]</option>
                                                <option value="limited"
                                                    [% server:extended_additional_value_selected_cosmetic %]
                                                    >[% text:limited %]</option>
                                            </select>
                                            <input type="number" name="cosmetics[stock]" class="form-control mt-2 stock-value" placeholder="[% text:stock_alternate %]"
                                                [% server:extended_extended_additional_value_selected_cosmetic %]
                                                >
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <input type="hidden" value="
                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                    " name="id">
                <input type="hidden" name="productType" id="productType2" value="[% server:value_current_product_type %]">

                <div class="card-footer d-flex justify-content-between sq-product-drawer-footer">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Store/product_update.php" bundle="initialize" %]

    [% script "Scripts/Store/product_update.php" bundle="data_table" %]

    [% server:prepare_servers %]

    [% script "Scripts/Store/product_update.php" bundle="search_secondary" %]

    [% server:prepare_skin_url %]


    [% script "Scripts/Store/product_update.php" bundle="runtime_additional" %]

[% server:end_if_product_update_fallback %]

[% script "Scripts/Store/product_update.php" bundle="drawer_runtime_primary" %]
