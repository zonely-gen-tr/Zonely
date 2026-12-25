[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Supports/support_quick_answers_update.php" bundle="open_modal" %]

    [% server:prepare_product_category %]
    <form action="" id="categoryEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="category_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:quick_response %] [% text:edit %]</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row mb-6">
                            <label for="inputName" class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputName" class="form-control" name="name" value="
                                    [% server:value_support_category_title %]
                                    " placeholder="[% text:title_enter_secondary %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputName" class="col-sm-2 col-form-label">[% text:content %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContents" class="form-control form-control-solid" data-toggle="textEditor" name="content" placeholder="[% text:content_enter_secondary %]">
                                    [% server:value_support_category_content %]
                                </textarea>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" value="
                        [% server:value_request_id %]
                        " name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_update_support_quick_answers_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:edit %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Supports/support_quick_answers_update.php" bundle="form_submit" %]

    [% server:end_support_quick_answers_update %]
