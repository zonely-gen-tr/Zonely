[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Broadcasts/broadcast_categories_update.php" bundle="open_modal" %]

    [% server:prepare_product_category %]

    <form action="" id="categoryEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="category_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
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

                        <div class="form-group row mb-6">
                            <label for="inputName" class="col-sm-2 col-form-label">[% text:category %] [% text:name_placeholder %]:</label>
                            <div class="col-sm-10">
                                <input type="text"
                                    id="inputName"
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

                        [% script "Scripts/Broadcasts/broadcast_categories_update.php" bundle="runtime" %]

                    </div>

                    <input type="hidden" name="id" value="
                        [% server:value_request_id %]
                        ">

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_update_broadcasts_categories_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:edit %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Broadcasts/broadcast_categories_update.php" bundle="form_submit" %]

    [% server:end_broadcast_categories_update %]
