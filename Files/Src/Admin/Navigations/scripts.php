[% server:prepare_rows %]

[% server:if_popup_has_image_empty_popup_image_empty_popup_image_type_image_pa %]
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

    [% server:if_has_image %]
            max-height:90vh; padding:0; background:transparent; box-shadow:none;

    [% server:else_admin_scripts %]
            max-height:80vh; padding:24px; background:#fff; border-radius:16px; box-shadow:0 10px 40px rgba(0,0,0,.25);

    [% server:end_if_admin_scripts %]
        ">
        <button id="popup-close" aria-label="[% _("Kapat") %]" style="
            position:absolute; top:8px; right:8px; width:36px; height:36px;
            border:none; border-radius:50%; background:rgba(0,0,0,.7); color:#fff;
            font-size:20px; cursor:pointer; line-height:36px; text-align:center;

        [% server:if_has_image_primary %]
                background:#111;color:#fff;

        [% server:end_if_admin_scripts_primary %]
            ">×</button>

        [% server:if_has_image_secondary %]
            <img id="popup-img" src="
                [% server:value_image_path %]
                " alt="
                [% server:value_popup %]
                "
                style="display:block; max-width:90vw; max-height:90vh; width:auto; height:auto; border-radius:20px; cursor:default;">

        [% server:else_admin_scripts_primary %]
            <div style="text-align:center; max-width:min(680px, 80vw); font-family:'Times New Roman', serif;">

                [% server:if_empty_popup_name %]
                    <h2 style="margin:0 0 12px; font-weight:700; font-size:24px; line-height:1.25;">
                        [% server:value_popup_primary %]
                    </h2>

                [% server:end_if_admin_scripts_secondary %]

                [% server:if_empty_popup_content %]
                    <div style="font-weight:400; font-size:16px; line-height:1.6; color:#333;">
                        [% server:value_popup_secondary %]
                    </div>

                [% server:end_if_admin_scripts_alternate %]
            </div>

        [% server:end_if_admin_scripts_additional %]
    </div>
</div>

[% script "Scripts/Navigations/scripts.php" bundle="drawer_runtime" %]

[% server:end_if_admin_scripts_extended %]
<div id="quickanswers-container"></div>
<div id="categories-container"></div>
<div id="product-discounts-container"></div>
<div id="auctions-container"></div>
<div id="consultation-container"></div>
<div id="appeals-object-container"></div>
<div id="support-notification-container"></div>
<div id="zonely_scrolltop" class="scrolltop" data-zonely-scrolltop="true" role="button" tabindex="0" aria-label="[% _("Yukarı çık") %]" title="[% _("Yukarı çık") %]">
    <span class="svg-icon">

        [% icon "admin_scripts_icon" %]
    </span>
</div>

[% script "Scripts/Navigations/scripts.php" bundle="drawer_runtime_primary" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize" %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_primary" %]


[% script "Scripts/Navigations/scripts.php" bundle="drawer_runtime_secondary" %]

[% server:prepare_document_online_users %]

[% server:if_isset_session_login %]

    [% script "Scripts/Navigations/scripts.php" bundle="runtime_alternate" %]

[% server:end_if_admin_scripts_detail %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_additional" %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_extended" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_primary" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_secondary" %]

[% server:if_isset_admin_status %]

    [% script "Scripts/Navigations/scripts.php" bundle="initialize_alternate" %]

    <form id="creditForm" action="
        [% server:controller_url_credits_credits_give_controller %]
        " data-ajax-url="
        [% server:controller_url_credits_credits_give_controller_primary %]
        " method="post" enctype="multipart/form-data">
        <div id="drawer_credit_give" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_credit_give_button" data-zonely-drawer-close="#drawer_credit_give_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '700px'}">
            <div class="card rounded-0 w-100">

                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">
                                [% server:value_get_settings_primary %]
                                [% text:send_alternate %]
                            </a>
                        </div>
                    </div>

                    <div class="card-toolbar">
                        <div class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_credit_give_close">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y">

                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">
                            [% text:user %]: <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-10">
                            <select class="form-select form-select-transparent"
                                data-zonely-select2="true"
                                name="user">
                                <option></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="inputPrice" class="col-sm-2 col-form-label">
                            [% text:admin_scripts_message_secondary %]: <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input
                                    type="number"
                                    id="inputPrice"
                                    class="form-control"
                                    name="price"
                                    min="0"
                                    step="0.01"
                                    placeholder="[% text:destination_secondary %]
                                    [% server:value_get_settings_secondary %]
                                    [% text:enter_amount_lowercase %]">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="inputEarnings" class="col-sm-2 col-form-label">
                            [% text:earnings %]:
                        </label>
                        <div class="col-sm-10">
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    value="1"
                                    id="inputEarnings"
                                    name="earnings">
                                <label class="form-check-label" for="inputEarnings">
                                    [% text:as %]
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="creditSelectAPIID" class="col-sm-2 col-form-label">
                            [% text:payment_gateway %]:
                        </label>
                        <div class="col-sm-10">
                            <select id="creditSelectAPIID" class="form-select form-select-solid" name="api" data-zonely-native-select="true">
                                <option></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="creditSelectType" class="col-sm-2 col-form-label">
                            [% text:payment_method %]:
                        </label>
                        <div class="col-sm-10">
                            <select id="creditSelectType" class="form-select form-select-solid" name="type" data-zonely-native-select="true">
                                <option value="2">[% text:credit_card %]</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-light-danger" data-zonely-drawer-dismiss="true">
                        [% text:close %]
                    </a>

                    [% server:prepare_csrf %]

                    <button type="submit" class="btn btn-light-primary">
                        [% text:send %]
                    </button>
                </div>

            </div>
        </div>
    </form>

    <form id="bannedsForm" class="ze-punishment-form" action="
        [% server:controller_url_banneds_banneds_add_controller %]
        " data-ajax-url="
        [% server:controller_url_banneds_banneds_add_controller_primary %]
        " method="post" enctype="multipart/form-data">
        <div id="drawer_banneds_add" class="bg-white drawer drawer-end ze-punishment-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_banneds_add_button, #drawer_banneds_add_quick_button" data-zonely-drawer-close="#drawer_banneds_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:give_penalty %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_banneds_add_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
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
                            <div class="btn-group ze-punishment-methods" style="display:grid!important;" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">
                                <div class="ze-punishment-method-column">
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark active" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" checked="checked" value="1" />
                                        [% text:normal_ban %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="2" />
                                        [% text:ip_ban %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="3" />
                                        [% text:hwid_ban %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="4" />
                                        [% text:normal_mute %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="5" />
                                        [% text:ip_mute %]
                                    </label>
                                </div>
                                <div class="ze-punishment-method-column">
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="6" />
                                        [% text:hwid_mute %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="7" />
                                        [% text:normal_alert %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="8" />
                                        [% text:ip_alert %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="9" />
                                        [% text:hwid_alert %]
                                    </label>
                                    <label class="btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="10" />
                                        [% _("At") %]
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration_label %]</label>
                        <div class="col-sm-10">
                            <select id="selectDurationStatus" class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-duration-toggle="true">
                                <option value="0">[% text:permanent %]</option>
                                <option value="1">[% text:limited %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="durationBlock" class="form-group row mb-6" style="display: none;">
                        <div class="col-sm-10 offset-sm-2">
                            <input type="text" id="inputDuration" class="form-control form-control-solid w-100" name="duration" placeholder="[% text:example_ten_minutes %]">
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</a>

                    [% server:prepare_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:block_user %]</button>
                </div>
            </div>
        </div>
    </form>

    [% server:prepare_csrf_secondary %]
    <form id="licensesForm" action="
        [% server:controller_url_licenses_licenses_add_controller %]
        " data-ajax-url="
        [% server:controller_url_licenses_licenses_add_controller_primary %]
        " method="post" enctype="multipart/form-data">
        <div id="drawer_licenses_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_licenses_add_button" data-zonely-drawer-close="#drawer_licenses_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '1100px'}">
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

                                [% icon "close" %]
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y">
                    <div class="row g-6">
                        <div class="col-xl-8">
                            <div class="h-100">
                                <div class="card-body p-8">
                                    <div class="d-flex justify-content-between align-items-center mb-6">
                                        <h3 class="fw-bolder fs-5 mb-0">[% text:products %]</h3>
                                        <button type="button" class="btn btn-light-primary btn-sm" id="license-add-row">
                                        </i>[% text:add %]
                                    </button>
                                </div>

                                <div class="table-responsive">
                                    <table class="table align-middle table-row-bordered mb-0" id="license-products-table">
                                        <thead>
                                            <tr class="text-gray-500 fw-bold fs-7">
                                                <th>[% text:product %]</th>
                                                <th style="width:115px;">[% text:amount %]</th>
                                                <th style="width:150px;">[% text:price_variant %]</th>
                                                <th style="width:150px;">[% text:total_alternate %]</th>
                                                <th class="text-end" style="width:70px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="license-products-body"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="h-100">
                            <div class="card-body p-8">
                                <div class="mb-7">
                                    <label class="form-label fw-bold">[% text:total_alternate %]:</label>
                                    <div class="input-group input-group-solid">
                                        <input type="number" min="0" step="0.01" name="order_total" class="form-control fw-bolder" id="license-grand-total" value="0.00">
                                        <span class="input-group-text fw-bold">
                                            [% server:value_cash_name %]
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-7">
                                    <label class="form-label fw-bold">[% text:user %]:</label>
                                    <select class="form-select form-select-solid" data-zonely-select2="true" name="user" data-placeholder="[% text:user_extended %]" required>
                                        <option></option>
                                    </select>
                                </div>

                                <div class="mb-7">
                                    <label class="form-label fw-bold">[% text:status %]:</label>
                                    <select class="form-select form-select-solid" name="order_status">
                                        <option value="success">[% text:successful %]</option>
                                        <option value="failed">[% text:failed_secondary %]</option>
                                    </select>
                                </div>

                                [% server:value_csrf %]
                                <button type="submit" class="btn btn-light-info w-100">
                                </i>[% text:create %]
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>

[% script "Scripts/Navigations/scripts.php" bundle="data_table" %]

<template id="license-product-row-template">
    <tr class="license-product-row">
        <td>
            <select name="items[__INDEX__][product_id]" class="form-select form-select-solid product-select license-product-select" data-placeholder="[% text:product_select_alternate %]" required>
                <option></option>
            </select>
        </td>
        <td>
            <input type="number" min="1" step="1" name="items[__INDEX__][quantity]" class="form-control form-control-solid license-qty" value="1" required>
        </td>
        <td>
            <input type="number" min="0" step="0.01" name="items[__INDEX__][unit_price]" class="form-control form-control-solid license-unit-price" value="0.00" autocomplete="off" required>
        </td>
        <td class="fw-bold">
            <span class="license-line-total">0.00</span>
            [% server:value_cash_name_primary %]
        </td>
        <td class="text-end">
            <button type="button" class="btn btn-icon btn-light-danger license-remove-row">
                <i data-feather="x" aria-hidden="true"></i>
                <span class="visually-hidden">[% text:remove_title %]</span>
            </button>
        </td>
    </tr>
</template>

[% script "Scripts/Navigations/scripts.php" bundle="data_table_primary" %]

[% server:end_if_admin_scripts_summary %]
[% server:if_isset_admin_status_primary %]

    [% server:if_addons_visitorsupport_1 %]
        <div id="pre-menu" class="pre-menu rounded py-7">
            <span class="fs-4">[% text:live_support_is_here_alert %] 👋</span>
            <div class="btn btn-sm circle btn-icon btn-light-primary btn-active-light-primary" id="close-pre-menu" aria-label="[% text:close %]" style="margin-right:-35px;margin-top:-50px;">
                <span class="svg-icon svg-icon-2">

                    [% icon "close" %]
                </span>
            </div>
        </div>
        <div id="support-btn" class="support-btn" style="z-index: 4 !important;">
            <span id="icon"></span>
        </div>

    [% server:end_if_admin_scripts_current %]
[% server:end_if_admin_scripts_next %]


<form id="themeForm" action="" method="post" onsubmit="return false;">
    <div id="drawer_theme" class="drawer drawer-end sq-theme-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_theme_button" data-zonely-drawer-close="#drawer_theme_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'360px', 'md':'720px'}">
        <div class="card rounded-0 w-100 h-100 sq-theme-drawer-card">
            <div class="card-header sq-theme-drawer-header">
                <div class="card-title"><div><strong>[% _("Tema Kişiselleştirme") %]</strong></div></div>
                <div class="card-toolbar"><button type="button" class="btn btn-sm btn-icon btn-light" id="drawer_theme_close" aria-label="[% _("Kapat") %]"><span class="svg-icon svg-icon-2">[% icon "close" %]</span></button></div>
            </div>
            <div class="card-body scroll-y sq-theme-drawer-body">
                <div class="sq-theme-section sq-theme-layout-section">
                    <div class="sq-theme-section-head"><span>[% _("Yerleşim") %]</span><small>[% _("Menünün panelde nasıl konumlanacağını seç.") %]</small></div>
                    <div class="sq-admin-layout-list" role="group" aria-label="[% _("Yönetim paneli yerleşimi") %]">
                        <button type="button" class="sq-admin-layout-card" data-nav-layout="top">
                            <span class="sq-layout-preview is-top"><i></i><b></b><em></em></span>
                            <span>[% _("Üst şerit") %]</span>
                        </button>
                        <button type="button" class="sq-admin-layout-card" data-nav-layout="rail">
                            <span class="sq-layout-preview is-rail"><i></i><b></b><em></em></span>
                            <span>[% _("Yan menü") %]</span>
                        </button>
                        <button type="button" class="sq-admin-layout-card" data-nav-layout="rail-compact">
                            <span class="sq-layout-preview is-rail is-compact"><i></i><b></b><em></em></span>
                            <span>[% _("Kompakt") %]</span>
                        </button>
                    </div>
                </div>
                <div class="sq-theme-section">
                    <div class="sq-theme-section-head"><span>[% _("İkincil menü") %]</span><small>[% _("Sayfa menüsünü açık veya gizli kullan.") %]</small></div>
                    <div class="d-flex gap-2"><button type="button" class="btn btn-light flex-fill" id="sq-aside-show" data-aside-state="show">[% _("Göster") %]</button><button type="button" class="btn btn-light flex-fill" id="sq-aside-hide" data-aside-state="hide">[% _("Gizle") %]</button></div>
                </div>
                <div class="sq-theme-section">
                    <div class="sq-theme-section-head"><span>[% _("Görünüm") %]</span><small>[% _("Renk, yüzey ve vurgu stilini seç.") %]</small></div>
                    <div class="sq-admin-theme-list"><button type="button" class="sq-admin-theme-card" data-admin-theme="graphite" data-admin-ui-preset='{"preset":"graphite","mode":"dark","primary":"#a3a3a3","bgBody":"#0a0a0b","bgSidebar":"#0d0d0f","bgSoft":"#141416","inputBg":"#1b1b1e","border":"#2a2a2e","textMain":"#f5f5f5","textMuted":"#a3a3a3","textSoft":"#d4d4d4","drawerBg":"#0d0d0f","drawerText":"#f5f5f5","fontPreset":"manrope","font":"\"Manrope\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Manrope\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#a3a3a3;--theme-bg:#0a0a0b;--theme-soft:#1b1b1e"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Graphite") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="violet" data-admin-ui-preset='{"preset":"violet","mode":"dark","primary":"#8b5cf6","bgBody":"#09090b","bgSidebar":"#0d0b12","bgSoft":"#15111d","inputBg":"#1d1827","border":"#30283d","textMain":"#f5f3ff","textMuted":"#a78bba","textSoft":"#ddd6fe","drawerBg":"#0d0b12","drawerText":"#f5f3ff","fontPreset":"sora","font":"\"Sora\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Sora\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#8b5cf6;--theme-bg:#09090b;--theme-soft:#1d1827"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Violet") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="indigo" data-admin-ui-preset='{"preset":"indigo","mode":"dark","primary":"#6366f1","bgBody":"#090b18","bgSidebar":"#0b0e1d","bgSoft":"#11152a","inputBg":"#171a31","border":"#292d4b","textMain":"#eef2ff","textMuted":"#a5b4d4","textSoft":"#c7d2fe","drawerBg":"#0b0e1d","drawerText":"#eef2ff","fontPreset":"urbanist","font":"\"Urbanist\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Urbanist\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#6366f1;--theme-bg:#090b18;--theme-soft:#171a31"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Indigo") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="blue" data-admin-ui-preset='{"preset":"blue","mode":"dark","primary":"#3b82f6","bgBody":"#08101d","bgSidebar":"#0a1220","bgSoft":"#101b2c","inputBg":"#17243a","border":"#243653","textMain":"#eff6ff","textMuted":"#93a4bd","textSoft":"#bfdbfe","drawerBg":"#0a1220","drawerText":"#eff6ff","fontPreset":"jakarta","font":"\"Plus Jakarta Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Plus Jakarta Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#3b82f6;--theme-bg:#08101d;--theme-soft:#17243a"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Ocean") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="cyan" data-admin-ui-preset='{"preset":"cyan","mode":"dark","primary":"#22d3ee","bgBody":"#071215","bgSidebar":"#081518","bgSoft":"#0d2025","inputBg":"#123039","border":"#1d414a","textMain":"#ecfeff","textMuted":"#8caeb4","textSoft":"#cffafe","drawerBg":"#081518","drawerText":"#ecfeff","fontPreset":"dmsans","font":"\"DM Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"DM Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#22d3ee;--theme-bg:#071215;--theme-soft:#123039"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Arctic") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="teal" data-admin-ui-preset='{"preset":"teal","mode":"dark","primary":"#14b8a6","bgBody":"#07110f","bgSidebar":"#081512","bgSoft":"#0d201c","inputBg":"#14302a","border":"#23453e","textMain":"#f0fdfa","textMuted":"#8dafaa","textSoft":"#ccfbf1","drawerBg":"#081512","drawerText":"#f0fdfa","fontPreset":"outfit","font":"\"Outfit\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Outfit\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#14b8a6;--theme-bg:#07110f;--theme-soft:#14302a"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Teal") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="emerald" data-admin-ui-preset='{"preset":"emerald","mode":"dark","primary":"#10b981","bgBody":"#07110c","bgSidebar":"#08150f","bgSoft":"#0d2018","inputBg":"#133025","border":"#23453a","textMain":"#ecfdf5","textMuted":"#8daf9f","textSoft":"#a7f3d0","drawerBg":"#08150f","drawerText":"#ecfdf5","fontPreset":"nunito","font":"\"Nunito Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Nunito Sans\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#10b981;--theme-bg:#07110c;--theme-soft:#133025"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Emerald") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="amber" data-admin-ui-preset='{"preset":"amber","mode":"dark","primary":"#f59e0b","bgBody":"#151006","bgSidebar":"#181207","bgSoft":"#251b0b","inputBg":"#30250f","border":"#4d3a16","textMain":"#fffbeb","textMuted":"#b7a47b","textSoft":"#fde68a","drawerBg":"#181207","drawerText":"#fffbeb","fontPreset":"poppins","font":"Poppins, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"Poppins, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#f59e0b;--theme-bg:#151006;--theme-soft:#30250f"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Amber") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="orange" data-admin-ui-preset='{"preset":"orange","mode":"dark","primary":"#f97316","bgBody":"#160d07","bgSidebar":"#1a1009","bgSoft":"#26160d","inputBg":"#342016","border":"#50311d","textMain":"#fff7ed","textMuted":"#b79b88","textSoft":"#fed7aa","drawerBg":"#1a1009","drawerText":"#fff7ed","fontPreset":"rubik","font":"\"Rubik\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Rubik\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#f97316;--theme-bg:#160d07;--theme-soft:#342016"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Orange") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="ruby" data-admin-ui-preset='{"preset":"ruby","mode":"dark","primary":"#f43f5e","bgBody":"#13090c","bgSidebar":"#160b0f","bgSoft":"#211116","inputBg":"#2b171d","border":"#46232c","textMain":"#fff1f2","textMuted":"#b9989f","textSoft":"#fecdd3","drawerBg":"#160b0f","drawerText":"#fff1f2","fontPreset":"space","font":"\"Space Grotesk\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif","headingFont":"\"Space Grotesk\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Arial, sans-serif"}' style="--theme-primary:#f43f5e;--theme-bg:#13090c;--theme-soft:#2b171d"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Ruby") %]</span></button><button type="button" class="sq-admin-theme-card" data-admin-theme="rose" data-admin-ui-preset='{"preset":"rose","mode":"dark","primary":"#fb7185","bgBody":"#160a0e","bgSidebar":"#190b10","bgSoft":"#241017","inputBg":"#351a22","border":"#512631","textMain":"#fff1f2","textMuted":"#c0a0a8","textSoft":"#fecdd3","drawerBg":"#190b10","drawerText":"#fff1f2","fontPreset":"polysans","font":"\"Polysans neutral\", \"Polysans median\", Arial, sans-serif","headingFont":"\"Polysans neutral\", \"Polysans median\", Arial, sans-serif"}' style="--theme-primary:#fb7185;--theme-bg:#160a0e;--theme-soft:#351a22"><span class="sq-admin-theme-preview"><i></i><b></b><em></em></span><span class="sq-admin-theme-title">[% _("Rose") %]</span></button></div>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="drawer_profile_quick"
     class="drawer drawer-end sq-profile-drawer"
     data-zonely-drawer="true"
     data-zonely-drawer-activate="true"
     data-zonely-drawer-toggle="#sq_profile_drawer_button"
     data-zonely-drawer-close="#drawer_profile_quick_close"
     data-zonely-drawer-overlay="true"
     data-zonely-drawer-width="{default:'340px', 'md':'430px'}">
    <div class="card rounded-0 w-100 h-100">
        <div class="card-header">
            <div class="card-title">
                <strong>[% text:profile %]</strong>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-light" id="drawer_profile_quick_close" aria-label="[% text:close %]">
                    <span class="svg-icon svg-icon-2">[% icon "close" %]</span>
                </button>
            </div>
        </div>
        <div class="card-body scroll-y sq-profile-drawer-body">
            <div class="sq-profile-drawer-user">
                <div id="sq_profile_drawer_avatar" class="sq-profile-drawer-avatar"></div>
                <div class="min-w-0">
                    <span class="sq-profile-drawer-label">[% text:account %]</span>
                    <strong id="sq_profile_drawer_name" class="sq-profile-drawer-name">-</strong>
                </div>
            </div>
            <a href="/profile" class="btn btn-primary w-100 mt-5">
                <i data-feather="user" class="me-2"></i>
                [% text:profile %]
            </a>
        </div>
    </div>
</div>

[% script "Scripts/Navigations/scripts.php" bundle="initialize_additional" %]


[% script "Scripts/Navigations/scripts.php" bundle="search" %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_fallback" %]

[% script "Scripts/Navigations/scripts.php" bundle="search_primary" %]

<div id="mobileMenuPanel" class="card position-fixed top-0 end-0 bg-white shadow-lg p-5 w-100 h-100 d-lg-none overflow-auto" style="z-index:9999999;transform: translateX(100%); transition: all 0.4s ease;">
    <button id="mobileMenuClose" class="btn btn-sm btn-icon btn-light-danger position-absolute top-0 end-0 m-4">
        <i class="fas fa-times"></i>
    </button>
    <div class="d-flex flex-column gap-5 fw-bolder">

        [% server:prepare_parents %]

        <button class="btn btn-light-dark d-lg-none" id="zonely_mobile_aside_toggler">
            [% text:menus %]
        </button>

        [% server:loop_foreach_parents_as_parent %]

            [% server:prepare_has_dropdown %]

            [% server:if_has_dropdown %]
                <div class="mb-3">
                    <div class="fw-bold fs-5 mb-2">
                        [% server:value_parent %]
                    </div>
                    <div class="border rounded p-3">

                        [% server:loop_foreach_child_map_parent_id_as_child %]

                            [% server:prepare_color_class %]
                            <div class="mb-3">

                                [% server:if_child_menu_type_modal %]
                                    <a data-bs-toggle="modal" data-bs-target="#zonely_modal_
                                        [% server:value_child %]
                                        " class="d-flex align-items-center gap-3 text-dark text-hover-primary fw-semibold">

                                    [% server:else_admin_scripts_secondary %]
                                        <a href="
                                            [% server:value_child_primary %]
                                            " target="
                                            [% server:value_child_secondary %]
                                            " class="d-flex align-items-center gap-3 text-dark text-hover-primary fw-semibold">

                                        [% server:end_if_admin_scripts_previous %]
                                        <span class="d-flex justify-content-center align-items-center
                                            [% server:value_color_class %]
                                            rounded w-40px h-40px">
                                            [% server:value_icon %]
                                        </span>
                                        <span>
                                            [% server:value_child_alternate %]
                                            <br>

                                            [% server:if_empty_child_description %]
                                                <small class="text-muted d-block">
                                                    [% server:value_child_additional %]
                                                </small>
                                            [% server:additional_end_if_admin_scripts %]
                                        </span>
                                    </a>
                                </div>

                            [% server:end_loop_admin_scripts %]
                        </div>
                    </div>

                [% server:else_admin_scripts_alternate %]
                    <a href="
                        [% server:value_parent_primary %]
                        " class="d-flex align-items-center gap-3 text-dark text-hover-primary fw-bold mb-4
                        [% server:value_active %]
                        ">

                        [% server:if_empty_parent_icon %]
                            <i class="
                                [% server:value_parent_secondary %]
                                fs-5"></i>
                        [% server:extended_additional_end_if_admin_scripts %]
                        <span>
                            [% server:value_parent_alternate %]
                        </span>
                    </a>
                [% server:extended_extended_additional_end_if_admin_scripts %]

            [% server:end_loop_admin_scripts_primary %]
        </div>
    </div>

    [% server:prepare_discount_products %]

    [% script "Scripts/Navigations/scripts.php" bundle="data_table_secondary" %]

</script>

[% style "Styles/Navigations/scripts.php" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_extended" %]

[% script "Scripts/Navigations/scripts.php" bundle="search_alternate" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_fallback" %]

[% script "Scripts/Navigations/scripts.php" bundle="drawer_runtime_alternate" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_final" %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_detail" %]

[% server:if_addons_ingame_1_primary %]

    [% script "Scripts/Navigations/scripts.php" bundle="runtime_summary" %]

[% server:extended_extended_extended_extended_extended_extended_additional_end_if_admin_scripts %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_detail" %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_current" %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_next" %]

[% script "Scripts/Navigations/scripts.php" bundle="search_additional" %]

[% script "Scripts/Navigations/scripts.php" bundle="runtime_previous" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_summary" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_current" %]

[% script "Scripts/Navigations/scripts.php" bundle="additional_runtime" %]

[% script "Scripts/Navigations/scripts.php" bundle="data_table_alternate" %]

[% script "Scripts/Navigations/scripts.php" bundle="extended_extended_additional_runtime" %]

[% script "Scripts/Navigations/scripts.php" bundle="search_extended" %]

[% script "Scripts/Navigations/scripts.php" bundle="initialize_next" %]

[% script "Scripts/Navigations/scripts.php" bundle="extended_extended_extended_additional_runtime" %]

[% script "Scripts/Navigations/scripts.php" bundle="extended_extended_extended_extended_additional_runtime" %]

[% server:if_themes_array_theme_logo_1 %]

    [% script "Scripts/Navigations/scripts.php" bundle="initialize_previous" %]

[% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_end_if_admin_scripts %]

[% script "Scripts/Navigations/scripts.php" bundle="search_fallback" %]

[% script "Scripts/Navigations/scripts.php" bundle="search_final" %]

[% script "Scripts/Navigations/scripts.php" bundle="extended_extended_extended_extended_extended_additional_runtime" %]


[% script "Scripts/Navigations/scripts.php" bundle="mvc_spa_runtime" %]

[% script "Scripts/admin-ux.php" bundle="runtime" %]
