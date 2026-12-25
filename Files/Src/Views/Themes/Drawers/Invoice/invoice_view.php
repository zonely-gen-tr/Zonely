[% server:prepare_invoice_id %]

[% style "Styles/Invoice/invoice_view.php" %]

<article class="zl-a4">
    <header class="zl-a4-head">
        <div>
            <div class="zl-a4-kicker">
                [% server:value_is_renewal_is_purchase %]
            </div>
            <h1 class="zl-a4-title">
                [% server:value_payment_summary_alternate %]
            </h1>
            <div class="zl-a4-ref">
                [% server:value_reference %]
            </div>
        </div>
        <div class="zl-a4-brand">

            [% server:if_logo_src %]
            <img class="zl-a4-logo" src="
                [% server:value_logo_src %]
                " alt="
                [% server:value_team_name %]
                ">

            [% server:end_invoice_view %]
            <div class="zl-a4-team">
                [% server:value_team_name_primary %]
            </div>

            [% server:if_site_url %]
            <div class="zl-a4-site">
                [% server:value_site_url %]
            </div>

            [% server:end_invoice_view_primary %]
        </div>
    </header>

    <section class="zl-a4-grid">
        <div>
            <div class="zl-a4-section-label">
                [% server:value_operation_information %]
            </div>
            <div class="zl-a4-info">
                <div class="zl-a4-info-row"><span>
                        [% server:value_operation_alternate %]
                    </span><strong>
                        [% server:value_reference_primary %]
                    </strong></div>
                <div class="zl-a4-info-row"><span>
                        [% server:value_creation %]
                    </span><strong>
                        [% server:value_created_at %]
                    </strong></div>
                <div class="zl-a4-info-row"><span>
                        [% server:value_payment %]
                    </span><strong>
                        [% server:value_payment_label %]
                    </strong></div>

                [% server:if_completed_at %]
                <div class="zl-a4-info-row"><span>
                        [% server:value_completion %]
                    </span><strong>
                        [% server:value_completed_at %]
                    </strong></div>

                [% server:end_invoice_view_secondary %]
            </div>
        </div>
        <div>
            <div class="zl-a4-section-label">
                [% server:value_customer_and_status %]
            </div>
            <div class="zl-a4-info">
                <div class="zl-a4-info-row"><span>
                        [% server:value_customer %]
                    </span><strong>
                        [% server:value_customer_name %]
                    </strong></div>

                [% server:if_customer_email %]
                <div class="zl-a4-info-row"><span>
                        [% server:value_email_alternate %]
                    </span><strong>
                        [% server:value_customer_email %]
                    </strong></div>

                [% server:end_invoice_view_tertiary %]
                <div class="zl-a4-info-row"><span>
                        [% server:value_status %]
                        </span><strong><span class="zl-a4-status
                            [% server:value_status_key %]
                            ">
                            [% server:value_status_label %]
                        </span></strong></div>
            </div>
            <div class="zl-a4-status-text">
                [% server:value_status_description %]
            </div>
        </div>
    </section>

    <table class="zl-a4-table" style="background:#fff!important;color:#121216!important">
        <thead style="background:#fff!important"><tr style="background:#fff!important"><th style="background:#fff!important;color:#6d6d76!important">
                    [% server:value_description %]
                </th><th style="background:#fff!important;color:#6d6d76!important">
                    [% server:value_amount_secondary %]
                </th></tr></thead>
        <tbody>

            [% server:loop_line_items_as_item %]
            <tr style="background:#fff!important;color:#121216!important">
                <td style="background:#fff!important;color:#121216!important"><div class="zl-a4-item-name">
                        [% server:value_item_name %]
                    </div><div class="zl-a4-item-detail">
                        [% server:value_item_detail %]
                    </div></td>
                <td style="background:#fff!important;color:#121216!important" class="
                    [% server:value_item_kind %]
                    ">
                    [% server:value_item_amount %]
                </td>
            </tr>

            [% server:end_loop_invoice_view %]
        </tbody>
    </table>

    <section class="zl-a4-bottom">
        <div class="zl-a4-note">
            <strong>
                [% server:value_information_alternate %]
            </strong>
            [% server:value_is_renewal_is_purchase_primary %]

            [% server:if_duration_days_0 %]
                <br>
                [% server:value_to_add_duration_alternate %]
                : <strong style="display:inline">
                    [% server:value_duration_days %]
                </strong>

                [% server:end_invoice_view_alternate %]
            </div>
            <div class="zl-a4-totals">

                [% server:if_is_renewal_balance_used_0 %]
                <div class="zl-a4-total-row"><span>
                        [% server:value_used_balance %]
                    </span><strong>-
                        [% server:value_balance_used %]
                    </strong></div>

                [% server:end_invoice_view_additional %]

                [% server:if_is_renewal_shortage_0 %]
                <div class="zl-a4-total-row"><span>
                        [% server:value_balance_alternate %]
                    </span><strong>
                        [% server:value_shortage %]
                    </strong></div>

                [% server:end_invoice_view_extended %]

                [% server:if_is_purchase_purchase_base_total_0 %]
                <div class="zl-a4-total-row"><span>
                        [% server:value_normal_price %]
                    </span><strong>
                        [% server:value_purchase_base_total %]
                    </strong></div>

                [% server:end_invoice_view_fallback %]

                [% server:if_is_purchase_purchase_discount_total_0 %]
                <div class="zl-a4-total-row"><span>
                        [% server:value_total_discount %]
                    </span><strong>-
                        [% server:value_purchase_discount_total %]
                    </strong></div>

                [% server:end_invoice_view_final %]

                [% server:if_is_purchase_purchase_tax_total_0 %]
                <div class="zl-a4-total-row"><span>
                        [% server:value_tax %]
                    </span><strong>
                        [% server:value_purchase_tax_total %]
                    </strong></div>

                [% server:end_invoice_view_current %]

                [% server:if_payment_commission_amount_0 %]
                <div class="zl-a4-total-row"><span>
                        [% server:value_payment_alternate %]
                    </span><strong>
                        [% server:value_payment_commission_amount %]
                    </strong></div>

                [% server:end_invoice_view_next %]
                <div class="zl-a4-total-row grand"><span>
                        [% server:value_is_renewal_is_purchase_secondary %]
                    </span><strong>
                        [% server:value_invoice_total %]
                    </strong></div>

                [% server:if_cashback_amount_0 %]
                    <div class="zl-a4-cashback">
                        [% server:value_payment_cashback %]
                        : +
                        [% server:value_cashback_amount %]

                        [% server:if_cashback_rate_0 %]
                        (%
                        [% server:value_cashback_rate %]
                        )

                        [% server:end_invoice_view_previous %]
                    </div>

                    [% server:end_invoice_view_base %]

                    [% server:if_document %]
                    <section class="zl-a4-actions" aria-label="
                        [% server:value_payment_secondary %]
                        ">
                        <div class="zl-a4-actions-copy">
                            <div class="zl-a4-actions-label">
                                [% server:value_can_pay %]
                            </div>
                            <div class="zl-a4-actions-amount">
                                [% server:value_can_pay_action_amount %]
                            </div>
                            <div class="zl-a4-actions-status">
                                [% server:value_status_label_primary %]
                                ·
                                [% server:value_reference_secondary %]
                            </div>
                        </div>
                        <div class="zl-a4-actions-buttons">

                            [% server:if_can_pay %]
                            <button type="button" class="zl-a4-action primary" id="invoicePayButton">
                                [% server:value_payment_tertiary %]
                            </button>

                            [% server:end_invoice_view_detail %]
                            <a class="zl-a4-action" href="
                                [% server:value_pdf_url %]
                                " target="_blank" rel="noopener">
                                [% server:value_download_pdf %]
                            </a>
                            <button type="button" class="zl-a4-action" data-bs-dismiss="modal">
                                [% server:value_close %]
                            </button>
                        </div>
                    </section>

                    [% server:end_invoice_view_summary %]
                </div>
            </section>

            <footer class="zl-a4-footer">
                <span>
                    [% server:value_document_only_payment_and_operation_summary_financial_document_or_invoice_instead_not_replace_required_document_seller_by_also_issued %]
                </span>
                <strong>
                    [% server:value_team_name_secondary %]
                </strong>
            </footer>
        </article>
        [% server:prepare_fragment %]

        [% script "Scripts/Invoice/invoice_view.php" bundle="open_modal" %]

        <div class="modal fade zl-invoice-modal" tabindex="-1" id="invoice" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="
                        [% server:value_close_primary %]
                        "></button>
                    <div class="modal-body">
                        <div class="zl-invoice-stage">
                            [% server:value_paper_html %]
                        </div>
                    </div>
                </div>
            </div>
        </div>
        [% server:if_can_pay_primary %]

        [% script "Scripts/Invoice/invoice_view.php" bundle="form_submit" %]

        [% server:end_invoice_view_display %]
