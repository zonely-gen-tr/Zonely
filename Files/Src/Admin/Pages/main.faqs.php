[% server:run_admin_main_faqs %]
[% server:if_get_target_article %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_support_records_alternate %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button class="btn btn-light-warning" id="drawer_supportcenters_add_button">[% text:admin_main_faqs_message %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sondestekmerkezi_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="sondestekmerkezi">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="max-width:0px !important;"></th>
                            <th style="max-width:0px !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% text:avatar %]</th>
                            <th class="min-w-50px">[% text:account %]</th>
                            <th class="min-w-20px">[% text:content %]</th>
                            <th>[% text:category %]</th>
                            <th>[% text:views %]</th>
                            <th>[% text:publish_date %]</th>
                            <th class="min-w-100px">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle">
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                                    <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                    </div>
                </div>
            </div>
        </div>
        <form id="supportcentersForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_supportcenters_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_supportcenters_add_button" data-zonely-drawer-close="#drawer_supportcenters_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_faqs_message %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_supportcenters_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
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
                                <input type="text" id="inputTitle" class="form-control" name="title" placeholder="[% text:title_enter_extended %]">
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
                                                ">
                                                [% server:value_gethelptopics_primary %]
                                            </option>

                                        [% server:end_loop_admin_main_faqs %]

                                    [% server:else_admin_main_faqs %]
                                        <option>[% text:category_not_found_alternate %]</option>

                                    [% server:end_if_admin_main_faqs %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="textareaContent" class="col-sm-2 col-form-label">[% text:content %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContent" data-toggle="textEditor" class="form-control" name="content" placeholder="[% text:announcement_content_enter %]"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                    </div>
                </div>
            </div>
        </form>

        [% script "Scripts/Pages/main.faqs.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:end_if_admin_main_faqs_primary %]
[% server:end_if_admin_main_faqs_secondary %]

[% script "Scripts/Pages/main.faqs.php" bundle="runtime" %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
