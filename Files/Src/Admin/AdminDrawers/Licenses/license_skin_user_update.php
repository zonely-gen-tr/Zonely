[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Licenses/license_skin_user_update.php" bundle="runtime" %]

    [% server:prepare_license_id %]

    [% server:prepare_skin_url %]
    <form id="licensesEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_licenses_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_licenses_edit_button" data-zonely-drawer-close="#drawer_licenses_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '900px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:value_request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:skin_update %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_licenses_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="row align-items-start">
                        <div class="col-md-7">
                            <div class="input-group input-group-solid mb-5">
                                <span class="input-group-text">[% _("ID") %]</span>
                                <input class="form-control" disabled value="#
                                    [% server:value_labellastedbuys_id %]
                                    " />
                            </div>

                            <div class="form-group mb-5">
                                <label class="form-label fw-bold">[% text:skin_upload_type %]</label>
                                <select id="skinMode" name="skinMode" class="form-select form-select-solid">
                                    <option value="file"
                                        [% server:value_skin_type %]
                                        >[% text:upload_file %]</option>
                                    <option value="name"
                                        [% server:value_skin_type_primary %]
                                        >[% text:upload_by_player_name %]</option>
                                </select>
                            </div>

                            <div class="form-group mb-5
                                [% server:value_skin_type_secondary %]
                                " id="nameInputGroup">
                                <label class="form-label">[% text:player_name_alternate %]</label>
                                <input type="text" class="form-control" name="skinNameInput" id="skinNameInput" value="
                                    [% server:value_skin_name %]
                                    " placeholder="[% text:license_skin_user_update_message %]: Zonely" />
                            </div>

                            <div class="form-group row mb-5 " id="fileInputGroup">
                                <label class="col-sm-4 col-form-label">[% text:skin_image_recommended %] <span class="text-danger">*</span></label>
                                <div class="col-sm-4">
                                    <div class="image-input image-input-outline giveaways-image" style="width:100%;" data-zonely-image-input="true">
                                        <div class="image-input-wrapper d-flex align-items-center giveaways-image" style="width: 100%; background-image: url(
                                            [% server:value_skin_url %]
                                            );"></div>

                                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-zonely-image-input-action="change" data-bs-toggle="tooltip" title="[% text:change %]">
                                            <i class="fa fa-edit"></i>
                                            <input type="file" id="skinInput" name="skinInput" accept="image/png" />
                                            <input type="hidden" name="avatar_remove" />
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" title="[% text:cancel_secondary %]">
                                            <i class="fa fa-trash"></i>
                                        </span>

                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-zonely-image-input-action="remove" data-bs-toggle="tooltip" title="[% text:remove_title %]">
                                            <i class="fa fa-remove"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5 text-center">
                            <div id="skin_container"></div>
                            <div class="mt-4 d-flex justify-content-center gap-3">
                                <button type="button" class="btn btn-sm btn-light-warning" id="toggleWalk">[% text:start_running %]</button>
                                <button type="button" class="btn btn-sm btn-light-success" id="toggleRotate">[% text:freeze_stop %]</button>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" value="
                    [% server:value_request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Licenses/license_skin_user_update.php" bundle="form_submit" %]

    [% server:end_license_skin_user_update %]

    [% script "Scripts/Licenses/license_skin_user_update.php" bundle="runtime_primary" %]

    [% script "Scripts/Licenses/license_skin_user_update.php" bundle="runtime_secondary" %]
