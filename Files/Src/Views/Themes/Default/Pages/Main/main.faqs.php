[% server:prepare_mvcfragmentvars %]

<main class="developer-docs" data-developer-help>
    <div class="developer-docs-tools">
        <nav aria-label="[% text:help_center %]">
            <a href="/">[% text:home %]</a>
            <span aria-hidden="true">/</span>
            <a href="/help">[% text:help_center %]</a>
        </nav>
        <form action="" method="post" enctype="multipart/form-data" id="identifier" class="input-group developer-docs-search">
            <input type="search" id="zonely_tagify_custom" class="form-control" list="developer-help-options"
                aria-label="[% text:search_alternate %]" placeholder="[% text:search_alternate %]" autocomplete="off" required>
            <datalist id="developer-help-options"></datalist>
            <input type="hidden" name="search" value="[% server:value_fedelol_field_value %]">
            [% server:value_csrf %]
            <button type="submit" class="btn btn-outline-secondary" name="issueHelp">[% text:search_alternate %]</button>
        </form>
    </div>

    <div class="developer-docs-view [% server:request_action_css_class %] [% server:request_action %]">
        [% server:if_mvc_posted_issuehelp_decide %]
            <h1>[% text:search_alternate %]</h1>
            [% server:value_broadcasting %]
            [% server:prepare_somearray_depthreplace_depthhook_verticalcolor_verticalheader %]
            <div class="developer-docs-links">
                [% server:loop_somearray_as_value %]
                [% server:prepare_mvcfragmentvars_primary %]
                [% server:if_help_rowcount %]
                    [% server:loop_help_as_gettophelpcenter %]
                        <a class="developer-docs-result" href="/help/issue/[% server:value_gettophelpcenter_id_gettophelpcenter_slug %]">
                            [% server:value_gettophelpcenter_title %]
                        </a>
                    [% server:end_help_as_gettophelpcenter %]
                [% server:else_help_rowcount %]
                    [% server:prepare_verticalcolor_verticalheader_verticalbody %]
                [% server:end_help_rowcount %]
                [% server:end_prepare_mvcfragmentvars_primary %]
            </div>
        [% server:elseif_mvc_posted_issuehelp_decide_equal %]
            [% server:prepare_verticalcolor_verticalheader_verticalbody_primary %]
        [% server:else_somearray_as_value %]
        [% server:if_get_action_equal_getall %]
            <div class="developer-docs-grid">
                <aside class="developer-docs-sidebar">
                    <h2>[% text:all_categories %]</h2>
                    <nav class="developer-docs-links" aria-label="[% text:all_categories %]">
                        [% server:prepare_mvcfragmentvars_alternate %]
                        [% server:if_helptopics_rowcount %]
                            [% server:loop_helptopics_as_gettophelpcenter %]
                                <a href="/help/category/[% server:value_gettophelpcenter_slug %]" class="developer-docs-result developer-docs-category">
                                    <img src="/Files/Assets/img/help/[% server:value_gettophelpcenter_image_id_gettophelpcenter_image_type_data_src %]" alt="" loading="lazy">
                                    <span>
                                        <strong>[% server:value_gettophelpcenter_name %]</strong>
                                        <small>[% server:value_gettophelpcenter_description %]</small>
                                    </span>
                                </a>
                            [% server:end_helptopics_as_gettophelpcenter %]
                        [% server:else_helptopics_rowcount %]
                            [% server:text_no_faq_categories %]
                        [% server:end_helptopics_rowcount %]
                    </nav>
                </aside>
                <section class="developer-docs-content">
                    <h1>[% text:help_center %]</h1>
                    <h2>[% text:frequently_asked_questions %]</h2>
                    [% server:prepare_mvcfragmentvars_tertiary %]
                    <div class="developer-docs-links">
                    [% server:if_besthelpcenter_rowcount %]
                        [% server:loop_besthelpcenter_as_gettophelpcenter %]
                            <a class="developer-docs-result" href="/help/issue/[% server:value_gettophelpcenter_id_gettophelpcenter_slug_primary %]">
                                [% server:value_gettophelpcenter_title_primary %]
                            </a>
                        [% server:end_besthelpcenter_as_gettophelpcenter %]
                    [% server:else_besthelpcenter_rowcount %]
                        [% server:text_no_faqs %]
                    [% server:end_besthelpcenter_rowcount %]
                    </div>
                    <div class="developer-docs-support">
                        <a href="/support">[% text:support_section %]</a>
                        <a href="[% server:value_getsettings_discord_url %]">[% text:discord_server %]</a>
                    </div>
                </section>
            </div>
        [% server:elseif_get_action_equal_gettopic_get_category %]
            [% server:prepare_mvcfragmentvars_detail %]
            <div class="developer-docs-grid">
                <aside class="developer-docs-sidebar">
                    <h2>[% text:categories %]</h2>
                    <nav class="developer-docs-links" aria-label="[% text:categories %]">
                        [% server:prepare_mvcfragmentvars_item %]
                        [% server:if_helptopics_rowcount_primary %]
                            [% server:loop_helptopics_as_topicitem %]
                                <a href="/help/category/[% server:value_topicitem_slug_url %]" class="developer-docs-result"
                                    data-help-current="[% server:value_gethelptopic_name_topicitem_name_css_class %]">[% server:value_topicitem_name %]</a>
                            [% server:end_helptopics_as_topicitem %]
                        [% server:end_helptopics_rowcount_primary %]
                    </nav>
                </aside>
                <section class="developer-docs-content">
                    <h1>[% server:value_gethelptopic_name %]</h1>
                    <p class="text-body-secondary">[% server:value_gethelptopic_description %]</p>
                    <h2>[% text:articles %]</h2>
                    [% server:prepare_mvcfragmentvars_state %]
                    <div class="developer-docs-links">
                    [% server:if_help_rowcount_primary %]
                        [% server:loop_help_as_gettophelpcenter_primary %]
                            [% server:prepare_views_total_entryfunction %]
                            <a class="developer-docs-result" href="/help/issue/[% server:value_gettophelpcenter_id_gettophelpcenter_slug_tertiary %]">
                                <strong>[% server:value_gettophelpcenter_title_tertiary %]</strong>
                                <small>[% server:value_gethelptopic_description_primary %]</small>
                                <small>[% text:popularity %] [% server:value_entryfunction %]% · [% text:views %] [% server:value_views %]</small>
                            </a>
                        [% server:end_help_as_gettophelpcenter_primary %]
                    [% server:end_help_rowcount_primary %]
                    </div>
                </section>
            </div>
        [% server:elseif_get_action_equal_checkarticle_get_id %]
            [% server:prepare_mvcfragmentvars_content %]
            [% server:if_help_rowcount_tertiary %]
                [% server:if_not_has_cookie_helparticleid %]
                    [% server:prepare_mvcfragmentvars_label %]
                [% server:end_prepare_mvcfragmentvars_label %]
                <div class="developer-docs-grid developer-docs-article-grid">
                    <aside class="developer-docs-sidebar">
                        <a class="developer-docs-topic" href="/help/category/[% server:value_gethelparticle_topicslug_url %]">
                            [% server:value_gethelparticle_topicname %]
                        </a>
                        <h2>[% text:related_articles %]</h2>
                        [% server:prepare_mvcfragmentvars_action %]
                        <nav class="developer-docs-links" aria-label="[% text:related_articles %]">
                            [% server:if_helpother_rowcount %]
                                [% server:loop_helpother_as_other %]
                                    <a class="developer-docs-result" href="/help/issue/[% server:value_other_siteid_url %]/[% server:value_other_sluging_url %]">
                                        [% server:value_other_grande %]
                                    </a>
                                [% server:end_helpother_as_other %]
                            [% server:end_helpother_rowcount %]
                        </nav>
                    </aside>
                    <article class="developer-docs-content">
                        <a class="developer-docs-breadcrumb" href="/help/category/[% server:value_gethelparticle_topicslug %]">
                            [% server:value_gethelparticle_topicname_primary %]
                        </a>
                        <h1 class="zn-help-article-title">[% server:value_gethelparticle_title %]</h1>
                        <div class="developer-docs-byline">
                            [% server:prepare_uid_avatardisplay_avatarframeurl %]
                            <span class="avatar-stack">
                                <img class="avatar-img" src="[% server:value_avatardisplay_data_src %]" alt="" loading="lazy">
                                [% server:if_not_empty_avatarframeurl %]
                                    <img class="avatar-frame-overlay" src="[% server:value_avatarframeurl_data_src %]" alt="" loading="lazy">
                                [% server:end_not_empty_avatarframeurl %]
                            </span>
                            <span>[% server:value_gethelparticle_userid %]</span>
                            <span title="[% text:on_date_updated %]">[% server:value_gethelparticle_updated_kick_primary %]</span>
                        </div>
                        <div class="fullView zn-help-article-content developer-reading-content">[% server:value_gethelparticle_content %]</div>
                        [% server:prepare_helpvotes %]
                        <div class="developer-docs-feedback">
                            [% server:if_not_has_cookie_helpvotes_not_in_array_gethelparticle %]
                                <span>[% text:was_this_article_helpful_question %]</span>
                                <div id="help-vote" data-id="[% server:value_gethelparticle_id_data_id %]">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-value="1" aria-pressed="false">[% text:yes %]</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-value="0" aria-pressed="false">[% text:no %]</button>
                                </div>
                                <small data-help-vote-status role="status"></small>
                            [% server:end_not_has_cookie_helpvotes_not_in_array_gethelparticle %]
                        </div>
                    </article>
                    <nav class="developer-docs-toc" data-help-toc hidden></nav>
                </div>
            [% server:else_prepare_mvcfragmentvars_action %]
                [% server:run_load %]
            [% server:end_prepare_mvcfragmentvars_action %]
        [% server:else_not_has_cookie_helparticleid %]
            [% server:run_load_primary %]
        [% server:end_not_has_cookie_helparticleid %]
        [% server:end_help_rowcount_tertiary %]
    </div>
</main>

[% script "Scripts/Main/main.faqs.php" bundle="help-search" config="pages_main_main_faqs_help_search"  %]
[% script "Scripts/Main/main.faqs.php" bundle="helpvote" config="pages_main_main_faqs_helpvote"  %]
