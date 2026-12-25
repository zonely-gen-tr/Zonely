[% server:prepare_mvcfragmentvars %]



[% server:prepare_expiry_timestamp_cache %]

[% server:loop_product_as_getproducts %]

    [% server:if_getproducts_source_equal_product %]

        [% server:if_getproducts_producttype_equal_minecraft %]

            [% server:if_getproducts_gametype_equal %]

                [% server:prepare_plugindata_productcount_optionsummary_totalprice_totaldiscounted_totalstock %]
                <div class="[% server:value_getsettings_filters_css_class %] product-container zl-shop-product-column">
                <article class="zl-shop-product card h-100">
                    <section class="zl-shop-product__body card-body d-flex flex-column gap-2">

                                [% server:if_productcount %]

                                [% server:end_productcount %]
                                <div class="overlay rounded overflow-hidden">
                                    <div class="overlay-wrapper rounded bg-body-tertiary d-flex justify-content-center text-center py-3">

                                        [% server:if_productcount_primary %]
                                            <div class="d-flex flex-wrap justify-content-center gap-2 py-4">

                                                [% server:loop_plugindata_as_pd %]

                                                    [% server:if_not_empty_pd_image %]
                                                        <img src="[% server:value_pd_image_source %]" class="rounded shadow-sm" width="40" height="40" style="object-fit: cover;" alt="[% text:sub_product %]">

                                                    [% server:end_not_empty_pd_image %]

                                                [% server:end_plugindata_as_pd %]
                                            </div>

                                        [% server:else_productcount_primary %]

                                            [% server:loop_plugindata_as_pd_primary %]

                                                [% server:if_not_empty_pd_image_primary %]
                                                    <img data-src="[% server:value_pd_image_data_src %]" alt="" class="lozad zl-shop-media-backdrop" aria-hidden="true">
                                                    <img data-src="[% server:value_pd_image_data_src %]" alt="" class="lozad mw-100 w-150px py-4">

                                                [% server:end_not_empty_pd_image_primary %]

                                            [% server:end_plugindata_as_pd_primary %]

                                        [% server:end_productcount_primary %]
                                    </div>

                                </div>

                                [% server:if_getproducts_paidfreestatus_not_equal %]

                                    [% server:if_productcount_alternate %]

                                        [% server:run_zonelyshoprenderpriceribbon %]

                                    [% server:end_productcount_alternate %]

                                [% server:end_getproducts_paidfreestatus_not_equal %]
                                <div class="text-center mt-5 mb-5 d-flex flex-column">

                                    [% server:if_productcount_detail %]
                                        <a class="zonely-product-view minecraftView zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1" data-view="minecraft"
                                            data-id="[% server:value_getproducts_product_id_data_id %]" data-order="[% server:value_pd_order_data_order %]"
                                            data-product-url="/shop/[% server:value_getproducts_categoryslug %]/[% server:value_getproducts_idx %]/[% server:value_getproducts_slugx %]"
                                            href="/shop/[% server:value_getproducts_categoryslug %]/[% server:value_getproducts_idx %]/[% server:value_getproducts_slugx %]">

                                            [% server:prepare_productnames %]
                                        </a>

                                    [% server:else_productcount_detail %]
                                        <a href="/shop/[% server:value_getproducts_categoryslug %]/[% server:value_getproducts_idx %]/[% server:value_getproducts_slugx %]" class="zonely-product-view minecraftView zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1" data-view="minecraft" data-id="[% server:value_getproducts_product_id_data_id %]" data-product-url="/shop/[% server:value_getproducts_categoryslug %]/[% server:value_getproducts_idx %]/[% server:value_getproducts_slugx %]">

                                            [% server:prepare_productnames_primary %]
                                        </a>

                                    [% server:end_productcount_detail %]
                                    <span class="fs-6 p-3">[% server:value_getproducts_details %]</span>

                                    [% server:if_productcount_tertiary %]
                                        <div class="zonely-shop-card-actions">
                                            <a class="zonely-shop-card-action zonely-shop-card-action-buy zonely-product-view minecraftView" data-view="minecraft" data-id="[% server:value_getproducts_product_id_data_id %]" data-product-url="/shop/[% server:value_getproducts_categoryslug_url %]/[% server:value_getproducts_idx_url %]/[% server:value_getproducts_slugx_url %]" style="grid-column: 1 / -1 !important;" href="/shop/[% server:value_getproducts_categoryslug_url %]/[% server:value_getproducts_idx_url %]/[% server:value_getproducts_slugx_url %]"><span class="zonely-shop-card-action-label">[% text:view %]</span></a>
                                        </div>
                                    [% server:end_productcount_tertiary %]

                                    [% server:if_productcount_item %]

                                        [% server:run_zonelyshoprenderquantitycontrol %]

                                    [% server:end_productcount_item %]
                                </div>
                            </section>
                    [% server:run_zonelyshoprendercardfooter %]
                </article>
                </div>

            [% server:elseif_getproducts_gametype_equal %]

                [% server:prepare_skindata_productcount_optionsummary_totalprice_totaldiscounted_totalstock %]
                <div class="[% server:value_getsettings_filters %] product-container zl-shop-product-column">
                <article class="zl-shop-product card h-100">
                    <section class="zl-shop-product__body card-body d-flex flex-column gap-2">

                                [% server:if_productcount_state %]

                                [% server:end_productcount_state %]
                                <div class="overlay rounded overflow-hidden">
                                    <div class="overlay-wrapper rounded bg-body-tertiary d-flex justify-content-center text-center py-3">

                                        [% server:if_productcount_content %]
                                            <div class="d-flex flex-wrap justify-content-center gap-2 py-4">

                                                [% server:loop_skindata_as_pd %]

                                                    [% server:if_not_empty_pd_image_tertiary %]
                                                        <img src="[% server:value_pd_image %]" class="rounded shadow-sm" width="40" height="40" style="object-fit: cover;" alt="[% text:sub_product %]">

                                                    [% server:end_not_empty_pd_image_tertiary %]

                                                [% server:end_skindata_as_pd %]
                                            </div>

                                        [% server:else_productcount_content %]

                                            [% server:loop_skindata_as_pd_primary %]

                                                [% server:if_not_empty_pd_image_alternate %]
                                                    <img data-src="[% server:value_pd_image_primary %]" alt="" class="lozad zl-shop-media-backdrop" aria-hidden="true">
                                                    <img data-src="[% server:value_pd_image_primary %]" alt="" class="lozad mw-100 w-150px py-4">

                                                [% server:end_not_empty_pd_image_alternate %]

                                            [% server:end_skindata_as_pd_primary %]

                                        [% server:end_productcount_content %]
                                    </div>

                                    [% server:if_productcount_label %]
                                        <div class="overlay-layer bg-opacity-25">
                                            <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/[% server:value_getproducts_categoryslug_primary %]/[% server:value_getproducts_idx_primary %]/[% server:value_getproducts_slugx_primary %]">[% text:view %]</a>
                                        </div>

                                    [% server:end_productcount_label %]
                                </div>

                                [% server:if_getproducts_paidfreestatus_not_equal_primary %]

                                    [% server:if_productcount_action %]

                                        [% server:run_zonelyshoprenderpriceribbon_primary %]

                                    [% server:end_productcount_action %]

                                [% server:end_getproducts_paidfreestatus_not_equal_primary %]
                                <div class="text-center mt-5 mb-5 d-flex flex-column">

                                    [% server:if_productcount_result %]
                                        <a class="zonely-product-view skinAffiliationView zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1" data-view="skin-affiliation"
                                            data-id="[% server:value_getproducts_product_id %]"
                                            data-product-url="/shop/[% server:value_getproducts_categoryslug_tertiary %]/[% server:value_getproducts_idx_tertiary %]/[% server:value_getproducts_slugx_tertiary %]"
                                            href="/shop/[% server:value_getproducts_categoryslug_tertiary %]/[% server:value_getproducts_idx_tertiary %]/[% server:value_getproducts_slugx_tertiary %]">

                                            [% server:prepare_productnames_tertiary %]
                                        </a>

                                    [% server:else_productcount_result %]
                                        <a href="/shop/[% server:value_getproducts_categoryslug_tertiary %]/[% server:value_getproducts_idx_tertiary %]/[% server:value_getproducts_slugx_tertiary %]" class="zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1">

                                            [% server:prepare_productnames_alternate %]
                                        </a>

                                    [% server:end_productcount_result %]
                                    <span class="fs-6 p-3">[% server:value_getproducts_details_primary %]</span>

                                    [% server:if_productcount_fallback %]

                                        [% server:run_zonelyshoprenderquantitycontrol_primary %]

                                    [% server:end_productcount_fallback %]
                                </div>
                            </section>
                    [% server:run_zonelyshoprendercardfooter_primary %]
                </article>
                </div>

            [% server:elseif_getproducts_gametype_equal_primary %]

                [% server:prepare_skindata_productcount_optionsummary_totalprice_totaldiscounted_totalstock_primary %]
                <div class="[% server:value_getsettings_filters_primary %] product-container zl-shop-product-column">
                <article class="zl-shop-product card h-100">
                    <section class="zl-shop-product__body card-body d-flex flex-column gap-2">

                                [% server:if_productcount_next %]

                                [% server:end_productcount_next %]
                                <div class="overlay rounded overflow-hidden">
                                    <div class="overlay-wrapper rounded text-center">
                                        <div
                                            id="skin_container_[% server:value_getproducts_product_id_element_id %]"
                                            class="skin-container col-12 d-flex justify-content-center"
                                            data-skin-url="[% server:skin_fullskin_url_data_skin_url %]"
                                            style="display:inline-block;">
                                        </div>

                                        [% server:if_productcount_additional %]
                                            <div class="overlay-layer bg-opacity-25">
                                                <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/[% server:value_getproducts_categoryslug_alternate %]/[% server:value_getproducts_idx_alternate %]/[% server:value_getproducts_slugx_alternate %]">[% text:view %]</a>
                                            </div>

                                        [% server:end_productcount_additional %]
                                    </div>
                                </div>

                                [% server:if_getproducts_paidfreestatus_not_equal_tertiary %]

                                    [% server:if_productcount_extended %]

                                        [% server:run_zonelyshoprenderpriceribbon_tertiary %]

                                    [% server:end_productcount_extended %]

                                [% server:end_getproducts_paidfreestatus_not_equal_tertiary %]
                                <div class="text-center mt-5 mb-5 d-flex flex-column">

                                    [% server:if_productcount_final %]
                                        <a class="zonely-product-view skinView zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1" data-view="skin"
                                            data-id="[% server:value_getproducts_product_id_primary %]"
                                            data-product-url="/shop/[% server:value_getproducts_categoryslug_detail %]/[% server:value_getproducts_idx_detail %]/[% server:value_getproducts_slugx_detail %]"
                                            href="/shop/[% server:value_getproducts_categoryslug_detail %]/[% server:value_getproducts_idx_detail %]/[% server:value_getproducts_slugx_detail %]">

                                            [% server:prepare_productnames_detail %]
                                            [% text:skin %]</a>

                                    [% server:else_productcount_final %]
                                        <a href="/shop/[% server:value_getproducts_categoryslug_detail %]/[% server:value_getproducts_idx_detail %]/[% server:value_getproducts_slugx_detail %]" class="zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1">

                                            [% server:prepare_productnames_item %]
                                        </a>

                                    [% server:end_productcount_final %]
                                    <span class="fs-6 p-3">[% server:value_getproducts_details_tertiary %]</span>

                                    [% server:if_productcount_current %]

                                        [% server:run_zonelyshoprenderquantitycontrol_tertiary %]

                                    [% server:end_productcount_current %]
                                </div>
                            </section>
                    [% server:run_zonelyshoprendercardfooter_tertiary %]
                </article>
                </div>

            [% server:elseif_getproducts_gametype_equal_tertiary %]

                [% server:prepare_cosmeticdata_productcount_optionsummary_totalprice_totaldiscounted_totalstock %]
                <div class="[% server:value_getsettings_filters_tertiary %] product-container zl-shop-product-column">
                <article class="zl-shop-product card h-100">
                    <section class="zl-shop-product__body card-body d-flex flex-column gap-2">

                                [% server:if_productcount_active %]

                                [% server:end_productcount_active %]
                                <div class="overlay rounded overflow-hidden">
                                    <div class="overlay-wrapper rounded text-center">
                                        <div
                                            id="cosmetic_container_[% server:value_getproducts_product_id_tertiary %]"
                                            data-id="[% server:value_cosmeticdata_data_id %]"
                                            data-type="[% server:value_cosmeticdata_data_type %]"
                                            class="cosmetic-container"
                                            style="position: relative; display:inline-block;  zoom:60%; height:400px; ">
                                            <img id="lead-img"
                                                src="/Files/Assets/img/lead.png"
                                                alt="[% text:lead %]"
                                                style="position:absolute; display:none; width:32px;height:78px;" />
                                        </div>

                                        [% server:if_productcount_default %]
                                            <div class="overlay-layer bg-opacity-25">
                                                <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/[% server:value_getproducts_categoryslug_item %]/[% server:value_getproducts_idx_item %]/[% server:value_getproducts_slugx_item %]">[% text:view %]</a>
                                            </div>

                                        [% server:end_productcount_default %]
                                    </div>
                                </div>

                                [% server:if_getproducts_paidfreestatus_not_equal_alternate %]

                                    [% server:if_productcount_header %]

                                        [% server:run_zonelyshoprenderpriceribbon_alternate %]

                                    [% server:end_productcount_header %]

                                [% server:end_getproducts_paidfreestatus_not_equal_alternate %]
                                <div class="text-center mt-5 mb-5 d-flex flex-column">

                                    [% server:if_productcount_body %]
                                        <a class="zonely-product-view cosmeticView zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1" data-view="cosmetic"
                                            data-id="[% server:value_getproducts_product_id_alternate %]"
                                            data-product-url="/shop/[% server:value_getproducts_categoryslug_state %]/[% server:value_getproducts_idx_state %]/[% server:value_getproducts_slugx_state %]"
                                            href="/shop/[% server:value_getproducts_categoryslug_state %]/[% server:value_getproducts_idx_state %]/[% server:value_getproducts_slugx_state %]">

                                            [% server:prepare_productnames_state %]
                                            <span
                                                id="cosmetic_text_[% server:value_getproducts_product_id_detail %]"
                                                data-id="[% server:value_cosmeticdata %]"
                                                data-type="[% server:value_cosmeticdata_primary %]"
                                                class="cosmetic-container">
                                            </span>

                                            [% server:server_logic %]
                                            [% text:cosmetic %]</a>

                                    [% server:else_productcount_body %]
                                        <a href="/shop/[% server:value_getproducts_categoryslug_state %]/[% server:value_getproducts_idx_state %]/[% server:value_getproducts_slugx_state %]" class="zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1">

                                            [% server:prepare_productnames_content %]
                                        </a>

                                    [% server:end_productcount_body %]
                                    <span class="fs-6 p-3">[% server:value_getproducts_details_alternate %]</span>

                                    [% server:if_productcount_footer %]

                                        [% server:run_zonelyshoprenderquantitycontrol_alternate %]

                                    [% server:end_productcount_footer %]
                                </div>
                            </section>
                    [% server:run_zonelyshoprendercardfooter_alternate %]
                </article>
                </div>

            [% server:end_getproducts_gametype_equal %]

        [% server:elseif_getproducts_producttype_equal_software %]
            <div class="[% server:value_getsettings_filters_alternate %] product-container zl-shop-product-column">
                <article class="zl-shop-product card h-100">
                    <section class="zl-shop-product__body card-body d-flex flex-column gap-2">

                            [% server:if_getproducts_paidfreestatus_not_equal_detail %]

                            [% server:end_getproducts_paidfreestatus_not_equal_detail %]
                            <div class="overlay rounded overflow-hidden">
                                <div class="overlay-wrapper rounded text-center">
                                    <img data-src="/Files/Assets/img/store/products/[% server:value_getproducts_image_idx_getproducts_image_typex_data_src %]" alt="" class="lozad zl-shop-media-backdrop" aria-hidden="true">
                                    <img data-src="/Files/Assets/img/store/products/[% server:value_getproducts_image_idx_getproducts_image_typex_data_src %]" alt="" class="lozad mw-100 w-150px py-4">
                                </div>
                                <div class="overlay-layer bg-opacity-25">
                                    <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/[% server:value_getproducts_categoryslug_content %]/[% server:value_getproducts_idx_content %]/[% server:value_getproducts_slugx_content %]">[% text:view %]</a>
                                </div>
                            </div>

                            [% server:if_getproducts_paidfreestatus_not_equal_item %]

                                [% server:prepare_pricesummary_discountedpricecheck_globaldiscountscheck_origbaseprice_basenewprice_origpricewithtax %]

                                [% server:run_zonelyshoprenderpriceribbon_detail %]

                            [% server:end_getproducts_paidfreestatus_not_equal_item %]
                            <div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">

                                [% server:prepare_mvcfragmentvars_primary %]
                                <a href="/shop/[% server:value_getproducts_categoryslug_label %]/[% server:value_getproducts_idx_label %]/[% server:value_getproducts_slugx_label %]" class="zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1">[% server:value_getproducts_namex %] [% server:value_listlastversion_version %]</a>
                                <span class="fs-6 p-3">[% server:value_getproducts_details_detail %]</span>

                                [% server:if_getproducts_paidfreestatus_not_equal_state %]

                                    [% server:run_zonelyshoprenderquantitycontrol_detail %]

                                [% server:end_getproducts_paidfreestatus_not_equal_state %]
                            </div>
                        </section>
                    [% server:run_zonelyshoprendercardfooter_detail %]
                </article>
            </div>

        [% server:end_prepare_mvcfragmentvars_primary %]

    [% server:elseif_getproducts_source_equal_packet %]

        [% server:prepare_ispacket_pricesummary_globaldiscountscheck_hasdiscount_baseprice %]
        <div class="[% server:value_getsettings_filters_detail %] product-container zl-shop-product-column">
                <article class="zl-shop-product card h-100">
                    <section class="zl-shop-product__body card-body d-flex flex-column gap-2">
                        <div class="overlay rounded overflow-hidden">
                            <div class="overlay-wrapper rounded text-center">

                                [% server:if_productcount_link %]
                                    <div class="d-flex flex-wrap justify-content-center gap-2 py-4">

                                        [% server:loop_collectedimages_as_imghtml %]
                                            <div class="rounded shadow-sm" style="width:40px; height:40px; object-fit:cover;" alt="[% text:sub_product %]">
                                                [% server:value_imghtml %] </div>

                                        [% server:end_collectedimages_as_imghtml %]
                                    </div>

                                [% server:elseif_productcount_equal %]
                                    [% server:value_collectedimages %]

                                [% server:end_productcount_link %]
                            </div>

                        </div>

                        [% server:run_zonelyshoprenderpriceribbon_item %]
                        <div class="text-center mt-5 d-flex flex-column">

                            <div class="py-1 mb-3 mt-4 bg-info text-uppercase fs-5 fw-bolder">
                                [% text:bundled_product %]
                            </div>
                            <a href="/shop/[% server:value_getproducts_categoryslug_action %]/[% server:value_getproducts_product_id_url %]/packet" class="zl-shop-card-title fs-4 fw-bolder text-gray-800 text-hover-info mb-1">
                                [% server:value_getproducts_namex_primary %] </a>

                            [% server:run_zonelyshoprenderquantitycontrol_item %]
                        </div>
                    </section>
                    [% server:run_zonelyshoprendercardfooter_item %]
                </article>
        </div>

    [% server:end_getproducts_producttype_equal_minecraft %]

[% server:end_getproducts_source_equal_product %]
[% server:server_logic_primary %]
<div class="zl-shop-page-shell py-4" data-zl-shop-page-root>
[% server:if_addons_smmpanel_not_equal %]

    <div class="row zl-shop-v2">

        [% server:if_get_server_get_category_not_get_slug %]

            [% server:prepare_mvcfragmentvars_tertiary %]

            [% server:if_queryproducts_rowcount %]

                [% server:prepare_mvcfragmentvars_alternate %]
                <div class="col-xl-3 zl-shop-category-sidebar zl-shop-listing-sidebar">

                    <div class="card zl-shop-category-panel">
                        <div class="card-header">
                            [% text:categories %]</div>
                        <div class="card-body">
                            <div class="zl-catmenu list-group list-group-flush">

                                [% server:loop_cats_as_cat %]
                                    <div class="zl-catmenu__item">
                                        <a href="/shop/[% server:value_cat_slug_url %]"
                                            class="zl-catmenu__link list-group-item list-group-item-action border-0 rounded" data-shop-current="[% server:value_current_id_cat_id_css_class %]">
                                            <span class="zl-catmenu__icon"><i data-feather="chevron-right"></i></span>
                                            <span class="zl-catmenu__title">
                                                [% server:value_cat_name %] </span>
                                        </a>
                                    </div>

                                [% server:end_cats_as_cat %]
                            </div>
                        </div>
                    </div>

                </div>

            [% server:end_prepare_mvcfragmentvars_alternate %]

        [% server:end_queryproducts_rowcount %]

        [% server:prepare_discountproducts %]

        [% server:prepare_active_categories_active_price_active_min_price_active_max_price_category_context_slug %]
        <div class="card col-xl-3 zl-shop-filter-panel">
            <div class="d-flex flex-column sidebar-body">
                <div id="zonely_sidebar_content" class="py-4 px-4 px-lg-4">
                    <div class=" me-lg-n7 pe-lg-5">
                        <div id="zonely_sidebar_shop_filter_form">

                            <form id="filtersForm" class="form" method="post">
                                <div class="mb-4">
                                    <label class="h6 mb-3">[% text:categories %]</label>

                                    [% server:if_listeners_rowcount %]
                                        <div class="zl-shop-filter-categories">

                                            [% server:loop_listeners_as_listenerslist %]

                                                [% server:prepare_category_id_checked_ischildcategory %]
                                                <div class="zl-shop-filter-category[% server:value_ischildcategory_css_class %]">
                                                    <div class="form-check form-check-custom form-check-solid">
                                                        <input class="form-check-input" type="checkbox" name="kategoriler[]" value="[% server:value_category_id_field_value %]" id="kat_[% server:value_category_id_element_id %]" [% server:value_checked %]>
                                                        <label class="form-check-label" for="kat_[% server:value_category_id %]">
                                                            [% server:value_listenerslist_name %] </label>
                                                    </div>
                                                </div>

                                            [% server:end_listeners_as_listenerslist %]
                                        </div>

                                    [% server:else_listeners_rowcount %]
                                        <div class="text-muted small py-3">
                                            [% text:no_category_available_to_display %]</div>

                                    [% server:end_listeners_rowcount %]
                                </div>

                                <div class="mb-4">
                                    <label class="h6 mb-3">[% text:price %]</label>

                                    [% server:prepare_price_filter_options_key_checked_active_price %]
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="prices" value="[% server:value_key_field_value %]" id="fiyat_[% server:value_key_element_id %]" [% server:value_checked_primary %]>
                                        <label class="form-check-label fw-semibold text-gray-600" for="fiyat_[% server:value_key %]">[% server:value_label %]</label>
                                    </div>

                                [% server:end_prepare_mvcfragmentvars_tertiary %]
                            </div>

                            <div class="mb-4">
                                <div class="text-gray-900 fw-bold fs-6 mb-5">[% text:range %]</div>
                                <div id="zonely_slider_basic" class="row g-2">
                                    <div class="col-6">
                                        <label id="zonely_slider_basic_min" for="minPriceInput" class="form-label small">[% text:minimum_price %]</label>
                                        <input type="number" class="form-control form-control-sm" name="min_price" id="minPriceInput" min="0" step="any" value="[% server:value_active_min_price_field_value %]">
                                    </div>
                                    <div class="col-6">
                                        <label id="zonely_slider_basic_max" for="maxPriceInput" class="form-label small">[% text:maximum_price %]</label>
                                        <input type="number" class="form-control form-control-sm" name="max_price" id="maxPriceInput" min="0" step="any" value="[% server:value_active_max_price_field_value %]">
                                    </div>
                                </div>
                            </div>

                            [% server:value_csrf %]
                            <button type="submit" id="filtersButton" class="btn btn-primary">[% text:filter %]</button>
                            <button type="reset" class="btn btn-outline-secondary ms-1">[% text:reset %]</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    [% server:server_logic_tertiary %]

    [% server:if_get_action_equal_getall %]
        <div class="vstack gap-4 developer-shop-index">

            [% server:prepare_mvcfragmentvars_detail %]

            [% server:if_goalstmt_rowcount %]
                <div class="vstack gap-3 developer-shop-goals">

                    [% server:prepare_current_percent_deg %]
                    <div class="card zl-shop-goal-card">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                <div class="min-w-0">
                                    <h5 class="zl-shop-goal-title h5 mb-1 text-break">
                                        [% server:value_goal_name %] </h5>

                                    [% server:if_not_empty_goal_description %]
                                        <div class="text-muted small zl-shop-goal-description">
                                            [% server:value_goal_description %] </div>

                                    [% server:end_not_empty_goal_description %]
                                </div>

                                [% server:if_not_empty_goal_is_required %]
                                    <span class="badge rounded-pill text-bg-danger px-2 py-1">
                                        [% text:required %]</span>

                                [% server:end_not_empty_goal_is_required %]
                            </div>

                            <div class="d-flex align-items-center justify-content-between gap-3 small mb-2">
                                <span class="text-body-secondary">[% text:completed %]</span>
                                <strong>[% server:value_percent %]%</strong>
                            </div>
                            <progress class="developer-shop-goal-progress w-100" value="[% server:value_percent_aria_label %]" max="100" aria-label="[% text:completed %]"></progress>

                            <div class="zl-shop-goal-values mt-3">
                                <div>
                                    <span>[% text:collected %]</span>
                                    <strong>[% server:value_current %]</strong>
                                </div>
                                <div>
                                    <span>[% text:target %]</span>
                                    <strong>[% server:value_goal_target %]</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                [% server:end_prepare_current_percent_deg %]
            </div>

        [% server:end_goalstmt_rowcount %]
        <section aria-label="[% text:categories %]"><h1 class="h3 mb-3">[% text:store_data_bs_original_title %]</h1><div class="shop zl-shop-category-grid">

            [% server:prepare_mvcfragmentvars_item %]

            [% server:if_listeners_rowcount_primary %]

                [% server:loop_listeners_as_listenerslist_primary %]
        <div class="zl-shop-category-column" data-store-columns="[% server:value_getsettings_filters_item %]">
            <article class="card zl-shop-category h-100">
                <header class="card-body">
                    <h2 class="h5 mb-0"><a class="cat-title" href="/shop/[% server:value_listenerslist_slug_url %]">[% server:value_listenerslist_name_primary %]</a></h2>
                </header>
                <a class="cat-img-wrap position-relative d-block overlay-wrapper" href="/shop/[% server:value_listenerslist_slug %]">
                    <img class="lozad cat-img zl-shop-media-backdrop" aria-hidden="true" alt=""
                        data-src="/Files/Assets/img/store/categories/[% server:value_listenerslist_image_id_listenerslist_image_type_data_src %]">
                    <img class="cat-img" loading="lazy" alt=""
                        src="/Files/Assets/img/store/categories/[% server:value_listenerslist_image_id_listenerslist_image_type_data_src %]">
                </a>
            </article>
        </div>

[% server:end_listeners_as_listenerslist_primary %]

            [% server:else_listeners_rowcount_primary %]
                <div style="margin-top:25px;">
                    [% server:value_veriablesnotfound %] </div>

            [% server:end_listeners_rowcount_primary %]
        </div></section>
    </div>

    [% server:if_getsettings_popularproducts_not_equal %]
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bolder text-dark fs-2 mb-0">[% text:most_popular_product_this_month %]</h2>
            </div>
            <div data-developer-paged=".product-container" data-page-size="20" data-page-label="[% t "Sayfalama" %]" data-page-prev="[% text:back %]" data-page-next="[% text:next %]" class="row g-5 g-xxl-8 d-flex justify-content-center">

                [% server:prepare_mvcfragmentvars_state %]

                [% server:if_product_rowcount %]

                    [% server:run_zonelyshoprenderproductlist %]

                [% server:else_product_rowcount %]
                    <div class="col-12">
                        [% server:text_no_product_purchases_this_month %] </div>

                [% server:end_product_rowcount %]
            </div>
        </div>

    [% server:end_prepare_mvcfragmentvars_state %]
</div>
</div>
[% server:result_renderfiltersidebar %] </div>
</div>
[% server:elseif_get_action_equal_filters %]
    <div class="developer-shop-filter-results">
        <div>
            <div>
                <div class="row g-3">
                    <div class="developer-shop-results">
                        <div data-developer-paged=".product-container" data-page-size="20" data-page-label="[% t "Sayfalama" %]" data-page-prev="[% text:back %]" data-page-next="[% text:next %]" class="row g-3 align-items-stretch">

                            [% server:prepare_mvcfragmentvars_content %]

                            [% server:if_product_rowcount_primary %]

                                [% server:run_zonelyshoprenderproductlist_primary %]

                            [% server:else_product_rowcount_primary %]
                                <div class="col-12">

                                    [% server:prepare_veriablesnotfound %]
                                </div>

                            [% server:end_product_rowcount_primary %]
                        </div>
                    </div>
                    [% server:result_renderfiltersidebar_primary %] </div>
            </div>
        </div>
    </div>

[% server:elseif_get_server %]

    [% server:prepare_mvcfragmentvars_label %]
    <div class="developer-shop-results"><h1 class="h3 mb-3">[% value getThisServer.name %]</h1>
        <div data-developer-paged=".product-container" data-page-size="20" data-page-label="[% t "Sayfalama" %]" data-page-prev="[% text:back %]" data-page-next="[% text:next %]" class="row g-3 align-items-stretch znx-products-grid">

            [% server:if_getthisserver_parentid %]

                [% server:prepare_mvcfragmentvars_action %]

                [% server:if_listeners_rowcount_tertiary %]

                    [% server:loop_listeners_as_listenerslist_tertiary %]
                        <div class="zl-shop-category-column" data-store-columns="[% server:value_getsettings_filters_state %]">
                            <div class="zl-shop-category card text-decoration-none h-100">
                                <a href="/shop/[% server:value_listenerslist_slug_primary %]" class="cat-title">
                                    [% server:value_listenerslist_name_tertiary %] </a>

                                <a href="/shop/[% server:value_listenerslist_slug_tertiary %]"
                                    class="cat-img-wrap position-relative d-block overlay-wrapper">
                                    <img
                                        class="lozad cat-img zl-shop-media-backdrop"
                                        data-src="/Files/Assets/img/store/categories/[% server:value_listenerslist_image_id_listenerslist_image_type %]"
                                        alt=""
                                        aria-hidden="true">
                                    <img
                                        class="cat-img" loading="lazy" src="/Files/Assets/img/store/categories/[% server:value_listenerslist_image_id_listenerslist_image_type %]"
                                        alt="">
                                </a>
                            </div>
                        </div>

                    [% server:end_listeners_as_listenerslist_tertiary %]

                [% server:else_listeners_rowcount_tertiary %]
                    <div style="margin-top:25px;">
                        [% server:value_veriablesnotfound_primary %] </div>

                [% server:end_listeners_rowcount_tertiary %]
            </div>

        [% server:else_prepare_mvcfragmentvars_action %]

            [% server:if_thisserver_rowcount %]

                [% server:prepare_mvcfragmentvars_result %]

                [% server:if_product_rowcount_tertiary %]

                    [% server:run_zonelyshoprenderproductlist_tertiary %]

                [% server:else_product_rowcount_tertiary %]

                    <div class="col-12"><div class="card"><div class="card-body text-center py-4 text-muted">[% text:shop_category_empty %]</div></div></div>

                [% server:end_product_rowcount_tertiary %]
            </div>

        [% server:else_prepare_mvcfragmentvars_result %]

            [% server:run_load_primary %]

        [% server:end_prepare_mvcfragmentvars_result %]

    [% server:end_thisserver_rowcount %]
</div>
[% server:result_renderfiltersidebar_tertiary %]</div>
</div>
</div>
</div>
</div>
[% server:elseif_get_action_equal_gold_get_category_get %]
    [% server:prepare_productid_goldvalue_mvcfragmentvars_row_j %]
        <section class="card card-body developer-gold-forward">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h1 class="h4 mb-0">[% t "Altın Ürünü" %]</h1>
                    [% if goldValue %]<p class="text-body-secondary mb-0 mt-1">[% value goldValue %] [% text:gold %]</p>[% endif %]
                </div>
                <a class="btn btn-primary" href="/shop" data-gold-product-link>[% t "Ürünü Görüntüle" %]</a>
            </div>
        </section>
[% server:elseif_get_category_get_productid_get_slug %]

    [% server:prepare_mvcfragmentvars_message %]
    [% server:render_product_route_meta %]

    [% server:if_product_rowcount_item %]

        [% server:if_getproducts_producttype_equal_software %]

            [% server:prepare_productid_pricesummary_productprice_outofstock_decpaymenttalist %]
            <div class="container-fluid container-white py-4 zl-digital-page">
                <div class="zl-digital-shell">
                    <section class="zl-digital-hero product-container">
                        <div class="zl-digital-cover">
                            <div class="zl-digital-product-zoom" data-zl-product-zoom>
                                <img
                                    class="lozad zl-digital-product-zoom__image"
                                    data-src="[% server:value_productimage_data_src %]"
                                    alt="[% server:value_getproducts_product_name_alt_text %]">

                                <span class="zl-digital-product-zoom__hint">
                                    <i data-feather="zoom-in"></i>
                                    [% text:zoom %]</span>
                            </div>
                        </div>

                        <div class="zl-digital-main">
                            <div class="zl-digital-badges">
                                <span class="zl-digital-badge is-paid">[% server:text_free_digital_product %]</span>

                                [% server:if_not_empty_latestupdate_version %]
                                    <span class="zl-digital-badge">[% text:v_lowercase %][% server:value_latestupdate_version %]</span>

                                [% server:end_not_empty_latestupdate_version %]

                                [% server:if_not_empty_getproducts_categoryslug %]
                                    <span class="zl-digital-badge">[% server:value_getproducts_name %]</span>

                                [% server:end_not_empty_getproducts_categoryslug %]
                            </div>

                            <h1 class="zl-digital-title">[% server:value_getproducts_product_name_primary %]</h1>
                            <div class="zl-digital-lead">
                                [% server:value_getproducts_title_getproducts_init %] </div>

                            <div class="zl-digital-meta">
                                <div class="zl-digital-stat"><strong>[% server:value_getproducts_views_primary %]</strong><span>[% text:views %]</span></div>
                                <div class="zl-digital-stat"><strong>[% server:value_downloadcount %]</strong><span>[% text:download %]</span></div>
                                <div class="zl-digital-stat"><strong>[% server:value_salescount %]</strong><span>[% text:sales_alternate %]</span></div>
                                <div class="zl-digital-stat"><strong>[% server:value_ratingaverage %] / 5</strong><span>[% server:text_review_count %]</span></div>
                            </div>
                        </div>

                        <aside class="zl-digital-buy-card">
                            <div>
                                <span class="zl-digital-price-label">[% text:one_time_payment %]</span>

                                [% server:if_getproducts_paidfreestatus_equal %]
                                    <div class="zl-digital-price"><span class="zl-digital-price-current">[% text:free %]</span></div>

                                [% server:else_getproducts_paidfreestatus_equal %]
                                    <div class="zl-digital-price">

                                        [% server:if_pricesummary_has_discount %]
                                            <span class="zl-digital-price-old">[% server:value_pricesummary_original_with_tax %]</span>

                                        [% server:end_pricesummary_has_discount %]
                                        <span class="zl-digital-price-current">[% server:value_pricesummary_final_with_tax %]</span>
                                    </div>

                                    [% server:if_pricesummary_has_discount_primary %]
                                        <span class="zl-digital-saving">[% text:discounted_price_applied %]</span>

                                    [% server:end_pricesummary_has_discount_primary %]

                                [% server:end_getproducts_paidfreestatus_equal %]
                            </div>

                            [% server:if_getproducts_paidfreestatus_not_equal_action %]

                                [% server:run_zonelyshoprenderquantitycontrol_state %]
                                <div class="zl-digital-stock">
                                    <span>[% text:stock_status %]</span>
                                    <strong>

                                        [% server:if_getproducts_stock_equal_primary %]
                                            [% text:permanent %]

                                        [% server:elseif_outofstock %]
                                            [% text:sold_out %]

                                        [% server:else_getproducts_stock_equal_primary %]
                                            [% server:value_getproducts_stock_primary %] [% text:quantity_lowercase %]

                                        [% server:end_getproducts_stock_equal_primary %]
                                    </strong>
                                </div>
                                <input type="hidden" class="inputProduct" value="[% server:value_productid_field_value %]">
                                <div class="zl-digital-actions">
                                    <button type="button" class="zonely-product-view productView btn btn-primary[% server:value_outofstock_css_class %]" data-view="product" data-id="[% server:value_productid_data_id %]" [% server:value_outofstock %]>
                                        [% server:text_stock_or_buy_label %] </button>
                                    <button type="button" class="zonely-shop-card-cart-button zonely-add-to-cart addToCartButton zl-digital-cart-btn btn[% server:value_outofstock_primary %]" data-view="product" data-id="[% server:value_productid %]" data-buynow="false" [% server:value_outofstock_tertiary %]>
                                        [% text:add_to_cart %]</button>
                                </div>

                            [% server:else_getproducts_paidfreestatus_not_equal_action %]
                                <div class="zl-digital-actions">
                                    <a href="[% server:value_getproducts_downloadurl_url %]" target="_blank" rel="noopener" class="btn btn-primary">[% text:download_for_free %]</a>
                                </div>

                            [% server:end_getproducts_paidfreestatus_not_equal_action %]
                        </aside>
                    </section>

                    <div class="zl-digital-layout">
                        <main class="zl-digital-panel">
                            <ul class="nav nav-tabs zl-digital-tabs" role="tablist">
                                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#[% server:value_tabprefix_target %]about" type="button">[% text:about_product %]</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#[% server:value_tabprefix %]requirements" type="button">[% text:requirements %]</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#[% server:value_tabprefix_primary %]videos" type="button">[% text:videos %] ([% server:value_videos %])</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#[% server:value_tabprefix_tertiary %]updates" type="button">[% text:updates %] ([% server:value_productupdates %])</button></li>
                                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#[% server:value_tabprefix_alternate %]reviews" type="button">[% text:reviews %] ([% server:value_reviewcount %])</button></li>
                            </ul>

                            <div class="tab-content zl-digital-tab-content">
                                <div class="tab-pane fade show active" id="[% server:value_tabprefix_element_id %]about">

                                    [% server:if_galleryimages %]
                                        <div class="zl-digital-about-slider"
                                            data-zl-about-slider
                                            data-single="[% server:value_galleryimages_data_single %]"
                                            tabindex="0"
                                            aria-label="[% server:text_product_gallery_aria_label %]">
                                            <div class="zl-digital-about-slider__viewport">
                                                <div class="zl-digital-about-slider__track">

                                                    [% server:loop_galleryimages_as_galleryindex_galleryimage %]
                                                        <a
                                                            href="/Files/Assets/img/slider/[% server:value_galleryimage_url %]"
                                                            target="_blank"
                                                            class="zl-digital-about-slider__slide[% server:value_galleryindex_css_class %]"
                                                            data-about-slide="[% server:value_galleryindex_data_about_slide %]">
                                                            <img
                                                                class="lozad"
                                                                data-src="/Files/Assets/img/slider/[% server:value_galleryimage_data_src %]"
                                                                alt="">
                                                        </a>

                                                    [% server:end_galleryimages_as_galleryindex_galleryimage %]
                                                </div>

                                                [% server:if_count_galleryimages %]
                                                    <button type="button" class="zl-digital-about-slider__button zl-digital-about-slider__button--prev" data-about-prev aria-label="[% server:text_previous_image_aria_label %]">
                                                        <i data-feather="chevron-left" data-developer-action-icon aria-hidden="true"></i>
                                                    </button>

                                                    <button type="button" class="zl-digital-about-slider__button zl-digital-about-slider__button--next" data-about-next aria-label="[% server:text_next_image_aria_label %]">
                                                        <i data-feather="chevron-right" data-developer-action-icon aria-hidden="true"></i>
                                                    </button>

                                                [% server:end_count_galleryimages %]
                                            </div>

                                            <div class="zl-digital-about-slider__footer">
                                                <span class="zl-digital-about-slider__counter" data-about-counter>1 / [% server:value_galleryimages %]</span>

                                                <div class="zl-digital-about-slider__dots">

                                                    [% server:loop_galleryimages_as_galleryindex_galleryimage_primary %]
                                                        <button
                                                            type="button"
                                                            class="zl-digital-about-slider__dot[% server:value_galleryindex %]"
                                                            data-about-dot="[% server:value_galleryindex_data_about_dot %]"
                                                            aria-label="[% server:text_gallery_image_aria_label %]"></button>

                                                    [% server:end_galleryimages_as_galleryindex_galleryimage_primary %]
                                                </div>
                                            </div>
                                        </div>

                                    [% server:end_galleryimages %]
                                    <div class="zl-digital-content fullView">[% server:text_product_description_not_found %]</div>

                                    [% server:if_tags %]
                                        <div class="zl-digital-chips mt-5">

                                            [% server:loop_tags_as_tag %]
                                                <span class="zl-digital-chip">#[% server:value_tag %]</span>

                                            [% server:end_tags_as_tag %]
                                        </div>

                                    [% server:end_tags %]
                                </div>

                                <div class="tab-pane fade" id="[% server:value_tabprefix_detail %]requirements">
                                    <div class="zl-digital-spec-grid mb-5">
                                        <div class="zl-digital-spec"><span>[% text:game_modes %]</span><strong>[% server:text_not_specified %]</strong></div>
                                        <div class="zl-digital-spec"><span>[% text:supported_software %]</span><strong>[% server:text_not_specified_primary %]</strong></div>
                                        <div class="zl-digital-spec"><span>[% text:supported_versions %]</span>
                                            <div class="zl-digital-chips">

                                                [% server:if_versions_foreach_versions_as_version %]
                                                    <span class="zl-digital-chip">[% server:value_version %]</span>

                                                    [% server:server_logic_alternate %]
                                                    <span class="zl-digital-chip">[% text:not_specified %]</span>

                                                [% server:end_getproducts_producttype_equal_software %]
                                            </div>
                                        </div>
                                        <div class="zl-digital-spec"><span>[% text:license_usage %]</span><strong>[% text:permanent %]</strong></div>
                                    </div>
                                    <div class="zl-digital-content">[% server:text_extra_requirement_information_not_found %]</div>
                                </div>

                                <div class="tab-pane fade" id="[% server:value_tabprefix_item %]videos">

                                    [% server:if_videos %]
                                        <div class="zl-digital-video-grid">

                                            [% server:loop_videos_as_video %]

                                                [% server:prepare_videoid_videourl_videocover %]
                                                <a class="zl-digital-video" data-fslightbox="lightbox-youtube" href="[% server:value_videourl_url %]" style="[% server:value_videocover %]" aria-label="[% text:video_open %]"></a>

                                            [% server:end_videos_as_video %]
                                        </div>

                                    [% server:else_videos %]
                                        <div class="zl-digital-empty">[% text:no_video_added_for_this_product %]</div>

                                    [% server:end_videos %]
                                </div>

                                <div class="tab-pane fade" id="[% server:value_tabprefix_state %]updates">

                                    [% server:if_productupdates %]
                                        <div class="zl-digital-timeline">

                                            [% server:loop_productupdates_as_update %]
                                                <article class="zl-digital-update">
                                                    <div class="zl-digital-update-head">
                                                        <strong>[% text:update %][% server:value_update_version_update_version %]</strong>
                                                        <span>[% server:value_update_created_kick_update_created_kick %]</span>
                                                    </div>
                                                    <div class="zl-digital-update-body">[% server:value_update_content %]</div>
                                                    <div class="zl-digital-update-foot"><span>[% server:value_update_downloads %] [% text:download_lowercase %]</span></div>
                                                </article>

                                            [% server:end_productupdates_as_update %]
                                        </div>

                                    [% server:else_productupdates %]
                                        <div class="zl-digital-empty">[% text:no_update_published_yet %]</div>

                                    [% server:end_productupdates %]
                                </div>

                                <div class="tab-pane fade" id="[% server:value_tabprefix_content %]reviews">

                                    [% server:if_productreviews %]
                                        <div class="zl-digital-review-grid">

                                            [% server:loop_productreviews_as_review %]

                                                [% server:prepare_reviewuserid_reviewrating_reviewcontent %]
                                                <article class="zl-digital-review">
                                                    <div class="zl-digital-review-head">
                                                        <div class="zl-digital-review-user">
                                                            <img class="lozad" data-src="[% server:value_reviewuserid_data_src %]" alt="">
                                                            <div>[% server:value_reviewuserid %]<div class="zl-digital-stars">[% server:value_reviewrating %]</div>
                                                            </div>
                                                        </div>
                                                        <small class="text-muted">[% server:value_review_created_kick_review_created_kick %]</small>
                                                    </div>
                                                    <p>[% server:value_reviewcontent %]</p>
                                                </article>

                                            [% server:end_productreviews_as_review %]
                                        </div>

                                    [% server:else_productreviews %]
                                        <div class="zl-digital-empty">[% text:no_reviews_for_this_product_yet %]</div>

                                    [% server:end_productreviews %]
                                </div>
                            </div>
                        </main>

                        <aside class="zl-digital-sidebar">
                            <section class="zl-digital-side-card">
                                <h3 class="zl-digital-side-title">[% text:developer %]</h3>
                                <div class="zl-digital-developer">

                                    [% server:if_developeravatar_not_equal %]
                                        <img class="lozad" data-src="[% server:value_developeravatar_data_src %]" alt="">

                                    [% server:end_developeravatar_not_equal %]
                                    <div class="zl-digital-developer-meta">
                                        [% server:text_unknown %] <span>[% server:text_participation %]</span>
                                    </div>
                                </div>
                                <div class="zl-digital-info-list">

                                    [% server:if_not_empty_developerprofile_minecraft %]
                                        <div class="zl-digital-info-row"><span>[% text:minecraft %]</span><strong>[% server:value_developerprofile_minecraft %]</strong></div>

                                    [% server:end_not_empty_developerprofile_minecraft %]

                                    [% server:if_not_empty_developerprofile_location %]
                                        <div class="zl-digital-info-row"><span>[% text:location %]</span><strong>[% server:value_developerprofile_location %]</strong></div>

                                    [% server:end_not_empty_developerprofile_location %]

                                    [% server:if_not_empty_developerprofile_discord %]
                                        <div class="zl-digital-info-row"><span>[% text:discord %]</span><strong>[% server:value_developerprofile_discord %]</strong></div>

                                    [% server:end_not_empty_developerprofile_discord %]
                                </div>
                            </section>

                            <section class="zl-digital-side-card">
                                <h3 class="zl-digital-side-title">[% text:product_information %]</h3>
                                <div class="zl-digital-info-list">
                                    <div class="zl-digital-info-row"><span>[% text:publication %]</span><strong>[% server:value_getproducts_ossta_primary %]</strong></div>
                                    <div class="zl-digital-info-row"><span>[% text:latest_update %]</span><strong>[% server:text_none_primary %]</strong></div>
                                    <div class="zl-digital-info-row"><span>[% text:version %]</span><strong>[% server:value_latestupdate_version_latestupdate_version %]</strong></div>
                                    <div class="zl-digital-info-row"><span>[% text:agreement %]</span><strong><a href="/terms/sale" target="_blank">[% text:view %]</a></strong></div>
                                </div>
                            </section>

                            <section class="zl-digital-side-card zl-digital-performance">
                                <h3 class="zl-digital-side-title">[% text:product_performance %]</h3>

                                <div class="zl-digital-performance-list">
                                    <div class="zl-digital-performance-item is-download">
                                        <div class="zl-digital-performance-head">
                                            <span>[% text:download_rate %]</span>
                                            <strong>[% server:value_digitaldownloadrate %]%</strong>
                                        </div>
                                        <div class="zl-digital-progress" style="--progress: [% server:value_digitaldownloadrate_primary %]%;">
                                            <span></span>
                                        </div>
                                    </div>

                                    <div class="zl-digital-performance-item is-sales">
                                        <div class="zl-digital-performance-head">
                                            <span>[% text:sales_rate %]</span>
                                            <strong>[% server:value_digitalsalesrate %]%</strong>
                                        </div>
                                        <div class="zl-digital-progress" style="--progress: [% server:value_digitalsalesrate_primary %]%;">
                                            <span></span>
                                        </div>
                                    </div>

                                    <div class="zl-digital-performance-item is-rating">
                                        <div class="zl-digital-performance-head">
                                            <span>[% text:rating %]</span>
                                            <strong>[% server:value_ratingaverage_primary %] / 5</strong>
                                        </div>
                                        <div class="zl-digital-progress" style="--progress: [% server:value_digitalratingrate %]%;">
                                            <span></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="zl-digital-rating-stars">
                                    <div class="zl-digital-rating-stars__visual" style="--rating-width: [% server:value_digitalratingrate_primary %]%;">
                                        <span class="zl-digital-rating-stars__back">★★★★★</span>
                                        <span class="zl-digital-rating-stars__fill">★★★★★</span>
                                    </div>

                                    <div class="zl-digital-rating-stars__meta">
                                        <strong>[% server:value_ratingaverage_tertiary %]</strong>
                                        <span>[% server:text_review_count_primary %]</span>
                                    </div>
                                </div>
                            </section>

                            [% server:if_relatedproducts %]
                                <section class="zl-digital-side-card">
                                    <h3 class="zl-digital-side-title">[% text:similar_products %]</h3>
                                    <div class="zl-digital-related">

                                        [% server:loop_relatedproducts_as_related %]
                                            <a class="zl-digital-related-link" href="/shop/[% server:value_related_categoryslug_url %]/[% server:value_related_id_url %]/[% server:value_related_slug_url %]">
                                                <img class="lozad" data-src="/Files/Assets/img/store/products/[% server:value_related_image_id_data_src %].[% server:value_related_image_type_data_src %]" alt="">
                                                <span><strong>[% server:value_related_name %]</strong><span>[% server:value_related_details %]</span></span>
                                            </a>

                                        [% server:end_relatedproducts_as_related %]
                                    </div>
                                </section>

                            [% server:end_relatedproducts %]
                        </aside>
                    </div>
                </div>
            </div>

        [% server:else_product_rowcount_item %]
            <div class="col-12 row d-flex justify-content-center zonely-shop-comparison-row">
                <div class="col-12">
                    <div class="row g-3 align-items-stretch znx-products-grid">
                        <div class="zonely-shop-comparison-shell w-100">
                            <div class="p-0">

                                [% server:prepare_plugindata_featuresdata_columncount %]

                                [% server:if_not_empty_plugindata %]
                                    <div class="zonely-shop-comparison-scroll mb-4">
                                        <div
                                            class="zonely-shop-aligned-variant-grid"
                                            data-columns="[% server:value_columncount_data_columns %]"
                                            style="grid-template-columns:minmax(150px,1.1fr) repeat([% server:value_columncount %], minmax(0,1fr));">

                                            <div class="zonely-shop-variant-heading">
                                                [% text:features %]</div>

                                            [% server:loop_for_items %]

                                                [% server:if_not_has_plugindata_variantindex_not_is_array_plugindata %]
                                                    <div class="zonely-shop-variant-empty" aria-hidden="true"></div>

                                                    [% server:server_logic_detail %]

                                                [% server:end_not_has_plugindata_variantindex_not_is_array_plugindata %]

                                                [% server:prepare_pd_price_discounted_discountexpiry_discounttype_stocktype %]
                                                <div class="product-container zonely-shop-variant-card">
                                                    <div class="zl-shop-product zl-shop-product--variant">
                                                        <input type="hidden" class="inputProduct" value="[% server:value_getproducts_product_id_field_value %]">
                                                        <input type="hidden" class="inputProductOrder" value="[% server:value_pd_order_field_value %]">

                                                        <div class="zl-shop-product__body card-body d-flex flex-column gap-2">
                                                            <div class="zl-shop-variant-media" data-zl-variant-media>
                                                                <img
                                                                    class="zl-shop-media-backdrop zl-shop-variant-backdrop"
                                                                    data-zl-variant-backdrop
                                                                    data-src="[% server:value_pd_image_tertiary %]"
                                                                    alt=""
                                                                    aria-hidden="true">
                                                                <img
                                                                    class="zl-shop-variant-image"
                                                                    data-zl-variant-image
                                                                    src="[% server:value_pd_image_tertiary %]"
                                                                    data-src="[% server:value_pd_image_tertiary %]"
                                                                    alt="[% server:value_variantname_alt_text %]">
                                                                <span class="zl-shop-media-empty zl-shop-variant-media-empty" data-zl-media-empty aria-hidden="true">
                                                                    <i data-feather="package"></i>
                                                                </span>
                                                            </div>

                                                            <button
                                                                type="button"
                                                                class="zonely-shop-variant-title[% server:value_variantdetails_css_class %]"
                                                                [% server:value_variantdetails_variantname %]>
                                                                <span>[% server:value_variantname %]</span>

                                                                [% server:if_variantdetails_not_equal %]
                                                                    <span class="zonely-shop-tooltip-icon" aria-hidden="true"><i data-feather="info"></i></span>

                                                                [% server:end_variantdetails_not_equal %]
                                                            </button>

                                                            <div class="mb-3">

                                                                [% server:if_pricesummary_has_discount_tertiary %]
                                                                    <div class="small">
                                                                        <span class="text-danger text-decoration-line-through">
                                                                            [% server:value_pricesummary_original_with_tax_primary %] </span>
                                                                    </div>

                                                                [% server:end_pricesummary_has_discount_tertiary %]
                                                                <div class="fw-semibold">
                                                                    [% server:value_pricesummary_final_with_tax_primary %] </div>
                                                            </div>

                                                            [% server:run_zonelyshoprenderquantitycontrol_content %]

                                                            <div class="zonely-shop-card-actions">
                                                                <button
                                                                    type="button"
                                                                    class="zonely-shop-card-action zonely-shop-card-action-cart zonely-add-to-cart addToCartButton"
                                                                    data-buynow="false"
                                                                    [% server:value_outofstock_alternate %]>
                                                                    <span class="zonely-shop-card-action-label">[% text:add_to_cart %]</span>
                                                                </button>

                                                                <button
                                                                    type="button"
                                                                    class="zonely-shop-card-action zonely-shop-card-action-buy zonely-product-view minecraftView"
                                                                    data-view="minecraft"
                                                                    data-id="[% server:value_getproducts_product_id_field_value %]"
                                                                    data-order="[% server:value_pd_order_field_value %]"
                                                                    [% server:value_outofstock_alternate %]>
                                                                    <span class="zonely-shop-card-action-label">[% text:buy_now %]</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            [% server:end_for_items %]
                                        </div>
                                    </div>

                                [% server:else_not_empty_plugindata %]
                                    <div class="alert alert-warning mb-4">
                                        [% text:product_options_not_found %]</div>

                                [% server:end_not_empty_plugindata %]

                                [% server:if_not_empty_featuresdata_columncount %]
                                    <div class="zonely-shop-comparison-scroll mt-4">
                                        <div
                                            class="zonely-shop-comparison-grid"
                                            data-columns="[% server:value_columncount_primary %]"
                                            style="grid-template-columns:minmax(150px,1.1fr) repeat([% server:value_columncount_tertiary %], minmax(0,1fr));">

                                            <div class="zonely-shop-comparison-cell is-heading is-feature">
                                                [% text:features %]</div>

                                            [% server:loop_for_items_primary %]

                                                [% server:prepare_columnname %]
                                                <div class="zonely-shop-comparison-cell is-heading">
                                                    [% server:value_columnname %] </div>

                                            [% server:end_for_items_primary %]

                                            [% server:loop_featuresdata_as_feature %]

                                                [% server:prepare_fname_desc %]
                                                <div class="zonely-shop-comparison-cell is-feature">
                                                    <div class="zonely-shop-feature-label">
                                                        <span>[% server:value_fname %]</span>

                                                        [% server:if_desc_not_equal %]
                                                            <button
                                                                type="button"
                                                                class="zonely-shop-feature-info zonely-shop-css-tooltip"
                                                                data-tooltip="[% server:value_desc_data_tooltip %]"
                                                                aria-label="[% server:value_desc_aria_label %]">
                                                                <i data-feather="info" aria-hidden="true"></i>
                                                            </button>

                                                        [% server:end_desc_not_equal %]
                                                    </div>
                                                </div>

                                                [% server:loop_for_items_tertiary %]

                                                    [% server:prepare_value_symbol_textvalue_ispositive %]
                                                    <div class="zonely-shop-comparison-cell">
                                                        <div class="zonely-shop-comparison-value">

                                                            [% server:if_ispositive %]
                                                                <span class="text-success" aria-label="[% text:available %]">
                                                                    <i data-feather="check"></i>
                                                                </span>

                                                            [% server:elseif_isnegative %]
                                                                <span class="text-danger" aria-label="[% text:none %]">
                                                                    <i data-feather="x"></i>
                                                                </span>

                                                            [% server:end_ispositive %]

                                                            [% server:if_textvalue_not_equal %]
                                                                <span class="small text-muted">[% server:value_textvalue %]</span>

                                                            [% server:end_textvalue_not_equal %]
                                                        </div>
                                                    </div>

                                                [% server:end_for_items_tertiary %]

                                            [% server:end_featuresdata_as_feature %]
                                        </div>
                                    </div>

                                [% server:elseif_empty_featuresdata %]
                                    <div class="alert alert-warning mt-4 mb-0">
                                        [% text:feature_table_not_found %]</div>

                                [% server:end_not_empty_featuresdata_columncount %]
                            </div>
                        </div>

                        [% script "Scripts/Main/main.shop.php" bundle="icons"  %]

                    </div>
                </div>
            </div>

        [% server:end_product_rowcount_item %]

    [% server:else_prepare_mvcfragmentvars_message %]

        [% server:run_load_tertiary %]

    [% server:end_prepare_mvcfragmentvars_message %]

[% server:else_prepare_mvcfragmentvars_link %]

    [% server:run_load_alternate %]

[% server:end_prepare_mvcfragmentvars_link %]
</div>

[% script "Scripts/Main/main.shop.php" bundle="icons-primary"  %]
[% script "Scripts/Main/main.shop.php" bundle="media-fallback-v384" %]

<div id="zonely-product-drawer-container"></div>

</div>
[% script "Scripts/Main/main.shop.php" bundle="filters"  %]
[% script "Scripts/Main/main.shop.php" bundle="init"  %]

[% server:else_prepare_mvcfragmentvars_footer %]

    [% server:prepare_mvcfragmentvars_status %]

    [% server:if_listeners_rowcount_alternate %]

        [% server:loop_listeners_as_listenerslist_alternate %]
            <div class="card shadow-sm mt-5">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <a href="/shop/[% server:value_listenerslist_slug_alternate %]" class="text-dark text-hover-primary">
                            [% server:value_listenerslist_name_alternate %] </a>
                    </h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-row-bordered mb-0">
                            <tbody class="fw-semibold text-gray-600">

                                [% server:prepare_mvcfragmentvars_pricesummary_discountedpricecheck_globaldiscountscheck_origbaseprice %]
                                <tr class="align-middle product-container">
                                    <td style="width: 100px;">
                                        <img data-src="/Files/Assets/img/store/products/[% server:value_getproducts_image_idx_getproducts_image_typex %]" alt="" class="lozad img-fluid rounded" style="max-width: 100px; height: auto;">
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            [% server:value_getproducts_namex_tertiary %] <small class="text-muted">
                                                [% server:value_getproducts_details_item %] </small>

                                            [% server:if_getproducts_stock_not_equal_getproducts_stock_equal %]
                                                <span class="badge badge-danger">[% text:stock_out %]</span>

                                            [% server:end_getproducts_stock_not_equal_getproducts_stock_equal %]
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold">

                                            [% server:if_discountedpricecheck_globaldiscountscheck %]
                                                <del class="text-danger">[% server:value_origpricewithtax %]</del>
                                                <br>
                                                <span class="text-primary">[% server:value_newpricewithtax %]</span>

                                            [% server:else_discountedpricecheck_globaldiscountscheck %]
                                                [% server:value_origpricewithtax_primary %]

                                            [% server:end_discountedpricecheck_globaldiscountscheck %]
                                        </div>
                                    </td>
                                    <td class="text-end" style="width: 150px;">

                                        [% server:if_getproducts_paidfreestatus_not_equal_result %]
                                            <a class="zonely-product-view btn btn-sm btn-primary productView[% server:value_outofstock_item %]" data-view="product" data-id="[% server:value_getproducts_idx_data_id %]" [% server:value_outofstock_state %]>
                                                [% text:buy_now %]</a>

                                        [% server:else_getproducts_paidfreestatus_not_equal_result %]
                                            <span class="badge badge-success">[% text:free %]</span>

                                        [% server:end_getproducts_paidfreestatus_not_equal_result %]
                                    </td>
                                </tr>

                                [% server:server_logic_item %]
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        [% server:end_listeners_as_listenerslist_alternate %]

    [% server:else_listeners_rowcount_alternate %]
        <div class="alert alert-info">
            <h5>[% text:data_not_found_alert %]</h5>
            <p>[% text:no_meaningful_data_found_alert %]</p>
        </div>

    [% server:end_listeners_rowcount_alternate %]
    <div id="zonely-product-drawer-container"></div>

[% server:end_prepare_mvcfragmentvars_status %]
</div>
