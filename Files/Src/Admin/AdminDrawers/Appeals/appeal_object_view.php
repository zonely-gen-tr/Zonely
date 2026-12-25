[% server:prepare_csrf %]

[% style "Styles/Appeals/appeal_object_view.php" %]

[% server:if_get_id %]

    [% server:prepare_answer_id %]
    [% server:if_entry_exists %]

        <div class="modal fade ze-appeal-review" tabindex="-1" id="appealObjectReviewModal">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl">
                <form class="modal-content" action="" id="appealObjectReviewForm" method="post" enctype="multipart/form-data">
                    [% server:value_csrf %]
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:application_viewing %]</h5>
                        <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="p-5 card rounded mb-6 ze-appeal-summary">
                            <div class="ze-appeal-summary-grid">
                                <div>
                                    <div class="fs-6 fw-bold text-muted mb-1">[% text:user_name %]</div>
                                    <div class="fs-5 fw-bolder">
                                        [% server:value_entry_nick %]
                                    </div>
                                </div>
                                <div>
                                    <div class="fs-6 fw-bold text-muted mb-1">[% text:appeal_object_view_message %]</div>
                                    <div class="fs-5 fw-bolder">
                                        [% server:value_entry_form_title %]
                                    </div>
                                </div>
                                <div>
                                    <div class="fs-6 fw-bold text-muted mb-1">[% text:status %]</div>
                                    [% server:value_status_badge %]
                                </div>
                                <div>
                                    <div class="fs-6 fw-bold text-muted mb-1">[% text:date %]</div>
                                    <div class="fs-5 fw-bolder">
                                        [% server:value_entry_created_at %]
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card rounded p-5 mb-6 ze-appeal-answers">
                            <h4 class="mb-5">[% text:questions %]</h4>

                            [% server:loop_qa_as_item %]
                            <div class="ze-appeal-answer-item">
                                <div class="fw-bold fs-6 mb-2 ze-appeal-question">
                                    [% server:value_item_question %]
                                </div>
                                <div class="ze-appeal-answer">
                                    [% server:value_item_answer %]
                                </div>
                            </div>

                            [% server:end_loop_appeal_object_view %]
                        </div>

                        <div class="mb-5">
                            <label for="appealObjectReason" class="form-label">[% text:reason %]:</label>
                            <textarea id="appealObjectReason" class="form-control form-control-solid" data-toggle="textEditor" name="reason" placeholder="[% text:content_enter_secondary %]">
                                [% server:value_support_category_content %]
                            </textarea>
                        </div>

                    </div>
                    <input type="hidden" value="
                        [% server:value_request_id %]
                        " name="id">
                    <input type="hidden" value="
                        [% server:value_request_id_primary %]
                        " name="appeal_id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        <div class="d-flex justify-content-end gap-3">
                            <button type="button"
                                class="btn btn-light-danger"
                                id="rejectAppealBtn"
                                data-id="
                                [% server:value_entry_id %]
                                ">
                                [% text:reject %]
                            </button>
                            <button type="button"
                                class="btn btn-light-primary"
                                id="approveAppealBtn"
                                data-id="
                                [% server:value_entry_id_primary %]
                                ">
                                [% text:approve %]
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        [% script "Scripts/Appeals/appeal_object_view.php" bundle="data_table" %]
        [% script "Scripts/Appeals/appeal_object_view.php" bundle="open_modal" %]

    [% server:else_entry_exists %]
        <div class="alert alert-warning" role="status">[% _("Başvuru bulunamadı veya kaldırılmış.") %]</div>
    [% server:end_entry_exists %]

        [% server:end_appeal_object_view %]
