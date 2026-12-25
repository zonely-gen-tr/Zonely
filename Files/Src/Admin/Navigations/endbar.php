[% style "Styles/Navigations/endbar.php" %]

<aside
    id="sq-setup-endbar"
    class="sq-setup-endbar
    [% server:value_admin_endbar %]
    "
    data-status-url="
    [% server:value_zonely_setup_endbar_status_url %]
    ">
    <div class="sq-setup-endbar-title">[% text:admin_endbar_message %]</div>
    <h3 class="sq-setup-endbar-heading">[% text:admin_endbar_message_alternate %]</h3>
    <p class="sq-setup-endbar-subtitle">[% text:previously_remaining %]</p>

    <div class="sq-setup-endbar-complete" id="sqSetupEndbarComplete">
        [% text:ready_alternate %]
    </div>

    <div class="sq-setup-endbar-progress-row">
        <span id="sqSetupEndbarCompleted">0 / 0</span>
        <span id="sqSetupEndbarPending">0 [% text:pending_alternate %]</span>
    </div>
    <div class="sq-setup-endbar-progress" aria-hidden="true">
        <div class="sq-setup-endbar-progress-bar" id="sqSetupEndbarProgressBar"></div>
    </div>

    <div class="sq-setup-endbar-list" id="sqSetupEndbarList"></div>

</aside>

[% script "Scripts/Navigations/endbar.php" bundle="drawer_runtime" %]

[% server:render_navigation_assets %]
