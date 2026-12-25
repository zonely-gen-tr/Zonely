[% server:run_if_function_exists_zonelyincludeoverrideforroute_basename %]

<aside id="zonely_aside" class="zn-profile-aside">
    <button type="button" class="btn btn-outline-secondary d-lg-none w-100 developer-account-toggle"
        data-bs-toggle="collapse" data-bs-target="#zonely_aside_wordspace" aria-controls="zonely_aside_wordspace" aria-expanded="false">
        [% text:profile %]
    </button>
    <nav id="zonely_aside_wordspace" class="collapse d-lg-block" aria-label="[% text:profile %]">
        <div class="developer-account-group">
                            <h4 class="developer-account-label">[% text:user %]</h4>
                            <div class="nav flex-column developer-account-links">
                                <div class="nav-item">
                                    <a class="nav-link [% server:request_route_css_class %]" href="/profile">
                                        <span class="developer-account-link-label">[% text:profile %]</span>
                                    </a>
                                </div>
                                <div class="nav-item">
                                    <a class="nav-link [% server:request_route %]" href="/products">
                                        <span class="developer-account-link-label">[% text:my_orders %]</span>
                                    </a>
                                </div>

                                [% server:prepare_count_link %]

                                [% server:if_not_has_addons_credit_load_addons_credit_load %]
                                    <div class="nav-item">
                                        <a
                                            class="nav-link

                                            [% server:run_if_get %]
                                            "
                                            href="[% server:value_link_url %]">
                                            <span class="developer-account-link-label">[% server:value_getsettings_cashname %] [% text:upload %]</span>
                                        </a>
                                    </div>

                                [% server:end_run_get %]

                                [% server:if_addons_support_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_primary %]" href="/support">
                                            <span class="developer-account-link-label">[% text:support_request %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_support_equal %]
                                <div class="nav-item">
                                    <a class="nav-link [% server:request_route_tertiary %]" href="/redemptions">
                                        <span class="developer-account-link-label">[% text:voucher_use %]</span>
                                    </a>
                                </div>
                                <div class="nav-item">
                                    <a class="nav-link [% server:request_route_alternate %]" href="/appeals">
                                        <span class="developer-account-link-label">[% text:my_applications %]</span>
                                    </a>
                                </div>

                                [% server:if_addons_friends_equal %]
                                    <div class="nav-item">
                                        <button type="button" class="nav-link" id="openFriendsDrawer">
                                            <span class="developer-account-link-label">[% text:my_friends %]</span>
                                        </button>
                                    </div>

                                [% server:end_addons_friends_equal %]

                                [% server:if_spintowin_enabled %]
<div class="nav-item"><a class="nav-link" href="/profile/spin-to-win"><span class="developer-account-link-label">[% _("Çevir Kazan") %]</span></a></div>
[% server:end_spintowin_enabled %]
[% server:if_choosetowin_enabled %]
<div class="nav-item"><a class="nav-link" href="/profile/choose-to-win"><span class="developer-account-link-label">[% _("Seç Kazan") %]</span></a></div>
[% server:end_choosetowin_enabled %]
[% server:if_addons_crates_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_detail %]" href="/crates">
                                            <span class="developer-account-link-label">[% text:crates %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_crates_equal %]

                                [% server:if_addons_scratch_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_item %]" href="/scratch">
                                            <span class="developer-account-link-label">[% text:scratch_and_win %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_scratch_equal %]

                                [% server:if_addons_mysteryboxes_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_state %]" href="/mysteryboxes">
                                            <span class="developer-account-link-label">[% text:mystery_box %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_mysteryboxes_equal %]

                                [% server:if_addons_dailychests_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_content %]" href="/dailychests">
                                            <span class="developer-account-link-label">[% text:daily_crate %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_dailychests_equal %]

                                [% server:if_addons_advertising_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_label %]" href="/profile/advertising">
                                            <span class="developer-account-link-label">[% text:ad_list %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_advertising_equal %]

                                [% server:if_addons_afkbot_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_action %]" href="/profile/afkbot">
                                            <span class="developer-account-link-label">[% text:afk_bot %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_afkbot_equal %]

                                [% server:if_addons_discordesle_equal_empty_getaccount_discord_id %]
                                    <div class="nav-item">
                                        <a class="nav-link" target="_blank" href="[% endpoint:social_start %]?provider=discord&flow=link">
                                            <span class="developer-account-link-label">[% text:link_discord_account %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_discordesle_equal_empty_getaccount_discord_id %]

                                [% server:if_addons_cosmetics_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_result %]" href="/cosmetics">
                                            <span class="developer-account-link-label">[% text:my_cosmetics %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_cosmetics_equal %]

                                [% server:if_addons_goldstatus_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:request_route_fallback %]" href="/gold">
                                            <span class="developer-account-link-label">[% text:gold_bank %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_goldstatus_equal %]
                            </div>
                        </div>

                        <div class="developer-account-group">
                            <h4 class="developer-account-label">[% text:account_settings %]</h4>
                            <div class="nav flex-column developer-account-links">
                                [% server:render_linked_accounts_bootstrap_menu %]
<div class="nav-item">
                                    <a class="nav-link" href="/profile/update">
                                        <span class="developer-account-link-label">[% text:edit_profile %]</span>
                                    </a>
                                </div>

                                <div class="nav-item">
                                    <a class="nav-link" href="/profile/password-change">
                                        <span class="developer-account-link-label">[% text:change_password %]</span>
                                    </a>
                                </div>

                                [% server:if_is_null_addons_social_addons_social_equal %]
                                    <div class="nav-item">
                                        <a class="nav-link" href="/profile/social">
                                            <span class="developer-account-link-label">[% text:social_media %]</span>
                                        </a>
                                    </div>

                                [% server:end_is_null_addons_social_addons_social_equal %]

                                [% server:if_addons_creditgive_equal_not_has_addons_creditgive %]
                                    <div class="nav-item">
                                        <a class="nav-link" href="/profile/credit-give">
                                            <span class="developer-account-link-label">[% server:text_send %]</span>
                                        </a>
                                    </div>

                                [% server:end_addons_creditgive_equal_not_has_addons_creditgive %]
                                <div class="nav-item">
                                    <a class="nav-link [% server:request_route_extended %]" href="/logs">
                                        <span class="developer-account-link-label">[% text:sessions %]</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        [% server:prepare_mvccustomsidebar %]
                        <div class="developer-account-group">

                            [% server:if_not_empty_mvcselecttion_title %]
                                <h4 class="developer-account-label">[% server:value_mvcselecttion_title %]</h4>

                            [% server:end_not_empty_mvcselecttion_title %]
                            <div class="nav flex-column developer-account-links">

                                [% server:loop_mvcselecttion_items_as_mvcitem %]

                                    [% server:run_if_isset %]

                                    [% server:prepare_mvcfragmentvars %]
                                    <div class="nav-item">
                                        <a class="nav-link [% server:value_mvcactive_css_class %]" href="[% server:value_mvcitem_url %]">
                                            <span class="developer-account-link-label">[% server:value_mvcitem_title %]</span>
                                        </a>
                                    </div>

                                [% server:end_run_isset %]
                            </div>
                        </div>

                        [% server:run_unset %]
        <div class="developer-account-links developer-account-signout mt-3 pt-2 border-top">
            <a class="nav-link text-danger-emphasis" href="/logout" data-no-spa="1">[% t "Çıkış Yap" %]</a>
        </div>
    </nav>
</aside>
[% script "Scripts/Global/sidebar.php" bundle="icons"  %]
