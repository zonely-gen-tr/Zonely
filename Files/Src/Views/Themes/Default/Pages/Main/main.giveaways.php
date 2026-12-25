<div class="developer-page developer-page--event developer-page--giveaways" data-developer-view="main.giveaways">
[% server:prepare_mvcfragmentvars %]

[% server:if_zgtarget_equal_aways %]
    <main class="zn-giveaway-page">
        <div class="developer-page-body">

            [% server:if_zgaction_equal_getall %]
                <div class="card developer-giveaway-stats mb-4">
                    <div class="card-body p-0">
                        <div class="row g-3">

                            [% server:prepare_statitems %]

                            [% server:loop_statitems_as_stat %]
                                <div class="col-6 col-md-4 col-xl">
                                    <div class="developer-giveaway-stat">
                                        <span class="zn-giveaway-stat-icon">
                                            <i data-feather="[% server:value_stat_data_feather %]"></i>
                                        </span>
                                        <div class="developer-giveaway-stat-value">[% server:value_stat %]</div>
                                        <div class="zn-giveaway-stat-label">[% server:value_stat_primary %]</div>
                                    </div>
                                </div>

                            [% server:end_statitems_as_stat %]
                        </div>
                    </div>
                </div>
                <div class="row g-3 g-xl-4">

                    [% server:if_zggiveaways %]

                        [% server:loop_zggiveaways_as_giveaway %]

                            [% server:prepare_status_countdownenabled %]
            <div class="col-12 col-lg-6">
                <article class="card developer-giveaway-list-card h-100 overflow-hidden">
                    <div class="ratio ratio-21x9 bg-body-tertiary">
                        <img class="lozad object-fit-cover"
                            data-src="/Files/Assets/img/giveaways/[% server:value_giveaway_image_data_src %].[% server:value_giveaway_image_type_data_src %]"
                            alt="[% server:value_giveaway_name_alt_text %]">
                    </div>
                    <div class="card-body">
                        <header class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-2">
                            <h2 class="h5 mb-0">[% server:value_giveaway_name %]</h2>
                            <span class="developer-giveaway-status is-[% server:value_status_key_css_class %]">[% server:value_status_label %]</span>
                        </header>
                        <p class="text-body-secondary">[% server:value_giveaway_description %]</p>
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item">[% server:value_giveaway_participant_count %]/[% server:value_giveaway_limitedusers %]</li>
                            <li class="list-inline-item">[% server:value_giveaway_winner_count %] [% text:winner_alternate %]</li>
                        </ul>
                    </div>
                    <footer class="card-footer d-flex flex-wrap gap-2 align-items-center justify-content-between">
                        [% server:if_countdownenabled %]
                            <span data-giveaway-countdown data-mode="[% server:value_status_countdown_mpay_data_mpay %]"
                                data-target="[% server:value_status_countdown_target_data_target %]">[% server:value_status_countdown_target_status_countdown_mpay %]</span>
                        [% server:elseif_status_key_equal_ended %]
                            <span class="text-body-secondary">[% text:giveaway_ended %]</span>
                        [% server:end_countdownenabled %]
                        <a href="/giveaway/[% server:value_giveaway_wazid_url %]" class="btn btn-outline-primary ms-auto">[% text:view %]</a>
                    </footer>
                </article>
            </div>

[% server:end_zggiveaways_as_giveaway %]

                    [% server:else_zggiveaways %]
                        <div class="col-12">
                            [% server:text_giveaway_not_found %] </div>

                    [% server:end_zggiveaways %]
                </div>
                <div class="zn-giveaway-section-title d-flex flex-wrap align-items-center justify-content-between gap-2 mt-5 mb-3">
                    <h2 class="h4 mb-0">[% text:past_giveaways %]</h2>
                    <span class="badge bg-body-tertiary text-body border">[% text:latest_4 %]</span>
                </div>
                <div class="row g-3 g-xl-4">

                    [% server:if_zgpastgiveaways %]

                        [% server:loop_zgpastgiveaways_as_giveaway %]

                            [% server:prepare_hookid_pastproducts_pastwinners_pasttotalvalue_meta %]
                            <div class="col-12 col-xl-6">
                                <div class="card developer-closed-giveaway-card overflow-hidden h-100">
                                    <div class="row g-0 h-100">
                                        <div class="col-md-4">
                                            <img
                                                class="developer-closed-giveaway-image lozad w-100 object-fit-cover"
                                                data-src="/Files/Assets/img/giveaways/[% server:value_giveaway_image %].[% server:value_giveaway_image_type %]"
                                                alt="[% server:value_giveaway_name_primary %]">
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body d-flex flex-column h-100 p-3 p-lg-4">
                                                <div class="d-flex align-items-start justify-content-between gap-3">
                                                    <div class="min-w-0">
                                                        <div class="zn-giveaway-card-title mb-1">
                                                            [% server:value_giveaway_name_tertiary %] </div>
                                                        <div class="zn-giveaway-card-desc mb-0">
                                                            [% server:value_giveaway_description_primary %] </div>
                                                    </div>
                                                    <span class="developer-giveaway-status is-ended">
                                                        [% text:announced %]</span>
                                                </div>
                                                <div class="d-flex flex-wrap gap-2 my-3">
                                                    <span class="developer-giveaway-status">
                                                        <i data-developer-icon="people" aria-hidden="true"></i>
                                                        [% server:value_giveaway_participant_count_primary %] [% text:participant %]</span>
                                                    <span class="developer-giveaway-status">
                                                        <i data-developer-icon="award" aria-hidden="true"></i>
                                                        [% server:value_giveaway_winner_count_primary %] [% text:winner_alternate %]</span>
                                                    [% if pastTotalValue %]<span class="badge bg-body-tertiary text-body">[% server:value_pasttotalvalue %]</span>[% endif %]
                                                </div>

                                                [% server:if_pastwinners %]
                                                    <div class="d-flex flex-wrap gap-2 mb-3">

                                                        [% server:loop_pastwinners_as_winner %]

                                                            [% server:prepare_uid_avatardisplay_avatarframeurl %]
                                                            <span
                                                                class="avatar-stack developer-giveaway-winner-avatar user-span"
                                                                data-user-id="[% server:value_uid_user_id %]"
                                                                data-zonely-menu-trigger="click"
                                                                data-zonely-menu-placement="bottom-end">
                                                                <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_data_src %]" alt="">

                                                                [% server:if_avatarframeurl_not_equal %]
                                                                    <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_data_src %]" alt="">

                                                                [% server:end_avatarframeurl_not_equal %]
                                                            </span>

                                                        [% server:end_pastwinners_as_winner %]
                                                    </div>

                                                [% server:end_pastwinners %]
                                                <a
                                                    href="/giveaway/[% server:value_giveaway_wazid %]"
                                                    class="btn btn-outline-primary align-self-start mt-auto"
                                                    onclick="if (typeof loadPage === 'function') { event.preventDefault(); loadPage(this.getAttribute('href')); }">
                                                    [% text:content_view %]</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        [% server:end_zgpastgiveaways_as_giveaway %]

                    [% server:else_zgpastgiveaways %]
                        <div class="col-12">
                            [% server:text_past_giveaway_not_found %] </div>

                    [% server:end_zgpastgiveaways %]
                </div>

            [% server:elseif_zgaction_equal_listener_zgid_zgdetail %]

                [% server:prepare_detailstatus_participantcount_chanceint_chancewinner %]
                <div class="developer-giveaway-detail vstack gap-3">
            <a class="btn btn-outline-secondary align-self-start" href="/giveaway">[% text:back_alternate %]</a>
            <header class="card overflow-hidden">
                <div class="row g-0 align-items-stretch">
                    <div class="col-md-5">
                        <img class="developer-giveaway-cover w-100 h-100 object-fit-cover lozad"
                            data-src="/Files/Assets/img/giveaways/[% server:value_zgdetail_image_data_src %].[% server:value_zgdetail_image_type_data_src %]"
                            alt="[% server:value_zgdetail_name_alt_text %]">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body h-100 d-flex flex-column justify-content-center gap-2 p-3 p-lg-4">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge text-bg-secondary is-[% server:value_detailstatus_key_css_class %]">[% server:value_detailstatus_label %]</span>
                                <span class="badge bg-body-tertiary text-body">
                                    [% server:value_participantcount %]/[% server:value_zgdetail_limitedusers %] [% text:participants %]
                                </span>
                            </div>
                            <h1 class="h2 mb-0">[% server:value_zgdetail_name %]</h1>
                            <div class="text-body-secondary">[% server:value_zgdetail_description %]</div>
                            [% server:if_detailstatus_countdown_target_not_equal %]
                                <p class="fw-semibold mb-0" data-giveaway-countdown
                                    data-mode="[% server:value_detailstatus_countdown_mpay_data_mpay %]"
                                    data-target="[% server:value_detailstatus_countdown_target_data_target %]">
                                    [% server:value_detailstatus_countdown_target_detailstatus_countdown_mpay %]
                                </p>
                            [% server:else_detailstatus_countdown_target_not_equal %]
                                <p class="text-body-secondary mb-0">[% text:giveaway_ended %]</p>
                            [% server:end_detailstatus_countdown_target_not_equal %]
                        </div>
                    </div>
                </div>
            </header>
            [% server:value_zgbroadcasting %]
            <div class="row g-3 align-items-start">
                <section class="col-lg-8">
                    <div class="card">
                        <div class="card-header"><nav class="nav nav-pills developer-giveaway-tabs gap-2" role="tablist"><button class="nav-link [% server:value_zgjoined_css_class %]" data-bs-toggle="tab" data-bs-target="#zgPrizes"
            type="button" role="tab" aria-controls="zgPrizes">[% text:rewards %]</button>
[% server:if_detailstatus_key_not_equal_ended %]<button class="nav-link [% server:value_zgjoined %]" data-bs-toggle="tab" data-bs-target="#zgJoin"
            type="button" role="tab" aria-controls="zgJoin">[% text:join %]</button>[% server:end_detailstatus_key_not_equal_ended %]
[% server:if_detailstatus_key_equal_active %]<button class="nav-link " data-bs-toggle="tab" data-bs-target="#zgParticipants"
            type="button" role="tab" aria-controls="zgParticipants">[% text:participants %]</button>[% server:end_detailstatus_key_equal_active %]
[% server:if_detailstatus_key_equal_ended %]<button class="nav-link " data-bs-toggle="tab" data-bs-target="#zgWinners"
            type="button" role="tab" aria-controls="zgWinners">[% text:winners %]</button>[% server:end_detailstatus_key_equal_ended %]</nav></div>
                        <div class="card-body">

<div class="tab-content">
                            <div class="tab-pane fade [% server:value_zgjoined_primary %]" id="zgPrizes">
                                <div class="row g-3">

                                    [% server:if_zgdetailproducts %]

                                        [% server:loop_zgdetailproducts_as_productrow %]

                                            [% server:prepare_meta_productwinners %]
        <div class="col-12 col-xl-6">
            <div class="card zn-prize-card h-100">
                <div class="card-body d-flex align-items-start gap-3">
                    <div class="zn-prize-media">
                        [% server:if_meta_image_not_equal %]
                            <img class="lozad" data-src="[% server:value_meta_image_data_src %]" alt="">
                        [% server:else_meta_image_not_equal %]
                            <span class="d-grid place-items-center"><i data-feather="[% server:value_meta_icon_data_feather %]"></i></span>
                        [% server:end_meta_image_not_equal %]
                    </div>
                    <div>
                        <h2 class="h5 mb-1">[% server:value_meta_title %]</h2>
                        <div class="text-body-secondary mb-2">[% server:value_meta_description %]</div>
                        <span class="badge text-bg-secondary">[% server:value_meta_winners %] [% text:lucky %]</span>
                        [% server:if_meta_show_value %]
                            [% if meta.total_value %]<span class="badge bg-body-tertiary text-body">[% server:value_meta_total_value %]</span>[% endif %]
                        [% server:end_meta_show_value %]
                    </div>
                </div>
                <div class="card-footer zn-prize-footer">

[% server:if_productwinners %]
                                                            <div class="d-flex flex-wrap gap-2">

                                                                [% server:loop_productwinners_as_winner %]

                                                                    [% server:prepare_uid_avatardisplay_avatarframeurl_primary %]
                                                                    <span
                                                                        class="avatar-stack developer-giveaway-winner-avatar user-span"
                                                                        data-user-id="[% server:value_uid %]"
                                                                        data-zonely-menu-trigger="click"
                                                                        data-zonely-menu-placement="bottom-end">
                                                                        <img class="avatar-img lozad" data-src="[% server:value_avatardisplay %]" alt="">

                                                                        [% server:if_avatarframeurl_not_equal_primary %]
                                                                            <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl %]" alt="">

                                                                        [% server:end_avatarframeurl_not_equal_primary %]
                                                                    </span>

                                                                [% server:end_productwinners_as_winner %]
                                                            </div>

                                                        [% server:else_productwinners %]
                                                            <span class="text-body-secondary small">
                                                                [% text:winner_not_determined_yet %]</span>

                                                        [% server:end_productwinners %]
                                                    </div>
                                                </div>
                                            </div>

                                        [% server:end_zgdetailproducts_as_productrow %]

                                    [% server:else_zgdetailproducts %]
                                        <div class="col-12">
                                            [% server:text_reward_not_found %] </div>

                                    [% server:end_zgdetailproducts %]
                                </div>
                            </div>

                            [% server:if_detailstatus_key_not_equal_ended_primary %]
                                <div class="tab-pane fade [% server:value_zgjoined_tertiary %]" id="zgJoin">

                                    [% server:if_detailstatus_key_equal_upcoming %]
                                        [% server:text_giveaway_starts_soon %]

                                    [% server:elseif_not_zgloggedin %]
                                        <div class="text-center py-4">
                                            [% server:text_sign_in_required %] <a href="/login" class="btn btn-primary">
                                                <i class="me-1" data-developer-icon="box-arrow-in-right" aria-hidden="true"></i>
                                                [% text:sign_in %]</a>
                                        </div>

                                    [% server:elseif_zgcurrentdiscordid_equal %]
                                        <div class="text-center py-4">
                                            [% server:text_discord_account_must_be_linked %] <button
                                                type="button"
                                                class="btn btn-primary"
                                                onclick="window.open('/discord-verify-round-router','name','width=600,height=10000')">
                                                [% text:account_link %]</button>
                                        </div>

                                    [% server:else_detailstatus_key_equal_upcoming %]

                                        [% server:if_zgjoined %]
                                            [% server:text_giveaway_joined %]

                                        [% server:end_zgjoined %]

                                        [% server:if_zgservers %]
                                            <div class="row g-3 mb-4">

                                                [% server:loop_zgservers_as_server %]

                                                    [% server:prepare_serverid_serverurl_serverjoined %]
                                                    <div class="col-12 col-lg-6">
                                                        <div class="zn-discord-card" data-guild-id="[% server:value_serverid_data_guild_id %]">
                                                            <div class="d-flex align-items-center gap-3">
                                                                <img class="zn-discord-logo" data-guild-logo alt="">
                                                                <div class="flex-grow-1 min-w-0">
                                                                    <div class="zn-discord-name" data-guild-name>
                                                                        [% text:discord_server %]</div>
                                                                    <div class="zn-discord-meta">
                                                                        <span data-guild-online>-</span> [% text:online %]</div>
                                                                </div>

                                                                [% server:if_serverjoined %]
                                                                    <span class="developer-giveaway-status is-active">
                                                                        <i data-developer-icon="check2" aria-hidden="true"></i>
                                                                        [% text:joined %]</span>

                                                                [% server:elseif_serverurl_not_equal %]
                                                                    <a href="[% server:value_serverurl_url %]" target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                                                                        [% text:join %]</a>

                                                                [% server:end_serverjoined %]
                                                            </div>
                                                        </div>
                                                    </div>

                                                [% server:end_zgservers_as_server %]
                                            </div>

                                        [% server:end_zgservers %]

                                        [% server:if_not_zgjoined %]
                                            <form action="" method="post" enctype="multipart/form-data" class="text-center">

                                                [% server:if_has_recaptcha_is_object_recaptcha_method_exists_recaptcha %]
                                                    <div class="mb-3">
                                                        [% server:value_recaptcha %] </div>

                                                [% server:end_has_recaptcha_is_object_recaptcha_method_exists_recaptcha %]
                                                [% server:value_csrf %] <div class="d-flex flex-wrap justify-content-center gap-2">
                                                    <button
                                                        type="button"
                                                        class="btn btn-light"
                                                        onclick="window.open('/discord-server-listener','name','width=600,height=10000')">
                                                        [% text:server_membership_check %]</button>
                                                    <button type="submit" class="btn btn-primary" name="joined">
                                                        [% text:giveaway_join %]</button>
                                                </div>
                                            </form>

                                        [% server:end_not_zgjoined %]

                                    [% server:end_detailstatus_key_equal_upcoming %]
                                </div>

                            [% server:end_detailstatus_key_not_equal_ended_primary %]

                            [% server:if_detailstatus_key_equal_active_primary %]
                                <div class="tab-pane fade" id="zgParticipants">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                                        <h3 class="h6 mb-0">[% text:latest_participants %]</h3>
                                        <input
                                            type="search"
                                            class="form-control zn-table-search w-auto"
                                            data-table-filter="#zgParticipantsTable"
                                            placeholder="[% text:search %]">
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle" id="zgParticipantsTable">
                                            <thead>
                                                <tr>
                                                    <th>[% text:user %]</th>
                                                    <th>[% text:participation_date %]</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                [% server:loop_zgdetailparticipants_as_participant %]

                                                    [% server:prepare_uid %]
                                                    <tr>
                                                        <td>[% server:value_uid_primary %]</td>
                                                        <td>[% server:value_participant_joined_kick %]</td>
                                                    </tr>

                                                [% server:end_zgdetailparticipants_as_participant %]
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            [% server:end_detailstatus_key_equal_active_primary %]

                            [% server:if_detailstatus_key_equal_ended_primary %]
                                <div class="tab-pane fade" id="zgWinners">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                                        <h3 class="h6 mb-0">[% text:latest_winners %]</h3>
                                        <input
                                            type="search"
                                            class="form-control zn-table-search w-auto"
                                            data-table-filter="#zgWinnersTable"
                                            placeholder="[% text:search %]">
                                    </div>

                                    [% server:if_zgdetailwinners %]
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle" id="zgWinnersTable">
                                                <thead>
                                                    <tr>
                                                        <th>[% text:user %]</th>
                                                        <th>[% text:reward %]</th>
                                                        <th>[% text:date %]</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    [% server:loop_zgdetailwinners_as_winner %]

                                                        [% server:prepare_uid_productid_winnerprize %]
                                                        <tr>
                                                            <td>[% server:value_uid_tertiary %]</td>
                                                            <td>[% server:value_winnerprize_title %]</td>
                                                            <td>[% server:value_winner_joined_kick %]</td>
                                                        </tr>

                                                    [% server:end_zgdetailwinners_as_winner %]
                                                </tbody>
                                            </table>
                                        </div>

                                    [% server:else_zgdetailwinners %]
                                        [% server:text_winner_not_found %]

                                    [% server:end_zgdetailwinners %]
                                </div>

                            [% server:end_detailstatus_key_equal_ended_primary %]
                        </div>
                        </div></div>
                </section>
                <aside class="col-lg-4">
                    <dl class="card mb-0">
                        <div class="card-body d-grid gap-3">
                            <div class="d-flex justify-content-between gap-2">
                                <dt class="fw-normal text-body-secondary">[% text:status %]</dt><dd class="fw-semibold mb-0">[% server:value_detailstatus_label_primary %]</dd>
                            </div>
<div class="d-flex justify-content-between gap-2">
                                <dt class="fw-normal text-body-secondary">[% text:winners_alternate %]</dt><dd class="fw-semibold mb-0">[% server:value_zgdetailwinnercount %]</dd>
                            </div>
<div class="d-flex justify-content-between gap-2">
                                <dt class="fw-normal text-body-secondary">[% text:participation %]</dt><dd class="fw-semibold mb-0">[% server:value_participantcount_primary %]/[% server:value_zgdetail_limitedusers_primary %]</dd>
                            </div>
<div class="d-flex justify-content-between gap-2">
                                <dt class="fw-normal text-body-secondary">[% text:winning_chance %]</dt><dd class="fw-semibold mb-0">[% server:value_zgjoined_chancewinner %]</dd>
                            </div>
                        </div>
                    </dl>
                </aside>
            </div>
        </div>

[% server:else_zgaction_equal_getall %]

                [% server:run_load %]

            [% server:end_zgaction_equal_getall %]
        </div>
    </main>

    [% script "Scripts/Main/main.giveaways.php" bundle="icons" config="pages_main_main_giveaways_icons"  %]
[% server:else_zgtarget_equal_aways %]

    [% server:run_load_primary %]
[% server:end_zgtarget_equal_aways %]
</div>
