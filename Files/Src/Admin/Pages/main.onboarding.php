[% server:prepare_setup_status_request %]

[% style "Styles/Pages/main.onboarding.php" %]

<div
    id="setup-onboarding-root"
    class="card setup-onboarding-card mb-6"
    data-status-url="
    [% server:value_setup_status_url %]
    ">
    <div class="card-header align-items-center flex-wrap gap-3">
        <div>
            <h3 class="card-title mb-1">[% text:admin_main_onboarding_message %]</h3>
            <div class="text-muted fw-semibold fs-7">[% text:previously_complete %]</div>
        </div>
        <div class="card-toolbar gap-3">
            <span class="badge badge-light-success" id="setupCompletedCount">0 / 0</span>
            <span class="badge badge-light-warning" id="setupPendingCount">0 [% text:pending_alternate %]</span>

            [% server:if_zonely_setup_debug %]
                <button type="button" class="btn btn-sm btn-light-danger" id="setupDebugReset">[% text:admin_main_onboarding_message_alternate %]</button>

            [% server:end_if_admin_main_onboarding %]
            <button type="button" class="btn btn-sm btn-light" id="setupHideCompleted">[% text:servers_copy_servers_copy_message %]</button>
        </div>
    </div>
    <div class="card-body">
        <div class="setup-progress mb-5" aria-hidden="true">
            <div class="setup-progress-bar" id="setupProgressBar"></div>
        </div>
        <div class="setup-complete-message mb-5" id="setupCompleteMessage">
            [% text:ready_tertiary %]
        </div>
        <div class="setup-step-grid" id="setupStepGrid"></div>
    </div>
</div>

[% script "Scripts/Pages/main.onboarding.php" bundle="drawer_runtime" %]
