[% server:prepare_csrf %]
[% server:if_get_id %]
    [% server:prepare_product_category %]
    <form id="supportCategoryCopyForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" id="support_category_copy" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:category %] [% text:copy %]</h5>
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% text:close %]">[% icon "close_x" %]</button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label" for="supportCategoryCopyName">[% text:category_name %]</label>
                        <input type="text" class="form-control" id="supportCategoryCopyName" name="name" required value="[% server:value_product_category_name %]">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_insert_support_categories_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
[% server:end_support_categories_copy %]
