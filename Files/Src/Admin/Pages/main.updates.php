[% server:run_admin_main_updates %]
[% server:if_get_target_update %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_update_records %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button type="button" class="btn btn-light-info" id="drawer_updates_add_button">[% text:admin_main_updates_update %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="songuncellemeler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="songuncellemeler">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:0px !important;"></th>
                            <th style="width:0px !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% text:avatar %]</th>
                            <th class="min-w-50px">[% text:account %]</th>
                            <th>[% text:update_name %]</th>
                            <th>[% text:downloads %]</th>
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
        <form id="updatesForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_updates_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_updates_add_button" data-zonely-drawer-close="#drawer_updates_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_updates_update %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_updates_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="inputname" class="col-sm-2 col-form-label">[% text:admin_main_updates_message %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <select class="form-select form-select-transparent" data-zonely-select2="true" name="user" id="zonely_docs_select2_users">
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

                                            [% server:prepare_product %]

                                            [% server:loop_foreach_product_as_get_products %]
                                                <option value="
                                                    [% server:value_get_products %]
                                                    ">
                                                    [% server:value_get_products_primary %]
                                                </option>

                                            [% server:end_loop_admin_main_updates %]
                                        </optgroup>

                                    [% server:end_loop_admin_main_updates_primary %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputname" class="col-sm-2 col-form-label">[% text:updates_copy_update %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputname" class="form-control" name="version-update" placeholder="[% text:update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="updatesAddContent" class="col-sm-2 col-form-label">[% text:content %]:</label>
                            <div class="col-sm-10">
                                <textarea id="updatesAddContent" class="form-control" data-toggle="textEditor" name="details" placeholder="[% text:updates_copy_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="updatesAddDiscordContent" class="col-sm-2 col-form-label">[% text:discord_extended %]:</label>
                            <div class="col-sm-10">
                                <textarea id="updatesAddDiscordContent" class="form-control" name="details2" placeholder="[% text:updates_copy_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputname" class="col-sm-2 col-form-label">[% text:admin_main_updates_admin_main_updates_update %]:</label>
                            <div class="col-sm-10">
                                <div class="fv-row">
                                    <input type="hidden" name="dosya_adi" id="dosyaAdiHidden">
                                    <div class="dropzone" id="zonely_dropzonejs_example_1">
                                        <div class="dz-message needsclick">
                                            <i class="ki-duotone ki-file-up fs-3x text-primary"><span class="path1"></span><span class="path2"></span></i>

                                            <div class="ms-4">
                                                <h3 class="fs-5 fw-bold text-gray-900 mb-1">[% text:here_or_for_alternate %]</h3>
                                                <span class="fs-7 fw-semibold text-gray-500">[% text:file_can_upload %]</span>
                                            </div>
                                        </div>
                                    </div>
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

        [% script "Scripts/Pages/main.updates.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:else_admin_main_updates %]

        [% server:run_admin_main_updates_primary %]

    [% server:end_if_admin_main_updates %]
[% server:else_admin_main_updates_primary %]

    [% server:run_admin_main_updates_secondary %]
[% server:end_if_admin_main_updates_primary %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
