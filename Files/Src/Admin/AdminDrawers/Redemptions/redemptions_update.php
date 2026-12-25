[% server:if_get_id %]

    [% script "Scripts/Redemptions/redemptions_update.php" bundle="drawer_runtime" %]

    [% server:prepare_redemptions %]
    <form id="redemptionsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_redemptions_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_redemptions_edit_button" data-zonely-drawer-close="#drawer_redemptions_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:redemptions_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_redemptions_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y" id="redemptionsCardBody">
                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:voucher_code %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-7">
                            <input type="text" id="giftCodeInput" class="form-control" name="code" placeholder="[% text:redemptions_update_message %]" value="
                                [% server:value_get_redemptions %]
                                ">
                        </div>
                        <div class="col-sm-3 text-end">
                            <button type="button" class="btn btn-secondary" onclick="generateCode()">[% text:currency_update_message %] [% text:create %]</button>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:fetch %]</label>
                        <div class="col-sm-10">
                            <select id="selectDurationStatusAdd" class="form-control" name="duration_status">
                                <option value="0"
                                    [% server:value_get_redemptions_primary %]
                                    >[% text:unlimited %]</option>
                                <option value="1"
                                    [% server:value_get_redemptions_secondary %]
                                    >[% text:timed %]</option>
                            </select>
                        </div>
                    </div>

                    <div id="durationBlock2" class="form-group row mb-6
                        [% server:value_get_redemptions_alternate %]
                        ">
                        <div class="col-sm-10 offset-sm-2">
                            <input class="form-control form-control-solid" placeholder="[% text:end_date_alternate %]" name="duration" id="zonely_datepicker_duration"
                                value="
                                [% server:value_get_redemptions_additional %]
                                ">
                        </div>
                    </div>

                    [% server:prepare_stored_json %]

                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:reward %] [% text:type_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select id="rewardTypeSelect" class="form-control" name="reward_type" required>
                                <option value="product"
                                    [% server:value_is_credit_reward %]
                                    >[% text:product %]</option>
                                <option value="credit"
                                    [% server:value_is_credit_reward_primary %]
                                    >[% text:credit %]</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6
                        [% server:value_is_credit_reward_secondary %]
                        " id="productRewardWrapper">
                        <label class="col-sm-2 col-form-label">[% text:products %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_stmt %]
                            <select
                                id="productSelect"
                                name="product_id"
                                class="form-select form-select-solid product-select"
                                data-control="select2"
                                data-placeholder="[% text:make_a_selection %]">
                                <option></option>

                                [% server:run_redemptions_update %]
                            </select>

                        </div>
                    </div>

                    <div class="form-group row mb-6
                        [% server:value_is_credit_reward_alternate %]
                        " id="creditRewardWrapper">
                        <label class="col-sm-2 col-form-label">[% text:credit %] [% text:amount_variant %]:</label>
                        <div class="col-sm-10">
                            <input type="number" min="1" step="1" name="credit" id="creditInput" class="form-control" placeholder="[% text:credit_as_enter %]" value="
                                [% server:value_credit_value %]
                                ">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:quantity %] [% text:type_alternate %]:</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="stock_type" id="stockTypeSelector">
                                <option value="unlimited"
                                    [% server:value_get_redemptions_extended %]
                                    >[% text:permanent %]</option>
                                <option value="limited"
                                    [% server:value_get_redemptions_fallback %]
                                    >[% text:limited %]</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6
                        [% server:value_get_redemptions_final %]
                        " id="stockCountWrapper">
                        <label class="col-sm-2 col-form-label">[% text:amount %]:</label>
                        <div class="col-sm-10">
                            <input type="number" name="stock" class="form-control" placeholder="[% text:as_enter %]" value="
                                [% server:value_get_redemptions_detail %]
                                ">
                        </div>
                    </div>

                    [% script "Scripts/Redemptions/redemptions_update.php" bundle="search" %]

                </div>

                [% script "Scripts/Redemptions/redemptions_update.php" bundle="search_primary" %]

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

    [% script "Scripts/Redemptions/redemptions_update.php" bundle="data_table" %]

[% server:end_if_redemptions_update %]
