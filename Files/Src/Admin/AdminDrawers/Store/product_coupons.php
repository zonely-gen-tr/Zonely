[% server:prepare_csrf %]

[% script "Scripts/Store/product_coupons.php" bundle="runtime" %]

<div id="drawer_coupons_list" class="bg-white drawer drawer-end ze-coupon-list-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_coupons_list_button" data-zonely-drawer-close="#drawer_coupons_list_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'100vw', 'md': '1100px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:latest_product_coupons_records %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_coupons_list_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close_x" %]
                    </span>
                </button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">
            <div class="card-toolbar ze-coupon-list-toolbar">
                <div class="d-flex align-items-center position-relative justify-content-end my-1 gap-3 ze-coupon-list-controls">
                    <button type="button" class="btn btn-light-info" id="drawer_coupons_add_button" data-zonely-drawer-target="#drawer_coupons_add">[% text:coupon_alternate %] [% text:add %]</button>
                    <button id="deleteCouponsSelectedBtn" class="btn btn-light-danger d-none">
                        [% text:selected_delete %] <span id="selectedCouponsCount"></span>
                    </button>
                    <button id="saveCouponsChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                    <div>
                        <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                            [% icon "appeal_object_icon" %]
                        </span>
                        <input type="text" id="latest_product_coupons_search" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                    </div>
                </div>
            </div>
            <table class="table table-row-bordered w-100" id="latest_product_coupons">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th></th>
                        <th>
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input type="checkbox" class="form-check-input" id="selectCouponsAllCheckbox" />
                            </div>
                        </th>
                        <th>[% text:avatar %]</th>
                        <th class="min-w-50px">[% text:account %]</th>
                        <th>[% text:coupon_code %]</th>
                        <th>[% text:remaining_code %]</th>
                        <th>[% text:end_date %]</th>
                        <th>[% text:publish_date %]</th>
                        <th class="min-w-100px">[% text:actions %]</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600 align-middle">
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
        </div>
    </div>
</div>
<form action="" id="couponsAddForm" class="ze-coupon-form" method="post" enctype="multipart/form-data">
    <div id="drawer_coupons_add" class="bg-white drawer drawer-end ze-coupon-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-close="#drawer_coupons_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'100vw', 'md':'800px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <h5 class="modal-title">[% text:coupon_alternate %] [% text:add %]</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" id="drawer_coupons_add_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputName" class="col-sm-2 col-form-label">[% text:coupon_alternate %] [% text:name_placeholder %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:name_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration %]:</label>
                        <div class="col-sm-10">
                            <select id="selectDurationStatusAdd2" class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-duration-toggle="true">
                                <option value="0">[% text:unlimited %]</option>
                                <option value="1">[% text:timed %]</option>
                            </select>
                        </div>
                    </div>

                    [% script "Scripts/Store/product_coupons.php" bundle="runtime_primary" %]

                    <div id="durationBlock54" class="form-group row mb-6" style="display: none;">
                        <div class="col-sm-10 offset-sm-2">
                            <div class="form-group row mb-6">
                                <div class="col-sm-12">
                                    <div class="input-group mb-5">
                                        <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" name="duration" id="zonely_datepicker_4" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectPieceStatus" class="col-sm-2 col-form-label">[% text:quantity %]:</label>
                        <div class="col-sm-10">
                            <select id="selectPieceStatusAdd" class="form-control" name="pieceStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-conditional-toggle="pieceBlock">
                                <option value="0">[% text:permanent %]</option>
                                <option value="1">[% text:limited %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="pieceBlockAdd" class="form-group row  mb-6" style="display: none;">
                        <div class="col-sm-10 offset-sm-2">
                            <div class="input-group">
                                <input type="number" id="inputPiece" class="form-control" name="piece" placeholder="[% text:count_enter %]">
                                <div class="input-group-text">
                                    <i data-feather="plus-circle" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputDiscount" class="col-sm-2 col-form-label">[% text:product_all_discounts_message_alternate %]:</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="number" id="inputDiscountAdd" class="form-control" name="discount" min="1" max="100" placeholder="[% text:enter %]">
                                <div class="input-group-text">
                                    <span aria-hidden="true">%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectProductsStatus" class="col-sm-2 col-form-label">[% text:products %]:</label>
                        <div class="col-sm-10">
                            <select id="selectProductsStatusAdd" class="form-control" name="productsStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-conditional-toggle="productsBlock">
                                <option value="0">[% text:all %]</option>
                                <option value="1">[% text:products_alternate %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="productsBlockAdd" class="form-group row mb-6" style="display: none;">
                        <div class="col-sm-10 offset-sm-2">
                            <div class="form-group">
                                <div class="input-group">
                                    <input type="text" class="form-control" data-toggle="jstree-search" id="searchBoxAdd" placeholder="[% text:search_products_alternate %]">
                                    <div class="input-group-text">
                                    <i data-feather="search" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="products">
                            <div id="jstree_ajax_couponsAdd" class="bulk-discount-tree ze-product-tree"></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                    [% server:csrf_insert_product_coupons_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:publish %]</button>
                </div>
            </div>
    </div>
</form>
<div id="coupons-update-container"></div>
<div id="coupons-copy-container"></div>
<div class="modal fade" id="confirmCouponsDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:selected_coupons_delete_want_sure_question %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmCouponsDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="confirmCouponSaveModal" tabindex="-1" aria-hidden="true">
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
                <button type="button" id="confirmCouponsSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Store/product_coupons.php" bundle="open_modal" %]

