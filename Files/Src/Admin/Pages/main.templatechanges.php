[% server:prepare_csrf %]

<div class="card shadow-sm" id="templateChangesManager"
    data-changes-list-url="
    [% server:value_list_url %]
    "
    data-update-url="
    [% server:value_update_url %]
    "
    data-diff-url="
    [% server:value_diff_url %]
    "
    data-initial-domain="
    [% server:value_current_domain %]
    "
    data-initial-scope="
    [% server:value_current_scope %]
    ">

    <div class="card-header align-items-center flex-wrap gap-4">
        <div class="card-title">
            <h3 class="card-title mb-0">[% text:template_changes %]</h3>
        </div>
        <div class="card-toolbar d-flex flex-column flex-lg-row align-items-lg-center gap-4 ms-lg-auto w-100 w-lg-auto">
            <div class="btn-group" role="group" id="templateChangesScopeGroup" aria-label="[% _("Template Scope") %]">
                <button type="button"
                    id="templateChangesScopeSite"
                    data-template-changes-scope="site"
                    class="btn btn-sm
                    [% server:value_current_scope_primary %]
                    ">
                    [% text:admin_main_outdateds_template %]
                </button>
                <button type="button"
                    id="templateChangesScopeAdmin"
                    data-template-changes-scope="admin"
                    class="btn btn-sm
                    [% server:value_current_scope_secondary %]
                    ">
                    [% text:admin_main_outdateds_admin_main_outdateds_template %]
                </button>
            </div>
            <button type="button" class="btn btn-light-danger" id="templateChangesRevertAll">[% text:admin_main_templatechanges_template %]</button>
            <div class="d-flex align-items-center position-relative w-100 w-lg-250px">
                <span class="svg-icon svg-icon-2 position-absolute ms-4">

                    [% icon "drawer_supportcenter_categories_icon" %]
                </span>
                <input type="text"
                    id="templateChangesSearch"
                    data-table-search
                    class="form-control form-control-solid ps-12"
                    placeholder="[% text:admin_main_module_admin_main_module_template %]" />
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle" id="templateChangesTable">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th>[% text:template %]</th>
                        <th class="text-nowrap">[% text:publish_date %]</th>
                        <th class="text-nowrap">[% text:status %]</th>
                        <th class="text-end min-w-100px">[% text:actions %]</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<form id="templateChangesCsrfForm" class="d-none">
    [% server:value_csrf %]
</form>

[% style "Styles/Pages/main.templatechanges.php" %]

[% script "Scripts/Pages/main.templatechanges.php" bundle="template_changes" %]

<div id="update-container"></div>

<div class="template-diff-backdrop" id="templateDiffBackdrop"></div>
<aside class="template-diff-drawer" id="templateDiffDrawer" aria-hidden="true">
    <header class="template-diff-head">
        <div><h2 id="templateDiffTitle">[% text:workspace_comparison %]</h2></div>
        <button type="button" class="btn btn-icon btn-light" id="templateDiffClose" aria-label="[% text:close %]">&times;</button>
    </header>
    <div class="template-diff-source"><span>[% text:workspace_change_source %]</span><strong id="templateDiffModule">[% text:workspace_manual_edit %]</strong></div>
    <div class="template-diff-content" id="templateDiffContent"></div>
    <footer class="template-diff-actions"><button type="button" class="btn btn-light" id="templateDiffEdit">[% text:workspace_open_file %]</button><button type="button" class="btn btn-primary" id="templateDiffDone">[% text:workspace_ok %]</button></footer>
</aside>
