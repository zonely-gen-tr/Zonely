<div class="developer-page developer-page--community developer-page--suggestions" data-developer-view="main.suggestions">
[% server:if_get_action_equal_getall %]
    <div class="container-fluid py-4 zn-community-page zn-suggestions-page zn-suggestions-list">
        <div class="developer-suggestions-board">
                    <div class="developer-suggestion-toolbar">

                [% server:if_has_session_login %]
                    <button type="button"
                        class="btn btn-primary"
                        id="suggestionscreate">
                        [% text:create_suggestion %]</button>

                [% server:end_has_session_login %]
                <nav class="developer-suggestion-categories" aria-label="[% text:categories %]"><a class="btn btn-outline-secondary" href="/suggestions">[% text:all_categories %]</a>

                            [% server:prepare_mvcfragmentvars %]

                            [% server:if_suggestioncategory_rowcount %]

                                [% server:loop_suggestioncategory_as_readsuggestioncategory %]
                                    <div class="menu-item">
                                        <a href="/suggestions/categories/[% server:value_readsuggestioncategory_slug_url %]"
                                            class="btn btn-outline-secondary [% server:request_categories_css_class %]">
                                            <span class="menu-title">[% server:value_readsuggestioncategory_name %]</span>
                                        </a>
                                    </div>

                                [% server:end_suggestioncategory_as_readsuggestioncategory %]

                            [% server:else_suggestioncategory_rowcount %]
                                [% server:text_category_not_found %]

                            [% server:end_suggestioncategory_rowcount %]
                        </nav></div>
                    
                <div>
                    <div class="developer-section-header d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
                        <h3 class="card-title">[% text:recommendations %]</h3>
                        <div class="card-toolbar">
                            <div class="developer-table-search"><input type="text" id="latest_suggestions_search" class="form-control" aria-label="[% text:search %]" placeholder="[% text:search %]" /></div>
                        </div>
                    </div>
                    <div class="w-100">
                        <section id="sononeriler" data-empty="[% text:no_data_yet %]" data-error="[% text:error_occurred_retry %]" data-loading="[% text:loading %]">
        <p class="text-body-secondary" role="status"></p>
        <div class="row row-cols-1 row-cols-md-2 g-3" data-cards></div>
        <template><article class="col"><div class="card h-100">
            <div class="card-body d-flex flex-column gap-3">
                <div class="d-flex justify-content-between align-items-baseline gap-2 small text-body-secondary"><span data-category></span><time></time></div>
                <h2 class="h5 mb-0"><a class="link-body-emphasis" data-title></a></h2>
                <div class="mt-auto d-flex align-items-center flex-wrap gap-2 pt-2">
                    <span class="avatar-stack"><span data-initial aria-hidden="true"></span><img alt=""><small class="symbol-badge badge bg-secondary"></small></span>
                    <span data-author></span>
                    <span class="ms-auto d-inline-flex gap-2 small text-body-secondary">
                        <span title="[% text:views_alternate %]"><svg data-developer-count aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg><span data-value="views"></span></span>
                        <span title="[% text:likes %]"><svg data-developer-count aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v12H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h3l7-8a3 3 0 0 1 2 3l-1 5h5a2 2 0 0 1 2 2.3l-1.4 8A2 2 0 0 1 18.6 22H7"/></svg><span data-value="likes"></span></span>
                        <span title="[% text:dislikes %]"><svg data-developer-count aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path transform="rotate(180 12 12)" d="M7 10v12H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h3l7-8a3 3 0 0 1 2 3l-1 5h5a2 2 0 0 1 2 2.3l-1.4 8A2 2 0 0 1 18.6 22H7"/></svg><span data-value="dislikes"></span></span>
                    </span>
                </div>
            </div>
        </div></article></template>
        <nav class="mt-3" hidden><button type="button" class="btn btn-outline-secondary" data-prev>[% text:previous %]</button>
        <span class="px-2" data-pages aria-live="polite"></span><button type="button" class="btn btn-outline-secondary" data-next>[% text:next %]</button></nav>
    </section>
                    </div>
                </div>

                </div>
            </div>

    [% script "Scripts/Main/main.suggestions.php" bundle="data-table" config="pages_main_main_suggestions_data_table"  %]
[% server:elseif_get_categories %]

    [% server:prepare_mvcfragmentvars_primary %]
    <div class="container-fluid py-4 zn-community-page zn-suggestions-page zn-suggestions-list">
        <div class="developer-suggestions-board">
                    <div class="developer-suggestion-toolbar">

                [% server:if_has_session_login_primary %]
                    <button type="button"
                        class="btn btn-primary"
                        id="suggestionscreate">
                        [% text:create_suggestion %]</button>

                [% server:end_has_session_login_primary %]
                <nav class="developer-suggestion-categories" aria-label="[% text:categories %]"><a class="btn btn-outline-secondary" href="/suggestions">[% text:all_categories %]</a>

                            [% server:prepare_mvcfragmentvars_tertiary %]

                            [% server:if_suggestioncategory_rowcount_primary %]

                                [% server:loop_suggestioncategory_as_readsuggestioncategory_primary %]
                                    <div class="menu-item">
                                        <a href="/suggestions/categories/[% server:value_readsuggestioncategory_slug %]"
                                            class="btn btn-outline-secondary [% server:request_categories %]">
                                            <span class="menu-title">[% server:value_readsuggestioncategory_name_primary %]</span>
                                        </a>
                                    </div>

                                [% server:end_suggestioncategory_as_readsuggestioncategory_primary %]

                            [% server:else_suggestioncategory_rowcount_primary %]
                                [% server:text_category_not_found_primary %]

                            [% server:end_suggestioncategory_rowcount_primary %]
                        </nav></div>
                    
                <div>
                    <div class="developer-section-header d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
                        <h3 class="card-title">[% server:value_readdsuggestioncategory_name %]</h3>
                        <div class="card-toolbar">
                            <div class="developer-table-search"><input type="text" id="latest_suggestions_search" class="form-control" aria-label="[% text:search %]" placeholder="[% text:search %]" /></div>
                        </div>
                    </div>
                    <div class="w-100">
                        <section id="sononeriler" data-empty="[% text:no_data_yet %]" data-error="[% text:error_occurred_retry %]" data-loading="[% text:loading %]">
        <p class="text-body-secondary" role="status"></p>
        <div class="row row-cols-1 row-cols-md-2 g-3" data-cards></div>
        <template><article class="col"><div class="card h-100">
            <div class="card-body d-flex flex-column gap-3">
                <div class="d-flex justify-content-between align-items-baseline gap-2 small text-body-secondary"><span data-category></span><time></time></div>
                <h2 class="h5 mb-0"><a class="link-body-emphasis" data-title></a></h2>
                <div class="mt-auto d-flex align-items-center flex-wrap gap-2 pt-2">
                    <span class="avatar-stack"><span data-initial aria-hidden="true"></span><img alt=""><small class="symbol-badge badge bg-secondary"></small></span>
                    <span data-author></span>
                    <span class="ms-auto d-inline-flex gap-2 small text-body-secondary">
                        <span title="[% text:views_alternate %]"><svg data-developer-count aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg><span data-value="views"></span></span>
                        <span title="[% text:likes %]"><svg data-developer-count aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v12H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h3l7-8a3 3 0 0 1 2 3l-1 5h5a2 2 0 0 1 2 2.3l-1.4 8A2 2 0 0 1 18.6 22H7"/></svg><span data-value="likes"></span></span>
                        <span title="[% text:dislikes %]"><svg data-developer-count aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path transform="rotate(180 12 12)" d="M7 10v12H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h3l7-8a3 3 0 0 1 2 3l-1 5h5a2 2 0 0 1 2 2.3l-1.4 8A2 2 0 0 1 18.6 22H7"/></svg><span data-value="dislikes"></span></span>
                    </span>
                </div>
            </div>
        </div></article></template>
        <nav class="mt-3" hidden><button type="button" class="btn btn-outline-secondary" data-prev>[% text:previous %]</button>
        <span class="px-2" data-pages aria-live="polite"></span><button type="button" class="btn btn-outline-secondary" data-next>[% text:next %]</button></nav>
    </section>
                    </div>
                </div>

                </div>
            </div>

    [% script "Scripts/Main/main.suggestions.php" bundle="data-table-primary" config="pages_main_main_suggestions_data_table_primary"  %]
[% server:elseif_get_categoryslug_get_id_get_slug %]
    <div class="container-fluid py-4 zn-community-page zn-community-detail zn-suggestions-page zn-suggestions-detail">

        [% server:prepare_mvcfragmentvars_alternate %]

        [% server:if_checkissue_rowcount %]

            [% server:if_not_has_cookie_suggestionsissue_get_id %]

                [% server:prepare_mvcfragmentvars_detail %]

            [% server:end_prepare_mvcfragmentvars_detail %]

            [% server:prepare_mvcfragmentvars_item %]
            <div class="zn-thread-shell developer-suggestion-reading developer-suggestion-detail">
                <div class="w-100">
                    <header class="card zn-thread-heading">
                        <div class="card-body d-flex align-items-center gap-3">
                            <a class="btn btn-sm btn-outline-secondary flex-shrink-0" href="/suggestions">[% t "Öneriler" %]</a>
                            <h1 class="h4 mb-0 text-break">[% server:value_getcheckissue_name %]</h1>
                        </div>
                    </header>
                    <div class="card zn-thread-stream">
                        <div class="zn-thread-stream-body vstack gap-3">
                            <div class="zn-thread-post zn-thread-post-main">
                                <div class="col-md-12 mt-4 card-stretch mb-5 mb-xxl-4 col-xl-3 zn-thread-author">
                                    <div class="d-flex justify-content-center">

                                        [% server:prepare_uid_avatardisplay_avatarframeurl %]
                                        <div class="symbol avatar-stack">
                                            <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_data_src %]" alt="[% text:avatar %]">

                                            [% server:if_not_empty_avatarframeurl %]
                                                <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_data_src %]" alt="">

                                            [% server:end_not_empty_avatarframeurl %]

                                            [% server:prepare_mvcfragmentvars_state %]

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
                                    <div class="py-4 d-flex justify-content-center">
                                        <div class="text-dark fw-bolder fs-4 user-span" data-user-id="[% server:value_getcheckissue_userid_user_id %]" data-zonely-menu-trigger="click" data-zonely-menu-placement="bottom-end">
                                            <span class="user-span" data-user-id="[% server:value_getcheckissue_userid %]" data-zonely-menu-trigger="click" data-zonely-menu-placement="bottom-end">
                                                [% server:value_getcheckissue_userid_primary %] </span>
                                        </div>

                                        [% server:prepare_avatardisplay %]
                                    </div>

                                    [% server:prepare_mvcfragmentvars_content %]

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
                                                <i class="fab fa-instagram text-dark"></i>
                                            </a>

                                        [% server:end_getprofiles_instagram_not_equal %]

                                        [% server:if_getprofiles_facebook_not_equal %]
                                            <a href="https://www.facebook.com/[% server:value_getprofiles_facebook_url %]/">
                                                <i class="fab fa-facebook text-dark"></i>
                                            </a>

                                        [% server:end_getprofiles_facebook_not_equal %]

                                        [% server:if_getprofiles_twitter_not_equal %]
                                            <a href="https://www.twitter.com/[% server:value_getprofiles_twitter_url %]/">
                                                <i class="fab fa-twitter text-dark"></i>
                                            </a>

                                        [% server:end_getprofiles_twitter_not_equal %]
                                    </div>
                                    <div class="py-1 row p-4">
                                        <div class="col-12 d-flex jusfify-content-between">
                                            <div class="col-6 d-flex justify-content-start text-muted">[% text:participation_date %]                                                :
                                            </div>
                                            <div class="col-6 d-flex justify-content-end">
                                                [% server:value_getcheckissue_joined_at %] </div>
                                        </div>

                                        [% server:prepare_mvcfragmentvars_label %]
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
                                <div class="col-md-9 zn-thread-content">

                                    <div class="card card-stretch mb-5 mb-xxl-4">
                                        <div class="card-body ribbon ribbon-top ribbon-vertical">
                                            <div class="ribbon-label bg-light-info">
                                                <div class="fw-bolder fs-3 text-info d-flex justify-content-center align-items-center gap-1">

                                                    [% server:prepare_mvcfragmentvars_action %]
                                                    [% server:value_listissuemessages %]

                                                    <span>[% text:message %]</span>
                                                </div>
                                            </div>
                                            <div class="ribbon-label bg-light-warning" style="margin-right:60px;">
                                                <div class="fw-bolder fs-3 text-warning d-flex justify-content-center align-items-center gap-1">
                                                    [% server:value_getcheckissue_views %]

                                                    <span>[% text:views %]</span>
                                                </div>
                                            </div>
                                            <div class="fullView"><span class="zonelymit fullView" style="height:auto;">[% server:value_getcheckissue_content %]</span>
                                            </div>
                                        </div>

                                        <div class="p-4 fullView">[% server:value_getprofiles_signature %]</div>

                                        [% server:if_getcheckissue_updated_kick_not_equal %]
                                            <div class="d-flex justify-content-end p-4">
                                                <div class="d-flex align-items-end text-muted" style="font-size:12px;">
                                                    [% text:publish_date %]:
                                                    [% server:value_getcheckissue_created_kick %] -
                                                    [% text:latest_editing %]:
                                                    [% server:value_getcheckissue_updated_kick %] </div>
                                            </div>

                                        [% server:end_getcheckissue_updated_kick_not_equal %]

                                        [% server:if_has_session_login_tertiary %]
                                            <div class="card-footer">
                                                <div class="d-flex justify-content-between">
                                                    <div class="col-6 text-start row align-items-center">
                                                        <div class="d-flex align-items-center gap-4 col">
                                                            <span data-id="[% server:value_getcheckissue_id_data_id %]" class="btn-like me-3" style="cursor:pointer;">
                                                                <i class="like-icon text-primary mb-2" data-developer-icon="hand-thumbs-up" aria-hidden="true"></i>
                                                                <span class="like-count">[% server:value_getcheckissue_likes %]</span>
                                                            </span>
                                                            <span data-id="[% server:value_getcheckissue_id %]" class="btn-dislike" style="cursor:pointer;">
                                                                <i class="like-icon text-danger mb-2" data-developer-icon="hand-thumbs-down" aria-hidden="true"></i>
                                                                <span class="dislike-count">[% server:value_getcheckissue_dislikes %]</span>
                                                            </span>
                                                        </div>
                                                    </div>

                                                    [% server:if_getcheckissue_userid_equal_getaccount_id %]
                                                        <div class="col-6 text-end">
                                                            <button class="btn btn-sm btn-light-success" id="editSuggestions" data-id="[% server:request_id_data_id %]">[% text:edit_suggestion %]
                                                            </button>
                                                        </div>

                                                    [% server:end_getcheckissue_userid_equal_getaccount_id %]
                                                </div>
                                            </div>

                                        [% server:end_has_session_login_tertiary %]
                                    </div>
                                </div>
                            </div>

                            [% server:prepare_mvcfragmentvars_result %]

                            [% server:if_checkissuemessages_rowcount %]

                                [% server:loop_checkissuemessages_as_getcheckissuemessages %]
                                    <div class="zn-thread-post zn-thread-reply">
                                        <div class="col-md-12 mt-4 card-stretch mb-5 mb-xxl-4 col-xl-3 zn-thread-author">
                                            <div class="d-flex justify-content-center">

                                                [% server:prepare_uid_avatardisplay_avatarframeurl_primary %]
                                                <div class="symbol avatar-stack">
                                                    <img class="avatar-img lozad" data-src="[% server:value_avatardisplay %]" alt="[% text:avatar %]">

                                                    [% server:if_not_empty_avatarframeurl_primary %]
                                                        <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl %]" alt="">

                                                    [% server:end_not_empty_avatarframeurl_primary %]

                                                    [% server:prepare_mvcfragmentvars_fallback %]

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
                                            <div class="py-4 d-flex justify-content-center">
                                                <span class="text-dark fw-bolder fs-4">

                                                    <span class="user-span" data-user-id="[% server:value_getcheckissuemessages_userid_user_id %]" data-zonely-menu-trigger="click" data-zonely-menu-placement="bottom-end">
                                                        [% server:value_getcheckissuemessages_userid %] </span>

                                                    [% server:prepare_headerdisplay %]
                                                </div>

                                                [% server:prepare_mvcfragmentvars_next %]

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
                                                            <i class="fab fa-instagram text-dark"></i>
                                                        </a>

                                                    [% server:end_getprofiles_instagram_not_equal_primary %]

                                                    [% server:if_getprofiles_facebook_not_equal_primary %]
                                                        <a href="https://www.facebook.com/[% server:value_getprofiles_facebook %]/">
                                                            <i class="fab fa-facebook text-dark"></i>
                                                        </a>

                                                    [% server:end_getprofiles_facebook_not_equal_primary %]

                                                    [% server:if_getprofiles_twitter_not_equal_primary %]
                                                        <a href="https://www.twitter.com/[% server:value_getprofiles_twitter %]/">
                                                            <i class="fab fa-twitter text-dark"></i>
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

                                                    [% server:prepare_mvcfragmentvars_additional %]
                                                    <div class="col-12 d-flex jusfify-content-between">
                                                        <div class="col-6 d-flex justify-content-start text-muted">[% text:messages %]:</div>
                                                        <div class="col-6 d-flex justify-content-end">
                                                            [% server:value_statisticmessage_primary %] </div>
                                                    </div>

                                                    [% server:if_getprofiles_location_not_equal_primary %]
                                                        <div class="col-12 d-flex jusfify-content-between">
                                                            <div class="col-6 d-flex justify-content-start text-muted">[% text:location_primary %]                                                            :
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
                                            <div class="col-md-9 zn-thread-content">
                                                <div class="card card-stretch mb-5 mb-xxl-4">
                                                    <div class="card-body">
                                                        <div class="zonelymit fullView">
                                                            [% server:value_getcheckissuemessages_message %]</div>
                                                    </div>

                                                    <div class="p-4 fullView">[% server:value_getprofiles_signature_primary %]</div>

                                                    [% server:if_getcheckissuemessages_updated_kick_not_equal %]
                                                        <div class="d-flex justify-content-end p-4">
                                                            <div class="d-flex align-items-end text-muted" style="font-size:12px;">
                                                                [% text:publish_date %]:
                                                                [% server:value_getcheckissuemessages_created_kick %] -
                                                                [% text:latest_editing %]:
                                                                [% server:value_getcheckissuemessages_updated_kick %] </div>
                                                        </div>

                                                    [% server:end_getcheckissuemessages_updated_kick_not_equal %]

                                                    [% server:if_has_session_login_alternate %]
                                                        <div class="card-footer">
                                                            <div class="d-flex justify-content-between">
                                                                <div class="col-6 text-start">
                                                                </div>

                                                                [% server:if_getcheckissuemessages_userid_equal_getaccount_id %]
                                                                    <div class="col-6 text-end">
                                                                        <button type="button" class="btn btn-sm btn-light-success suggestions-edit-button" data-id="[% server:value_getcheckissuemessages_message_id_data_id %]">[% text:message_edit %]
                                                                        </button>
                                                                    </div>

                                                                [% server:end_getcheckissuemessages_userid_equal_getaccount_id %]
                                                            </div>
                                                        </div>

                                                    [% server:end_has_session_login_alternate %]
                                                </div>
                                            </div>
                                        </div>

                                    [% server:end_prepare_mvcfragmentvars_additional %]

                                [% server:else_prepare_mvcfragmentvars_next %]

                                    [% server:if_has_session_login_detail %]
                                        <div class="col-12 d-flex justify-content-end">
                                            <div class="col-12 col-lg-9">

                                                [% server:prepare_verticalcolor_verticalheader_verticalbody_veriablesload %]
                                            </div>
                                        </div>

                                    [% server:end_has_session_login_detail %]

                                [% server:end_prepare_mvcfragmentvars_next %]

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
                                    <div class="col-12 d-flex justify-content-end">
                                        <div class="col-12 col-lg-9">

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

        [% script "Scripts/Main/main.suggestions.php" bundle="hasvoted" config="pages_main_main_suggestions_hasvoted"  %]

    [% server:else_prepare_mvcfragmentvars_fallback %]

        [% server:run_go %]

    [% server:end_prepare_mvcfragmentvars_fallback %]
    <div id="suggestions-create"></div>

    [% script "Scripts/Main/main.suggestions.php" bundle="icons"  %]
    <div id="community-messages-edit-container"></div>
    <div id="suggestions-edit-container"></div>

    [% script "Scripts/Main/main.consultations.php" bundle="icons" %]
    [% script "Scripts/Main/main.consultations.php" bundle="page-progress" config="pages_main_main_consultations_page_progress" %]
</div>
