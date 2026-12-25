[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Broadcasts/broadcast_categories_copy.php" bundle="open_modal" %]

    [% server:prepare_product_category %]
    <form action="" id="categoryCopyForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="category_copy">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:category_alternate %]</h5>
                        <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="tab-content" id="categoryCopyTabContent">
                            <div class="tab-pane fade show active" id="copy-genel-pane" role="tabpanel" aria-labelledby="copy-genel-tab">
                                <div class="form-group row mb-6">
                                    <label for="copyInputName" class="col-sm-2 col-form-label">[% text:category %] [% text:name_placeholder %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text"
                                            id="copyInputName"
                                            class="form-control"
                                            name="name"
                                            value="
                                            [% server:value_broadcasts_category_name %]
                                            "
                                            placeholder="[% text:category_name_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="inputName" class="col-sm-2 col-form-label">[% text:color %]:</label>
                                    <div class="col-sm-10">
                                        <div class="input-group">
                                            <span class="input-group-text colorpickers">
                                                <input type="text" class="rounded border-0 coloris instance3 w-40px" name="color" value="
                                                    [% server:value_broadcasts_category_color %]
                                                    ">
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                [% script "Scripts/Broadcasts/broadcast_categories_copy.php" bundle="runtime" %]

                            </div>
                        </div>
                    </div>

                    <input type="hidden" value="
                        [% server:value_request_id %]
                        " name="id">

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_copy_broadcasts_categories_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Broadcasts/broadcast_categories_copy.php" bundle="form_submit" %]

    [% server:end_broadcast_categories_copy %]
