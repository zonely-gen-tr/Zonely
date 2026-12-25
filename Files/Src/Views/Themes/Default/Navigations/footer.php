[% server:run_if_function_exists_zonelyincludeoverrideforroute_basename %]
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

[% server:prepare_widgetsbytype_mvcfragmentvars_type_mvcfragmentvars_footerparents %]
<footer class="zn-footer border-top" id="footer">
[% server:if_iswidgetactive_last_registers %]
    <section class="community-ribbon">
        <div class="container-xxl community-ribbon-inner d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
            <div class="community-ribbon-copy">
                <div class="community-ribbon-heading">
                    <strong>[% text:latest_records %]</strong>
                </div>
                <small>[% text:total %] [% server:value_totalusers %] [% text:user_registered_alert_lowercase %]</small>
            </div>

            <div class="community-users d-flex flex-wrap gap-2">

                [% server:loop_recentusers_as_user %]

                    [% server:prepare_uid_avatar_frame %]
                    <span class="community-user user-span d-inline-flex align-items-center gap-2"
                        data-user-id="[% server:value_uid_user_id %]"
                        title="[% server:value_uid_title %]">
                        <span class="community-avatar avatar-stack">
                            <img src="[% server:value_avatar_source %]"
                                alt=""
                                loading="lazy"
                                decoding="async">

                            [% server:if_frame_not_equal %]
                                <img class="avatar-frame-overlay"
                                    src="[% server:value_frame_source %]"
                                    alt=""
                                    loading="lazy"
                                    decoding="async">

                            [% server:end_frame_not_equal %]
                        </span>
                        <span class="community-user-details"><span class="d-block">[% server:value_uid %]</span>[% server:result_recent_registration_date %]</span>
                    </span>

                [% server:end_recentusers_as_user %]
            </div>
        </div>
    </section>
[% server:end_iswidgetactive_last_registers %]
    <div id="quickanswers-container"></div>
    <div id="categories-container"></div>
    <div id="auctions-container"></div>
    <div id="consultation-container"></div>
    <div id="appeals-object-container"></div>
    <div id="support-notification-container"></div>

    <div class="container-xxl footer-main py-4" id="feather-zonely2">
        <div class="row g-4">
            <div class="col-lg-4">
                <a href="/" class="footer-logo" aria-label="[% server:value_teamname_aria_label %]">
                    <img src="[% server:value_footerlogo_source %]"
                        width="120"
                        height="120"
                        alt="[% server:value_teamname_alt_text %]"
                        loading="lazy"
                        decoding="async">
                </a>

                [% server:if_footerdesc_not_equal %]
                    <p class="footer-copy">[% server:value_footerdesc %]</p>

                [% server:end_footerdesc_not_equal %]

                [% server:if_not_empty_socialitems %]
                    <div class="footer-socials d-flex flex-wrap gap-2 my-2">

                        [% server:loop_socialitems_as_social %]
                            <a class="social-link"
                                href="[% server:value_social_url %]"
                                target="_blank"
                                rel="noopener"
                                aria-label="[% server:value_social_label_aria_label %]">
                                <i data-feather="[% server:value_social_icon_data_feather %]"></i>
                            </a>

                        [% server:end_socialitems_as_social %]
                    </div>

                [% server:end_not_empty_socialitems %]
                <div class="footer-preferences d-flex flex-wrap gap-2 mt-3" aria-label="[% server:text_regional_preferences_aria_label %]">
                    <label class="footer-pill footer-currency-pill footer-preference-currency">
                        <select class="form-select form-select-sm" id="currencySwitcher" aria-label="[% text:currency %]">

                            [% server:prepare_mvcfragmentvars %]
                            <option value="[% server:value_currency_cpay_field_value %]" data-rate="[% value currency.rate %]" data-symbol="[% value currency.symbol %]"
                                [% server:value_cookie_active_currency_cpay %]>
                                [% server:value_currency_label %] </option>

                        [% server:end_prepare_widgetsbytype_mvcfragmentvars_type_mvcfragmentvars_footerparents %]
                    </select>
                </label>

                <div id="lang_selector_dropdown"
                    class="footer-pill footer-language-pill footer-preference-language"
                    aria-label="[% server:text_language_aria_label %]"></div>
            </div>
            </div>

        [% server:loop_footerparents_as_index_parent %]
            <div class="col-6 col-md-4 col-lg-2">
                <div class="footer-title fw-semibold mb-2">
                    [% server:value_parent_title %] </div>

                [% server:if_not_empty_footerchildmap_parent_id %]

                    [% server:loop_parent_id_as_child %]

                        [% server:prepare_ismodal %]
                        <a class="footer-link d-flex align-items-center gap-2 py-1 text-decoration-none"
                            href="[% server:value_child_link_url %]"
                            [% server:value_child_id_child_target %]>
                            [% server:value_child_icon %] <span>[% server:value_child_title %]</span>
                        </a>

                    [% server:end_parent_id_as_child %]

                [% server:else_not_empty_footerchildmap_parent_id %]

                    [% server:prepare_ismodal_primary %]
                    <a class="footer-link d-flex align-items-center gap-2 py-1 text-decoration-none"
                        href="[% server:value_parent_link_url %]"
                        [% server:value_parent_id_parent_target %]>
                        [% server:value_parent_icon %] <span>[% server:value_parent_title_primary %]</span>
                    </a>

                [% server:end_not_empty_footerchildmap_parent_id %]
            </div>

        [% server:end_footerparents_as_index_parent %]
        </div>
    </div>


    <div class="footer-bottom">
        <div class="container-xxl footer-bottom-inner d-flex align-items-center justify-content-between flex-wrap gap-3 py-3">
            <div class="footer-bottom-start">
                <div class="footer-copyright-group">
                    <div>© [% server:result_date %] [% server:value_teamname %] </div>
                    [% server:if_getsettings_dmcastatus_equal %]
                    <div class="footer-dmca">
                        <a href="https://www.dmca.com/compliance/[% server:value_server_http_host_url %]"
                            target="_blank"
                            rel="noopener">
                            <img src="https://images.dmca.com/Badges/dmca-badge-w150-5x1-01.png?ID=bac47e83-29f9-4303-b910-c2a4ef1f0647"
                                alt="[% text:dmca_uppercase %]"
                                loading="lazy"
                                decoding="async">
                        </a>
                    </div>
                    [% server:end_getsettings_dmcastatus_equal %]
                </div>
            </div>


        </div>
    </div>

<div class="d-none" id="lang_selector">

    [% server:prepare_mvcfragmentvars_activelang_name_flag_ison %]
    <button type="button"
        class="lang-btn lang-switch[% server:value_ison_name_activelang_css_class %]"
        data-country-name="[% server:value_name_data_country_name %]"
        data-country-flag="[% server:value_flag_data_country_flag %]"
        [% server:value_ison %]>
        <input type="hidden"
            class="country-selector"
            value="[% server:value_flag_field_value %]">
        [% server:value_name %] </button>

[% server:end_prepare_mvcfragmentvars_activelang_name_flag_ison %]
</div>
</footer>

[% script "Scripts/Global/footer.php" bundle="search" config="navigations_footer_search"  %]
