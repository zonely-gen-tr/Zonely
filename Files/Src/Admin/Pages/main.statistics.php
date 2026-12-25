[% server:prepare_cash_name %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:statistics_secondary %]</h3>
        <div class="card-toolbar">
            <button class="btn btn-light-primary" type="button" data-bs-toggle="collapse" data-bs-target="#statsFilters" aria-expanded="false" aria-controls="statsFilters">
                [% text:admin_main_advertising_message_variant %]
            </button>
        </div>
    </div>
    <div id="statsFilters" class="collapse">
        <div class="card-body position-relative border-bottom">
            <div class="d-flex flex-wrap gap-3 mb-3">
                <input type="hidden" id="statsStart" />
                <input type="hidden" id="statsEnd" />
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-light btn-sm h-40px" id="statsPrevRange"><i class="fa fa-chevron-left"></i></button>
                    <input type="text" id="statsDateRange" class="form-control form-control-solid w-260px text-center" readonly />
                    <button class="btn btn-light btn-sm h-40px" id="statsNextRange"><i class="fa fa-chevron-right"></i></button>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-light-primary quick-range" data-range="today">[% text:today %]</button>
                    <button type="button" class="btn btn-light-primary quick-range" data-range="yesterday">[% text:admin_main_statistics_message_other %]</button>
                    <button type="button" class="btn btn-light-primary quick-range" data-range="7">[% text:admin_main_statistics_message_fallback %]</button>
                    <button type="button" class="btn btn-light-primary quick-range" data-range="30">[% text:admin_main_statistics_admin_main_statistics_message %]</button>
                    <button type="button" class="btn btn-light-primary quick-range" data-range="month">[% text:this_month %]</button>
                    <button type="button" class="btn btn-light-primary quick-range" data-range="lastmonth">[% text:admin_main_statistics_admin_main_statistics_admin_main_statistics_message %]</button>
                    <button type="button" class="btn btn-light-primary quick-range" data-range="year">[% text:admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_message %]</button>
                </div>
                <select id="statsGroup" class="form-select form-select-solid w-150px">
                    <option value="daily">[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]</option>
                    <option value="monthly">[% text:monthly %]</option>
                </select>
            </div>
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-6 col-lg-2">
                    <select id="statsStatus" class="form-select form-select-solid">
                        <option value="all">[% text:admin_main_creatorcenter_message_secondary %]</option>
                        <option value="success">[% text:successful %]</option>
                        <option value="fail">[% text:failed_secondary %]</option>
                        <option value="refund">[% text:refunded_alternate %]</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <select id="statsApi" class="form-select form-select-solid">
                        <option value="all">[% text:admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_message %]</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <input type="number" step="0.01" id="statsMin" class="form-control form-control-solid" placeholder="[% text:admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_message %]">
                </div>
                <div class="col-12 col-md-6 col-lg-2">
                    <input type="number" step="0.01" id="statsMax" class="form-control form-control-solid" placeholder="[% text:admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_message %]">
                </div>
                <div class="col-12 col-md-8 col-lg-3">
                    <input type="text" id="statsSearch" class="form-control form-control-solid" placeholder="[% text:user_name %]">
                </div>
                <div class="col-12 col-md-4 col-lg-3 d-flex flex-wrap gap-2">
                    <button id="statsApplyBtn" class="btn btn-light-primary">[% text:filter %]</button>
                    <button id="statsResetBtn" class="btn btn-light">[% text:reset %]</button>
                    <button id="statsExportBtn" class="btn btn-light-info">[% text:pdf %]</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body position-relative" id="statisticsExportArea">
        <div class="row g-4 mb-6 zn-stat-summary-grid">
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% text:admin_main_graphics_total %]</div>
                            <span id="statsRevenueChange" class="badge badge-light">-</span>
                        </div>
                        <div class="fs-3 fw-bolder" id="statsTotalRevenue">-</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="d-flex justify-content-between">
                            <div class="fw-bold text-gray-600">[% text:total_operation %]</div>
                            <span id="statsCountChange" class="badge badge-light">-</span>
                        </div>
                        <div class="fs-3 fw-bolder" id="statsTotalCount">-</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:admin_main_statistics_message_secondary %]</div>
                        <div class="fs-3 fw-bolder" id="statsSuccessRate">-</div>
                        <div id="spark-success-rate" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:110px; height:40px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:refunded_secondary %]</div>
                        <div class="fs-3 fw-bolder" id="statsRefundRate">-</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:amount_additional %]</div>
                        <div class="fs-3 fw-bolder" id="statsPurchaseTotal">-</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:purchase_secondary %]</div>
                        <div class="fs-3 fw-bolder" id="statsPurchaseCount">-</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-6">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:order_additional %]</div>
                        <div class="fs-3 fw-bolder" id="statsAvgOrder">-</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:customer_secondary %]</div>
                        <div class="fs-3 fw-bolder" id="statsNewUsers">-</div>
                        <div id="spark-new-users" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:110px; height:40px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:max_secondary %]</div>
                        <div class="fs-6 fw-bolder" id="statsTopDay">-</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-6">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:admin_main_statistics_message_tertiary %]</div>
                        <div class="fs-3 fw-bolder" id="statsRegCount">-</div>
                        <div id="spark-reg-count" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:110px; height:40px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:admin_main_statistics_total %]</div>
                        <div class="fs-3 fw-bolder" id="statsTotalUsers">-</div>
                        <div id="spark-total-users" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:110px; height:40px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:login_extended %]</div>
                        <div class="fs-3 fw-bolder" id="statsLoginCount">-</div>
                        <div id="spark-login-count" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:110px; height:40px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-6">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:total_support %]</div>
                        <div class="fs-3 fw-bolder" id="statsSupportTotal">-</div>
                        <div id="spark-support-total" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:90px; height:36px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:open_support %]</div>
                        <div class="fs-3 fw-bolder" id="statsSupportOpen">-</div>
                        <div id="spark-support-open" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:90px; height:36px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:support_fallback %]</div>
                        <div class="fs-3 fw-bolder" id="statsSupportAnswered">-</div>
                        <div id="spark-support-answered" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:90px; height:36px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-6">
            <div class="col-md-6 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:user_response %]</div>
                        <div class="fs-3 fw-bolder" id="statsSupportUserReply">-</div>
                        <div id="spark-support-user-reply" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:90px; height:36px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body position-relative">
                        <div class="fw-bold text-gray-600">[% text:support_update_message %]</div>
                        <div class="fs-3 fw-bolder" id="statsSupportClosed">-</div>
                        <div id="spark-support-closed" class="stats-sparkline" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); width:90px; height:36px;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-6">
            <div class="col-12">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h4 class="card-title">[% text:admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_admin_main_statistics_message %]</h4>
                    </div>
                    <div class="card-body position-relative">
                        <div id="statsChartFallback" class="alert alert-warning d-none">[% text:could_not_load_other %]</div>
                        <div id="statsRevenueChart" class="zn-stat-special-chart" style="height: 360px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-6">
            <div class="col-12">
                <div class="card shadow-sm h-100">
                    <div class="card-header">
                        <h4 class="card-title">[% text:users_alternate %]</h4>
                    </div>
                    <div class="card-body position-relative">
                        <div class="table-responsive">
                            <table class="table table-row-bordered">
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                        <th>[% text:user %]</th>
                                        <th>[% text:action %]</th>
                                        <th>[% text:total_alternate %]</th>
                                        <th>[% _("Satış Tutarı") %]</th>
                                        <th>[% _("Satın Alma") %]</th>
                                    </tr>
                                </thead>
                                <tbody id="statsTopUsers"></tbody>
                            </table>
                        </div>
                        <div id="statsTopUsersEmpty" class="text-center text-gray-500 d-none">[% text:registration_not_found %]</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-6">
            <div class="card-header">
                <h4 class="card-title">[% text:report_additional %]</h4>
            </div>
            <div class="card-body position-relative">
                <div class="table-responsive">
                    <table class="table table-row-bordered">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th>[% text:admin_main_roadmaps_message_secondary %]</th>
                                <th>[% text:successful %]</th>
                                <th>[% text:failed_secondary %]</th>
                                <th>[% text:refunded_alternate %]</th>
                                <th>[% text:admin_main_graphics_message_additional %]</th>
                                <th>[% text:amount_additional %]</th>
                                <th>[% text:purchase_secondary %]</th>
                            </tr>
                        </thead>
                        <tbody id="statsMonthlyBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">
                <h4 class="card-title">[% text:list_secondary %]</h4>
            </div>
            <div class="card-body position-relative py-2">
                <table class="table table-row-bordered" id="statsTable">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th>[% text:id_uppercase %]</th>
                            <th>[% text:avatar %]</th>
                            <th>[% text:user %]</th>
                            <th class="min-w-220px">[% text:action %]</th>
                            <th>[% text:delivered %]</th>
                            <th>[% text:credit_operation %]</th>
                            <th>[% text:status %]</th>
                            <th>[% text:api_secondary %]</th>
                            <th>[% text:payment_id %]</th>
                            <th>[% text:date %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.graphics.php" bundle="runtime" %]
[% script "Scripts/Pages/main.statistics.php" bundle="data_table" %]
