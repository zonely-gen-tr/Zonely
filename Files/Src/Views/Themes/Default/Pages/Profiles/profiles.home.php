<div class="developer-page developer-page--account developer-page--home" data-developer-view="profiles.home">
[% server:render_profile_layout %]
[% server:prepare_mvcfragmentvars %]
<div class="gp-container">

    <div class="container-xxl">

        [% server:prepare_uid_avatardisplay_avatarframeurl_profileemail_profilecreatedat_profilelastlogin %]
        <section class="card mb-3">
            <header class="card-body d-flex flex-wrap align-items-center gap-3">
                <div class="avatar-stack developer-public-avatar">
                    <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_data_src %]" alt="[% text:avatar %]">
                    [% server:if_not_empty_avatarframeurl %]
                        <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_data_src %]" alt="">
                    [% server:end_not_empty_avatarframeurl %]
                </div>
                <div class="text-break">
                    <h1 class="h4 mb-1">[% server:value_uid %]</h1>
                    <div class="d-flex flex-wrap gap-2">[% server:value_uid_primary %]</div>
                </div>
            </header>
            <dl class="list-group list-group-flush mb-0">
                <div class="list-group-item d-flex flex-wrap justify-content-between gap-2">
                    <dt>[% server:value_getsettings_cashname %]</dt><dd class="mb-0" data-developer-credit-balance="[% value getAccount.credit %]">[% server:value_getaccount_credit %]</dd>
                </div>
                <div class="list-group-item d-flex flex-wrap justify-content-between gap-2">
                    <dt>[% text:email_alternate %]</dt><dd class="text-break mb-0">[% server:value_profileemail %]</dd>
                </div>
                <div class="list-group-item d-flex flex-wrap justify-content-between gap-2">
                    <dt>[% text:registration_date %]</dt><dd class="mb-0">[% server:value_profilecreatedat %]</dd>
                </div>
                <div class="list-group-item d-flex flex-wrap justify-content-between gap-2">
                    <dt>[% text:last_login %]</dt><dd class="mb-0">[% server:value_profilelastlogin %]</dd>
                </div>
            </dl>
        </section>

[% server:prepare_mvcfragmentvars_primary %]
    </div>
</div>
<div class="content fs-6 d-flex flex-column-fluid">

    [% server:prepare_mvcfragmentvars_tertiary %]

    [% server:if_getbuyerpermission_rowcount %]
        <div class="container-xxl">

        [% server:else_getbuyerpermission_rowcount %]
            <div class="container-xxl">

            [% server:end_getbuyerpermission_rowcount %]
            <div class="row gx-0">
                <div class="col-12">

                    [% server:if_get_action_equal_notifications %]
                        <div class="py-0">
                            <div class="card">
                                <div class="card-header developer-section-header">
                                    <h3 class="card-title">[% text:latest_notifications %]</h3>
                                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                        <div class="d-flex align-items-center position-relative my-1 gap-3">
                                            <div>
                                                <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                                    [% icon "search" %]
                                                </span>
                                                <input type="text" id="latest_notifications_search" data-developer-search-field class="form-control form-control-solid ps-4"
                                                    placeholder="[% text:search %]" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body py-2 profile-table-scroll">
                        <div class="table-responsive"><table class="table table-hover align-middle datatable" id="latest_notifications" data-datatable="true">
                                        <thead>
                                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                <th>[% text:image %]</th>
                                                <th class="min-w-50px">[% text:publish %][% text:side_lowercase %]</th>
                                                <th>[% text:notification_text %]</th>
                                                <th>[% text:publish_date %]</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fw-bold text-gray-600 align-middle">
                                        </tbody>
                                    </table></div>
                                </div>
                            </div>

                            [% script "Scripts/Profiles/profiles.home.php" bundle="data-table" config="pages_profiles_profiles_home_data_table"  %]
                        </div>

                    [% server:elseif_get_action_equal_conversations %]
                        <div class="py-0 mb-4">
                            <div class="card">
                                <div class="card-header developer-section-header">
                                    <h3 class="card-title">[% text:latest_conversations %]</h3>
                                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                        <div class="d-flex align-items-center position-relative my-1 gap-3">
                                            <div>
                                                <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                                    [% icon "search" %]
                                                </span>
                                                <input type="text" id="latest_conversations_search" data-developer-search-field class="form-control form-control-solid ps-4"
                                                    placeholder="[% text:search %]" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body py-2 profile-table-scroll">
                        <div class="table-responsive"><table class="table table-hover align-middle datatable" id="latest_conversations" data-datatable="true">
                                        <thead>
                                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                <th>[% text:image %]</th>
                                                <th>[% text:conversation_text %]</th>
                                                <th>[% text:publish_date %]</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fw-bold text-gray-600 align-middle">
                                        </tbody>
                                    </table></div>
                                </div>
                            </div>

                            [% script "Scripts/Profiles/profiles.home.php" bundle="data-table-primary" config="pages_profiles_profiles_home_data_table_primary"  %]
                        </div>

                    [% server:else_get_action_equal_notifications %]
                        <div class="row g-0 mt-3">
                            <div class="col-12">
                                <div class="gp-records">
                                    <div class="gp-record-tabs nav nav-tabs" role="tablist" aria-label="[% text:account_records %]">
[% server:community_own_profile_tab %]
                                        <button type="button" class="gp-record-tab active" data-profile-tab="payments">[% text:payments %]</button>
                                        <button type="button" class="gp-record-tab" data-profile-tab="supports">[% text:support_requests %]</button>
                                        <button type="button" class="gp-record-tab" data-profile-tab="orders">[% text:orders %]</button>
                                        <button type="button" class="gp-record-tab" data-profile-tab="credits">[% text:credit_transactions %]</button>
                                        <button type="button" class="gp-record-tab" data-profile-tab="appeals">[% text:applications %]</button>
                                        <button type="button" class="gp-record-tab" data-profile-tab="sessions">[% text:login_history %]</button>
                                    </div>

                                    <div class="gp-record-panels card card-body">
                                        [% server:community_own_profile_panel %]
<div class="gp-record-panel active" data-profile-panel="payments">
                                            <div class="gp-record-table-wrap table-responsive">
                            <div class="table-responsive"><table class="table align-middle mb-0 datatable" id="gp_profile_payments" data-datatable="true">
                                                    <thead>
                                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                            <th>[% server:value_getsettings_cashname_primary %]</th>
                                                            <th>[% text:payment_status %]</th>
                                                            <th>[% text:date %]</th>
                                                            <th class="text-end">[% text:action %]</th>
                                                        </tr>
                                                    </thead>
                                                </table></div>
                                            </div>
                                        </div>

                                        <div class="gp-record-panel" data-profile-panel="supports">
                                            <div class="gp-record-table-wrap table-responsive">
                            <div class="table-responsive"><table class="table align-middle mb-0 datatable" id="gp_profile_supports" data-datatable="true">
                                                    <thead>
                                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                            <th>[% text:title %]</th>
                                                            <th>[% text:category %]</th>
                                                            <th>[% text:status %]</th>
                                                            <th>[% text:date %]</th>
                                                            <th class="text-end">[% text:action %]</th>
                                                        </tr>
                                                    </thead>
                                                </table></div>
                                            </div>
                                        </div>

                                        <div class="gp-record-panel" data-profile-panel="orders">
                                            <div class="gp-record-table-wrap table-responsive">
                            <div class="table-responsive"><table class="table align-middle mb-0 datatable" id="gp_profile_orders" data-datatable="true">
                                                    <thead>
                                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                            <th>[% text:id_uppercase %]</th>
                                                            <th>[% text:product %]</th>
                                                            <th>[% text:total_alternate %]</th>
                                                            <th>[% text:status %]</th>
                                                            <th>[% text:date %]</th>
                                                            <th class="text-end">[% text:action %]</th>
                                                        </tr>
                                                    </thead>
                                                </table></div>
                                            </div>
                                        </div>

                                        <div class="gp-record-panel" data-profile-panel="credits">
                                            <div class="gp-record-table-wrap table-responsive">
                            <div class="table-responsive"><table class="table align-middle mb-0 datatable" id="gp_profile_credits" data-datatable="true">
                                                    <thead>
                                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                            <th>[% text:type %]</th>
                                                            <th>[% text:amount %]</th>
                                                            <th>[% text:method %]</th>
                                                            <th>[% text:status %]</th>
                                                            <th>[% text:date %]</th>
                                                        </tr>
                                                    </thead>
                                                </table></div>
                                            </div>
                                        </div>

                                        <div class="gp-record-panel" data-profile-panel="appeals">
                                            <div class="gp-record-table-wrap table-responsive">
                            <div class="table-responsive"><table class="table align-middle mb-0 datatable" id="gp_profile_appeals" data-datatable="true">
                                                    <thead>
                                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                            <th>[% text:title %]</th>
                                                            <th>[% text:status %]</th>
                                                            <th>[% text:reason %]</th>
                                                            <th>[% text:date %]</th>
                                                        </tr>
                                                    </thead>
                                                </table></div>
                                            </div>
                                        </div>

                                        <div class="gp-record-panel" data-profile-panel="sessions">
                                            <div class="gp-record-table-wrap table-responsive">
                            <div class="table-responsive"><table class="table align-middle mb-0 datatable" id="gp_profile_sessions" data-datatable="true">
                                                    <thead>
                                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                            <th>[% text:ip_uppercase %]</th>
                                                            <th>[% text:browser_os %]</th>
                                                            <th>[% text:login %]</th>
                                                            <th>[% text:end %]</th>
                                                        </tr>
                                                    </thead>
                                                </table></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="profile-support-update-container"></div>
                                <div id="profile-view-drawer-container"></div>


                                [% script "Scripts/Profiles/profiles.home.php" bundle="data-table-secondary" config="pages_profiles_profiles_home_data_table_secondary"  %]
                            </div>
                        </div>

                    [% server:end_get_action_equal_notifications %]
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
