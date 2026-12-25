[% server:prepare_csrf %]

[% server:if_get_id %]

    [% server:prepare_order_id %]
    <div id="drawer_order_view" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#drawer_order_view_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '720px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:order_not_found %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_order_view_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">×</button>
                </div>
            </div>
            <div class="p-6">
                <div class="alert alert-danger mb-0">
                    [% text:order_record_could_not_open %] [% _("ID:") %]
                    [% server:value_order_id %]

                    [% server:if_ov_self_view_empty_order_load_error %]
                    <div class="fs-8 mt-2 text-break">
                        [% server:value_order_load_error %]
                    </div>

                    [% server:end_order_view %]
                </div>
            </div>
        </div>
    </div>

    [% server:prepare_selected %]
    <div id="drawer_order_view" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#drawer_order_view_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '980px'}">
        <div class="card rounded-0 w-100 order-view-drawer">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:order %] #
                            [% server:value_order_order_id %]
                        </a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_order_view_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="order-view-content p-6">
                <div class="row g-6">
                    <div class="col-12 col-xl-8">
                        <div class="order-panel p-5 mb-6">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0 order-view-table">
                                    <thead>
                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                            <th>[% text:product %]</th>
                                            <th>[% text:category %]</th>
                                            <th class="text-center">[% text:amount %]</th>
                                            <th class="text-end">[% text:total_alternate %]</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-bold text-gray-700">
                                        <tr>
                                            <td>
                                                [% server:value_selected_name %]
                                            </td>
                                            <td>
                                                [% server:value_selected_category %]
                                            </td>
                                            <td class="text-center">x1</td>
                                            <td class="text-end">
                                                [% server:value_pricing_paid_total %]
                                                [% server:value_cash_name %]
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        [% server:if_empty_purchase_options_variants_empty_purchase_options_questions_empty_p %]
                        <div class="order-panel p-5 mb-6">
                            <div class="fw-bolder fs-5 mb-4">[% text:purchase_selections %]</div>
                            <div class="order-choice-list">

                                [% server:loop_purchase_options_variants_as_variant %]

                                [% server:run_order_view %]
                                <div class="order-choice-row">
                                    <span>
                                        [% server:value_variant_name %]
                                    </span>
                                    <strong>
                                        [% server:value_variant %]

                                        [% server:if_float_variant_price_difference_0_0_0 %]
                                            ·
                                            [% server:value_variant_price_difference %]
                                            [% server:value_variant_price_difference_primary %]
                                            [% server:value_cash_name_primary %]

                                            [% server:end_order_view_primary %]
                                        </strong>
                                    </div>

                                    [% server:end_loop_order_view %]

                                    [% server:loop_purchase_options_extras_as_extra %]

                                    [% server:run_order_view_primary %]
                                    <div class="order-choice-row">
                                        <span>
                                            [% server:value_extra_name %]
                                            ×
                                            [% server:value_extra_quantity %]
                                        </span>
                                        <strong>+
                                            [% server:value_extra_line_total %]
                                            [% server:value_cash_name_secondary %]
                                        </strong>
                                    </div>

                                    [% server:end_loop_order_view_primary %]

                                    [% server:loop_purchase_options_questions_as_question %]

                                    [% server:prepare_answer %]
                                    <div class="order-choice-row order-answer-row">
                                        <span>
                                            [% server:value_question_question %]
                                        </span>
                                        <strong>

                                            [% server:if_answer_url %]
                                            <a href="
                                                [% server:value_answer_url %]
                                                " target="_blank" rel="noopener">
                                                [% server:value_answer_text %]
                                            </a>

                                            [% server:else_order_view %]
                                            [% server:value_answer_text_primary %]

                                            [% server:end_order_view_secondary %]
                                        </strong>
                                    </div>

                                    [% server:end_loop_order_view_secondary %]
                                </div>
                            </div>

                            [% server:end_order_view_tertiary %]

                            <div class="order-panel p-5">
                                <div class="fw-bolder fs-5 mb-4">[% text:user_information %]</div>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="text-muted fs-7">[% _("Email") %]</div>
                                        <div class="fw-bold text-break">
                                            [% server:value_order_buyer_email %]
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-muted fs-7">[% text:phone_alternate %]</div>
                                        <div class="fw-bold">
                                            [% server:value_order_buyer_phone %]
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-muted fs-7">[% text:national_id %]</div>
                                        <div class="fw-bold">
                                            [% server:value_order_buyer_tcno %]
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-muted fs-7">[% text:latest_seen %]</div>
                                        <div class="fw-bold">
                                            [% server:value_order_buyer_lastlogin %]
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="text-muted fs-7">[% text:address_alternate %]</div>
                                        <div class="fw-bold text-break">
                                            [% server:value_order_buyer_address %]
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        [% server:render_order_billing_information %]

                        <div class="col-12 col-xl-4">
                            <div class="order-panel p-5 mb-6">
                                <div class="fw-bolder fs-5 mb-4">[% text:order_view_message %]</div>

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:status %]:</span>
                                    <span>
                                        [% server:value_status_badge %]
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:user %]:</span>
                                    <span class="text-end">
                                        [% server:value_buyer_name_html %]
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:payment_method %]:</span>
                                    <span>[% text:credit %]</span>
                                </div>

                                <div class="separator my-3"></div>

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:normal_price %]:</span>
                                    <span>
                                        [% server:value_pricing_base_price %]
                                        [% server:value_cash_name_tertiary %]
                                    </span>
                                </div>

                                [% server:if_pricing_discount_amount_0 %]
                                <div class="d-flex justify-content-between align-items-center py-2 text-danger">
                                    <span class="fw-bold">
                                        [% server:value_pricing_discount_label %]

                                        [% server:if_pricing_discount_rate_0 %]
                                        (%
                                        [% server:value_pricing_discount_rate %]
                                        )

                                        [% server:end_order_view_alternate %]
                                        :
                                    </span>
                                    <span>-
                                        [% server:value_pricing_discount_amount %]
                                        [% server:value_cash_name_alternate %]
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:duet_user_update_message_alternate %]:</span>
                                    <span>
                                        [% server:value_pricing_net_price %]
                                        [% server:value_cash_name_additional %]
                                    </span>
                                </div>

                                [% server:end_order_view_additional %]

                                [% server:if_pricing_tax_amount_0 %]
                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">
                                        [% text:tax %]

                                        [% server:if_pricing_tax_rate_0 %]
                                        (%
                                        [% server:value_pricing_tax_rate %]
                                        )

                                        [% server:end_order_view_extended %]
                                        :
                                    </span>
                                    <span>+
                                        [% server:value_pricing_tax_amount %]
                                        [% server:value_cash_name_extended %]
                                    </span>
                                </div>

                                [% server:end_order_view_fallback %]

                                <div class="separator my-3"></div>

                                <div class="d-flex justify-content-between align-items-center py-2 fs-5">
                                    <span class="fw-bolder">[% text:total_tertiary %]:</span>
                                    <span class="fw-bolder">
                                        [% server:value_pricing_paid_total_primary %]
                                        [% server:value_cash_name_fallback %]
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:credit_usage %]:</span>
                                    <span>-
                                        [% server:value_pricing_paid_total_secondary %]
                                        [% server:value_cash_name_final %]
                                    </span>
                                </div>

                                [% server:if_pricing_bonus_amount_0 %]
                                <div class="d-flex justify-content-between align-items-center py-2 text-success">
                                    <span class="fw-bold">
                                        [% text:bonus_credit %]

                                        [% server:if_pricing_bonus_rate_0 %]
                                        (%
                                        [% server:value_pricing_bonus_rate %]
                                        )

                                        [% server:end_order_view_final %]
                                        :
                                    </span>
                                    <span>+
                                        [% server:value_pricing_bonus_estimated %]
                                        [% server:value_pricing_bonus_amount %]
                                        [% server:value_cash_name_current %]
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:net_cost %]:</span>
                                    <span>
                                        [% server:value_pricing_net_cost %]
                                        [% server:value_cash_name_next %]
                                    </span>
                                </div>

                                [% server:end_order_view_current %]

                                <div class="d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold">[% text:date %]:</span>
                                    <span class="text-end">
                                        [% server:value_order_order_created_at %]
                                    </span>
                                </div>
                            </div>

                            <div class="order-panel p-5">
                                <div class="d-flex align-items-center gap-4">
                                    <div class="symbol symbol-60px avatar-stack">
                                        <img src="
                                            [% server:value_buyer_avatar %]
                                            " class="avatar-img" alt="">

                                        [% server:if_buyer_frame %]
                                            <img src="
                                                [% server:value_buyer_frame %]
                                                " class="avatar-frame-overlay" alt="">

                                            [% server:end_order_view_next %]
                                        </div>
                                        <div>
                                            <div class="fw-bolder fs-5">
                                                [% server:value_buyer_name_html_primary %]
                                            </div>
                                            <div class="text-muted">#
                                                [% server:value_buyer_id %]
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            [% server:end_order_view_previous %]

            [% style "Styles/Invoice/order_view.php" %]

            [% script "Scripts/Invoice/order_view.php" bundle="initialize" %]

            [% server:end_order_view_base %]
