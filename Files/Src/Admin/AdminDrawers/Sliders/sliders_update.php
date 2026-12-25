[% server:if_get_id %]

    [% script "Scripts/Sliders/sliders_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="slidersEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_sliders_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_sliders_edit_button" data-zonely-drawer-close="#drawer_sliders_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:sliders_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_sliders_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputTitle" class="col-sm-2 col-form-label">[% text:name_fallback %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="inputTitle" class="form-control" name="name" value="
                                [% server:value_get_notifications %]
                                " placeholder="[% text:name_enter_secondary %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputTitle" class="col-sm-2 col-form-label">[% text:schedules_update_message_extended %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <textarea id="textareaContents" class="form-control" name="content" placeholder="[% text:sliders_copy_enter %]">
                                [% server:value_get_notifications_primary %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="sliderEditDesktopFile" class="col-sm-2 col-form-label">[% text:sliders_copy_message %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-3">
                            <div class="image-input image-input-outline giveaways-image" style="width:100%;" id="sliderEditDesktopImage" data-zonely-image-input="true" style="background-image: none">
                                <div class="image-input-wrapper d-flex align-items-center giveaways-image" style="width: 100%;background: url(/Files/Assets/img/home/sliders/
                                    [% server:value_get_notifications_secondary %]
                                    .
                                    [% server:value_get_notifications_alternate %]
                                    );"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" id="sliderEditDesktopFile" name="image" value="" accept="image/*" />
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
                        <label for="sliderEditMobileFile" class="col-sm-2 col-form-label">[% text:sliders_copy_message_alternate %] [% text:image %][% _(": (Opsiyonel)") %]</label>
                        <div class="col-sm-3">
                            <div class="image-input image-input-outline giveaways-image" style="width:100%;" id="sliderEditMobileImage" data-zonely-image-input="true" style="background-image: none">
                                <div class="image-input-wrapper d-flex align-items-center giveaways-image" style="width: 100%;background: url(/Files/Assets/img/home/sliders/
                                    [% server:value_get_notifications_additional %]
                                    .
                                    [% server:value_get_notifications_extended %]
                                    );"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" id="sliderEditMobileFile" name="image2" value="" accept="image/*" />
                                    <input type="hidden" name="avatar_remove2" />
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

    [% script "Scripts/Sliders/sliders_update.php" bundle="data_table" %]

[% server:end_if_sliders_update %]
