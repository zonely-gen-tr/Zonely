<div class="developer-page developer-page--news developer-page--broadcasts-list" data-developer-view="main.broadcasts.list">
<h1 class="developer-page-title">[% text:announcements %]</h1>
[% server:prepare_mvcfragmentvars %]
    <div data-developer-paged=".col" data-page-size="20" data-page-label="[% t "Sayfalama" %]" data-page-prev="[% text:back %]" data-page-next="[% text:next %]" class="developer-news-list row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">
        [% server:if_broadcasts_rowcount %]

                                    [% server:prepare_mvcfragmentvars_primary %]

                                    [% server:loop_broadcasts_as_getbroadcasts %]

                                        [% server:prepare_rawtimeout_isscheduled_timeoutts_mvcfragmentvars_catid %]
                                        <div class="col">
                                            <div class="card developer-news-card h-100 overflow-hidden">

                                                <div class="position-relative">
                                                    <img
                                                        class="card-img-top" loading="lazy"
                                                        src="/Files/Assets/img/broadcasts/[% server:value_getbroadcasts_image_id_getbroadcasts_image_type_data_src %]"
                                                        
                                                        alt="[% server:value_getbroadcasts_title_alt_text %]">

                                                    [% server:if_cat %]
                                                        <span
                                                            class="badge position-absolute top-0 start-0 m-3 text-white"
                                                            style="background:[% server:value_cat_color %];">
                                                            [% server:value_cat_name %] </span>

                                                    [% server:end_cat %]
                                                    
                                                </div>

                                                <div class="card-body d-flex flex-column">
                                                    <div class="announcement-meta d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"><span class="small text-body-secondary">
                                                            [% server:value_getbroadcasts_created_kick %] </span><div class="announcement-stats d-inline-flex align-items-center gap-3"><span class="d-inline-flex align-items-center gap-1" title="[% text:views %]">
            <i data-feather="eye" data-developer-count aria-hidden="true" data-zonely-home-stat></i>
            <span class="visually-hidden">[% text:views %]</span>
            <span class="announcement-views">[% server:value_getbroadcasts_views %]</span>
        </span><span class="d-inline-flex align-items-center gap-1" title="[% text:comment %]">
            <i aria-hidden="true" data-zonely-home-stat data-developer-icon="chat"></i>
            <span class="visually-hidden">[% text:comment %]</span>
            <span class="announcement-comments">[% value getBroadcasts.comments_count %]</span>
        </span></div></div>

                                                    <h5 class="h5 card-title mb-2">[% server:value_getbroadcasts_title %]</h5>
                                                    <p class="card-text text-muted mb-0">
                                                        [% server:value_getbroadcasts_content %] </p>

                                                    <div class="mt-auto pt-4 d-flex justify-content-end">
                                                        <a
                                                            href="/broadcast/[% server:value_getbroadcasts_id_url %]/[% server:value_getbroadcasts_slug_url %]"
                                                            class="btn btn-outline-secondary btn-sm">
                                                            [% text:read_more %]</a>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    [% server:end_broadcasts_as_getbroadcasts %]

                                [% server:else_prepare_mvcfragmentvars_primary %]
                                    [% server:text_no_announcements %]

                                [% server:end_prepare_mvcfragmentvars_primary %]
    </div>
</div>
