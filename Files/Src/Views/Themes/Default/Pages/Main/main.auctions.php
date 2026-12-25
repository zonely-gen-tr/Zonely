<div class="developer-page developer-page--catalog developer-page--auctions" data-developer-view="main.auctions">
[% server:prepare_mvcfragmentvars %]
<div class="container-fluid container-white py-4">

    [% server:if_serverid %]

        [% server:prepare_mvcfragmentvars_primary %]
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bolder text-dark fs-2 mb-0">[% text:auction_servers %]</h2>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">

            [% server:if_servers %]

                [% server:loop_servers_as_serveritem %]
                    <div class="col">
                        <a href="/auctions/[% server:value_serveritem_id_url %]"
                            class="card zl-auction-server-card h-100 d-flex flex-row align-items-center gap-3 p-3">
                            <img src="/Files/Assets/img/store/auctionsservers/[% server:value_serveritem_image_id_source %].[% server:value_serveritem_image_type_source %]"
                                class="developer-auction-server-image"
                                alt="[% server:value_serveritem_name_alt_text %]">
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-0">
                                    [% server:value_serveritem_name %] </h5>
                            </div>
                        </a>
                    </div>

                [% server:end_servers_as_serveritem %]

            [% server:else_servers %]
                <div class="alert alert-info">[% text:no_auction_server_available %]</div>

            [% server:end_servers %]
        </div>

    [% server:else_prepare_mvcfragmentvars_primary %]

        [% server:prepare_mvcfragmentvars_tertiary %]

        [% server:if_not_server %]
            <div class="alert alert-warning">[% text:server_not_found %]</div>

        [% server:else_not_server %]

            [% server:prepare_mvcfragmentvars_alternate %]
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bolder text-dark fs-2 mb-0">
                    [% server:value_server_name %] </h2>
            </div>

            [% server:if_items %]
                <div class="row g-3">

                    [% server:loop_items_as_item %]

                        [% server:prepare_id_userid_pricedata_titlehtml_avatarurl_frameurl %]
                        <div class="col-12 col-sm-6 col-md-4 col-xl-3 product-container zl-shop-product-card">
                            <article class="card h-100 developer-market-card">
    <input type="hidden" class="inputAuctions" value="[% server:value_id_field_value %]">
    <div class="developer-market-media"><img loading="lazy"
                                            src="https://minecraftitemids.com/item/128/[% server:value_item_material_data_src %].png"
                                            alt="[% server:value_item_custom_title_alt_text %]"
                                            onerror="this.hidden=true;this.nextElementSibling.hidden=false"><span class="developer-market-fallback" hidden aria-hidden="true"><i data-feather="package" data-developer-action-icon="1"></i></span></div>
    <div class="card-body vstack gap-2">
        <h2 class="h5 mb-0">[% server:value_titlehtml %]</h2>
        <div class="developer-market-seller d-flex align-items-center gap-2"><span class="avatar-stack me-2" style="width:28px;height:28px;">
                                                <img class="lozad avatar-img"
                                                    alt="[% text:avatar %]"
                                                    data-src="[% server:value_avatarurl_data_src %]"
                                                    style="width:100%;height:100%;object-fit:cover;">

                                                [% server:if_frameurl %]
                                                    <img class="lozad avatar-frame-overlay"
                                                        alt=""
                                                        data-src="[% server:value_frameurl_data_src %]">

                                                [% server:end_frameurl %]
                                            </span>
                                            <div class="text-start">
                                                <small class="text-muted">[% text:sale_seller %]:</small><br>
                                                <span class="fw-semibold text-info-emphasis">[% server:value_userid %]</span>
                                            </div>
                                        </div>
        <details class="small text-body-secondary">
            <summary>[% text:enchantments_label %]</summary>
            <ul class="mb-0 pt-2 ps-3">[% server:if_enchantments %]

                                                    [% server:loop_enchantments_as_enchantment %]

                                                        [% server:prepare_parts_key_level_name %]
                                                        <li class="text-black">• [% server:value_name %] [% server:value_level %]</li>

                                                    [% server:end_enchantments_as_enchantment %]

                                                [% server:else_enchantments %]
                                                    <li class="text-black">• [% text:none %]</li>

                                                [% server:end_enchantments %]</ul>
        </details>
        <div class="small text-body-secondary">[% text:quantity_label %] <strong>[% server:value_item_quantity %]</strong></div>
        <div class="fw-semibold mt-auto">[% server:value_pricedata_total %]</div>
    </div>
    <footer class="px-3 pb-3 d-flex gap-2"><button type="button"
                                                        class="auctionsView btn btn-primary flex-grow-1"
                                                        data-id="[% server:value_id %]">
                                                        [% text:view %]</button><button type="button"
                                        class="btn btn-sm btn-outline-secondary addToCartButton zonely-add-to-cart"
                                        aria-label="[% text:add_to_cart %]" data-buynow="false"
                                        data-id="[% server:value_id_data_id %]">

                                        <span><i data-feather="shopping-cart" data-developer-action-icon="1" aria-hidden="true"></i></span>
                                    </button></footer>
</article></div>

                    [% server:end_items_as_item %]
                </div>

                [% server:if_pages %]
                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item [% server:value_page_css_class %]">
                                <a class="page-link" href="/auctions/[% server:value_serverid_url %]/page/[% server:value_page_url %]">
                                    [% text:previous_symbol %] [% text:back %]</a>
                            </li>

                            [% server:loop_for_items %]
                                <li class="page-item [% server:value_pagenumber_page_css_class %]">
                                    <a class="page-link" href="/auctions/[% server:value_serverid %]/page/[% server:value_pagenumber_url %]">[% server:value_pagenumber %]</a>
                                </li>

                            [% server:end_for_items %]
                            <li class="page-item [% server:value_page_pages_css_class %]">
                                <a class="page-link" href="/auctions/[% server:value_serverid_primary %]/page/[% server:value_pages_page_url %]">
                                    [% text:next %] [% text:next_symbol %]
                                </a>
                            </li>
                        </ul>
                    </nav>

                [% server:end_pages %]

            [% server:else_items %]
                <div class="alert alert-info">[% text:no_auction_found_for_this_server %]</div>

            [% server:end_items %]

        [% server:end_prepare_mvcfragmentvars_alternate %]

    [% server:end_not_server %]
</div>

<div id="auctions-container"></div>
</div>
