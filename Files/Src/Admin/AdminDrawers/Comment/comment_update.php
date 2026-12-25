[% server:if_get_id %]

    [% script "Scripts/Comment/comment_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="commentsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_comments_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_comments_edit_button" data-zonely-drawer-close="#drawer_comments_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:comment_viewing %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar gap-3">
                        <span class="badge badge-pill badge-primary" data-toggle="tooltip" data-placement="top" data-original-title="[% _("Tarih") %]">
                            [% server:value_get_support %]
                        </span>

                        [% server:if_get_support_status_0 %]
                            <span class="badge badge-pill badge-danger" data-toggle="tooltip" data-placement="top" data-original-title="[% text:status %]">[% text:comment_copy_message %]</span>

                        [% server:else_comment_update %]
                            <span class="badge badge-pill badge-success" data-toggle="tooltip" data-placement="top" data-original-title="[% text:status %]">[% text:comment_copy_message_alternate %]</span>

                        [% server:end_if_comment_update %]
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_comments_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="scroll-y me-n5 pe-5" data-zonely-element="messages" data-zonely-scroll="true" data-zonely-scroll-height="auto" id="zonely_drawer_chat_messenger_body" style="height: 450px;">
                        <p class="fw-bolder text-uppercase">[% text:title_uppercase %]:
                            [% server:value_get_broadcasts %]
                        </p>
                        <div class="separator my-10"></div>

                        [% server:prepare_avatar_html %]
                    </div>
                </div>
                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]

                    [% server:if_get_broadcasts_comment_status_0 %]
                        <button type="submit" class="btn btn-light-primary" id="buttonSubmit" name="updatebroadcastscomments">[% text:approve %]</button>

                    [% server:else_comment_update_primary %]
                        <button type="submit" class="btn btn-light-warning" id="buttonDelete" name="updatebroadcastscomments">[% text:comment_update_message %]</button>

                    [% server:end_if_comment_update_primary %]
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Comment/comment_update.php" bundle="data_table" %]

[% server:end_if_comment_update_secondary %]
