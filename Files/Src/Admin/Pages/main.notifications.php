[% server:run_admin_main_notifications %]
[% server:if_get_target_bildirim %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_records_other %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button type="button" class="btn btn-light-info" id="drawer_notifications_add_button">[% text:admin_main_notifications_message %]</button>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sonbildirimler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="sonbildirimler">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th style="width:0px !important;"></th>
                            <th style="width:0px !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                </div>
                            </th>
                            <th>[% text:avatar %]</th>
                            <th class="min-w-50px">[% text:admin_main_notifications_message_alternate %]</th>
                            <th class="min-w-50px">[% text:admin_main_notifications_message_secondary %]</th>
                            <th>[% text:title %]</th>
                            <th>[% text:views %]</th>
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
                                    <p class="mt-3 fs-5">[% text:selected_delete_want_sure_question_secondary %]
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
        <form id="notificationsForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_notifications_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_notifications_add_button" data-zonely-drawer-close="#drawer_notifications_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">

                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_notifications_message %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_notifications_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="textareaDetails" class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaDetails" class="form-control" data-toggle="textEditor" name="details" placeholder="[% text:admin_main_notifications_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputTitle" class="col-sm-2 col-form-label">[% text:link_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTitle3" class="form-control" name="baglanti" placeholder="[% text:schedules_update_schedules_update_schedules_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:image %]:</label>
                            <div class="col-sm-3">
                                <div class="image-input image-input-outline" style="width:100%;" data-zonely-image-input="true" style="background-image: none">
                                    <div class="image-input-wrapper d-flex align-items-center" style="width: 100%;background: none;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" value="/Files/Assets/media/svg/avatars/blank.svg" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:send %]</button>
                    </div>
                </div>
            </div>
        </form>
        <form id="notificationsEditForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_notifications_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_notifications_edit_button" data-zonely-drawer-close="#drawer_notifications_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_notifications_edit %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_notifications_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="textareaContent" class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContent" class="form-control" data-toggle="textEditor" name="details" placeholder="[% text:admin_main_notifications_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputTitle" class="col-sm-2 col-form-label">[% text:link_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTitle" class="form-control" name="baglanti" placeholder="[% text:schedules_update_schedules_update_schedules_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6" id="imageSutun">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:image %]:</label>
                            <div class="col-sm-3">
                                <div class="image-input image-input-outline notifications-image" style="width:100%;" data-zonely-image-input="true" style="background-image: none">
                                    <div class="image-input-wrapper d-flex align-items-center notifications-image" style="width: 100%;background: none;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" value="" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="inputID" name="id">
                    <input type="hidden" id="userid" name="userid">
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf_primary %]
                        <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                    </div>
                </div>
            </div>
        </form>
        <form id="notificationsCopyForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_notifications_copy" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_notifications_copy_button" data-zonely-drawer-close="#drawer_notifications_copy_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_notifications_copy %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_notifications_copy_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="textareaContent2" class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContent2" class="form-control" data-toggle="textEditor" name="details" placeholder="[% text:admin_main_notifications_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputTitle" class="col-sm-2 col-form-label">[% text:link_alternate %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTitle2" class="form-control" name="baglanti" placeholder="[% text:schedules_update_schedules_update_schedules_update_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6" id="imageSutun2">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:image %]:</label>
                            <div class="col-sm-3">
                                <div class="image-input image-input-outline notifications-image" style="width:100%;" data-zonely-image-input="true" style="background-image: none">
                                    <div class="image-input-wrapper d-flex align-items-center notifications-image" style="width: 100%;background: none;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" value="" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="inputID2" name="id">
                    <input type="hidden" id="userid2" name="userid">
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf_secondary %]
                        <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                    </div>
                </div>
            </div>
        </form>

        [% script "Scripts/Pages/main.notifications.php" bundle="data_table" %]

    [% server:end_if_admin_main_notifications %]
[% server:else_admin_main_notifications %]

    [% server:run_admin_main_notifications_primary %]
[% server:end_if_admin_main_notifications_primary %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
