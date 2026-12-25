[% style "Styles/Store/product_search.php" %]

[% server:if_addons_ingame_1 %]

[% server:end_if_product_search %]
<div class="container-xxl">
    <div class="row g-0 g-xl-5 g-xxl-8">
        <div class="mb-10">
            <div class="row g-5 g-xxl-8 justify-content-around">

                [% server:prepare_sql %]

                [% server:if_product_row_count_0 %]

                    [% server:loop_foreach_product_as_get_products %]

                        [% server:if_get_products_source_product %]

                            [% server:if_get_products_product_type_minecraft %]

                                [% server:if_get_products_gametype_1 %]

                                    [% server:prepare_plugin_data %]

                                    <div class="col-md-3 col-xxl-3 col-lg-12 product-container">
                                        <div class="symbol" style="display: block !important;">
                                            <div class="card shadow-none">
                                                <div class="card-body p-0">

                                                    [% server:if_product_count_2 %]
                                                        <input type="hidden" class="inputProduct" value="
                                                            [% server:value_get_products %]
                                                            ">
                                                        <input type="hidden" class="inputProductOrder" value="
                                                            [% server:value_order %]
                                                            ">
                                                        <button type="button" class="btn btn-sm btn-light-success circle addToCartButton" data-buynow="false">
                                                            <span class="svg-icon svg-icon-muted svg-icon-17x">
                                                                [% icon "drawer_product_search_icon" %]
                                                            </span>
                                                        </button>

                                                    [% server:end_if_product_search_primary %]
                                                    <div class="overlay rounded overflow-hidden">
                                                        <div class="overlay-wrapper rounded text-center py-12">

                                                            [% server:if_product_count_1 %]
                                                                <div class="d-flex flex-wrap justify-content-center gap-2 py-10">

                                                                    [% server:loop_foreach_array_slice_plugin_data_0_4_as_pd %]

                                                                        [% server:if_empty_pd_image %]
                                                                            <img src="
                                                                                [% server:value_pd %]
                                                                                " class="rounded shadow-sm" width="40" height="40" style="object-fit: cover;" alt="[% text:sub_product %]">

                                                                        [% server:end_if_product_search_secondary %]

                                                                    [% server:end_loop_product_search %]
                                                                </div>

                                                            [% server:else_product_search %]

                                                                [% server:loop_foreach_array_slice_plugin_data_0_4_as_pd_primary %]

                                                                    [% server:if_empty_pd_image_primary %]
                                                                        <img data-src="
                                                                            [% server:value_pd_primary %]
                                                                            " alt="" class="lozad mw-100 w-150px py-10">

                                                                    [% server:end_if_product_search_alternate %]

                                                                [% server:end_loop_product_search_primary %]

                                                            [% server:end_if_product_search_additional %]
                                                        </div>
                                                        <div class="overlay-layer bg-opacity-25">

                                                            [% server:if_product_count_1_primary %]
                                                                <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/
                                                                    [% server:value_get_products_primary %]
                                                                    /
                                                                    [% server:value_get_products_secondary %]
                                                                    /
                                                                    [% server:value_get_products_alternate %]
                                                                    ">[% text:view %]</a>

                                                            [% server:else_product_search_primary %]

                                                            [% server:end_if_product_search_extended %]
                                                        </div>
                                                    </div>

                                                    [% server:if_get_products_paid_free_status_1 %]

                                                        [% server:if_stock_type_limited %]

                                                            [% server:if_total_stock_0 %]
                                                                <span class="symbol-badge badge badge-danger start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:out_of_stock_alert %]</span>

                                                            [% server:elseif_elseif_total_stock_0 %]
                                                                <span class="symbol-badge badge badge-dark start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:stock_latest %]
                                                                    [% server:value_total_stock %]
                                                                    [% text:product_alert_lowercase %]</span>

                                                            [% server:end_if_product_search_fallback %]

                                                        [% server:end_if_product_search_final %]

                                                        [% server:if_product_count_2_primary %]
                                                            <span class="ribbon ribbon-start ribbon-clip start-0">
                                                                <div style="width:150px;" class="ribbon-label">
                                                                    <span class="d-flex align-items-center gap-2">

                                                                        [% server:if_isset_display_new %]
                                                                            <del>
                                                                                [% server:run_product_search %]
                                                                            </del><small>/</small>
                                                                            <span class="fw-bolder">
                                                                                [% server:run_product_search_primary %]
                                                                            </span>

                                                                        [% server:else_product_search_secondary %]
                                                                            <del>
                                                                                [% server:run_product_search_secondary %]
                                                                            </del>

                                                                        [% server:end_if_product_search_detail %]
                                                                    </span>
                                                                    <span class="ribbon-inner"></span>
                                                                </div>
                                                            </span>

                                                        [% server:end_if_product_search_summary %]

                                                    [% server:end_if_product_search_current %]
                                                    <div class="text-center mt-5 mb-5 d-flex flex-column">

                                                        [% server:if_product_count_2_secondary %]
                                                            <a class="minecraftView fs-4 fw-bolder text-gray-800 text-hover-info mb-1"
                                                                data-id="
                                                                [% server:value_get_products_additional %]
                                                                " data-order="
                                                                [% server:value_pd_secondary %]
                                                                ">

                                                                [% server:prepare_product_names %]
                                                            </a>

                                                        [% server:else_product_search_alternate %]
                                                            <a href="/shop/
                                                                [% server:value_get_products_extended %]
                                                                /
                                                                [% server:value_get_products_fallback %]
                                                                /
                                                                [% server:value_get_products_final %]
                                                                " class="fs-4 fw-bolder text-gray-800 text-hover-info mb-1">

                                                                [% server:prepare_product_names_primary %]
                                                            </a>

                                                        [% server:end_if_product_search_next %]
                                                        <span class="fs-6 p-3">
                                                            [% server:value_get_products_detail %]
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="card-footer d-flex justify-content-between">

                                                    [% server:prepare_selected_rains %]

                                                    [% server:if_get_products_paid_free_status_1_primary %]
                                                        <div>
                                                            [% text:product_search_message %]
                                                        </div>

                                                    [% server:else_product_search_additional %]
                                                        <div>
                                                            [% server:value_selected_rains %]
                                                            [% text:sold %]
                                                        </div>

                                                    [% server:end_if_product_search_previous %]

                                                    [% server:prepare_rating3 %]

                                                    [% server:if_rating_juni_50 %]
                                                        <div class="rating">
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>

                                                    [% server:elseif_elseif_rating_juni_50 %]
                                                        <div class="rating">
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>

                                                    [% server:else_product_search_extended %]
                                                        <div class="rating">
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>
                                                    [% server:additional_end_if_product_search %]
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                [% server:elseif_elseif_get_products_gametype_2 %]

                                    [% server:prepare_skin_data %]

                                    <div class="col-md-3 col-xxl-3 col-lg-12 product-container">
                                        <div class="symbol" style="display: block !important;">
                                            <div class="card shadow-none">
                                                <div class="card-body p-0">

                                                    [% server:if_product_count_2_alternate %]
                                                        <input type="hidden" class="inputSkin" value="
                                                            [% server:value_get_products_summary %]
                                                            ">
                                                        <button type="button" class="btn btn-sm btn-light-success circle addToCartButton" data-buynow="false">
                                                            <span class="svg-icon svg-icon-muted svg-icon-17x">
                                                                [% icon "drawer_product_search_icon" %]
                                                            </span>
                                                        </button>
                                                    [% server:extended_additional_end_if_product_search %]
                                                    <div class="overlay rounded overflow-hidden">
                                                        <div class="overlay-wrapper rounded text-center py-12">

                                                            [% server:if_product_count_1_secondary %]
                                                                <div class="d-flex flex-wrap justify-content-center gap-2 py-10">

                                                                    [% server:loop_foreach_array_slice_skin_data_0_4_as_pd %]

                                                                        [% server:if_empty_pd_image_secondary %]
                                                                            <img src="
                                                                                [% server:value_pd_alternate %]
                                                                                " class="rounded shadow-sm" width="40" height="40" style="object-fit: cover;" alt="[% text:sub_product %]">
                                                                        [% server:extended_extended_additional_end_if_product_search %]

                                                                    [% server:end_loop_product_search_secondary %]
                                                                </div>

                                                            [% server:else_product_search_fallback %]

                                                                [% server:loop_foreach_array_slice_skin_data_0_4_as_pd_primary %]

                                                                    [% server:if_empty_pd_image_alternate %]
                                                                        <img data-src="
                                                                            [% server:value_pd_additional %]
                                                                            " alt="" class="lozad mw-100 w-150px py-10">
                                                                    [% server:extended_extended_extended_additional_end_if_product_search %]

                                                                [% server:end_loop_product_search_alternate %]
                                                            [% server:extended_extended_extended_extended_additional_end_if_product_search %]
                                                        </div>
                                                        <div class="overlay-layer bg-opacity-25">

                                                            [% server:if_product_count_1_alternate %]
                                                                <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/
                                                                    [% server:value_get_products_current %]
                                                                    /
                                                                    [% server:value_get_products_next %]
                                                                    /
                                                                    [% server:value_get_products_previous %]
                                                                    ">[% text:view %]</a>

                                                            [% server:else_product_search_final %]
                                                            [% server:extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        </div>
                                                    </div>

                                                    [% server:if_get_products_paid_free_status_1_secondary %]

                                                        [% server:if_stock_type_limited_primary %]

                                                            [% server:if_total_stock_0_primary %]
                                                                <span class="symbol-badge badge badge-danger start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:out_of_stock_alert %]</span>

                                                            [% server:elseif_elseif_total_stock_0_primary %]
                                                                <span class="symbol-badge badge badge-dark start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:stock_latest %]
                                                                    [% server:value_total_stock_primary %]
                                                                    [% text:product_alert_lowercase %]</span>

                                                            [% server:extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                                        [% server:if_product_count_2_additional %]
                                                            <span class="ribbon ribbon-start ribbon-clip start-0">
                                                                <div style="width:150px;" class="ribbon-label">
                                                                    <span class="d-flex align-items-center gap-2">

                                                                        [% server:if_isset_display_new_primary %]
                                                                            <del>
                                                                                [% server:run_product_search_alternate %]
                                                                            </del><small>/</small>
                                                                            <span class="fw-bolder">
                                                                                [% server:run_product_search_additional %]
                                                                            </span>

                                                                        [% server:else_product_search_detail %]
                                                                            <del>
                                                                                [% server:run_product_search_extended %]
                                                                            </del>
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                                    </span>
                                                                    <span class="ribbon-inner"></span>
                                                                </div>
                                                            </span>
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                    <div class="text-center mt-5 mb-5 d-flex flex-column">

                                                        [% server:if_product_count_2_extended %]
                                                            <a class="skinAffiliationView fs-4 fw-bolder text-gray-800 text-hover-info mb-1"
                                                                data-id="
                                                                [% server:additional_value_get_products %]
                                                                ">

                                                                [% server:prepare_product_names_secondary %]
                                                            </a>

                                                        [% server:else_product_search_summary %]
                                                            <a href="/shop/
                                                                [% server:extended_additional_value_get_products %]
                                                                /
                                                                [% server:extended_extended_additional_value_get_products %]
                                                                /
                                                                [% server:extended_extended_extended_additional_value_get_products %]
                                                                " class="fs-4 fw-bolder text-gray-800 text-hover-info mb-1">

                                                                [% server:prepare_product_names_alternate %]
                                                            </a>
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        <span class="fs-6 p-3">
                                                            [% server:extended_extended_extended_extended_additional_value_get_products %]
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="card-footer d-flex justify-content-between">

                                                    [% server:prepare_selected_rains_primary %]

                                                    [% server:if_get_products_paid_free_status_1_alternate %]
                                                        <div>
                                                            [% text:product_search_message %]
                                                        </div>

                                                    [% server:else_product_search_current %]
                                                        <div>
                                                            [% server:value_selected_rains_primary %]
                                                            [% text:sold %]
                                                        </div>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                                    [% server:prepare_rating3_primary %]

                                                    [% server:if_rating_juni_50_primary %]
                                                        <div class="rating">
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>

                                                    [% server:elseif_elseif_rating_juni_50_primary %]
                                                        <div class="rating">
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>

                                                    [% server:else_product_search_next %]
                                                        <div class="rating">
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                [% server:elseif_elseif_get_products_gametype_3 %]

                                    [% server:prepare_skin_data_primary %]

                                    <div class="col-md-3 col-xxl-3 col-lg-12 product-container">
                                        <div class="symbol" style="display: block !important;">
                                            <div class="card shadow-none">
                                                <div class="card-body p-0">

                                                    [% server:if_product_count_2_fallback %]
                                                        <input type="hidden" class="inputOneSkin" value="
                                                            [% server:extended_extended_extended_extended_extended_additional_value_get_products %]
                                                            ">
                                                        <button type="button" class="btn btn-sm btn-light-success circle addToCartButton" data-buynow="false">
                                                            <span class="svg-icon svg-icon-muted svg-icon-17x">
                                                                [% icon "drawer_product_search_icon" %]
                                                            </span>
                                                        </button>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                    <div class="overlay rounded overflow-hidden">
                                                        <div class="overlay-wrapper rounded text-center">
                                                            <div
                                                                id="skin_container_
                                                                [% server:extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                "
                                                                class="skin-container col-12 d-flex justify-content-center"
                                                                data-skin-url="
                                                                [% server:controller_url_skin_full_skin %]
                                                                "
                                                                style="display:inline-block;">
                                                            </div>
                                                            <div class="overlay-layer bg-opacity-25">

                                                                [% server:if_product_count_1_additional %]
                                                                    <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                        /
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                        /
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                        ">[% text:view %]</a>

                                                                [% server:else_product_search_previous %]
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                            </div>
                                                        </div>

                                                        [% server:if_get_products_paid_free_status_1_additional %]

                                                            [% server:if_stock_type_limited_secondary %]

                                                                [% server:if_total_stock_0_secondary %]
                                                                    <span class="symbol-badge badge badge-danger start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:out_of_stock_alert %]</span>

                                                                [% server:elseif_elseif_total_stock_0_secondary %]
                                                                    <span class="symbol-badge badge badge-dark start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:stock_latest %]
                                                                        [% server:value_total_stock_secondary %]
                                                                        [% text:product_alert_lowercase %]</span>

                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                                            [% server:if_product_count_2_final %]
                                                                <span class="ribbon ribbon-start ribbon-clip start-0">
                                                                    <div style="width:150px;" class="ribbon-label">
                                                                        <span class="d-flex align-items-center gap-2">

                                                                            [% server:if_isset_display_new_secondary %]
                                                                                <del>
                                                                                    [% server:run_product_search_fallback %]
                                                                                </del><small>/</small>
                                                                                <span class="fw-bolder">
                                                                                    [% server:run_product_search_final %]
                                                                                </span>
                                                                            [% server:additional_else_product_search %]
                                                                                <del>
                                                                                    [% server:run_product_search_detail %]
                                                                                </del>
                                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                                        </span>
                                                                        <span class="ribbon-inner"></span>
                                                                    </div>
                                                                </span>
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        <div class="text-center mt-5 mb-5 d-flex flex-column">

                                                            [% server:if_product_count_2_detail %]
                                                                <a class="skinView fs-4 fw-bolder text-gray-800 text-hover-info mb-1"
                                                                    data-id="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                    ">

                                                                    [% server:prepare_product_names_additional %]
                                                                    [% _("Skini") %]
                                                                </a>
                                                            [% server:extended_additional_else_product_search %]
                                                                <a href="/shop/
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                    /
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                    /
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                    " class="fs-4 fw-bolder text-gray-800 text-hover-info mb-1">

                                                                    [% server:prepare_product_names_extended %]
                                                                </a>
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                            <span class="fs-6 p-3">
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer d-flex justify-content-between">

                                                        [% server:prepare_selected_rains_secondary %]

                                                        [% server:if_get_products_paid_free_status_1_extended %]
                                                            <div>
                                                                [% text:product_search_message %]
                                                            </div>
                                                        [% server:extended_extended_additional_else_product_search %]
                                                            <div>
                                                                [% server:value_selected_rains_secondary %]
                                                                [% text:sold %]
                                                            </div>
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                                        [% server:prepare_rating3_secondary %]

                                                        [% server:if_rating_juni_50_secondary %]
                                                            <div class="rating">
                                                                <div class="rating-label checked">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                            </div>

                                                        [% server:elseif_elseif_rating_juni_50_secondary %]
                                                            <div class="rating">
                                                                <div class="rating-label checked">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label checked">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label checked">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label checked">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label checked">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        [% server:extended_extended_extended_additional_else_product_search %]
                                                            <div class="rating">
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                                <div class="rating-label">
                                                                    <span class="svg-icon svg-icon-1">
                                                                        [% icon "drawer_reviews_update_icon" %]
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                [% server:elseif_elseif_get_products_gametype_4 %]

                                    [% server:prepare_cosmetic_data %]

                                    <div class="col-md-3 col-xxl-3 col-lg-12 product-container">
                                        <div class="symbol" style="display: block !important;">
                                            <div class="card shadow-none">
                                                <div class="card-body p-0">

                                                    [% server:if_product_count_2_summary %]
                                                        <input type="hidden" class="inputCosmetic" value="
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                            ">
                                                        <button type="button" class="btn btn-sm btn-light-success circle addToCartButton" data-buynow="false">
                                                            <span class="svg-icon svg-icon-muted svg-icon-17x">
                                                                [% icon "drawer_product_search_icon" %]
                                                            </span>
                                                        </button>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                    <div class="overlay rounded overflow-hidden">
                                                        <div class="overlay-wrapper rounded text-center">
                                                            <div
                                                                id="cosmetic_container_
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                "
                                                                data-id="
                                                                [% server:value_cosmetic_data %]
                                                                "
                                                                data-type="
                                                                [% server:value_cosmetic_data_primary %]
                                                                "
                                                                class="cosmetic-container"
                                                                style="position: relative; display:inline-block;  zoom:60%; height:400px; ">
                                                                <img class="lead-img"
                                                                    src="/Files/Assets/img/lead.png"
                                                                    alt="[% _("Lead") %]"
                                                                    style="position:absolute; display:none; width:32px;height:78px;" />
                                                            </div>
                                                            <div class="overlay-layer bg-opacity-25">

                                                                [% server:if_product_count_1_extended %]
                                                                    <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                        /
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                        /
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                        ">[% text:view %]</a>
                                                                [% server:extended_extended_extended_extended_additional_else_product_search %]
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                            </div>
                                                        </div>

                                                        [% server:if_get_products_paid_free_status_1_fallback %]

                                                            [% server:if_stock_type_limited_alternate %]

                                                                [% server:if_total_stock_0_alternate %]
                                                                    <span class="symbol-badge badge badge-danger start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:out_of_stock_alert %]</span>

                                                                [% server:elseif_elseif_total_stock_0_alternate %]
                                                                    <span class="symbol-badge badge badge-dark start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:stock_latest %]
                                                                        [% server:value_total_stock_alternate %]
                                                                        [% text:product_alert_lowercase %]</span>

                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                                            [% server:if_product_count_2_current %]
                                                                <span class="ribbon ribbon-start ribbon-clip start-0">
                                                                    <div style="width:150px;" class="ribbon-label">
                                                                        <span class="d-flex align-items-center gap-2">

                                                                            [% server:if_isset_display_new_alternate %]
                                                                                <del>
                                                                                    [% server:run_product_search_summary %]
                                                                                </del><small>/</small>
                                                                                <span class="fw-bolder">
                                                                                    [% server:run_product_search_current %]
                                                                                </span>
                                                                            [% server:extended_extended_extended_extended_extended_additional_else_product_search %]
                                                                                <del>
                                                                                    [% server:run_product_search_next %]
                                                                                </del>
                                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                                        </span>
                                                                        <span class="ribbon-inner"></span>
                                                                    </div>
                                                                </span>
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        <div class="text-center mt-5 mb-5 d-flex flex-column">

                                                            [% server:if_product_count_2_next %]
                                                                <a class="cosmeticView fs-4 fw-bolder text-gray-800 text-hover-info mb-1"
                                                                    data-id="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                    ">

                                                                    [% server:prepare_product_names_fallback %]
                                                                    <span
                                                                        id="cosmetic_text_
                                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                        "
                                                                        data-id="
                                                                        [% server:value_cosmetic_data_secondary %]
                                                                        "
                                                                        data-type="
                                                                        [% server:value_cosmetic_data_alternate %]
                                                                        "
                                                                        class="cosmetic-container">
                                                                    </span>

                                                                [% server:run_product_search_previous %]
                                                                [% text:cosmetic %]
                                                            </a>
                                                        [% server:extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                            <a href="/shop/
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                /
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                /
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                                " class="fs-4 fw-bolder text-gray-800 text-hover-info mb-1">

                                                                [% server:prepare_product_names_final %]
                                                            </a>
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        <span class="fs-6 p-3">
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="card-footer d-flex justify-content-between">

                                                    [% server:prepare_selected_rains_alternate %]

                                                    [% server:if_get_products_paid_free_status_1_final %]
                                                        <div>
                                                            [% text:product_search_message %]
                                                        </div>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                        <div>
                                                            [% server:value_selected_rains_alternate %]
                                                            [% text:sold %]
                                                        </div>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                                    [% server:prepare_rating3_alternate %]

                                                    [% server:if_rating_juni_50_alternate %]
                                                        <div class="rating">
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>

                                                    [% server:elseif_elseif_rating_juni_50_alternate %]
                                                        <div class="rating">
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label checked">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                        <div class="rating">
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                            <div class="rating-label">
                                                                <span class="svg-icon svg-icon-1">
                                                                    [% icon "drawer_reviews_update_icon" %]
                                                                </span>
                                                            </div>
                                                        </div>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                        [% server:elseif_elseif_get_products_product_type_software %]

                            [% server:prepare_discounted_price_check %]

                            [% server:prepare_globaldiscounts_check %]
                            <div class="col-md-3 col-xxl-3 col-lg-12 product-container">
                                <div class="symbol" style="display: block !important;">
                                    <div class="card shadow-none">
                                        <div class="card-body p-0">

                                            [% server:if_get_products_paid_free_status_1_detail %]
                                                <input type="hidden" class="inputProduct" value="
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                    ">
                                                <button type="button" class="btn btn-sm btn-light-success circle addToCartButton" data-buynow="false">
                                                    <span class="svg-icon svg-icon-muted svg-icon-17x">
                                                        [% icon "drawer_product_search_icon" %]
                                                    </span>
                                                </button>
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                            <div class="overlay rounded overflow-hidden">
                                                <div class="overlay-wrapper rounded text-center">
                                                    <img data-src="/Files/Assets/img/store/products/
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                        " alt="" class="lozad mw-100 w-150px py-10">
                                                </div>
                                                <div class="overlay-layer bg-opacity-25">

                                                    <a class="btn fw-bolder btn-sm btn-light-info me-2" href="/shop/
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                        /
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                        /
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                        ">[% text:view %]</a>

                                                </div>
                                            </div>

                                            [% server:if_get_products_paid_free_status_1_summary %]

                                                [% server:if_get_products_stock_1 %]

                                                    [% server:if_get_products_stock_0 %]
                                                        <span class="symbol-badge badge badge-danger start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:out_of_stock_alert %]</span>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                        <span class="symbol-badge badge badge-dark start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:stock_latest %]
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                            [% text:product_alert_lowercase %]</span>
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                <span class="ribbon ribbon-start ribbon-clip start-0">
                                                    <div style="width:130px;" class="ribbon-label">

                                                        [% server:prepare_base_price %]
                                                        <span class="d-flex align-items-center gap-2">

                                                            [% server:if_display_discounted_null %]
                                                                [% server:value_display_original %]
                                                                <small>/</small>
                                                                <span class="fw-bolder d-flex align-items-center gap-1">
                                                                    [% server:value_display_discounted %]
                                                                </span>
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                                [% server:value_display_original_primary %]
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                                        </span>
                                                        <span class="ribbon-inner"></span>
                                                    </div>
                                                </span>
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                            <div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">

                                                [% server:prepare_last_version %]
                                                <a href="/shop/
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                    /
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                    /
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                    " class="fs-4 fw-bolder text-gray-800 text-hover-info mb-1">
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                    [% server:value_list_last_version %]
                                                </a>
                                                <span class="fs-6 p-3">
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                                </span>
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex justify-content-between">

                                            [% server:prepare_selected_rains_additional %]

                                            [% server:if_get_products_paid_free_status_1_current %]
                                                <div>
                                                    [% text:product_search_message %]
                                                </div>
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                <div>
                                                    [% server:value_selected_rains_additional %]
                                                    [% text:sold %]
                                                </div>
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                            [% server:prepare_rating3_additional %]

                                            [% server:if_rating_juni_50_additional %]
                                                <div class="rating">
                                                    <div class="rating-label checked">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                </div>

                                            [% server:elseif_elseif_rating_juni_50_additional %]
                                                <div class="rating">
                                                    <div class="rating-label checked">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label checked">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label checked">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label checked">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label checked">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                </div>
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                <div class="rating">
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                    <div class="rating-label">
                                                        <span class="svg-icon svg-icon-1">
                                                            [% icon "drawer_reviews_update_icon" %]
                                                        </span>
                                                    </div>
                                                </div>
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                        </div>
                                    </div>
                                </div>
                            </div>
                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                    [% server:elseif_elseif_get_products_source_packet %]

                        [% server:prepare_is_packet %]
                    <div class="col-md-3 col-xxl-3 col-lg-12 product-container">
                        <div class="symbol" style="display: block !important;">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <input type="hidden" class="inputPackets" value="
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                        ">
                                    <button type="button" class="btn btn-sm btn-light-success circle addToCartButton" data-buynow="false">
                                        <span class="svg-icon svg-icon-muted svg-icon-17x">

                                            [% icon "drawer_product_search_icon_primary" %]
                                        </span>
                                    </button>
                                    <div class="overlay rounded overflow-hidden">
                                        <div class="overlay-wrapper rounded text-center">

                                            [% server:if_product_count_1_fallback %]
                                                <div class="d-flex flex-wrap justify-content-center gap-2 py-10">

                                                    [% server:loop_foreach_array_slice_collected_images_0_4_as_img_html %]
                                                        <div class="rounded shadow-sm" style="width:40px; height:40px; object-fit:cover;" alt="[% text:sub_product %]">
                                                            [% server:value_img_html %]
                                                        </div>

                                                    [% server:end_loop_product_search_additional %]
                                                </div>

                                            [% server:elseif_elseif_product_count_1 %]
                                                [% server:value_collected_images %]
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                        </div>
                                    </div>

                                    <span class="ribbon ribbon-start ribbon-clip start-0">
                                        <div style="width:130px;" class="ribbon-label">
                                            <span class="d-flex align-items-center gap-2">

                                                [% server:if_has_discount %]
                                                    [% server:value_old_price %]
                                                    <small>/</small>
                                                    <span class="fw-bolder d-flex align-items-center gap-1">
                                                        [% server:value_final_price %]
                                                    </span>
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                                    [% server:value_final_price_primary %]
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                            </span>
                                            <span class="ribbon-inner"></span>
                                        </div>
                                    </span>
                                    <div class="text-center mt-5 d-flex flex-column">

                                        <div class="py-1 mb-3 mt-4 bg-info text-uppercase fs-5 fw-bolder">
                                            [% text:bundled_product %]
                                        </div>
                                        <a href="/shop/
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                            /
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                            /packet" class="fs-4 fw-bolder text-gray-800 text-hover-info mb-1">
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_products %]
                                        </a>
                                    </div>
                                </div>

                                <div class="card-footer d-flex justify-content-between">

                                    [% server:prepare_selected_rains_extended %]

                                    [% server:if_get_products_paid_free_status_1_next %]
                                        <div>
                                            [% text:product_search_message %]
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                        <div>
                                            [% server:value_selected_rains_extended %]
                                            [% text:sold %]
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

                                    [% server:prepare_rating3_extended %]

                                    [% server:if_rating_juni_50_extended %]
                                        <div class="rating">
                                            <div class="rating-label checked">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                        </div>

                                    [% server:elseif_elseif_rating_juni_50_extended %]
                                        <div class="rating">
                                            <div class="rating-label checked">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label checked">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label checked">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label checked">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label checked">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
                                        <div class="rating">
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                            <div class="rating-label">
                                                <span class="svg-icon svg-icon-1">
                                                    [% icon "drawer_reviews_update_icon" %]
                                                </span>
                                            </div>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
                                </div>
                            </div>
                        </div>
                    </div>

                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]

            [% server:end_loop_product_search_extended %]
        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_else_product_search %]
            <div class="col-12">

                [% server:prepare_veriables_not_found %]
            </div>
        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_product_search %]
    </div>
</div>
</div>
</div>

[% script "Scripts/Store/product_search.php" bundle="runtime" %]
