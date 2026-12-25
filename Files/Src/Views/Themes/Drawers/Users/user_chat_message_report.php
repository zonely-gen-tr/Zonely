[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Users/user_chat_message_report.php" bundle="runtime" %]

    [% server:prepare_check_message %]
    <form id="messagesReportForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_messages_report" class="bg-white drawer drawer-start" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-direction="start" data-zonely-drawer-toggle="#drawer_messages_report_button" data-zonely-drawer-close="#drawer_messages_report_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:value_request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:message_report %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <div class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_messages_report_close">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-5">
                        <label for="selectCategory" class="col-sm-3 col-form-label">[% text:category %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select" data-control="select2" name="messageReportCategory" data-placeholder="[% text:select_category %]" tabindex="-1" aria-hidden="true" data-select2-id="select2-data-12-8dtj">
                                <option value="
                                    [% server:value_report_category_insult %]
                                    " data-select2-id="select2-data-25-4uif">
                                    [% text:insult %]
                                </option>
                                <option value="
                                    [% server:value_report_category_spam %]
                                    " data-select2-id="select2-data-26-8jlm">
                                    [% text:spam_usage %]
                                </option>
                                <option value="
                                    [% server:value_report_category_flood %]
                                    " data-select2-id="select2-data-27-6b49">
                                    [% text:flood_usage %]
                                </option>
                                <option value="
                                    [% server:value_report_category_other %]
                                    " data-select2-id="select2-data-27-6b49">
                                    [% text:other %]
                                </option>
                            </select>
                        </div>
                    </div>
                    <label for="basic-url" class="form-label mt-6">
                        [% text:report_summary %]:
                    </label>
                    <div class="input-group input-group-solid mb-5">
                        <textarea class="form-control" name="messageContentReport" aria-label="With textarea"></textarea>
                    </div>
                </div>
                <input type="hidden" value="
                    [% server:value_request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-light-danger" id="drawer_messages_report_close">[% text:close %]</a>

                    [% server:prepare_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:report %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Users/user_chat_message_report.php" bundle="form_submit" %]

    [% server:end_user_chat_message_report %]
