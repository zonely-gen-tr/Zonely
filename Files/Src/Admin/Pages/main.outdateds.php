[% server:prepare_csrf %]

<div class="card shadow-sm" id="outdatedTemplatesPage"
    data-list-url="
    [% server:value_list_url %]
    "
    data-reload-url="
    [% server:value_reload_url %]
    "
    data-diff-url="
    [% server:value_diff_url %]
    "
    data-initial-domain="
    [% server:value_current_domain %]
    "
    data-initial-theme="
    [% server:value_current_theme %]
    "
    data-initial-scope="
    [% server:value_current_scope %]
    ">

    <div class="card-header align-items-center flex-wrap gap-4">
        <div class="card-title">
            <h3 class="card-title mb-0">[% text:templates_alternate %]</h3>
        </div>
        <div class="card-toolbar d-flex flex-column flex-lg-row align-items-lg-center gap-4 ms-lg-auto w-100 w-lg-auto">
            <div class="btn-group" role="group" id="outdatedTemplatesScopeGroup" aria-label="[% _("Template Scope") %]">
                <button type="button"
                    id="outdatedTemplatesScopeSite"
                    data-outdated-scope="site"
                    class="btn btn-sm
                    [% server:value_current_scope_primary %]
                    ">
                    [% text:admin_main_outdateds_template %]
                </button>
                <button type="button"
                    id="outdatedTemplatesScopeAdmin"
                    data-outdated-scope="admin"
                    class="btn btn-sm
                    [% server:value_current_scope_secondary %]
                    ">
                    [% text:admin_main_outdateds_admin_main_outdateds_template %]
                </button>
            </div>
            <button type="button" class="btn btn-light-primary" id="outdatedTemplatesReloadAll">[% text:admin_main_outdateds_update %]</button>
            <div class="d-flex align-items-center position-relative w-100 w-lg-250px">
                <span class="svg-icon svg-icon-2 position-absolute ms-4">

                    [% icon "drawer_supportcenter_categories_icon" %]
                </span>
                <input type="text" id="outdatedTemplatesSearch" class="form-control form-control-solid ps-12" placeholder="[% text:admin_main_module_admin_main_module_template %]" />
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle" id="outdatedTemplatesTable">
                <thead class="text-gray-500 fs-7 text-uppercase">
                    <tr>
                        <th class="w-100">[% text:template %]</th>
                        <th class="text-nowrap">[% text:admin_main_outdateds_admin_main_outdateds_update %]</th>
                        <th class="text-nowrap">[% text:latest_template %]</th>
                        <th class="text-end">[% text:actions %]</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<form id="outdatedTemplatesCsrfForm" class="d-none">
    [% server:value_csrf %]
</form>

[% style "Styles/Pages/main.outdateds.php" %]

[% script "Scripts/Pages/main.outdateds.php" bundle="data_table" %]
