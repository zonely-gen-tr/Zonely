[% server:prepare_znrequesturi_znrequestedwith_znisxmlhttprequest_znisdrawerfragment %]
[% script "Scripts/Global/scripts.php" bundle="settimeout"  %]
[% server:prepare_znrequestpath_znishomerequest %]

[% server:if_znishomerequest %]

[% server:end_znishomerequest %]

[% server:server_logic %]
[% script "Scripts/Global/scripts.php" bundle="header-account" %]



[% server:prepare_mvcfragmentvars_candidates_popup %]
[% server:prepare_hasimage_imagepath %]
<div id="popup-overlay" style="
    position:fixed; inset:0; background:rgba(0,0,0,0.55);
    display:flex; align-items:center; justify-content:center; z-index:9998;
    opacity:0; pointer-events:none; transition:opacity .2s ease;
    "></div>

<div id="popup-modal" role="dialog" aria-modal="true" style="
    position:fixed; inset:0; display:flex; align-items:center; justify-content:center;
    z-index:9999; opacity:0; pointer-events:none; transition:opacity .2s ease;
    ">
    <div class="popup-card" style="
        position:relative; max-width:90vw;

        [% server:if_hasimage %]
        max-height:90vh; padding:0; background:transparent; box-shadow:none;

        [% server:else_hasimage %]
        max-height:80vh; padding:24px; background:#fff; border-radius:16px; box-shadow:0 10px 40px rgba(0,0,0,.25);

        [% server:end_hasimage %]
        ">
        <button id="popup-close" aria-label="[% text:close %]" style="
            position:absolute; top:8px; right:8px; width:36px; height:36px;
            border:none; border-radius:50%; background:rgba(0,0,0,.7); color:#fff;
            font-size:20px; cursor:pointer; line-height:36px; text-align:center;

            [% server:if_not_hasimage %]
            background:#111;color:#fff;

            [% server:end_not_hasimage %]
            ">×</button>

        [% server:if_hasimage_primary %]
            <img id="popup-img" src="[% server:value_imagepath_source %]" alt="[% server:value_popup_name_alt_text %]"
                style="display:block; max-width:90vw; max-height:90vh; width:auto; height:auto; border-radius:20px; cursor:default;">

        [% server:else_hasimage_primary %]
            <div style="text-align:center; max-width:min(680px, 80vw); font-family:'Times New Roman', serif;">

                [% server:if_not_empty_popup_name %]
                    <h2 style="margin:0 0 12px; font-weight:700; font-size:24px; line-height:1.25;">[% server:value_popup_name %]</h2>

                [% server:end_not_empty_popup_name %]

                [% server:if_not_empty_popup_content %]
                    <div style="font-weight:400; font-size:16px; line-height:1.6; color:#333;">
                        [% server:value_popup_content %] </div>

                [% server:end_not_empty_popup_content %]
            </div>

        [% server:end_hasimage_primary %]
    </div>
</div>

[% script "Scripts/Global/scripts.php" bundle="modal" config="navigations_scripts_modal"  %]

[% server:end_prepare_hasimage_imagepath %]

[% server:if_not_empty_addons_pwa_addons_pwa_equal %]
    <div id="pwa-install-wrap" aria-live="polite">
        <div id="pwa-install" class="card-body">
            <div class="desc">[% text:install_this_site_as_an_app_question %]</div>
            <div class="d-flex justify-content-between">
                <button id="pwa-install-btn" class="btn btn-light-info btn-sm">[% text:install_app %]</button>
                <button id="pwa-dismiss-btn" class="btn btn-light btn-sm" aria-label="[% text:close %]">[% text:close %]</button>
            </div>
        </div>
    </div>
    <div id="pwa-install-backdrop"></div>

    [% script "Scripts/Global/scripts.php" bundle="setcookie"  %]

[% server:end_not_empty_addons_pwa_addons_pwa_equal %]


[% server:if_znishomerequest %]
<script>
if (window.ZonelyUIRuntime && typeof window.ZonelyUIRuntime.installJQuery === 'function') {
    window.ZonelyUIRuntime.installJQuery(window.jQuery);
}
</script>
[% server:end_znishomerequest %]

[% script "Scripts/Global/scripts.php" bundle="modal-primary"  %]

[% script "Scripts/Global/scripts.php" bundle="help-search" config="navigations_scripts_help_search"  %]

[% script "Scripts/Global/scripts.php" bundle="bukkitkayitlari"  %]

<link rel="stylesheet" href="/Files/Assets/runtime/zonely-cookie-consent.css?v=4">
<script defer src="/Files/Assets/runtime/zonely-cookie-consent.js?v=5" [% server:privacy_attributes %] data-analytics="[% server:if_getsettings_analyticscheck_equal %][% server:value_getsettings_analyticsoptions_source %][% server:end_getsettings_analyticscheck_equal %]"></script>

[% script "Scripts/Global/scripts.php" bundle="modal-secondary" config="navigations_scripts_modal_secondary" attrs="type=\"text/javascript\""  %]

[% server:prepare_mvcfragmentvars %]

[% server:if_has_session_login %]

    [% script "Scripts/Global/scripts.php" bundle="ready"  %]

[% server:end_has_session_login %]

[% script "Scripts/Global/scripts.php" bundle="addeventlistener"  %]

[% script "Scripts/Global/scripts.php" bundle="page-runtime"  %]

[% server:if_not_znishomerequest %]
[% script "Scripts/Global/scripts.php" bundle="modal-alternate"  %]
[% server:end_not_znishomerequest %]

[% script "Scripts/Global/scripts.php" bundle="prepareimgs"  %]

[% server:if_has_adminstatus %]

    [% script "Scripts/Global/scripts.php" bundle="setcookie-primary"  %]
    <form id="creditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_credit_give" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_credit_give_button" data-zonely-drawer-close="#drawer_credit_give_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% server:value_getsettings_cashname %][% text:send_alternate %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <div class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_credit_give_close">
                            <span class="svg-icon svg-icon-2">

                                [% icon "send_alternate" %]
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">[% text:user %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-select form-select-transparent"
                                data-zonely-select2="true"
                                name="user">
                                <option></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputPrice" class="col-sm-2 col-form-label">[% text:amount_to_send %]:</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="number" id="inputPrice" class="form-control" name="price" placeholder="[% text:amount_sent_to_user %] [% server:value_getsettings_cashname_placeholder %] [% text:enter_amount_lowercase %]">

                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectAPIID" class="col-sm-2 col-form-label">[% text:payment_gateway %]:</label>
                        <div class="col-sm-10">
                            <select id="selectAPIID" class="form-control" name="api" data-toggle="select" data-minimum-results-for-search="-1">

                                [% server:prepare_mvcfragmentvars_primary %]

                                [% server:if_paymentsettings_rowcount %]

                                    [% server:loop_paymentsettings_as_getpaymentsettings %]
                                        <option value="[% server:value_getpaymentsettings_slug_field_value %]">[% server:value_getpaymentsettings_name %]</option>

                                    [% server:end_paymentsettings_as_getpaymentsettings %]

                                [% server:end_paymentsettings_rowcount %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectType" class="col-sm-2 col-form-label">[% text:payment_method %]:</label>
                        <div class="col-sm-10">
                            <select id="selectType" class="form-control" name="type" data-toggle="select" data-minimum-results-for-search="-1">
                                <option value="2">[% text:credit_card %]</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</a>

                    [% server:prepare_mvcfragmentvars_tertiary %]
                    <button type="submit" class="btn btn-light-primary">[% text:send %]</button>
                </div>
            </div>
        </div>
    </form>

    <form id="bannedsForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_banneds_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_banneds_add_button" data-zonely-drawer-close="#drawer_banneds_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:give_penalty %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <div class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_banneds_add_close">
                            <span class="svg-icon svg-icon-2">

                                [% icon "send_alternate" %]
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">[% text:user_label %] <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-select form-select-transparent"
                                data-zonely-select2="true"
                                name="user">
                                <option></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaDetails" class="col-sm-2 col-form-label">[% text:block_content_label %]</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" data-toggle="textEditor" name="bannedReason" placeholder="[% text:enter_block_details_color_codes_supported %]"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputmethod" class="col-sm-2 col-form-label">[% text:method_label %]</label>
                        <div class="col-sm-10">
                            <div class="btn-group  d-flex row gap-4" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">
                                <div class="col-6 d-flex row gap-4 align-items-center">
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark active" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" checked="checked" value="1" />
                                        [% text:normal_ban %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="2" />
                                        [% text:ip_ban %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="3" />
                                        [% text:hwid_ban %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="4" />
                                        [% text:normal_mute %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="5" />
                                        [% text:ip_mute %]</label>
                                </div>
                                <div class="col-6 d-flex row gap-4 align-items-center">
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="6" />
                                        [% text:hwid_mute %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="7" />
                                        [% text:normal_alert %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="8" />
                                        [% text:ip_alert %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="9" />
                                        [% text:hwid_alert %]</label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="10" />
                                        [% text:kick %]
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration_label %]</label>
                        <div class="col-sm-10">
                            <select id="selectDurationStatus" class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1">
                                <option value="0">[% text:permanent %]</option>
                                <option value="1">[% text:limited %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="durationBlock" class="form-group row mb-6" style="display: none;">
                        <div class="col-sm-10 offset-sm-2">
                            <div class="input-group input-group-merge">
                                <input type="text" id="inputDuration" class="form-control" name="duration" placeholder="[% text:example_ten_minutes %]">
                                <div class="input-group-text">
                                    <span class="fa fa-clock"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</a>

                    [% server:prepare_mvcfragmentvars_alternate %]
                    <button type="submit" class="btn btn-light-primary">[% text:block_user %]</button>
                </div>
            </div>
        </div>
    </form>

    <form id="licensesForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_licenses_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_licenses_add_button" data-zonely-drawer-close="#drawer_licenses_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:product_give %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <div class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_licenses_add_close">
                            <span class="svg-icon svg-icon-2">

                                [% icon "send_alternate" %]
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">[% text:user_label %] <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-select form-select-transparent"
                                data-zonely-select2="true"
                                name="user">
                                <option></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectproductid" class="col-sm-2 col-form-label">[% text:product_label %]</label>
                        <div class="col-sm-10">

                            <select name="product_id"
                                class="form-select form-select-solid product-select" data-placeholder="[% text:make_a_selection %]">
                                <option></option>

                                [% server:prepare_mvcfragmentvars_detail %]
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</a>

                    [% server:prepare_mvcfragmentvars_item %]
                    <button type="submit" class="btn btn-light-primary">[% text:give %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Global/scripts.php" bundle="btn"  %]

[% server:end_prepare_mvcfragmentvars_detail %]

[% script "Scripts/Global/scripts.php" bundle="formatprice"  %]

[% script "Scripts/Global/scripts.php" bundle="spa-navigation" config="navigations_scripts_spa_navigation"  %]

<div id="mobileMenuPanel" class="card position-fixed top-0 end-0 bg-white shadow-lg p-5 w-100 h-100 d-lg-none overflow-auto" aria-hidden="true" style="display:none;z-index:9999999;transform: translateX(100%); transition: all 0.4s ease;">
    <button id="mobileMenuClose" class="btn btn-sm btn-icon btn-light-danger position-absolute top-0 end-0 m-4">
        <i class="fas fa-times"></i>
    </button>
    <div class="d-flex flex-column gap-5 fw-bolder">

        [% server:prepare_parents_children_childmap_badgecolors %]
        <button class="btn btn-light-dark  d-lg-none" id="zonely_aside_toggler">
            [% text:menus %]
        </button>

        [% server:loop_parents_as_parent %]

            [% server:prepare_hasdropdown_active %]

            [% server:if_hasdropdown %]
                <div class="mb-3">
                    <div class="fw-bold fs-5 mb-2">[% server:value_parent_title %]</div>
                    <div class="border rounded p-3">

                        [% server:loop_parent_id_as_child %]

                            [% server:prepare_colorclass_icon %]
                            <div class="mb-3">

                                [% server:if_child_menu_type_equal_modal %]
                                    <a data-bs-toggle="modal" data-bs-target="#zonely_modal_[% server:value_child_id_target %]" class="d-flex align-items-center gap-3 text-dark text-hover-primary fw-semibold">

                                    [% server:else_child_menu_type_equal_modal %]
                                        <a href="[% server:value_child_link_url %]" target="[% server:value_child_target %]" class="d-flex align-items-center gap-3 text-dark text-hover-primary fw-semibold">

                                        [% server:end_child_menu_type_equal_modal %]
                                        <span class="d-flex justify-content-center align-items-center [% server:value_colorclass_css_class %] rounded w-40px h-40px">
                                            [% server:value_icon %] </span>
                                        <span>
                                            [% server:value_child_title %]<br>

                                            [% server:if_not_empty_child_description %]
                                                <small class="text-muted d-block">[% server:value_child_description %]</small>

                                            [% server:end_not_empty_child_description %]
                                        </span>
                                    </a>
                                </div>

                            [% server:end_parent_id_as_child %]
                        </div>
                    </div>

                [% server:else_hasdropdown %]
                    <a href="[% server:value_parent_link_url %]" class="d-flex align-items-center gap-3 text-dark text-hover-primary fw-bold mb-4 [% server:value_active_css_class %]">

                        [% server:if_not_empty_parent_icon %]
                            <i class="[% server:value_parent_icon_css_class %] fs-5"></i>

                        [% server:end_not_empty_parent_icon %]
                        <span>[% server:value_parent_title_primary %]</span>
                    </a>

                [% server:end_hasdropdown %]

            [% server:end_parents_as_parent %]
        </div>
    </div>

    [% server:prepare_discountproducts %]

    [% script "Scripts/Global/scripts.php" bundle="quick-profile" %]
    [% script "Scripts/Global/scripts.php" bundle="user-menu" config="navigations_scripts_user_menu"  %]

    [% server:if_addons_ingame_equal %]

        [% server:if_addons_statusbarh %]
            <div class="position-fixed bottom-0 end-0 m-4 z-3" style="opacity:0.8;">
                <div class="position-relative">
                    <div id="serverStatusDot"
                        class="rounded-circle"
                        style="width: 16px; height: 16px; background-color: #28a745; cursor: pointer;"
                        onmouseenter="showStatusPanel()" onmouseleave="hideStatusPanel()">
                    </div>

                    <div id="serverStatusPanel"
                        class="position-absolute bottom-100 end-0 mb-2 p-2 bg-dark text-white rounded shadow-sm small"
                        style="min-width: 160px; display: none; white-space: nowrap;">
                        <span id="mcStatusText">[% text:loading %]</span>
                    </div>
                </div>
            </div>

            [% script "Scripts/Global/scripts.php" bundle="getjson" config="navigations_scripts_getjson"  %]

        [% server:end_addons_statusbarh %]

    [% server:end_addons_ingame_equal %]

    [% server:if_addons_ingame_equal_primary %]

        [% script "Scripts/Global/scripts.php" bundle="clipboard" config="navigations_scripts_clipboard"  %]

    [% server:end_addons_ingame_equal_primary %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="safetextureurl" config="navigations_scripts_safetextureurl"  %]
    [% server:end_not_znishomerequest %]

    [% script "Scripts/Global/scripts.php" bundle="zonelyrefreshinjecteddrawer" config="navigations_scripts_zonelyrefreshinjecteddrawer"  %]

    [% script "Scripts/Global/scripts.php" bundle="ready-primary"  %]

    [% script "Scripts/Global/scripts.php" bundle="particlestarget"  %]

    [% server:if_addons_contentblock_equal %]

    [% server:end_addons_contentblock_equal %]

    [% script "Scripts/Global/scripts.php" bundle="ready-secondary"  %]

    [% script "Scripts/Global/scripts.php" bundle="toast-audio" config="navigations_scripts_toast_audio"  %]

    [% script "Scripts/Global/scripts.php" bundle="theme-runtime-primary" config="navigations_scripts_theme_runtime_primary"  %]


    [% script "Scripts/Global/scripts.php" bundle="filters"  %]

    [% server:if_themesarray_themelogo_equal %]

        [% script "Scripts/Global/scripts.php" bundle="filters-primary"  %]

    [% server:end_themesarray_themelogo_equal %]

    [% script "Scripts/Global/spa-core.php" bundle="spa-core" config="navigations_scripts_login_form" attrs="type=\"application/zonely-spa-core\" data-zonely-embedded-spa-core=\"1\"" %]

    [% script "Scripts/Global/scripts.php" bundle="spa-navigation-primary"  %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="login-form" config="navigations_scripts_login_form"  %]
    [% server:end_not_znishomerequest %]

    [% server:if_not_has_adminstatus %]

        [% server:if_addons_visitorsupport_equal %]

            <div id="support-hint">
                <div>[% text:live_support_is_here_alert %] 👋</div>
                <button type="button" class="zone-hint-close" id="support-hint-close" aria-label="[% text:close_chat %]">

                    [% icon "close_chat" %]
                </button>
            </div>

            <button type="button" id="support-btn" class="support-btn" data-bs-toggle="tooltip" data-bs-placement="right" title="[% text:open_live_support %]" aria-label="[% text:open_live_support %]">
                <span id="icon" aria-hidden="true"><i data-feather="message-circle"></i></span>
            </button>

            <form id="supportsAddForm" action="" method="post" enctype="multipart/form-data" class="zone-hidden">
                <div id="support-menu">
                    <div class="zone-card-header zone-flex zone-align-center">
                        <h3 class="zone-card-title">
                            <img alt="[% text:logo %]"
                                src="/Files/Assets/img/logo/[% server:value_getsettings_logo_source %].[% server:value_getsettings_logotype_source %]"
                                class="zone-logo">
                        </h3>

                        <div id="supportAgentsStack"></div>

                        <button type="button" id="expand-btn" class="zone-header-expand"
                            aria-label="[% text:toggle_window_size %]"
                            data-bs-toggle="tooltip" data-bs-placement="bottom"
                            title="[% text:toggle_window_size %]">

                            [% icon "toggle_window_size" %]
                        </button>

                        <button type="button" id="close-btn" class="zone-header-close"
                            aria-label="[% text:close_chat %]"
                            data-bs-toggle="tooltip" data-bs-placement="bottom"
                            title="[% text:close_chat %]">

                            [% icon "close_chat" %]
                        </button>
                    </div>

                    <div class="zone-card-body" id="zonely_drawer_chat_messenger_body">
                        <div class="zone-flex zone-justify-start zone-mb-15 zone-msg-appear" data-message-id="1">
                            <div class="zone-flex zone-flex-col zone-align-start">
                                <div class="zone-flex zone-align-center zone-mb-8">
                                    <div class="zone-symbol-35 zone-align-middle zone-me-3">
                                        <img src="/Files/Assets/img/favicon/[% server:value_getsettings_favicon_source %].[% server:value_getsettings_favicontype_source %]" class="zone-symbol-label zone-lozad">
                                    </div>
                                    <div class="zone-flex zone-align-center">
                                        <span class="zone-font-bold zone-ms-8">[% server:value_getsettings_team %]</span>
                                        <p class="zone-text-muted zone-fs-7 zone-ms-4 zone-time">
                                            [% server:result_converttime %] </p>
                                    </div>
                                </div>
                                <div class="zone-msg-bubble zone-mw-400 zone-text-start">
                                    <p>[% text:hello_how_can_i_help_question %]</p>
                                </div>
                            </div>
                        </div>

                        <div id="firstMessageContainer"></div>
                        <div id="messagesContainer"></div>
                    </div>

                    <div class="zone-card-footer">
                        <button type="button" id="zone-scroll-bottom-btn" class="zone-scroll-bottom-btn"
                            aria-label="[% text:go_to_latest_message %]">

                            [% icon "go_to_latest_message" %]
                        </button>

                        [% server:prepare_mvcfragmentvars_state %]
                        <div class="zone-px-4" id="alertContainer"></div>
                        <div id="typingBarPreSales" class="typing-wrap"></div>
                        <div class="zone-pt-3 zone-pb-3 zone-px-4">
                            <textarea id="textareaMessageSupport" name="message"
                                placeholder="[% text:enter_your_message %]"></textarea>
                        </div>
                    </div>
                </div>
            </form>

            [% script "Scripts/Global/scripts.php" bundle="filters-secondary" config="navigations_scripts_filters_secondary"  %]

        [% server:end_addons_visitorsupport_equal %]

    [% server:end_not_has_adminstatus %]

    [% script "Scripts/Global/scripts.php" bundle="modal-detail"  %]

    [% script "Scripts/Global/scripts.php" bundle="select-fields"  %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="filters-alternate" attrs="data-zonely-dependency-mode=\"soft\"" %]
    [% server:end_not_znishomerequest %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="icons-primary"  %]
    [% server:end_not_znishomerequest %]

    [% script "Scripts/Global/scripts.php" bundle="icons-secondary" config="navigations_scripts_icons_secondary"  %]

    [% script "Scripts/Global/scripts.php" bundle="spa-navigation-secondary" config="navigations_scripts_spa_navigation_secondary"  %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="filters-detail"  %]
    [% server:end_not_znishomerequest %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="direct-checkout" config="navigations_scripts_direct_checkout"  %]
    [% server:end_not_znishomerequest %]
    [% server:if_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="direct-checkout" config="navigations_scripts_direct_checkout" attrs="type=\"application/zonely-shop-runtime\" data-zonely-lazy-shop-runtime=\"1\"" %]
    [% server:end_znishomerequest %]

    [% script "Scripts/Global/scripts.php" bundle="announcement-pagination" attrs="id=\"zonely-v37-orvix-runtime\""  %]


    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="icons-alternate" attrs="id=\"zonely-feather-db-icon-runtime\""  %]
    [% server:end_not_znishomerequest %]

    [% script "Scripts/Global/scripts.php" bundle="modal-item"  %]

    [% script "Scripts/Global/scripts.php" bundle="icons-detail"  %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="icons-item" config="navigations_scripts_icons_item"  %]
    [% server:end_not_znishomerequest %]

    [% server:if_not_znishomerequest %]
    [% script "Scripts/Global/scripts.php" bundle="data-table" attrs="id=\"zonely-custom-datatables-script\""  %]

    [% script "Scripts/Global/scripts.php" bundle="data-table-primary" attrs="id=\"zonely-datatable-spa-runtime\""  %]
    [% server:end_not_znishomerequest %]


