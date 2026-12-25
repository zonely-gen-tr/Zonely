<div class="developer-page developer-page--event developer-page--crates" data-developer-view="main.crates">
[% server:prepare_crateslisturl_cratesopenurl_cratesloggedin %]


<main id="zeCratesPage"
    data-list-url="[% server:value_crateslisturl_data_list_url %]"
    data-open-url="[% server:value_cratesopenurl_data_open_url %]"
    data-logged-in="[% server:value_cratesloggedin_data_logged_in %]">
    <div class="developer-page-body">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">[% text:crates %]</h1>
            </div>
        </div>

        [% server:if_not_cratesloggedin %]
            <div class="alert alert-warning" role="alert">
                [% text:sign_in_to_spin_the_crate %]
            </div>

        [% server:end_not_cratesloggedin %]
        <div class="developer-activity-grid" data-crates-grid></div>

        <div class="modal fade" id="zeCratePreviewModal" tabindex="-1" aria-hidden="true" data-crate-preview-modal>
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="ze-modal-head-content d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h2 class="modal-title h4 mb-0" data-crate-preview-title>[% text:crate %]</h2>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge text-bg-secondary" data-crate-preview-count>[% text:zero_reward %]</span>
                                <span class="badge text-bg-success" data-crate-preview-price>-</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-4">
                            <div class="col-lg-4">
                                <div data-crate-preview-art></div>
                            </div>
                            <div class="col-lg-8">
                                <div class="row g-3" data-crate-preview-rewards></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        <button type="button" class="btn btn-primary" data-crate-preview-open-btn>[% text:crate_open %]</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="zeCrateOpenModal" tabindex="-1" aria-hidden="true" data-crate-open-modal>
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="ze-modal-head-content d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h2 class="modal-title h5 fw-bold mb-0" data-crate-open-title>[% text:crate %]</h2>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge text-bg-secondary" data-crate-open-count>[% text:zero_reward %]</span>
                                <span class="badge text-bg-warning" data-crate-open-price>-</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                    </div>
                    <div class="modal-body">
                        <div class="ze-crate-open-shell">
                            <div class="ze-crate-open-status" data-crate-status></div>

                            <div class="ze-crate-reel-stage" data-crate-spin-stage>
                                <div class="ze-crate-reel-window" data-crate-spin-window>
                                    <div class="ze-crate-reel-strip" data-crate-rewards></div>
                                    <div class="ze-crate-reel-pointer"></div>
                                </div>
                            </div>

                            <div class="card d-none ze-crate-result-card mt-3" data-crate-result>
                                <div class="card-body">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
                                        <div class="ze-result-media d-none" data-crate-result-media></div>
                                        <div class="min-w-0">
                                            <div class="text-body-secondary small text-uppercase fw-semibold mb-1">[% text:crate %]</div>
                                            <div class="small fw-semibold mb-3" data-crate-result-crate-name>-</div>
                                            <div class="text-body-secondary small text-uppercase fw-semibold mb-1">[% text:result %]</div>
                                            <div class="h5 fw-bold mb-1" data-crate-result-title>-</div>
                                            <div class="text-body-secondary small" data-crate-result-desc></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        <button type="button" class="btn btn-primary" data-crate-open-btn>[% text:spin %]</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

[% script "Scripts/Main/main.crates.php" bundle="modal"  %]
</div>
