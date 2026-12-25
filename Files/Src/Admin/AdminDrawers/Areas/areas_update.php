[% server:if_get_id %]

    [% script "Scripts/Areas/areas_update.php" bundle="drawer_runtime" %]

    [% server:prepare_area %]
    <form id="areasEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_areas_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_areas_edit_button" data-zonely-drawer-close="#drawer_areas_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_area_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:domain_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_areas_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="name" class="col-sm-2 col-form-label">[% text:areas_copy_message %]:</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" value="
                                [% server:value_get_areas %]
                                " required>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="description" class="col-sm-2 col-form-label">[% text:description %]:</label>
                        <div class="col-sm-10">
                            <textarea name="description" class="form-control" rows="4">
                                [% server:value_get_areas_primary %]
                            </textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="type" class="col-sm-2 col-form-label">[% text:appeals_copy_message %]:</label>
                        <div class="col-sm-10">
                            <select name="type" class="form-control" required>
                                <option value="text"
                                    [% server:value_get_areas_secondary %]
                                    >[% text:text %]</option>
                                <option value="number"
                                    [% server:value_get_areas_alternate %]
                                    >[% text:areas_copy_message_alternate %]</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:open_secondary %]</label>
                        <div class="col-sm-10 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_public" value="true"
                                    [% server:value_get_areas_additional %]
                                    >
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:areas_copy_message_secondary %]</label>
                        <div class="col-sm-10 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_required" value="true"
                                    [% server:value_get_areas_extended %]
                                    >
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

    [% script "Scripts/Areas/areas_update.php" bundle="data_table" %]

[% server:end_if_areas_update %]
