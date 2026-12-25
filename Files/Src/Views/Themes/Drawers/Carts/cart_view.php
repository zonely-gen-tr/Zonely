[% server:prepare_smm_mode %]

[% style "Styles/Carts/cart_view.php" %]

<script src="https://unpkg.com/feather-icons"></script>

<div id="drawer_carts_view"
    class="drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-toggle="#drawer_carts_view_button"
    data-zonely-drawer-close="#drawer_carts_view_close"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'350px','md':'980px'}">

    <div class="zc-shell d-flex flex-column">
        <div class="zc-head d-flex align-items-center justify-content-between px-5 py-4 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <h3 class="m-0 fs-4 fw-bolder">[% text:cart %]</h3>
                <span id="header-count" class="zc-count badge badge-light-primary">0</span>
            </div>
            <button type="button" id="drawer_carts_view_close" class="zc-close" aria-label="[% text:close %]">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <div class="zc-body flex-grow-1 overflow-auto px-5 py-4 hover-scroll-overlay-y">
            <div id="cart-loader">

                [% server:loop_cart_view_items %]
                <div class="zc-skeleton"></div>

                [% server:end_loop_cart_view %]
            </div>

            <div id="cart-empty" class="zc-empty d-none">
                <div class="zc-empty-icon"><i data-feather="shopping-bag"></i></div>
                <h5 class="fw-bolder mb-2">[% text:your_cart_is_empty %]</h5>
                <p class="text-muted fs-7 mb-4">[% text:yet_product_not_added %]</p>
                <a href="/shop" class="btn btn-light-primary">[% text:start_shopping %]</a>
            </div>

            <div id="cart-items"></div>
        </div>

        <div id="cart-footer" class="zc-footer d-none px-5 py-4 border-top">
            <div class="zc-box">
                <div class="zc-coupon-row">
                    <input type="text" id="input-coupon" class="zc-input" placeholder="[% text:coupon %]">
                    <button type="button" id="btn-coupon" class="btn btn-sm btn-light-primary px-4">[% text:apply_alternate %]</button>
                    <button type="button" id="btn-coupon-remove" class="btn btn-sm btn-light-danger d-none">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div id="coupon-message" class="mt-2 fs-8 fw-bold"></div>
            </div>

            <div id="required-inputs" class="zc-box d-none">
                <div class="d-flex align-items-center gap-2 mb-3 fw-bold fs-8 text-warning">
                    <i data-feather="alert-circle"></i>
                    <span>[% text:required_information %]</span>
                </div>

                [% server:if_smm_mode %]
                <div class="d-grid gap-2">
                    <input type="text" id="input-domain" class="zc-input" placeholder="[% text:domain_name_alternate %]">
                    <input type="text" id="input-license" class="zc-input" placeholder="[% text:license_ip_address %]">
                </div>

                [% server:else_cart_view %]
                <input type="text" id="input-license" class="zc-input" placeholder="[% text:social_media_link_or_user_name %]">

                [% server:end_cart_view %]
            </div>

            <div class="zc-box mb-0">
                <div class="zc-summary-row">
                    <span>[% text:normal_price %]</span>
                    <strong id="val-original">
                        [% server:value_initial_money_label %]
                    </strong>
                </div>
                <div class="zc-summary-row is-minus d-none" id="row-product-discount">
                    <span>[% text:product_discount %]</span>
                    <strong id="val-product-discount">-
                        [% server:value_initial_money_label_primary %]
                    </strong>
                </div>
                <div class="zc-summary-row is-minus d-none" id="row-global-discount">
                    <span>[% text:other_discounts %]</span>
                    <strong id="val-global-discount">-
                        [% server:value_initial_money_label_secondary %]
                    </strong>
                </div>
                <div class="zc-summary-row is-minus d-none" id="row-campaign-discount">
                    <span>[% text:campaign_discount %]</span>
                    <strong id="val-campaign-discount">-
                        [% server:value_initial_money_label_tertiary %]
                    </strong>
                </div>
                <div class="zc-summary-row is-minus d-none" id="row-coupon-discount">
                    <span>[% text:coupon_discount %]</span>
                    <strong id="val-coupon-discount">-
                        [% server:value_initial_money_label_alternate %]
                    </strong>
                </div>
                <div class="zc-summary-row is-plus d-none" id="row-tax">
                    <span>[% text:tax %]</span>
                    <strong id="val-tax">+
                        [% server:value_initial_money_label_additional %]
                    </strong>
                </div>
                <div class="zc-summary-row is-minus d-none" id="row-savings">
                    <span>[% text:total_earnings %]</span>
                    <strong id="val-savings">-
                        [% server:value_initial_money_label_extended %]
                    </strong>
                </div>
                <div id="cart-selected-summary" class="zc-selected-summary d-none">
                    <div class="zc-selected-summary-title">[% text:selected_services %]</div>
                    <div id="cart-selected-summary-list" class="zc-selected-summary-list"></div>
                    <div class="zc-summary-row is-plus d-none" id="row-selected-options-total">
                        <span>[% text:extra_selection_amount %]</span>
                        <strong id="val-selected-options-total">+
                            [% server:value_initial_money_label_fallback %]
                        </strong>
                    </div>
                </div>
                <div class="zc-total">
                    <span class="fw-bolder">[% text:payable_amount %]</span>
                    <strong id="val-total">
                        [% server:value_initial_money_label_final %]
                    </strong>
                </div>
            </div>

            <button type="button" id="btn-checkout" class="zc-checkout btn btn-primary w-100 mt-3">
                <span>[% text:payment_complete %]</span>
                <i data-feather="arrow-right"></i>
            </button>
        </div>
    </div>
</div>

[% script "Scripts/Carts/cart_view.php" bundle="runtime" %]
