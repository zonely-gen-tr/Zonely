[% server:if_get_id %]

    [% script "Scripts/Giveaway/giveaway_copy.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="giveawaysCopyForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_giveaways_copy" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_giveaways_copy_button" data-zonely-drawer-close="#drawer_giveaways_copy_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:copy_other %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_giveaways_copy_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputsasdasdubname" class="col-sm-2 col-form-label">[% text:name_tertiary %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="giveawayName" class="form-control form-control-solid" name="giveawayName" placeholder="[% text:enter_extended %]" value="
                                [% server:value_get_giveaways %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:giveaway_copy_message %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <textarea id="textareaMessage_
                                [% server:request_id_primary %]
                                " class="form-control" data-toggle="textEditor" name="giveawayContent" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_giveaways_primary %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:image_secondary %]:</label>
                        <div class="col-sm-10">
                            <div class="image-input image-input-outline" style="width:100%;" data-zonely-image-input="true" style="background-image: none">
                                <div class="image-input-wrapper d-flex align-items-center" style="width: 100%;background: url(/Files/Assets/img/giveaways/
                                    [% server:value_get_giveaways_secondary %]
                                    .
                                    [% server:value_get_giveaways_alternate %]
                                    );"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" name="image" accept="image/*" value="/Files/Assets/img/giveaways/
                                        [% server:value_get_giveaways_additional %]
                                        .
                                        [% server:value_get_giveaways_extended %]
                                        " />
                                    <input type="hidden" name="avatar_remove" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                    <i class="fa fa-trash"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                    <i class="fa fa-remove"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:giveaway_copy_message_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div class="input-group mb-5">
                                <input type="number" name="maxUser" placeholder="[% text:enter_variant %]." value="
                                    [% server:value_get_giveaways_fallback %]
                                    " class="form-control" />
                            </div>
                        </div>
                    </div>

                    [% server:prepare_query %]
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:product_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div class="table-responsive">

                                [% style "Styles/Giveaway/giveaway_copy.php" %]

                                <table id="myCustomTable5_[% server:request_id_secondary %]2" class="table table-sm table-hover table-nowrap array-table">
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
                                                        <select class="form-select form-select-transparent devData_
                                                            [% server:request_id_alternate %]
                                                            " name="developerID[]" id="zonely_docs_select2_users_Woto
                                                            [% server:request_id_additional %]
                                                            ">
                                                            <option></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <select class="form-control" name="type[]" data-placeholder="[% text:giveaway_copy_message_secondary %]">
                                                            <option value="1">[% text:credit %]</option>
                                                            <option value="2">[% text:product %]</option>
                                                            <option value="3">[% text:server %]</option>
                                                            <option value="4">[% text:gold %]</option>
                                                            <option value="5">[% text:private %]</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <div class="creditData_
                                                    [% server:request_id_fallback %]
                                                    ">
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">
                                                            <input type="text" class="form-control" name="credit[]" placeholder="[% text:credit_enter_alternate %]">
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="winnerCredit[]" placeholder="[% text:enter_other %]">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="productData_
                                                    [% server:request_id_final %]
                                                    " style="display: none;">
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">
                                                            <select class="form-control" name="product[]" data-placeholder="[% text:giveaway_copy_message_secondary %]">

                                                                [% server:prepare_product_categories %]

                                                                [% server:loop_foreach_product_categories_as_get_product_categories %]

                                                                    [% server:prepare_product_primary %]

                                                                    [% server:loop_foreach_product_as_get_products %]
                                                                        <option value="
                                                                            [% server:value_get_products %]
                                                                            ">
                                                                            [% server:value_get_products_primary %]
                                                                        </option>

                                                                    [% server:end_loop_giveaway_copy %]

                                                                [% server:end_loop_giveaway_copy_primary %]
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="winnerProduct[]" placeholder="[% text:enter_other %]">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="serverData_
                                                    [% server:request_id_detail %]
                                                    " style="display: none;">
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">
                                                            <select class="form-control" name="host[]" data-placeholder="[% text:giveaway_copy_message_secondary %]">

                                                                [% server:prepare_product_categories_primary %]

                                                                [% server:loop_foreach_product_categories_as_get_product_categories_primary %]
                                                                    <option value="
                                                                        [% server:value_get_product_categories %]
                                                                        ">
                                                                        [% server:value_get_product_categories_primary %]
                                                                    </option>

                                                                [% server:end_loop_giveaway_copy_secondary %]
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="nodeUcreti[]" placeholder="[% text:giveaway_copy_message_tertiary %]" min="1" max="99999">
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="winnerHost[]" placeholder="[% text:enter_other %]">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="golData_
                                                    [% server:request_id_summary %]
                                                    " style="display: none;">
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="goldPay[]" placeholder="[% text:gold_enter %]" min="1" max="99999">
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="winnerPay[]" placeholder="[% text:enter_other %]">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ozelCekilis_
                                                    [% server:request_id_current %]
                                                    " style="display: none;">
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">
                                                            <input type="text" class="form-control" name="ozelCekilis_
                                                                [% server:request_id_next %]
                                                                []" placeholder="[% text:product_enter %]">
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="text" class="form-control" name="cekilisResim[]" placeholder="[% text:product_image_url_enter %]">
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="cekilisUcreti[]" placeholder="[% text:giveaway_copy_message_tertiary %]" min="1" max="99999">
                                                        </div>
                                                        <div class="col-12">
                                                            <input type="number" class="form-control" name="winnerPrivate[]" placeholder="[% text:enter_other %]">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end align-middle">
                                                <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItem_
                                                    [% server:request_id_previous %]
                                                    ">
                                                    [% text:remove_title %]
                                                </button>
                                                <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem_
                                                    [% server:additional_request_id %]
                                                    ">
                                                    [% text:add %]
                                                </button>
                                            </td>
                                        </tr>

                                        [% server:loop_foreach_query_as_get_giveaway_products %]
                                            <tr>
                                                <td>
                                                    <div class="row d-flex justify-content-between gap-6">
                                                        <div class="col-12">

                                                            <select class="form-select form-select-transparent devData_
                                                                [% server:extended_additional_request_id %]
                                                                " data-placeholder="
                                                                [% server:value_get_giveaway_products %]
                                                                " name="developerID[]" id="zonely_docs_select2_users_Woto
                                                                [% server:extended_extended_additional_request_id %]
                                                                ">
                                                                <option></option>
                                                                <option value="
                                                                    [% server:value_get_giveaway_products_primary %]
                                                                    " selected>
                                                                    [% server:value_get_giveaway_products_secondary %]
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <select class="form-control" name="type[]" data-placeholder="[% text:giveaway_copy_message_secondary %]">
                                                                <option value="1"
                                                                    [% server:value_get_giveaway_products_alternate %]
                                                                    >[% text:credit %]</option>
                                                                <option value="2"
                                                                    [% server:value_get_giveaway_products_additional %]
                                                                    >[% text:product %]</option>
                                                                <option value="3"
                                                                    [% server:value_get_giveaway_products_extended %]
                                                                    >[% text:server %]</option>
                                                                <option value="4"
                                                                    [% server:value_get_giveaway_products_fallback %]
                                                                    >[% text:gold %]</option>
                                                                <option value="5"
                                                                    [% server:value_get_giveaway_products_final %]
                                                                    >[% text:private %]</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="creditData_
                                                        [% server:extended_extended_extended_extended_additional_request_id %]
                                                        "
                                                        [% server:value_get_giveaway_products_detail %]
                                                        >
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" name="credit[]" value="
                                                                    [% server:value_get_giveaway_products_summary %]
                                                                    " placeholder="[% text:credit_enter_alternate %]">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerCredit[]" value="
                                                                    [% server:value_get_giveaway_products_current %]
                                                                    " placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="productData_
                                                        [% server:extended_extended_extended_extended_extended_additional_request_id %]
                                                        "
                                                        [% server:value_get_giveaway_products_next %]
                                                        >
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <select class="form-control" name="product[]" data-placeholder="[% text:giveaway_copy_message_secondary %]">

                                                                    [% server:prepare_product_categories_secondary %]

                                                                    [% server:loop_foreach_product_categories_as_get_product_categories_secondary %]

                                                                        [% server:prepare_product_secondary %]

                                                                        [% server:loop_foreach_product_as_get_products_primary %]
                                                                            <option value="
                                                                                [% server:value_get_products_secondary %]
                                                                                "
                                                                                [% server:value_get_giveaway_products_previous %]
                                                                                >
                                                                                [% server:value_get_products_alternate %]
                                                                            </option>

                                                                        [% server:end_loop_giveaway_copy_alternate %]

                                                                    [% server:end_loop_giveaway_copy_additional %]
                                                                </select>
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerProduct[]" value="
                                                                    [% server:additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="serverData_
                                                        [% server:extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                        "
                                                        [% server:extended_additional_value_get_giveaway_products %]
                                                        >
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <select class="form-control" name="host[]" data-placeholder="[% text:giveaway_copy_message_secondary %]">

                                                                    [% server:prepare_product_categories_alternate %]

                                                                    [% server:loop_foreach_product_categories_as_get_product_categories_alternate %]
                                                                        <option value="
                                                                            [% server:value_get_product_categories_secondary %]
                                                                            "
                                                                            [% server:extended_extended_additional_value_get_giveaway_products %]
                                                                            >
                                                                            [% server:value_get_product_categories_alternate %]
                                                                        </option>

                                                                    [% server:end_loop_giveaway_copy_extended %]
                                                                </select>
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="nodeUcreti[]" value="
                                                                    [% server:extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:giveaway_copy_message_tertiary %]" min="1" max="99999">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerHost[]" value="
                                                                    [% server:extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="golData_
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                        "
                                                        [% server:extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                        >
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="goldPay[]" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:gold_enter %]">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerPay[]" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ozelCekilis_
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                        "
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                        >
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" name="ozelCekilis_
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                                    []" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:product_enter %]">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" name="cekilisResim[]" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:product_image_url_enter %]">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="cekilisUcreti[]" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:giveaway_copy_message_tertiary %]" min="1" max="99999">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerPrivate[]" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_giveaway_products %]
                                                                    " placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-end align-middle">
                                                    <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItem_
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                        ">
                                                        [% text:remove_title %]
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem_
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                        ">
                                                        [% text:add %]
                                                    </button>
                                                </td>
                                            </tr>

                                        [% server:end_loop_giveaway_copy_fallback %]
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:discord_alternate %] <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div class="table-responsive">
                                <table id="myCustomTable5_[% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]" class="table table-sm table-hover table-nowrap array-table giveaway-discord-table">
                                    <thead>
                                        <tr>
                                            <th>[% text:discord_id %]</th>
                                            <th>[% text:discord_url %]</th>
                                            <th class="text-center pt-0 pb-0 align-middle"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="giveaway-empty-template">
                                            <td>
                                                <input type="text" class="form-control" name="tableTitles[]" placeholder="[% text:discord_id_enter %]">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="tableData[]" placeholder="[% text:discord_url_enter %]">
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItem_[% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]">
                                                    [% text:remove_title %]
                                                </button>
                                                <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem_[% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]">
                                                    [% text:add %]
                                                </button>
                                            </td>
                                        </tr>

                                        [% server:prepare_data %]

                                        [% server:loop_foreach_data_as_get_giveaway_servers %]
                                            <tr>
                                                <td>
                                                    <input type="text" class="form-control" name="tableTitles[]" value="
                                                        [% server:value_get_giveaway_servers %]
                                                        " placeholder="[% text:discord_id_enter %]">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="tableData[]" value="
                                                        [% server:value_get_giveaway_servers_primary %]
                                                        " placeholder="[% text:discord_url_enter %]">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-sm btn-rounded-circle btn-light-danger deleteTableItem_
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                        ">
                                                        <span class="svg-icon svg-icon-muted svg-icon-17x">

                                                            [% icon "drawer_giveaway_copy_icon" %]
                                                        </span>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem_
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                                        ">
                                                        <span class="svg-icon svg-icon-muted svg-icon-17x">

                                                            [% icon "drawer_giveaway_copy_icon_primary" %]
                                                        </span>
                                                    </button>
                                                </td>
                                            </tr>

                                        [% server:end_loop_giveaway_copy_final %]
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:date_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div class="input-group mb-5">
                                <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" value="
                                    [% server:value_get_giveaways_final %]
                                    " name="giveawayStartDate" id="zonely_datepicker_31
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                    " />
                            </div>

                        </div>
                    </div>

                    [% script "Scripts/Giveaway/giveaway_copy.php" bundle="runtime" %]

                    <div class="form-group row mb-6">
                        <label for="inputsubname2" class="col-sm-2 col-form-label">[% text:date_secondary %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div class="input-group mb-5">
                                <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" value="
                                    [% server:value_get_giveaways_detail %]
                                    " name="giveawayEndDate" id="zonely_datepicker_2
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_id %]
                                    " />
                            </div>

                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Giveaway/giveaway_copy.php" bundle="data_table" %]

    [% script "Scripts/Giveaway/giveaway_copy.php" bundle="search" %]

[% server:end_if_giveaway_copy %]
