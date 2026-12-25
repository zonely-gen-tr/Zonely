[% server:prepare_csrf %]

[% style "Styles/Updates/product_update_view.php" %]

[% server:if_get_id %]

    [% script "Scripts/Updates/product_update_view.php" bundle="open_modal" %]

    [% server:prepare_product_category %]
    <form action="" id="updatesEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="updates_edit">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content shadow-none">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            [% server:value_gremory_products_name %]
                            - [% text:updates %] -
                            [% server:value_gremory_products_version %]
                            [% text:version_label %]</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% _("Close") %]">
                            <span class="svg-icon svg-icon-2x">

                                [% icon "close_x" %]
                            </span>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <div class="d-flex justify-content-around align-items-center">
                                    <img class="lozad" data-src="/Files/Assets/img/store/products/
                                        [% server:value_gremory_products_image_id %]
                                        ">
                                    <div class="card bg-dark py-1">
                                        <div class="card-body">
                                            <p class=" mb-1" style="font-size:20px;color:white;">
                                                [% server:value_gremory_products_content %]
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="card shadow-none">
                                    <div class="card-body bg-light">
                                        <h3 class="fw-bolder fs-1 mb-1">
                                            <p class="text-gray-800">
                                                [% server:value_gremory_products_name_primary %]
                                                <span class="badge badge-dark" style="font-size:20px;margin-top:5px;">
                                                    [% server:value_gremory_products_version_primary %]
                                                </span></p>
                                        </h3>
                                        <div class="fs-7">
                                            <p>
                                                [% server:value_gremory_products_details %]
                                            </p>
                                        </div>
                                    </div>
                                    <input type="hidden" value="
                                        [% server:value_request_id %]
                                        " name="id">
                                    <div class="card-footer bg-light">

                                        [% script "Scripts/Updates/product_update_view.php" bundle="runtime" %]

                                        [% server:prepare_csrf_primary %]
                                        <button type="submit" name="updatesDownloadsIssue" class="col-12 btn btn-lg btn-primary">
                                            [% text:download_alternate %]
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:previously %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div id="updates-download-container"></div>

    [% script "Scripts/Updates/product_update_view.php" bundle="form_submit" %]

    [% server:end_product_update_view %]
