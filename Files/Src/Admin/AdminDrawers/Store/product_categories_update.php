[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Store/product_categories_update.php" bundle="open_modal" %]

    [% server:prepare_product_category %]

    [% server:prepare_zonely_data %]

    <form action="" id="categoryEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="category_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:category %] [% text:edit %]</h5>
                        <button type="button"
                            class="btn btn-icon btn-sm btn-active-light-primary ms-2"
                            data-bs-dismiss="modal"
                            aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "auction_servers_update_close_x" %]
                            </span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <ul class="nav nav-tabs mb-4"
                            style="border-bottom:0px !important;"
                            id="categoryEditTab"
                            role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active btn btn-active-light btn-color-muted"
                                    id="edit-genel-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#edit-genel-pane"
                                    type="button"
                                    role="tab"
                                    aria-controls="edit-genel-pane"
                                    aria-selected="true">
                                    [% text:general %]
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link btn btn-active-light btn-color-muted"
                                    id="edit-zonely-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#edit-zonely-pane"
                                    type="button"
                                    role="tab"
                                    aria-controls="edit-zonely-pane"
                                    aria-selected="false">
                                    [% _("GUI") %]
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="categoryEditTabContent">

                            <div class="tab-pane fade show active"
                                id="edit-genel-pane"
                                role="tabpanel"
                                aria-labelledby="edit-genel-tab">
                                <div class="form-group row mb-6">
                                    <label for="inputName" class="col-sm-2 col-form-label">[% text:category %] [% text:name_placeholder %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text"
                                            id="inputName"
                                            class="form-control"
                                            name="name"
                                            value="
                                            [% server:value_product_category_name %]
                                            "
                                            placeholder="[% text:category_name_enter %]">
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="selectCategoryID" class="col-sm-2 col-form-label">[% text:main_category %]:</label>
                                    <div class="col-sm-10">
                                        <div id="product-categories">

                                            [% server:prepare_stmt %]
                                            <select name="categoryID"
                                                class="form-select form-select-solid product-select"
                                                data-control="select2">
                                                <option></option>

                                                [% server:run_product_categories_update %]
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="textareaContents" class="col-sm-2 col-form-label">[% text:category %] [% text:content_secondary %]:</label>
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
                                    <label for="fileImage" class="col-sm-2 col-form-label">[% text:category %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                                    <div class="col-sm-3">
                                        <div class="image-input image-input-outline category-image"
                                            id="image_input"
                                            data-zonely-image-input="true"
                                            style="width:100%; background-image: url('/Files/Assets/img/store/categories/[% server:value_product_category_image_id %].[% server:value_product_category_image_type %]');">
                                            <div class="image-input-wrapper d-flex align-items-center category-image"
                                                style="width: 100%; background: url('/Files/Assets/img/store/categories/[% server:value_product_category_image_id_primary %].[% server:value_product_category_image_type_primary %]');"></div>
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

                            <div class="tab-pane fade"
                                id="edit-zonely-pane"
                                role="tabpanel"
                                aria-labelledby="edit-zonely-tab">
                                <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        name="zonely[showInGame]"
                                        id="editZonelyShowInGame
                                        [% server:value_request_id %]
                                        "
                                        [% server:value_show_in_game %]
                                        >
                                    <label class="form-check-label" for="editZonelyShowInGame
                                        [% server:value_request_id_primary %]
                                        ">[% text:show_alternate %]</label>
                                </div>

                                <div id="editZonelyContent
                                    [% server:value_request_id_secondary %]
                                    " style="display:
                                    [% server:value_show_in_game_primary %]
                                    ;">

                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:title %]</label>
                                        <div class="col-sm-10">
                                            <input type="text"
                                                name="zonely[title]"
                                                class="form-control"
                                                placeholder="[% text:title_enter %]"
                                                value="
                                                [% server:value_zonely_title %]
                                                ">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:description %]</label>
                                        <div class="col-sm-10">
                                            <textarea name="zonely[description]"
                                                class="form-control"
                                                rows="3"
                                                placeholder="[% text:auction_servers_message %]">
                                                [% server:value_zonely_desc %]
                                            </textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:auction_servers_message_alternate %]</label>
                                        <div class="col-sm-10">
                                            <select name="zonely[icon]"
                                                id="editZonelyIconSelect
                                                [% server:value_request_id_tertiary %]
                                                "
                                                class="form-control zonely-select"
                                                style="width: 100%;">
                                                <option value="">[% text:a_item_select %]</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:model_id_optional_linked %]</label>
                                        <div class="col-sm-10">
                                            <input type="text"
                                                name="zonely[modelId]"
                                                class="form-control"
                                                placeholder="[% text:model_id_enter %]"
                                                value="
                                                [% server:value_zonely_model_id %]
                                                ">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="id" value="
                        [% server:value_request_id_alternate %]
                        ">

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_update_product_categories_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:edit %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Store/product_categories_update.php" bundle="search" %]

    [% script "Scripts/Store/product_categories_update.php" bundle="form_submit" %]

    [% server:end_product_categories_update %]
