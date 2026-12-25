[% server:if_get_id %]

    [% script "Scripts/References/references_update.php" bundle="drawer_runtime" %]

    [% server:prepare_commentlist_round %]
    <form id="referencesEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_references_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_references_edit_button" data-zonely-drawer-close="#drawer_references_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:references_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_references_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="input-group input-group mb-5">
                        <span class="input-group-text" id="referenceEditTeamLabel">[% text:name_placeholder %]</span>
                        <input class="form-control" name="team" id="referenceEditTeam" aria-describedby="referenceEditTeamLabel">
                    </div>
                    <div class="input-group input-group mb-5">
                        <span class="input-group-text" id="referenceEditAddressLabel">[% text:address_secondary %]</span>
                        <input class="form-control" name="serveradress" id="referenceEditAddress" aria-describedby="referenceEditAddressLabel">
                    </div>
                    <div class="mb-5 row align-items-start align-items-center">
                        <label class="col-5 col-form-label fw-bold text-start text-lg-start">[% text:reference %]:</label>
                        <div class="col-7 justify-content-start">
                            <div class="image-input image-input-outline" data-zonely-image-input="true" style="background-image: none">
                                <div class="image-input-wrapper w-120px h-120px" style="background-image: url(
                                    [% server:if_isset_getcommentlist_round_server_logo_logo_display_files_assets %]
                                    )">
                                </div>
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

    [% script "Scripts/References/references_update.php" bundle="data_table" %]

[% server:end_if_references_update %]
