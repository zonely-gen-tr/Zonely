[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Consultations/consultation_messages.php" bundle="open_modal" %]

    [% server:prepare_zonely %]
    <form action="" id="messagesEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="messages_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:message_edit %]</h5>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </div>
                    </div>
                    <div class="modal-body">

                        [% server:prepare_account_info %]
                        <div class="form-group row mb-6">
                            <label for="inputname" class="col-sm-2 col-form-label">[% text:message_author %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10">
                                <select class="form-select form-select-transparent" data-zonely-select2="true" name="user" data-placeholder="
                                    [% server:value_account_info_nick %]
                                    " id="zonely_docs_select2_users_
                                    [% server:value_request_id %]
                                    ">
                                    <option></option>
                                    <option value="
                                        [% server:value_check_issue_messages_user_id %]
                                        " selected>
                                        [% server:value_account_info_nick_primary %]
                                    </option>
                                </select>
                            </div>
                        </div>
                        <textarea id="textareaContents" class="rounded form-control d-none" data-toggle="textEditor" name="message">
                            [% server:value_check_issue_messages_message %]
                        </textarea>
                    </div>
                    <input type="hidden" value="
                        [% server:value_request_id_primary %]
                        " name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_update_consultations_messages_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:edit %]</button>
                    </div>
                </div>
            </div>
        </div>

    </form>

    [% script "Scripts/Consultations/consultation_messages.php" bundle="form_submit" %]

    [% server:end_consultation_messages %]
