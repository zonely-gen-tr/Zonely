<div class="developer-page developer-page--event developer-page--mysteryboxes" data-developer-view="main.mysteryboxes">
[% server:prepare_mysteryboxeslisturl_mysteryboxesstarturl_mysteryboxespickurl_mysteryboxescontinueurl_mysteryboxesclaimurl_mysteryboxesloggedin %]


<main id="zeMysteryBoxesPage"
    data-list-url="[% server:value_mysteryboxeslisturl_data_list_url %]"
    data-start-url="[% server:value_mysteryboxesstarturl_data_start_url %]"
    data-pick-url="[% server:value_mysteryboxespickurl_data_pick_url %]"
    data-continue-url="[% server:value_mysteryboxescontinueurl_data_continue_url %]"
    data-claim-url="[% server:value_mysteryboxesclaimurl_data_claim_url %]"
    data-logged-in="[% server:value_mysteryboxesloggedin_data_logged_in %]">

    <div class="developer-page-body">
        <h1 class="h3 fw-bold mb-4">[% text:mystery_boxes %]</h1>

        [% server:if_not_mysteryboxesloggedin %]
            <div class="alert zmb-login-alert mb-4">
                [% text:sign_in_to_play_mystery_box %]
            </div>

        [% server:end_not_mysteryboxesloggedin %]
        <div class="developer-activity-grid" data-mystery-grid></div>

        <div class="modal fade" id="zeMysteryPlayModal" tabindex="-1" aria-hidden="true" data-mystery-play-modal>
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">

                    <div class="modal-header">
                        <div class="w-100 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h2 class="modal-title h4 mb-0 fw-bold" data-mystery-title>[% text:mystery_box %]</h2>
                            </div>
                            <div class="d-flex flex-wrap gap-3 text-body-secondary">
                                <span class="fs-6" data-mystery-box-count>[% text:zero_box_current %]</span>
                                <span class="fs-6 border-start ps-3" data-mystery-max-bet>[% text:maximum_value %]</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                    </div>

                    <div class="modal-body p-4">

                        <div class="card result-card d-none mb-3" data-mystery-status-container>
                            <div class="card-body text-center fw-bold fs-5" data-mystery-status></div>
                        </div>

                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0 fw-bold" data-mystery-round-title>[% text:round_ready %]</h5>
                                        <span class="text-success fw-bold fs-5" data-mystery-payout-head>[% text:reward_alternate %]</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="ze-mbox-board" data-mystery-board></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="text-muted text-uppercase mb-1">[% text:current_balance %]</h6>
                                        <h4 class="text-success mb-4" data-mystery-credit>[% text:zero_credit %]</h4>

                                        <h6 class="text-muted text-uppercase mb-1">[% text:credit_amount %]</h6>
                                        <input type="number" step="0.01" min="0.01" class="form-control mb-1" data-mystery-bet-input>
                                        <div class="text-muted small mb-4" data-mystery-bet-hint>[% text:credit_range %]</div>

                                        <h6 class="text-muted text-uppercase mb-2">[% text:difficulty_level %]</h6>
                                        <div class="d-flex flex-wrap gap-2 mb-4" data-mystery-difficulties></div>

                                        <div class="row g-2 mb-4">
                                            <div class="col-6">
                                                <div class="zmb-stat-box">
                                                    <small class="text-muted d-block">[% text:multiplier %]</small>
                                                    <strong class="text-warning fs-5" data-mystery-multiplier>[% text:x1_lowercase %]</strong>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="zmb-stat-box">
                                                    <small class="text-muted d-block">[% text:probability %]</small>
                                                    <strong class="text-info fs-5" data-mystery-chance>%0</strong>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="zmb-stat-box">
                                                    <small class="text-muted d-block">[% text:successful_round %]</small>
                                                    <strong class="text-success fs-5" data-mystery-wins>0</strong>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="zmb-stat-box">
                                                    <small class="text-muted d-block">[% text:potential %]</small>
                                                    <strong class="text-white fs-5" data-mystery-payout>-</strong>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-grid gap-2">
                                            <button type="button" class="btn btn-primary btn-lg" data-mystery-start-btn>[% text:start_game %]</button>
                                            <button type="button" class="btn btn-light btn-lg d-none" data-mystery-continue-btn>[% text:new_round_continue %]</button>
                                            <button type="button" class="btn btn-success btn-lg fw-bold d-none" data-mystery-claim-btn>[% text:winnings_collect %]</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header text-body-secondary fw-bold">
                                        [% text:latest_winners %]
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive" data-mystery-scoreboard></div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

[% script "Scripts/Main/main.mysteryboxes.php" bundle="modal"  %]
</div>
