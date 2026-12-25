[% server:run_admin_main_giveaways %]
[% server:if_get_target_giveaway %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_records_tertiary %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button type="button" class="btn btn-light-info" id="drawer_giveaways_add_button">[% text:admin_main_giveaways_message %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="soncekilisler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="soncekilisler">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:0px !important;"></th>
                            <th style="width:0px !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% text:avatar %]</th>
                            <th>[% text:name_tertiary %]</th>
                            <th>[% text:admin_main_giveaways_total %]</th>
                            <th>[% text:admin_main_giveaways_message_alternate %]</th>
                            <th>[% text:reward_pool %]</th>
                            <th>[% text:admin_main_giveaways_message_secondary %]</th>
                            <th>[% text:publish_date %]</th>
                            <th class="min-w-100px">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle">
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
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
                        <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                    </div>
                </div>
            </div>
        </div>
        <form id="giveawaysForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_giveaways_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_giveaways_add_button" data-zonely-drawer-close="#drawer_giveaways_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_giveaways_message_tertiary %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_giveaways_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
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
                                <input type="text" id="giveawayName" class="form-control form-control-solid" name="giveawayName" placeholder="[% text:enter_extended %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:giveaway_copy_message %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <textarea id="textareaContent" class="form-control" data-toggle="textEditor" name="giveawayContent" placeholder="[% text:html_content_enter %]">
                                </textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:image_secondary %]:</label>
                            <div class="col-sm-10">
                                <div class="image-input image-input-outline" style="width:100%;" data-zonely-image-input="true" style="background-image: none">
                                    <div class="image-input-wrapper d-flex align-items-center" style="width: 100%;background: url(https://i.hizliresim.com/ji4ua3c.png);"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i data-feather="edit-3"></i>
                                        <input type="file" name="image" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                        <i data-feather="x"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                        <i data-feather="trash-2"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:giveaway_copy_message_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="input-group mb-5">
                                    <input type="number" name="maxUser" placeholder="[% text:enter_variant %]." class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:product_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="table-responsive">

                                    [% style "Styles/Pages/main.giveaways.php" %]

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
                                                            <select class="form-select form-select-transparent devData" name="developerID[]" id="zonely_docs_select2_users_Woto">
                                                                <option></option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12">
                                                            <select class="form-control" name="type[]" data-placeholder="[% text:giveaway_copy_message_secondary %]" onchange="toggleAwardData(this)">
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
                                                    <div class="creditData">
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" name="credit[]" placeholder="[% text:credit_enter_alternate %]">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerCredit[]" placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="productData" style="display: none;">
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <select name="products[]"
                                                                    class="form-select form-select-solid product-select" data-placeholder="[% text:make_a_selection %]">
                                                                    <option></option>

                                                                    [% server:prepare_stmt %]
                                                                </select>
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerProduct[]" placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="serverData" style="display: none;">
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <select class="form-control" name="host[]" data-placeholder="[% text:giveaway_copy_message_secondary %]">

                                                                    [% server:prepare_product_categories %]

                                                                    [% server:loop_foreach_product_categories_as_get_product_categories %]
                                                                        <option value="
                                                                            [% server:value_get_product_categories %]
                                                                            ">
                                                                            [% server:value_get_product_categories_primary %]
                                                                        </option>

                                                                    [% server:end_loop_admin_main_giveaways %]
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
                                                    <div class="golData" style="display: none;">
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="goldPay[]" placeholder="[% text:gold_enter %]" min="1" max="99999">
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="number" class="form-control" name="winnerPay[]" placeholder="[% text:enter_other %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ozelCekilis" style="display: none;">
                                                        <div class="row d-flex justify-content-between gap-6">
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" name="ozelCekilis[]" placeholder="[% text:product_enter %]">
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
                                                    <button type="button" class="btn btn-sm btn-light-danger deleteTableItem">
                                                        <i data-feather="trash-2" class="me-1"></i><span>[% text:delete %]</span>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem">
                                                        [% text:add %]
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:discord_alternate %] <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="table-responsive">
                                    <table id="myCustomTable" class="table table-sm table-hover table-nowrap array-table">
                                        <thead>
                                            <tr>
                                                <th>[% text:discord_id %]</th>
                                                <th>[% text:discord_url %]</th>
                                                <th class="text-center pt-0 pb-0 align-middle"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <input type="text" class="form-control" name="tableTitles[]" placeholder="[% text:discord_id_enter %]">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="tableData[]" placeholder="[% text:discord_url_enter %]">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-sm btn-light-danger deleteTableItem">
                                                        <i data-feather="trash-2" class="me-1"></i><span>[% text:delete %]</span>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-rounded-circle btn-light-primary addTableItem">
                                                        [% text:add %]
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:date_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="input-group mb-5">
                                    <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" name="giveawayStartDate" id="zonely_datepicker_31" />
                                </div>
                            </div>
                        </div>

                        [% script "Scripts/Pages/main.giveaways.php" bundle="runtime" %]

                        <div class="form-group row mb-6">
                            <label for="inputsubname2" class="col-sm-2 col-form-label">[% text:date_secondary %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <div class="input-group mb-5">
                                    <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" name="giveawayEndDate" id="zonely_datepicker_2" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                    </div>
                </div>
            </div>
        </form>

        [% script "Scripts/Pages/main.giveaways.php" bundle="data_table" %]

        [% script "Scripts/Pages/main.giveaways.php" bundle="search" %]

        [% script "Scripts/Pages/main.giveaways.php" bundle="runtime_primary" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:end_if_admin_main_giveaways %]
[% server:else_admin_main_giveaways %]

    [% server:run_admin_main_giveaways_primary %]
[% server:end_if_admin_main_giveaways_primary %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
