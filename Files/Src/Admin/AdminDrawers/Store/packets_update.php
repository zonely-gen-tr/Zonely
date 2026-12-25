[% server:if_get_id %]

    [% script "Scripts/Store/packets_update.php" bundle="drawer_runtime" %]

    [% server:prepare_packet %]
    <form id="packetsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_packets_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_packets_edit_button" data-zonely-drawer-close="#drawer_packets_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:product_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_packets_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="selectCategoryID" class="col-sm-2 col-form-label">[% text:category %]:</label>
                        <div class="col-sm-10">
                            <div id="product-categories">

                                [% server:prepare_stmt %]
                                <select name="categoryID"
                                    class="form-select form-select-solid product-select"
                                    data-control="select2">

                                    [% server:run_packets_update %]
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputTitle" class="col-sm-2 col-form-label">[% text:package_name %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="inputTitle" class="form-control" name="name" placeholder="[% text:product_name_enter %]" value="
                                [% server:value_get_notifications %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration %]:</label>
                        <div class="col-sm-10">
                            <select id="selectDurationStatus_
                                [% server:request_id_primary %]
                                " class="form-control" name="durationStatus">
                                <option value="1"
                                    [% server:value_get_notifications_primary %]
                                    >[% text:timed %]</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputPrice" class="col-sm-2 col-form-label">[% text:price %]:</label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <input type="number" id="inputPrice" value="
                                    [% server:value_get_notifications_secondary %]
                                    " class="form-control" name="price" placeholder="[% text:product_enter_alternate %]">
                                <div class="input-group-text">
                                    <span class="fa fa-try"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="durationBlock" class="form-group row mb-6">
                        <div class="col-sm-10 offset-sm-2">
                            <div class="form-group row mb-6">
                                <div class="col-sm-12">
                                    <div class="input-group mb-5 ze-duration-input-group">
                                        <input class="form-control form-control-solid ze-duration-input" placeholder="[% _("YYYY-MM-DD") %]" name="duration" id="zonely_datepicker_2" value="
                                            [% server:value_get_notifications_alternate %]
                                            " />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectProductsStatus" class="col-sm-2 col-form-label">[% text:products %]:</label>
                        <div class="col-sm-10">
                            <select id="selectProductsStatus_
                                [% server:request_id_secondary %]
                                " class="form-control" name="productsStatus">
                                <option value="1"
                                    [% server:value_get_notifications_additional %]
                                    >[% text:products_alternate %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="productsBlock_
                        [% server:request_id_alternate %]
                        " class="form-group row mb-6">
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
                                        <span class="fa fa-search"></span>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden"
                                id="products_
                                [% server:request_id_additional %]
                                "
                                name="products"
                                value='
                                [% server:value_get_notifications_extended %]
                                '>

                            <div class="bulk-discount-tree ze-product-tree" id="jstree_ajax_coupons_
                                [% server:value_cid_primary %]
                                "></div>
                        </div>
                    </div>
                </div>
                <input type="hidden" value="
                    [% server:request_id_extended %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Store/packets_update.php" bundle="data_table" %]

[% server:end_if_packets_update %]

