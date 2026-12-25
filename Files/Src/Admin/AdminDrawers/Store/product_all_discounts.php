[% server:prepare_csrf %]

[% script "Scripts/Store/product_all_discounts.php" bundle="runtime" %]
[% style "Styles/Store/product_all_discounts.php" %]

[% server:prepare_product %]
<form id="discountForm" class="ze-admin-form bulk-discount-form" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_products_alldiscounts" class="bg-white drawer drawer-end ze-bulk-discount-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#allProductsDiscount" data-zonely-drawer-close="#drawer_products_alldiscounts_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'100%', 'sm':'420px', 'md':'680px'}">
        <div class="card rounded-0 w-100" id="script_product_
            [% server:value_request_id %]
            ">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:bulk_discount %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_products_alldiscounts_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y bulk-discount-body">
                <div class="bulk-discount-field ze-admin-field">
                    <label for="selectglobaldiscountsStatus" class="form-label">[% text:product_all_discounts_message %]</label>
                    <div class="bulk-discount-control">
                        <select id="selectglobaldiscountsStatus" class="form-select" name="globaldiscountsStatus" data-toggle="select" data-minimum-results-for-search="-1">
                            <option value="0"
                                [% server:value_global_discount_panel_enabled %]
                                >[% text:offline %]</option>
                            <option value="1"
                                [% server:value_global_discount_panel_enabled_primary %]
                                >[% text:open_alternate %]</option>
                        </select>
                    </div>
                </div>
                <div id="globaldiscountsBlock" class="bulk-discount-settings" style="
                    [% server:value_global_discount_panel_enabled_secondary %]
                    ">
                    <div class="bulk-discount-field ze-admin-field">
                        <label for="inputglobaldiscounts" class="form-label">[% text:product_all_discounts_message_alternate %]</label>
                        <div class="bulk-discount-control">
                            <div class="input-group">
                                <input type="number" id="inputglobaldiscounts" class="form-control" name="globaldiscounts" aria-describedby="globaldiscountsHelp" min="1" max="100" placeholder="[% text:products_enter %]" value="
                                    [% server:value_settings_globaldiscounts %]
                                    ">
                                <div class="input-group-text bulk-discount-unit" aria-hidden="true">
                                    <span>%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bulk-discount-field ze-admin-field">
                        <label for="selectglobaldiscountsDurationStatus" class="form-label">[% text:duration %]</label>
                        <div class="bulk-discount-control">
                            <select id="selectglobaldiscountsDurationStatus" class="form-select" name="globaldiscountsDurationStatus" data-toggle="select" data-minimum-results-for-search="-1">
                                <option value="0"
                                    [% server:value_settings_globaldiscountsexpiry_at %]
                                    >[% text:unlimited %]</option>
                                <option value="1"
                                    [% server:value_settings_globaldiscountsexpiry_at_primary %]
                                    >[% text:timed %]</option>
                            </select>
                        </div>
                    </div>

                    [% script "Scripts/Store/product_all_discounts.php" bundle="runtime_primary" %]

                    <div id="globaldiscountsDurationBlock" class="bulk-discount-field ze-admin-field ze-conditional-block" style="
                        [% server:value_settings_globaldiscountsexpiry_at_secondary %]
                        ">
                        <div class="bulk-discount-field-spacer" aria-hidden="true"></div>
                        <div class="bulk-discount-control">
                            <div class="input-group bulk-discount-date">
                                <input class="form-control" placeholder="[% text:click_placeholder %]!" value="
                                    [% server:value_settings_globaldiscountsexpiry_at_tertiary %]
                                    " name="globaldiscountsDuration" id="zonely_datepicker_25" autocomplete="off" />
                                <div class="input-group-text" aria-hidden="true"><i data-feather="calendar"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="bulk-discount-field ze-admin-field">
                        <label for="selectglobaldiscountsProductsStatus" class="form-label">[% text:products %]</label>
                        <div class="bulk-discount-control">
                            <select id="selectglobaldiscountsProductsStatus" class="form-select" name="globaldiscountsProductStatus" data-toggle="select" data-minimum-results-for-search="-1">
                                <option value="0"
                                    [% server:value_settings_globaldiscounts_products %]
                                    >[% text:all %]</option>
                                <option value="1"
                                    [% server:value_settings_globaldiscounts_products_primary %]
                                    >[% text:products_alternate %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="globaldiscountsProductsBlock" class="bulk-discount-field bulk-discount-products-field ze-admin-field ze-conditional-block" style="
                        [% server:value_settings_globaldiscounts_product_status %]
                        ">
                        <div class="bulk-discount-field-spacer" aria-hidden="true"></div>
                        <div class="bulk-discount-control bulk-discount-product-picker">
                            <div class="bulk-discount-search">
                                [% server:prepare_cid %]
                                <div class="input-group">
                                    <input type="text"
                                        class="form-control"
                                        data-toggle="jstree-search"
                                        id="searchBox_
                                        [% server:value_cid %]
                                        "
                                        placeholder="[% text:search_products_alternate %]">
                                    <div class="input-group-text" aria-hidden="true">
                                        <i data-feather="search"></i>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden"
                                id="products_1323212"
                                name="globaldiscountsProducts"
                                value='
                                [% server:value_settings_globaldiscounts_products_secondary %]
                                '>

                            <div class="bulk-discount-tree" id="jstree_ajax_coupons_
                                [% server:value_cid_primary %]
                                "></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between bulk-discount-footer">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf_primary %]
                <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Store/product_all_discounts.php" bundle="form_submit" %]
