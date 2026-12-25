[% server:prepare_domain %]

<div class="card shadow-sm" id="moduleHealthManager"
    data-health-url="
    [% server:value_modules_health_url %]
    "
    data-initial-domain="
    [% server:value_current_domain %]
    ">
    <div class="card-header align-items-center flex-wrap gap-4">
        <div class="card-title">
            <h3 class="card-title mb-0">[% text:admin_main_healths_message %]</h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="card shadow-sm show h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% text:admin_main_healths_total %]</div>
                        </div>
                        <div class="fs-3 fw-bolder" id="mhTotal">0</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm show h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% text:admin_main_healths_message_alternate %]</div>
                        </div>
                        <div class="fs-3 fw-bolder" id="mhOk">0</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm show h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% text:users_view_message %]</div>
                        </div>
                        <div class="fs-3 fw-bolder" id="mhWarn">0</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card shadow-sm show h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% _("Kritik") %]</div>
                        </div>
                        <div class="fs-3 fw-bolder" id="mhCritical">0</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-1 mb-4">
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm show h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% text:admin_main_healths_content %]</div>
                        </div>
                        <div class="fs-3 fw-bolder" id="mhUnexpected">0</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm show h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% text:admin_main_healths_message_secondary %]</div>
                        </div>
                        <div class="fs-3 fw-bolder" id="mhConflict">0</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm show h-100">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% _("API Risk") %]</div>
                        </div>
                        <div class="fs-3 fw-bolder" id="mhApiRisk">0</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm show mb-4">
            <div class="card-body position-relative">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="fw-bold text-gray-600">[% text:admin_main_healths_message_tertiary %]</div>
                    <span class="badge badge-light">[% text:empty %]</span>
                </div>
                <div id="mhApexChart" class="w-100" style="height:160px;"></div>
            </div>
        </div>

        <div class="table-responsive mt-4">
            <table class="table table-row-bordered align-middle mb-0" id="moduleHealthTable">
                <thead class="text-gray-500 fs-7 text-uppercase">
                    <tr>
                        <th>[% text:admin_main_healths_message_additional %]</th>
                        <th class="text-nowrap">[% text:status %]</th>
                        <th class="text-nowrap">[% _("Beklenmeyen") %]</th>
                        <th class="text-nowrap">[% text:admin_main_healths_message_secondary %]</th>
                        <th class="text-nowrap">[% _("API Risk") %]</th>
                        <th>[% _("Notlar") %]</th>
                        <th class="text-nowrap">[% text:check %]</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.healths.php" bundle="data_table" %]
