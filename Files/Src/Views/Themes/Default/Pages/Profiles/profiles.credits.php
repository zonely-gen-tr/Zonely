<div class="developer-page developer-page--payment developer-page--credits" data-developer-view="profiles.credits">
[% server:prepare_mvcfragmentvars %]
[% server:run_if_get %]


<div class="zl-credit-page zn-credit-load-page" id="zonelyCreditPage" data-direct-enabled="[% server:value_directpurchaseenabled_data_direct_enabled %]" data-current-balance="[% server:value_currentcreditbalance_data_current_balance %]" data-cash-name="[% server:value_creditcashname_data_cash_name %]">
    <div class="vstack gap-3">
        <div class="vstack gap-3">

            [% server:if_get_action_equal_charge_get_action_equal %]

                [% server:prepare_action_result_step %]

            [% server:end_get_action_equal_charge_get_action_equal %]
            <section id="directCheckoutSummary" class="card d-none">
            <header class="card-header d-flex flex-wrap align-items-center gap-3 justify-content-between py-3">
                <h2 class="h5 mb-0" id="directCheckoutTitle">[% text:products_to_purchase %]</h2>
                <p class="mb-0">[% text:payable_total %] <strong id="directCheckoutTotal">0 [% server:value_creditcashname %]</strong></p>
            </header>
            <div class="card-body d-grid gap-3">
                <div id="directCheckoutHero" class="zl-direct-hero d-none"></div>
                <div id="directCheckoutItems" class="zl-direct-items"></div>
                <dl class="mb-0">
                    <dt>[% text:current_balance_alternate %]</dt>
                    <dd id="directCheckoutBalance">[% server:value_currentcreditbalance %] [% server:value_creditcashname_primary %]</dd>
                </dl>
                <div id="directCheckoutShortage"></div>
            </div>
            <footer class="card-footer d-flex flex-wrap justify-content-end gap-2">
                <button type="button" class="btn btn-outline-secondary" id="directPayWithBalance">[% text:pay_with_current_balance %]</button>
                <button type="button" class="btn btn-primary" id="directContinuePayment">[% text:continue_with_payment_method %]</button>
            </footer>
        </section>

[% server:if_get_target_equal_credit %]

                [% server:if_get_action_equal_charge %]

                    [% server:if_getaccount_email_not_equal_your_email_com_getaccount %]

                        [% server:prepare_mvcfragmentvars_primary %]
                        <div class="zl-balance-banner">
                            <div>
                                <small>[% text:current_balance_alternate %]</small>
                                <strong>[% server:value_currentcreditbalance_primary %] [% server:value_creditcashname_tertiary %]</strong>
                            </div>
                        </div>

                        [% server:run_if_alerterror %]

                        <form id="chargeCredit" name="chargeCredit" action="" method="post">

                            [% server:if_retrypaymentid %]
                                <input type="hidden" name="retry_payment_id" value="[% server:value_retrypaymentid_field_value %]">

                            [% server:end_retrypaymentid %]
                            <div class="card shadow-sm zl-credit-main-card">

                                <div class="card-header">
                                    <div class="d-flex flex-column">
                                        <h3 class="card-title m-0 fw-bolder text-gray-800">
                                            <span class="fw-bolder text-dark fs-3">[% server:text_upload %]</span>
                                        </h3>
                                    </div>
                                </div>

                                <div id="creditChargeCollapse" class="collapse show">
                                    <div class="card-body">

                                        <section class="row g-3 align-items-start mb-3">
                <div class="col-12 col-lg-8">
                    [% server:if_not_has_credit %]
                        <label for="inputCreditAmount" class="form-label">[% server:text_amount_to_load %]</label>
                        <div class="input-group zl-credit-amount-input">
                            <input type="number" id="inputCreditAmount" name="price" class="form-control"
                                value="[% server:value_credit_field_value %]" [% server:value_credit %]
                                placeholder="[% server:text_credit_amount_placeholder %]."
                                min="[% server:value_creditminpay %]" max="[% server:value_creditmaxpay %]" step="0.01">
                            <span class="input-group-text" aria-hidden="true">[% server:value_creditcashname_data_cash_name %]</span>
                        </div>
                    [% server:else_not_has_credit %]
                        <input type="hidden" name="price" value="[% server:value_credit_primary %]">
                    [% server:end_not_has_credit %]
                    [% server:if_not_empty_creditpresetamounts %]
                        <div class="d-flex flex-wrap gap-2 mt-2" id="creditPresetAmounts">
                            [% server:loop_creditpresetamounts_as_presetamount %]
                                <button type="button" class="btn btn-outline-secondary zl-credit-preset"
                                    data-amount="[% server:value_presetamount_data_amount %]">[% server:value_presetamount %] [% server:value_creditcashname_alternate %]</button>
                            [% server:end_creditpresetamounts_as_presetamount %]
                        </div>
                    [% server:end_not_empty_creditpresetamounts %]
                </div>
                <div class="col-12 col-lg-4">
                    <dl class="list-group mb-0">
                        <div class="list-group-item d-flex justify-content-between gap-2">
                            <dt>[% text:amount_secondary %]</dt><dd class="mb-0" id="creditSummaryAmount">0 [% server:value_creditcashname_detail %]</dd>
                        </div>
                        <div id="creditSummaryBonusRow" class="list-group-item d-flex justify-content-between gap-2 d-none">
                            <dt>[% text:bonus %]</dt><dd class="mb-0" id="creditSummaryBonus">0 [% server:value_creditcashname_item %]</dd>
                        </div>
                        <div class="list-group-item d-flex justify-content-between gap-2">
                            <dt>[% text:credited_to_account %]</dt><dd class="mb-0 fw-semibold" id="creditSummaryTotal">0 [% server:value_creditcashname_state %]</dd>
                        </div>
                    </dl>
                </div>
            </section>

[% server:if_creditid %]
                                            <input
                                                type="hidden"
                                                name="credittype"
                                                value="[% server:value_creditid_field_value %]">

                                        [% server:end_creditid %]
                                        <div class="row g-3 align-items-center mb-3 zl-credit-field">
                                            <div class="col-12 col-md-3">
                                                <label for="selectPayment" class="form-label mb-0">[% text:payment %]:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <select
                                                    id="selectPayment"
                                                    class="form-select"
                                                    name="payment"
                                                    data-placeholder="[% text:select_payment_method_placeholder %]">

                                                    [% server:prepare_mvcfragmentvars_tertiary %]
                                                    <option
                                                        value="[% server:value_opt_id_field_value %]"
                                                        data-slug="[% server:value_opt_apiid_data_slug %]"
                                                        data-email-required-notice="[% server:value_opt_emailrequirednotice_data_email_required_notice %]">
                                                        [% server:value_opt_title %] </option>

                                                [% server:end_run_alerterror %]
                                            </select>
                                        </div>
                                    </div>

                                    <div id="manualPaymentPanel" class="d-none mb-3">
                                        <div id="manualPaymentItems" class="d-grid gap-3"></div>
                                    </div>

                                    <div id="nonManualPaymentFields">

                                        [% server:if_billing_information_enabled %]
                                        [% server:else_billing_information_enabled %]
                                        [% server:prepare_subnamevalue %]
                                        <div class="row g-3 mb-3">
                                            <div class="col-12 col-md-6">
                                                <label for="inputName" class="form-label">[% text:first_name %]:</label>
                                                <input
                                                    type="text"
                                                    id="inputName"
                                                    name="adin"
                                                    class="form-control"
                                                    placeholder="[% text:name_placeholder %]"
                                                    value="[% server:value_subnamevalue_field_value %]">
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label for="inputSurname" class="form-label">[% text:last_name_alternate %]:</label>
                                                <input
                                                    type="text"
                                                    id="inputSurname"
                                                    name="soyadin"
                                                    class="form-control"
                                                    placeholder="[% text:last_name_alternate %]"
                                                    value="[% server:value_getaccount_lastname_field_value %]">
                                            </div>
                                        </div>

                                        [% server:end_billing_information_enabled %]
                                        [% server:render_paytr_contact_fields %]
                                        <div id="shopinextCustomerFields" class="card d-none">
                                            <div class="d-flex flex-column mb-4">
                                                <span class="fw-bolder text-dark">[% text:shopinext_billing_information %]</span>
                                                <span class="text-muted small">[% text:shopinext_requires_real_customer_and_address_information %]</span>
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-12 col-md-6">
                                                    <label for="shopinextIdentityNumber" class="form-label">[% text:turkish_identity_number %]:</label>
                                                    <input
                                                        type="text"
                                                        inputmode="numeric"
                                                        maxlength="11"
                                                        id="shopinextIdentityNumber"
                                                        name="shopinext_identity_number"
                                                        class="form-control"
                                                        value="[% server:value_getuserinfo_tcno_field_value %]"
                                                        placeholder="[% text:enter_11_digit_identity_number_placeholder %]">
                                                </div>

                                                <div class="col-12 col-md-6" data-billing-fallback>
                                                    <label for="shopinextPhone" class="form-label">[% text:phone_number %]:</label>
                                                    <input
                                                        type="tel"
                                                        maxlength="20"
                                                        id="shopinextPhone"
                                                        name="shopinext_phone"
                                                        class="form-control"
                                                        value="[% server:value_getuserinfo_phone_field_value %]"
                                                        placeholder="[% text:xx_xxx_xx_placeholder %]">
                                                </div>
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-12" data-billing-fallback>
                                                    <label for="shopinextAddress" class="form-label">[% text:billing_address %]:</label>
                                                    <textarea
                                                        id="shopinextAddress"
                                                        name="shopinext_address"
                                                        class="form-control"
                                                        rows="3"
                                                        maxlength="500"
                                                        placeholder="[% text:enter_neighborhood_street_building_and_apartment_details_placeholder %]">[% server:value_getuserinfo_adress_getuserinfo_address %]</textarea>
                                                </div>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-12 col-md-4" data-billing-fallback>
                                                    <label for="shopinextCity" class="form-label">[% text:district_city %]:</label>
                                                    <input
                                                        type="text"
                                                        id="shopinextCity"
                                                        name="shopinext_city"
                                                        class="form-control"
                                                        value="[% server:value_getuserinfo_city_getuserinfo_district_field_value %]"
                                                        placeholder="[% text:district_placeholder %]">
                                                </div>

                                                <div class="col-12 col-md-4" data-billing-fallback>
                                                    <label for="shopinextState" class="form-label">[% text:il %]:</label>
                                                    <input
                                                        type="text"
                                                        id="shopinextState"
                                                        name="shopinext_state"
                                                        class="form-control"
                                                        value="[% server:value_getuserinfo_state_getuserinfo_province_field_value %]"
                                                        placeholder="[% text:il %]">
                                                </div>

                                                <div class="col-12 col-md-4" data-billing-fallback="postal">
                                                    <label for="shopinextPostalCode" class="form-label">[% text:email_code %]:</label>
                                                    <input
                                                        type="text"
                                                        inputmode="numeric"
                                                        maxlength="10"
                                                        id="shopinextPostalCode"
                                                        name="shopinext_postal_code"
                                                        class="form-control"
                                                        value="[% server:value_getuserinfo_postal_cpay_getuserinfo_postcpay_field_value %]"
                                                        placeholder="[% text:email_code_placeholder %]">
                                                </div>
                                            </div>
                                        </div>




                                    </div>

                                </div>

                                <div class="card-footer d-flex justify-content-end" id="creditSubmitFooter">
                                    <div id="directPurchaseHiddenFields"></div>
                                    [% server:value_csrf %] <button type="button" class="btn btn-light d-none" id="cancelCreditCheckout">
                                        [% text:cancel %]</button>
                                    <button type="submit" class="btn btn-primary" name="chargeCredit">
                                        [% text:process_request %]</button>
                                </div>
                            </div>
                        </div>
                    </form>

                [% server:else_getaccount_email_not_equal_your_email_com_getaccount %]
                    [% server:text_email_update_required_for_top_up %] <a href="/profile/edit" class="btn btn-success w-100">
                        [% text:update_email_address_prompt %]</a>

                [% server:end_getaccount_email_not_equal_your_email_com_getaccount %]

            [% server:elseif_get_action_equal_alert %]

                [% server:if_get_result_equal_success %]
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">[% text:payment_action_successful %]</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="alert alert-success mb-4">[% text:action_successful %]</div>
                            <a href="/shop" class="btn btn-primary">[% text:shop_now %]</a>
                        </div>
                    </div>

                [% server:elseif_get_result_equal_unsuccess %]
                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">[% text:payment_failed %]</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="alert alert-danger mb-4">[% text:action_failed %]</div>
                            <a href="/credit/load/unsuccess" class="btn btn-info">[% text:again_retry %]</a>
                        </div>
                    </div>

                [% server:else_get_result_equal_success %]

                    [% server:run_load %]

                [% server:end_get_result_equal_success %]

            [% server:elseif_get_action_equal_pay %]

                [% server:run_switch_get %]
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">[% text:payment_page %]</h5>
                        <a href="/credit/load/unsuccess" class="btn btn-danger btn-sm">
                            [% text:cancel %]</a>
                    </div>
                    <div class="card-body">
                        <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>

                        [% server:if_has_session_paytr_iframe_token %]
                            <iframe
                                src="https://www.paytr.com/odeme/guvenli/[% server:value_session_paytr_iframe_token_source %]"
                                id="paytriframe"
                                class="w-100 border-0"
                                frameborder="0"
                                scrolling="no"
                                width="100%"
                                height="1000"></iframe>

                            [% server:run_unset %]

                        [% server:else_has_session_paytr_iframe_token %]

                            [% server:run_load_primary %]

                        [% server:end_has_session_paytr_iframe_token %]

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="paytriframe"  %]
                    </div>
                </div>

                [% server:server_logic %]

                [% server:server_logic_primary %]
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">[% text:payment_page %]</h5>
                        <a href="/credit/load/unsuccess" class="btn btn-danger btn-sm">
                            [% text:cancel %]</a>
                    </div>
                    <div class="card-body">
                        <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>

                        [% server:if_has_session_paytr_iframe_token_primary %]
                            <iframe
                                src="https://www.paytr.com/odeme/guvenli/[% server:value_session_paytr_iframe_token %]"
                                id="paytriframe"
                                class="w-100 border-0"
                                frameborder="0"
                                scrolling="no"
                                width="100%"
                                height="1000"></iframe>

                            [% server:run_unset_primary %]

                        [% server:else_has_session_paytr_iframe_token_primary %]

                            [% server:run_load_tertiary %]

                        [% server:end_has_session_paytr_iframe_token_primary %]

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="paytriframe-primary"  %]
                    </div>
                </div>

                [% server:server_logic_tertiary %]

                [% server:server_logic_alternate %]
                <div class="card">
                    <div class="card-body text-center">
                        <div class="alert alert-warning mb-3">
                            [% text:legacy_payment_page_notice %]</div>
                        <a href="/credit/load" class="btn btn-info">[% text:back_to_credit_top_up %]</a>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="credit"  %]
                    </div>
                </div>

                [% server:server_logic_detail %]

                [% server:server_logic_item %]
                <div class="card">
                    <div class="card-body text-center">
                        <div class="d-flex justify-content-center align-items-center gap-3">
                            <span class="spinner-border text-info" role="status" aria-hidden="true"></span>
                            <p class="mb-0">[% text:redirecting_to_shopinext_payment_page %]</p>
                        </div>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="shopinext-checkout" config="pages_profiles_profiles_credits_shopinext_checkout"  %]
                    </div>
                </div>

                [% server:server_logic_state %]

                [% server:server_logic_content %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:redirecting_to_tebex_checkout %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="tebex-checkout"  %]
                    </div>
                </div>

                [% server:server_logic_label %]

                [% server:server_logic_action %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:paypal_checkout_preparing %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="post"  %]
                    </div>
                </div>

                [% server:server_logic_result %]

                [% server:server_logic_fallback %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:preparing_iyzico_integration %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="post-primary"  %]
                    </div>
                </div>

                [% server:server_logic_next %]

                [% server:server_logic_additional %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:preparing_payu_india_integration %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="post-secondary"  %]
                    </div>
                </div>

                [% server:server_logic_extended %]

                [% server:server_logic_final %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:stripe_checkout_preparing %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="post-alternate"  %]
                    </div>
                </div>

                [% server:server_logic_current %]

                [% server:server_logic_active %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:preparing_weepay_integration %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="post-detail"  %]
                    </div>
                </div>

                [% server:server_logic_default %]

                [% server:server_logic_header %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:redirecting_to_mercadopago %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="post-item"  %]
                    </div>
                </div>

                [% server:server_logic_body %]

                [% server:server_logic_footer %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:preparing_paymentwall_integration %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="payment"  %]
                    </div>
                </div>

                [% server:server_logic_link %]

                [% server:server_logic_title %]
                <div class="card">
                    <div class="card-body text-center">
                        <p class="mb-0">[% text:redirecting_to_mollie %]</p>

                        [% script "Scripts/Profiles/profiles.credits.php" bundle="post-state"  %]
                    </div>
                </div>

                [% server:server_logic_message %]

                [% server:server_logic_status %]

                [% server:run_load_alternate %]

                [% server:server_logic_value %]

            [% server:else_get_action_equal_charge %]

                [% server:run_load_detail %]

            [% server:end_get_action_equal_charge %]

        [% server:else_get_target_equal_credit %]

            [% server:run_load_item %]

        [% server:end_get_target_equal_credit %]
    </div>
</div>
</div>

[% script "Scripts/Profiles/profiles.credits.php" bundle="zonely-datepicker"  %]

[% script "Scripts/Profiles/profiles.credits.php" bundle="direct-checkout" config="pages_profiles_profiles_credits_direct_checkout"  %]
</div>

[% server:run_if_get_primary %]
</div>
