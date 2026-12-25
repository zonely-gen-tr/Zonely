[% server:prepare_settings_stmt %]
<form action="" id="categoryEditForm" class="zonely-shop-product-form" method="post" data-zonely-prevent-submit="true">
    <div
        class="zonely-shop-modal zonely-shop-swal-card
        [% server:value_dialog_class %]
        "
        id="
        [% server:value_modal_id %]
        "
        data-view="
        [% server:value_view %]
        "
        data-resolved-view="
        [% server:value_base_view %]
        "
        data-payment="
        [% server:value_is_gold %]
        "
        data-product-id="
        [% server:value_product_id %]
        "
        data-order="
        [% server:value_model_order %]
        "
        data-buy-url="
        [% server:value_model_buy_url %]
        "
        data-cart-url="
        [% server:controller_url_carts_cart_view %]
        "
        data-cart-key="
        [% server:value_model_cart_key %]
        "
        data-cart-value="
        [% server:value_model_cart_value %]
        "
        data-cart-order="
        [% server:value_model_cart_order %]
        "
        data-coupon-url="[% endpoint:coupon %]"
        data-coupon-mode="
        [% server:value_model_coupon_mode %]
        "
        data-coupon-preview="
        [% server:value_show_coupon %]
        "
        data-currency="
        [% server:value_currency_name %]
        "
        data-payment-currency="
        [% server:value_payment_currency_name %]
        "
        data-display-only-currency="0"
        data-price-decimals="[% server:value_price_decimals %]"
        data-hide-currency-symbol="[% server:value_hide_currency_symbol %]"
        data-display-currency-code="
        [% server:value_display_currency_code %]
        "
        data-display-currency-rate="
        [% server:value_display_currency_rate %]
        "
        data-display-currency-symbol="
        [% server:value_display_currency_symbol %]
        "
        data-display-currency-position="
        [% server:value_display_currency_position %]
        "
        data-base-amount="
        [% server:value_price_final_with_tax %]
        "
        data-base-net="
        [% server:value_price_final_base %]
        "
        data-original-net="
        [% server:value_price_base %]
        "
        data-tax-rate="
        [% server:value_price_tax_rate %]
        "
        data-original-amount="
        [% server:value_price_original_with_tax %]
        "
        data-discount-amount="
        [% server:value_price_discount_amount %]
        "
        data-tax-amount="
        [% server:value_price_tax %]
        "
        data-cashback-rate="
        [% server:value_cashback_rate %]
        "
        data-current-total="
        [% server:value_price_final_with_tax_primary %]
        "
        data-sales-options="
        [% server:value_show_sales_options %]
        "
        data-quantity-key="
        [% server:value_quantity_key %]
        "
        data-source-quantity-key="
        [% server:value_source_quantity_key %]
        "
        data-quantity-max="
        [% server:value_quantity_max %]
        "
        data-initial-quantity="
        [% server:value_quantity %]
        "
        data-out-of-stock="
        [% server:value_out_of_stock %]
        "
        data-direct-purchase-status="
        [% server:value_settings_direct_purchase_status %]
        "
        data-direct-title="
        [% server:value_model_title %]
        "
        data-direct-image="
        [% server:value_model_image %]
        "
        >

        [% style "Styles/Store/product_view_unified.php" %]

        <button type="button" class="zonely-shop-close-button zonely-shop-close-floating" aria-label="[% text:close %]">
            <span aria-hidden="true">×</span>
        </button>

        <div class="zonely-shop-swal-scroll">
            <div class="zonely-shop-product-overview">
                <div class="zonely-shop-product-media">

                    [% server:if_trim_string_model_image %]
                    <img
                        src="
                        [% server:value_model_image_primary %]
                        "
                        alt="
                        [% server:value_model_title_primary %]
                        "
                        loading="lazy"
                        >

                    [% server:else_product_view_unified %]
                    <div class="zonely-shop-product-media-empty" aria-hidden="true">

                        [% icon "product_view_unified_icon" %]
                    </div>

                    [% server:end_product_view_unified %]
                </div>

                <div class="zonely-shop-product-meta">
                    <div class="zonely-shop-product-title">

                        [% server:if_model_title_html %]
                        [% server:value_model_title_secondary %]

                        [% server:else_product_view_unified_primary %]
                        [% server:value_model_title_tertiary %]

                        [% server:end_product_view_unified_primary %]
                    </div>

                    [% server:if_is_packet_drawer_trim_string_model_details %]
                    <div class="zonely-shop-description zonely-shop-product-description">
                        [% server:value_model_details %]
                    </div>

                    [% server:end_product_view_unified_secondary %]
                </div>
            </div>

            [% server:render_product_comparison %]

            [% server:if_is_packet_drawer %]
            <div class="zonely-shop-section">
                <div class="zonely-shop-section-title">[% text:content_tertiary %]</div>
                <ul class="zonely-shop-packet-list">

                    [% server:loop_model_packet_names_as_packet_name %]
                    <li>

                        [% server:if_empty_packet_name_html %]
                        [% server:value_packet_name_value %]

                        [% server:else_product_view_unified_secondary %]
                        [% server:value_packet_name_value_primary %]

                        [% server:end_product_view_unified_tertiary %]
                    </li>

                    [% server:end_loop_product_view_unified %]
                </ul>
            </div>

            [% server:end_product_view_unified_alternate %]

            [% server:if_show_sales_options %]
            <aside class="zonely-shop-section zonely-shop-sales-options-section">

                [% server:if_empty_model_sales_variants %]
                <div class="zonely-shop-section-title mb-4">[% text:variants %]</div>
                <div class="row g-4 mb-6">

                    [% server:prepare_variant_index %]

                    [% server:prepare_variant_type %]
                    <div
                        class="col-12"
                        data-zonely-sales-variant
                        data-variant-id="
                        [% server:value_variant_id %]
                        "
                        data-variant-type="
                        [% server:value_variant_type %]
                        "
                        data-required="1"
                        >
                        <label class="zonely-shop-field" for="
                            [% server:value_variant_input_id %]
                            ">
                            <span>
                                [% server:value_variant_name %]
                                <small class="text-muted d-block">
                                    %
                                    [% server:value_variant_identifier %]
                                    %
                                </small>
                            </span>

                            [% server:if_variant_type_dropdown %]
                            <select
                                id="
                                [% server:value_variant_input_id_primary %]
                                "
                                class="form-select zonely-sales-variant-control"
                                >
                                <option value="">[% text:select %]</option>

                                [% server:loop_variant_options_as_option %]

                                [% server:prepare_option_price %]
                                <option
                                    value="
                                    [% server:value_option_id %]
                                    "
                                    data-option-value="
                                    [% server:value_option_value %]
                                    "
                                    data-option-name="
                                    [% server:value_option_name %]
                                    "
                                    data-price="
                                    [% server:value_option_price %]
                                    "
                                    >
                                    [% server:value_option_label %]
                                </option>

                                [% server:end_loop_product_view_unified_primary %]
                            </select>

                            [% server:elseif_variant_type_number %]
                            <input
                                type="number"
                                id="
                                [% server:value_variant_input_id_secondary %]
                                "
                                class="form-control zonely-sales-variant-control"
                                step="any"
                                placeholder="[% text:value_enter %]"
                                >

                            [% server:else_product_view_unified_tertiary %]
                            <input
                                type="text"
                                id="
                                [% server:value_variant_input_id_tertiary %]
                                "
                                class="form-control zonely-sales-variant-control"
                                maxlength="500"
                                placeholder="[% text:value_enter %]"
                                >

                            [% server:end_product_view_unified_additional %]
                        </label>
                    </div>

                    [% server:end_loop_product_view_unified_secondary %]
                </div>

                [% server:end_product_view_unified_extended %]

                [% server:if_empty_model_sales_questions %]
                <div class="zonely-shop-section-title mb-4">[% text:questions %]</div>
                <div class="row g-4 mb-6">

                    [% server:prepare_question_index %]

                    [% server:prepare_question_type %]
                    <div
                        class="col-12"
                        data-zonely-sales-question
                        data-question-index="
                        [% server:value_question_index %]
                        "
                        data-question-type="
                        [% server:value_question_type %]
                        "
                        data-required="
                        [% server:value_question_required %]
                        "
                        >
                        <label class="zonely-shop-field" for="
                            [% server:value_question_id %]
                            ">
                            <span>
                                [% server:value_question_question %]

                                [% server:if_question_required %]
                                <b class="text-danger">*</b>

                                [% server:end_product_view_unified_fallback %]
                            </span>

                            [% server:if_question_type_textarea %]
                            <textarea
                                id="
                                [% server:value_question_id_primary %]
                                "
                                class="form-control zonely-sales-question-control"
                                rows="3"
                                maxlength="5000"
                                ></textarea>

                            [% server:elseif_question_type_select %]
                            <select
                                id="
                                [% server:value_question_id_secondary %]
                                "
                                class="form-select zonely-sales-question-control"
                                >
                                <option value="">[% text:select %]</option>

                                [% server:loop_question_options_as_question_option %]
                                <option value="
                                    [% server:value_question_option %]
                                    ">
                                    [% server:value_question_option_primary %]
                                </option>

                                [% server:end_loop_product_view_unified_tertiary %]
                            </select>

                            [% server:elseif_question_type_checkbox %]
                            <div class="form-check form-check-custom form-check-solid">
                                <input
                                    type="checkbox"
                                    id="
                                    [% server:value_question_id_tertiary %]
                                    "
                                    class="form-check-input zonely-sales-question-control"
                                    value="1"
                                    >
                                <label class="form-check-label" for="
                                    [% server:value_question_id_alternate %]
                                    ">
                                    [% text:i_agree %]
                                </label>
                            </div>

                            [% server:elseif_question_type_file %]
                            <input
                                type="file"
                                id="
                                [% server:value_question_id_additional %]
                                "
                                class="form-control zonely-sales-question-control zonely-sales-question-file"
                                accept="image/jpeg,image/png,image/webp,application/pdf,text/plain,application/zip,application/x-zip-compressed"
                                >
                            <small class="text-muted">[% text:max_maximum_mb_file_can_upload %]</small>

                            [% server:else_product_view_unified_alternate %]
                            <input
                                type="
                                [% server:value_question_type_primary %]
                                "
                                id="
                                [% server:value_question_id_extended %]
                                "
                                class="form-control zonely-sales-question-control"
                                [% server:value_question_type_secondary %]
                                >

                            [% server:end_product_view_unified_final %]
                        </label>
                    </div>

                    [% server:end_loop_product_view_unified_alternate %]
                </div>

                [% server:end_product_view_unified_current %]

                [% server:if_empty_model_sales_extras %]
                <div class="zonely-shop-section-title mb-4">[% text:extra_services %]</div>
                <div class="row g-4">

                    [% server:prepare_extra_index %]

                    [% server:prepare_extra_mode %]
                    <div
                        class="col-12"
                        data-zonely-sales-extra
                        data-extra-index="
                        [% server:value_extra_index %]
                        "
                        data-extra-mode="
                        [% server:value_extra_mode %]
                        "
                        data-extra-price="
                        [% server:value_extra_price %]
                        "
                        data-extra-required="
                        [% server:value_extra_required %]
                        "
                        data-extra-max="
                        [% server:value_extra_max_quantity %]
                        "
                        >
                        <div class="zonely-sales-extra-card">
                            <div class="zonely-sales-extra-content">
                                <label class="form-label fw-bold mb-1 zonely-sales-extra-name" for="
                                    [% server:value_extra_id %]
                                    ">
                                    [% server:value_extra_name %]

                                    [% server:if_extra_required %]
                                    <b class="text-danger">*</b>

                                    [% server:end_product_view_unified_next %]
                                </label>

                                [% server:if_trim_string_extra_description %]
                                <div class="zonely-sales-extra-description">
                                    [% server:value_extra_description %]
                                </div>

                                [% server:end_product_view_unified_previous %]

                                [% server:if_extra_price_0 %]
                                <div class="zonely-sales-extra-price">
                                    +
                                    [% server:value_extra_price_currency_name %]
                                </div>

                                [% server:end_product_view_unified_base %]
                            </div>

                            <div class="zonely-sales-extra-action">

                                [% server:if_extra_mode_quantity %]
                                <input
                                    type="number"
                                    id="
                                    [% server:value_extra_id_primary %]
                                    "
                                    class="form-control zonely-sales-extra-control zonely-sales-extra-quantity text-center"
                                    min="0"
                                    max="
                                    [% server:value_extra_max_quantity_primary %]
                                    "
                                    value="0"
                                    inputmode="numeric"
                                    >

                                [% server:else_product_view_unified_additional %]
                                <label
                                    class="zonely-sales-extra-toggle"
                                    for="
                                    [% server:value_extra_id_secondary %]
                                    "
                                    >
                                    <input
                                        type="checkbox"
                                        id="
                                        [% server:value_extra_id_tertiary %]
                                        "
                                        class="form-check-input zonely-sales-extra-control"
                                        >
                                    <span class="zonely-sales-extra-toggle-ui">
                                        <i aria-hidden="true"></i>
                                        <b>[% text:add %]</b>
                                    </span>
                                </label>

                                [% server:end_product_view_unified_detail %]
                            </div>
                        </div>
                    </div>

                    [% server:end_loop_product_view_unified_additional %]
                </div>

                [% server:end_product_view_unified_summary %]

                <input
                    type="hidden"
                    name="selectedVariants"
                    class="zonely-shop-buy-field zonely-sales-selected-variants"
                    data-zonely-buy-key="selectedVariants"
                    value="[]"
                    >
                <input
                    type="hidden"
                    name="questionAnswers"
                    class="zonely-shop-buy-field zonely-sales-question-answers"
                    data-zonely-buy-key="questionAnswers"
                    value="[]"
                    >
                <input
                    type="hidden"
                    name="selectedExtras"
                    class="zonely-shop-buy-field zonely-sales-selected-extras"
                    data-zonely-buy-key="selectedExtras"
                    value="[]"
                    >
            </aside>

            [% server:end_product_view_unified_display %]

            <aside class="zonely-shop-purchase-panel">            <div class="zonely-shop-price-card">

                    [% server:if_is_gold %]
                    <div class="zonely-shop-price-row">
                        <span>[% text:product_price %]</span>
                        <strong class="zonely-shop-base-amount" data-unit-amount="
                            [% server:value_price_base_primary %]
                            ">
                            [% server:value_price_base_secondary %]
                        </strong>
                    </div>

                    [% server:end_product_view_unified_raw %]

                    [% server:if_show_sales_options_primary %]
                    <div class="zonely-shop-price-row zonely-shop-sales-modifier-row" style="display:none;">
                        <span>[% text:options %]</span>
                        <strong class="zonely-shop-sales-modifier-amount"></strong>
                    </div>

                    [% server:end_product_view_unified_formatted %]

                    [% server:if_price_has_discount_is_gold %]
                    <div class="zonely-shop-price-row zonely-shop-price-row-discount">
                        <span>
                            [% text:amount_tertiary %]
                            <small>
                                [% server:value_price_source %]
                            </small>
                        </span>
                        <strong class="zonely-shop-discount-amount zonely-shop-badge zonely-shop-badge-sale" data-unit-amount="
                            [% server:value_price_discount_amount_primary %]
                            ">-
                            [% server:value_price_discount_amount_secondary %]
                        </strong>
                    </div>

                    [% server:end_product_view_unified_original %]

                    <div class="zonely-shop-price-row zonely-shop-coupon-discount-row" style="display:none;">
                        <span>[% text:coupon_discount %]</span>
                        <strong class="zonely-shop-coupon-discount-amount zonely-shop-badge zonely-shop-badge-sale"></strong>
                    </div>

                    [% server:if_show_tax %]
                    <div class="zonely-shop-price-row">
                        <span>
                            [% text:tax %]
                            <small>%
                                [% server:value_price_tax_rate_primary %]
                            </small>
                        </span>
                        <strong class="zonely-shop-tax-amount" data-unit-amount="
                            [% server:value_price_tax_primary %]
                            ">+
                            [% server:value_price_tax_secondary %]
                        </strong>
                    </div>

                    [% server:end_product_view_unified_selected %]

                    [% server:if_show_stock %]
                    <div class="zonely-shop-price-row">
                        <span>[% text:stock_status %]</span>
                        <strong class="[% server:value_out_of_stock_primary %]">

                            [% server:if_int_model_stock_0 %]
                            [% text:sold_out %]

                            [% server:elseif_int_model_stock_0 %]
                            [% _("Sınırsız") %]

                            [% server:else_product_view_unified_extended %]
                            [% text:limited %] · [% server:value_model_stock %]
                            [% text:quantity_lowercase %]

                            [% server:end_product_view_unified_active %]
                        </strong>
                    </div>

                    [% server:end_product_view_unified_default %]

                    <div class="zonely-shop-price-total">
                        <span>[% text:payable_amount %]</span>
                        <div>
                            <span class="zonely-shop-total-old zonely-shop-old-price" style="
                                [% server:value_price_has_discount %]
                                ">

                                [% server:if_price_has_discount %]
                                [% server:value_price_original_with_tax_primary %]

                                [% server:end_product_view_unified_first %]
                            </span>
                            <strong
                                id="newPrice"
                                class="zonely-shop-new-price"
                                data-amount="
                                [% server:value_price_final_with_tax_secondary %]
                                "
                                >
                                [% server:value_price_is_gold %]
                            </strong>
                        </div>
                    </div>

                    [% server:if_show_cashback %]
                    <div class="zonely-shop-cashback-box">
                        <div class="zonely-shop-cashback-icon" aria-hidden="true">↺</div>
                        <div class="zonely-shop-cashback-copy">
                            <div class="zonely-shop-cashback-title">
                                [% text:cashback_earnings %]
                                <span>%
                                    [% server:value_cashback_rate_primary %]
                                </span>
                            </div>
                            <small>[% text:purchase_after_balance_added %]</small>
                        </div>
                        <strong
                            class="zonely-shop-cashback-amount"
                            data-rate="
                            [% server:value_cashback_rate_secondary %]
                            "
                            >+
                            [% server:value_initial_cashback_amount_currency_name %]
                        </strong>
                    </div>

                    [% server:end_product_view_unified_second %]
                </div>

                <div class="zonely-shop-side-actions">

                    [% server:if_show_coupon %]
                    <div id="couponBox" class="zonely-shop-side-coupon">
                        <label for="inputCoupon" class="zonely-shop-side-label">[% text:coupon_code %]</label>
                        <div class="zonely-shop-coupon-control">
                            <input
                                type="text"
                                id="inputCoupon"
                                name="coupon"
                                class="form-control zonely-shop-coupon-input"
                                data-zonely-buy-key="couponName"
                                placeholder="[% text:code %]"
                                >
                            <button
                                type="button"
                                id="addCouponButton"
                                class="btn btn-primary zonely-shop-coupon-apply"
                                ><i data-feather="tag" aria-hidden="true"></i><span>[% text:apply_alternate %]</span></button>
                            <button
                                type="button"
                                id="deleteCouponButton"
                                class="btn btn-light-danger zonely-shop-coupon-remove"
                                style="display:none;"
                                ><i data-feather="x-circle" aria-hidden="true"></i><span>[% text:remove_title %]</span></button>
                        </div>
                        <span id="alertCoupon" class="zonely-shop-coupon-message" style="display:none;"></span>
                    </div>

                    [% server:end_product_view_unified_third %]

                    <div class="zonely-shop-section zonely-shop-quantity-section zonely-shop-quantity-before-actions">
                        <div>
                            <span class="zonely-shop-section-title mb-1">[% text:quantity %]</span>
                        </div>
                        <div
                            class="input-group input-group-sm zonely-shop-quantity zonely-shop-quantity-modal"
                            data-quantity-key="
                            [% server:value_quantity_key_primary %]
                            "
                            data-source-quantity-key="
                            [% server:value_source_quantity_key_primary %]
                            "
                            data-max="
                            [% server:value_quantity_max_primary %]
                            "
                            [% server:value_out_of_stock_secondary %]
                            >
                            <button
                                type="button"
                                class="btn btn-light-primary zonely-shop-quantity-minus"
                                aria-label="[% text:decrease %]"
                                [% server:value_out_of_stock_quantity %]
                                >−</button>
                            <input
                                type="number"
                                class="form-control text-center fw-bold zonely-shop-quantity-input zonely-shop-buy-field"
                                name="quantity"
                                data-zonely-buy-key="quantity"
                                min="1"
                                max="
                                [% server:value_quantity_max_secondary %]
                                "
                                value="
                                [% server:value_quantity_primary %]
                                "
                                inputmode="numeric"
                                readonly
                                [% server:value_out_of_stock_tertiary %]
                                >
                            <button
                                type="button"
                                class="btn btn-primary zonely-shop-quantity-plus"
                                aria-label="[% text:increase %]"
                                [% server:value_out_of_stock_alternate %]
                                >+</button>
                        </div>
                    </div>

                    <div class="zonely-shop-side-actions-buttons product-container
                        [% server:value_dialog_class_primary %]
                        ">

                        [% server:if_show_cart %]
                        <button
                            type="button"
                            class="btn btn-light-primary addToCartButton addToCartButton2 zonely-add-to-cart zonely-shop-cart-button"
                            data-buynow="false"
                            [% server:value_out_of_stock_additional %]
                            >[% text:add_to_cart %]</button>

                        [% server:end_product_view_unified_fourth %]

                        <button
                            type="button"
                            id="
                            [% server:value_is_game_drawer %]
                            "
                            class="btn btn-primary zonely-shop-buy-button"
                            [% server:value_out_of_stock_extended %]
                            >[% text:buy_now %]</button>
                    </div>
                </div>
            </aside>

            [% server:if_show_user_fields %]
            <div class="zonely-shop-section zonely-shop-fields-section">

                [% server:loop_model_user_fields_as_field %]

                [% server:prepare_legacy_ids %]
                <label class="zonely-shop-field" for="
                    [% server:value_field_id %]
                    ">
                    <span>
                        [% server:value_field_label %]
                    </span>
                    <input
                        type="text"
                        class="form-control zonely-shop-buy-field"
                        id="
                        [% server:value_field_id_primary %]
                        "
                        name="
                        [% server:value_field_key %]
                        "
                        data-zonely-buy-key="
                        [% server:value_field_key_primary %]
                        "
                        placeholder="
                        [% server:value_field_placeholder %]
                        "
                        >
                </label>

                [% server:end_loop_product_view_unified_extended %]
            </div>

            [% server:end_product_view_unified_fifth %]

            [% server:prepare_key %]
            <input
                type="hidden"
                class="zonely-shop-buy-field"
                data-zonely-buy-key="
                [% server:value_key %]
                "
                value="
                [% server:value_value %]
                "
                >

            [% server:end_loop_product_view_unified_fallback %]

            <input type="hidden" id="inputProduct" value="
                [% server:value_product_id_primary %]
                ">
            <input type="hidden" class="
                [% server:value_compatibility_class %]
                " value="
                [% server:value_product_id_secondary %]
                ">

            [% server:if_model_order_null %]
            <input type="hidden" id="inputOrder" value="
                [% server:value_model_order_primary %]
                ">
            <input type="hidden" class="inputProductOrder" value="
                [% server:value_model_order_secondary %]
                ">

            [% server:end_product_view_unified_sixth %]
        </div>

        <button
            type="button"
            class="zonely-unified-live-runner"
            tabindex="-1"
            aria-hidden="true"
            hidden
            ></button>

        <span
            class="zonely-unified-live-bootstrap"
            aria-hidden="true"
            onanimationstart="
            var m=this.closest('.zonely-shop-modal');
            var r=m&&m.querySelector('.zonely-unified-live-runner');
            if(r)r.click();
            "
            ></span>

        <img
            class="zonely-unified-live-image-bootstrap"
            src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=="
            alt=""
            aria-hidden="true"
            >

    </div>

</form>
[% script "Scripts/Store/product_view_unified.php" bundle="inline_events" %]
