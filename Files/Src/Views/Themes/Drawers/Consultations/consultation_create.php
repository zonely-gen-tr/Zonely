[% server:prepare_csrf %]

[% script "Scripts/Consultations/consultation_create.php" bundle="open_modal" %]

[% server:prepare_product_category %]
    <div class="modal fade" tabindex="-1" id="category_edit" data-zonely-community-create="1">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <form action="" id="categoryEditForm" method="post" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:topic_create %]</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </div>
                </div>
                <div class="modal-body">

                    <div class="form-group row mb-6">
                        <label for="selectCategoryID" class="col-sm-2 col-form-label">[% text:section %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_stmt %]
                            <select id="selectCategoryID"
                                class="form-control selectpicker"
                                data-live-search="true"
                                data-minimum-results-for-search="-1"
                                name="categoryID">
                                <option></option>

                                [% server:run_consultation_create %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputName" class="col-sm-2 col-form-label">[% text:topic_title %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:enter_topic_title %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaDetails" class="col-sm-2 col-form-label">[% text:topic %] [% text:content_secondary %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaContents" class="form-control" name="content" placeholder="[% text:enter_topic_content %]"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_create_consultations_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:create %]</button>
                </div>
            </form>
        </div>
    </div>

[% script "Scripts/Consultations/consultation_create.php" bundle="submit_runtime" %]
[% script "Scripts/Consultations/consultation_create.php" bundle="form_submit" %]
