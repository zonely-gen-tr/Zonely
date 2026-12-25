[% script "Scripts/Cursors/cursors_update.php" bundle="runtime" %]

[% script "Scripts/Cursors/cursors_update.php" bundle="drawer_runtime" %]

<div id="drawer_cursors_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'980px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">
                        [% text:update_extended %]
                    </a>
                </div>
            </div>

            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_cursors_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_cursor_row %]
                <div class="alert alert-light-danger mb-0">
                    [% text:record_not_found %]
                </div>

            [% server:else_cursors_update %]
                <form id="cursorsUpdateForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="
                        [% server:value_cursor_row %]
                        ">
                    <input type="hidden" name="remove_image" value="0" data-cursor-remove-input>

                    <div class="row g-6 align-items-start">
                        <div class="col-md-7">
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="form-label">[% text:name_alternate %]</label>
                                    <input type="text"
                                        class="form-control"
                                        name="name"
                                        value="
                                        [% server:value_cursor_row_primary %]
                                        ">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">[% text:cursors_update_message %]</label>
                                    <select class="form-select" name="cursor_type">

                                        [% server:loop_foreach_cursor_type_meta_as_cursor_type_key_cursor_type_item %]
                                            <option value="
                                                [% server:value_cursor_type_key %]
                                                "
                                                [% server:value_cursor_row_secondary %]
                                                >
                                                [% server:value_cursor_type_item %]
                                            </option>

                                        [% server:end_loop_cursors_update %]
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">[% text:cursors_update_message_alternate %]</label>
                                    <input type="number"
                                        step="1"
                                        min="0"
                                        max="128"
                                        class="form-control"
                                        name="hotspot_x"
                                        value="
                                        [% server:value_cursor_row_alternate %]
                                        ">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">[% text:cursors_update_message_secondary %]</label>
                                    <input type="number"
                                        step="1"
                                        min="0"
                                        max="128"
                                        class="form-control"
                                        name="hotspot_y"
                                        value="
                                        [% server:value_cursor_row_additional %]
                                        ">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label d-block">[% text:active %]</label>
                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                        <input type="hidden" name="is_active" value="0">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            name="is_active"
                                            value="1"
                                            [% server:value_cursor_row_extended %]
                                            >
                                        <span class="form-check-label ms-3">
                                            [% text:active_alternate %]
                                        </span>
                                    </label>
                                </div>

                                <div class="col-md-12">
                                    <div class="alert alert-light-info mb-0" data-cursor-type-note></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group row mb-0 d-flex justify-content-end">
                                <div class="col-sm-12">
                                    <div id="image_input_cursors_update_
                                        [% server:value_cursor_row_fallback %]
                                        "
                                        class="image-input image-input-outline"
                                        style="width:100%;"
                                        data-zonely-image-input="true"
                                        data-cursor-image-input
                                        data-initial-image="
                                        [% server:value_cursor_row_final %]
                                        "
                                        data-empty-image="
                                        [% server:value_cursor_empty_image %]
                                        ">

                                        <div class="image-input-wrapper d-flex align-items-center bg-light"
                                            style="width: 100%; height: 280px; background-image: url('
                                            [% server:value_preview_image %]
                                            '); background-size: cover; background-position: center;">
                                        </div>

                                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-zonely-image-input-action="change">
                                            <i class="fa fa-edit"></i>
                                            <input type="file" name="image_file" accept="image/*" hidden />
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-zonely-image-input-action="cancel">
                                            <i class="fa fa-trash"></i>
                                        </span>

                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-zonely-image-input-action="remove">
                                            <i class="fa fa-remove"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    [% server:value_csrf %]
                </form>

            [% server:end_if_cursors_update %]
        </div>

        [% server:if_cursor_row_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">
                    [% text:close %]
                </button>

                <button type="submit" form="cursorsUpdateForm" class="btn btn-light-primary">
                    [% text:update_alternate %]
                </button>
            </div>

        [% server:end_if_cursors_update_primary %]
    </div>
</div>

[% server:if_cursor_row_secondary %]

    [% script "Scripts/Cursors/cursors_update.php" bundle="form_submit" %]

[% server:end_if_cursors_update_secondary %]
