[% server:prepare_csrf %]

[% script "Scripts/Supports/support_quick_answers.php" bundle="runtime" %]

<div id="drawer_quickanswers_list" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_quickanswers_list_button" data-zonely-drawer-close="#drawer_quickanswers_list_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '900px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:latest_quick_answer_records %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_quickanswers_list_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close_x" %]
                    </span>
                </button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <div class="d-flex align-items-center position-relative justify-content-end my-1 gap-3">
                    <button type="button" id="quickanswers_create_button" class="btn btn-light-info">[% text:quick_answer %] [% text:add %]</button>
                    <button id="deleteQuickAnswersSelectedBtn" class="btn btn-light-danger d-none">
                        [% text:selected_delete %] <span id="selectedQuickAnswersCount"></span>
                    </button>
                    <button id="saveQuickAnswersChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                    <div>
                        <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                            [% icon "appeal_object_icon" %]
                        </span>
                        <input type="text" id="latest_quick_answers_search" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                    </div>
                </div>
            </div>
            <table class="table table-row-bordered" id="latest_quick_answers">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th></th>
                        <th>
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                            </div>
                        </th>
                        <th>[% text:avatar %]</th>
                        <th class="min-w-50px">[% text:account %]</th>
                        <th>[% text:title %]</th>
                        <th>[% text:publish_date %]</th>
                        <th class="min-w-100px">[% text:actions %]</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600 align-middle">
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
        </div>
    </div>
</div>
<form action="" id="quickanswersAddForm" method="post" enctype="multipart/form-data">
    <div class="modal fade" tabindex="-1" id="quickanswers_create">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:quick_answer %] [% text:create %]</h5>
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
                            <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:title_enter_secondary %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputName" class="col-sm-2 col-form-label">[% text:content %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaContent" class="form-control form-control-solid" data-toggle="textEditor" name="content" placeholder="[% text:content_enter_alternate %]"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_insert_support_quick_answers_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:publish %]</button>
                </div>
            </div>
        </div>
    </div>
</form>
<div id="quickanswers-update-container"></div>
<div id="quickanswers-copy-container"></div>
<div class="modal fade" id="confirmQuickAnswersDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:selected_categories_delete_want_sure_question %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmQuickAnswersDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="confirmQuickAnswersSaveModal" tabindex="-1" aria-hidden="true">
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
                <button type="button" id="confirmQuickAnswersSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Supports/support_quick_answers.php" bundle="open_modal" %]
