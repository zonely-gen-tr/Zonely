[% server:prepare_csrf %]

[% style "Styles/Pages/main.images.php" %]

<div class="d-none" id="imagesDeleteTokenWrap">
    [% server:value_csrf %]
</div>

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:image_other %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_images_add_button">[% text:image %] [% text:add %]</button>
                <button id="deleteSelectedImagesBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedImagesCount"></span>
                </button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="imagesSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="imagesTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllImagesCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-260px">[% text:image %]</th>
                    <th class="min-w-180px">[% text:file_extended %]</th>
                    <th class="min-w-260px">[% text:link %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-160px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="confirmImagesDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:sure_question %]</h1>
                                    <div class="text-muted fw-bold fs-3" id="imagesDeleteConfirmText">[% text:selected_images %]</div>
                                </div>
                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                    <button type="button" id="confirmImagesDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="imagesCreateForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_images_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_images_add_button"
        data-zonely-drawer-close="#drawer_images_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '920px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:image_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_images_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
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
                                <label class="form-label">[% text:image_name %]</label>
                                <input type="text" class="form-control" name="name" placeholder="[% text:main_page %]">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">[% text:images_update_message %]</label>
                                <input type="text" class="form-control" name="slug" placeholder="[% text:main_page_alternate %]">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="form-group row mb-0 d-flex justify-content-end">
                            <div class="col-sm-12">
                                <div id="image_input_images_create"
                                    class="image-input image-input-outline"
                                    style="width:100%;"
                                    data-zonely-image-input="true"
                                    data-image-library-input
                                    data-initial-image="">
                                    <div class="image-input-wrapper d-flex align-items-center bg-light"
                                        style="width: 100%; height: 280px;"></div>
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
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <div class="d-flex gap-3">
                    [% server:value_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:upload %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="images-update-container"></div>

[% script "Scripts/Pages/main.images.php" bundle="data_table" %]
