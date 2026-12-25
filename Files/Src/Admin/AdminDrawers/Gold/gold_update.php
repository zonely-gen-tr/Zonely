[% server:if_get_id %]

    [% script "Scripts/Gold/gold_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="goldsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_golds_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_golds_edit_button" data-zonely-drawer-close="#drawer_golds_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:edit_fallback %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_golds_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="goldEditName" class="col-sm-2 col-form-label">[% text:product_name_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="goldEditName" class="form-control" name="name" value="
                                [% server:value_get_notifications %]
                                " placeholder="[% text:product_name_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:product_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div class="table-responsive">
                                <table id="myCustomTable2" class="table table-sm table-hover table-nowrap array-table">
                                    <thead>
                                        <tr>
                                            <th>[% text:product_secondary %]</th>
                                            <th>[% text:product_information_alternate %]</th>
                                            <th class="text-center pt-0 pb-0 align-middle"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="row d-flex justify-content-between gap-6">
                                                    <div class="col-12">
                                                        <select class="form-control" name="type" data-placeholder="[% text:giveaway_copy_message_secondary %]" onchange="toggleAwardData(this)">

                                                            <option value="1"
                                                                [% server:value_get_notifications_primary %]
                                                                >[% text:credit %]</option>
                                                            <option value="2"
                                                                [% server:value_get_notifications_secondary %]
                                                                >[% text:product %]</option>
                                                            <option value="3"
                                                                [% server:value_get_notifications_alternate %]
                                                                >[% text:server %]</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="creditData"
                                                    [% server:run_gold_update %]
                                                    >
                                                    <div class="row d-flex justify-content-between">
                                                        <div class="col-12">
                                                            <input type="text" class="form-control" name="credit" value="
                                                                [% server:value_get_notifications_additional %]
                                                                " placeholder="[% text:credit_enter_alternate %]">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="productData"
                                                    [% server:run_gold_update_primary %]
                                                    >
                                                    <div class="row d-flex justify-content-between">
                                                        <div class="col-12">

                                                            [% server:prepare_stmt %]
                                                            <select
                                                                id="productSelect"
                                                                name="product_id"
                                                                class="form-select form-select-solid product-select"
                                                                data-control="select2"
                                                                data-placeholder="[% text:make_a_selection %]">
                                                                <option></option>

                                                                [% server:run_gold_update_secondary %]
                                                            </select>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="serverData"
                                                    [% server:run_gold_update_alternate %]
                                                    >
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">
                                                            <select class="form-control" name="host" data-placeholder="[% text:giveaway_copy_message_secondary %]">

                                                                [% server:prepare_product_categories %]

                                                                [% server:loop_foreach_product_categories_as_get_product_categories %]
                                                                    <option value="
                                                                        [% server:value_get_product_categories %]
                                                                        "
                                                                        [% server:value_get_notifications_extended %]
                                                                        >
                                                                        [% server:value_get_product_categories_primary %]
                                                                    </option>

                                                                [% server:end_loop_gold_update %]
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="goldEditAmount" class="col-sm-2 col-form-label">[% text:gold_amount %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="number" id="goldEditAmount" value="
                                [% server:value_get_notifications_fallback %]
                                " class="form-control" name="gold" placeholder="[% text:gold_enter_alternate %]">
                        </div>
                    </div>
                </div>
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

    [% script "Scripts/Gold/gold_update.php" bundle="data_table" %]

[% server:end_if_gold_update %]
