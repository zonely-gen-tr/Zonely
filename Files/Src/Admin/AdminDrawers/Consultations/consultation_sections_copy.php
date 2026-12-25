[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Consultations/consultation_sections_copy.php" bundle="open_modal" %]

    [% server:prepare_product_category %]
    <form action="" id="categoryCopyForm" method="post" enctype="multipart/form-data">
        <div class="modal fade ze-section-form-modal" tabindex="-1" id="category_copy">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:consultation_sections_copy_message %]</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row mb-6">
                            <label for="inputName" class="col-sm-2 col-form-label">[% text:section %] [% text:name_placeholder %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputName" class="form-control" name="name" value="
                                    [% server:value_product_category_name %]
                                    " placeholder="[% text:section_name_enter %]">
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="selectCategoryID" class="col-sm-2 col-form-label">[% text:main_section %]:</label>
                            <div class="col-sm-10">
                                <div id="product-categories">

                                    [% server:prepare_product_categories %]
                                    <select id="selectCategoryID"
                                        class="form-control"
                                        data-toggle="select"
                                        data-minimum-results-for-search="-1"
                                        name="categoryID">
                                        <option></option>

                                        [% server:loop_product_categories_as_cat %]

                                        [% server:prepare_full_name %]
                                        <option value="
                                            [% server:value_cat_id %]
                                            "
                                            [% server:value_selected %]
                                            >
                                            [% server:value_full_name %]
                                        </option>

                                        [% server:end_loop_consultation_sections_copy %]
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="textareaContents" class="col-sm-2 col-form-label">[% text:section %] [% text:content_secondary %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContents"
                                    class="form-control form-control-solid"
                                    data-toggle="textEditor"
                                    name="content"
                                    placeholder="[% text:category_content_enter %]">
                                    [% server:value_product_category_content %]
                                </textarea>
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:section %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <div class="image-input image-input-outline category-image"
                                    id="image_input"
                                    data-zonely-image-input="true"
                                    style="width:100%; background-image: url('/Files/Assets/img/consultations/sections/
                                    [% server:value_product_category_image_id %]
                                    .
                                    [% server:value_product_category_image_type %]
                                    ');">
                                    <div class="image-input-wrapper d-flex align-items-center category-image"
                                        style="width: 100%; background: url('/Files/Assets/img/consultations/sections/
                                        [% server:value_product_category_image_id_primary %]
                                        .
                                        [% server:value_product_category_image_type_primary %]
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
                        [% server:value_request_id %]
                        " name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_copy_consultations_sections_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Consultations/consultation_sections_copy.php" bundle="form_submit" %]

    [% server:end_consultation_sections_copy %]
