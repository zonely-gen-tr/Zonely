[% server:prepare_csrf %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:store_additional %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <button type="button" class="btn btn-sm btn-light-primary flex-shrink-0" data-bs-toggle="modal" data-bs-target="#p2Connectlicense" aria-haspopup="dialog">Ürün lisansları</button>
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="zonely_datatable_search_zonelys" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
            <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
                <thead class="d-none">
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th class="min-w-100px">&nbsp;</th>
                        <th class="d-flex justefy-content-end">&nbsp;</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600">
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:admin_main_shopsettings_message %]:
                        </td>
                        <td class="align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="directPurchaseStatus"
                                    name="directPurchaseStatus"
                                    value="1"
                                    aria-controls="guestDirectPurchaseRow"
                                    onchange="document.getElementById('guestDirectPurchaseRow').hidden = !this.checked"
                                    [% server:value_get_settings %]
                                    >
                            </label>
                        </td>
                    </tr>
                    <tr id="guestDirectPurchaseRow" [% server:guest_direct_purchase_hidden %]>
                        <td class="align-middle col-3">
                            <label for="guestDirectPurchaseStatus">[% _("Şifresiz giriş") %]</label>
                        </td>
                        <td class="align-middle">
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="guestDirectPurchaseStatus" name="guestDirectPurchaseStatus"
                                    value="1" aria-describedby="guestDirectPurchaseHelp" [% server:guest_direct_purchase_checked %]>
                            </div>
                            <small class="d-block text-muted mt-2" id="guestDirectPurchaseHelp">[% _("Kullanıcı adıyla sepete ve doğrudan ödemeye devam edilir. Mağazanın etkin ve şifresiz ödemeyi destekleyen yöntemleri gösterilir. Bakiye ve sipariş geçmişi için hesap girişi gerekir.") %]</small>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:credit_item_name %]:
                        </td>
                        <td class="align-middle">
                            <input type="text" class="form-control form-control-solid" name="cashName" placeholder="[% text:credit_other %]" value="
                                [% server:value_get_settings_primary %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:bonus_credit %]:
                        </td>
                        <td class=" align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="shopCreditBonusEnabled" name="creditbonus" onclick="togglecreditbonusOptions()" value="1"
                                    [% server:value_get_settings_secondary %]
                                    />

                            </label>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start" id="creditbonusOptions" style="
                        [% server:value_get_settings_alternate %]
                        ">
                        <td class="align-middle col-3">
                            [% text:bonus_credit_alternate %] (%):
                        </td>
                        <td class="align-middle">
                            <input type="number" id="shopCreditBonusAmount" class="form-control form-control-solid" name="creditbonusNumber" placeholder="[% text:as_credit_enter %]" value="
                                [% server:value_get_settings_additional %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:minimum_payment_amount %]:
                        </td>
                        <td class=" align-middle">
                            <input type="number" id="inputMinPay" class="form-control form-control-solid" name="minPay" placeholder="[% text:credit_upload_accept_delivered_minimum_payment_enter %]" value="
                                [% server:value_get_settings_extended %]
                                " min="1" max="99999">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:payment_amount_alternate %]:
                        </td>
                        <td class=" align-middle">
                            <input type="number" id="inputMaxPay" class="form-control form-control-solid" name="maxPay" placeholder="[% text:credit_upload_accept_delivered_payment_enter %]" value="
                                [% server:value_get_settings_fallback %]
                                " min="1" max="99999">
                        </td>
                    </tr>

                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:tax %]:
                        </td>
                        <td class=" align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="commissionStatus" id="checktt9991" onclick="toggleCommissionOptions()" value="1"
                                    [% server:value_get_settings_final %]
                                    />
                            </label>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start" id="commissionOptions" style="
                        [% server:value_get_settings_detail %]
                        ">
                        <td class="align-middle col-3">
                            [% text:tax_alternate %] (%):
                        </td>
                        <td class="align-middle">
                            <input type="number" id="commission" class="form-control form-control-solid" name="commission" placeholder="[% text:admin_main_shopsettings_payment %]" value="
                                [% server:value_get_settings_summary %]
                                " min="0" max="99999">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:cashback %]:
                        </td>
                        <td class=" align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="cashbackStatus" id="checktt9992" onclick="toggleCashbackOptions()" value="1"
                                    [% server:value_get_settings_current %]
                                    />
                            </label>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start" id="cashbackOptions" style="
                        [% server:value_get_settings_next %]
                        ">
                        <td class="align-middle col-3">
                            [% text:cashback_tertiary %] (%):
                        </td>
                        <td class="align-middle">
                            <input type="number" id="cashback" class="form-control form-control-solid" name="cashback" placeholder="[% text:credit_fallback %]" value="
                                [% server:value_get_settings_previous %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:products_extended %]:
                        </td>
                        <td class=" align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="shopPopularProducts" name="popularProducts" value="1"
                                    [% server:extended_extended_extended_additional_value_get_settings %]
                                    />
                            </label>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:admin_main_shopsettings_product %]:
                        </td>
                        <td class=" align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="shopFiltersEnabled" name="filters" value="1"
                                    [% server:extended_extended_extended_extended_additional_value_get_settings %]
                                    />
                            </label>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:price_other %]:
                        </td>
                        <td class=" align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="shopDecimalPrices" name="virgulluFiyat" value="1"
                                    [% server:extended_extended_extended_extended_extended_additional_value_get_settings %]
                                    />
                            </label>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            <label for="hideCurrencySymbol">[% _("Para birimi sembolünü gizle") %]</label>
                        </td>
                        <td class="align-middle">
                            <input type="hidden" name="hideCurrencySymbol" value="0">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="hideCurrencySymbol" name="hideCurrencySymbol" value="1" [% server:checked_hideCurrencySymbol %]>
                            </label>
                        </td>
                    </tr>
                    <tr id="billingInformationRow" class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            <label for="billingInformationStatus">[% _("Fatura bilgilerini iste") %]</label>
                        </td>
                        <td class="align-middle">
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="billingInformationStatus"
                                    name="billingInformationStatus" value="1" aria-describedby="billingInformationHelp"
                                    [% server:billing_information_checked %]>
                            </div>
                            <small class="d-block text-muted mt-2" id="billingInformationHelp">[% _("Sipariş ve kredi ödemelerinde ad, soyad, telefon ve fatura adresi istenir. Üyeler bilgilerini profilden düzenleyebilir.") %]</small>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:purchase_email_send %]:
                        </td>
                        <td class=" align-middle">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="shopMailSend" name="shopMailSend" value="1"
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                    />
                            </label>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start" id="selectLicenseStatus" style="
                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                        ">
                        <td class="align-middle col-3">
                            [% text:duration_other %] <span class="fs-7"></span>:
                        </td>
                        <td class="pe-0 text-end align-middle col-9">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="checkttl35" name="aidatStatus" value="1"
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                    onchange="toggleOtherWindow(this)" />
                            </label>
                        </td>
                    </tr>

                    [% server:if_get_settings_license_status %]
                        <tr class="align-items-center justify-content-between text-start" id="aidatSuresi" style="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                            ">
                            <td class="align-middle col-3">
                                [% text:admin_main_shopsettings_message_tertiary %]:
                            </td>
                            <td class="align-middle">
                                <select class="form-select" data-control="select2" name="aidatSuresi" data-placeholder="[% text:giveaway_copy_message_secondary %]">
                                    <option></option>
                                    <option value="1"
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                        >[% text:weekly %]</option>
                                    <option value="2"
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                        >[% text:monthly %]</option>
                                    <option value="3"
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                        >[% text:hosting_update_message_other %]</option>
                                    <option value="4"
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                        >[% text:admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_message %]</option>
                                </select>
                            </td>
                        </tr>

                        <tr class="align-items-center justify-content-between text-start" id="aidatUcreti" style="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                            ">
                            <td class="align-middle col-3">
                                [% text:admin_main_shopsettings_message_additional %]:
                            </td>
                            <td class="align-middle">
                                <input type="number" id="inputMaxPays" class="form-control form-control-solid" name="payAidat" placeholder="[% text:credit_upload_accept_delivered_payment_enter_alternate %]" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                    " min="1" max="99999">
                            </td>
                        </tr>

                    [% server:end_if_admin_main_shopsettings %]
                </tbody>
            </table>
            [% server:value_csrf %]
            <div class="d-flex justify-content-end gap-4">
                <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings">[% text:save %]</button>
            </div>
        </form>
    </div>
</div>

[% script "Scripts/Pages/main.shopsettings.php" bundle="runtime" %]

[% script "Scripts/Pages/main.shopsettings.php" bundle="form_submit" %]

<div class="modal fade" id="p2Connectlicense" tabindex="-1" aria-labelledby="p2Titlelicense" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
    <div class="modal-header"><h3 class="modal-title" id="p2Titlelicense">Ürün lisansları</h3>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button></div>
    <div class="modal-body" data-service-panel="license">
      <div data-panel-body><div class="d-flex justify-content-center py-4" aria-hidden="true"><span class="spinner-border spinner-border-sm text-muted"></span></div></div>
      <div data-panel-status role="status" hidden></div>
    </div>
  </div></div>
</div>
