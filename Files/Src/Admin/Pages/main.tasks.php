[% server:prepare_csrf %]

[% style "Styles/Pages/main.tasks.php" %]


<div class="zonely-admin-task-board" id="zonelyAdminTaskBoard_
    [% server:value_task_ui_uid %]
    " data-task-ui-version="31">
    <div class="card shadow-sm mb-5">
        <div class="card-header align-items-center flex-wrap gap-3 py-4">
            <div class="card-title m-0">
                <div>
                    <h3 class="m-0">[% text:admin_rightbar_message_alternate %]</h3>
                </div>
            </div>
            <div class="card-toolbar d-flex align-items-center gap-2">
                <button type="button" class="btn btn-light-danger d-none" id="zonelyAdminTaskDeleteSelected_
                    [% server:value_task_ui_uid_primary %]
                    ">
                    [% text:selected_delete %] <span></span>
                </button>
                <button type="button" class="btn btn-light-primary" id="drawer_tasks_add_button">
                    [% text:admin_main_tasks_add %]
                </button>
            </div>
        </div>
        <div class="card-body py-4">
            <div class="ztm-toolbar">
                <div class="position-relative">
                    <span class="position-absolute top-50 translate-middle-y ms-4 text-muted"><i class="fa fa-search"></i></span>
                    <input type="search" class="form-control form-control-solid ps-12" id="zonelyAdminTaskSearch_
                        [% server:value_task_ui_uid_secondary %]
                        " placeholder="[% text:admin_main_tasks_message %]">
                </div>
                <select class="form-select form-select-solid" id="zonelyAdminTaskAssigneeFilter_
                    [% server:value_task_ui_uid_alternate %]
                    ">
                    <option value="">[% text:users_secondary %]</option>
                </select>
                <select class="form-select form-select-solid" id="zonelyAdminTaskPriorityFilter_
                    [% server:value_task_ui_uid_additional %]
                    ">
                    <option value="">[% text:admin_main_tasks_message_alternate %]</option>
                    <option value="low">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option>
                    <option value="normal">[% text:admin_main_shop_message %]</option>
                    <option value="high">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option>
                    <option value="urgent">[% text:admin_main_tasks_message_secondary %]</option>
                </select>
                <div class="btn-group ztm-view-switch" role="group">
                    <button type="button" class="btn btn-light-primary active" data-ztm-view="kanban">[% text:admin_main_tasks_message_tertiary %]</button>
                    <button type="button" class="btn btn-light" data-ztm-view="list">[% text:list_alternate %]</button>
                    <button type="button" class="btn btn-light" data-ztm-view="calendar">[% text:admin_main_tasks_message_additional %]</button>
                </div>
            </div>
            <div class="text-muted fs-7 mt-3" id="zonelyAdminTaskSummary_
                [% server:value_task_ui_uid_extended %]
                "></div>
        </div>
    </div>

    <div class="card shadow-sm" id="zonelyAdminTaskLoading_
        [% server:value_task_ui_uid_fallback %]
        ">
        <div class="card-body text-center py-15">
            <span class="spinner-border spinner-border-sm me-2"></span>[% text:admin_main_tasks_message_extended %]
        </div>
    </div>

    <div id="zonelyAdminTaskKanbanView_
        [% server:value_task_ui_uid_final %]
        " class="ztm-hidden">
        <div class="ztm-board-wrap">
            <div class="ztm-board">

                [% server:loop_foreach_waiting_bekliyor_in_progress_devam_ediyor_review_kontrol %]
                    <section class="ztm-column" data-status="
                        [% server:value_status_key %]
                        ">
                        <div class="ztm-column-header">
                            <div class="d-flex align-items-center gap-2">
                                <strong>
                                    [% server:value_status_label %]
                                </strong>
                                <span class="badge badge-light" data-ztm-count>0</span>
                            </div>
                            <button type="button" class="btn btn-sm btn-icon btn-light" data-ztm-create-status="
                                [% server:value_status_key_primary %]
                                " title="[% text:admin_main_tasks_admin_main_tasks_add %]">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <div class="ztm-column-list" data-ztm-list="
                            [% server:value_status_key_secondary %]
                            "></div>
                    </section>

                [% server:end_loop_admin_main_tasks %]
            </div>
        </div>
    </div>

    <div id="zonelyAdminTaskListView_
        [% server:value_task_ui_uid_detail %]
        " class="card shadow-sm ztm-hidden">
        <div class="card-body py-2">
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle mb-0" id="zonelyAdminTaskTable_
                    [% server:value_task_ui_uid_summary %]
                    ">
                    <thead>
                        <tr class="text-gray-500 fw-bold fs-7 text-uppercase">
                            <th style="width:0 !important;">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input type="checkbox" class="form-check-input" id="zonelyAdminTaskSelectAll_
                                        [% server:value_task_ui_uid_current %]
                                        ">
                                </div>
                            </th>
                            <th>[% text:admin_main_tasks_message_variant %]</th>
                            <th>[% text:users %]</th>
                            <th>[% text:status %]</th>
                            <th>[% text:hunt_update_message_additional %]</th>
                            <th>[% text:delivering_date %]</th>
                            <th>[% text:admin_main_tasks_message_other %]</th>
                            <th class="text-end">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody id="zonelyAdminTaskListBody_
                        [% server:value_task_ui_uid_next %]
                        "></tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="zonelyAdminTaskCalendarView_
        [% server:value_task_ui_uid_previous %]
        " class="card shadow-sm ztm-hidden">
        <div class="card-header align-items-center">
            <div class="card-title gap-2">
                <button type="button" class="btn btn-sm btn-light" id="zonelyAdminTaskCalendarPrev_
                    [% server:additional_value_task_ui_uid %]
                    "><i class="fa fa-chevron-left"></i></button>
                <strong id="zonelyAdminTaskCalendarTitle_
                    [% server:extended_additional_value_task_ui_uid %]
                    "></strong>
                <button type="button" class="btn btn-sm btn-light" id="zonelyAdminTaskCalendarNext_
                    [% server:extended_extended_additional_value_task_ui_uid %]
                    "><i class="fa fa-chevron-right"></i></button>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-light" id="zonelyAdminTaskCalendarToday_
                    [% server:extended_extended_extended_additional_value_task_ui_uid %]
                    ">[% text:today %]</button>
            </div>
        </div>
        <div class="card-body p-0 overflow-auto">
            <div class="ztm-calendar-shell">
                <div class="ztm-calendar-week">
                    <div>[% _("Pazartesi") %]</div><div>[% text:tuesday %]</div><div>[% text:wednesday %]</div><div>[% text:thursday %]</div><div>[% _("Cuma") %]</div><div>[% _("Cumartesi") %]</div><div>[% _("Pazar") %]</div>
                </div>
                <div class="ztm-calendar-grid" id="zonelyAdminTaskCalendarGrid_
                    [% server:extended_extended_extended_extended_additional_value_task_ui_uid %]
                    "></div>
            </div>
        </div>
    </div>

</div>

<div id="drawer_tasks_add"
    data-task-ui-owner="
    [% server:extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
    "
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-toggle="#drawer_tasks_add_button"
    data-zonely-drawer-close="#drawer_tasks_add_close"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px', 'md': '760px'}">
    <div class="card rounded-0 w-100 border-0">
        <div class="card-header pe-5">
            <div class="card-title"><h3 class="mb-0" id="zonelyAdminTaskEditorTitle_
                [% server:extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                ">[% text:admin_main_tasks_add %]</h3></div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_tasks_add_close"><i class="fa fa-times"></i></button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">
            <form id="zonelyAdminTaskForm_
                [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                " autocomplete="off">
                <input type="hidden" name="id" value="0">
                <input type="hidden" name="assignees_json" value="[]">
                <input type="hidden" name="checklist_json" value="[]">
                [% server:value_csrf %]

                <div class="row g-5">
                    <div class="col-12">
                        <label class="form-label fw-bold">[% text:admin_main_tasks_title %]</label>
                        <input type="text" class="form-control" name="title" maxlength="200" required placeholder="[% text:admin_main_tasks_message_fallback %]">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">[% text:users_tertiary %]</label>
                        <div class="ztm-user-picker" id="zonelyAdminTaskUserPicker_
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                            ">
                            <div class="ztm-user-selected-list ztm-hidden" id="zonelyAdminTaskUserSelected_
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                                "></div>
                            <div class="ztm-user-search-box">
                                <span class="ztm-user-search-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
                                <input
                                    type="search"
                                    class="form-control ztm-user-search-input"
                                    id="zonelyAdminTaskUserSearch_
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                                    "
                                    placeholder="[% text:admin_main_tasks_user %]"
                                    aria-label="[% text:admin_main_tasks_user %]"
                                    autocomplete="off"
                                    >
                                <span class="ztm-user-search-spinner ztm-hidden" aria-hidden="true"><span class="spinner-border spinner-border-sm"></span></span>
                            </div>
                            <div class="ztm-user-results ztm-hidden" id="zonelyAdminTaskUserResults_
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                                "></div>
                        </div>
                        <div class="text-muted fs-8 mt-2">[% text:a_maximum_user %]</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">[% text:description %]</label>
                        <textarea class="form-control ztm-description-editor" data-toggle="textEditor" name="description" rows="7" placeholder="[% text:admin_main_tasks_admin_main_tasks_message %]"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold d-block">[% text:status %]</label>
                        <input type="hidden" name="status" value="waiting">
                        <div class="ztm-badge-picker" data-ztm-status-picker>
                            <button type="button" class="badge badge-light-secondary ztm-badge-option" data-ztm-status-option="waiting">[% text:admin_main_tasks_admin_main_tasks_admin_main_tasks_message %]</button>
                            <button type="button" class="badge badge-light-primary ztm-badge-option" data-ztm-status-option="in_progress">[% text:admin_main_tasks_admin_main_tasks_admin_main_tasks_admin_main_tasks_message %]</button>
                            <button type="button" class="badge badge-light-warning ztm-badge-option" data-ztm-status-option="review">[% text:admin_main_tasks_admin_main_tasks_admin_main_tasks_admin_main_tasks_admin_main_tasks_message %]</button>
                            <button type="button" class="badge badge-light-success ztm-badge-option" data-ztm-status-option="completed">[% text:admin_main_ai_insights_message %]</button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold d-block">[% text:hunt_update_message_additional %]</label>
                        <input type="hidden" name="priority" value="normal">
                        <div class="ztm-badge-picker" data-ztm-priority-picker>
                            <button type="button" class="badge badge-light-success ztm-badge-option" data-ztm-priority-option="low">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</button>
                            <button type="button" class="badge badge-light-warning ztm-badge-option" data-ztm-priority-option="normal">[% text:admin_main_shop_message %]</button>
                            <button type="button" class="badge badge-light-danger ztm-badge-option" data-ztm-priority-option="high">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</button>
                            <button type="button" class="badge badge-light-primary ztm-badge-option" data-ztm-priority-option="urgent">[% text:admin_main_tasks_message_secondary %]</button>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">[% text:delivering_date %]</label>
                        <input type="text" class="form-control ztm-due-at" name="due_at" placeholder="[% text:delivering_select %]">
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                            <label class="form-label fw-bold mb-0">[% text:list_additional %]</label>
                            <button type="button" class="btn btn-sm btn-light-primary" id="zonelyAdminTaskChecklistAdd_
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                                ">[% text:admin_main_tasks_admin_main_tasks_admin_main_tasks_add %]</button>
                        </div>
                        <div class="d-flex flex-column gap-2" id="zonelyAdminTaskChecklist_
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                            "></div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-footer d-flex justify-content-between gap-3">
            <button type="button" class="btn btn-light-danger ztm-hidden" id="zonelyAdminTaskDelete_
                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                ">[% text:delete_fallback %]</button>
            <button type="submit" form="zonelyAdminTaskForm_
                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                " class="btn btn-light-primary ms-auto" id="zonelyAdminTaskSave_
                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_task_ui_uid %]
                ">[% text:admin_main_tasks_add %]</button>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.tasks.php" bundle="data_table" %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
