[% style "Styles/Pages/main.users.php" %]

[% server:run_admin_main_users %]
[% server:if_get_target_account %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm sq-admin-list-card sq-users-list-card">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_user_records %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button class="btn btn-light-info" id="drawer_users_add_button">[% text:user %] [% text:add %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="latest_users_search" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="latest_users">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:0px !important;"></th>
                            <th style="width:0px !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% text:avatar %]</th>
                            <th class="min-w-200px">[% text:account %]</th>
                            <th>
                                [% server:value_get_settings %]
                            </th>
                            <th>[% text:last_login %]</th>
                            <th>[% text:publish_date %]</th>
                            <th class="min-w-100px">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle">
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                                    <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                    </div>
                </div>
            </div>
        </div>
        <form id="usersForm" class="ze-user-manage-form" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_users_add" class="bg-white drawer drawer-end ze-user-manage-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_users_add_button" data-zonely-drawer-close="#drawer_users_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:user_add %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_users_add_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y ze-user-form-grid">

                        [% server:if_get_settings_usernameregister_1 %]
                            <div class="form-group row mb-6">
                                <label for="inputNickAdd" class="col-sm-2 col-form-label">[% text:user_name %]:</label>
                                <div class="col-sm-10">
                                    <input type="text" id="inputNickAdd" class="form-control" name="nick" placeholder="[% text:user_enter %]">
                                </div>
                            </div>

                        [% server:end_if_admin_main_users %]

                        [% server:if_get_settings_namelastnameregister_1 %]
                            <div class="form-group row mb-6">
                                <label for="inputFirstNameAdd" class="col-sm-2 col-form-label">[% text:areas_copy_message %][% text:users_message %]</label>
                                <div class="col-sm-10">
                                    <input type="text" id="inputFirstNameAdd" class="form-control" name="subname" placeholder="[% text:users_copy_enter %]">
                                </div>
                            </div>
                            <div class="form-group row mb-6">
                                <label for="inputLastNameAdd" class="col-sm-2 col-form-label">[% text:users_copy_name %]:</label>
                                <div class="col-sm-10">
                                    <input type="text" id="inputLastNameAdd" class="form-control" name="lastname" placeholder="[% text:users_copy_users_copy_enter %]">
                                </div>
                            </div>

                        [% server:end_if_admin_main_users_primary %]
                        <div class="form-group row mb-6">
                            <label for="inputEmailAdd" class="col-sm-2 col-form-label">[% _("Email:") %]</label>
                            <div class="col-sm-10">
                                <input type="email" id="inputEmailAdd" class="form-control" name="email" placeholder="[% text:users_copy_users_copy_users_copy_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputPasswordAdd" class="col-sm-2 col-form-label">[% text:password %]:</label>
                            <div class="col-sm-10">
                                <input type="password" id="inputPasswordAdd" class="form-control" name="password" placeholder="[% text:users_copy_users_copy_users_copy_users_copy_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputPasswordRepeatAdd" class="col-sm-2 col-form-label">[% text:password %] [% text:users_copy_message %]:</label>
                            <div class="col-sm-10">
                                <input type="password" id="inputPasswordRepeatAdd" class="form-control" name="passwordRe" placeholder="[% text:users_copy_users_copy_users_copy_users_copy_users_copy_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputPrice" class="col-sm-2 col-form-label">
                                [% server:value_get_settings_primary %]
                                :</label>
                            <div class="col-sm-10">
                                <div class="input-group">
                                    <input type="number" id="inputPrice" class="form-control" name="credit" placeholder="
                                        [% server:value_get_settings_secondary %]
                                        [% text:enter_amount_lowercase %]">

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
                                        <option value="0">[% text:offline %]</option>
                                        <option value="1">[% text:open_alternate %]</option>
                                    </select>
                                </div>
                            </div>

                        [% server:end_if_admin_main_users_secondary %]
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                    </div>
                </div>
            </div>
        </form>

        [% script "Scripts/Pages/main.users.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>
        <div id="users-container"></div>

    [% server:else_admin_main_users %]

        [% server:run_admin_main_users_primary %]

    [% server:end_if_admin_main_users_alternate %]
[% server:else_admin_main_users_primary %]

    [% server:run_admin_main_users_secondary %]
[% server:end_if_admin_main_users_additional %]
