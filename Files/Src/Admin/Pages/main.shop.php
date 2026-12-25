[% server:prepare_settings %]

[% script "Scripts/Pages/main.shop.php" bundle="form_submit" %]

[% script "Scripts/Pages/main.shop.php" bundle="runtime" %]

[% style "Styles/Pages/main.shop.php" %]

[% server:if_get_target_product %]

    [% server:if_get_action_get_all %]
        [% server:if_shop_product_list %]
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3 flex-wrap sq-products-toolbar">
            <div class="btn-group products-view-toggle" role="group" aria-label="[% _("products-view-mode") %]">
                <button type="button" id="productsDefaultViewBtn" class="btn btn-light-primary active">[% text:default_alternate %]</button>
                <button type="button" id="productsTableViewBtn" class="btn btn-light">[% text:admin_main_shop_message %]</button>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn sq-products-add-button" id="categoriesButton" aria-controls="product-categories-container" data-ze-quick-create="1">
                                        <span aria-hidden="true">+</span>
                    <span>[% _("Kategori Ekle") %]</span>
                </button>
                <a href="/admin/shop/create" class="btn sq-products-add-button" id="drawer_products_add_button">
                    <span aria-hidden="true">+</span>
                    <span>[% text:product %] [% text:add %]</span>
                </a>
            </div>
        </div>
        <div class="card shadow-sm products-default-view" id="productsMainCard">
            <div class="card-header align-items-center d-none" id="productsCardHeader">
                <div class="shop-normal-header-main">

                    <div class="ze-normal-tabs" id="shopNormalTabs" role="tablist" aria-label="[% _("Ürün yönetimi") %]">
                        <button type="button" class="ze-normal-tab-btn is-active" id="shopProductsNormalTab" data-shop-normal-tab="products" role="tab" aria-pressed="true">
                            <i data-feather="package"></i>
                            <span>[% _("Ürünler") %]</span>
                        </button>
                        <button type="button" class="ze-normal-tab-btn" id="shopCategoriesNormalTab" data-shop-normal-tab="categories" role="tab" aria-pressed="false">
                            <i data-feather="folder"></i>
                            <span>[% _("Kategoriler") %]</span>
                        </button>
                    </div>
                </div>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div id="productsSearchWrap">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sonurunler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <div id="productsTableView" class="d-none">
                    <div class="ze-normal-pane" id="shopProductsNormalPane">
                        <table class="table table-row-bordered" id="sonurunler">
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
                                    <th>[% text:product %]</th>
                                    <th>[% text:category %]</th>
                                    <th>[% text:cost_alternate %]</th>
                                    <th>[% text:stock %]</th>
                                    <th>[% text:publish_date %]</th>
                                    <th class="min-w-100px">[% text:actions %]</th>
                                </tr>
                            </thead>
                            <tbody class="fw-bold text-gray-600 align-middle">
                            </tbody>
                        </table>
                    </div>
                    <div class="ze-normal-pane" id="shopCategoriesNormalPane" hidden>
                        <div id="product-categories-container" class="ze-normal-related-host" data-ze-inline-panel="1"></div>
                    </div>
                </div>
                <div id="productsDefaultView">
                    <div id="productsHierarchyTree"></div>
                </div>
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
                                    <p class="mt-3 fs-5">[% text:selected_products_delete_want_sure_question %]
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
        [% server:end_if_shop_editor %]
        [% server:if_shop_product_create %]
        <form id="productsForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_products_add" class="ze-admin-drawer sq-product-drawer zpm-product-popup" data-zonely-product-mode="minecraft" role="dialog" aria-modal="true" aria-label="[% _("Ürün ekle") %]" aria-hidden="true" tabindex="-1" hidden>
                <div class="card rounded-0 w-100 sq-product-drawer-shell">
                    <div class="card-header pe-5 sq-product-drawer-header">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <span class="fs-4 fw-bolder text-gray-900 me-1 lh-1 zpm-modal-title" data-product-popup-title>[% text:product_add %]</span>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_products_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <i class="fa fa-times" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y sq-product-drawer-body">
                        <div class="mb-8 sq-product-type-switch" role="tablist" aria-label="[% _("Ürün tipi") %]" hidden>
                            <button type="button" id="btnSoftware" class="btn btn-lg btn-primary" data-product-type-switch="software" role="tab" aria-selected="true">[% text:product_copy_message_variant %]</button>
                            <button type="button" id="btnMinecraft" class="btn btn-lg btn-outline-secondary" data-product-type-switch="minecraft" role="tab" aria-selected="false">[% text:game_in_game_alternate %]</button>
                        </div>
                        <div id="formSoftware">
                            <div class="form-group row mb-6">
                                <label for="selectCategoryIDSoftware" class="col-sm-2 col-form-label">[% text:category %]:</label>
                                <div class="col-sm-10">
                                    <div class="product-categories">

                                        [% server:prepare_stmt %]
                                        <select id="selectCategoryIDSoftware" name="categoryIDs"
                                            class="form-select form-select-solid product-select"
                                            data-control="select2">

                                            [% server:run_admin_main_shop %]
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="border rounded p-4 mb-3 card col-12" data-product-sales-scope id="product_sales_digital_add">
                                <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-digital" role="tablist">
                                    <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#genel-digital" role="tab">[% text:general %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#fiyat-digital" role="tab">[% text:crates_update_message %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#limit-digital" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#variants-digital" role="tab">[% text:variants %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#questions-digital" role="tab">[% text:questions %]</button></li>
                                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                        data-bs-toggle="tab" href="#extras-digital" role="tab">[% text:extra_services %]</button></li>

                                    [% server:if_addons_smm_panel_1 %]
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                            data-bs-toggle="tab" href="#images-digital" role="tab">[% text:product_copy_message_other %]</button></li>
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted"
                                            data-bs-toggle="tab" href="#videos-digital" role="tab">[% text:videos %]</button></li>

                                    [% server:end_if_admin_main_shop %]
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="genel-digital" role="tabpanel">
                                        <div class="row g-4 d-flex align-items-center">
                                            <div class="col-md-8">

                                                [% server:if_addons_smm_panel_1_primary %]
                                                    <div class="form-group row mb-6">
                                                        <label class="form-label">[% text:developer %] <span
                                                            class="text-danger">*</span></label>
                                                        <select class="form-select form-select-transparent" name="developerID" data-placeholder="..."
                                                            id="zonely_docs_select2_users">
                                                            <option></option>
                                                        </select>
                                                    </div>

                                                [% server:else_admin_main_shop %]
                                                    <input type="hidden" name="developerID" value="1" />

                                                [% server:end_if_admin_main_shop_primary %]
                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:product_name %] <span
                                                        class="text-danger">*</span></label>
                                                    <input type="text" id="productAddName" class="form-control" name="name" placeholder="[% text:product_enter_secondary %]">
                                                </div>
                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:product_additional %] <span
                                                        class="text-danger">*</span></label>
                                                    <input type="text" id="productAddInit" class="form-control" name="init"
                                                        placeholder="[% text:product_enter_tertiary %]">
                                                </div>

                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:product_extended %] <span
                                                        class="text-danger">*</span></label>
                                                    <input type="text" id="productAddDetails" class="form-control" name="details" value="
                                                        [% server:value_get_product %]
                                                        " placeholder="[% text:product_enter_tertiary %]">
                                                </div>

                                                <div class="form-group row mb-6" id="rolesPickerWrap">
                                                    <label class="form-label">[% text:roles %]</label>
                                                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                                        <select id="rolesSelectOne" class="form-select form-select-sm"></select>
                                                        <button type="button" class="btn btn-light btn-sm" id="btnToggleAll">[% text:select_extended %]</button>
                                                        <span id="allSelectedHint" class="badge bg-secondary-subtle text-dark-emphasis d-none">[% text:product_copy_message_secondary %]</span>
                                                    </div>
                                                    <div id="rolesPicked" class="d-flex flex-wrap gap-2"></div>
                                                </div>

                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-6 d-flex justify-content-center">
                                                    <div class="mt-6 w-100">
                                                        <div class="image-input image-input-outline giveaways-image"
                                                            data-zonely-image-input="true"
                                                            style="background-image: none">
                                                            <div class="image-input-wrapper d-flex align-items-center giveaways-image"
                                                                style="width: 100%;height: 200px;background: none;"></div>
                                                            <label
                                                                class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                                                title="[% text:change %]">
                                                                <i class="fa fa-edit"></i>
                                                                <input type="file" name="image" value="" accept="image/*" />
                                                                <input type="hidden" name="avatar_remove" />
                                                            </label>
                                                            <span
                                                                class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                                                title="[% text:cancel_secondary %]">
                                                                <i class="fa fa-trash"></i>
                                                            </span>
                                                            <span
                                                                class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                                                title="[% text:remove_title %]">
                                                                <i class="fa fa-remove"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <label class="form-label">[% text:credits_copy_message %]</label>
                                            <textarea id="textareaDetails" class="form-control" data-toggle="textEditor" name="contents"
                                                placeholder="[% text:product_copy_enter %]"></textarea>
                                        </div>
                                        <div class="row g-4 mt-3 justify-content-between">

                                            [% server:if_addons_smm_panel_1_secondary %]

                                                [% server:prepare_provider_options_endpoint %]

                                                <div class="row g-4" id="provider-select-root">
                                                    <div class="col-12">
                                                        <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                        <select class="form-select" name="service_type">
                                                            <option value="manual">[% text:manually %]</option>
                                                            <option value="provider">[% text:provider %]</option>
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
                                                                <input type="number" min="0" step="1" class="form-control" name="min_quantity" value="" readonly>
                                                            </div>
                                                            <div class="col-md-6 col-12">
                                                                <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                                <input type="number" min="0" step="1" class="form-control" name="max_quantity" value="" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                [% script "Scripts/Pages/main.shop.php" bundle="search" %]

                                            [% server:end_if_admin_main_shop_secondary %]

                                            [% server:if_addons_smm_panel_1_alternate %]
                                                <div class="col-xl-6">
                                                    <div class="form-group mb-6">
                                                        <label for="zonely_tagify_1" class="form-label">[% text:product_copy_message_fallback %]</label>
                                                        <input
                                                            class="form-control form-control-solid"
                                                            name="versions"
                                                            id="zonely_tagify_1"
                                                            placeholder="[% text:example %]: 1.21.1, 1.20.6">
                                                        <small class="form-text text-muted">[% text:maximum_for %]</small>
                                                    </div>
                                                </div>
                                                <div class="col-xl-6">
                                                    <div class="form-group mb-6">
                                                        <label for="zonely_tagify_2" class="form-label">[% text:seo %]</label>
                                                        <input
                                                            class="form-control form-control-solid"
                                                            name="tags"
                                                            id="zonely_tagify_2"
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
                                                                placeholder="[% text:example %]: Paper, Purpur, Spigot"
                                                                aria-describedby="forkHelp">
                                                        </div>
                                                    </div>

                                                </div>

                                            [% server:end_if_admin_main_shop_alternate %]
                                        </div>

                                    </div>
                                    <div class="tab-pane fade" id="fiyat-digital" role="tabpanel">
                                        <div class="form-group row mb-6">
                                            <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %] <span
                                                class="text-danger">*</span></label>
                                            <select id="selectPaidFree" class="form-control" data-toggle="select" data-minimum-results-for-search="-1" name="paidFreeStatus">

                                                [% server:if_addons_smm_panel_1_additional %]
                                                    <option value="1">[% text:free %]</option>

                                                [% server:end_if_admin_main_shop_additional %]
                                                <option value="0">[% text:advertising_package_update_message_alternate %]</option>
                                            </select>
                                        </div>

                                        [% server:if_addons_smm_panel_1_extended %]
                                            <div id="urlInputBlock">
                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:product_url %]</label>
                                                    <input type="url" id="inputUrl" class="form-control" name="downloadURL" placeholder="[% text:url_enter_tertiary %]">
                                                </div>
                                            </div>

                                        [% server:end_if_admin_main_shop_extended %]
                                        <div id="paidFields" style="display: none;">
                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:price %]</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="number" id="inputPrice" class="form-control" name="price" placeholder="[% text:product_enter_alternate %]">

                                                </div>
                                            </div>

                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:duet_user_update_message %]</label>
                                                <select id="selectDiscountStatus" class="form-control" data-toggle="select" data-minimum-results-for-search="-1" name="discountStatus">
                                                    <option value="0">[% text:none %]</option>
                                                    <option value="1">[% text:available %]</option>
                                                </select>
                                            </div>
                                            <div id="discountBlock" style="display: none;">
                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:price_additional %]</label>
                                                    <div class="input-group input-group-merge">
                                                        <input type="number" id="inputDiscountedPrice" class="form-control" name="discountedPrice" placeholder="[% text:product_copy_product_copy_enter %]">

                                                    </div>
                                                </div>
                                                <div class="form-group row mb-6">
                                                    <label class="form-label">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                    <select id="selectDiscountDurationStatus" class="form-control" data-toggle="select" data-minimum-results-for-search="-1" name="discountDurationStatus">
                                                        <option value="0">[% text:unlimited %]</option>
                                                        <option value="1">[% text:timed %]</option>
                                                    </select>
                                                </div>

                                                [% script "Scripts/Pages/main.shop.php" bundle="runtime_primary" %]

                                                <div id="discountDurationBlock" style="display: none;">
                                                    <div class="form-group row mb-6">
                                                        <label class="form-label">[% text:date %]</label>
                                                        <div class="input-group input-group-merge">
                                                            <input id="zonely_datepicker_2" class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" name="discountDuration" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-pane fade" id="limit-digital" role="tabpanel">
                                        <div class="form-group row mb-6">
                                            <label class="form-label">[% text:stock_status %]</label>
                                            <select
                                                id="selectStockStatus"
                                                class="form-control"
                                                data-toggle="select"
                                                data-minimum-results-for-search="-1">
                                                <option value="" selected>[% text:permanent %]</option>
                                                <option value="0">[% text:none %]</option>
                                                <option value="1">[% text:available %]</option>
                                            </select>
                                        </div>
                                        <div
                                            class="form-group row mb-6"
                                            id="stockQuantityGroup"
                                            style="display: none;">
                                            <label class="form-label">[% text:quantity %]</label>
                                            <input
                                                type="number"
                                                id="stockQuantity"
                                                name="stock"
                                                class="form-control"
                                                min="0"
                                                placeholder="[% text:stock_count_enter %]" />
                                        </div>
                                    </div>

                                    [% server:if_addons_smm_panel_1_fallback %]
                                        <div class="tab-pane fade" id="images-digital" role="tabpanel">
                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:images_alternate %]</label>
                                                <div class="fv-row">
                                                    <input type="hidden" name="resimler" id="dosyaListesiHidden">
                                                    <div class="dropzone" id="zonely_dropzonejs_example_1">
                                                        <div class="dz-message needsclick">
                                                            <i class="ki-duotone ki-file-up fs-3x text-primary"><span class="path1"></span><span class="path2"></span></i>

                                                            <div class="ms-4">
                                                                <h3 class="fs-5 fw-bold text-gray-900 mb-1">[% text:here_or_for %]</h3>
                                                                <span class="fs-7 fw-semibold text-gray-500">[% text:unlimited_image_can_upload %]</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="videos-digital" role="tabpanel">
                                            <div class="form-group row mb-6">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="myCustomTableYoutube" class="table table-sm table-hover table-nowrap array-table">
                                                            <thead>
                                                                <tr>
                                                                    <th>[% text:url_tertiary %]</th>
                                                                    <th>[% text:image_url %]</th>
                                                                    <th class="text-center pt-0 pb-0 align-middle"></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>
                                                                        <input type="text" class="form-control" name="tableDataYoutube[]" placeholder="[% text:url_enter_additional %]">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" class="form-control" name="videoImageUrls[]" placeholder="[% text:image_url_enter %]">
                                                                    </td>
                                                                    <td class="text-center align-middle">
                                                                        <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItemYoutube">
                                                                            [% text:delete %]
                                                                        </button>
                                                                        <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItemYoutube">
                                                                            [% text:add %]
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="required-digital" role="tabpanel">
                                            <div class="form-group row mb-6">
                                                <label class="form-label">[% text:requirements %]</label>
                                                <textarea id="textareadesc" class="form-control form-control-solid" data-toggle="textEditor" name="entry" maxlength="155" placeholder="[% text:product_variant %]" rows="5"></textarea>
                                            </div>
                                        </div>

                                    [% server:end_if_admin_main_shop_fallback %]
                                    <div class="tab-pane fade" id="variants-digital" role="tabpanel">
                                        <input type="hidden" name="variantIDs" data-sales-input="variants" value="[]">
                                        <div data-sales-list="variants"></div>
                                    </div>
                                    <div class="tab-pane fade" id="questions-digital" role="tabpanel">
                                        <div class="d-flex justify-content-between align-items-center gap-3 mb-5">
                                            <h4 class="fw-bolder mb-0">[% text:questions %]</h4>
                                            <button type="button" class="btn btn-sm btn-light" data-sales-add="question">[% text:question_add %]</button>
                                        </div>
                                        <input type="hidden" name="productQuestions" data-sales-input="questions" value="[]">
                                        <div data-sales-list="questions"></div>
                                    </div>
                                    <div class="tab-pane fade" id="extras-digital" role="tabpanel">
                                        <div class="d-flex justify-content-between align-items-center gap-3 mb-5">
                                            <h4 class="fw-bolder mb-0">[% text:extra_services %]</h4>
                                            <button type="button" class="btn btn-sm btn-light" data-sales-add="extra">[% text:service_add %]</button>
                                        </div>
                                        <input type="hidden" name="extraServices" data-sales-input="extras" value="[]">
                                        <div data-sales-list="extras"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        [% script "Scripts/Pages/main.shop.php" bundle="initialize" %]

                        <div id="formMinecraft" style="display: none;" data-zonely-lazy-product-branch="minecraft">
                            <template id="formMinecraftTemplate">
                            <div class="form-group row mb-6">
                                <label for="selectCategoryIDMinecraft" class="col-sm-2 col-form-label">[% text:category %]:</label>
                                <div class="col-sm-10">
                                    <div class="product-categories">

                                        [% server:prepare_stmt_primary %]
                                        <select id="selectCategoryIDMinecraft" name="categoryID"
                                            class="form-select form-select-solid product-select"
                                            data-control="select2">

                                            [% server:run_admin_main_shop_primary %]
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row mb-6 ze-product-type-field">
                                <label for="maintype" class="col-sm-2 col-form-label">[% text:appeals_copy_message %]:</label>
                                <div class="col-sm-10">
                                    <div class="product-categories">
                                        <select id="maintype" class="form-control" data-toggle="select" data-minimum-results-for-search="-1" name="maintype">
                                            <option value="1">[% text:product_other %]</option>
                                            <option value="3">[% text:skin_secondary %]</option>
                                            <option value="2">[% text:skin_alternate %]</option>
                                            <option value="4">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div id="normalurunproduct">

                                <div id="comparisonWrapper" class="zonely-comparison-wrapper" style="display: none;" hidden>
                                    <div class="zonely-comparison-toolbar">
                                        <div class="zonely-comparison-title">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</div>
                                        <button type="button" id="addFeatureRow" class="btn btn-sm btn-light-primary">[% text:product_copy_message_additional %] [% text:add %]</button>
                                    </div>
                                    <div class="zonely-comparison-body">
                                        <div id="comparisonContent" class="zonely-comparison-content"></div>
                                    </div>
                                    <input type="hidden" name="comparisonFeatures" id="comparisonFeatures">
                                </div>
                                <div id="minecraftProductContainer">
                                    <ul id="sortableProducts" class="list-unstyled zonely-product-grid"></ul>

                                    <button type="button" id="addProduct" class="btn btn-light-primary mt-3">
                                        [% text:product_add %]
                                    </button>
                                </div>

                            </div>

                            <div id="tekliskinProduct" style="display: none;">
                                <div class="border rounded p-4 mb-3 card col-12">
                                    <div class="d-flex justify-content-between mb-2 align-items-center">
                                        <strong>[% text:skin_secondary %]</strong>
                                    </div>
                                    <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-oneskin" role="tablist">
                                        <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#genel-oneskin" role="tab">[% text:general %]</button></li>
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#fiyat-oneskin" role="tab">[% text:crates_update_message %]</button></li>
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#limit-oneskin" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="genel-oneskin" role="tabpanel">
                                            <div class="row g-4 d-flex align-items-center">
                                                <div class="col-md-7">
                                                    <div class="mb-3">
                                                        <label class="form-label">[% text:product_name %]</label>
                                                        <input type="text" name="oneskins[name]" class="form-control" placeholder="[% text:product_name_enter_alternate %]">
                                                    </div>
                                                    <div class="form-group mb-5">
                                                        <label class="form-label fw-bold">[% text:skin_upload_type %]</label>
                                                        <select id="skinMode1" name="oneskins[type]" class="form-select form-select-solid">
                                                            <option value="file">[% text:upload_file %]</option>
                                                            <option value="name">[% text:upload_by_player_name %]</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group mb-5 d-none" id="nameInputGroup1">
                                                        <label class="form-label">[% text:player_name_alternate %]</label>
                                                        <input type="text" class="form-control" name="oneskins[mcname]" id="skinNameInput1" placeholder="[% text:license_skin_user_update_message %]: Zonely" />
                                                    </div>
                                                    <div class="form-group row mb-5 " id="fileInputGroup1">
                                                        <label class="col-sm-5 col-form-label">[% text:skin_image_recommended %] <span class="text-danger">*</span></label>
                                                        <div class="col-sm-3">
                                                            <div class="image-input image-input-outline giveaways-image" style="width:100%;" data-zonely-image-input="true">
                                                                <div class="image-input-wrapper d-flex align-items-center giveaways-image" style="width: 100%; background-image: url(
                                                                    [% server:value_skin_url %]
                                                                    );"></div>

                                                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                                    data-zonely-image-input-action="change" data-bs-toggle="tooltip" title="[% text:change %]">
                                                                    <i class="fa fa-edit"></i>
                                                                    <input type="file" id="skinInput1" name="oneskins[image]" accept="image/*" hidden />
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
                                                    <div id="skin_container1" class="zonely-skin-preview-stage"><span class="zonely-skin-preview-placeholder">[% _("3D skin yükleniyor...") %]</span></div>
                                                    <div class="mt-4 d-flex justify-content-center gap-3" data-zonely-skin-animation-controls hidden>
                                                        <button type="button" class="btn btn-sm btn-light-warning" id="toggleWalk1" aria-pressed="true">[% _("Koşmayı durdur") %]</button>
                                                        <button type="button" class="btn btn-sm btn-light-success" id="toggleRotate1" aria-pressed="true">[% _("Dönmeyi durdur") %]</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <label class="form-label">[% text:credits_copy_message %]</label>
                                                <textarea class="form-control" name="oneskins[details]" id="productAddOneSkinDetails" data-toggle="textEditor"></textarea>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="fiyat-oneskin" role="tabpanel">
                                            <div class="mb-3">
                                                <label>[% text:price %]</label>
                                                <input type="number" name="oneskins[price]" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>[% text:credits_copy_message_alternate %]</label>
                                                <select name="oneskins[discount_type]" class="form-control discount-type">
                                                    <option value="none">[% text:none %]</option>
                                                    <option value="unlimited">[% text:unlimited %]</option>
                                                    <option value="limited">[% text:timed %]</option>
                                                </select>
                                                <input type="number" name="oneskins[discounted_price]" class="form-control mt-2 discount-value"
                                                    placeholder="[% text:price_alternate %]" style="display:none;">
                                                <input type="text" name="oneskins[discount_expiry]" class="form-control mt-2 discount-date-oneskin"
                                                    placeholder="[% text:end_date_alternate %]" style="display:none;">
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="limit-oneskin" role="tabpanel">
                                            <div class="mb-3">
                                                <label>[% text:stock_status %]</label>
                                                <select name="oneskins[stock_type]" class="form-control stock-type">
                                                    <option value="unlimited">[% text:permanent %]</option>
                                                    <option value="limited">[% text:limited %]</option>
                                                </select>
                                                <input type="number" name="oneskins[stock]" class="form-control mt-2 stock-value" placeholder="[% text:stock_alternate %]"
                                                    style="display:none;">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div id="skinuyeligiProduct" style="display: none;">
                                <div class="border rounded p-4 mb-3 card col-12">
                                    <div class="d-flex justify-content-between mb-2 align-items-center">
                                        <strong>[% text:skin_alternate %]</strong>
                                    </div>
                                    <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-skin" role="tablist">
                                        <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#genel-skin" role="tab">[% text:general %]</button></li>
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#fiyat-skin" role="tab">[% text:crates_update_message %]</button></li>
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#limit-skin" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="genel-skin" role="tabpanel">
                                            <div class="row g-4 d-flex align-items-center">
                                                <div class="col-md-8">
                                                    <div class="mb-3">
                                                        <label class="form-label">[% text:product_name %]</label>
                                                        <input type="text" name="skins[name]" class="form-control" placeholder="[% text:product_name_enter_alternate %]">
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
                                                <textarea class="form-control" name="skins[details]" id="productAddSkinDetails" data-toggle="textEditor"></textarea>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="fiyat-skin" role="tabpanel">
                                            <div class="mb-3">
                                                <label>[% text:price %]</label>
                                                <input type="number" name="skins[price]" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>[% text:credits_copy_message_alternate %]</label>
                                                <select name="skins[discount_type]" class="form-control discount-type">
                                                    <option value="none">[% text:none %]</option>
                                                    <option value="unlimited">[% text:unlimited %]</option>
                                                    <option value="limited">[% text:timed %]</option>
                                                </select>
                                                <input type="number" name="skins[discounted_price]" class="form-control mt-2 discount-value"
                                                    placeholder="[% text:price_alternate %]" style="display:none;">
                                                <input type="text" name="skins[discount_expiry]" class="form-control mt-2 discount-date-skin"
                                                    placeholder="[% text:end_date_alternate %]" style="display:none;">
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="limit-skin" role="tabpanel">
                                            <div class="mb-3">
                                                <label>[% text:stock_status %]</label>
                                                <select name="skins[stock_type]" class="form-control stock-type">
                                                    <option value="unlimited">[% text:permanent %]</option>
                                                    <option value="limited">[% text:limited %]</option>
                                                </select>
                                                <input type="number" name="skins[stock]" class="form-control mt-2 stock-value" placeholder="[% text:stock_alternate %]"
                                                    style="display:none;">
                                            </div>
                                            <div class="mb-3">
                                                <label>[% text:timed %] [% text:product_copy_message_tertiary %]</label>
                                                <input type="number" name="skins[sale_duration]" class="form-control" placeholder="[% text:example %]: 7">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            <div id="kozmetikProduct" style="display: none;">
                                <div class="border rounded p-4 mb-3 card col-12">
                                    <div class="d-flex justify-content-between mb-2 align-items-center">
                                        <strong>[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</strong>
                                    </div>
                                    <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-cosmetic" role="tablist">
                                        <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#genel-cosmetic" role="tab">[% text:general %]</button></li>
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#fiyat-cosmetic" role="tab">[% text:crates_update_message %]</button></li>
                                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                            href="#limit-cosmetic" role="tab">[% text:crates_update_message_alternate %]</button></li>
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="genel-cosmetic" role="tabpanel">
                                            <div class="row g-4 d-flex align-items-center" id="cosmetic-preview-wrapper">
                                                <div class="col-md-8">
                                                    <div class="mb-3">
                                                        <label class="cosmetic-select">[% text:product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_product_copy_message %]</label>
                                                        <select id="cosmetic-select" data-target="cosmetic-container" class="form-select"></select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">[% text:product_name %] [% text:popup_copy_message_alternate %]</label>
                                                        <input type="text" name="cosmetics[name]" class="form-control" placeholder="[% text:product_name_enter_alternate %]">
                                                    </div>
                                                    <input type="hidden" name="cosmetics[selected]" id="cosmetics-selected">
                                                </div>
                                                <div class="col-md-4 d-flex justify-content-center">
                                                    <div id="cosmetic-container" class="cosmetic-container" style="position: relative; display:inline-block;  zoom:60%; height:400px; ">
                                                        <img id="lead-img"
                                                            src="/Files/Assets/img/lead.png"
                                                            alt="[% _("Lead") %]"
                                                            style="position:absolute; display:none; width:32px;height:78px;" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-4">
                                                <label class="form-label">[% text:credits_copy_message %]</label>
                                                <textarea class="form-control" name="cosmetics[details]" id="productAddCosmeticDetails" data-toggle="textEditor"></textarea>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="fiyat-cosmetic" role="tabpanel">
                                            <div class="mb-3">
                                                <label>[% text:price %]</label>
                                                <input type="number" name="cosmetics[price]" class="form-control">
                                            </div>
                                            <div class="mb-3">
                                                <label>[% text:credits_copy_message_alternate %]</label>
                                                <select name="cosmetics[discount_type]" class="form-control discount-type">
                                                    <option value="none">[% text:none %]</option>
                                                    <option value="unlimited">[% text:unlimited %]</option>
                                                    <option value="limited">[% text:timed %]</option>
                                                </select>
                                                <input type="number" name="cosmetics[discounted_price]" class="form-control mt-2 discount-value"
                                                    placeholder="[% text:price_alternate %]" style="display:none;">
                                                <input type="text" name="cosmetics[discount_expiry]" class="form-control mt-2 discount-date-cosmetic"
                                                    placeholder="[% text:end_date_alternate %]" style="display:none;">
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="limit-cosmetic" role="tabpanel">
                                            <div class="mb-3">
                                                <label>[% text:stock_status %]</label>
                                                <select name="cosmetics[stock_type]" class="form-control stock-type">
                                                    <option value="unlimited">[% text:permanent %]</option>
                                                    <option value="limited">[% text:limited %]</option>
                                                </select>
                                                <input type="number" name="cosmetics[stock]" class="form-control mt-2 stock-value" placeholder="[% text:stock_alternate %]"
                                                    style="display:none;">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                            </template>
                        </div>

                        <input type="hidden" name="productType" id="productType" value="minecraft">

                    </div>
                    <div class="card-footer d-flex justify-content-between sq-product-drawer-footer">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                    </div>
                </div>
            </div>
        </form>
        [% server:end_if_shop_editor %]
        [% server:if_shop_product_list %]
        <div id="update-container"></div>
        <div id="copy-container"></div>
        <div id="categories-update-container"></div>
        <div id="categories-copy-container"></div>
        <div id="coupons-container"></div>
        [% server:end_if_shop_editor %]

    [% server:end_if_admin_main_shop_final %]
[% server:end_if_admin_main_shop_detail %]

[% script "Scripts/Pages/main.shop.php" bundle="runtime_secondary" %]

[% script "Scripts/Pages/main.shop.php" bundle="search_primary" %]

[% script "Scripts/Pages/main.shop.php" bundle="search_secondary" %]

[% script "Scripts/Pages/main.shop.php" bundle="runtime_alternate" %]

[% server:prepare_addons %]

[% script "Scripts/Pages/main.shop.php" bundle="runtime_additional" %]

[% script "Scripts/Pages/main.shop.php" bundle="search_alternate" %]

[% script "Scripts/Pages/main.shop.php" bundle="search_additional" %]

[% script "Scripts/Pages/main.shop.php" bundle="search_extended" %]

[% script "Scripts/Pages/main.shop.php" bundle="data_table" %]

[% script "Scripts/Pages/main.shop.php" bundle="runtime_extended" %]

[% server:prepare_skin_url %]


[% script "Scripts/Pages/main.shop.php" bundle="runtime_final" %]










