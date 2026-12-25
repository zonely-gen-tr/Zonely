<div class="developer-page developer-page--catalog developer-page--campaigns" data-developer-view="main.campaigns">
[% server:prepare_next_mvcfragmentvars_decpayd_expiry %]


<div class="col">
    <div class="col-12 headerina">
        <div class="campaign-heading fw-bolder d-flex justify-content-center text-uppercase text-center">
            <div class="mb-3">
                <span class="text-warning">[% server:value_weekday %]</span>
                [% text:campaign_of_the_day_uppercase %] [% server:value_label %] </div>
        </div>
        <div class="campaign-countdown text-center mb-4">
            <div id="flipdown" class="badge text-bg-secondary px-3 py-2 fs-6 developer-campaign-clock"></div>
        </div>
    </div>

    [% server:if_islive %]
        <div class="col-xxl-12 container-fluid container-white">
            <div data-developer-paged=".product-container" data-page-size="20" data-page-label="[% t "Sayfalama" %]" data-page-prev="[% text:back %]" data-page-next="[% text:next %]" class="row g-3 campaign-showcase-row">

                [% server:loop_cards_as_card %]

                    [% server:prepare_item_index_accents_accent_delay_price %]
                    <div class="col-12 col-sm-6 col-lg-4 product-container zl-shop-product-card campaign-product-entry [% server:value_accent_css_class %]" style="--campaign-entry-delay: [% server:value_delay %]s;">

                        [% server:if_card_paid_card_campaign_rate %]
                            <span class="badge [% server:value_accent_badge_css_class %] campaign-discount-badge">-%[% server:value_card_campaign_rate %]</span>

                        [% server:end_card_paid_card_campaign_rate %]
                        <article class="card zl-shop-product campaign-product-card h-100 developer-market-card">
    <div class="developer-market-media"><div class="[% server:value_card_image_wrapper_class_css_class %]">

                                            [% server:if_not_singleimage %]
                                                <div class="d-flex flex-wrap justify-content-center gap-2 py-4">

                                                    [% server:loop_card_images_as_image %]
                                                        <img src="[% server:value_image_source %]" class="rounded shadow-sm" width="40" height="40" style="object-fit: cover;" alt="[% text:sub_product %]">

                                                    [% server:end_card_images_as_image %]
                                                </div>

                                            [% server:elseif_not_empty_card_images %]
                                                <img src="[% server:value_card_images_data_src %]" alt="" loading="lazy" class="campaign-card-image">

                                            [% server:end_not_singleimage %]
                                        </div></div>
    <div class="card-body vstack gap-2">
        <div class="[% server:value_card_title_wrapper_class_css_class %] zl-shop-card-content">[% server:if_card_kind_equal_software_primary %]
                                            <a href="[% server:value_card_detail_url_primary %]" class="zl-shop-card-title fw-semibold text-body">[% server:value_card_title %][% server:value_card_version_card_version %]</a>

                                        [% server:elseif_card_direct_buy_primary %]
                                            <a class="[% server:value_card_view_class %] zl-shop-card-title fw-semibold text-body" data-id="[% server:value_card_id_primary %]"[% server:value_card_order_card_order_primary %]>[% server:value_card_title_primary %]</a>

                                        [% server:else_card_kind_equal_software_primary %]
                                            <a href="[% server:value_card_detail_url_tertiary %]" class="zl-shop-card-title fw-semibold text-body">[% server:value_card_title_tertiary %]</a>

                                        [% server:end_card_kind_equal_software_primary %]
                                        <span class="fs-6 p-3">[% server:value_card_description %]</span></div>
        <div class="developer-market-price">[% server:if_card_paid_primary %]

                                        [% server:if_card_show_stock_card_campaign_stock_not_equal %]

                                            [% server:if_card_campaign_stock_equal %]
                                                <span class="symbol-badge badge badge-danger start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:out_of_stock_alert %]</span>

                                            [% server:else_card_campaign_stock_equal %]
                                                <span class="symbol-badge badge badge-dark start-100" style="border: 0px solid #fff !important;border-radius: 0.3rem;transform: translateX(-100%) translateY(-50%) !important;">[% text:stock_latest %] [% server:value_card_campaign_stock %] [% text:product_alert_lowercase %]</span>

                                            [% server:end_card_campaign_stock_equal %]

                                        [% server:end_card_show_stock_card_campaign_stock_not_equal %]

                                        [% server:if_card_kind_equal_software_card_direct_buy %]
                                            <span class="ribbon ribbon-start ribbon-clip start-0 zl-shop-price-ribbon">
                                                <div style="width:[% server:value_card_ribbon_width %]px;" class="ribbon-label zl-shop-price">
                                                    <span class="d-flex align-items-center gap-2">
                                                        <del class="text-danger zl-shop-price-old">[% server:value_price_original_with_tax %]</del>
                                                        <small>/</small>
                                                        <span class="zl-shop-price-current [% server:value_card_kind_css_class %]">[% server:value_price_final_with_tax %]</span>
                                                    </span>
                                                    <span class="ribbon-inner bg-dark"></span>
                                                </div>
                                            </span>

                                        [% server:end_card_kind_equal_software_card_direct_buy %]

                                    [% server:end_card_paid_primary %]</div>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 small text-body-secondary"><div>[% server:text_quantity_sold %]</div>

                                    <span class="text-body-secondary">[% value card.rating %] / 5</span></div>
    </div>
    <footer class="px-3 pb-3 d-flex flex-wrap gap-2">[% server:if_card_kind_equal_software %]
                                                <a class="btn fw-bolder btn-sm btn-outline-secondary me-2" href="[% server:value_card_detail_url_alternate %]">[% text:view %]</a>

                                                [% server:if_card_paid %]
                                                    <a class="btn fw-bolder btn-sm btn-outline-secondary me-2 productView" data-id="[% server:value_card_id_data_id %]">[% text:buy_now %]</a>

                                                [% server:end_card_paid %]

                                            [% server:elseif_card_direct_buy %]
                                                <button type="button" class="[% server:value_card_view_class_css_class %] btn btn-primary fw-bold fs-6 py-3 px-4 mx-auto" data-id="[% server:value_card_id %]"[% server:value_card_order_card_order %]>[% text:buy_now %]</button>

                                            [% server:else_card_kind_equal_software %]
                                                <a class="btn fw-bolder btn-sm btn-outline-secondary me-2" href="[% server:value_card_detail_url_alternate %]">[% text:view %]</a>

                                            [% server:end_card_kind_equal_software %][% server:if_card_direct_buy_card_kind_not_equal_software %]
                                        <input type="hidden" class="[% server:value_card_input_class_css_class %]" value="[% server:value_card_id_field_value %]">

                                        [% server:if_card_order_not_equal %]
                                            <input type="hidden" class="inputProductOrder" value="[% server:value_card_order_field_value %]">

                                        [% server:end_card_order_not_equal %]
                                        <button type="button" class="zonely-add-to-cart btn btn-sm btn-outline-secondary addToCartButton" data-buynow="false">

                                            [% text:add_to_cart %]
                                        </button>

                                    [% server:end_card_direct_buy_card_kind_not_equal_software %]</footer>
</article>
                    </div>

                [% server:end_cards_as_card %]
            </div>
        </div>

    [% server:end_islive %]
</div>

<div id="product-container"></div>
<div id="minecraft-container"></div>
<div id="skin-viewer-container"></div>
<div id="cosmetic-view-container"></div>
<div id="skin-affiliation-container"></div>
<div id="packets-container"></div>
<div id="gold-container"></div>

[% script "Scripts/Main/main.campaigns.php" bundle="loadasset" config="pages_main_main_campaigns_loadasset"  %]
[% server:server_logic %]
</div>
