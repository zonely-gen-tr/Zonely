[% server:if_payment_missing %]
    <div id="drawer_payment_detail" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#drawer_payment_detail_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '620px'}">
        <div class="card rounded-0 w-100 payment-view-drawer-card">
            <div class="payment-view-head">
                <div class="payment-view-title">[% text:payment %] #
                    [% server:value_record_id %]
                </div>
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_payment_detail_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">×</button>
            </div>
            <div class="payment-view-content">
                <div class="alert alert-danger mb-0">[% text:payment_record_not_found %]</div>
            </div>
        </div>
    </div>

    [% server:run_payment_view %]
[% server:end_if_payment_view %]

[% server:prepare_buyer_id %]

<div id="drawer_payment_detail" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#drawer_payment_detail_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '820px'}">
    <div class="card rounded-0 w-100 payment-view-drawer-card">
        <div class="payment-view-head">
            <div class="payment-view-title">[% text:payment %] #
                [% server:value_payment %]
            </div>
            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_payment_detail_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                <span class="svg-icon svg-icon-2">

                    [% icon "close" %]
                </span>
            </button>
        </div>

        <div class="payment-view-content hover-scroll-overlay-y">
            <div class="payment-summary-strip">
                <div class="payment-user-box">
                    <div class="symbol symbol-52px avatar-stack payment-detail-avatar">
                        <img src="
                            [% server:value_buyer_avatar %]
                            " class="avatar-img" alt="">

                        [% server:if_buyer_frame %]
                            <img src="
                                [% server:value_buyer_frame %]
                                " class="avatar-frame-overlay" alt="">
                        [% server:end_if_payment_view_primary %]
                    </div>
                    <div>
                        <div class="payment-label">[% text:user %]</div>
                        <div class="payment-value">
                            [% server:value_buyer_name_html %]
                        </div>
                        <div class="payment-muted">#
                            [% server:value_buyer_id %]
                        </div>
                    </div>
                </div>
                <div>
                    <div class="payment-label">[% text:payment_method %]</div>
                    <div class="payment-value text-end">
                        [% server:value_method_title %]
                    </div>
                    <div class="payment-muted text-end">
                        [% server:value_api_slug %]
                        /
                        [% server:value_payment_type %]
                    </div>
                </div>
            </div>

            [% server:render_payment_billing_information %]
            [% server:if_source_invoice %]
                <div class="payment-section">
                    <div class="payment-section-title">[% text:operation_secondary %]</div>
                    <div class="payment-line"><span>[% text:status %]</span><strong>
                            [% server:value_status_badge %]
                        </strong></div>
                    <div class="payment-line"><span>[% text:date %]</span><strong>
                            [% server:value_payment_primary %]
                        </strong></div>
                    <div class="payment-line"><span>[% text:action %]</span><strong>
                            [% server:value_operation_title %]
                        </strong></div>

                    [% server:if_base_price_0 %]
                        <div class="payment-line"><span>[% text:price %]</span><strong>
                                [% server:value_base_price %]
                            </strong></div>

                    [% server:end_if_payment_view_secondary %]

                    [% server:if_discount_amount_0 %]

                        [% server:prepare_discount_text %]
                        <div class="payment-line"><span>
                                [% server:value_discount_label %]
                            </span><strong class="text-success">
                                [% server:value_discount_text %]
                            </strong></div>
                        <div class="payment-line"><span>[% text:duet_user_update_message_alternate %]</span><strong>
                                [% server:value_net_price %]
                            </strong></div>

                    [% server:end_if_payment_view_alternate %]

                    [% server:if_tax_amount_0_tax_rate_0 %]
                        <div class="payment-line"><span>[% text:tax %]
                                [% server:value_tax_rate %]
                            </span><strong>
                                [% server:value_tax_amount %]
                            </strong></div>

                    [% server:end_if_payment_view_additional %]

                    [% server:if_cashback_amount_0 %]

                        [% server:prepare_cashback_text %]
                        <div class="payment-line"><span>[% _("Cashback") %]</span><strong class="text-success">
                                [% server:value_cashback_text %]
                            </strong></div>

                    [% server:end_if_payment_view_extended %]

                    [% server:if_duration_days_0 %]
                        <div class="payment-line"><span>[% text:duration_secondary %]</span><strong>
                                [% server:value_duration_days %]
                                [% text:day_alternate %]</strong></div>

                    [% server:end_if_payment_view_fallback %]

                    <div class="payment-line payment-line-total"><span>
                            [% server:value_is_renewal %]
                        </span><strong>
                            [% server:value_operation_total %]
                        </strong></div>
                </div>

                [% server:if_is_direct_sale %]
                    <div class="payment-section">
                        <div class="payment-section-title">[% text:purchase_products %]</div>
                        <div class="payment-purchase-list">

                            [% server:loop_foreach_purchase_items_as_purchase_item %]

                                [% server:if_is_array_purchase_item_continue_item_quantity_max_1_int_purchase %]
                                <div class="payment-purchase-item">
                                    <div class="payment-purchase-head">
                                        <div>
                                            <strong>
                                                [% server:value_purchase_item %]
                                            </strong>
                                            <span>x
                                                [% server:value_item_quantity %]
                                            </span>
                                        </div>
                                        <b>
                                            [% server:value_purchase_item_primary %]
                                        </b>
                                    </div>

                                    [% server:loop_foreach_item_options_variants_as_variant %]

                                        [% server:if_is_array_variant_continue %]
                                        <div class="payment-choice-row">
                                            <span>
                                                [% server:value_variant %]
                                            </span>
                                            <strong>
                                                [% server:value_variant_primary %]

                                                [% server:if_float_variant_price_difference_0_0_0 %]
                                                    ·
                                                    [% server:value_variant_secondary %]
                                                    [% server:value_variant_alternate %]

                                                [% server:end_if_payment_view_final %]
                                            </strong>
                                        </div>

                                    [% server:end_loop_payment_view %]

                                    [% server:loop_foreach_item_options_extras_as_extra %]

                                        [% server:if_is_array_extra_continue %]
                                        <div class="payment-choice-row">
                                            <span>
                                                [% server:value_extra %]
                                                ×
                                                [% server:value_extra_primary %]
                                            </span>
                                            <strong>+
                                                [% server:value_extra_secondary %]
                                            </strong>
                                        </div>

                                    [% server:end_loop_payment_view_primary %]

                                    [% server:loop_foreach_item_options_questions_as_question %]

                                        [% server:if_is_array_question_continue_answer_info_pv_purchase_answer_questio %]
                                        <div class="payment-choice-row payment-answer-row">
                                            <span>
                                                [% server:value_question %]
                                            </span>
                                            <strong>

                                                [% server:if_answer_info_url %]
                                                    <a href="
                                                        [% server:value_answer_info %]
                                                        " target="_blank" rel="noopener">
                                                        [% server:value_answer_info_primary %]
                                                    </a>

                                                [% server:else_payment_view %]
                                                    [% server:value_answer_info_secondary %]

                                                [% server:end_if_payment_view_detail %]
                                            </strong>
                                        </div>

                                    [% server:end_loop_payment_view_secondary %]
                                </div>

                            [% server:end_loop_payment_view_alternate %]
                        </div>
                    </div>

                [% server:end_if_payment_view_summary %]

                <div class="payment-section">
                    <div class="payment-section-title">[% text:information_additional %]</div>
                    <div class="payment-line"><span>[% text:payment_additional %]</span><strong>
                            [% server:value_provider_base %]
                        </strong></div>

                    [% server:if_provider_fee_0 %]
                        <div class="payment-line"><span>[% text:payment_alternate %]</span><strong>
                                [% server:value_provider_fee %]
                            </strong></div>

                    [% server:end_if_payment_view_current %]
                    <div class="payment-line payment-line-total"><span>[% text:delivered_total %]</span><strong>
                            [% server:value_provider_total %]
                        </strong></div>
                    <div class="payment-line"><span>[% text:action %]</span><strong>
                            [% server:value_payment_secondary %]
                        </strong></div>
                </div>

            [% server:else_payment_view_primary %]
                <div class="payment-section">
                    <div class="payment-section-title">[% text:upload_alternate %]</div>
                    <div class="payment-line"><span>[% text:status %]</span><strong>
                            [% server:value_status_badge_primary %]
                        </strong></div>
                    <div class="payment-line"><span>[% text:date %]</span><strong>
                            [% server:value_payment_alternate %]
                        </strong></div>
                    <div class="payment-line"><span>[% text:payment_amount %]</span><strong>
                            [% server:value_payment_price %]
                            ₺</strong></div>
                    <div class="payment-line"><span>[% text:bonus_credit %]</span><strong>-</strong></div>
                    <div class="payment-line payment-line-total"><span>[% text:total_extended %]</span><strong>
                            [% server:value_payment_gain %]
                            [% server:value_cash_name %]
                        </strong></div>
                </div>

            [% server:end_if_payment_view_next %]

            <div class="payment-section">
                <div class="payment-section-title">[% text:information_extended %]</div>
                <div class="payment-info-grid">
                    <div><span>[% _("Email") %]</span><strong>
                            [% server:value_payment_additional %]
                        </strong></div>
                    <div><span>[% text:phone_alternate %]</span><strong>
                            [% server:value_payment_extended %]
                        </strong></div>
                    <div><span>[% text:national_id %]</span><strong>
                            [% server:value_payment_fallback %]
                        </strong></div>
                    <div><span>[% text:record_ip %]</span><strong>
                            [% server:value_payment_final %]
                        </strong></div>
                    <div><span>
                            [% server:value_cash_name_primary %]
                        </span><strong>
                            [% server:value_payment_detail %]
                        </strong></div>
                    <div><span>[% text:latest_seen %]</span><strong>
                            [% server:value_payment_summary %]
                        </strong></div>
                    <div class="payment-info-wide"><span>[% text:address_alternate %]</span><strong>
                            [% server:value_payment_current %]
                        </strong></div>
                </div>
            </div>
        </div>

        <div class="payment-view-footer">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
        </div>
    </div>
</div>

[% server:run_payment_view_primary %]

[% style "Styles/Invoice/payment_view.php" %]

[% script "Scripts/Invoice/payment_view.php" bundle="drawer_runtime" %]
