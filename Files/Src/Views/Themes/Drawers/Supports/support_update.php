[% server:prepare_csrf %]
[% server:if_get_id %]

    [% style "Styles/Supports/support_update.php" %]

    [% script "Scripts/Supports/support_update.php" bundle="runtime" %]

    [% server:prepare_supports %]
    <form id="supportsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_supports_edit" class="bg-white drawer drawer-end"
            data-zonely-drawer="true" data-zonely-drawer-activate="true"
            data-zonely-drawer-toggle="#drawer_supports_edit_button"
            data-zonely-drawer-close=".drawer_supports_edit_close"
            data-zonely-drawer-overlay="true"
            data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100 support-drawer-card" id="script_product_
                [% server:value_request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:support_viewing %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar gap-3 align-items-center">
                        <span class="support-meta-pill support-category-pill" id="categoryName_
                            [% server:value_request_id_primary %]
                            ">[% text:category %]</span>
                        <span class="support-meta-pill support-date-pill" id="created_at_
                            [% server:value_request_id_secondary %]
                            ">[% text:date %]</span>
                        <span class="support-meta-pill support-status-pill" id="statusText_
                            [% server:value_request_id_tertiary %]
                            ">[% text:status %]</span>

                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary drawer_supports_edit_close" id="drawer_supports_edit_close" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y scroll-y support-messages-scroll" data-zonely-element="messages" id="zonely_drawer_chat_messenger_body">

                    <div class="support-top-row">
                        <div class="support-top-left">
                            <span class="fw-bolder text-uppercase">[% text:title_uppercase %]:</span>
                            <span class="fw-bold">
                                [% server:value_support_title %]
                            </span>
                        </div>

                        <div class="support-top-right">
                            <div class="group">
                                <span class="fw-bolder">[% text:active_staff %]:</span>
                                <span id="activeAgents_
                                    [% server:value_request_id_alternate %]
                                    " class="chips"></span>
                            </div>

                            <div class="group">
                                <span class="fw-bolder">[% text:support_requester_active %]:</span>
                                <span id="activeUser_
                                    [% server:value_request_id_additional %]
                                    " class="chips"></span>
                            </div>
                        </div>
                    </div>

                    <div class="separator my-10"></div>
                    <div id="firstMessageContainer2"></div>
                    <div id="messagesContainer2"></div>
                    <input type="hidden" value="
                        [% server:value_request_id_extended %]
                        " name="id">
                </div>

                <div class="col-12 mb-3 p-6 support-typing-section">
                    <div id="typingBarUser_
                        [% server:value_request_id_fallback %]
                        " class="typing-wrap" aria-live="polite"></div>
                </div>

                <div class="card-footer gap-5">
                    <div class="mb-6 col-12">
                        <select id="selectAnswer_
                            [% server:value_request_id_final %]
                            " class="form-control mb-3" data-toggle="select" data-minimum-results-for-search="-1">

                            [% server:prepare_support_answers %]

                            [% server:if_support_answers_row_count_0 %]
                            <option value="">[% text:a_answer %].</option>

                            [% server:loop_support_answers_as_get_support_answers %]
                            <option value="
                                [% server:value_support_answers_content %]
                                ">
                                [% server:value_support_answers_title %]
                            </option>

                            [% server:end_loop_support_update %]

                            [% server:else_support_update %]
                            <option value="">[% text:ready_answer_not_found %]</option>

                            [% server:end_support_update %]
                        </select>
                        <textarea id="textareaMessage_
                            [% server:value_request_id_current %]
                            " class="form-control" data-toggle="textEditor" name="message" placeholder="[% text:enter_your_message %]"></textarea>
                    </div>

                    [% script "Scripts/Supports/support_update.php" bundle="editor" %]

                    <div class="col-12 d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger drawer_supports_edit_close">[% text:close %]</button>

                        [% server:prepare_csrf_primary %]
                        <div class="gap-5">
                            <span id="banButton_
                                [% server:value_request_id_next %]
                                "></span>
                            <span id="closeButton_
                                [% server:value_request_id_previous %]
                                "></span>
                            <button type="submit" class="btn btn-light-primary">[% text:send_message %]</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Supports/support_update.php" bundle="form_submit" %]

    [% server:end_support_update_primary %]
