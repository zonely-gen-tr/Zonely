<div class="developer-page developer-page--community developer-page--consultations" data-developer-view="main.consultations">
[% server:if_get_action_equal_getall %]
<header class="developer-forum-toolbar">
    <h1 class="developer-page-title">[% text:consultation %]</h1>
    [% server:if_has_session_login %]
        <button class="btn btn-primary" type="button" id="consultationscreate">[% text:topic_create %]</button>
    [% server:else_has_session_login_item %]
        <a class="btn btn-primary" href="/login">[% text:topic_create %]</a>
    [% server:end_has_session_login %]
</header>
    <div class="container-xxl py-4 py-lg-5 zn-bootstrap-consultations zn-community-page zn-forum-page zn-forum-index zn-xf-index">

        [% server:prepare_mvcfragmentvars %]
        <div class="row g-4 align-items-start developer-forum-columns">
            <div class="col-12 col-xl-8">

                [% server:if_not_empty_grouped %]

                    [% server:loop_grouped_as_parent %]
                        <section class="card zn-xf-category mb-4">
                            <div class="card-header zn-xf-category-head">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <h2 class="card-title mb-0">[% server:value_parent_name %]</h2>
                                </div>
                            </div>

                            [% server:if_not_empty_grouped_parent_id %]
                                <div class="list-group list-group-flush">

                                    [% server:loop_parent_id_as_child %]

                                        [% server:prepare_mvcfragmentvars_primary %]
                                        <div class="list-group-item zn-xf-node">
                                            <a
                                                href="/consultations/categories/[% server:value_child_slug_url %]"
                                                class="zn-xf-node-main text-decoration-none">
                                                <span class="zn-xf-node-icon">

                                                    [% server:if_not_empty_child_image_id_not_empty_child %]
                                                        <img
                                                            class="lozad"
                                                            data-src="/Files/Assets/img/consultations/sections/[% server:value_child_image_id_child_image_type_data_src %]"
                                                            alt="[% server:value_child_name_alt_text %]">

                                                    [% server:else_not_empty_child_image_id_not_empty_child %]<span class="text-body-secondary" aria-hidden="true">#</span>

                                                    [% server:end_not_empty_child_image_id_not_empty_child %]
                                                </span>

                                                <span class="zn-xf-node-copy">
                                                    <strong>[% server:value_child_name %]</strong>

                                                    [% server:if_not_empty_child_content %]
                                                        <small>[% server:value_child_content_excerpt %]</small>

                                                    [% server:end_not_empty_child_content %]
                                                </span>
                                            </a>

                                            <div class="zn-xf-node-stats">
                                                <div>
                                                    <strong>[% server:value_totaltopics %]</strong>
                                                    <span>[% text:topic %]</span>
                                                </div>
                                                <div>
                                                    <strong>[% server:value_totalmessages %]</strong>
                                                    <span>[% text:message %]</span>
                                                </div>
                                            </div>

                                            <div class="zn-xf-node-latest">

                                                [% server:if_latest %]

                                                    [% server:prepare_latestuid_latestavatar_latestframe %]
                                                    <a
                                                        href="/consultations/[% server:value_child_slug %]/[% server:value_latest_id_url %]/[% server:value_latest_slug_url %]"
                                                        class="zn-xf-latest-link text-decoration-none">
                                                        <span class="avatar-stack zn-xf-avatar">
                                                            <img
                                                                class="avatar-img lozad"
                                                                data-src="[% server:value_latestavatar_data_src %]"
                                                                alt="">

                                                            [% server:if_not_empty_latestframe %]
                                                                <img
                                                                    class="avatar-frame-overlay lozad"
                                                                    data-src="[% server:value_latestframe_data_src %]"
                                                                    alt="">

                                                            [% server:end_not_empty_latestframe %]
                                                        </span>
                                                        <span class="zn-xf-latest-copy">
                                                            <strong>[% server:value_latest_name %]</strong>
                                                            <small>
                                                                <span class="user-span" data-user-id="[% server:value_latestuid_user_id %]">
                                                                    [% server:value_latestuid %] </span>
                                                                <span>[% server:value_latest_date %]</span>
                                                            </small>
                                                        </span>
                                                    </a>

                                                [% server:else_latest %]
                                                    <div class="zn-xf-empty-latest">
                                                        <span>[% text:no_topics_yet %]</span>
                                                    </div>

                                                [% server:end_latest %]
                                            </div>
                                        </div>

                                    [% server:end_prepare_mvcfragmentvars_primary %]
                                </div>

                            [% server:end_parent_id_as_child %]
                        </section>

                    [% server:end_not_empty_grouped_parent_id %]

                [% server:else_grouped_as_parent %]
                    <div class="alert alert-info border-0 rounded-4">
                        [% text:category_not_found %]</div>

                [% server:end_grouped_as_parent %]
            </div>

            <aside class="col-12 col-xl-4">

                
                <section class="card zn-xf-sidebar-card">
                    <div class="card-header">
                        <div class="d-flex align-items-center gap-2">
                            <h3 class="card-title mb-0">[% text:top_messengers_this_month %]</h3>
                        </div>
                    </div>
                    <div class="card-body p-0">

                        [% server:if_not_empty_topusers %]
                            <div class="list-group list-group-flush">

                                [% server:loop_topusers_as_index_user %]

                                    [% server:prepare_uid_avatarurl_frameurl %]
                                    <div class="list-group-item zn-xf-member-row">
                                        <span class="zn-xf-member-rank">[% server:value_index %]</span>
                                        <span class="avatar-stack zn-xf-avatar">
                                            <img class="avatar-img lozad" data-src="[% server:value_avatarurl_data_src %]" alt="">

                                            [% server:if_not_empty_frameurl %]
                                                <img class="avatar-frame-overlay lozad" data-src="[% server:value_frameurl_data_src %]" alt="">

                                            [% server:end_not_empty_frameurl %]
                                        </span>
                                        <span class="zn-xf-member-name user-span" data-user-id="[% server:value_uid_user_id %]">
                                            [% server:value_uid %] </span>
                                        <span class="zn-xf-member-count">
                                            [% server:value_user_totalmessages %] <i data-developer-icon="chat-square" aria-hidden="true"></i>
                                        </span>
                                    </div>

                                [% server:end_topusers_as_index_user %]
                            </div>

                        [% server:else_not_empty_topusers %]
                            <div class="zn-xf-empty">
                                <strong>[% text:no_data_yet %]</strong>
                                <span>[% text:no_messaging_data_for_this_month %]</span>
                            </div>

                        [% server:end_not_empty_topusers %]
                    </div>
                </section>

                <section class="card zn-xf-sidebar-card">
                    <div class="card-header">
                        <div class="d-flex align-items-center gap-2">
                            <h3 class="card-title mb-0">[% text:latest_topics %]</h3>
                        </div>
                        <span class="badge rounded-pill zn-xf-count">[% server:value_totalissues %]</span>
                    </div>

                    <div class="card-body p-0">

                        [% server:if_not_empty_latesttopics %]
                            <div class="list-group list-group-flush">

                                [% server:loop_latesttopics_as_topic %]

                                    [% server:prepare_uid_avatarurl_frameurl_primary %]
                                    <div class="list-group-item zn-xf-recent">
                                        <a
                                            href="/consultations/[% server:value_topic_categoryslug_url %]/[% server:value_topic_issueid_url %]/[% server:value_topic_issueslug_url %]"
                                            class="avatar-stack zn-xf-avatar text-decoration-none">
                                            <img class="avatar-img lozad" data-src="[% server:value_avatarurl %]" alt="">

                                            [% server:if_not_empty_frameurl_primary %]
                                                <img class="avatar-frame-overlay lozad" data-src="[% server:value_frameurl %]" alt="">

                                            [% server:end_not_empty_frameurl_primary %]
                                        </a>

                                        <span class="zn-xf-recent-copy">
                                            <strong>
                                                <a
                                                    href="/consultations/[% server:value_topic_categoryslug_url %]/[% server:value_topic_issueid_url %]/[% server:value_topic_issueslug_url %]"
                                                    class="zn-xf-recent-title text-decoration-none">[% server:value_topic_issuetitle %]</a>
                                            </strong>
                                            <small class="zn-xf-recent-meta">
                                                <span class="zn-xf-recent-category">[% server:value_topic_categoryname %]</span>
                                                <span class="user-span" data-user-id="[% server:value_uid_primary %]">[% server:value_uid_tertiary %]</span></small>
            <span class="zn-xf-recent-activity">
                <span class="zn-xf-recent-date">[% server:value_topic_lastactivity %]</span>
                <span class="zn-xf-recent-metrics">
                    <span title="[% text:views %]"><i data-feather="eye" data-developer-forum-stat aria-hidden="true"></i>[% server:value_topic_issueviews %]</span>
                    <span title="[% text:message %]"><i data-feather="message-square" data-developer-forum-stat aria-hidden="true"></i>[% server:value_topic_msgcount %]</span>
                </span>
            </span>
        </span>
                                    </div>

                                [% server:end_latesttopics_as_topic %]
                            </div>

                        [% server:else_not_empty_latesttopics %]
                            <div class="zn-xf-empty">
                                <strong>[% text:no_topics_yet %]</strong>
                            </div>

                        [% server:end_not_empty_latesttopics %]
                    </div>
                </section>

                <section class="card zn-xf-sidebar-card">
                    <div class="card-header">
                        <div class="d-flex align-items-center gap-2">
                            <h3 class="card-title mb-0">[% text:consultation_statistics %]</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="zn-xf-stats-grid">
                            <div>
                                <strong>[% server:value_totalissues_primary %]</strong>
                                <span>[% text:topic %]</span>
                            </div>
                            <div>
                                <strong>[% server:value_totalmsgs %]</strong>
                                <span>[% text:message %]</span>
                            </div>
                            <div>
                                <strong>[% server:value_totalviews %]</strong>
                                <span>[% text:views %]</span>
                            </div>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>

[% server:elseif_get_categories %]

    [% server:prepare_mvcfragmentvars_tertiary %]
        <header class="developer-forum-toolbar">
            <a class="btn btn-outline-secondary" href="/consultations">[% text:consultation %]</a>
            [% server:if_has_session_login_primary %]
        <button class="btn btn-primary" type="button" id="consultationscreate">[% text:topic_create %]</button>
    [% server:else_has_session_login_item %]
        <a class="btn btn-primary" href="/login">[% text:topic_create %]</a>
    [% server:end_has_session_login_primary %]
        </header>
    <div class="container-xxl py-4 py-lg-5 zn-bootstrap-consultations zn-community-page zn-forum-page zn-forum-category">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-9 zn-forum-category-main">
                <div class="card border-0 rounded-4">

                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3">
                        <h3 class="card-title">[% server:value_readdsuggestioncategory_name %]</h3>
                        <div class="d-flex align-items-center ms-auto">
                            <div class="developer-table-search"><input type="text" id="latest_consultations_search" class="form-control" aria-label="[% text:search %]" placeholder="[% text:search %]" /></div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle zn-topic-table datatable" id="sonistisareler" data-datatable="true">
                                <thead>
                                    <tr class="text-start text-body-secondary fw-bolder fs-7 text-uppercase">
                                        <th class="w-500px">[% text:content %]</th>
                                        <th class="min-w-10px">[% text:views_alternate %]</th>
                                        <th class="min-w-10px">[% text:likes %]</th>
                                        <th class="text-end">[% text:user %]</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-bold text-body-secondary align-middle">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-12 col-lg-3">

                
                <div class="card border-0 rounded-4 zn-sidebar-card zn-sidebar-block">
                    <div class="card-header d-flex align-items-center fw-semibold px-4 py-3">
                        [% text:sections %]</div>
                    <div class="card-body p-3">
                        <div class="list-group gap-1 zn-sections-list">

                            [% server:prepare_mvcfragmentvars_alternate %]

                            [% server:if_not_empty_sidebarselecttions %]

                                [% server:loop_sidebarselecttions_as_readsuggestioncategory %]
                                    <div>
                                        <a href="/consultations/categories/[% server:value_readsuggestioncategory_slug_url %]"
                                            class="list-group-item list-group-item-action border-0 rounded developer-forum-section-link d-flex align-items-center justify-content-between gap-2">
                                            <span class="menu-icon"><i class="text-muted" data-developer-icon="chevron-right" aria-hidden="true"></i></span>
                                            <span class="menu-title">[% server:value_readsuggestioncategory_name %]</span>
                                        </a>
                                    </div>

                                [% server:end_sidebarselecttions_as_readsuggestioncategory %]

                            [% server:else_not_empty_sidebarselecttions %]
                                <div class="small text-body-secondary px-2 py-2">[% text:no_other_section_found %]</div>

                            [% server:end_not_empty_sidebarselecttions %]
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    [% script "Scripts/Main/main.consultations.php" bundle="data-table" config="pages_main_main_consultations_data_table"  %]

[% server:elseif_get_categoryslug_get_id_get_slug %]
    <div class="container-xxl py-4 py-lg-5 zn-bootstrap-consultations zn-community-page zn-community-detail zn-forum-page zn-forum-detail">

        [% server:prepare_mvcfragmentvars_detail %]

        [% server:if_checkissue_rowcount %]

            [% server:if_not_has_cookie_consultationsissue_get_id %]

                [% server:prepare_mvcfragmentvars_item %]

            [% server:end_prepare_mvcfragmentvars_item %]

            [% server:prepare_mvcfragmentvars_state %]
        <header class="developer-forum-toolbar">
            <a class="btn btn-outline-secondary" href="/consultations">[% text:consultation %]</a>
            [% server:if_has_session_login %]
        <button class="btn btn-primary" type="button" id="consultationscreate">[% text:topic_create %]</button>
    [% server:else_has_session_login_item %]
        <a class="btn btn-primary" href="/login">[% text:topic_create %]</a>
    [% server:end_has_session_login %]
        </header>
            <div class="row g-4 mt-2 zn-thread-shell">
                <div class="col-12">
                    <div class="card border-0 rounded-4 mb-4 zn-thread-heading">
                        <div class="card-header d-flex align-items-center px-4 py-3 collapsible cursor-pointer rotate" data-bs-toggle="collapse" data-bs-target="#zonely_docs_card_collapsible">
                            <h3 class="card-title mb-0">
                                <span class="fw-bold text-body">
                                    [% server:value_getcheckissue_name %] </span>
                            </h3>

                            [% server:if_has_session_login_getcheckissue_userid_equal_getaccount %]
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary flex-shrink-0"
                                    id="editConsultations"
                                    data-id="[% server:request_id_data_id %]"
                                    onclick="event.stopPropagation();">
                                    <i class="me-1" data-developer-icon="pencil-square" aria-hidden="true"></i>
                                    [% text:edit %]</button>

                            [% server:end_has_session_login_getcheckissue_userid_equal_getaccount %]
                        </div>
                    </div>
                    <div class="card border-0 rounded-4 mb-4 zn-thread-stream">
                        <div class="card-body p-3 p-lg-4 zn-thread-stream-body">
                            <div class="row g-4 align-items-start zn-thread-post zn-thread-post-main">
                                <div class="col-12 col-xl-3 zn-thread-author">
                                    <div class="zn-thread-avatar-wrap d-flex justify-content-center">

                                        [% server:prepare_uid_avatardisplay_avatarframeurl %]
                                        <div class="symbol avatar-stack">
                                            <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_data_src %]" alt="[% text:avatar %]">

                                            [% server:if_not_empty_avatarframeurl %]
                                                <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_data_src %]" alt="">

                                            [% server:end_not_empty_avatarframeurl %]

                                            [% server:prepare_mvcfragmentvars_content %]

                                            [% server:if_documententonline_rowcount %]
                                                <div
                                                    class="symbol-badge bg-primary start-100 top-100 border-4 h-20px w-20px ms-n2 mt-n2"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-custom-class="tooltip-dark"
                                                    data-bs-html="true"
                                                    title="[% server:value_getdocumententonline_created_kick_title %]">
                                                </div>

                                            [% server:end_documententonline_rowcount %]
                                        </div>

                                    </div>
                                    <div class="zn-thread-name-wrap d-flex justify-content-center">
                                        <div class="zn-thread-user-name user-span" data-user-id="[% server:value_getcheckissue_userid_user_id %]" data-zonely-menu-trigger="click" data-zonely-menu-placement="bottom-end">
                                            <span
                                                class="user-span"
                                                data-user-id="[% server:value_getcheckissue_userid %]"
                                                data-zonely-menu-trigger="click"
                                                data-zonely-menu-placement="bottom-end">
                                                [% server:value_getcheckissue_userid_primary %] </span>
                                        </div>
                                    </div>

                                    [% server:prepare_mvcfragmentvars_label %]

                                    [% server:if_getprofiles_minecraft_equal %]

                                    [% server:else_getprofiles_minecraft_equal %]
                                        <div class="d-flex justify-content-center">

                                            <img style="max-height:29px;margin-top:10px;" src="https://i.hizliresim.com/joz5vyc.png">
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <img class="rounded lozad" style="max-height:40px;margin-top:-50px;margin-bottom:20px;" data-src="https://minotar.net/armor/bust/[% server:value_getprofiles_minecraft_data_src %]/100.png">
                                        </div>

                                    [% server:end_getprofiles_minecraft_equal %]
                                    <div class="text-center full-role-prefix px-4">
                                        [% server:value_getcheckissue_userid_tertiary %] </div>
                                    <div class="py-1 d-flex justify-content-center gap-10">

                                        [% server:if_getprofiles_instagram_not_equal %]
                                            <a href="https://www.instagram.com/[% server:value_getprofiles_instagram_url %]/">
                                                <i class="fab fa-instagram text-body"></i>
                                            </a>

                                        [% server:end_getprofiles_instagram_not_equal %]

                                        [% server:if_getprofiles_facebook_not_equal %]
                                            <a href="https://www.facebook.com/[% server:value_getprofiles_facebook_url %]/">
                                                <i class="fab fa-facebook text-body"></i>
                                            </a>

                                        [% server:end_getprofiles_facebook_not_equal %]

                                        [% server:if_getprofiles_twitter_not_equal %]
                                            <a href="https://www.twitter.com/[% server:value_getprofiles_twitter_url %]/">
                                                <i class="fab fa-twitter text-body"></i>
                                            </a>

                                        [% server:end_getprofiles_twitter_not_equal %]
                                    </div>
                                    <div class="py-1 row p-4">
                                        <div class="col-12 d-flex jusfify-content-between">
                                            <div class="col-6 d-flex justify-content-start text-muted">[% text:participation_date %]                                                    :
                                            </div>
                                            <div class="col-6 d-flex justify-content-end">
                                                [% server:value_getcheckissue_joined_at %] </div>
                                        </div>

                                        [% server:prepare_mvcfragmentvars_action %]
                                        <div class="col-12 d-flex jusfify-content-between">
                                            <div class="col-6 d-flex justify-content-start text-muted">
                                                [% text:messages %]:
                                            </div>
                                            <div class="col-6 d-flex justify-content-end">
                                                [% server:value_statisticmessage %] </div>
                                        </div>

                                        [% server:if_getprofiles_location_not_equal %]
                                            <div class="col-12 d-flex jusfify-content-between">
                                                <div class="col-6 d-flex justify-content-start text-muted">
                                                    [% text:location %]:
                                                </div>
                                                <div class="col-6 d-flex justify-content-end align-items-end">
                                                    [% server:value_getprofiles_location %] </div>
                                            </div>

                                        [% server:end_getprofiles_location_not_equal %]

                                        [% server:if_getprofiles_minecraft_not_equal %]
                                            <div class="col-12 d-flex jusfify-content-between align-items-center">
                                                <div class="col-6 d-flex justify-content-start text-muted">
                                                    [% text:minecraft_label %]
                                                </div>
                                                <div class="col-6 d-flex justify-content-end">
                                                    <span class="py-1 d-flex justify-content-center gap-2 align-items-center">
                                                        [% server:value_getprofiles_minecraft %] <img class="lozad rounded" style="max-height:25px;" data-src="https://minotar.net/avatar/[% server:value_getprofiles_minecraft_primary %]/100.png">
                                                    </span>
                                                </div>
                                            </div>

                                        [% server:end_getprofiles_minecraft_not_equal %]

                                        [% server:if_getprofiles_discord_not_equal %]
                                            <div class="col-12 py-4">
                                                <div class="col-12 d-flex justify-content-center btn btn-flex btn-dark px-4" style="background-color: hsl(235,calc(var(--saturation-factor, 1)*85.6%),64.7%);">
                                                    <span class="svg-icon svg-icon-2x">

                                                        [% icon "discord" %]
                                                    </span>
                                                    <span class="d-flex flex-column align-items-start ms-2">
                                                        <span class="fs-3 fw-bolder">[% text:discord %]</span>
                                                        <span class="fs-7">[% server:value_getprofiles_discord %]</span>
                                                    </span>
                                                </div>
                                            </div>

                                        [% server:end_getprofiles_discord_not_equal %]
                                    </div>
                                </div>
                                <div class="col-12 col-xl-9 zn-thread-content">

                                    <div class="card border-0 rounded-4 mb-4 zn-thread-content-card">
                                        <div class="card-body">

                                            [% server:prepare_mvcfragmentvars_result %]
                                            <div class="zn-thread-meta developer-detail-metrics">
                                                <span class="zn-thread-meta-item" title="[% text:comment %]">
                                                    <i data-feather="message-circle" data-developer-action-icon aria-hidden="true"></i>
                                                    <span>[% server:value_listissuemessages %]</span>
                                                </span>
                                                <span class="zn-thread-meta-item" title="[% text:views %]">
                                                    <i data-feather="eye" data-developer-count aria-hidden="true"></i>
                                                    <span>[% server:value_getcheckissue_views %]</span>
                                                </span>
                                            </div>

                                            <div class="zonelymit zn-thread-message">[% server:value_getcheckissue_content %]</div>
                                        </div>

                                        [% server:if_not_empty_getprofiles_signature %]
                                            <div class="fullView zn-thread-signature">[% server:value_getprofiles_signature %]</div>

                                        [% server:end_not_empty_getprofiles_signature %]

                                        [% server:if_getcheckissue_updated_kick_not_equal %]
                                            <div class="d-flex justify-content-end zn-thread-date">
                                                <div>
                                                    [% text:publish_date %]:
                                                    [% server:value_getcheckissue_created_kick %] -
                                                    [% text:latest_editing %]:
                                                    [% server:value_getcheckissue_updated_kick %] </div>
                                            </div>

                                        [% server:end_getcheckissue_updated_kick_not_equal %]

                                        [% server:if_has_session_login_tertiary %]
                                            <div class="card-footer bg-transparent border-top">
                                                <div class="zn-thread-reactions">
                                                    <span data-id="[% server:value_getcheckissue_id_data_id %]" class="btn-like" style="cursor:pointer;">
                                                        <i class="like-icon text-primary" data-developer-icon="hand-thumbs-up" aria-hidden="true"></i>
                                                        <span class="like-count">[% server:value_getcheckissue_likes %]</span>
                                                    </span>
                                                    <span data-id="[% server:value_getcheckissue_id %]" class="btn-dislike" style="cursor:pointer;">
                                                        <i class="like-icon text-danger" data-developer-icon="hand-thumbs-down" aria-hidden="true"></i>
                                                        <span class="dislike-count">[% server:value_getcheckissue_dislikes %]</span>
                                                    </span>
                                                </div>
                                            </div>

                                        [% server:end_has_session_login_tertiary %]
                                    </div>
                                </div>
                            </div>

                            [% server:prepare_mvcfragmentvars_fallback %]

                            [% server:if_checkissuemessages_rowcount %]

                                <section data-developer-paged=".zn-thread-reply" data-page-size="10" data-page-label="[% t "Sayfalama" %]" data-page-prev="[% text:back %]" data-page-next="[% text:next %]">
[% server:loop_checkissuemessages_as_getcheckissuemessages %]
                                    <div class="row g-4 align-items-start border-top pt-4 mt-4 zn-thread-post zn-thread-reply">

                                        <div class="col-12 col-xl-3 zn-thread-author">
                                            <div class="zn-thread-avatar-wrap d-flex justify-content-center">

                                                [% server:prepare_uid_avatardisplay_avatarframeurl_primary %]
                                                <div class="symbol avatar-stack">
                                                    <img class="avatar-img lozad" data-src="[% server:value_avatardisplay %]" alt="[% text:avatar %]">

                                                    [% server:if_not_empty_avatarframeurl_primary %]
                                                        <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl %]" alt="">

                                                    [% server:end_not_empty_avatarframeurl_primary %]

                                                    [% server:prepare_mvcfragmentvars_next %]

                                                    [% server:if_documententonline_rowcount_primary %]
                                                        <div
                                                            class="symbol-badge bg-primary start-100 top-100 border-4 h-20px w-20px ms-n2 mt-n2"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-custom-class="tooltip-dark"
                                                            data-bs-html="true"
                                                            title="[% server:value_getdocumententonline_created_kick %]">
                                                        </div>

                                                    [% server:end_documententonline_rowcount_primary %]
                                                </div>

                                            </div>
                                            <div class="zn-thread-name-wrap d-flex justify-content-center">
                                                <span class="zn-thread-user-name">
                                                    <span
                                                        class="user-span"
                                                        data-user-id="[% server:value_getcheckissuemessages_userid_user_id %]"
                                                        data-zonely-menu-trigger="click"
                                                        data-zonely-menu-placement="bottom-end">
                                                        [% server:value_getcheckissuemessages_userid %] </span></span>

                                                    [% server:prepare_headerdisplay %]
                                                </div>

                                                [% server:prepare_mvcfragmentvars_additional %]

                                                [% server:if_getprofiles_minecraft_equal_primary %]

                                                [% server:else_getprofiles_minecraft_equal_primary %]
                                                    <div class="d-flex justify-content-center">

                                                        <img style="max-height:29px;margin-top:10px;" src="https://i.hizliresim.com/joz5vyc.png">
                                                    </div>
                                                    <div class="d-flex justify-content-center">
                                                        <img class="rounded lozad" style="max-height:40px;margin-top:-50px;margin-bottom:20px;" data-src="https://minotar.net/armor/bust/[% server:value_getprofiles_minecraft_tertiary %]/100.png">
                                                    </div>

                                                [% server:end_getprofiles_minecraft_equal_primary %]
                                                <div class="text-center full-role-prefix px-4">
                                                    [% server:value_getcheckissuemessages_userid_primary %] </div>
                                                <div class="py-1 d-flex justify-content-center gap-10">

                                                    [% server:if_getprofiles_instagram_not_equal_primary %]
                                                        <a href="https://www.instagram.com/[% server:value_getprofiles_instagram %]/">
                                                            <i class="fab fa-instagram text-body"></i>
                                                        </a>

                                                    [% server:end_getprofiles_instagram_not_equal_primary %]

                                                    [% server:if_getprofiles_facebook_not_equal_primary %]
                                                        <a href="https://www.facebook.com/[% server:value_getprofiles_facebook %]/">
                                                            <i class="fab fa-facebook text-body"></i>
                                                        </a>

                                                    [% server:end_getprofiles_facebook_not_equal_primary %]

                                                    [% server:if_getprofiles_twitter_not_equal_primary %]
                                                        <a href="https://www.twitter.com/[% server:value_getprofiles_twitter %]/">
                                                            <i class="fab fa-twitter text-body"></i>
                                                        </a>

                                                    [% server:end_getprofiles_twitter_not_equal_primary %]
                                                </div>
                                                <div class="py-1 row p-4">
                                                    <div class="col-12 d-flex jusfify-content-between">
                                                        <div class="col-6 d-flex justify-content-start text-muted">[% text:participation_date %]:
                                                        </div>
                                                        <div class="col-6 d-flex justify-content-end">
                                                            [% server:value_getcheckissuemessages_joined_at %] </div>
                                                    </div>

                                                    [% server:prepare_mvcfragmentvars_extended %]
                                                    <div class="col-12 d-flex jusfify-content-between">
                                                        <div class="col-6 d-flex justify-content-start text-muted">[% text:messages_primary %]</div>
                                                        <div class="col-6 d-flex justify-content-end">
                                                            [% server:value_statisticmessage_primary %] </div>
                                                    </div>

                                                    [% server:if_getprofiles_location_not_equal_primary %]
                                                        <div class="col-12 d-flex jusfify-content-between">
                                                            <div class="col-6 d-flex justify-content-start text-muted">[% text:location %]                                                                :
                                                            </div>
                                                            <div class="col-6 d-flex justify-content-end align-items-end">
                                                                [% server:value_getprofiles_location_primary %] </div>
                                                        </div>

                                                    [% server:end_getprofiles_location_not_equal_primary %]

                                                    [% server:if_getprofiles_minecraft_not_equal_primary %]
                                                        <div class="col-12 d-flex jusfify-content-between align-items-center">
                                                            <div class="col-6 d-flex justify-content-start text-muted">
                                                                [% text:minecraft_label %]
                                                            </div>
                                                            <div class="col-6 d-flex justify-content-end">
                                                                <span class="py-1 d-flex justify-content-center gap-2 align-items-center">
                                                                    [% server:value_getprofiles_minecraft_alternate %] <img class="lozad rounded" style="max-height:25px;" data-src="https://minotar.net/avatar/[% server:value_getprofiles_minecraft_detail %]/100.png">
                                                                </span>
                                                            </div>
                                                        </div>

                                                    [% server:end_getprofiles_minecraft_not_equal_primary %]

                                                    [% server:if_getprofiles_discord_not_equal_primary %]
                                                        <div class="col-12 py-4">
                                                            <div class="col-12 d-flex justify-content-center btn btn-flex btn-dark px-4" style="background-color: hsl(235,calc(var(--saturation-factor, 1)*85.6%),64.7%);">
                                                                <span class="svg-icon svg-icon-2x">

                                                                    [% icon "discord" %]
                                                                </span>
                                                                <span class="d-flex flex-column align-items-start ms-2">
                                                                    <span class="fs-3 fw-bolder">[% text:discord %]</span>
                                                                    <span class="fs-7">[% server:value_getprofiles_discord_primary %]</span>
                                                                </span>
                                                            </div>
                                                        </div>

                                                    [% server:end_getprofiles_discord_not_equal_primary %]
                                                </div>
                                            </div>
                                            <div class="col-12 col-xl-9 zn-thread-content">
                                                <div class="card border-0 rounded-4 mb-4 zn-thread-content-card">
                                                    <div class="card-body">
                                                        <div class="zonelymit zn-thread-message">[% server:value_getcheckissuemessages_message %]</div>
                                                    </div>

                                                    <div class="fullView zn-thread-signature">[% server:value_getprofiles_signature_primary %]</div>

                                                    [% server:if_getcheckissuemessages_updated_kick_not_equal %]
                                                        <div class="d-flex justify-content-end zn-thread-date">
                                                            <div class="d-flex align-items-end text-muted" style="font-size:12px;">
                                                                [% text:publish_date %]:
                                                                [% server:value_getcheckissuemessages_created_kick %] -
                                                                [% text:latest_editing %]:
                                                                [% server:value_getcheckissuemessages_updated_kick %] </div>
                                                        </div>

                                                    [% server:end_getcheckissuemessages_updated_kick_not_equal %]

                                                    [% server:if_has_session_login_alternate %]
                                                        <div class="card-footer bg-transparent border-top p-3">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="col-6 text-start">
                                                                </div>

                                                                [% server:if_getcheckissuemessages_userid_equal_getaccount_id %]
                                                                    <div class="col-6 text-end">
                                                                        <button type="button" class="btn btn-sm btn-light-success consultations-edit-button" data-id="[% server:value_getcheckissuemessages_message_id_data_id %]">[% text:message_edit %]
                                                                        </button>
                                                                    </div>

                                                                [% server:end_getcheckissuemessages_userid_equal_getaccount_id %]
                                                            </div>
                                                        </div>

                                                    [% server:end_has_session_login_alternate %]
                                                </div>
                                            </div>
                                        </div>

                                    [% server:end_prepare_mvcfragmentvars_extended %]
</section>

                                [% server:else_prepare_mvcfragmentvars_additional %]

                                    [% server:if_has_session_login_detail %]
                                        <div class="zn-thread-notice"><div>

                                                [% server:prepare_verticalcolor_verticalheader_verticalbody_veriablesload %]
                                            </div>
                                        </div>

                                    [% server:end_has_session_login_detail %]

                                [% server:end_prepare_mvcfragmentvars_additional %]

                                [% server:if_has_session_login_item %]
                                    <div class="row g-0 g-xl-5 g-xxl-8 d-flex align-items-center">
                                        <div class="col-md-12 col-xl-3">
                                            <div class="d-flex justify-content-center">
                                                <div class="symbol avatar-stack">

                                                    [% server:prepare_uid_avatardisplay_avatarframeurl_tertiary %]
                                                    <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_primary %]" alt="[% text:avatar %]">

                                                    [% server:if_not_empty_avatarframeurl_tertiary %]
                                                        <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_primary %]" alt="">

                                                    [% server:end_not_empty_avatarframeurl_tertiary %]
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-12 col-xl-9">
                                            [% server:value_broadcastingmessage %] <form action="" method="post" enctype="multipart/form-data" id="identifier">
                                                <textarea class="codeEditor rounded form-control" name="contentMessage" rows="5" aria-label="[% text:message %]" placeholder="[% text:text_enter_placeholder %]"></textarea>

                                                <div class="clearfix my-4">
                                                    <div class="d-flex justify-content-end">
                                                        [% server:value_csrf %] <button type="submit" class="btn btn-rounded btn-dark" name="issueMessage">[% text:send %]</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                [% server:else_has_session_login_item %]
                                    <div class="zn-thread-notice"><div>

                                            [% server:prepare_verticalcolor_verticalheader_verticalbody_veriablesload_primary %]
                                        </div>
                                    </div>

                                [% server:end_has_session_login_item %]
                            </div>
                        </div>
                    </div>
                </div>

            [% server:end_prepare_headerdisplay %]
        </div>

        [% script "Scripts/Main/main.consultations.php" bundle="hasvoted" config="pages_main_main_consultations_hasvoted"  %]

    [% server:else_prepare_mvcfragmentvars_next %]

        [% server:run_go %]

    [% server:end_prepare_mvcfragmentvars_next %]
    <div id="consultations-create"></div>
    <div id="community-messages-edit-container"></div>
    <div id="consultations-edit-container"></div>

    [% script "Scripts/Main/main.consultations.php" bundle="icons"  %]

    [% script "Scripts/Main/main.consultations.php" bundle="page-progress" config="pages_main_main_consultations_page_progress"  %]
</div>
