[% server:if_get_id %]

    [% script "Scripts/Users/users_copy.php" bundle="drawer_runtime" %]

    [% server:prepare_account %]
    <form id="usersCopyForm" class="ze-user-manage-form" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_users_copy" class="bg-white drawer drawer-end ze-user-manage-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_users_copy_button" data-zonely-drawer-close="#drawer_users_copy_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:account_copy %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_users_copy_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y ze-user-form-grid">

                    [% server:if_get_settings_usernameregister_1 %]
                        <div class="form-group row mb-6">
                            <label for="inputNickCopy" class="col-sm-2 col-form-label">[% text:user_name %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputNickCopy" class="form-control" name="nick" placeholder="[% text:user_enter %]" value="
                                    [% server:value_get_account %]
                                    ">
                            </div>
                        </div>

                    [% server:end_if_users_copy %]

                    [% server:if_get_settings_namelastnameregister_1 %]
                        <div class="form-group row mb-6">
                            <label for="inputFirstNameCopy" class="col-sm-2 col-form-label">[% text:areas_copy_message %][% text:users_message %]</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputFirstNameCopy" class="form-control" name="subname" placeholder="[% text:users_copy_enter %]" value="
                                    [% server:value_get_account_primary %]
                                    ">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputLastNameCopy" class="col-sm-2 col-form-label">[% text:users_copy_name %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputLastNameCopy" class="form-control" name="lastname" placeholder="[% text:users_copy_users_copy_enter %]" value="
                                    [% server:value_get_account_secondary %]
                                    ">
                            </div>
                        </div>

                    [% server:end_if_users_copy_primary %]
                    <div class="form-group row mb-6">
                        <label for="inputEmail" class="col-sm-2 col-form-label">[% _("Email:") %]</label>
                        <div class="col-sm-10">
                            <input type="email" id="inputEmail" class="form-control" name="email" placeholder="[% text:users_copy_users_copy_users_copy_enter %]" value="
                                [% server:value_get_account_alternate %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputPassword" class="col-sm-2 col-form-label">[% text:password %]:</label>
                        <div class="col-sm-10">
                            <input type="password" id="inputPassword" class="form-control" name="password" placeholder="[% text:users_copy_users_copy_users_copy_users_copy_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputPasswordRe" class="col-sm-2 col-form-label">[% text:password %] [% text:users_copy_message %]:</label>
                        <div class="col-sm-10">
                            <input type="password" id="inputPasswordRe" class="form-control" name="passwordRe" placeholder="[% text:users_copy_users_copy_users_copy_users_copy_users_copy_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputCredit" class="col-sm-2 col-form-label">
                            [% server:value_get_settings %]
                            :</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="number" id="inputCredit" class="form-control" name="credit" placeholder="
                                    [% server:value_get_settings_primary %]
                                    [% text:users_copy_users_copy_users_copy_users_copy_users_copy_users_copy_enter %]." value="
                                    [% server:value_get_account_additional %]
                                    ">

                            </div>
                        </div>
                    </div>

                    [% server:if_get_settings_tfa_status_1 %]
                        <div class="form-group row mb-6">
                            <label for="selecttfa_status" class="col-sm-2 col-form-label">
                                [% _("2FA:") %]
                            </label>
                            <div class="col-sm-10">
                                <select id="selecttfa_status" class="form-control" name="tfa_status" data-toggle="select" data-minimum-results-for-search="-1">
                                    <option value="0"
                                        [% server:value_get_account_extended %]
                                        >[% text:offline %]</option>
                                    <option value="1"
                                        [% server:value_get_account_fallback %]
                                        >[% text:open_alternate %]</option>
                                </select>
                            </div>
                        </div>

                    [% server:end_if_users_copy_secondary %]

                    [% script "Scripts/Users/users_copy.php" bundle="runtime" %]

                </div>
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Users/users_copy.php" bundle="data_table" %]

[% server:end_if_users_copy_alternate %]
