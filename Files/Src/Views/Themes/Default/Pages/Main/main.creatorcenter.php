<div class="developer-page developer-page--community developer-page--creatorcenter" data-developer-view="main.creatorcenter">
[% server:prepare_mvcfragmentvars %]


<main class="creator-feed" id="creatorFeed_[% server:value_creatoruiuid_element_id %]" data-ui-version="25" data-logged-in="[% server:value_creatorisloggedin_data_logged_in %]">
    <div class="developer-page-body">
                <header class="card card-body d-flex flex-row flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <h1 class="h3 mb-0">[% text:content_creators %]</h1>
                    <button type="button" class="btn btn-primary" data-cf-open-submit>[% text:content_send %]</button>
                </header>
                <div class="row g-3">
                    <aside class="col-12 col-lg-3">
                        <nav class="nav nav-pills cf-tabs gap-2 flex-lg-column" role="tablist">
                            <button type="button" class="nav-link active" data-bs-toggle="tab"
                                data-bs-target="#cf_feed_[% server:value_creatoruiuid_target %]">[% text:content_alternate %]</button>
                            <button type="button" class="nav-link" data-bs-toggle="tab"
                                data-bs-target="#cf_mine_[% server:value_creatoruiuid %]">[% text:my_content %]</button>
                            <button type="button" class="nav-link" data-bs-toggle="tab"
                                data-bs-target="#cf_rewards_[% server:value_creatoruiuid_primary %]">[% text:rewards %]</button>
                        </nav>
                    </aside>
                    <div class="tab-content col-12 col-lg-9">
                        <section class="tab-pane fade show active" id="cf_feed_[% server:value_creatoruiuid_tertiary %]">
                            <div class="cf-filter-row nav nav-pills gap-2 mb-3" data-cf-platform-filters>
                                <button type="button" class="cf-filter-btn btn btn-outline-secondary active" data-platform="">[% text:all %]</button>
                                <button type="button" class="cf-filter-btn btn btn-outline-secondary" data-platform="youtube">[% text:youtube_alternate %]</button>
                                <button type="button" class="cf-filter-btn btn btn-outline-secondary" data-platform="tiktok">[% text:tiktok %]</button>
                            </div>
                            <div class="cf-feed-grid" data-cf-feed-grid></div>
                            <p class="alert alert-secondary cf-empty d-none" data-cf-feed-empty>[% text:no_published_content_yet %]</p>
                        </section>

<div class="tab-pane fade" id="cf_mine_[% server:value_creatoruiuid_alternate %]">

                [% server:if_creatorisloggedin %]
                    <div class="cf-panel">
                        <div class="cf-panel-head"><h3 class="mb-0">[% text:my_content %]</h3></div>
                        <div class="p-0">
                            <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 datatable" id="cfMyTable_[% server:value_creatoruiuid_detail %]" data-cf-my-table data-datatable="true">
                                    <thead><tr class="text-uppercase">
                                            <th class="ps-4">[% text:preview %]</th>
                                            <th>[% text:content %]</th>
                                            <th>[% text:platform %]</th>
                                            <th>[% text:status %]</th>
                                            <th class="text-end pe-4">[% text:actions %]</th>
                                        </tr></thead>
                                    <tbody data-cf-my-body></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                [% server:else_creatorisloggedin %]
                    <div class="cf-login"><i class="mb-3" data-developer-icon="person" aria-hidden="true"></i><div class="fw-bold fs-3 mb-2">[% text:sign_in_to_view_your_content %]</div><a class="btn btn-primary mt-3" href="/login">[% text:sign_in %]</a></div>

                [% server:end_creatorisloggedin %]
            </div>

            <div class="tab-pane fade" id="cf_rewards_[% server:value_creatoruiuid_item %]">
                <div class="cf-panel">
                    <div class="cf-panel-body">
                        <div class="cf-reward-top">
                            <div><h3 class="mb-1">[% text:score_rewards %]</h3></div>
                            <div class="cf-score-box d-none" data-cf-score-box><div class="cf-muted fs-8 mb-1">[% text:creator_your_score %]</div><div class="fw-bolder fs-2"><span data-cf-points>0</span> [% text:score_lowercase %]</div></div>
                        </div>
                        <div class="cf-reward-grid" data-cf-rewards></div>
                        <div class="cf-empty d-none" data-cf-rewards-empty>[% text:no_reward_defined_yet %]</div>
                    </div>
                </div>
            </div>
        </div>

        </div><div class="modal fade" id="cf_submit_modal_[% server:value_creatoruiuid_state %]" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-700px">
                <div class="modal-content">

                    [% server:if_creatorisloggedin_primary %]
                        <form data-cf-submit-form>
                            <div class="modal-header"><h3 class="mb-0">[% text:content_send %]</h3><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
                            <div class="modal-body">
                                <div class="cf-submit-disabled d-none mb-5" data-cf-submit-disabled>[% text:content_submission_is_currently_closed %]</div>
                                <div class="mb-5"><label class="form-label required fw-bold">[% text:youtube_or_tiktok_link %]</label><input type="url" class="form-control" name="url" maxlength="1000" placeholder="[% text:url_loading_lowercase %]" required></div>
                                <div><label class="form-label fw-bold">[% text:content_title %]</label><input type="text" class="form-control" name="title" maxlength="255" placeholder="[% text:automatic_title_used_if_left_blank %]"></div>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button><button type="submit" class="btn btn-primary" data-cf-submit>[% text:send %]</button></div>
                        </form>

                    [% server:else_creatorisloggedin_primary %]
                        <div class="modal-header"><h3 class="mb-0">[% text:content_send %]</h3><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
                        <div class="modal-body"><div class="cf-login"><i class="mb-3" data-developer-icon="box-arrow-in-right" aria-hidden="true"></i><div class="fw-bold fs-3 mb-2">[% text:sign_in_to_submit_content %]</div><a class="btn btn-primary mt-3" href="/login">[% text:sign_in %]</a></div></div>

                    [% server:end_creatorisloggedin_primary %]
                </div>
            </div>
        </div>

        <div class="modal fade" id="cf_preview_modal_[% server:value_creatoruiuid_content %]" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header"><h3 class="mb-0 text-truncate pe-4" data-cf-preview-title>[% text:content %]</h3><button type="button" class="btn btn-sm btn-icon btn-light" data-bs-dismiss="modal"><i data-developer-icon="x-lg" aria-hidden="true"></i></button></div>
                    <div class="modal-body"><div class="cf-preview-shell" data-cf-preview-body></div></div>
                    <div class="modal-footer justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3" data-cf-preview-user></div>
                        <div class="cf-preview-actions">
                            <button type="button" class="btn btn-light cf-like-main" data-cf-modal-like><i class="me-2" data-developer-icon="heart" aria-hidden="true"></i><span data-cf-modal-like-count>0</span></button>
                            <a class="btn btn-light-primary" data-cf-platform-like target="_blank" rel="noopener"><i class="me-2" data-developer-icon="hand-thumbs-up" aria-hidden="true"></i><span data-cf-platform-like-text>[% text:on_platform_like %]</span></a>
                            <a class="btn btn-light" data-cf-platform-comment target="_blank" rel="noopener"><i class="me-2" data-developer-icon="chat" aria-hidden="true"></i>[% text:leave_comment %]</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form class="d-none" data-cf-csrf>[% server:value_csrf %]</form>
    </div>
</main>

[% script "Scripts/Main/main.creatorcenter.php" bundle="data-table" config="pages_main_main_creatorcenter_data_table" attrs='data-zonely-dependency-mode="soft"' %]
</div>
