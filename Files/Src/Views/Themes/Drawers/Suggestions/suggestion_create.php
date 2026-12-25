[% server:prepare_csrf %]

[% script "Scripts/Suggestions/suggestion_create.php" bundle="open_modal" %]

[% server:prepare_product_category %]
    <div class="modal fade" tabindex="-1" id="category_edit" data-zonely-community-create="1">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <form action="" id="categoryEditForm" method="post" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:create_suggestion %]</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="form-group row mb-6">
                        <label for="selectCategory" class="col-sm-2 col-form-label">[% text:category %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_support_categories %]
                            <select class="form-select" data-control="select2" name="categoryID" data-placeholder="[% text:category_choose_data_placeholder %]."
                                [% server:value_support_categories %]
                                >

                                [% server:if_support_categories_row_count_0 %]

                                [% server:loop_support_categories_as_get_support_categories %]
                                <option value="
                                    [% server:value_support_categories_id %]
                                    ">
                                    [% server:value_support_categories_name %]
                                </option>

                                [% server:end_loop_suggestion_create %]

                                [% server:else_suggestion_create %]
                                <option>[% text:category_not_found_alternate %]</option>

                                [% server:end_suggestion_create %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputName" class="col-sm-2 col-form-label">[% text:suggestion_title %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:suggestion_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaDetails" class="col-sm-2 col-form-label">[% text:suggestion_content %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaContents" class="form-control" name="content" placeholder="[% text:content_enter %]"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_create_suggestions_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:create %]</button>
                </div>
            </form>
        </div>
    </div>

[% script "Scripts/Consultations/consultation_create.php" bundle="submit_runtime" %]
[% script "Scripts/Suggestions/suggestion_create.php" bundle="form_submit" %]
