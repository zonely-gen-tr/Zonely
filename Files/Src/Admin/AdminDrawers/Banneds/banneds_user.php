[% server:if_get_id %]

    [% script "Scripts/Banneds/banneds_user.php" bundle="drawer_runtime" %]

    <form action="" id="bannedsEditForm" class="ze-punishment-form" method="post" enctype="multipart/form-data">
        <div class="modal fade ze-punishment-modal" tabindex="-1" id="banneds_view">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered ze-action-modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:banneds_user_message %]</h5>
                        <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ze-modal-close ms-auto" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:user_secondary %]:</label>
                            <div class="col-sm-9">
                                <select class="form-select form-select-transparent"
                                    data-zonely-select2="true"
                                    name="user"
                                    data-placeholder="[% text:user_search %]"
                                    id="zonely_docs_select2_users_[% server:request_id %]">
                                    <option></option>
                                    <option value="[% server:request_id_alternate %]" selected>[% server:request_id %]</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="textareaContent" class="col-sm-2 col-form-label">[% text:banneds_copy_message %] [% text:content_secondary %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContent" class="form-control" data-toggle="textEditor" name="bannedReason" placeholder="[% text:enter_alternate %]"></textarea>
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label for="inputmethod" class="col-sm-2 col-form-label">[% text:banneds_copy_message_alternate %]:</label>
                            <div class="col-sm-10">
                                <div class="btn-group ze-punishment-methods"  data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">
                                    <div class="ze-punishment-method-column">
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark active" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" checked="checked" value="1" />
                                            [% text:normal_ban %]
                                        </label>
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="2" />
                                            [% text:ip_ban %]
                                        </label>
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="3" />
                                            [% text:hwid_ban %]
                                        </label>
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="4" />
                                            [% text:normal_mute %]
                                        </label>
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="5" />
                                            [% text:ip_mute %]
                                        </label>
                                    </div>
                                    <div class="ze-punishment-method-column">
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="6" />
                                            [% text:hwid_mute %]
                                        </label>
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="7" />
                                            [% text:normal_alert %]
                                        </label>
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="8" />
                                            [% text:ip_alert %]
                                        </label>
                                        <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                            <input class="btn-check" type="radio" name="method" value="9" />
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
                        <div class="form-group row mb-6 ze-punishment-duration-field">
                            <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration %]:</label>
                            <div class="col-sm-10">
                                <select id="selectDurationStatus_
                                    [% server:request_id_primary %]
                                    " class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-duration-toggle="true">
                                    <option value="0">[% text:permanent %]</option>
                                    <option value="1">[% text:limited %]</option>
                                </select>
                                <div id="durationBlock_
                                    [% server:request_id_secondary %]
                                    " class="ze-punishment-duration-block mt-3" style="display:none;">
                                    <input type="text" id="inputDuration" class="form-control form-control-solid w-100" name="duration" placeholder="[% text:example_ten_minutes %]">
                                </div>
                            </div>
                        </div>

                    </div>
                    <input type="hidden" data-banneds-target-id="true" value="
                        [% server:request_id_alternate %]
                        " name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:banneds_user_message_alternate %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Banneds/banneds_user.php" bundle="search" %]

[% server:end_if_banneds_user %]
