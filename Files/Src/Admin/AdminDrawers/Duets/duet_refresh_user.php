[% server:prepare_csrf %]

[% style "Styles/Duets/duet_refresh_user.php" %]

[% script "Scripts/Duets/duet_refresh_user.php" bundle="runtime" %]

<form id="playRenewForm" method="post">
    <div id="drawer_duets_edit"
        class="drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-close=".zl-renew-close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'350px', 'md':'520px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="zl-renew-head">
                        <div class="zl-renew-icon"><i data-feather="refresh-cw"></i></div>
                        <div class="min-w-0">
                            <h3 class="zl-renew-title">
                                [% server:value_display_name %]
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary zl-renew-close">
                        <i data-feather="x"></i>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y">
                <div class="zl-renew-status
                    [% server:value_is_active %]
                    " id="zlRenewStatus">
                    <span>[% text:remaining_time %]</span>
                    <strong id="zlRenewTimer">
                        [% server:value_is_active_remaining_text %]
                    </strong>
                </div>

                <div id="zlRenewLoading" class="zl-renew-loading">
                    <span class="spinner-border spinner-border-sm"></span>
                    <span>[% text:price_calculating %]</span>
                </div>

                <div id="zlRenewSummary" class="zl-renew-summary d-none">
                    <div class="zl-renew-row">
                        <span>[% text:product %]</span>
                        <strong id="zlRenewProduct"></strong>
                    </div>
                    <div class="zl-renew-row">
                        <span>[% text:price %]</span>
                        <strong id="zlRenewBase"></strong>
                    </div>
                    <div class="zl-renew-row is-discount d-none" id="zlRenewDiscountRow">
                        <span>[% text:duet_user_update_message %]</span>
                        <strong><span id="zlRenewDiscount"></span><small id="zlRenewDiscountSource"></small></strong>
                    </div>
                    <div class="zl-renew-row">
                        <span>[% text:duet_user_update_message_alternate %]</span>
                        <strong id="zlRenewNet"></strong>
                    </div>
                    <div class="zl-renew-row is-tax d-none" id="zlRenewTaxRow">
                        <span id="zlRenewTaxLabel">[% text:tax %]</span>
                        <strong id="zlRenewTax"></strong>
                    </div>
                    <div class="zl-renew-row is-total">
                        <span>[% text:payable_amount %]</span>
                        <strong id="zlRenewTotal"></strong>
                    </div>
                    <div class="zl-renew-row d-none" id="zlRenewCashbackRow">
                        <span id="zlRenewCashbackLabel">[% text:cashback %]</span>
                        <strong id="zlRenewCashback"></strong>
                    </div>
                    <div class="zl-renew-row">
                        <span>[% text:current_balance %]</span>
                        <strong id="zlRenewBalance"></strong>
                    </div>
                    <div class="zl-renew-row">
                        <span>[% text:operation_after %]</span>
                        <strong id="zlRenewAfter"></strong>
                    </div>
                    <div class="zl-renew-row d-none" id="zlRenewInvoiceRow">
                        <span>[% text:invoice %]</span>
                        <strong><span id="zlRenewInvoiceReference"></span><small id="zlRenewInvoiceStatus"></small></strong>
                    </div>
                    <div class="zl-renew-row d-none" id="zlRenewDurationRow">
                        <span>[% text:to_add_duration %]</span>
                        <strong id="zlRenewDuration"></strong>
                    </div>
                </div>
            </div>

            <input type="hidden" name="id" value="
                [% server:value_request_id %]
                ">
            <input type="hidden" name="order" value="
                [% server:value_order %]
                ">
            [% server:csrf_update_duets_input %]

            <div class="card-footer d-flex justify-content-between gap-3 flex-wrap">
                <button type="button" class="btn zl-renew-close zl-renew-close-btn">[% text:close %]</button>
                <div class="d-flex gap-2 ms-auto flex-wrap">
                    <button type="button" class="btn zl-renew-close-btn d-none" id="zlRenewPdf">[% text:pdf_or_print %]</button>
                    <button type="button" class="btn zl-renew-submit d-none" id="zlRenewLoadCredit">[% text:credit_upload %]</button>
                    <button type="submit" class="btn zl-renew-submit" id="zlRenewSubmit" disabled>[% text:duet_user_update_message_secondary %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Duets/duet_refresh_user.php" bundle="form_submit" %]
