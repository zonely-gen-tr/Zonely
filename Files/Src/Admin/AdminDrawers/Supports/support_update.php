[% server:prepare_csrf %]
[% server:if_get_id %]

    [% style "Styles/Supports/support_user_update.php" %]
    [% script "Scripts/Supports/support_update.php" bundle="runtime" %]
    [% server:prepare_supports %]

    <form id="supportsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_supports_edit" [% server:support_panel_attributes %]>
            <div class="card rounded-0 w-100 support-drawer-card admin-support-ticket" id="script_product_[% server:value_request_id %]">
                <header class="card-header support-ticket-header">
                    <div class="support-ticket-heading">
                        <p class="support-ticket-reference">[% text:support_viewing %]</p>
                        <h2 id="supporttitle_[% server:value_request_id %]">[% server:value_support_title %]</h2>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary"
                            id="drawer_supports_edit_close" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">[% icon "close_x" %]</span>
                        </button>
                    </div>
                </header>

                <div class="support-ticket-layout">
                    <aside class="support-ticket-details" aria-label="[% _("Talep bilgileri") %]">
                        <h3>[% _("Talep bilgileri") %] <span class="support-ticket-id">#[% server:value_request_id %]</span></h3>
                        <div class="support-ticket-owner">
                            <span>[% _("Talebi açan") %]</span>
                            [% server:render_support_requester %]
                        </div>
                        <dl class="support-ticket-meta">
                            <dt>[% text:category %]</dt><dd id="categoryName_[% server:value_request_id_primary %]">—</dd>
                            <dt>[% text:date %]</dt><dd id="created_at_[% server:value_request_id_secondary %]">—</dd>
                            <dt>[% text:status %]</dt><dd id="statusText_[% server:value_request_id_tertiary %]">—</dd>
                        </dl>
                    <div class="support-top-right support-ticket-presence">
                        <div class="group">
                            <span>[% text:active_staff %]</span>
                            <span id="activeAgents_[% server:value_request_id_alternate %]" class="chips"></span>
                        </div>
                        <div class="group">
                            <span>[% _("Kullanıcının durumu") %]</span>
                            <span id="activeUser_[% server:value_request_id_additional %]" class="chips"></span>
                        </div>
                    </div>
                    </aside>
                <div class="support-ticket-thread">
                <div class="card-body scroll-y support-messages-scroll" data-zonely-element="messages"
                    id="zonely_drawer_chat_messenger_body" role="region" aria-label="[% text:message %]" tabindex="0">
                    <div id="firstMessageContainer2">[% server:value_initial_support_message %]</div>
                    <div id="messagesContainer2"></div>
                    <input type="hidden" name="id" value="[% server:value_request_id_extended %]">
                </div>

                <div class="support-typing-section">
                    <div id="typingBarUser_[% server:value_request_id_fallback %]" class="typing-wrap" aria-live="polite"></div>
                </div>

                <div class="card-footer support-compose-footer">
                    <div class="support-compose-editor">
                        <div class="support-compose-heading">
                            <label for="textareaMessage_[% server:value_request_id_current %]">[% text:message %]</label>
                            [% server:prepare_support_answers %]
                            [% server:if_support_answers_row_count_0 %]
                            <div class="support-quick-answer">
                                <select id="selectAnswer_[% server:value_request_id_final %]" class="form-select"
                                    aria-label="[% text:a_answer %]" data-toggle="select" data-minimum-results-for-search="-1">
                                    <option value="">[% text:a_answer %]</option>
                                    [% server:loop_support_answers_as_get_support_answers %]
                                    <option value="[% server:value_support_answers_content %]">[% server:value_support_answers_title %]</option>
                                    [% server:end_loop_support_update %]
                                </select>
                            </div>
                            [% server:end_support_update %]
                        </div>
                        <textarea id="textareaMessage_[% server:value_request_id_current %]" class="form-control"
                            data-toggle="textEditor" name="message" aria-label="[% text:message %]"
                            placeholder="[% text:enter_your_message %]"></textarea>
                    </div>

                    [% script "Scripts/Supports/support_update.php" bundle="editor" %]

                    <div class="support-compose-actions">
                        <div class="support-compose-actions-left">
                            <button type="button" class="btn btn-light" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                        </div>

                        [% server:prepare_csrf_primary %]
                        <div class="support-compose-actions-right">
                            <span id="banButton_[% server:value_request_id_next %]"></span>
                            <span id="closeButton_[% server:value_request_id_previous %]"></span>
                            <button type="submit" class="btn btn-light-primary support-submit-button">
                                <span data-support-button-label>[% text:send_message %]</span>
                            </button>
                        </div>
                    </div>
                </div>
                </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Supports/support_update.php" bundle="form_submit" %]
[% server:end_support_update_primary %]
