[% server:if_get_id %]

    [% server:if_messages_only %]
        <div class="ze-consultation-messages-response">[% server:render_topic_messages %]</div>
    [% server:else_messages_only %]

    [% script "Scripts/Consultations/consultation_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="gamesEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_games_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_games_edit_button" data-zonely-drawer-close="#drawer_games_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:topic_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_games_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y">
                    <div class="mb-5 row align-items-center mb-2">
                        <label class="col-3 col-form-label fw-bold text-start">
                            [% text:suggestion_title %]:
                        </label>
                        <div class="col-9">
                            <input type="text" class="form-control form-control-lg form-control-solid" name="issueTitleEdit" placeholder="[% text:title_enter_alternate %]." value="
                                [% server:value_get_notifications %]
                                ">
                        </div>
                    </div>
                    <textarea id="textareaContents2" class="rounded form-control d-none" data-toggle="textEditor" name="issueContentEdit">
                        [% server:value_get_notifications_primary %]
                    </textarea>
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

    [% script "Scripts/Consultations/consultation_update.php" bundle="data_table" %]

    [% server:end_if_messages_only %]
[% server:end_if_consultation_update %]
