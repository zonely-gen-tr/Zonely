[% server:if_get_id %]

    [% script "Scripts/Updates/updates_copy.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="updatesCopyForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_updates_copy" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_updates_copy_button" data-zonely-drawer-close="#drawer_updates_copy_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:updates_copy_copy %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_updates_copy_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">

                    [% server:prepare_account_info %]
                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">[% text:user %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-select form-select-transparent" data-zonely-select2="true" name="user" id="zonely_docs_select2_users_
                                [% server:request_id_primary %]
                                ">
                                <option></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectproductid" class="col-sm-2 col-form-label">[% text:product %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_product_categories %]
                            <select name="productid" id="selectproductid" class="form-control" data-toggle="select" data-minimum-results-for-search="-1">

                                [% server:loop_foreach_product_categories_as_get_categories %]
                                    <optgroup label="
                                        [% server:value_get_categories %]
                                        " data-select2-id="
                                        [% server:value_get_categories_primary %]
                                        ">

                                        [% server:prepare_product_primary %]

                                        [% server:loop_foreach_product_as_get_products %]
                                            <option value="
                                                [% server:value_get_products %]
                                                ">
                                                [% server:value_get_products_primary %]
                                            </option>

                                        [% server:end_loop_updates_copy %]
                                    </optgroup>

                                [% server:end_loop_updates_copy_primary %]

                                [% server:prepare_product_secondary %]

                                [% server:if_product_row_count_0 %]
                                    <optgroup label="[% text:other %]" data-select2-id="0">

                                        [% server:loop_foreach_product_as_get_products_primary %]
                                            <option value="
                                                [% server:value_get_products_secondary %]
                                                "
                                                [% server:value_get_products_alternate %]
                                                >
                                                [% server:value_get_products_additional %]
                                            </option>

                                        [% server:end_loop_updates_copy_secondary %]
                                    </optgroup>

                                [% server:end_if_updates_copy %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="updatesCopyVersion" class="col-sm-2 col-form-label">[% text:updates_copy_update %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="updatesCopyVersion" class="form-control" name="version-update" placeholder="[% text:update_enter %]" value="
                                [% server:value_get_product %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaDetails" class="col-sm-2 col-form-label">[% text:content %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaDetails" class="form-control" data-toggle="textEditor" name="details" placeholder="[% text:updates_copy_enter %]" value="
                                [% server:value_get_product_primary %]
                                ">
                                [% server:value_get_product_secondary %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="updatesCopyDownloadLink" class="col-sm-2 col-form-label">[% text:link_additional %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="updatesCopyDownloadLink" class="form-control" name="download-link" value="
                                [% server:value_get_product_alternate %]
                                " placeholder="[% text:file_enter %]">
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

    [% script "Scripts/Updates/updates_copy.php" bundle="data_table" %]

[% server:end_if_updates_copy_primary %]
