[% server:if_get_id_get_type %]

    [% script "Scripts/Banneds/banneds_update.php" bundle="drawer_runtime" %]

    [% server:if_strpos_get_type_ban_false_banneds_db_prepare_select_from_punishme %]
    <form id="bannedsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_banneds_edit" class="bg-white drawer drawer-end ze-punishment-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_banneds_edit_button" data-zonely-drawer-close="#drawer_banneds_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:edit_tertiary %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_banneds_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">

                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">[% text:user %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-select form-select-transparent" name="user" data-placeholder="..." id="zonely_docs_select2_users_
                                [% server:request_id_primary %]
                                ">
                                <option></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent" class="col-sm-2 col-form-label">[% text:banneds_copy_message %] [% text:content_secondary %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaContent" class="form-control" data-toggle="textEditor" name="bannedReason" placeholder="[% text:enter_alternate %]">
                                [% server:value_listeners_list %]
                            </textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="inputmethod" class="col-sm-2 col-form-label">[% text:banneds_copy_message_alternate %]:</label>
                        <div class="col-sm-10">
                            <div class="btn-group ze-punishment-methods" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">
                                <div class="ze-punishment-method-column">
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:value_listeners_list_primary %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method"
                                            [% server:value_listeners_list_secondary %]
                                            value="1" />
                                        [% text:normal_ban %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:value_listeners_list_alternate %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method"
                                            [% server:value_listeners_list_additional %]
                                            value="2" />
                                        [% text:ip_ban %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:value_listeners_list_extended %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="3"
                                            [% server:value_listeners_list_fallback %]
                                            />
                                        [% text:hwid_ban %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:value_listeners_list_final %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="4"
                                            [% server:value_listeners_list_detail %]
                                            />
                                        [% text:normal_mute %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:value_listeners_list_summary %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="5"
                                            [% server:value_listeners_list_current %]
                                            />
                                        [% text:ip_mute %]
                                    </label>
                                </div>
                                <div class="ze-punishment-method-column">
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:value_listeners_list_next %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="6"
                                            [% server:value_listeners_list_previous %]
                                            />
                                        [% text:hwid_mute %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:additional_value_listeners_list %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="7"
                                            [% server:extended_additional_value_listeners_list %]
                                            />
                                        [% text:normal_alert %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:extended_extended_additional_value_listeners_list %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="8"
                                            [% server:extended_extended_extended_additional_value_listeners_list %]
                                            />
                                        [% text:ip_alert %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark
                                        [% server:extended_extended_extended_extended_additional_value_listeners_list %]
                                        " data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="9"
                                            [% server:extended_extended_extended_extended_extended_additional_value_listeners_list %]
                                            />
                                        [% text:hwid_alert %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="10" />
                                        [% text:kick %]
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration %]:</label>
                        <div class="col-sm-10">
                            <select id="selectDurationStatus_
                                [% server:request_id_secondary %]
                                " class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-duration-toggle="true">
                                <option value="0"
                                    [% server:extended_extended_extended_extended_extended_extended_additional_value_listeners_list %]
                                    >[% text:permanent %]</option>
                                <option value="1"
                                    [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_listeners_list %]
                                    >[% text:limited %]</option>
                            </select>
                        </div>
                    </div>

                    <div id="durationBlock_
                        [% server:request_id_alternate %]
                        " class="form-group row mb-6" style="
                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_listeners_list %]
                        ">
                        <div class="col-sm-10 offset-sm-2">
                            <input type="text" id="inputDuration" class="form-control form-control-solid w-100" name="duration" placeholder="[% text:example_ten_minutes %]" value="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_listeners_list %]
                                    ">
                        </div>
                    </div>

                </div>
                <input type="hidden" value="
                    [% server:request_id_additional %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Banneds/banneds_update.php" bundle="data_table" %]

[% server:end_if_banneds_update %]
