[% server:if_get_id %]

    [% script "Scripts/Pays/pays_update.php" bundle="drawer_runtime" %]

    [% server:prepare_payment %]
    <form id="paysEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_pays_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_pays_edit_button" data-zonely-drawer-close="#drawer_pays_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100" id="script_product_[% server:request_id %]">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:payment_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_pays_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">

                    <div class="form-group row mb-6">
                        <label for="inputTitle2" class="col-sm-2 col-form-label">[% text:title %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputTitle2" class="form-control" name="title" placeholder="[% text:title_enter_secondary %]" value="
                                [% server:value_get_payment %]
                                ">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="selectAPIID24" class="col-sm-2 col-form-label">[% text:pays_update_message_tertiary %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_enabled %]

                            <select id="selectAPIID24" data-payment-search="true" class="form-select form-select-solid" name="apiID">
                                [% server:loop_foreach_labels_as_slug_label_disabled_in_array_slug_enabled_true %]
                                <option data-logo="[% server:payment_provider_logo %]" value="[% server:value_slug %]" [% server:value_active %] [% server:value_disabled %]>[% server:value_label %]</option>
                                [% server:end_loop_pays_update %]
                            </select>
                        </div>
                    </div>

                <div id="api-section2s">

                    <div class="form-group row mb-6">
                        <label for="selectType2" class="col-sm-2 col-form-label">[% text:appeals_copy_message %]:</label>
                        <div class="col-sm-10">
                            <select id="selectType2" class="form-select form-select-solid text-capitalize" name="type"></select>
                        </div>
                    </div>

                    
<div class="api-section2 global-payment-fields" id="section2-paynow">
<div class="form-group row mb-6"><label class="col-sm-2 col-form-label" for="paynow2_storeID">Store ID</label><div class="col-sm-10"><input class="form-control" type="text" name="storeID" id="paynow2_storeID" autocomplete="new-password" value="[% server:payment_paynow_storeID %]" required></div></div>
<div class="form-group row mb-6"><label class="col-sm-2 col-form-label" for="paynow2_paynowApiKey">API Key</label><div class="col-sm-10"><input class="form-control" type="password" name="paynowApiKey" id="paynow2_paynowApiKey" autocomplete="new-password" value="" placeholder="••••••••"></div></div>
<div class="form-group row mb-6"><label class="col-sm-2 col-form-label" for="paynow2_paynowWebhookSecret">Webhook Secret</label><div class="col-sm-10"><input class="form-control" type="password" name="paynowWebhookSecret" id="paynow2_paynowWebhookSecret" autocomplete="new-password" value="" placeholder="••••••••"></div></div>
</div>
<div class="api-section2 global-payment-fields" id="section2-creem">
<div class="form-group row mb-6"><label for="merchant_edit_creem_apiKey" class="col-sm-2 col-form-label">[% _("API Key:") %]</label><div class="col-sm-10"><input type="password" id="merchant_edit_creem_apiKey" class="form-control" name="apiKey" value="[% server:payment_creem_apiKey %]" autocomplete="off" placeholder="[% _("API Key") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_edit_creem_productID" class="col-sm-2 col-form-label">[% _("Product ID:") %]</label><div class="col-sm-10"><input type="text" id="merchant_edit_creem_productID" class="form-control" name="productID" value="[% server:payment_creem_productID %]" autocomplete="off" placeholder="[% _("Product ID") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_edit_creem_webhookSecret" class="col-sm-2 col-form-label">[% _("Webhook Secret:") %]</label><div class="col-sm-10"><input type="password" id="merchant_edit_creem_webhookSecret" class="form-control" name="webhookSecret" value="[% server:payment_creem_webhookSecret %]" autocomplete="off" placeholder="[% _("Webhook Secret") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_edit_creem_testMode" class="col-sm-2 col-form-label">[% _("Environment:") %]</label><div class="col-sm-10"><select id="merchant_edit_creem_testMode" class="form-select form-select-solid" name="testMode" required><option value="1" [% server:payment_creem_testMode_1 %]>[% _("Test / Sandbox") %]</option><option value="0" [% server:payment_creem_testMode_0 %]>[% _("Live") %]</option></select></div></div>
</div>

<div class="api-section2 global-payment-fields" id="section2-paddle">
<div class="form-group row mb-6"><label for="merchant_edit_paddle_apiKey" class="col-sm-2 col-form-label">[% _("API Key:") %]</label><div class="col-sm-10"><input type="password" id="merchant_edit_paddle_apiKey" class="form-control" name="apiKey" value="[% server:payment_paddle_apiKey %]" autocomplete="off" placeholder="[% _("API Key") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_edit_paddle_productID" class="col-sm-2 col-form-label">[% _("Product ID:") %]</label><div class="col-sm-10"><input type="text" id="merchant_edit_paddle_productID" class="form-control" name="productID" value="[% server:payment_paddle_productID %]" autocomplete="off" placeholder="[% _("Product ID") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_edit_paddle_webhookSecret" class="col-sm-2 col-form-label">[% _("Webhook Secret:") %]</label><div class="col-sm-10"><input type="password" id="merchant_edit_paddle_webhookSecret" class="form-control" name="webhookSecret" value="[% server:payment_paddle_webhookSecret %]" autocomplete="off" placeholder="[% _("Webhook Secret") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_edit_paddle_clientToken" class="col-sm-2 col-form-label">[% _("Client-side Token:") %]</label><div class="col-sm-10"><input type="text" id="merchant_edit_paddle_clientToken" class="form-control" name="clientToken" value="[% server:payment_paddle_clientToken %]" autocomplete="off" placeholder="[% _("Client-side Token") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_edit_paddle_testMode" class="col-sm-2 col-form-label">[% _("Environment:") %]</label><div class="col-sm-10"><select id="merchant_edit_paddle_testMode" class="form-select form-select-solid" name="testMode" required><option value="1" [% server:payment_paddle_testMode_1 %]>[% _("Test / Sandbox") %]</option><option value="0" [% server:payment_paddle_testMode_0 %]>[% _("Live") %]</option></select></div></div>
</div>
<div class="api-section2 global-payment-fields" id="section2-mercadopago">
                        <div class="form-group row mb-6">
                            <label for="global_edit_mercadopago_accessToken" class="col-sm-2 col-form-label">[% _("Access Token:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_mercadopago_accessToken" class="form-control" name="accessToken" value="[% server:payment_mercadopago_accessToken %]" placeholder="[% _("Access Token") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_edit_mercadopago_country" class="col-sm-2 col-form-label">[% _("Country:") %]</label>
                            <div class="col-sm-10">
                                <select id="global_edit_mercadopago_country" class="form-select form-select-solid" name="country" required>
                                    <option value="" [% server:payment_mercadopago_country_empty %]>[% _("Select country") %]</option>
                                    <option value="AR" [% server:payment_mercadopago_country_AR %]>[% _("Argentina (ARS)") %]</option>
                                    <option value="BR" [% server:payment_mercadopago_country_BR %]>[% _("Brazil (BRL)") %]</option>
                                    <option value="CL" [% server:payment_mercadopago_country_CL %]>[% _("Chile (CLP)") %]</option>
                                    <option value="CO" [% server:payment_mercadopago_country_CO %]>[% _("Colombia (COP)") %]</option>
                                    <option value="MX" [% server:payment_mercadopago_country_MX %]>[% _("Mexico (MXN)") %]</option>
                                    <option value="PE" [% server:payment_mercadopago_country_PE %]>[% _("Peru (PEN)") %]</option>
                                    <option value="UY" [% server:payment_mercadopago_country_UY %]>[% _("Uruguay (UYU)") %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_edit_mercadopago_webhookSecret" class="col-sm-2 col-form-label">[% _("Webhook Secret:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_mercadopago_webhookSecret" class="form-control" name="webhookSecret" value="[% server:payment_mercadopago_webhookSecret %]" placeholder="[% _("Webhook Secret") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="api-section2 global-payment-fields" id="section2-paymentwall">
                        <div class="form-group row mb-6">
                            <label for="global_edit_paymentwall_projectKey" class="col-sm-2 col-form-label">[% _("Project Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_paymentwall_projectKey" class="form-control" name="projectKey" value="[% server:payment_paymentwall_projectKey %]" placeholder="[% _("Project Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_edit_paymentwall_secretKey" class="col-sm-2 col-form-label">[% _("Secret Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_paymentwall_secretKey" class="form-control" name="secretKey" value="[% server:payment_paymentwall_secretKey %]" placeholder="[% _("Secret Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_edit_paymentwall_widgetID" class="col-sm-2 col-form-label">[% _("Widget ID:") %]</label>
                            <div class="col-sm-10">
                                <input type="text" id="global_edit_paymentwall_widgetID" class="form-control" name="widgetID" value="[% server:payment_paymentwall_widgetID %]" placeholder="[% _("Widget ID") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="text-muted small mb-6">[% _("Digital Goods API ? Pingback v2/v3 ? custom = OWN") %]</div>
                    </div>

                    <div class="api-section2 global-payment-fields" id="section2-cryptomus">
                        <div class="form-group row mb-6">
                            <label for="global_edit_cryptomus_merchantID" class="col-sm-2 col-form-label">[% _("Merchant UUID:") %]</label>
                            <div class="col-sm-10">
                                <input type="text" id="global_edit_cryptomus_merchantID" class="form-control" name="merchantID" value="[% server:payment_cryptomus_merchantID %]" placeholder="[% _("Merchant UUID") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_edit_cryptomus_paymentKey" class="col-sm-2 col-form-label">[% _("Payment API Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_cryptomus_paymentKey" class="form-control" name="paymentKey" value="[% server:payment_cryptomus_paymentKey %]" placeholder="[% _("Payment API Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="api-section2 global-payment-fields" id="section2-mollie">
                        <div class="form-group row mb-6">
                            <label for="global_edit_mollie_apiKey" class="col-sm-2 col-form-label">[% _("API Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_mollie_apiKey" class="form-control" name="apiKey" value="[% server:payment_mollie_apiKey %]" placeholder="[% _("API Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="api-section2 global-payment-fields" id="section2-payu">
                        <div class="form-group row mb-6">
                            <label for="global_edit_payu_merchantKey" class="col-sm-2 col-form-label">[% _("Merchant Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_payu_merchantKey" class="form-control" name="merchantKey" value="[% server:payment_payu_merchantKey %]" placeholder="[% _("Merchant Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_edit_payu_merchantSalt" class="col-sm-2 col-form-label">[% _("Merchant Salt (v1):") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_edit_payu_merchantSalt" class="form-control" name="merchantSalt" value="[% server:payment_payu_merchantSalt %]" placeholder="[% _("Merchant Salt (v1)") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_edit_payu_testMode" class="col-sm-2 col-form-label">[% _("Environment:") %]</label>
                            <div class="col-sm-10">
                                <select id="global_edit_payu_testMode" class="form-select form-select-solid" name="testMode" required>
                                    <option value="0" [% server:payment_payu_testMode_0 %]>[% _("Live") %]</option>
                                    <option value="1" [% server:payment_payu_testMode_1 %]>[% _("Test") %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-muted small mb-6">[% _("PayU India ? INR ? Hosted Checkout") %]</div>
                    </div>
<div class="api-section2" id="section2-paytr">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:store %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="paytrID" class="form-control" value="
                                    [% server:value_get_variables_primary %]
                                    " placeholder="[% text:store_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:pays_update_message_other %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="paytrAPIKey" class="form-control" value="
                                    [% server:value_get_variables_secondary %]
                                    " placeholder="[% text:pays_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:key %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="paytrAPISecretKey" class="form-control" value="
                                    [% server:value_get_variables_alternate %]
                                    " placeholder="[% text:key_enter %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-paytr_eft">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:store %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="paytrID_eft" class="form-control" value="
                                    [% server:value_get_variables_additional %]
                                    " placeholder="[% text:store_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:pays_update_message_other %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="paytrAPIKey_eft" class="form-control" value="
                                    [% server:value_get_variables_extended %]
                                    " placeholder="[% text:pays_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:key %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="paytrAPISecretKey_eft" class="form-control" value="
                                    [% server:value_get_variables_fallback %]
                                    " placeholder="[% text:key_enter %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-shopier">
                        <div class="form-group row mb-6">
                            <label for="inputShopierPAT2" class="col-sm-2 col-form-label">[% text:pays_update_message_fallback %]:</label>
                            <div class="col-sm-10">
                                <input
                                    type="password"
                                    id="inputShopierPAT2"
                                    name="shopierPAT"
                                    class="form-control"
                                    value="
                                    [% server:value_shopier_patvalue %]
                                    "
                                    placeholder="[% text:pays_update_pays_update_enter %]"
                                    autocomplete="new-password"
                                    spellcheck="false"
                                    >
                                <div class="form-text">
                                    [% text:pays_update_pays_update_message %]
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="inputShopierShopSlug2" class="col-sm-2 col-form-label">[% text:store_name %]:</label>
                            <div class="col-sm-10">
                                <input
                                    type="text"
                                    id="inputShopierShopSlug2"
                                    name="shopierShopSlug"
                                    class="form-control"
                                    value="
                                    [% server:value_shopier_shop_slug_value %]
                                    "
                                    placeholder="[% text:pays_update_pays_update_pays_update_message %]"
                                    autocomplete="off"
                                    spellcheck="false"
                                    >
                                <div class="form-text">
                                    [% text:payment_extended %]
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="api-section2" id="section2-shopinext">
                        <div class="form-group row mb-6">
                            <label for="inputShopinextClientID2" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input
                                    type="text"
                                    id="inputShopinextClientID2"
                                    name="shopinextClientID"
                                    class="form-control"
                                    value="
                                    [% server:value_shopinext_client_idvalue %]
                                    "
                                    placeholder="[% text:pays_update_pays_update_pays_update_enter %]"
                                    autocomplete="off"
                                    spellcheck="false"
                                    >
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputShopinextClientSecret2" class="col-sm-2 col-form-label">[% text:key_alternate %]:</label>
                            <div class="col-sm-10">
                                <input
                                    type="password"
                                    id="inputShopinextClientSecret2"
                                    name="shopinextClientSecret"
                                    class="form-control"
                                    value="
                                    [% server:value_shopinext_client_secret_value %]
                                    "
                                    placeholder="[% text:pays_update_pays_update_pays_update_pays_update_enter %]"
                                    autocomplete="new-password"
                                    spellcheck="false"
                                    >
                                <div class="form-text">
                                    [% text:account_api %]
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-paypal">
                        <div class="form-group row mb-6">
                            <label for="section2_paypal_environment" class="col-sm-2 col-form-label">[% _("Environment:") %]</label>
                            <div class="col-sm-10">
                                <select id="section2_paypal_environment" class="form-select form-select-solid" name="sandboxMode">
                                    <option value="true" [% server:paypal_environment_true %]>[% _("Sandbox (test)") %]</option>
                                    <option value="false" [% server:paypal_environment_false %]>[% _("Live (production)") %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayPal Client ID:") %]</label>
                            <div class="col-sm-10">
                                <input type="text" name="paypalClientID" class="form-control" value="
                                    [% server:value_get_variables_final %]
                                    " placeholder="[% text:id_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("PayPal") %] [% text:key %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="paypalSecret" class="form-control" value="
                                    [% server:value_get_variables_detail %]
                                    " placeholder="[% text:key_enter %]">
                            </div>
                        </div>
                    </div>


                    


                    <div class="api-section2" id="section2-paymes">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:general_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="publicKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:general_key_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secretKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_alternate %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-paymes_mobile">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:general_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="publicKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:general_key_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secretKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_alternate %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-paywant">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:api_key_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="apiKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:api_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secretKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_alternate %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-paywant_mobile">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:api_key_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="apiKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:api_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secretKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_alternate %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-iyzico">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:api_key_secondary %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="apiKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:api_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secretKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_alternate %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:url_secondary %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="baseURL" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:url_enter %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-stripe">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:api_key_secondary %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="apiKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:api_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secretKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_alternate %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:webhook_key %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="webhookKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:webhook_enter %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-coinbase">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secretKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_alternate %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:webhook_key %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="webhookKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:webhook_enter %]">
                            </div>
                        </div>
                    </div>



                    <div class="api-section2" id="section2-square"><div class="form-group row mb-6"><label for="section2_square_environment" class="col-sm-2 col-form-label">[% _("Environment:") %]</label><div class="col-sm-10"><select id="section2_square_environment" class="form-select form-select-solid" name="sandboxMode"><option value="sandbox" [% server:square_environment_sandbox %]>[% _("Sandbox (test)") %]</option><option value="production" [% server:square_environment_production %]>[% _("Live (production)") %]</option></select></div></div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:key_secondary %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="accessToken" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="locationID" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-freekassa">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:store_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="merchantID" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:store_enter_secondary %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secret1" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="secret2" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:api_key_secondary %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="apiKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:api_enter %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-tebex">
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("Tebex") %] [% text:user_name %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="tebexUserName" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:user_name_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% _("Tebex") %] [% text:key %]:</label>
                            <div class="col-sm-10">
                                <input type="text" name="tebexKey" class="form-control" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_variables %]
                                    " placeholder="[% text:key_enter_secondary %]">
                            </div>
                        </div>
                    </div>

                    <div class="api-section2" id="section2-manuel">
                        <div id="manual2-list" class="d-grid gap-3"></div>
                        <div class="d-flex justify-content-end mb-6">
                            <button type="button" class="btn btn-light-info btn-sm" id="manual2-add-btn">[% text:add %]</button>
                        </div>
                        <input type="hidden" name="manual_json" id="manual_json2" value="
                            [% server:value_manual_json_value %]
                            ">
                    </div>

                    <div class="form-check form-check-custom form-check-solid mb-6">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="emailRequiredNotice2"
                            name="emailRequiredNotice"
                            value="1"
                            [% server:value_email_required_notice_value %]
                            >
                        <label class="form-check-label text-white-50 fw-semibold" for="emailRequiredNotice2">
                            [% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]
                        </label>
                    </div>

                    <div class="form-check form-switch form-check-custom form-check-solid mb-3" id="reflectCommissionWrap2">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="reflectCommission2"
                            name="reflectCommission"
                            value="1"
                            [% server:value_commission_status_value %]
                            >
                        <label class="form-check-label text-white-50 fw-semibold" for="reflectCommission2">
                            [% text:payment_variant %]
                        </label>
                    </div>

                    <div class="row g-3 mb-6" id="commissionFields2" style="display:none;">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small" for="commissionPercent2">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %] (%)</label>
                            <div class="input-group">
                                <input
                                    type="number"
                                    class="form-control text-white border-0"
                                    id="commissionPercent2"
                                    name="commissionPercent"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    inputmode="decimal"
                                    value="
                                    [% server:value_commission_percent_value %]
                                    "
                                    >
                                <span class="input-group-text text-muted border-0">%</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small" for="commissionFixed2">[% text:operation_tertiary %]</label>
                            <div class="input-group">
                                <input
                                    type="number"
                                    class="form-control text-white border-0"
                                    id="commissionFixed2"
                                    name="commissionFixed"
                                    min="0"
                                    step="0.01"
                                    inputmode="decimal"
                                    value="
                                    [% server:value_commission_fixed_value %]
                                    "
                                    >
                                <span class="input-group-text text-muted border-0">
                                    [% server:value_get_settings %]
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-6 align-items-center" id="callback-row2" style="display:none;">
                        <label for="callbackUrl2" class="col-sm-2 col-form-label">[% _("Callback URL:") %]</label>
                        <div class="col-sm-10">
                            <div class="d-flex align-items-stretch gap-2">
                                <span id="callbackUrl2" class="form-control-plaintext card card-body py-3 flex-grow-1 text-break">&mdash;</span>
                                <button type="button" class="btn btn-icon btn-light-primary flex-shrink-0" data-copy-callback-target="#callbackUrl2" title="[% _("Callback URL'yi kopyala") %]" aria-label="[% _("Callback URL'yi kopyala") %]">
                                    <i data-feather="copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                </div>

                [% script "Scripts/Pays/pays_update.php" bundle="search" %]

                [% style "Styles/Pays/pays_update.php" %]

                [% script "Scripts/Pays/pays_update.php" bundle="data_table" %]

            <input type="hidden" value="
                [% server:request_id_primary %]
                " name="id">
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf %]
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-light-info payment-api-test-btn"><i data-feather="activity" class="me-1"></i> [% _("Bağlantıyı Test Et") %]</button>
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

[% server:end_if_pays_update %]
