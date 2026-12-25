<div class="developer-page developer-page--news developer-page--broadcasts-view" data-developer-view="main.broadcasts.view">
[% server:prepare_mvcfragmentvars %]


<main class="developer-reading developer-article-detail">
                <div class="row g-3 developer-news-columns">
                    <article class="col-12 vstack gap-4">
                        <header class="card card-body p-3 p-lg-4 mb-0">
                            <div><a class="btn btn-sm btn-outline-secondary mb-3" href="/broadcasts">[% text:announcements %]</a></div>
                            <h1 class="h2">[% server:value_getbroadcasts_title %]</h1>
                            <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-stack position-relative">
                                        <img class="lozad rounded" width="42" height="42" data-src="[% server:value_avatarurl_data_src %]"
                                            alt="[% server:value_getbroadcasts_userid_alt_text %]">
                                        [% server:if_frameurl %]
                                            <img class="avatar-frame-overlay lozad" data-src="[% server:value_frameurl_data_src %]" alt="">
                                        [% server:end_frameurl %]
                                    </div>
                                    <div>
                                        <div class="fw-semibold">[% server:value_getbroadcasts_userid %]</div>
                                        <div class="small text-body-secondary">[% server:value_getbroadcasts_created_kick %]</div>
                                    </div>
                                </div>
                                <div class="developer-detail-metrics">
                                    <span class="d-inline-flex gap-1 align-items-center" title="[% text:views_alternate %]">
                                        <i data-feather="eye" data-developer-count aria-hidden="true"></i> <span>[% server:value_getbroadcasts_views %]</span>
                                    </span>
                                    <span class="d-inline-flex gap-1 align-items-center" title="[% text:reviews %]">
                                        <i data-feather="message-circle" data-developer-action-icon aria-hidden="true"></i> <span>[% server:value_commentscount %]</span>
                                    </span>
                                </div>
                            </div>
                        </header>
                        <div class="developer-announcement-cover rounded overflow-hidden bg-body-tertiary">
                            <img class="lozad w-100" data-src="/Files/Assets/img/broadcasts/[% server:value_getbroadcasts_image_id_getbroadcasts_image_type_data_src %]"
                                alt="[% server:value_getbroadcasts_title_alt_text %]">
                        </div>
                        <div class="zn-broadcast-rich-content developer-reading-content card card-body p-3 p-lg-4" data-zonely-broadcast-content data-zonely-element="message-text">
                            [% server:value_getbroadcasts_content %]
                        </div>
                        <section class="mb-3">
                            <h2 class="h6">[% text:tags %]</h2>
                            <div class="d-flex flex-wrap gap-2">

[% server:prepare_mvcfragmentvars_showntags_tagname_tagslug_tagname %]
                    </div>
                </section>

                <section class="card card-body p-3 p-lg-5">
                    <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
                        <div>
                            <h2 class="h4 fw-bold mb-1">[% text:reviews %]</h2>
                            <div class="small text-body-secondary">[% server:value_commentscount_primary %] [% text:comment %]</div>
                        </div>
                    </div>

                    [% server:if_getsettings_commentscheck_equal_getbroadcasts_commentscheck_equal %]

                        [% server:if_broadcastscomments_rowcount %]
                            <div class="d-flex flex-column gap-4 mb-4">

                                [% server:loop_broadcastscomments_as_getbroadcastscomments %]

                                    [% server:prepare_cuid_avatardisplay_avatarframeurl %]
                                    <div class="border-bottom pb-4">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="position-relative flex-shrink-0 rounded-circle overflow-hidden" style="width:46px;height:46px;">
                                                <img
                                                    class="avatar-img lozad w-100 h-100 object-fit-cover"
                                                    data-src="[% server:value_avatardisplay_data_src %]"
                                                    alt="[% text:avatar %]">

                                                [% server:if_not_empty_avatarframeurl %]
                                                    <img
                                                        class="avatar-frame-overlay lozad position-absolute top-0 start-0 w-100 h-100 object-fit-contain"
                                                        data-src="[% server:value_avatarframeurl_data_src %]"
                                                        alt="">

                                                [% server:end_not_empty_avatarframeurl %]
                                            </div>

                                            <div class="flex-grow-1 min-w-0">
                                                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-1 mb-2">
                                                    <div class="fw-semibold">
                                                        [% server:value_getbroadcastscomments_userid %] </div>
                                                    <div class="small text-body-secondary">
                                                        [% server:value_getbroadcastscomments_created_kick %] </div>
                                                </div>

                                                <div class="text-body" data-zonely-element="message-text">
                                                    [% server:value_getbroadcastscomments_message %] </div>
                                            </div>
                                        </div>
                                    </div>

                                [% server:end_broadcastscomments_as_getbroadcastscomments %]
                            </div>

                        [% server:else_broadcastscomments_rowcount %]
                            <div class="text-body-secondary mb-3">
                                <div class="fw-semibold mb-1">[% text:be_the_first_to_review %]</div>
                                <div>[% text:leave_the_first_announcement_comment_prompt %]</div>
                            </div>

                        [% server:end_broadcastscomments_rowcount %]

                        [% server:if_has_session_login %]

                            [% server:prepare_mvcfragmentvars_primary %]
                            <form action="" method="post">
                                <textarea
                                    class="codeEditor form-control" rows="5" aria-label="[% text:comment %]"
                                    name="message"
                                    placeholder="[% text:text_enter_placeholder %].">[% server:value_getcheckissue_contentissue %]</textarea>

                                <div class="d-flex justify-content-end mt-4">
                                    [% server:value_csrf %] <button
                                        type="submit"
                                        class="btn btn-primary rounded-pill fw-semibold px-4"
                                        name="insertbroadcastscomments">
                                        [% text:send %]</button>
                                </div>
                            </form>

                        [% server:else_has_session_login %]
                            <div class="alert alert-secondary mb-0">
                                <div class="fw-semibold mb-1">[% text:sign_in_required %]</div>
                                <div>[% text:comment_to_be_able_for_account_sign_in_required %]</div>
                            </div>

                        [% server:end_has_session_login %]

                    [% server:else_getsettings_commentscheck_equal_getbroadcasts_commentscheck_equal %]
                        <div class="alert alert-secondary mb-0">
                            <div class="fw-semibold mb-1">[% text:reviews_closed %]</div>
                            <div>[% text:announcement_comments_are_closed %]</div>
                        </div>

                    [% server:end_getsettings_commentscheck_equal_getbroadcasts_commentscheck_equal %]
                </section></article>

            [% server:if_not_empty_otherbottom %]
                <div class="col-12">
                    <aside class="developer-related-announcements card card-body">
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                            <h2 class="h5 fw-bold mb-0">[% text:other_announcements %]</h2>
                            <span class="badge text-bg-light rounded-pill">[% server:value_otherbottom %]</span>
                        </div>

                        <div class="developer-related-announcements-grid">

                            [% server:loop_otherbottom_as_row %]
                                <div class="developer-related-announcement-cell">
                                    <a
                                        class="card developer-related-announcement-card h-100 overflow-hidden"
                                        href="/broadcast/[% server:value_row_id_url %]/[% server:value_row_slug_url %]">

                                        <div class="developer-related-announcement-media">
                                            <img
                                                class="lozad w-100 h-100 object-fit-cover"
                                                data-src="/Files/Assets/img/broadcasts/[% server:value_row_image_id_row_image_type_data_src %]"
                                                alt="[% server:value_row_title_alt_text %]">
                                        </div>

                                        <div class="p-3 developer-related-announcement-copy">
                                            <div class="small text-body-secondary mb-1">
                                                [% server:value_row_created_kick %] </div>
                                            <div class="fw-semibold">
                                                [% server:value_row_title %] </div>
                                        </div>
                                    </a>
                                </div>

                            [% server:end_otherbottom_as_row %]
                        </div>
                    </aside>
                </div>

            [% server:end_not_empty_otherbottom %]
        </div></main>

[% script "Scripts/Main/main.broadcasts.view.php" bundle="icons"  %]
</div>
