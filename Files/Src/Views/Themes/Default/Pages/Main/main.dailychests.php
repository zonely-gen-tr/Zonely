<div class="developer-page developer-page--event developer-page--dailychests" data-developer-view="main.dailychests">
[% server:prepare_dailychestslisturl_dailychestsopenurl_dailychestsloggedin %]


<main id="zeDailyChestsPage"
    data-list-url="[% server:value_dailychestslisturl_data_list_url %]"
    data-open-url="[% server:value_dailychestsopenurl_data_open_url %]"
    data-logged-in="[% server:value_dailychestsloggedin_data_logged_in %]">
    <div class="developer-page-body">
        <div class="mb-4">
            <h1 class="h3 mb-0 fw-bold">[% text:daily_reward_crates %]</h1>
        </div>

        [% server:if_not_dailychestsloggedin %]
            <div class="alert alert-warning border-0 rounded-4 text-center mx-auto mb-4" style="max-width: 600px;" role="alert">
                [% text:sign_in_to_open_daily_crate %]
            </div>

        [% server:end_not_dailychestsloggedin %]
        <div class="developer-activity-grid" data-daily-grid></div>

        <div class="modal fade" id="zeDailyChestModal" tabindex="-1" aria-hidden="true" data-daily-modal>
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <h5 class="modal-title fw-bold" data-daily-title>[% text:daily_crate %]</h5>
                            <div class="d-flex gap-2">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success" data-daily-price-badge>-</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                    </div>

                    <div class="modal-body">
                        <div id="dailyAlertMessage" class="alert d-none mb-4 border-0 text-center" role="alert" data-daily-status></div>

                        <div class="row g-4 align-items-stretch">
                            <div class="col-md-6 d-flex flex-column">
                                <div class="zn-daily-stage mb-3" data-daily-stage>
                                    <img src="" id="chestIcon" class="img-fluid mb-4" alt="[% text:crate_alternate %]">
                                    <h4 class="fw-bold mb-1" data-daily-stage-title>[% text:ready %]</h4>
                                    <p class="text-muted mb-0 small" data-daily-stage-text>[% text:one_attempt_per_day %]</p>
                                </div>
                                <button type="button" class="btn btn-primary py-3" data-daily-open-btn>[% text:crate_open_alternate %]</button>
                            </div>

                            <div class="col-md-6 d-flex flex-column">
                                <div class="card zn-daily-info-card mb-3">
                                    <div class="card-body p-3">
                                        <h6 class="text-uppercase text-muted fw-bold mb-3 small">[% text:information %]</h6>
                                        <ul class="list-group list-group-flush bg-transparent">
                                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center border-light-subtle">
                                                <span class="text-muted small">[% text:reward_pool %]</span>
                                                <span class="fw-medium small" data-daily-reward-value>-</span>
                                            </li>
                                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center border-light-subtle">
                                                <span class="text-muted small">[% text:distribution %]</span>
                                                <span class="fw-medium small" data-daily-chance-value>-</span>
                                            </li>
                                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center border-light-subtle">
                                                <span class="text-muted small">[% text:opening %]</span>
                                                <span class="fw-medium small" data-daily-open-count>-</span>
                                            </li>
                                            <li class="list-group-item bg-transparent px-0 py-2 d-flex justify-content-between align-items-center border-bottom-0">
                                                <span class="text-muted small">[% text:status %]</span>
                                                <span class="fw-medium small text-end" data-daily-last-opened>-</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="flex-grow-1" data-daily-history></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

[% script "Scripts/Main/main.dailychests.php" bundle="modal"  %]
</div>
