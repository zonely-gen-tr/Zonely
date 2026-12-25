<div class="developer-page developer-page--catalog developer-page--esports" data-developer-view="main.esports">
[% server:prepare_mvcfragmentvars %]
[% server:if_zetarget_equal_esports %]

    [% server:if_zeaction_equal_getall_zeaction_equal_zeaction_equal %]


        <main id="zeEsportsPage">
            <div class="developer-page-body">

                [% server:if_not_zeisdetailpage %]
                    <article class="card mb-3 overflow-hidden">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-7">
                    <div class="ze-replay-media bg-body-tertiary" id="zeHeroMedia">
                        <div class="p-4 text-center">[% text:replay_waiting_loading %]</div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card-body d-grid gap-3 h-100">
                        <div>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge text-bg-secondary" id="zeHeroStatus">-</span>
                                <span class="badge text-bg-secondary" id="zeHeroType">-</span>
                                <span class="badge text-bg-secondary" id="zeHeroStart">-</span>
                            </div>
                            <h1 class="h3" id="zeHeroName">[% text:loading %]</h1>
                            <p class="text-body-secondary mb-0" id="zeHeroMeta">[% text:loading_latest_tournament_replay_showcase %]</p>
                        </div>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span class="text-body-secondary" id="zeHeroCountdownLabel">-</span>
                            <strong id="zeHeroCountdownValue">-</strong>
                        </div>
                        <div><a href="/esports" class="btn btn-outline-primary d-none" id="zeHeroLink">[% text:view_tournament %]</a></div>
                    </div>
                </div>
            </div>
        </article>

<div class="card mb-4 ze-table-card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title mb-0">[% text:upcoming_tournaments %]</h3>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 datatable" id="zeUpcomingTable" data-datatable="true">
                                    <thead class="text-uppercase">
                                        <tr>
                                            <th>[% text:tournament %]</th>
                                            <th>[% text:status %]</th>
                                            <th>[% text:event %]</th>
                                            <th>[% text:start %]</th>
                                            <th>[% text:end %]</th>
                                            <th>[% text:match_alternate %]</th>
                                            <th class="text-end">[% text:action %]</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-5">[% text:loading %]</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card ze-table-card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title mb-0">[% text:past_tournaments %]</h3>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 datatable" id="zeHistoryTable" data-datatable="true">
                                    <thead class="text-uppercase">
                                        <tr>
                                            <th>[% text:tournament %]</th>
                                            <th>[% text:status %]</th>
                                            <th>[% text:event %]</th>
                                            <th>[% text:start %]</th>
                                            <th>[% text:end %]</th>
                                            <th>[% text:match_alternate %]</th>
                                            <th class="text-end">[% text:action %]</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-5">[% text:loading %]</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                [% server:else_not_zeisdetailpage %]
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div>
                            <h1 class="h2 mb-0" id="zeDetailName">[% text:loading %]</h1>
                        </div>
                        <a href="/esports" class="btn btn-primary">[% text:back_to_tournament_list %]</a>
                    </div>

                    <div class="card mb-4 ze-detail-summary">
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge badge-light-secondary fw-semibold" id="zeDetailBadge">-</span>
                                <span class="badge badge-light-info fw-semibold" id="zeDetailType">-</span>
                                <span class="badge badge-light-secondary fw-semibold" id="zeDetailDates">-</span>
                            </div>

                            <div class="row g-4 align-items-center">
                                <div class="col-lg-8">
                                    <p class="text-muted mb-2" id="zeDetailMeta">-</p>
                                    <div class="fs-6 text-body" id="zeDetailDesc">-</div>
                                </div>
                                <div class="col-lg-4 d-flex align-items-center justify-content-lg-end">
                                    <div class="ze-detail-countdown w-100">
                                        <div class="card-body py-4">
                                            <div class="text-muted fs-7 text-uppercase fw-semibold mb-2" id="zeDetailCountdownLabel">[% text:status %]</div>
                                            <div class="h3 mb-0" id="zeDetailCountdownValue">-</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card h-100 ze-stat-card">
                                <div class="card-body py-4">
                                    <div class="text-muted text-uppercase fw-semibold fs-7 mb-2">[% text:participant %]</div>
                                    <div class="ze-stat-value" id="zeStatTeams">0</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 ze-stat-card">
                                <div class="card-body py-4">
                                    <div class="text-muted text-uppercase fw-semibold fs-7 mb-2">[% text:match_alternate %]</div>
                                    <div class="ze-stat-value" id="zeStatMatches">0</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 ze-stat-card">
                                <div class="card-body py-4">
                                    <div class="text-muted text-uppercase fw-semibold fs-7 mb-2">[% text:round %]</div>
                                    <div class="ze-stat-value" id="zeStatRounds">0</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div>
                                    <h3 class="card-title mb-1">[% text:tournament_bracket %]</h3>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge badge-light-success fw-semibold">[% text:winner %]</span>
                                    <span class="badge badge-light-secondary fw-semibold">[% text:other_matches %]</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="ze-bracket-viewport" id="zeBracketViewport">
                                <div class="ze-bracket-canvas" id="zeBracketCanvas">

                                    [% icon "ze_bracket_lines" %]
                                    <div class="ze-rounds" id="zeRounds">
                                        <div class="ze-empty">[% text:tournament_loading %]</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                [% server:end_not_zeisdetailpage %]
            </div>
        </main>

        [% script "Scripts/Main/main.esports.php" bundle="data-table" config="pages_main_main_esports_data_table"  %]

    [% server:end_zeaction_equal_getall_zeaction_equal_zeaction_equal %]
[% server:else_zetarget_equal_esports %]

    [% server:run_load %]
[% server:end_zetarget_equal_esports %]
</div>
