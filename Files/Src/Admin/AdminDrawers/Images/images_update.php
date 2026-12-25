[% script "Scripts/Images/images_update.php" bundle="drawer_runtime" %]

<div id="drawer_images_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'920px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:image_update %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_images_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">
                        ...
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_image_row %]
                <div class="alert alert-light-danger mb-0">[% text:image_record_not_found %]</div>

            [% server:else_images_update %]
                <form id="imagesUpdateForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="
                        [% server:value_image_row %]
                        ">
                    <input type="hidden" name="remove_image" value="0" data-image-remove-input>

                    <div class="row g-6 align-items-start">
                        <div class="col-md-12">
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="form-label">[% text:image_name %]</label>
                                    <input type="text" class="form-control" name="name" value="
                                        [% server:value_image_row_primary %]
                                        ">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">[% text:images_update_message %]</label>
                                    <input type="text" class="form-control" name="slug" value="
                                        [% server:value_image_row_secondary %]
                                        ">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">[% text:images_update_message_alternate %]</label>
                                    <div class="d-flex flex-wrap gap-3 align-items-center">
                                        <input type="text" class="form-control form-control-solid image-library-path" value="
                                            [% server:value_image_row_alternate %]
                                            " readonly>
                                        <a href="
                                            [% server:value_image_row_additional %]
                                            " target="_blank" rel="noopener noreferrer" class="btn btn-light-primary">[% text:images_update_message_secondary %]</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    [% server:value_csrf %]
                </form>

            [% server:end_if_images_update %]
        </div>

        [% server:if_image_row_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="imagesUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_images_update_primary %]
    </div>
</div>

[% server:if_image_row_secondary %]

    [% script "Scripts/Images/images_update.php" bundle="form_submit" %]

[% server:end_if_images_update_secondary %]
