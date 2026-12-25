[% server:if_get_id %]

    [% script "Scripts/Supportcenter/supportcenter_categories_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product_category %]
    <form action="" id="categoryEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade ze-section-form-modal" tabindex="-1" id="category_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:consultation_sections_update_message %] [% text:edit %]</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row mb-6">
                            <label for="inputName" class="col-sm-2 col-form-label">[% text:section %] [% text:name_placeholder %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputName" class="form-control" name="name" value="
                                    [% server:value_get_product_category %]
                                    " placeholder="[% text:section_name_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputName" class="col-sm-2 col-form-label">[% text:color %]:</label>
                            <div class="col-sm-10">
                                <div class="input-group">
                                    <span class="input-group-text colorpickers">
                                        <input type="text" class="rounded border-0 coloris instance3 w-40px" name="color" value="
                                            [% server:value_get_product_category_primary %]
                                            ">
                                    </span>
                                </div>
                            </div>
                        </div>

                        [% script "Scripts/Supportcenter/supportcenter_categories_update.php" bundle="runtime" %]

                        <div class="form-group row mb-6">
                            <label for="textareaContents" class="col-sm-2 col-form-label">[% text:section %] [% text:content_secondary %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContents"
                                    class="form-control form-control-solid"
                                    data-toggle="textEditor"
                                    name="content"
                                    placeholder="[% text:category_content_enter %]">
                                    [% server:value_get_product_category_secondary %]
                                </textarea>
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:section %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <div class="image-input image-input-outline category-image"
                                    id="image_input"
                                    data-zonely-image-input="true"
                                    style="width:100%; background-image: url('/Files/Assets/img/help/
                                    [% server:value_get_product_category_alternate %]
                                    .
                                    [% server:value_get_product_category_additional %]
                                    ');">
                                    <div class="image-input-wrapper d-flex align-items-center category-image"
                                        style="width: 100%; background: url('/Files/Assets/img/help/
                                        [% server:value_get_product_category_extended %]
                                        .
                                        [% server:value_get_product_category_fallback %]
                                        ');"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="change"
                                        data-bs-toggle="tooltip"
                                        data-bs-dismiss="click"
                                        title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file"
                                            name="image"
                                            accept="image/*" />
                                        <input type="hidden"
                                            name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="cancel"
                                        data-bs-toggle="tooltip"
                                        data-bs-dismiss="click"
                                        title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="remove"
                                        data-bs-toggle="tooltip"
                                        data-bs-dismiss="click"
                                        title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <input type="hidden" value="
                        [% server:request_id %]
                        " name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:value_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:edit %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Supportcenter/supportcenter_categories_update.php" bundle="data_table" %]

[% server:end_if_supportcenter_categories_update %]
