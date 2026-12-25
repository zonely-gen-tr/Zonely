[% server:if_get_id %]

    [% script "Scripts/Supportcenter/supportcenter_update.php" bundle="drawer_runtime" %]

    [% server:prepare_help %]
    <form id="supportcentersEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_supportcenters_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_supportcenters_edit_button" data-zonely-drawer-close="#drawer_supportcenters_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:supportcenter_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_supportcenters_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputTitle" class="col-sm-2 col-form-label">[% text:title %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputTitle" class="form-control" name="title" placeholder="[% text:title_enter_extended %]" value="
                                [% server:value_get_help_article %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectissue" class="col-sm-2 col-form-label">[% text:category %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_help_topics %]
                            <select id="selectissue" class="form-control" data-toggle="select" data-minimum-results-for-search="-1" name="issue"
                                [% server:value_help_topics %]
                                >

                                [% server:if_help_topics_row_count_0 %]

                                    [% server:loop_foreach_help_topics_as_gethelptopics %]
                                        <option value="
                                            [% server:value_gethelptopics %]
                                            "
                                            [% server:value_get_help_article_primary %]
                                            >
                                            [% server:value_gethelptopics_primary %]
                                        </option>

                                    [% server:end_loop_supportcenter_update %]

                                [% server:else_supportcenter_update %]
                                    <option>[% text:category_not_found_alternate %]</option>

                                [% server:end_if_supportcenter_update %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent123123" class="col-sm-2 col-form-label">[% text:content %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaContent123123" class="form-control" name="content" placeholder="[% text:announcement_content_enter %]">
                                [% server:value_get_help_article_secondary %]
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

    [% script "Scripts/Supportcenter/supportcenter_update.php" bundle="data_table" %]

[% server:end_if_supportcenter_update_primary %]
