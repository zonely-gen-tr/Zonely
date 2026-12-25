[% script "Scripts/Schedules/schedules_logs.php" bundle="drawer_runtime" %]

<div id="drawer_schedules_logs_
    [% server:value_id %]
    "
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-close="#drawer_schedules_logs_close_
    [% server:value_id_primary %]
    "
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px', 'md': '800px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 me-1 lh-1">[% text:schedules_logs_message %]</a>
                    <span class="text-muted fs-7 mt-1">#
                        [% server:value_id_secondary %]
                        ·
                        [% server:value_task %]
                    </span>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_schedules_logs_close_
                    [% server:value_id_alternate %]
                    " data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <i data-feather="x"></i>
                </button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">

            [% server:if_logs %]
                <div class="text-center py-15 text-muted">
                    <i class="fa fa-clock fs-2x mb-4"></i>
                    <div>[% text:yet %]</div>
                </div>

            [% server:else_schedules_logs %]
                <div class="timeline-label">

                    [% server:loop_foreach_logs_as_log %]

                        [% server:prepare_success %]
                        <div class="timeline-item mb-6">
                            <div class="timeline-label fw-bold text-gray-600 fs-7" style="width:135px;">
                                [% server:value_log %]
                            </div>
                            <div class="timeline-badge">
                                <i class="fa
                                    [% server:value_success %]
                                    fs-2"></i>
                            </div>
                            <div class="timeline-content ps-4">
                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">

                                    [% server:if_int_log_executed_task_id_id %]
                                        <span class="badge badge-light-warning">[% text:end_secondary %]</span>

                                    [% server:end_if_schedules_logs %]
                                    <span class="badge
                                        [% server:value_success_primary %]
                                        ">
                                        [% server:value_success_secondary %]
                                    </span>

                                    [% server:if_int_log_is_manual_1 %]
                                        <span class="badge badge-light-info">[% text:manually %]</span>

                                    [% server:end_if_schedules_logs_primary %]
                                    <span class="text-muted fs-8">
                                        [% server:value_log_primary %]
                                        ms</span>
                                </div>

                                [% server:if_int_log_executed_task_id_id_primary %]
                                    <div class="text-muted fs-8 mb-1">
                                        [% server:value_log_secondary %]
                                    </div>

                                [% server:end_if_schedules_logs_secondary %]

                                [% server:if_empty_log_message %]
                                    <div class="text-gray-800">
                                        [% server:value_log_alternate %]
                                    </div>

                                [% server:end_if_schedules_logs_alternate %]

                                [% server:if_empty_log_error_message %]
                                    <div class="text-danger mt-1">
                                        [% server:value_log_additional %]
                                    </div>

                                [% server:end_if_schedules_logs_additional %]
                            </div>
                        </div>

                    [% server:end_loop_schedules_logs %]
                </div>

            [% server:end_if_schedules_logs_extended %]
        </div>
        <div class="card-footer d-flex justify-content-end">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
        </div>
    </div>
</div>
