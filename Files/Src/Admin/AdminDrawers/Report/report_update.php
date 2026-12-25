[% script "Scripts/Report/report_update.php" bundle="drawer_runtime" %]

[% style "Styles/Report/report_update.php" %]

<div id="drawer_report_panel"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'1320px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <h3 class="m-0" id="reportDrawerTitle">[% text:report_alternate %]</h3>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_report_close_header">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
            <div class="alert alert-light-info d-flex align-items-center p-4 mb-6" id="reportDrawerLoader">
                <span class="spinner-border spinner-border-sm me-3"></span>
                <div>[% text:report_tertiary %]</div>
            </div>

            <div class="alert alert-light-danger d-none" id="reportDrawerError"></div>

            <div id="reportDrawerContent" class="d-none">
                <div class="row g-6">
                    <div class="col-xl-4">
                        <div class="card shadow-sm border-0 mb-6">
                            <div class="card-header">
                                <h4 class="card-title m-0 rp-card-title">[% text:report_information %]</h4>
                            </div>
                            <div class="card-body py-4">
                                <div class="d-flex align-items-center mb-4">
                                    <img id="reportReporterAvatar" src="" alt="" style="width:36px;height:36px;border-radius:50%;margin-right:12px;">
                                    <div>
                                        <div class="rp-label">[% text:report_update_message_variant %]</div>
                                        <a id="reportReporterName" class="rp-value text-hover-primary" href="#" target="_blank" rel="noopener">-</a>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mb-4">
                                    <img id="reportTargetAvatar" src="" alt="" style="width:36px;height:36px;border-radius:50%;margin-right:12px;">
                                    <div>
                                        <div class="rp-label">[% text:report_update_message_other %]</div>
                                        <a id="reportTargetName" class="rp-value text-hover-primary" href="#" target="_blank" rel="noopener">-</a>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="rp-label">[% text:reason %]</div>
                                    <div id="reportReason" class="rp-value">-</div>
                                </div>
                                <div class="mb-3 d-none">
                                    <div class="rp-label">[% text:content %]</div>
                                    <div id="reportContentText" class="rp-value">-</div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="rp-label">[% text:status %]</div>
                                        <div id="reportStatusBadge">-</div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="rp-label">[% text:created_at %]</div>
                                    <div id="reportCreatedAt" class="rp-value">-</div>
                                </div>
                                <div class="mt-4">
                                    <div class="rp-resolved-box">
                                        <div id="reportResolvedMeta" class="rp-small">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-6">
                            <div class="card-header">
                                <h4 class="card-title m-0 rp-card-title">[% text:player_summary %]</h4>
                            </div>
                            <div class="card-body py-4 rp-small" id="activitySummaryBlock">
                                <div class="text-gray-500">[% text:summary_not_found %]</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8">
                        <div class="card shadow-sm border-0 mb-6">
                            <div class="card-body py-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 rp-action-bar">
                                    <button type="button" id="reportBanBtn" class="btn btn-sm btn-light-danger engelle" data-id="">
                                        [% text:give_penalty %]
                                    </button>
                                    <button type="button" id="reportDecisionBtn" class="btn btn-sm btn-light-primary">
                                        [% text:report_update_message_fallback %]
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <div id="replayFrameWrap" class="rp-replay-frame">
                                <iframe id="replayViewerFrame" src="" style="width:100%;height:100%;border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <div id="replayUnavailable" class="d-none alert alert-light-warning rp-replay-unavailable mb-0">[% text:report_for_record_not_found %]</div>
                        </div>

                        <div class="card shadow-sm border-0">
                            <div class="card-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
                                <h4 class="card-title m-0 rp-card-title">[% text:report_data %]</h4>
                                <div class="btn-group btn-group-sm" role="group" id="reportDataTabButtons">
                                    <button type="button" class="btn btn-light-primary active" data-report-tab="tabRecentChat">[% text:latest_tertiary %]</button>
                                    <button type="button" class="btn btn-light-primary" data-report-tab="tabRecentCommands">[% text:latest_additional %]</button>
                                    <button type="button" class="btn btn-light-primary" data-report-tab="tabEvidence">[% text:chat_tertiary %]</button>
                                    <button type="button" class="btn btn-light-primary" data-report-tab="tabTimeline">[% text:report_update_report_update_message %]</button>
                                </div>
                            </div>
                            <div class="card-body py-4">
                                <div class="report-tab-panel" id="tabRecentChat">
                                    <div class="table-responsive">
                                        <table class="table gy-3 mb-0 rp-table" id="recentChatTable">
                                            <thead>
                                                <tr class="text-gray-500 fs-8 text-uppercase">
                                                    <th>[% text:report_update_report_update_report_update_message %]</th>
                                                    <th>[% text:server %]</th>
                                                    <th>[% text:message %]</th>
                                                </tr>
                                            </thead>
                                            <tbody id="recentChatRows"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="report-tab-panel d-none" id="tabRecentCommands">
                                    <div class="table-responsive">
                                        <table class="table gy-3 mb-0 rp-table" id="recentCommandTable">
                                            <thead>
                                                <tr class="text-gray-500 fs-8 text-uppercase">
                                                    <th>[% text:report_update_report_update_report_update_message %]</th>
                                                    <th>[% text:server %]</th>
                                                    <th>[% text:command_alternate %]</th>
                                                </tr>
                                            </thead>
                                            <tbody id="recentCommandRows"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="report-tab-panel d-none" id="tabEvidence">
                                    <div class="table-responsive">
                                        <table class="table gy-3 mb-0 rp-table" id="evidenceTable">
                                            <thead>
                                                <tr class="text-gray-500 fs-8 text-uppercase">
                                                    <th>#</th>
                                                    <th>[% text:report_update_report_update_report_update_message %]</th>
                                                    <th>[% text:message %]</th>
                                                </tr>
                                            </thead>
                                            <tbody id="evidenceRows"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="report-tab-panel d-none" id="tabTimeline">
                                    <div class="table-responsive">
                                        <table class="table gy-3 mb-0 rp-table" id="timelineTable">
                                            <thead>
                                                <tr class="text-gray-500 fs-8 text-uppercase">
                                                    <th>[% text:date %]</th>
                                                    <th>[% text:admin %]</th>
                                                    <th>[% text:status %]</th>
                                                    <th>[% text:action %]</th>
                                                    <th>[% text:duration %]</th>
                                                    <th>[% text:report_update_report_update_report_update_report_update_message %]</th>
                                                </tr>
                                            </thead>
                                            <tbody id="timelineRows"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end">
            <button type="button" class="btn btn-light-danger" id="drawer_report_close_footer">[% text:close %]</button>
        </div>
    </div>
</div>

<div id="ban-container"></div>

[% script "Scripts/Report/report_update.php" bundle="data_table" %]
