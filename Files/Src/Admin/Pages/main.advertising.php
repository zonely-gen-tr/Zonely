[% server:prepare_csrf %]

[% style "Styles/Pages/main.advertising.php" %]

<div class="d-none" id="advertisingTokens">
    <span data-token-key="deleteAdvertisingPackage">
        [% server:value_csrf %]
    </span>
    <span data-token-key="deleteAdvertisingCategory">
        [% server:value_csrf_primary %]
    </span>
    <span data-token-key="deleteAdvertisingSlot">
        [% server:value_csrf_secondary %]
    </span>
    <span data-token-key="restoreAdvertisingSlots">
        [% server:value_csrf_alternate %]
    </span>
    <span data-token-key="advertisingCampaignAction">
        [% server:value_csrf_additional %]
    </span>
    <span data-token-key="createAdvertisingCampaign">
        [% server:value_csrf_extended %]
    </span>
    <span data-token-key="updateAdvertisingCampaign">
        [% server:value_csrf_fallback %]
    </span>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">[% text:admin_rightbar_message_other %]</h3>
        <div class="card-toolbar">
            <ul class="nav nav-tabs adv-main-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active btn btn-active-light btn-color-muted" id="advertisingManagementTab" data-bs-toggle="tab" data-bs-target="#advertisingManagementPane" type="button" role="tab">[% text:management_alternate %]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link btn btn-active-light btn-color-muted" id="advertisingHistoryTab" data-bs-toggle="tab" data-bs-target="#advertisingCampaignsPane" type="button" role="tab">[% text:admin_main_advertising_message %]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link btn btn-active-light btn-color-muted" id="advertisingSlotsTab" data-bs-toggle="tab" data-bs-target="#advertisingSlotsPane" type="button" role="tab">[% text:ad_placements %]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link btn btn-active-light btn-color-muted" id="advertisingSettingsTab" data-bs-toggle="tab" data-bs-target="#advertisingSettingsPane" type="button" role="tab">[% text:settings_alternate %]</button>
                </li>
            </ul>
        </div>
    </div>
    <div class="card-body py-2">
        <div class="tab-content">
            <div class="tab-pane fade show active" id="advertisingManagementPane" role="tabpanel" aria-labelledby="advertisingManagementTab">
                <div class="adv-tab-toolbar">
                    <div class="adv-tab-actions">
                        <button type="button" class="btn btn-light-info" id="openAdvertisingCategoryFormBtn">[% text:category_add %]</button>
                        <button type="button" class="btn btn-light-info" id="drawer_advertising_package_add_button">[% text:package_add %]</button>
                        <button type="button" id="openAdvertisingCampaignCreateBtn" class="btn btn-light-info">[% text:add_other %]</button>
                        <button id="deleteSelectedAdvertisingPackagesBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedAdvertisingPackagesCount"></span>
                        </button>
                    </div>
                    <div class="adv-tab-filters">
                        <div class="adv-search-wrap">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="advertisingHierarchySearch" class="form-control form-control-solid ps-14" placeholder="[% text:search_tertiary %]" />
                        </div>
                    </div>
                </div>
                <div id="advertisingHierarchyTree" class="adv-management-board"></div>
                <div class="d-none">
                    <table class="table table-row-bordered" id="advertisingPackagesTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th style="width:0 !important;"></th>
                                <th style="width:0 !important;">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                        <input type="checkbox" class="form-check-input" id="selectAllAdvertisingPackagesCheckbox" />
                                    </div>
                                </th>
                                <th class="min-w-240px">[% text:package %]</th>
                                <th class="min-w-180px">[% text:category %]</th>
                                <th class="min-w-180px">[% text:buyer %]</th>
                                <th class="min-w-170px">[% text:price_duration %]</th>
                                <th class="min-w-150px">[% text:status %]</th>
                                <th class="min-w-170px text-end">[% text:actions %]</th>
                            </tr>
                        </thead>
                        <tbody class="fw-bold text-gray-600 align-middle"></tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="advertisingCampaignsPane" role="tabpanel" aria-labelledby="advertisingHistoryTab">
                <div class="adv-tab-toolbar">
                    <div class="adv-tab-actions">
                    </div>
                    <div class="adv-tab-filters">
                        <div class="adv-search-wrap">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="advertisingCampaignsSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search_tertiary %]" />
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-row-bordered" id="advertisingCampaignsTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th class="min-w-220px">[% text:ad %]</th>
                                <th class="min-w-160px">[% text:user %]</th>
                                <th class="min-w-160px">[% text:package %]</th>
                                <th class="min-w-120px">[% text:status %]</th>
                                <th class="min-w-180px">[% text:statistics %]</th>
                                <th class="min-w-120px">[% text:date %]</th>
                                <th class="min-w-90px text-end">[% text:actions %]</th>
                            </tr>
                        </thead>
                        <tbody class="fw-bold text-gray-600 align-middle"></tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade d-none" id="advertisingCategoriesPane" role="tabpanel" aria-labelledby="advertisingCategoriesTab">
                <div class="adv-tab-toolbar">
                    <div class="adv-tab-actions">
                        <button type="button" class="btn btn-light-info" id="openAdvertisingCategoryFormBtnLegacy">[% text:category_add %]</button>
                        <button type="button" class="btn btn-light-danger d-none" id="deleteSelectedAdvertisingCategoriesBtn">
                            [% text:selected_delete %] <span id="selectedAdvertisingCategoriesCount"></span>
                        </button>
                    </div>
                    <div class="adv-tab-filters">
                        <div class="adv-search-wrap">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="advertisingCategoriesSearch" class="form-control form-control-solid ps-14" placeholder="[% text:category_secondary %]" />
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-row-bordered" id="advertisingCategoriesTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th style="width:0 !important;">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                        <input type="checkbox" class="form-check-input" id="selectAllAdvertisingCategoriesCheckbox" />
                                    </div>
                                </th>
                                <th class="min-w-220px">[% text:category %]</th>
                                <th class="min-w-120px">[% text:admin_main_advertising_message_alternate %]</th>
                                <th class="min-w-120px">[% text:status %]</th>
                                <th class="min-w-140px text-end">[% text:actions %]</th>
                            </tr>
                        </thead>
                        <tbody class="fw-bold text-gray-600 align-middle"></tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="advertisingSlotsPane" role="tabpanel" aria-labelledby="advertisingSlotsTab">
                <div class="adv-tab-toolbar">
                    <div class="adv-tab-actions">
                        <button type="button" class="btn btn-light-info" id="openAdvertisingSlotFormBtn">[% text:domain_add %]</button>
                        <button type="button" class="btn btn-light-info" id="restoreAdvertisingSlotsBtn">[% text:admin_main_advertising_message_secondary %]</button>
                        <button type="button" class="btn btn-light-primary d-none" id="saveAdvertisingSlotOrderBtn">[% text:save_alternate %]</button>
                        <button type="button" class="btn btn-light-danger d-none" id="deleteSelectedAdvertisingSlotsBtn">
                            [% text:selected_delete %] <span id="selectedAdvertisingSlotsCount"></span>
                        </button>
                    </div>
                    <div class="adv-tab-filters">
                        <div class="adv-search-wrap">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="advertisingSlotsSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search_tertiary %]" />
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-row-bordered" id="advertisingSlotsTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th style="width:0 !important;"></th>
                                <th style="width:0 !important;">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                        <input type="checkbox" class="form-check-input" id="selectAllAdvertisingSlotsCheckbox" />
                                    </div>
                                </th>
                                <th class="min-w-220px">[% text:buyer %]</th>
                                <th class="min-w-140px">[% text:admin_main_advertising_message_tertiary %]</th>
                                <th class="min-w-170px">[% text:admin_main_advertising_message_additional %]</th>
                                <th class="min-w-150px">[% text:status %]</th>
                                <th class="min-w-140px text-end">[% text:actions %]</th>
                            </tr>
                        </thead>
                        <tbody class="fw-bold text-gray-600 align-middle"></tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="advertisingSettingsPane" role="tabpanel" aria-labelledby="advertisingSettingsTab">
                <form id="advertisingSettingsForm" method="post">
                    <div class="row g-4 py-4">
                        <div class="col-xl-5">
                            <div class="adv-settings-section h-100">
                                <div class="adv-settings-heading">[% text:general_settings %]</div>
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="approval_required" value="0">
                                            <input class="form-check-input" type="checkbox" name="approval_required" value="1">
                                            <span class="form-check-label ms-3">[% text:user_other %]</span>
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="auto_approve_free" value="0">
                                            <input class="form-check-input" type="checkbox" name="auto_approve_free" value="1">
                                            <span class="form-check-label ms-3">[% text:admin_main_advertising_message_extended %]</span>
                                        </label>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="adsense_enabled" value="0">
                                            <input class="form-check-input" type="checkbox" name="adsense_enabled" value="1" data-adsense-toggle>
                                            <span class="form-check-label ms-3">[% text:google_active %]</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-7">
                            <div class="adv-settings-section h-100">
                                <div class="adv-settings-heading">[% text:admin_main_advertising_message_variant %]</div>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="content_filter_enabled" value="0">
                                            <input class="form-check-input" type="checkbox" name="content_filter_enabled" value="1" data-content-filter-toggle>
                                            <span class="form-check-label ms-3">[% text:and_active %]</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="image_filter_enabled" value="0">
                                            <input class="form-check-input" type="checkbox" name="image_filter_enabled" value="1" data-image-filter-toggle>
                                            <span class="form-check-label ms-3">[% text:active_extended %]</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6" data-content-filter-settings>
                                        <label class="form-label">[% text:admin_main_advertising_message_other %]</label>
                                        <textarea class="form-control" name="content_filter_words" rows="4"></textarea>
                                    </div>
                                    <div class="col-md-6" data-content-filter-settings>
                                        <label class="form-label">[% text:admin_main_advertising_message_fallback %]</label>
                                        <textarea class="form-control" name="content_filter_domains" rows="4"></textarea>
                                    </div>
                                    <div class="col-md-12" data-filter-info>
                                        <div class="alert alert-light-info mb-0">[% text:title_and %]</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 d-none" data-adsense-settings>
                            <div class="adv-settings-section">
                                <div class="adv-settings-heading">[% text:admin_main_advertising_admin_main_advertising_message %]</div>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">[% text:code_tertiary %]</label>
                                        <input type="text" class="form-control" name="adsense_publisher_id" placeholder="[% _("ca-pub-...") %]">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">[% text:code_additional %]</label>
                                        <input type="text" class="form-control" name="adsense_slot_id" placeholder="[% text:google_code %]">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="adsense_auto_ads_enabled" value="0">
                                            <input class="form-check-input" type="checkbox" name="adsense_auto_ads_enabled" value="1">
                                            <span class="form-check-label ms-3">[% text:active_variant %]</span>
                                        </label>
                                        <div class="form-text">[% text:google_manually_fields %]</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end pb-3">
                        [% server:value_csrf_final %]
                        <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<form id="advertisingPackageCreateForm" action="" method="post">
    <div id="drawer_advertising_package_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_advertising_package_add_button"
        data-zonely-drawer-close="#drawer_advertising_package_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '1100px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:package_add_alternate %]</a>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_advertising_package_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
                <ul class="nav nav-tabs mb-4" style="border-bottom:0px !important;">
                    <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-package-general">[% text:general %]</button></li>
                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-package-rules">[% text:domain_and %]</button></li>
                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-package-html">[% text:template %]</button></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="adv-package-general">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">[% text:package_name %]</label>
                                <input type="text" class="form-control" name="name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">[% text:category %]</label>
                                <select class="form-select" name="category_id" data-advertising-category-select>
                                    <option value="0">[% text:category_select %]</option>

                                    [% server:loop_foreach_adv_category_rows_as_category_row %]
                                        <option value="
                                            [% server:value_category_row %]
                                            ">
                                            [% server:value_category_row_primary %]
                                        </option>

                                    [% server:end_loop_admin_main_advertising %]
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">[% text:description %]</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">[% text:advertising_package_update_message %]</label>
                                <select class="form-select adv-pricing-type" name="pricing_type">
                                    <option value="FREE">[% text:free %]</option>
                                    <option value="PAID">[% text:advertising_package_update_message_alternate %]</option>
                                </select>
                            </div>
                            <div class="col-md-4 adv-price-wrap d-none">
                                <label class="form-label">[% text:price %]</label>
                                <input type="number" step="0.01" min="0" class="form-control adv-price-input" name="price_amount">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">[% text:status %]</label>
                                <label class="form-check form-switch form-check-custom form-check-solid mt-2">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                    <span class="form-check-label ms-3">[% text:active %]</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="adv-package-rules">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label">[% text:advertising_package_update_message_secondary %]</label>
                                <select class="form-select" name="slot_id" data-advertising-slot-select>
                                    <option value="0">[% text:domain_select %]</option>

                                    [% server:loop_foreach_adv_slot_rows_as_slot_row %]

                                        [% server:prepare_slot_placement %]
                                        <option value="
                                            [% server:value_slot_row %]
                                            "
                                            data-placement="
                                            [% server:value_slot_placement %]
                                            "
                                            data-requires-logo="
                                            [% server:value_slot_row_primary %]
                                            "
                                            data-requires-text="
                                            [% server:value_slot_row_secondary %]
                                            "
                                            data-allow-background-image="
                                            [% server:value_slot_row_alternate %]
                                            "
                                            data-allow-color="
                                            [% server:value_slot_row_additional %]
                                            "
                                            data-closable="
                                            [% server:value_slot_row_extended %]
                                            "
                                            data-background-color="
                                            [% server:value_slot_row_fallback %]
                                            "
                                            data-text-color="
                                            [% server:value_slot_row_final %]
                                            ">
                                            [% server:value_slot_row_detail %]
                                            -
                                            [% server:value_adv_placement_options %]
                                        </option>

                                    [% server:end_loop_admin_main_advertising_primary %]
                                </select>
                                <input type="hidden" name="placement" value="BANNER">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">[% text:duration_alternate %]</label>
                                <select class="form-select adv-duration-type" name="duration_type">
                                    <option value="LIMITED">[% text:timed %]</option>
                                    <option value="UNLIMITED">[% text:unlimited %]</option>
                                </select>
                            </div>
                            <div class="col-md-4 adv-duration-wrap">
                                <label class="form-label">[% text:day %]</label>
                                <input type="number" min="1" step="1" class="form-control" name="duration_days" value="7">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">[% text:advertising_package_update_message_tertiary %]</label>
                                <input type="number" min="0" step="1" class="form-control" name="max_queue" value="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">[% text:display %]</label>
                                <input type="number" min="0" step="1" class="form-control" name="display_limit" value="0">
                            </div>
                            <div class="col-md-12">
                                <input type="hidden" name="requires_logo" value="0">
                                <input type="hidden" name="requires_text" value="0">
                                <input type="hidden" name="allow_background_image" value="0">
                                <input type="hidden" name="allow_color" value="0">
                                <input type="hidden" name="closable" value="0">
                                <div class="alert alert-light-info mb-0" data-slot-rule-summary>[% text:information_tertiary %]</div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">[% text:advertising_package_update_message_additional %]</label>
                                <input type="text" class="form-control" name="preview_note" placeholder="[% text:package_tertiary %]">
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="adv-package-html">
                        <div class="alert alert-light-info">
                            [% text:advertising_package_update_message_extended %] <span class="fw-bolder">{{title}}</span>, <span class="fw-bolder">{{logo}}</span>, <span class="fw-bolder">{{url}}</span>, <span class="fw-bolder">{{background}}</span>, <span class="fw-bolder">{{backgroundStyle}}</span>, <span class="fw-bolder">{{bgColor}}</span>, <span class="fw-bolder">{{textColor}}</span>, <span class="fw-bolder">{{close}}</span>, <span class="fw-bolder">{{arrow}}</span>, <span class="fw-bolder">{{cooldownDays}}</span>
                        </div>
                        <textarea class="form-control" name="html_template" rows="11" data-package-template-field placeholder="<a href='{{url}}'>{{title}}</a>"></textarea>
                    <div class="mt-4" data-package-template-preview></div>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
            <div class="d-flex gap-3">
                [% server:value_csrf_detail %]
                <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
            </div>
        </div>
    </div>
</div>
</form>

<div id="advertising-package-update-container"></div>

<div class="modal fade" id="advertisingCategoryFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <form class="modal-content" id="advertisingCategoryForm" method="post" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title" data-category-modal-title>[% text:category_add %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="">
                <input type="hidden" name="remove_image" value="0">
                <div class="row g-4">
                    <div class="col-md-8">
                        <label class="form-label">[% text:category_name %]</label>
                        <input type="text" class="form-control" name="name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">[% text:active %]</label>
                        <label class="form-check form-switch form-check-custom form-check-solid mt-2">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <span class="form-check-label ms-3">[% text:active %]</span>
                        </label>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">[% text:description %]</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">[% text:category_tertiary %]</label>
                        <div id="image_input_advertising_category"
                            class="image-input image-input-outline"
                            style="width:100%;"
                            data-zonely-image-input="true"
                            data-advertising-image-input
                            data-category-image-preview-wrap
                            data-remove-field="remove_image"
                            data-initial-image=""
                            data-empty-image="/Files/Assets/media/svg/avatars/blank.svg">
                            <div class="image-input-wrapper d-flex align-items-center bg-light"
                                style="width: 100%; background-image: none; background-size: cover; background-position: center;"></div>
                            <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                data-zonely-image-input-action="change">
                                <i class="fa fa-edit"></i>
                                <input type="file" name="image_file" accept="image/*" hidden />
                            </label>
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                data-zonely-image-input-action="cancel">
                                <i class="fa fa-trash"></i>
                            </span>
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                data-zonely-image-input-action="remove"
                                data-category-remove-image>
                                <i class="fa fa-remove"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                [% server:value_csrf_summary %]
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="advertisingSlotFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content" id="advertisingSlotForm" method="post">
            <div class="modal-header">
                <h5 class="modal-title" data-slot-modal-title>[% text:add_fallback %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="">
                <div class="row g-4">
                    <div class="col-md-8">
                        <label class="form-label">[% text:domain_name %]</label>
                        <input type="text" class="form-control" name="name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">[% text:currency_update_message %]</label>
                        <input type="text" class="form-control" name="code" placeholder="[% _("FOOTER_BOTTOM") %]">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">[% text:description %]</label>
                        <textarea class="form-control" name="description" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</label>
                        <select class="form-select" name="placement">

                            [% server:loop_foreach_adv_placement_options_as_placement_key_placement_label %]
                                <option value="
                                    [% server:value_placement_key %]
                                    ">
                                    [% server:value_placement_label %]
                                </option>

                            [% server:end_loop_admin_main_advertising_secondary %]
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</label>
                        <input type="text" class="form-control" name="selector" placeholder="[% _("footer") %]">
                    </div>
                    <div class="col-md-4" data-slot-native-setting>
                        <label class="form-label">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</label>
                        <input type="number" min="0" step="1" class="form-control" name="width" value="0">
                    </div>
                    <div class="col-md-4" data-slot-native-setting>
                        <label class="form-label">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</label>
                        <input type="number" min="0" step="1" class="form-control" name="height" value="90">
                    </div>
                    <div class="col-md-4" data-slot-native-setting>
                        <label class="form-label">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</label>
                        <input type="number" min="1" step="1" class="form-control" name="max_ads" value="1">
                    </div>
                    <div class="col-md-6" data-slot-native-setting>
                        <label class="form-label">[% text:background_plan_color %]</label>
                        <input type="color" class="form-control form-control-color" name="background_color" value="#111827">
                    </div>
                    <div class="col-md-6" data-slot-native-setting>
                        <label class="form-label">[% text:text_color %]</label>
                        <input type="color" class="form-control form-control-color" name="text_color" value="#ffffff">
                    </div>
                    <div class="col-md-12" data-slot-native-setting>
                        <div class="row g-4">

                            [% server:prepare_slot_switches %]
                            <div class="col-md-3 col-sm-6">
                                <label class="form-check form-switch form-check-custom form-check-solid">
                                    <input type="hidden" name="
                                        [% server:value_switch_name %]
                                        " value="0">
                                    <input class="form-check-input" type="checkbox" name="
                                        [% server:value_switch_name_primary %]
                                        " value="1"
                                        [% server:value_switch_name_secondary %]
                                        >
                                    <span class="form-check-label ms-3">
                                        [% server:value_switch_label %]
                                    </span>
                                </label>
                            </div>

                        [% server:end_loop_admin_main_advertising_alternate %]
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-check form-switch form-check-custom form-check-solid">
                        <input type="hidden" name="allow_adsense" value="0">
                        <input class="form-check-input" type="checkbox" name="allow_adsense" value="1" data-slot-adsense-toggle>
                        <span class="form-check-label ms-3">[% text:domain_tertiary %]</span>
                    </label>
                </div>
                <div class="col-md-6" data-slot-native-setting>
                    <label class="form-check form-switch form-check-custom form-check-solid">
                        <input type="hidden" name="closable_default" value="0">
                        <input class="form-check-input" type="checkbox" name="closable_default" value="1">
                        <span class="form-check-label ms-3">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</span>
                    </label>
                </div>
                <div class="col-md-6">
                    <label class="form-check form-switch form-check-custom form-check-solid">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                        <span class="form-check-label ms-3">[% text:active %]</span>
                    </label>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            [% server:value_csrf_current %]
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
            <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
        </div>
    </form>
</div>
</div>

<div class="modal fade" id="advertisingCampaignEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <form class="modal-content" id="advertisingCampaignEditForm" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title" data-campaign-modal-title>[% text:edit_ad %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="">
                <input type="hidden" name="csrf-token" value="" data-campaign-csrf-field>
                <input type="hidden" name="remove_logo" value="0">
                <input type="hidden" name="remove_background" value="0">
                <ul class="nav nav-tabs mb-4" style="border-bottom:0px !important;">
                    <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-campaign-general">[% text:general %]</button></li>
                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-campaign-media" data-campaign-tab="media">[% text:images %]</button></li>
                    <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-campaign-style" data-campaign-tab="style">[% text:report_update_report_update_report_update_report_update_message %]</button></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="adv-campaign-general">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">[% text:user %]</label>
                                <select class="form-select" name="user_id" id="advertisingCampaignUserSelect" data-placeholder="[% text:user_fallback %]">
                                    <option value="">[% text:user_select %]</option>

                                    [% server:loop_foreach_adv_user_rows_as_user_row %]
                                        <option value="
                                            [% server:value_user_row %]
                                            ">
                                            [% server:value_user_row_primary %]
                                        </option>

                                    [% server:end_loop_admin_main_advertising_additional %]
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">[% text:package %]</label>
                                <select class="form-select" name="package_id" id="advertisingCampaignPackageSelect">
                                    <option value="">[% text:package_select %]</option>

                                    [% server:loop_foreach_adv_package_rows_as_package_row %]

                                        [% server:prepare_package_name %]
                                        <option value="
                                            [% server:value_package_row %]
                                            "
                                            data-placement="
                                            [% server:value_package_row_primary %]
                                            "
                                            data-requires-logo="
                                            [% server:value_package_row_secondary %]
                                            "
                                            data-requires-text="
                                            [% server:value_package_row_alternate %]
                                            "
                                            data-allow-background-image="
                                            [% server:value_package_row_additional %]
                                            "
                                            data-allow-color="
                                            [% server:value_package_row_extended %]
                                            "
                                            data-closable="
                                            [% server:value_package_row_fallback %]
                                            ">
                                            [% server:value_package_name %]
                                        </option>

                                    [% server:end_loop_admin_main_advertising_extended %]
                                </select>
                            </div>
                            <div class="col-md-6" data-campaign-field="title">
                                <label class="form-label">[% text:title %]</label>
                                <input type="text" class="form-control" name="title" maxlength="180">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">[% text:target_link %]</label>
                                <input type="text" class="form-control" name="target_url" placeholder="https://">
                            </div>
                            <div class="col-md-12" data-campaign-field="text">
                                <label class="form-label">[% text:ad_copy %]</label>
                                <textarea class="form-control" name="body_text" rows="3" maxlength="700"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="adv-campaign-media">
                        <div class="row g-4">
                            <div class="col-md-6" data-campaign-field="logo">
                                <label class="form-label">[% text:logo %]</label>
                                <div id="image_input_advertising_campaign_logo"
                                    class="image-input image-input-outline"
                                    style="width:100%;"
                                    data-zonely-image-input="true"
                                    data-advertising-image-input
                                    data-campaign-logo-wrap
                                    data-remove-field="remove_logo"
                                    data-initial-image=""
                                    data-empty-image="/Files/Assets/media/svg/avatars/blank.svg">
                                    <div class="image-input-wrapper d-flex align-items-center bg-light"
                                        style="width: 100%; background-image: none; background-size: cover; background-position: center;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="change">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="logo_file" accept="image/*" hidden />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="cancel">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="remove"
                                        data-campaign-remove-logo>
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6" data-campaign-field="background">
                                <label class="form-label">[% text:banner_area %]</label>
                                <div id="image_input_advertising_campaign_background"
                                    class="image-input image-input-outline"
                                    style="width:100%;"
                                    data-zonely-image-input="true"
                                    data-advertising-image-input
                                    data-campaign-background-wrap
                                    data-remove-field="remove_background"
                                    data-initial-image=""
                                    data-empty-image="/Files/Assets/media/svg/avatars/blank.svg">
                                    <div class="image-input-wrapper d-flex align-items-center bg-light"
                                        style="width: 100%; background-image: none; background-size: cover; background-position: center;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="change">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="background_file" accept="image/*" hidden />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="cancel">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="remove"
                                        data-campaign-remove-background>
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="adv-campaign-style">
                        <div class="row g-4">
                            <div class="col-md-6" data-campaign-field="color">
                                <label class="form-label">[% text:background_plan_color %]</label>
                                <input type="color" class="form-control form-control-color" name="background_color" value="#111827">
                            </div>
                            <div class="col-md-6" data-campaign-field="color">
                                <label class="form-label">[% text:text_color %]</label>
                                <input type="color" class="form-control form-control-color" name="text_color" value="#ffffff">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">[% text:revision_note %]</label>
                                <textarea class="form-control" name="revision_note" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                <button type="submit" class="btn btn-light-primary" data-campaign-submit-label>[% text:update_alternate %]</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="advertisingCampaignPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div data-campaign-preview-content></div>
                <div class="adv-preview-meta mt-4">
                    <div class="adv-preview-meta-item">
                        <div class="text-muted fs-7">[% text:title %]</div>
                        <div class="fw-bold" data-campaign-preview-title>-</div>
                    </div>
                    <div class="adv-preview-meta-item">
                        <div class="text-muted fs-7">[% text:user %]</div>
                        <div class="fw-bold" data-campaign-preview-user>-</div>
                    </div>
                    <div class="adv-preview-meta-item">
                        <div class="text-muted fs-7">[% text:package_domain %]</div>
                        <div class="fw-bold" data-campaign-preview-package>-</div>
                    </div>
                </div>
                <div class="mt-4" data-campaign-preview-stats></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                <button type="button" class="btn btn-light-primary" id="advertisingPreviewEditBtn">[% text:edit %]</button>
                <button type="button" class="btn btn-light-danger" id="advertisingPreviewRejectBtn">[% text:reject %]</button>
                <button type="button" class="btn btn-light-success" id="advertisingPreviewApproveBtn">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="advertisingConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3" data-confirm-title>[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5" data-confirm-text></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" class="btn btn-light-danger" id="advertisingConfirmActionBtn">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.advertising.php" bundle="data_table" %]
