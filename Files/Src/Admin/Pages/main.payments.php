[% server:run_admin_main_payments %]

[% style "Styles/Pages/main.payments.php" %]

[% server:if_get_target_payment %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="card-title">[% text:latest_payment_records %]</h3>
                <div class="card-toolbar d-flex align-items-center justify-content-end gap-2 flex-wrap ze-record-toolbar">
                    <button class="btn btn-light-info" id="drawer_pays_add_button">[% text:payment_method %] [% text:add %]</button>
                    <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">[% text:selected_delete %] <span id="selectedCount"></span></button>
                    <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                    <div class="d-flex align-items-center position-relative my-1">
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sonodemeler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2 table-responsive">
                <table class="table table-row-bordered" id="sonodemeler">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:0px !important;"></th>
                            <th style="width:0px !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% text:avatar %]</th>
                            <th class="min-w-50px">[% text:account %]</th>
                            <th>[% text:title %]</th>
                            <th>[% text:api_type %]</th>
                            <th>[% text:publish_date %]</th>
                            <th class="min-w-100px">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle">
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                                    <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                    </div>
                </div>
            </div>
        </div>
        <form id="paysForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_pays_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_pays_add_button" data-zonely-drawer-close="#drawer_pays_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:payment_add %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_pays_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="inputTitle" class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTitle" class="form-control" name="title" placeholder="[% text:title_enter_secondary %]">
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="selectAPIID" class="col-sm-2 col-form-label">[% text:pays_update_message_tertiary %]:</label>
                            <div class="col-sm-10">
                                <select id="selectAPIID" data-payment-search="true" class="form-select form-select-solid" name="apiID">
                                    [% server:payment_provider_options %]
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-6" id="type-row">
                            <label for="selectType" class="col-sm-2 col-form-label">[% text:appeals_copy_message %]:</label>
                            <div class="col-sm-10">
                                <select id="selectType" class="form-select form-select-solid text-capitalize" name="type"></select>
                            </div>
                        </div>

                        
<div class="api-section global-payment-fields" id="section-paynow">
<div class="form-group row mb-6"><label class="col-sm-2 col-form-label" for="paynow_storeID">Store ID</label><div class="col-sm-10"><input class="form-control" type="text" name="storeID" id="paynow_storeID" autocomplete="new-password" value="" required></div></div>
<div class="form-group row mb-6"><label class="col-sm-2 col-form-label" for="paynow_paynowApiKey">API Key</label><div class="col-sm-10"><input class="form-control" type="password" name="paynowApiKey" id="paynow_paynowApiKey" autocomplete="new-password" value="" required></div></div>
<div class="form-group row mb-6"><label class="col-sm-2 col-form-label" for="paynow_paynowWebhookSecret">Webhook Secret</label><div class="col-sm-10"><input class="form-control" type="password" name="paynowWebhookSecret" id="paynow_paynowWebhookSecret" autocomplete="new-password" value="" required></div></div>
</div>
<div class="api-section global-payment-fields" id="section-creem">
<div class="form-group row mb-6"><label for="merchant_creem_apiKey" class="col-sm-2 col-form-label">[% _("API Key:") %]</label><div class="col-sm-10"><input type="password" id="merchant_creem_apiKey" class="form-control" name="apiKey" value="" autocomplete="off" placeholder="[% _("API Key") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_creem_productID" class="col-sm-2 col-form-label">[% _("Product ID:") %]</label><div class="col-sm-10"><input type="text" id="merchant_creem_productID" class="form-control" name="productID" value="" autocomplete="off" placeholder="[% _("Product ID") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_creem_webhookSecret" class="col-sm-2 col-form-label">[% _("Webhook Secret:") %]</label><div class="col-sm-10"><input type="password" id="merchant_creem_webhookSecret" class="form-control" name="webhookSecret" value="" autocomplete="off" placeholder="[% _("Webhook Secret") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_creem_testMode" class="col-sm-2 col-form-label">[% _("Environment:") %]</label><div class="col-sm-10"><select id="merchant_creem_testMode" class="form-select form-select-solid" name="testMode" required><option value="1" selected>[% _("Test / Sandbox") %]</option><option value="0" >[% _("Live") %]</option></select></div></div>
</div>

<div class="api-section global-payment-fields" id="section-paddle">
<div class="form-group row mb-6"><label for="merchant_paddle_apiKey" class="col-sm-2 col-form-label">[% _("API Key:") %]</label><div class="col-sm-10"><input type="password" id="merchant_paddle_apiKey" class="form-control" name="apiKey" value="" autocomplete="off" placeholder="[% _("API Key") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_paddle_productID" class="col-sm-2 col-form-label">[% _("Product ID:") %]</label><div class="col-sm-10"><input type="text" id="merchant_paddle_productID" class="form-control" name="productID" value="" autocomplete="off" placeholder="[% _("Product ID") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_paddle_webhookSecret" class="col-sm-2 col-form-label">[% _("Webhook Secret:") %]</label><div class="col-sm-10"><input type="password" id="merchant_paddle_webhookSecret" class="form-control" name="webhookSecret" value="" autocomplete="off" placeholder="[% _("Webhook Secret") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_paddle_clientToken" class="col-sm-2 col-form-label">[% _("Client-side Token:") %]</label><div class="col-sm-10"><input type="text" id="merchant_paddle_clientToken" class="form-control" name="clientToken" value="" autocomplete="off" placeholder="[% _("Client-side Token") %]" required></div></div>
<div class="form-group row mb-6"><label for="merchant_paddle_testMode" class="col-sm-2 col-form-label">[% _("Environment:") %]</label><div class="col-sm-10"><select id="merchant_paddle_testMode" class="form-select form-select-solid" name="testMode" required><option value="1" selected>[% _("Test / Sandbox") %]</option><option value="0" >[% _("Live") %]</option></select></div></div>
</div>
<div class="api-section global-payment-fields" id="section-mercadopago">
                        <div class="form-group row mb-6">
                            <label for="global_mercadopago_accessToken" class="col-sm-2 col-form-label">[% _("Access Token:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_mercadopago_accessToken" class="form-control" name="accessToken" value="" placeholder="[% _("Access Token") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_mercadopago_country" class="col-sm-2 col-form-label">[% _("Country:") %]</label>
                            <div class="col-sm-10">
                                <select id="global_mercadopago_country" class="form-select form-select-solid" name="country" required>
                                    <option value="" >[% _("Select country") %]</option>
                                    <option value="AR" >[% _("Argentina (ARS)") %]</option>
                                    <option value="BR" >[% _("Brazil (BRL)") %]</option>
                                    <option value="CL" >[% _("Chile (CLP)") %]</option>
                                    <option value="CO" >[% _("Colombia (COP)") %]</option>
                                    <option value="MX" >[% _("Mexico (MXN)") %]</option>
                                    <option value="PE" >[% _("Peru (PEN)") %]</option>
                                    <option value="UY" >[% _("Uruguay (UYU)") %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_mercadopago_webhookSecret" class="col-sm-2 col-form-label">[% _("Webhook Secret:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_mercadopago_webhookSecret" class="form-control" name="webhookSecret" value="" placeholder="[% _("Webhook Secret") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="api-section global-payment-fields" id="section-paymentwall">
                        <div class="form-group row mb-6">
                            <label for="global_paymentwall_projectKey" class="col-sm-2 col-form-label">[% _("Project Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_paymentwall_projectKey" class="form-control" name="projectKey" value="" placeholder="[% _("Project Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_paymentwall_secretKey" class="col-sm-2 col-form-label">[% _("Secret Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_paymentwall_secretKey" class="form-control" name="secretKey" value="" placeholder="[% _("Secret Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_paymentwall_widgetID" class="col-sm-2 col-form-label">[% _("Widget ID:") %]</label>
                            <div class="col-sm-10">
                                <input type="text" id="global_paymentwall_widgetID" class="form-control" name="widgetID" value="" placeholder="[% _("Widget ID") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="text-muted small mb-6">[% _("Digital Goods API ? Pingback v2/v3 ? custom = OWN") %]</div>
                    </div>

                    <div class="api-section global-payment-fields" id="section-cryptomus">
                        <div class="form-group row mb-6">
                            <label for="global_cryptomus_merchantID" class="col-sm-2 col-form-label">[% _("Merchant UUID:") %]</label>
                            <div class="col-sm-10">
                                <input type="text" id="global_cryptomus_merchantID" class="form-control" name="merchantID" value="" placeholder="[% _("Merchant UUID") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_cryptomus_paymentKey" class="col-sm-2 col-form-label">[% _("Payment API Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_cryptomus_paymentKey" class="form-control" name="paymentKey" value="" placeholder="[% _("Payment API Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="api-section global-payment-fields" id="section-mollie">
                        <div class="form-group row mb-6">
                            <label for="global_mollie_apiKey" class="col-sm-2 col-form-label">[% _("API Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_mollie_apiKey" class="form-control" name="apiKey" value="" placeholder="[% _("API Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                    </div>

                    <div class="api-section global-payment-fields" id="section-payu">
                        <div class="form-group row mb-6">
                            <label for="global_payu_merchantKey" class="col-sm-2 col-form-label">[% _("Merchant Key:") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_payu_merchantKey" class="form-control" name="merchantKey" value="" placeholder="[% _("Merchant Key") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_payu_merchantSalt" class="col-sm-2 col-form-label">[% _("Merchant Salt (v1):") %]</label>
                            <div class="col-sm-10">
                                <input type="password" id="global_payu_merchantSalt" class="form-control" name="merchantSalt" value="" placeholder="[% _("Merchant Salt (v1)") %]" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="global_payu_testMode" class="col-sm-2 col-form-label">[% _("Environment:") %]</label>
                            <div class="col-sm-10">
                                <select id="global_payu_testMode" class="form-select form-select-solid" name="testMode" required>
                                    <option value="0" >[% _("Live") %]</option>
                                    <option value="1" >[% _("Test") %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-muted small mb-6">[% _("PayU India ? INR ? Hosted Checkout") %]</div>
                    </div>
<div id="api-sections">

                            <div class="api-section" id="section-manuel">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h5 class="mb-1">[% text:manually_tertiary %]</h5>
                                    </div>
                                    <button type="button" class="btn btn-light-info btn-sm" id="manual-add-button">[% text:add %]</button>
                                </div>

                                <div id="manual-list" class="d-grid gap-3"></div>
                                <input type="hidden" name="manual_json" id="manual_json" value="">
                            </div>

                            <div class="api-section" id="section-paytr">
                                <div class="form-group row mb-6">
                                    <label for="paytrCardMerchantId" class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:store %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="paytrCardMerchantId" class="form-control" name="paytrID" placeholder="[% text:store_enter %]">
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="paytrCardApiKey" class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:pays_update_message_other %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="paytrCardApiKey" class="form-control" name="paytrAPIKey" placeholder="[% text:pays_update_enter %]">
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="paytrCardSecretKey" class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:key %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="paytrCardSecretKey" class="form-control" name="paytrAPISecretKey" placeholder="[% text:key_enter %]">
                                    </div>
                                </div>
                            </div>
                            <div class="api-section" id="section-paytr_eft">
                                <div class="form-group row mb-6">
                                    <label for="paytrEftMerchantId" class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:store %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="paytrEftMerchantId" class="form-control" name="paytrID_eft" placeholder="[% text:store_enter %]">
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="paytrEftApiKey" class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:pays_update_message_other %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="paytrEftApiKey" class="form-control" name="paytrAPIKey_eft" placeholder="[% text:pays_update_enter %]">
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="paytrEftSecretKey" class="col-sm-2 col-form-label">[% _("PayTR") %] [% text:key %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="paytrEftSecretKey" class="form-control" name="paytrAPISecretKey_eft" placeholder="[% text:key_enter %]">
                                    </div>
                                </div>
                            </div>
                            <div class="api-section" id="section-shopier">
                                <div class="form-group row mb-6">
                                    <label for="inputShopierPAT" class="col-sm-2 col-form-label">[% text:pays_update_message_fallback %]:</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="password"
                                            id="inputShopierPAT"
                                            class="form-control"
                                            name="shopierPAT"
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
                                    <label for="inputShopierShopSlug" class="col-sm-2 col-form-label">[% text:store_name %]:</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="text"
                                            id="inputShopierShopSlug"
                                            class="form-control"
                                            name="shopierShopSlug"
                                            placeholder="[% text:pays_update_pays_update_pays_update_message %]"
                                            autocomplete="off"
                                            spellcheck="false"
                                            >
                                        <div class="form-text">
                                            [% text:user_payment_product %]
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="api-section" id="section-shopinext">
                                <div class="form-group row mb-6">
                                    <label for="inputShopinextClientID" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="text"
                                            id="inputShopinextClientID"
                                            class="form-control"
                                            name="shopinextClientID"
                                            placeholder="[% text:pays_update_pays_update_pays_update_enter %]"
                                            autocomplete="off"
                                            spellcheck="false"
                                            >
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="inputShopinextClientSecret" class="col-sm-2 col-form-label">[% text:key_alternate %]:</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="password"
                                            id="inputShopinextClientSecret"
                                            class="form-control"
                                            name="shopinextClientSecret"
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

                            <div class="api-section" id="section-paypal">
                        <div class="form-group row mb-6">
                            <label for="section_paypal_environment" class="col-sm-2 col-form-label">[% _("Environment:") %]</label>
                            <div class="col-sm-10">
                                <select id="section_paypal_environment" class="form-select form-select-solid" name="sandboxMode">
                                    <option value="true" selected>[% _("Sandbox (test)") %]</option>
                                    <option value="false">[% _("Live (production)") %]</option>
                                </select>
                            </div>
                        </div>
                                <div class="form-group row mb-6">
                                    <label for="paypalClientId" class="col-sm-2 col-form-label">[% _("PayPal Client ID:") %]</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="paypalClientId" class="form-control" name="paypalClientID" placeholder="[% text:id_enter %]">
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="inputPaypalSecret" class="col-sm-2 col-form-label">[% _("PayPal") %] [% text:key %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaypalSecret" class="form-control" name="paypalSecret" placeholder="[% text:key_enter %]">
                                    </div>
                                </div>
                            </div>


                            


                            <div class="api-section" id="section-paymes">
                                <div class="form-group row mb-6">
                                    <label for="inputPaymesPublicKey" class="col-sm-2 col-form-label">[% text:general_alternate %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaymesPublicKey" class="form-control" name="publicKey" placeholder="[% text:general_key_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputPaymesSecretKey" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaymesSecretKey" class="form-control" name="secretKey" placeholder="[% text:key_enter_alternate %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-paymes_mobile">
                                <div class="form-group row mb-6">
                                    <label for="inputPaymesMobilePublicKey" class="col-sm-2 col-form-label">[% text:general_alternate %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaymesMobilePublicKey" class="form-control" name="publicKey" placeholder="[% text:general_key_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputPaymesMobileSecretKey" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaymesMobileSecretKey" class="form-control" name="secretKey" placeholder="[% text:key_enter_alternate %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-paywant">
                                <div class="form-group row mb-6">
                                    <label for="inputPaywantApiKey" class="col-sm-2 col-form-label">[% text:api_key_alternate %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaywantApiKey" class="form-control" name="apiKey" placeholder="[% text:api_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputPaywantSecretKey" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaywantSecretKey" class="form-control" name="secretKey" placeholder="[% text:key_enter_alternate %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-paywant_mobile">
                                <div class="form-group row mb-6">
                                    <label for="inputPaywantMobileApiKey" class="col-sm-2 col-form-label">[% text:api_key_alternate %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaywantMobileApiKey" class="form-control" name="apiKey" placeholder="[% text:api_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputPaywantMobileSecretKey" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputPaywantMobileSecretKey" class="form-control" name="secretKey" placeholder="[% text:key_enter_alternate %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-iyzico">
                                <div class="form-group row mb-6">
                                    <label for="inputIyzicoApiKey" class="col-sm-2 col-form-label">[% text:api_key_secondary %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputIyzicoApiKey" class="form-control" name="apiKey" placeholder="[% text:api_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputIyzicoSecretKey" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputIyzicoSecretKey" class="form-control" name="secretKey" placeholder="[% text:key_enter_alternate %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputIyzicoBaseURL" class="col-sm-2 col-form-label">[% text:url_secondary %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputIyzicoBaseURL" class="form-control" name="baseURL" placeholder="[% text:url_enter %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-stripe">
                                <div class="form-group row mb-6">
                                    <label for="inputStripeApiKey" class="col-sm-2 col-form-label">[% text:api_key_secondary %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputStripeApiKey" class="form-control" name="apiKey" placeholder="[% text:api_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputStripeSecretKey" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputStripeSecretKey" class="form-control" name="secretKey" placeholder="[% text:key_enter_alternate %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputStripeWebhookKey" class="col-sm-2 col-form-label">[% text:webhook_key %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputStripeWebhookKey" class="form-control" name="webhookKey" placeholder="[% text:webhook_enter %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-coinbase">
                                <div class="form-group row mb-6">
                                    <label for="inputCoinbaseSecretKey" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputCoinbaseSecretKey" class="form-control" name="secretKey" placeholder="[% text:key_enter_alternate %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputCoinbaseWebhookKey" class="col-sm-2 col-form-label">[% text:webhook_key %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputCoinbaseWebhookKey" class="form-control" name="webhookKey" placeholder="[% text:webhook_enter %]">
                                    </div>
                                </div>
                            </div>



                            <div class="api-section" id="section-square"><div class="form-group row mb-6"><label for="section_square_environment" class="col-sm-2 col-form-label">[% _("Environment:") %]</label><div class="col-sm-10"><select id="section_square_environment" class="form-select form-select-solid" name="sandboxMode"><option value="sandbox" selected>[% _("Sandbox (test)") %]</option><option value="production">[% _("Live (production)") %]</option></select></div></div>
                                <div class="form-group row mb-6">
                                    <label for="inputSquareAccessToken" class="col-sm-2 col-form-label">[% text:key_secondary %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputSquareAccessToken" class="form-control" name="accessToken" placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputSquareLocationID" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputSquareLocationID" class="form-control" name="locationID" placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-freekassa">
                                <div class="form-group row mb-6">
                                    <label for="inputFreekassaMerchantID" class="col-sm-2 col-form-label">[% text:store_alternate %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputFreekassaMerchantID" class="form-control" name="merchantID" placeholder="[% text:store_enter_secondary %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputFreekassaSecret1" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputFreekassaSecret1" class="form-control" name="secret1" placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputFreekassaSecret2" class="col-sm-2 col-form-label">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputFreekassaSecret2" class="form-control" name="secret2" placeholder="[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputFreekassaApiKey" class="col-sm-2 col-form-label">[% text:api_key_secondary %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="inputFreekassaApiKey" class="form-control" name="apiKey" placeholder="[% text:api_enter %]">
                                    </div>
                                </div>
                            </div>

                            <div class="api-section" id="section-tebex">
                                <div class="form-group row mb-6">
                                    <label for="tebexUserName" class="col-sm-2 col-form-label">[% _("Tebex") %] [% text:user_name %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="tebexUserName" class="form-control" name="tebexUserName" placeholder="[% text:user_name_enter %]">
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="tebexKey" class="col-sm-2 col-form-label">[% _("Tebex") %] [% text:key %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text" id="tebexKey" class="form-control" name="tebexKey" placeholder="[% text:key_enter_secondary %]">
                                    </div>
                                </div>
                            </div>

                            <div class="form-check form-check-custom form-check-solid mb-6">
                                <input class="form-check-input" type="checkbox" id="emailRequiredNotice" name="emailRequiredNotice" value="1">
                                <label class="form-check-label text-white-50 fw-semibold" for="emailRequiredNotice">
                                    [% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %]
                                </label>
                            </div>

                            <div class="form-check form-switch form-check-custom form-check-solid mb-3" id="reflectCommissionWrap">
                                <input class="form-check-input" type="checkbox" id="reflectCommission" name="reflectCommission" value="1">
                                <label class="form-check-label text-white-50 fw-semibold" for="reflectCommission">
                                    [% text:payment_variant %]
                                </label>
                            </div>

                            <div class="row g-3 mb-6" id="commissionFields" style="display: none;">
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small" for="commissionPercent">[% text:pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_pays_update_message %] (%)</label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control text-white border-0"
                                            id="commissionPercent"
                                            name="commissionPercent"
                                            min="0"
                                            max="100"
                                            step="0.01"
                                            inputmode="decimal"
                                            value="0"
                                            >
                                        <span class="input-group-text text-muted border-0">%</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small" for="commissionFixed">[% text:operation_tertiary %]</label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control text-white border-0"
                                            id="commissionFixed"
                                            name="commissionFixed"
                                            min="0"
                                            step="0.01"
                                            inputmode="decimal"
                                            value="0"
                                            >
                                        <span class="input-group-text text-muted border-0">
                                            [% server:value_get_settings %]
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-6 align-items-center" id="callback-row">
                                <label for="callbackUrl" class="col-sm-2 col-form-label">[% _("Callback URL:") %]</label>
                                <div class="col-sm-10">
                                    <div class="d-flex align-items-stretch gap-2">
                                        <span id="callbackUrl" class="form-control-plaintext card card-body py-3 flex-grow-1 text-break">&mdash;</span>
                                        <button type="button" class="btn btn-icon btn-light-primary flex-shrink-0" data-copy-callback-target="#callbackUrl" title="[% _("Callback URL'yi kopyala") %]" aria-label="[% _("Callback URL'yi kopyala") %]">
                                            <i data-feather="copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        [% script "Scripts/Pages/main.payments.php" bundle="search" %]

                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-light-info payment-api-test-btn"><i data-feather="activity" class="me-1"></i> [% _("Bağlantıyı Test Et") %]</button>
                            <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        [% script "Scripts/Pages/main.payments.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:end_if_admin_main_payments %]
[% server:else_admin_main_payments %]

    [% server:run_admin_main_payments_primary %]
[% server:end_if_admin_main_payments_primary %]
