[% server:if_get_id %]

    [% script "Scripts/Store/product_give.php" bundle="drawer_runtime" %]

    <form action="" id="couponsEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade ze-product-give-modal" tabindex="-1" id="coupons_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered ze-action-modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:product %] [% text:product_credits_give_message %]</h5>
                        <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:product %] [% text:user_additional %]:</label>
                            <div class="col-sm-9">
                                <div class="ze-modal-readonly-value">
                                        [% server:request_id %]
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:product %]:</label>
                            <div class="col-sm-9">
                                <select name="product_id"
                                    class="form-select form-select-solid product-select"
                                    data-control="select2" data-placeholder="[% text:make_a_selection %]">
                                    <option></option>

                                    [% server:prepare_stmt %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputQuantity" class="col-sm-3 col-form-label">[% text:amount %]:</label>
                            <div class="col-sm-9">
                                <input type="number" id="inputQuantity" class="form-control" name="quantity" min="1" max="100" value="1" placeholder="[% text:destination_alternate %]">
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

    [% script "Scripts/Store/product_give.php" bundle="form_submit" %]

[% server:end_if_product_give %]
