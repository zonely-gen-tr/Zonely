<div class="developer-page developer-page--community developer-page--staffs" data-developer-view="main.staffs">
<section class="developer-staff-page">
        <h1 class="h3 mb-3">[% text:our_team %]</h1>
        [% server:prepare_mvcfragmentvars %]
        <div class="row row-cols-1 row-cols-md-2 g-3">
        [% server:if_listteamusers_rowcount %]
            [% server:loop_listteamusers_as_u %]
                [% server:prepare_mvcfragmentvars_primary %]
                <div class="col">
                    <article class="card developer-staff-card h-100">
                        <header class="card-body d-flex align-items-center gap-3">
                            <div class="avatar-stack developer-public-avatar">
                                <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_data_src %]" alt="">
                                [% server:if_not_empty_avatarframeurl %]
                                    <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_data_src %]" alt="">
                                [% server:end_not_empty_avatarframeurl %]
                            </div>
                            <div class="text-break">
                                <h2 class="h5 mb-1">[% server:value_user_id %]</h2>
                                <div class="text-body-secondary">[% server:value_user_id_primary %]</div>
                            </div>
                        </header>
                        <dl class="px-3 developer-public-facts">
                            <dt>[% text:support_replies %]</dt><dd>[% server:value_supportmsgs %]</dd>
                            <dt>[% text:activity %]</dt><dd>
                                [% server:if_documentedonlineusers_rowcount %]
                                    [% server:value_getdocumentedonlineusers_created_kick %]
                                [% server:else_documentedonlineusers_rowcount %]
                                    [% text:not_active %]
                                [% server:end_documentedonlineusers_rowcount %]
                            </dd>
                        </dl>
                        [% server:if_has_session_login %]
                            <footer class="card-footer">
                                [% server:if_getaccount_id_equal_user_id %]
                                    <a href="/profile" class="btn btn-outline-primary">[% text:profile %]</a>
                                [% server:else_getaccount_id_equal_user_id %]
                                    <a href="/view/profile/[% server:value_user_id_url %]/chat/open"
                                        class="btn btn-outline-primary">[% text:start_conversation %]</a>
                                [% server:end_getaccount_id_equal_user_id %]
                            </footer>
                        [% server:end_has_session_login %]
                    </article>
                </div>
            [% server:end_prepare_mvcfragmentvars_primary %]
        [% server:end_listteamusers_as_u %]
        </div>
        <p class="developer-team-empty text-body-secondary mb-0">[% text:no_data_yet %]</p>
    </section>
    [% script "Scripts/Main/main.staffs.php" bundle="icons"  %]
</div>
