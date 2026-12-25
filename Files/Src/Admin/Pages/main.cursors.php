[% server:prepare_csrf %]

[% script "Scripts/Pages/main.cursors.php" bundle="runtime" %]

[% style "Styles/Pages/main.cursors.php" %]

<div class="d-none" id="cursorAssetsDeleteTokenWrap">
    [% server:value_csrf %]
</div>

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_main_cursors_message %]</h3>

        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_cursor_assets_add_button">
                    [% text:admin_main_cursors_message_alternate %] [% text:add %]
                </button>

                <button id="deleteSelectedCursorAssetsBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCursorAssetsCount"></span>
                </button>

                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>

                    <input type="text" id="cursorAssetsSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="cursorAssetsTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllCursorAssetsCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-240px">[% text:admin_main_cursors_message_alternate %]</th>
                    <th class="min-w-160px">[% text:type %]</th>
                    <th class="min-w-140px">[% text:status %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-160px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="confirmCursorAssetsDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:sure_question %]</h1>
                                    <div class="text-muted fw-bold fs-3" id="cursorAssetsDeleteConfirmText">
                                        [% text:selected_records %]
                                    </div>
                                </div>

                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">
                                        [% text:cancel_alternate %]
                                    </button>

                                    <button type="button" id="confirmCursorAssetsDeleteBtn" class="btn btn-light-danger">
                                        [% text:delete %]
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="cursorAssetsCreateForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_cursor_assets_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_cursor_assets_add_button"
        data-zonely-drawer-close="#drawer_cursor_assets_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '980px'}">

        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">
                            [% text:admin_main_cursors_add %]
                        </a>
                    </div>
                </div>

                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_cursor_assets_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
                <div class="row g-6 align-items-start">
                    <div class="col-md-7">
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label">[% text:name_alternate %]</label>
                                <input type="text" class="form-control" name="name" placeholder="[% text:admin_main_cursors_message_secondary %]">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">[% text:cursors_update_message %]</label>
                                <select class="form-select" name="cursor_type">

                                    [% server:loop_foreach_cursor_type_meta_as_cursor_type_key_cursor_type_item %]
                                        <option value="
                                            [% server:value_cursor_type_key %]
                                            ">
                                            [% server:value_cursor_type_item %]
                                        </option>

                                    [% server:end_loop_admin_main_cursors %]
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">[% text:cursors_update_message_alternate %]</label>
                                <input type="number" step="1" min="0" max="128" class="form-control" name="hotspot_x" value="0">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">[% text:cursors_update_message_secondary %]</label>
                                <input type="number" step="1" min="0" max="128" class="form-control" name="hotspot_y" value="0">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label d-block">[% text:active %]</label>
                                <label class="form-check form-switch form-check-custom form-check-solid">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                    <span class="form-check-label ms-3">
                                        [% text:active_alternate %]
                                    </span>
                                </label>
                            </div>

                            <div class="col-md-12">
                                <div class="fs-7 text-muted">
                                    [% text:or_recommended_or_before_result %]
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="form-group row mb-0 d-flex justify-content-end">
                            <div class="col-sm-12">
                                <div id="image_input_cursor_assets_create"
                                    class="image-input image-input-outline"
                                    style="width:100%;"
                                    data-zonely-image-input="true"
                                    data-cursor-image-input
                                    data-initial-image=""
                                    data-empty-image="
                                    [% server:value_cursor_empty_image %]
                                    ">

                                    <div class="image-input-wrapper d-flex align-items-center bg-light"
                                        style="width: 100%; height: 280px; background-image: url('
                                        [% server:value_cursor_empty_image_primary %]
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
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">
                    [% text:close %]
                </button>

                <div class="d-flex gap-3">
                    [% server:value_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">
                        [% text:upload %]
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="cursor-assets-update-container"></div>

[% script "Scripts/Pages/main.cursors.php" bundle="data_table" %]
