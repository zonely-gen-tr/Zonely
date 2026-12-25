[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Users/user_chat_messages_update.php" bundle="runtime" %]

    [% server:prepare_check_message %]

    [% server:if_get_check_message_sender_id_get_account_id %]
    <form id="messagesEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_messages_update" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-direction="end" data-zonely-drawer-toggle="#drawer_messages_update_button" data-zonely-drawer-close="#drawer_messages_update_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:value_request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:message_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_messages_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="mb-5 row align-items-center mb-2">
                        <label class="col-3 col-form-label fw-bold text-start text-lg-end">[% text:title %]:</label>
                        <div class="col-9">
                            <input type="text" class="form-control form-control-lg form-control-solid" name="messageTitleEdit" placeholder="[% text:title_enter_tertiary %]" value="
                                [% server:value_check_message_title %]
                                ">
                        </div>
                    </div>
                    <textarea id="textareaContents2_
                        [% server:value_request_id_primary %]
                        " class="rounded form-control d-none" name="messageContentEdit">
                        [% server:value_check_message_content %]
                    </textarea>
                </div>
                <input type="hidden" value="
                    [% server:value_request_id_secondary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Users/user_chat_messages_update.php" bundle="form_submit" %]

    [% server:end_user_chat_messages_update %]
    [% server:end_user_chat_messages_update_primary %]
