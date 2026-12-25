[% server:if_get_id %]

    [% script "Scripts/Specialpages/specialpages_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="specialpagesEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_specialpages_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_specialpages_edit_button" data-zonely-drawer-close="#drawer_specialpages_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:specialpages_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_specialpages_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputTitle" class="col-sm-2 col-form-label">[% text:page_name %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="inputTitle" class="form-control" name="name" value="
                                [% server:value_get_notifications %]
                                " placeholder="[% text:page_name_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">[% text:seo %]:</label>
                        <div class="col-sm-10">
                            <input class="form-control form-control-solid" name="tags" value="
                                [% server:value_get_notifications_primary %]
                                " id="zonely_tagify_24" />
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaDetails3" class="col-sm-2 col-form-label">[% text:page %] [% text:content_secondary %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaDetails3" class="form-control" data-toggle="textEditor" name="contents" placeholder="[% text:page_content_enter_alternate %]">
                                [% server:value_get_notifications_secondary %]
                            </textarea>
                        </div>
                    </div>
                </div>
                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Specialpages/specialpages_update.php" bundle="data_table" %]

[% server:end_if_specialpages_update %]
