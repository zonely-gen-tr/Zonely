[% server:prepare_widgetsbytype_sliders_broadcastrows_catrows_catmap %]
[% server:if_not_empty_sliders %]
    <section class="developer-hero-section">
        <div class="container-xxl">
            <div id="zonelyHeroSlider" data-zonely-carousel class="carousel slide developer-hero-carousel" data-bs-ride="carousel" data-bs-interval="6500">
                <div class="carousel-inner">

                    [% server:loop_sliders_as_index_item_primary %]

                        [% server:prepare_imagepath %]
                        <div class="carousel-item[% server:value_index %]">
                            <article class="developer-hero-slide">
                                <img class="zn-slide-bg"
                                    src="[% server:value_imagepath_source %]"
                                    alt="[% server:value_item_name_alt_text %]"
                                    width="1296"
                                    height="300"
                                    [% server:value_index_primary %]
                                    decoding="async">

                                <div class="developer-hero-caption">

                                    [% server:if_not_empty_item_name %]
                                        [% server:value_index_tertiary %]
                                        [% server:value_item_name %]
                                        [% server:value_index_alternate %]

                                    [% server:end_not_empty_item_name %]

                                    [% server:if_not_empty_item_content %]
                                        <div class="developer-hero-description">[% server:value_item_content %]</div>

                                    [% server:end_not_empty_item_content %]
                                </div>
                            </article>
                        </div>

                    [% server:end_sliders_as_index_item_primary %]
                </div>

                [% server:if_count_sliders %]<div class="developer-hero-controls d-flex align-items-center justify-content-between gap-2">
                    <button class="carousel-control-prev" type="button" data-bs-target="#zonelyHeroSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">[% text:previous %]</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#zonelyHeroSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">[% text:next_alternate %]</span>
                    </button>

                <div class="carousel-indicators">

                    [% server:loop_sliders_as_index_item %]
                        <button type="button"
                            data-bs-target="#zonelyHeroSlider"
                            data-bs-slide-to="[% server:value_index_slide_index %]"
                            class="[% server:value_index_css_class %]"
                            aria-current="[% server:value_index_aria_current %]"
                            aria-label="[% server:value_item_name_aria_label %]"></button>

                    [% server:end_sliders_as_index_item %]
                </div></div>[% server:end_count_sliders %]
            </div>
        </div>
    </section>

[% server:end_not_empty_sliders %]




<main class="zn-main py-4" data-zonely-home-main>
    <div class="container-xxl">
        <div class="developer-home-layout row g-4" data-zonely-sticky-grid>
            <section class="developer-home-main col-12 col-lg-8" data-zonely-sticky-feed>

                [% server:if_iswidgetactive_announcements %]
                    <div class="announcement-grid row row-cols-1 row-cols-md-2 g-3" id="announcementGrid">

                        [% server:prepare_visiblebroadcastindex %]

                        [% server:loop_broadcastrows_as_getbroadcasts %]

                            [% server:prepare_rawtimeout_isscheduled_timeoutts_isfirstbroadcast_visiblebroadcastindex_catid %]
        <div class="col" data-announcement-item>
            <article class="card announcement-card h-100 overflow-hidden">
                <a class="announcement-image" href="/broadcast/[% server:value_getbroadcasts_id_url %]/[% server:value_getbroadcasts_slug_url %]">
                    <img src="[% server:value_imagepath %]" width="640" height="360"
                        alt="[% server:value_getbroadcasts_title_alt_text %]" loading="[% server:value_isfirstbroadcast %]"
                        [% server:value_isfirstbroadcast_primary %] decoding="async">
                    [% server:if_cat %]
                        <span class="announcement-badge" style="background:[% server:value_cat_color %]">[% server:value_cat_name %]</span>
                    [% server:end_cat %]
                </a>
                <div class="card-body announcement-body d-flex flex-column">
                    <header class="announcement-meta d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <span class="announcement-date"><i data-feather="calendar"></i> [% server:value_getbroadcasts_created_kick %]</span>
                        <div class="announcement-stats d-inline-flex align-items-center gap-3"><span class="d-inline-flex align-items-center gap-1" title="[% text:views %]">
            <i data-feather="eye" aria-hidden="true" data-zonely-home-stat></i>
            <span class="visually-hidden">[% text:views %]</span>
            <span class="announcement-views">[% server:value_getbroadcasts_views %]</span>
        </span><span class="d-inline-flex align-items-center gap-1" title="[% text:comment %]">
            <i data-feather="message-circle" aria-hidden="true" data-zonely-home-stat></i>
            <span class="visually-hidden">[% text:comment %]</span>
            <span class="announcement-comments">[% server:value_getbroadcasts_commentscount %]</span>
        </span></div>
                    </header>
                    <h3 class="announcement-title">[% server:value_getbroadcasts_title %]</h3>
                    <p class="announcement-text">[% server:value_getbroadcasts_content %]</p>
                    <footer class="d-flex justify-content-end mt-auto pt-3">
                        <a href="/broadcast/[% server:value_getbroadcasts_id %]/[% server:value_getbroadcasts_slug %]" class="btn btn-zonely">
                            [% text:read_more %] <i data-feather="arrow-right"></i>
                        </a>
                    </footer>
                </div>
            </article>
        </div>

[% server:end_broadcastrows_as_getbroadcasts %]
                    </div>

                    <nav hidden class="announcement-pagination-wrap" aria-label="[% text:announcement_pages %]">
                        <span class="announcement-pagination-count" id="announcementPaginationCount"></span>
                        <ul class="announcement-pagination pagination pagination-sm mb-0" id="announcementPagination"></ul>
                    </nav>

                [% server:end_iswidgetactive_announcements %]
            [% server:community_home_wide_widgets %]
</section>

            <aside class="developer-home-sidebar col-12 col-lg-4">

                [% server:if_iswidgetactive_last_orders %]
                    <section class="card side-card mb-3">
                        <div class="card-header side-head">
                            <h3 class="card-title mb-0">[% text:latest_orders %]</h3>
                            <i class="side-head-mark" data-feather="shopping-bag"></i>
                        </div>

                        <div class="card-body p-0">

                            [% server:prepare_mvcfragmentvars %]

                            [% server:if_lastordersrows %]
                                <div class="zn-sidebar-table-wrap">
                                    <div class="table-responsive"><table class="zn-sidebar-table">
                                        <thead>
                                            <tr>
                                                <th class="zn-col-time">[% text:time %]</th>
                                                <th class="zn-col-user">[% text:user %]</th>
                                                <th class="zn-col-category">[% text:category %]</th>
                                                <th class="zn-col-detail">[% text:order %]</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            [% server:loop_lastordersrows_as_row %]

                                                [% server:prepare_displaylabel_mvcfragmentvars_versionrow_plugindata_order %]
                                                <tr>
                                                    <td class="zn-col-time">
                                                        [% server:value_row_licenselectreatedat_row_licenselectreatedat %] </td>
                                                    <td class="zn-col-user">
                                                        <span class="zn-table-user">
                                                            [% server:value_userid %] </span>
                                                    </td>
                                                    <td class="zn-col-category">
                                                        <span class="zn-table-category" title="[% server:value_categorylabel_title %]">
                                                            [% server:value_categorylabel %] </span>
                                                    </td>
                                                    <td class="zn-col-detail">
                                                        <span class="zn-table-detail" title="[% server:value_orderlabel_title %]">
                                                            [% server:value_orderlabel %] </span>
                                                    </td>
                                                </tr>

                                            [% server:end_lastordersrows_as_row %]
                                        </tbody>
                                    </table></div>
                                </div>

                            [% server:else_lastordersrows %]
                                <div class="zn-sidebar-table-empty">[% text:data_not_found_alert %]</div>

                            [% server:end_lastordersrows %]
                        </div>
                    </section>

                [% server:end_prepare_mvcfragmentvars %]

                [% server:if_iswidgetactive_last_credit_loaders %]
                    <section class="card side-card mb-3">
                        <div class="card-header side-head">
                            <h3 class="card-title mb-0">[% server:text_latest_credit_loaders %]</h3>
                            <i class="side-head-mark" data-feather="credit-card"></i>
                        </div>

                        <div class="card-body p-0">

                            [% server:prepare_mvcfragmentvars_primary %]

                            [% server:if_creditleader %]
                                <div class="developer-credit-leader" data-credit-leader-inside-last-loaders="1">
                                    <div class="zn-top-credit-leader-main d-flex flex-wrap align-items-baseline gap-2">
                                        <span class="zn-top-credit-leader-label w-100 small text-body-secondary">
                                            [% server:text_top_credit_loader %] </span>
                                        <span class="zn-top-credit-leader-user">
                                            [% server:value_creditleader_user_id %] </span>
                                        <span class="zn-top-credit-leader-amount ms-auto fw-semibold">
                                            [% server:value_creditleader_totalprice %] </span>
                                    </div>

                                    <span class="zn-top-credit-leader-icon" aria-hidden="true">
                                        <i data-feather="award"></i>
                                    </span>
                                </div>

                            [% server:end_creditleader %]

                            [% server:if_lastcreditrows %]
                                <div class="zn-sidebar-table-wrap">
                                    <div class="table-responsive"><table class="zn-sidebar-table">
                                        <thead>
                                            <tr>
                                                <th class="zn-col-time">[% text:time %]</th>
                                                <th class="zn-col-user">[% text:user %]</th>
                                                <th class="zn-col-value">[% text:amount %]</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            [% server:loop_lastcreditrows_as_row %]
                                                <tr>
                                                    <td class="zn-col-time">
                                                        [% server:value_row_created_at_humanized_row_created_at_humanized %] </td>
                                                    <td class="zn-col-user">
                                                        <span class="zn-table-user">
                                                            [% server:value_row_user_id %] </span>
                                                    </td>
                                                    <td class="zn-col-value">
                                                        [% server:value_row_price %] </td>
                                                </tr>

                                            [% server:end_lastcreditrows_as_row %]
                                        </tbody>
                                    </table></div>
                                </div>

                            [% server:else_lastcreditrows %]
                                <div class="zn-sidebar-table-empty">[% text:data_not_found_alert %]</div>

                            [% server:end_lastcreditrows %]
                        </div>
                    </section>

                [% server:end_prepare_mvcfragmentvars_primary %]

                [% server:if_iswidgetactive_top_credit_loaders %]
                    <section class="card side-card mb-3">
                        <div class="card-header side-head">
                            <h3 class="card-title mb-0">[% server:text_top_total_credit_loaders %]</h3>
                            <i class="side-head-mark" data-feather="award"></i>
                        </div>

                        <div class="card-body p-0">

                            [% server:prepare_mvcfragmentvars_tertiary %]

                            [% server:if_topcreditrows %]
                                <div class="zn-sidebar-table-wrap" data-zonely-list="top-credit-loaders">
                                    <div class="table-responsive"><table class="zn-sidebar-table">
                                        <thead>
                                            <tr>
                                                <th class="zn-col-rank">#</th>
                                                <th class="zn-col-user">[% text:user %]</th>
                                                <th class="zn-col-value">[% text:total_alternate %]</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            [% server:loop_topcreditrows_as_index_row %]
                                                <tr>
                                                    <td class="zn-col-rank">
                                                        [% server:value_index_detail %] </td>
                                                    <td class="zn-col-user">
                                                        <span class="zn-table-user">
                                                            [% server:value_row_user_id_primary %] </span>
                                                    </td>
                                                    <td class="zn-col-value">
                                                        [% server:value_row_totalprice %] </td>
                                                </tr>

                                            [% server:end_topcreditrows_as_index_row %]
                                        </tbody>
                                    </table></div>
                                </div>

                            [% server:else_topcreditrows %]
                                <div class="zn-sidebar-table-empty">[% text:data_not_found_alert %]</div>

                            [% server:end_topcreditrows %]
                        </div>
                    </section>

                [% server:end_prepare_mvcfragmentvars_tertiary %]
            [% server:community_home_short_widgets %]
</aside>
        </div>
    </div>

    [% script "Scripts/Main/main.home.php" bundle="announcement-pagination" config="pages_main_main_home_announcement_pagination"  %]

[% server:community_home_widgets %]
</main>

[% script "Scripts/Main/sticky-feed.php" bundle="sticky-feed" %]
