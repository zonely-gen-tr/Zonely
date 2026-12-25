<div class="developer-page developer-page--event developer-page--bettings" data-developer-view="main.bettings">
[% server:prepare_bettingslisturl_bettingsplaceurl_bettingsloggedin %]


<main id="zeBettingsPage"
    data-list-url="[% server:value_bettingslisturl_data_list_url %]"
    data-place-url="[% server:value_bettingsplaceurl_data_place_url %]"
    data-logged-in="[% server:value_bettingsloggedin_data_logged_in %]">
    <div class="vstack gap-3">
            <header class="card card-body">
                <h1 class="h3 mb-3">[% text:bets %]</h1>
                <dl class="row row-cols-2 row-cols-md-4 g-3 mb-0" data-bet-stats>
                    <div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:total_bet %]</dt>
                            <dd class="h4 mb-0" data-bet-stat-total>0</dd>
                        </div>
<div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:pending %]</dt>
                            <dd class="h4 mb-0" data-bet-stat-pending>0</dd>
                        </div>
<div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:total_amount %]</dt>
                            <dd class="h4 mb-0" data-bet-stat-stake>0</dd>
                        </div>
<div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:total_winnings %]</dt>
                            <dd class="h4 mb-0" data-bet-stat-payout>0</dd>
                        </div>
                </dl>
            </header>
            [% server:if_not_bettingsloggedin %]
                <p class="alert alert-secondary mb-0" role="alert">[% text:sign_in_to_place_a_bet %]</p>
            [% server:end_not_bettingsloggedin %]
            <section class="card">
        <header class="card-header py-3"><h2 class="h5 mb-0">[% text:active_matches %]</h2></header>
        <div class="table-responsive">
            <table id="matchListTable" class="table table-hover align-middle datatable mb-0 w-100" data-datatable="true">
                <thead><tr><th scope="col">[% text:match %]</th><th scope="col">[% text:side_odds %]</th><th scope="col">[% text:status %]</th><th scope="col">[% text:action %]</th></tr></thead>
                <tbody data-bet-grid><tr><td colspan="4" class="text-body-secondary">[% text:loading %]</td></tr></tbody>
            </table>
        </div>
    </section>
            <section class="card">
        <header class="card-header py-3"><h2 class="h5 mb-0">[% text:bet_history %]</h2></header>
        <div class="table-responsive">
            <table id="betHistoryTable" class="table table-hover align-middle datatable mb-0 w-100" data-datatable="true">
                <thead><tr><th scope="col">[% text:match %]</th><th scope="col">[% text:side %]</th><th scope="col">[% text:amount %]</th><th scope="col">[% text:potential %]</th><th scope="col">[% text:status %]</th><th scope="col">[% text:date %]</th></tr></thead>
                <tbody data-bet-history-body><tr><td colspan="6" class="text-body-secondary">[% text:loading_records %]</td></tr></tbody>
            </table>
        </div>
    </section>

<div class="modal fade" id="zeBettingsModal" tabindex="-1" aria-hidden="true" data-bet-modal>
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content border-0 shadow-lg rounded-4 text-body">
                    <div class="modal-header border-bottom-0 border-secondary-subtle pb-3 pt-4 px-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 flex-grow-1 min-w-0 pe-3">
                            <div>
                                <h2 class="modal-title h4 fw-bold text-body mb-0" data-bet-modal-title>[% text:match %]</h2>
                            </div>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <span class="text-info fw-bold d-flex align-items-center gap-2"><i class="bi bi-clock"></i> <span data-bet-modal-starts>-</span></span>
                                <span class="fw-bold border-start border-2 border-secondary ps-3" data-bet-modal-status>-</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close  shadow-none" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="p-4 bg-body-tertiary bg-opacity-25 rounded-4 border border-secondary border-opacity-25 shadow-sm">

                            <div class="row g-4 align-items-stretch">

                                <div class="col-lg-7">
                                    <div class="h-100 p-4 rounded-4 border border-secondary border-opacity-25 shadow-sm d-flex flex-column justify-content-center">
                                        <div class="ze-bet-sides">

                                            <div class="col-12 col-md">
                                                <button type="button" class="btn btn-outline-secondary w-100 h-100 p-4 rounded-4 border-secondary border-opacity-25 d-flex flex-column justify-content-center align-items-center gap-2 transition-all" data-bet-side-btn data-side="HOME">
                                                    <span class="text-body-secondary small text-uppercase fw-bold">[% text:a_opponent %]</span>
                                                    <span class="fs-5 fw-bold text-body" data-bet-home-name>-</span>
                                                    <span class="text-warning fw-bold fs-6 mt-1 d-block">[% text:x_lowercase %]<span data-bet-home-odd>-</span></span>
                                                </button>
                                            </div>

                                            <div class="col-12 col-md-auto d-flex align-items-center justify-content-center">
                                                <span class="rounded-circle border border-secondary border-opacity-50 text-body-secondary d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 50px; height: 50px; font-size: 1.1rem;">[% text:vs_uppercase %]</span>
                                            </div>

                                            <div class="col-12 col-md">
                                                <button type="button" class="btn btn-outline-secondary w-100 h-100 p-4 rounded-4 border-secondary border-opacity-25 d-flex flex-column justify-content-center align-items-center gap-2 transition-all" data-bet-side-btn data-side="AWAY">
                                                    <span class="text-body-secondary small text-uppercase fw-bold">[% text:two_opponent %]</span>
                                                    <span class="fs-5 fw-bold text-body" data-bet-away-name>-</span>
                                                    <span class="text-warning fw-bold fs-6 mt-1 d-block">[% text:x_lowercase %]<span data-bet-away-odd>-</span></span>
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-5">
                                    <div class="h-100 p-4 rounded-4 border border-secondary border-opacity-25 shadow-sm d-flex flex-column">
                                        <h3 class="h6 fw-bold text-uppercase text-body-secondary mb-4" style="letter-spacing: 1px;">[% text:bet_panel %]</h3>

                                        <div class="mb-4">
                                            <label class="form-label text-body small fw-bold text-uppercase mb-2">[% text:amount %]</label>
                                            <input type="number" step="0.01" min="0" class="form-control form-control-lg bg-body-tertiary text-body border-secondary border-opacity-50 focus-ring focus-ring-secondary shadow-none" placeholder="0.00" data-bet-stake-input>
                                            <div class="form-text text-body-secondary mt-2 small fw-medium" data-bet-stake-note>-</div>
                                        </div>

                                        <div class="mt-auto p-3 rounded-3 bg-body-tertiary bg-opacity-10 border border-light border-opacity-10 mb-3">
                                            <strong class="d-block text-body mb-1 fs-6" data-bet-selected-side>[% text:side_not_selected %]</strong>
                                            <span class="text-warning small fw-bold" data-bet-payout-value>[% text:potential_winnings %]</span>
                                        </div>

                                        <div class="d-none p-3 rounded-3 bg-opacity-10 border border-primary border-opacity-25 text-primary" data-bet-user-card>
                                            <strong class="d-block mb-1 fs-6" data-bet-user-card-title>[% text:current_bet %]</strong>
                                            <span class="small fw-medium" data-bet-user-card-text>-</span>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="d-none mt-4" data-bet-modal-status-box></div>

                        </div>
                    </div>
                    <div class="modal-footer border-top-0 border-secondary-subtle pb-4 px-4">
                        <button type="button" class="btn btn-outline-secondary fw-medium px-4" data-bs-dismiss="modal">[% text:close %]</button>
                        <button type="button" class="btn btn-primary fw-bold px-5 shadow-sm" data-bet-place-btn>[% text:place_bet %]</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    [% script "Scripts/Main/main.bettings.php" bundle="data-table"  %]
</div>
