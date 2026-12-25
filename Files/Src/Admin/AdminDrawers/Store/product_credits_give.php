[% server:if_get_id %]

    [% script "Scripts/Store/product_credits_give.php" bundle="drawer_runtime" %]

    <form action="" id="couponsEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade ze-credit-give-modal" tabindex="-1" id="coupons_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            [% server:value_get_settings %]
                            [% text:product_credits_give_message %]</h5>
                        <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ze-modal-close ms-auto" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">
                                [% server:value_get_settings_primary %]
                                [% text:user_additional %]:</label>
                            <div class="col-sm-9">
                                <div class="mt-4">
                                    <h3 class="fw-bolder text-dark fs-2 pb-4">
                                        [% server:request_id %]
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputPrice" class="col-sm-2 col-form-label">[% text:destination %] [% text:amount %]:</label>
                            <div class="col-sm-10">
                                <div class="input-group">
                                    <input type="number" id="inputPrice" class="form-control" name="price" placeholder="[% text:amount_sent_to_user %]
                                        [% server:value_get_settings_secondary %]
                                        [% text:enter_amount_lowercase %]">
                                    <div class="input-group-text">
                                        <span class="fa fa-try"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="selectAPIID" class="col-sm-2 col-form-label">[% text:payment_gateway %]:</label>
                            <div class="col-sm-10">
                                <select id="selectAPIID" class="form-control" name="api" data-toggle="select" data-minimum-results-for-search="-1">

                                    [% server:prepare_payment_settings %]

                                    [% server:if_payment_settings_row_count_0 %]

                                        [% server:loop_foreach_payment_settings_as_get_payment_settings %]
                                            <option value="
                                                [% server:value_get_payment_settings %]
                                                ">
                                                [% server:value_get_payment_settings_primary %]
                                            </option>

                                        [% server:end_loop_product_credits_give %]

                                    [% server:end_if_product_credits_give %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="selectType" class="col-sm-2 col-form-label">[% text:payment_method %]:</label>
                            <div class="col-sm-10">
                                <select id="selectType" class="form-control" name="type" data-toggle="select" data-minimum-results-for-search="-1">
                                    <option value="2">[% text:credit_card %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:earnings %]:</label>
                            <div class="col-sm-10">
                                <div class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="1" id="gainStatus" name="gain_status">
                                    <label class="form-check-label" for="gainStatus">[% text:earnings_as %]</label>
                                </div>
                            </div>
                        </div>

                    </div>
                    <input type="hidden" value="
                        [% server:request_id_primary %]
                        " name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:value_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:give %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Store/product_credits_give.php" bundle="form_submit" %]

[% server:end_if_product_credits_give_primary %]
