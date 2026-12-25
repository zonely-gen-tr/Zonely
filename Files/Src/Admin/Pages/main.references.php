[% server:run_admin_main_references %]
[% server:if_get_target_references %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_reference_records %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button class="btn btn-light-info" id="drawer_references_add_button">[% _("Logo") %] [% text:add %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sonreferanslar_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="sonreferanslar">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:0px !important;"></th>
                            <th style="width:0px !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% _("Logo") %]</th>
                            <th class="min-w-50px">[% text:account %]</th>
                            <th>[% text:server_name %]</th>
                            <th>[% text:ip_address %]</th>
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
        <form id="referencesForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_references_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_references_add_button" data-zonely-drawer-close="#drawer_references_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:reference_add %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_references_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="input-group input-group mb-5">
                            <span class="input-group-text" id="referenceAddTeamLabel">[% text:name_placeholder %]</span>
                            <input class="form-control" name="team" id="referenceAddTeam" aria-describedby="referenceAddTeamLabel">
                        </div>
                        <div class="input-group input-group mb-5">
                            <span class="input-group-text" id="referenceAddAddressLabel">[% text:address_secondary %]</span>
                            <input class="form-control" name="serveradress" id="referenceAddAddress" aria-describedby="referenceAddAddressLabel">
                        </div>
                        <div class="mb-5 row align-items-start align-items-center">
                            <label class="col-5 col-form-label fw-bold text-start text-lg-start">[% text:reference %]:</label>
                            <div class="col-7 justify-content-start">
                                <div class="image-input image-input-outline" data-zonely-image-input="true" style="background-image: none">
                                    <div class="image-input-wrapper w-120px h-120px" style="background-image: url();"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" accept="image/*" />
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
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                    </div>
                </div>
            </div>
        </form>
        <script src="/Files/Assets/js/basic.js" type="text/javascript">
        </script>
        <script src="/Files/Assets/js/extra.js"></script>

        [% script "Scripts/Pages/main.references.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:elseif_elseif_get_action_delete_get_id %]

        [% server:prepare_deletelastedbuys %]

    [% server:else_admin_main_references %]

        [% server:run_admin_main_references_primary %]

    [% server:end_if_admin_main_references %]
[% server:else_admin_main_references_primary %]

    [% server:run_admin_main_references_secondary %]
[% server:end_if_admin_main_references_primary %]
