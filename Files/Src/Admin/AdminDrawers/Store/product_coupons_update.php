[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Store/product_coupons_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product_coupons %]
    <form action="" id="couponsEditForm" class="ze-coupon-form" method="post" enctype="multipart/form-data">
        <div id="drawer_coupons_edit" class="bg-white drawer drawer-end ze-coupon-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#drawer_coupons_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'100vw', 'md':'800px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <h5 class="modal-title">[% text:coupon_alternate %]u [% text:edit %]</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" id="drawer_coupons_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="inputName" class="col-sm-2 col-form-label">[% text:coupon_alternate %] [% text:name_placeholder %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:name_enter %]" value="
                                    [% server:value_product_coupon_name %]
                                    ">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration %]:</label>
                            <div class="col-sm-10">
                                <select id="selectDurationStatus_
                                    [% server:value_request_id %]
                                    " class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-duration-toggle="true">
                                    <option value="0"
                                        [% server:value_product_coupon_expiry_at %]
                                        >[% text:unlimited %]</option>
                                    <option value="1"
                                        [% server:value_product_coupon_expiry_at_primary %]
                                        >[% text:timed %]</option>
                                </select>
                            </div>
                        </div>
                        <div id="durationBlock_
                            [% server:value_request_id_primary %]
                            " class="form-group row mb-6" style="
                            [% server:value_product_coupon_expiry_at_secondary %]
                            ">
                            <div class="col-sm-10 offset-sm-2">
                                <div class="input-group">
                                    <input type="text" id="inputDuration_
                                        [% server:value_request_id_secondary %]
                                        " class="form-control" name="duration" placeholder="[% text:latest_alternate %]" data-toggle="flatpickr" data-expiry_at="true" value="
                                        [% server:value_product_coupon_expiry_at_tertiary %]
                                        ">
                                    <div class="input-group-text">
                                        <i data-feather="clock" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="selectPieceStatus" class="col-sm-2 col-form-label">[% text:quantity %]:</label>
                            <div class="col-sm-10">
                                <select id="selectPieceStatus_
                                    [% server:value_request_id_tertiary %]
                                    " class="form-control" name="pieceStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-conditional-toggle="pieceBlock">
                                    <option value="0"
                                        [% server:value_product_coupon_piece %]
                                        >[% text:permanent %]</option>
                                    <option value="1"
                                        [% server:value_product_coupon_piece_primary %]
                                        >[% text:limited %]</option>
                                </select>
                            </div>
                        </div>
                        <div id="pieceBlock_
                            [% server:value_request_id_alternate %]
                            " class="form-group row  mb-6" style="
                            [% server:value_product_coupon_piece_secondary %]
                            ">
                            <div class="col-sm-10 offset-sm-2">
                                <div class="input-group input-group-merge">
                                    <input type="number" id="inputPiece" class="form-control" name="piece" placeholder="[% text:count_enter %]" value="
                                        [% server:value_product_coupon_piece_tertiary %]
                                        ">
                                    <div class="input-group-text">
                                        <i data-feather="plus-circle" aria-hidden="true"></i>
                                    </div>
                                </div>

                                [% server:if_get_product_coupon_piece_0 %]

                                [% server:prepare_productcouponslasts %]
                                <small class="form-text text-muted pt-2">
                                    <strong>[% text:remaining_alternate %]:</strong>
                                    [% server:value_product_coupon_piece_alternate %]
                                </small>

                                [% server:end_product_coupons_update %]
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputDiscount" class="col-sm-2 col-form-label">[% text:product_all_discounts_message_alternate %]:</label>
                            <div class="col-sm-10">
                                <div class="input-group">
                                    <input type="number" id="inputDiscount_
                                        [% server:value_request_id_additional %]
                                        " class="form-control" name="discount" min="1" max="100" placeholder="[% text:enter %]" value="
                                        [% server:value_product_coupon_discount %]
                                        ">
                                    <div class="input-group-text">
                                        <span aria-hidden="true">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="selectProductsStatus" class="col-sm-2 col-form-label">[% text:products %]:</label>
                            <div class="col-sm-10">
                                <select id="selectProductsStatus_
                                    [% server:value_request_id_extended %]
                                    " class="form-control" name="productsStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-conditional-toggle="productsBlock">
                                    <option value="0"
                                        [% server:value_product_coupon_products %]
                                        >[% text:all %]</option>
                                    <option value="1"
                                        [% server:value_product_coupon_products_primary %]
                                        >[% text:products_alternate %]</option>
                                </select>
                            </div>
                        </div>
                        <div id="productsBlock_
                            [% server:value_request_id_fallback %]
                            " class="form-group row mb-6" style="
                            [% server:value_product_coupon_products_secondary %]
                            ">
                            <div class="col-sm-10 offset-sm-2">
                                <div class="form-group">

                                    [% server:prepare_cid %]
                                    <div class="input-group">
                                        <input type="text"
                                            class="form-control"
                                            data-toggle="jstree-search"
                                            id="searchBox_
                                            [% server:value_cid %]
                                            "
                                            placeholder="[% text:search_products_alternate %]">
                                        <div class="input-group-text">
                                            <i data-feather="search" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden"
                                    id="products_
                                    [% server:value_request_id_final %]
                                    "
                                    name="products"
                                    value='
                                    [% server:value_product_coupon_products_tertiary %]
                                    '>

                                <div class="bulk-discount-tree ze-product-tree" id="jstree_ajax_coupons_
                                    [% server:value_cid_primary %]
                                    "></div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" value="
                        [% server:value_request_id_current %]
                        " name="id">

                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                        [% server:csrf_update_product_coupons_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:edit %]</button>
                    </div>
                </div>
        </div>
    </form>

    [% script "Scripts/Store/product_coupons_update.php" bundle="form_submit" %]

    [% server:end_product_coupons_update_primary %]
