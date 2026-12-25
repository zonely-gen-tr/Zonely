[% server:if_get_id %]

    [% script "Scripts/Currency/currency_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="currenciesEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_currencies_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_currencies_edit_button" data-zonely-drawer-close="#drawer_currencies_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:currency_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_currencies_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">

                    <div class="row mb-6">
                        <div class="col-md-6">
                            <label class="form-label">[% text:currency_update_message %]</label>
                            <input type="text" class="form-control" name="code" value="
                                [% server:value_get_notifications %]
                                " required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:currency_update_message_alternate %]</label>
                            <input type="text" class="form-control" name="symbol" value="
                                [% server:value_get_notifications_primary %]
                                " required>
                        </div>
                    </div>

                    <div class="row mb-6">
                        <div class="col-md-6">
                            <label class="form-label">[% _("Label") %]</label>
                            <input type="text" class="form-control" name="label" value="
                                [% server:value_get_notifications_secondary %]
                                " required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% _("Prefix") %]</label>
                            <input type="text" class="form-control" name="prefix" value="
                                [% server:value_get_notifications_alternate %]
                                ">
                        </div>
                    </div>

                    <div class="row mb-6">
                        <div class="col-md-6">
                            <label class="form-label">[% _("Suffix") %]</label>
                            <input type="text" class="form-control" name="suffix" value="
                                [% server:value_get_notifications_additional %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:crates_update_message_variant %]</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="rate" inputmode="decimal" value="
                                    [% server:value_get_notifications_extended %]
                                    " required>
                                <button type="button" class="btn btn-light" data-currency-rate-source="[% server:exchange_rate_source %]">
                                    [% _("Kuru getir") %]
                                </button>
                            </div>
                            <div class="form-text" data-currency-rate-status role="status"></div>
                        </div>
                    </div>

                    <div class="form-check form-switch form-check-custom form-check-solid mb-6">
                        <input class="form-check-input" type="checkbox" name="auto_update" value="1" id="autoUpdateSwitch"
                            [% server:value_get_notifications_fallback %]
                            >
                        <label class="form-check-label" for="autoUpdateSwitch">
                            [% text:update_additional %]
                        </label>
                    </div>
                </div>
                <p class="form-text px-5">[% _("Otomatik kur mağazadaki fiyat gösteriminde kullanılır. Kaydettiğiniz kur ödeme işlemlerinde geçerlidir.") %]</p>
                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Currency/currency_update.php" bundle="data_table" %]

[% server:end_if_currency_update %]
