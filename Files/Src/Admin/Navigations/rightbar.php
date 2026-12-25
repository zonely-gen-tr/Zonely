<div class="aside-secondary sq-admin-sidebar d-flex flex-row-fluid">
    <div class="aside-workspace my-7 ps-5 pe-4 ps-lg-10 pe-lg-6" id="zonely_aside_wordspace">
        <div class="menu-wrapper menu-column menu-fit">
            <div class="tab-content">
                <div class="tab-pane fade show" id="zonely_aside_tab_0">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">
                        <div class="pe-4 pe-lg-5">
                            <div class="menu-item">
                                <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:admin_rightbar_message %]</h4>
                                <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                    [% server:if_in_array_users_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:request_route %]
                                                py-2 align-items-center gap-2" href="/admin/users">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="user" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:users %]</span>
                                            </a>
                                        </div>

                                    <div class="menu-item"><a class="menu-link py-2 align-items-center gap-2" href="/admin/polls"><span class="menu-title">[% _("Anketler") %]</span></a></div>
[% server:end_if_admin_rightbar %]

                                    [% server:if_in_array_perms_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:request_route_primary %]
                                                py-2 align-items-center gap-2" href="/admin/permissions">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="users" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:roles_alternate %]</span>
                                            </a>
                                        </div>

                                    [% server:end_if_admin_rightbar_primary %]

                                    [% server:if_in_array_users_json_decode_get_merged_permissions_get_admin_id_primary %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:request_route_secondary %]
                                                py-2 align-items-center gap-2" href="/admin/tasks">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="trello" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_message_alternate %]</span>
                                            </a>
                                        </div>

                                    [% server:end_if_admin_rightbar_secondary %]

                                    [% server:if_in_array_engellemeler_json_decode_get_merged_permissions_get_admi %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:request_route_alternate %]
                                                py-2 align-items-center gap-2" href="/admin/banneds">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="user-x" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_message_secondary %]</span>
                                            </a>
                                        </div>

                                    [% server:end_if_admin_rightbar_alternate %]

                                    [% server:if_in_array_areas_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-sub menu-fit menu-sub-accordion show">
                                            <div class="menu-item">
                                                <a class="menu-link
                                                    [% server:request_route_additional %]
                                                    py-2 align-items-center gap-2" href="/admin/areas">
                                                    <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="map" class="w-20px h-20px"></i></span>
                                                    <span class="menu-title">[% text:admin_rightbar_message_tertiary %]</span>
                                                </a>
                                            </div>
                                        </div>

                                    [% server:end_if_admin_rightbar_additional %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:request_route_extended %]
                                                py-2 align-items-center gap-2" href="/admin/meeting">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="monitor" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_message_additional %]</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="menu-item">
                                <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:admin_rightbar_message_extended %]</h4>
                                <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                    [% server:if_in_array_users_json_decode_get_merged_permissions_get_admin_id_secondary %]
                                        <div class="menu-item">
                                            <button type="button" class="menu-link py-2 align-items-center gap-2" id="drawer_banneds_add_quick_button">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="slash" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:give_penalty %]</span>
                                            </button>
                                        </div>

                                    [% server:end_if_admin_rightbar_extended %]

                                    [% server:if_in_array_users_json_decode_get_merged_permissions_get_admin_id_alternate %]
                                        <div class="menu-item">
                                            <button type="button" class="menu-link py-2 align-items-center gap-2" id="drawer_credit_give_button">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="credit-card" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">
                                                    <span data-zonely-nav-text="cashName">[% server:value_get_settings %]</span>
                                                    [% text:send %]</span>
                                            </button>
                                        </div>

                                    [% server:end_if_admin_rightbar_fallback %]

                                    [% server:if_in_array_users_json_decode_get_merged_permissions_get_admin_id_additional %]
                                        <div class="menu-item">
                                            <button type="button" class="menu-link py-2 align-items-center gap-2" id="drawer_licenses_add_button">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="package" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:product_give %]</span>
                                            </button>
                                        </div>

                                    [% server:end_if_admin_rightbar_final %]
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show" id="zonely_aside_tab_1">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">

                        <div class="menu-item">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:store_secondary %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                [% server:if_in_array_histories_json_decode_get_merged_permissions_get_admin_i %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:request_route_fallback %]
                                            py-2 align-items-center gap-2" href="/admin/statistics">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="bar-chart-2" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:statistics_alternate %]</span>
                                        </a>
                                    </div>

                                [% server:end_if_admin_rightbar_detail %]

                                [% server:if_addons_smm_panel_0_1 %]

                                    [% server:if_in_array_products_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:request_route_final %]
                                                py-2 align-items-center gap-2" href="/admin/smm">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="truck" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_message_variant %]</span>
                                            </a>
                                        </div>

                                    [% server:end_if_admin_rightbar_summary %]

                                [% server:end_if_admin_rightbar_current %]

                                [% server:if_in_array_products_json_decode_get_merged_permissions_get_admin_id_primary %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:request_route_detail %]
                                            py-2 align-items-center gap-2" href="/admin/shop">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="shopping-cart" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:products %]</span>
                                        </a>
                                    </div>

                                [% server:end_if_admin_rightbar_next %]

                                [% server:if_in_array_products_json_decode_get_merged_permissions_get_admin_id_secondary %]
                                    <div class="menu-item">
                                        <button type="button" class="menu-link py-2 align-items-center gap-2" id="couponsButton">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="tag" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:product_coupons %]</span>
                                        </button>
                                    </div>
                                    <div class="menu-item">
                                        <button type="button" class="menu-link py-2 align-items-center gap-2" id="allProductsDiscount">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="copy" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:bulk_discount %]</span>
                                        </button>
                                    </div>

                                    [% server:if_addons_advertising_1 %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:request_route_summary %]
                                                py-2 align-items-center gap-2" href="/admin/advertising">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="flag" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_message_other %]</span>
                                            </a>
                                        </div>

                                    [% server:end_if_admin_rightbar_previous %]
                                [% server:additional_end_if_admin_rightbar %]

                                [% server:if_in_array_licenses_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:request_route_current %]
                                            py-2 align-items-center gap-2" href="/admin/licenses">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="hash" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:orders %]</span>
                                        </a>
                                    </div>
                                [% server:extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_histories_json_decode_get_merged_permissions_get_admin_i_primary %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:request_route_next %]
                                            py-2 align-items-center gap-2" href="/admin/histories">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="heart" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:payments %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_packets_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:request_route_previous %]
                                            py-2 align-items-center gap-2" href="/admin/packets">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="gift" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:packages %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_redemptions_json_decode_get_merged_permissions_get_admin %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/redemptions">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="shopping-bag" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_message_fallback %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_campaing_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/campaigns">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="send" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_tebex_store_status_1_addons_shopier_status_1 %]

                                    [% server:if_in_array_creditdisplay_json_decode_get_merged_permissions_get_adm %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/creditdisplay">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="credit-card" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:credit_tertiary %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_goals_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/goals">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="chevrons-up" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_variants_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/variants">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="settings" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:variants %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_smm_panel_0_0 %]

                                    [% server:if_addons_ingame_1 %]

                                        [% server:if_in_array_hosting_json_decode_get_merged_permissions_get_admin_id %]
                                            <div class="menu-item">
                                                <a class="menu-link
                                                    [% server:extended_extended_extended_extended_extended_additional_request_route %]
                                                    py-2 align-items-center gap-2" href="/admin/hosting">
                                                    <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="cloud" class="w-20px h-20px"></i></span>
                                                    <span class="menu-title">[% text:hosting %]</span>
                                                </a>
                                            </div>
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_gold_status_1 %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/gold">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="circle" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_ingame_1_primary %]

                                    [% server:if_in_array_servers_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/servers">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="server" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:servers %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_shopsettings_json_decode_get_merged_permissions_get_admi %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/shopsettings">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="settings" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:settings_alternate %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show" id="zonely_aside_tab_2">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">

                        <div class="menu-item">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:support_secondary %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                [% server:if_in_array_support_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/supports">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="life-buoy" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:support %]</span>
                                            <span id="unreadBadge" class="badge badge-success rounded-pill ml-auto">0</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_support_json_decode_get_merged_permissions_get_admin_id_primary %]
                                    <div class="menu-item ze-trigger-only-menu-item" hidden aria-hidden="true" style="display:none!important">
                                        <button type="button" class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" id="categoriesButton2">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="grid" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:support_categories %]</span>
                                        </button>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_support_json_decode_get_merged_permissions_get_admin_id_secondary %]
                                    <div class="menu-item">
                                        <button type="button" class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" id="quickAnswers">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="zap" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:quick_answers %]</span>
                                        </button>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_supportcenter_json_decode_get_merged_permissions_get_adm %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/help">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="layers" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:support_tertiary %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_supportcenter_json_decode_get_merged_permissions_get_adm_primary %]
                                    <div class="menu-item ze-trigger-only-menu-item" hidden aria-hidden="true" style="display:none!important">
                                        <button type="button" class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" id="categoriesButton21231">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="grid" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:support_categories_alternate %]</span>
                                        </button>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_reportsystem_1 %]

                                    [% server:if_in_array_reports_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-item">
                                            <a href="/admin/reports" class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="file-text" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:reports %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_player_bug_report_menu %]
                                    <div class="menu-item">
                                        <a class="menu-link py-2 align-items-center gap-2 [% server:player_bug_report_menu_active %]" href="/admin/oyuncu-hata-bildirimleri" data-no-spa>
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="flag" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">Oyuncu Hata Bildirimleri</span>
                                        </a>
                                    </div>
                                [% server:end_player_bug_report_menu %]

                                [% server:if_in_array_supportsettings_json_decode_get_merged_permissions_get_a %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/supportsettings">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="settings" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:settings_alternate %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                            </div>
                        </div>

                    </div>
                </div>
                <div class="tab-pane fade show" id="zonely_aside_tab_3">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">

                        <div class="menu-item here show">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:announcement_alternate %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                [% server:if_in_array_broadcasts_json_decode_get_merged_permissions_get_admin %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/broadcasts">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="message-square" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:announcements %]</span>
                                        </a>
                                    </div>
                                    <div class="menu-item ze-trigger-only-menu-item" hidden aria-hidden="true" style="display:none!important">
                                        <button type="button" class="menu-link py-2 align-items-center gap-2" id="broadcastButton">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="grid" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:announcement_categories %]</span>
                                        </button>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_suggestions_json_decode_get_merged_permissions_get_admin_primary %]
                                    <div class="menu-item ze-trigger-only-menu-item" hidden aria-hidden="true" style="display:none!important">
                                        <button type="button" class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" id="categoriesButton3">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="grid" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:suggestion_categories %]</span>
                                        </button>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_notifications_json_decode_get_merged_permissions_get_adm %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/notifications">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="mail" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:notifications %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                            </div>
                        </div>
                        <div class="menu-item here show">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:consultation %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                [% server:if_in_array_consultations_json_decode_get_merged_permissions_get_adm %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/consultation">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="list" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:consultation %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]


                                [% server:if_in_array_suggestions_json_decode_get_merged_permissions_get_admin %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/suggestions">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="message-square" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:recommendations %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_consultations_json_decode_get_merged_permissions_get_adm_secondary %]
                                    <div class="menu-item ze-trigger-only-menu-item" hidden aria-hidden="true" style="display:none!important">
                                        <button type="button" class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" id="categoriesButton4">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="grid" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:sections %]</span>
                                        </button>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                            </div>
                        </div>

                        <div class="menu-item here show">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:other %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                [% server:if_in_array_users_json_decode_get_merged_permissions_get_admin_id_extended %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/creatorcenter">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="edit-3" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:content_creators %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_specialpages_json_decode_get_merged_permissions_get_admi %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/specialpages">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="file-text" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:pages %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                            </div>
                        </div>

                        [% server:if_addons_smm_panel_0_0_primary %]

                            [% server:if_addons_ingame_1_secondary %]
                                <div class="menu-item here show">
                                    <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</h4>
                                    <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                        [% server:if_addons_ingame_0 %]

                                            [% server:if_in_array_introductions_json_decode_get_merged_permissions_get_adm %]
                                                <div class="menu-item">
                                                    <a class="menu-link
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                        py-2 align-items-center gap-2" href="/admin/introductions">
                                                        <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="award" class="w-20px h-20px"></i></span>
                                                        <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                                    </a>
                                                </div>
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                        [% server:if_in_array_reviews_json_decode_get_merged_permissions_get_admin_id %]
                                            <div class="menu-item">
                                                <a class="menu-link
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                    py-2 align-items-center gap-2" href="/admin/reviews">
                                                    <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="message-circle" class="w-20px h-20px"></i></span>
                                                    <span class="menu-title">[% text:customer_alternate %]</span>
                                                </a>
                                            </div>
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                        [% server:if_in_array_references_json_decode_get_merged_permissions_get_admin %]
                                            <div class="menu-item">
                                                <a class="menu-link
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                    py-2 align-items-center gap-2" href="/admin/references">
                                                    <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="thumbs-up" class="w-20px h-20px"></i></span>
                                                    <span class="menu-title">[% text:references %]</span>
                                                </a>
                                            </div>
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                    </div>
                                </div>
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                    </div>
                </div>
                <div class="tab-pane fade show" id="zonely_aside_tab_4">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">

                        <div class="menu-item">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:appeals %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                [% server:if_in_array_appeals_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/appeals">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="clipboard" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:application %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show" id="zonely_aside_tab_7">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">
                        <div class="menu-item">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">
                                [% server:if_rewardgames_permissions %]
                                <div class="menu-item" data-reward-addon-menu="spin_to_win" [% server:spintowin_menu_visibility %]><a class="menu-link py-2 align-items-center gap-2" href="/admin/spintowin"><span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="disc" class="w-20px h-20px"></i></span><span class="menu-title">[% _("Çevir Kazan") %]</span></a></div>
                                <div class="menu-item" data-reward-addon-menu="choose_to_win" [% server:choosetowin_menu_visibility %]><a class="menu-link py-2 align-items-center gap-2" href="/admin/choosetowin"><span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="layers" class="w-20px h-20px"></i></span><span class="menu-title">[% _("Seç Kazan") %]</span></a></div>
                                [% server:end_rewardgames_permissions %]


                                [% server:if_addons_ingame_1_alternate %]

                                    [% server:if_in_array_games_json_decode_get_merged_permissions_get_admin_id_primary %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/games">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="play" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>

                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_ingame_1_additional %]

                                    [% server:if_in_array_votes_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/votes">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="sliders" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/sliders">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="monitor" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:product_copy_message_other %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id_primary %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/popups">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="external-link" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_crates_1 %]

                                    [% server:if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id_secondary %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/crates">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="box" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:crates %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_scratch_1 %]

                                    [% server:if_in_array_sliders_json_decode_get_merged_permissions_get_admin_id_alternate %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/scratch">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="scissors" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:scratch_and_win %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_mysteryboxes_1 %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/mysteryboxes">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="package" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:mystery_boxes %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_hunt_1 %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/hunt">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="target" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_bettings_1 %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/bettings">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="archive" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:bets %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_dailychests_1 %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/dailychests">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="map" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_roadmaps_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/roadmaps">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="calendar" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_seasons_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/seasons">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="compass" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]



                                [% server:if_in_array_giveaways_json_decode_get_merged_permissions_get_admin_i %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/giveaway">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="gift" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:lottery_addon_menu %]

                                [% server:if_in_array_games_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/minigames">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="play" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_ingame_1_extended %]

                                    [% server:if_in_array_auctions_json_decode_get_merged_permissions_get_admin_id %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/auctions">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="shopping-bag" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                    [% server:if_in_array_auctions_json_decode_get_merged_permissions_get_admin_id_primary %]
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_status_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/status">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="activity" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                            </div>
                        </div>

                        [% server:if_addons_smm_panel_0_0_secondary %]

                            [% server:if_addons_ingame_1_fallback %]
                                <div class="menu-item here show">
                                    <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% _("Dijital Pazar") %]</h4>
                                    <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                        [% server:if_in_array_updates_json_decode_get_merged_permissions_get_admin_id %]
                                            <div class="menu-item">
                                                <a class="menu-link
                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                    py-2 align-items-center gap-2" href="/admin/updates">
                                                    <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="refresh-cw" class="w-20px h-20px"></i></span>
                                                    <span class="menu-title">[% text:updates %]</span>
                                                </a>
                                            </div>
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                    </div>
                                </div>

                                <div class="menu-item here show">
                                    <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% _("Hosting") %]</h4>
                                    <div class="menu-sub menu-fit menu-sub-accordion show pb-10">

                                        [% server:if_in_array_domains_json_decode_get_merged_permissions_get_admin_id %]
                                            <div class="menu-sub menu-fit menu-sub-accordion show">
                                                <div class="menu-item">
                                                    <a class="menu-link
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                        py-2 align-items-center gap-2" href="/admin/dns">
                                                        <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="globe" class="w-20px h-20px"></i></span>
                                                        <span class="menu-title">[% text:dns %]</span>
                                                    </a>
                                                </div>
                                            </div>
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                    </div>
                                </div>
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                    </div>
                </div>

                <div class="tab-pane fade show" id="zonely_aside_tab_6">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">
                        <div class="menu-item">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:settings_secondary %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">
                                

                                [% server:if_in_array_themesettings_json_decode_get_merged_permissions_get_adm %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_settings_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link py-2 align-items-center gap-2" href="/admin/theme-selector">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="layout" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:themes %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_themesettings_json_decode_get_merged_permissions_get_adm_primary %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/page-builder">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="edit-3" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:page_secondary %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_settings_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link py-2 align-items-center gap-2" href="/admin/settings">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="settings" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_settings_json_decode_get_merged_permissions_get_admin_id_primary %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/waf">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="shield" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_email_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/database">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="database" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:database %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_addons_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/cloudflare">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="cloud" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_addons_json_decode_get_merged_permissions_get_admin_id_primary %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/addons">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="plus-square" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_ai_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/ai-insights">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="cpu" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_pages_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/page">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="file-text" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_pays_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/payment">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="credit-card" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:payment_other %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_routefilters_json_decode_get_merged_permissions_get_admi_primary %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/tracker">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="help-circle" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_currencies_json_decode_get_merged_permissions_get_admin %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/currencies">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="dollar-sign" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:currency_alternate %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]


                                [% server:render_traffic_menu %]
                                [% server:if_in_array_logs_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/logs">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="file-text" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_settings_json_decode_get_merged_permissions_get_admin_id_secondary %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/schedules">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="calendar" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_upgrades_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/upgrade">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="upload-cloud" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_apikeys_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/apikeys">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="key" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:api_key_secondary %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_convert_json_decode_get_merged_permissions_get_admin_id %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/convert">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="shuffle" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_treas_settings %]
                                    <div class="menu-item">
                                        <a class="menu-link py-2 align-items-center gap-2" href="/admin/treas" data-menu-brand="treas">
                                            <span class="svg-icon svg-icon-17x"><img src="/Files/Assets/img/extras/treas.png" alt="" width="20" height="20" style="object-fit:contain;flex-shrink:0"></span>
                                            <span class="menu-title">[% _("Treas Hosting") %]</span>
                                        </a>
                                    </div>
                                [% server:end_treas_settings %]
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show" id="zonely_aside_tab_8">
                    <div class="menu menu-column menu-rounded menu-title-gray-700 menu-state-title-primary menu-state-icon-success menu-state-bullet-primary menu-arrow-gray-500 fw-bold fs-6" data-zonely-menu="true">

                        <div class="menu-item">
                            <h4 class="menu-content text-muted mb-0 fs-6 px-0 fw-bold">[% text:view_alternate %]</h4>
                            <div class="menu-sub menu-fit menu-sub-accordion show pb-10">


                                [% server:if_in_array_templates_json_decode_get_merged_permissions_get_admin_i %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/widgets">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="columns" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_primary %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/templates">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="file" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:templates %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_templatechanges_json_decode_get_merged_permissions_get_a %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/template-changes">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="git-commit" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:template_changes %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_secondary %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/outdated-templates">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="archive" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:templates_alternate %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                
                                [% server:if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_alternate %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/images">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="image" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:image_upload %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_addons_cursors_0_1 %]

                                    [% server:if_in_array_products_json_decode_get_merged_permissions_get_admin_id_alternate %]
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/cursors">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="mouse-pointer" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_templates_json_decode_get_merged_permissions_get_admin_i_additional %]
                                    <div class="menu-item">
                                        <a class="menu-link
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                            py-2 align-items-center gap-2" href="/admin/health-check">
                                            <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="activity" class="w-20px h-20px"></i></span>
                                            <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                        </a>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_languages_json_decode_get_merged_permissions_get_admin_i %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/languages">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="globe" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:languages %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]

                                [% server:if_in_array_routefilters_json_decode_get_merged_permissions_get_admi %]
                                    <div class="menu-sub menu-fit menu-sub-accordion show">
                                        <div class="menu-item">
                                            <a class="menu-link
                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_request_route %]
                                                py-2 align-items-center gap-2" href="/admin/route-filters">
                                                <span class="svg-icon svg-icon-muted svg-icon-17x"><i data-feather="filter" class="w-20px h-20px"></i></span>
                                                <span class="menu-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                                            </a>
                                        </div>
                                    </div>
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_rightbar %]
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="button" id="sq-rightbar-close" class="sq-rightbar-close" aria-label="[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]">
        <i data-feather="chevrons-left"></i>
    </button>
</div>

[% script "Scripts/Navigations/rightbar.php" bundle="runtime" %]
