[% server:load_admin_footer_dependencies %]

<div class="modal fade" tabindex="-1" id="zonely_modal_footeeeer">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">

            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-6 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="row align-middle align-items-center">
                                <div class="col-4">
                                    <img data-src="/Files/Assets/img/132117.jpg" class="lozad rounded img-fluid border border-2 border-white">
                                </div>
                                <div class="col-8">
                                    <div class="mt-4">
                                        <h3 class="fw-bolder text-dark fs-2 pb-4">[% _("Orcun Donmez & Instagram: orcun.we") %]</h3>
                                        <div class="d-flex gap-2"><span class="fw-bolder fs-6 text-danger px-4 py-2 rounded bg-danger bg-opacity-10">[% _("CMS & eCommerce Software Developer and CEO") %]</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
            </div>
        </div>
    </div>
</div>
<div class="wrapper">
    <div class="footer d-flex" id="zonely_footer">

        [% script "Scripts/Navigations/footer.php" bundle="runtime" %]

        <div class="container-fluid sq-admin-footer-inner">

            <div class="text-gray-900 sq-footer-controls">
                <div class="pages-list" id="lang_selector_dropdown"></div>

                <div class="pages-list d-none" id="lang_selector">

                    [% server:if_session_status_php_session_none_session_start_langs_db_query_sele %]
                    <button
                        type="button"
                        class="
                        [% server:value_cls %]
                        lang-switch"
                        data-country-name="
                        [% server:value_name %]
                        "
                        [% server:value_is_on %]
                        >

                        <span class="lang-flag">
                            <input
                                type="tel"
                                class="country-selector"
                                value="
                                [% server:value_flag %]
                                "
                                disabled
                                style="width:2em;height:2em;padding:0;border:none;background:transparent;">
                        </span>
                    </button>

                [% server:end_loop_admin_footer %]
            </div>

            <link rel="stylesheet" href="/Files/Assets/css/lang/css/countrySelect.css">

            [% style "Styles/Navigations/footer.php" %]

            [% script "Scripts/Navigations/footer.php" bundle="search" %]

            <script src="/Files/Assets/css/lang/js/countrySelect.js"></script>

            [% script "Scripts/Navigations/footer.php" bundle="runtime_primary" %]

            <button type="button" id="drawer_theme_button" class="btn btn-icon btn-light btn-sm sq-footer-tool" aria-label="[% _("Tema seç") %]">
                <i data-feather="droplet" class="sq-footer-theme-icon" aria-hidden="true"></i>
            </button>
            </div>
            <a class="zn-admin-credit" data-no-spa="true" href="https://zonely.gen.tr/" target="_blank" rel="noopener noreferrer" style="margin-inline-start:auto;align-self:center;white-space:nowrap;font-size:13px;font-weight:400;line-height:1.5;color:var(--bs-secondary-color,inherit);text-decoration:none">Powered by Zonely</a>

        </div>
    </div>
</div>
</div>


[% script "Scripts/Navigations/footer.php" bundle="drawer_runtime" %]
