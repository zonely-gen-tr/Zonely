<div class="developer-page developer-page--event developer-page--scratchcards" data-developer-view="main.scratchcards">
[% server:prepare_scratchcardslisturl_scratchcardsplayurl_scratchcardsloggedin %]


<main id="zeScratchcardsPage"
    data-list-url="[% server:value_scratchcardslisturl_data_list_url %]"
    data-play-url="[% server:value_scratchcardsplayurl_data_play_url %]"
    data-logged-in="[% server:value_scratchcardsloggedin_data_logged_in %]">
    <div class="developer-page-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold mb-0">[% text:scratch_and_win %]</h1>
        </div>

        [% server:if_not_scratchcardsloggedin %]
            <div class="alert ze-scratch-login-alert mb-4" role="alert">
                [% text:sign_in_to_play_scratch_card %]
            </div>

        [% server:end_not_scratchcardsloggedin %]
        <div class="developer-activity-grid" data-scratchcards-grid></div>

        <div class="modal fade" id="zeScratchPreviewModal" tabindex="-1" aria-hidden="true" data-scratch-preview-modal>
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="ze-modal-head-content d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 w-100 pe-3">
                            <div>
                                <h2 class="modal-title h4 fw-bold mb-0" data-scratch-preview-title>[% text:card %]</h2>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill text-bg-secondary px-3 py-2 fw-medium" data-scratch-preview-count>[% text:zero_reward %]</span>
                                <span class="badge rounded-pill text-bg-success px-3 py-2 fw-medium" data-scratch-preview-price>-</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                    </div>
                    <div class="modal-body pt-2">
                        <div class="row g-4">
                            <div class="col-12 mt-4">
                                <h5 class="fw-bold mb-3 px-1">[% text:all_rewards %]</h5>
                                <div class="row g-3" data-scratch-preview-rewards></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        <button type="button" class="btn btn-primary px-4" data-scratch-preview-play-btn>[% text:open_scratch_card %]</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="zeScratchPlayModal" tabindex="-1" aria-hidden="true" data-scratch-play-modal>
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="ze-modal-head-content d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 w-100 pe-3">
                            <div>
                                <h2 class="modal-title h4 fw-bold mb-0" data-scratch-play-title>[% text:card %]</h2>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill text-bg-secondary px-3 py-2 fw-medium" data-scratch-play-count>[% text:zero_reward %]</span>
                                <span class="badge rounded-pill text-bg-warning px-3 py-2 fw-medium" data-scratch-play-price>-</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                    </div>
                    <div class="modal-body pt-2">
                        <div class="ze-scratch-shell">
                            <div class="ze-scratch-status fw-medium mb-3" data-scratch-status></div>

                            <div class="ze-scratch-stage position-relative">

                                <div class="ze-scratch-board" data-scratch-board></div>
                            </div>

                            <div class="card d-none ze-scratch-result-card mt-4" data-scratch-result-box>
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
                                        <div class="ze-scratch-result-media d-none" data-scratch-result-media></div>
                                        <div>
                                            <div class="text-secondary small text-uppercase fw-bold mb-1">[% text:result %]</div>
                                            <div class="h4 fw-bold mb-2" data-scratch-result-title>-</div>
                                            <div class="text-muted" data-scratch-result-desc></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        <button type="button" class="btn btn-primary px-4" data-scratch-play-btn>[% text:scratch %]</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

[% script "Scripts/Main/main.scratchcards.php" bundle="modal"  %]
</div>
