[% server:prepare_csrf %]

[% style "Styles/Pages/main.database.php" %]

<div class="d-none" id="databaseManagerTokenWrap">
    [% server:value_csrf %]
</div>

<div class="dbm-app card shadow-sm" id="databaseManagerApp">
    <div class="card-body p-0">
        <div class="dbm-layout">
            <aside class="dbm-sidebar dbm-context-sidebar">
                <button type="button" class="btn btn-sm btn-light-primary w-100" id="dbmBackToTablesBtn">[% text:admin_main_database_message_extended %]</button>

                <div class="dbm-side-section">
                    <div class="dbm-side-label">[% text:admin_main_database_message_variant %]</div>
                    <div class="dbm-current-table" id="dbmCurrentTableBox">-</div>
                </div>

                <div class="dbm-side-section">
                    <div class="dbm-side-label">[% text:admin_main_database_message_other %]</div>
                    <div class="dbm-history-list" id="dbmHistoryList">
                        <div class="text-muted fs-8">[% text:yet_none %]</div>
                    </div>
                </div>
            </aside>

            <main class="dbm-main">
                <div class="dbm-main-header dbm-tabbar">
                    <ul class="nav nav-tabs mb-0" style="border-bottom:0px !important;" id="databaseManagerTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#dbmRowsPane" role="tab">
                                [% text:general %]
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted disabled" id="dbmTabStructure" data-bs-toggle="tab" data-bs-target="#dbmStructurePane" role="tab" disabled aria-disabled="true">
                                [% text:admin_main_database_message_fallback %]
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted disabled" id="dbmTabInsert" data-bs-toggle="tab" data-bs-target="#dbmInsertPane" role="tab" disabled aria-disabled="true">
                                [% text:add %]
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#dbmBackupPane" role="tab">
                                [% text:backup_additional %]
                            </button>
                        </li>
                        <li class="nav-item d-none" id="dbmTabOperationsWrap" role="presentation">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" id="dbmTabOperations" data-bs-toggle="tab" data-bs-target="#dbmOperationsPane" role="tab" disabled aria-disabled="true">
                                [% text:actions %]
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#dbmLogsPane" role="tab">
                                [% text:records_additional %]
                            </button>
                        </li>
                        <!-- dbm-transfer-tab -->
                    </ul>
                    <div class="dbm-toolbar">
                        <button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#dbmPhpMyAdminModal">[% _("phpMyAdmin") %]</button>

                        [% server:if_is_database_manager_demo %]
                            <button type="button" class="btn btn-sm btn-light-info" id="dbmConnectionInfoBtn">[% text:database_information %]</button>
                            <button type="button" class="btn btn-sm btn-primary" id="dbmPluginConfigOpenBtn">[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]</button>

                        [% server:end_if_admin_main_database %]
                        <button type="button" class="btn btn-sm btn-light-success d-none" id="dbmInsertBtn" disabled>[% text:add %]</button>
                        <button type="button" class="btn btn-sm btn-light-info d-none" id="dbmStructureBtn" disabled>[% text:admin_main_database_message_fallback %]</button>
                    </div>
                </div>

                <div class="tab-content flex-grow-1">
                    <section class="tab-pane fade show active" id="dbmRowsPane" role="tabpanel">
                        <div class="dbm-pane">
                            <form class="dbm-search-builder" id="dbmAdvancedSearchForm" autocomplete="off">
                                <div class="dbm-search-builder-main">
                                    <div>
                                        <label class="form-label" for="dbmAdvancedSearchTable">[% text:table %]</label>
                                        <select class="form-select form-select-sm form-select-solid" id="dbmAdvancedSearchTable"></select>
                                    </div>
                                    <div>
                                        <label class="form-label" for="dbmAdvancedSearchColumn">[% text:admin_main_database_admin_main_database_message %]</label>
                                        <select class="form-select form-select-sm form-select-solid" id="dbmAdvancedSearchColumn" disabled>
                                            <option value="">[% text:admin_main_database_message_alternate %]</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label" for="dbmAdvancedSearchValue">[% text:admin_main_database_admin_main_database_admin_main_database_message %]</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid" id="dbmAdvancedSearchValue" placeholder="[% text:user_name_id %]">
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary" id="dbmAdvancedSearchRunBtn">[% text:search_alternate %]</button>
                                    <button type="button" class="btn btn-sm btn-light" id="dbmAdvancedSearchClearBtn">[% text:footer_menus_update_message_alternate %]</button>
                                </div>
                                <div class="dbm-active-filter d-none" id="dbmAdvancedSearchActive">
                                    <span class="dbm-filter-chip" id="dbmAdvancedSearchActiveText"></span>
                                    <button type="button" class="btn btn-sm btn-light" id="dbmAdvancedSearchActiveClearBtn">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</button>
                                </div>
                            </form>
                            <div class="dbm-overview-dashboard" id="dbmOverviewDashboard">
                                <div class="dbm-chart-card">
                                    <div class="dbm-chart-head">
                                        <div class="dbm-chart-title">[% text:max %]</div>
                                        <div class="dbm-chart-note">[% text:size %]</div>
                                    </div>
                                    <div class="dbm-chart-list" id="dbmSizeChart"></div>
                                </div>
                                <div class="dbm-chart-card">
                                    <div class="dbm-chart-head">
                                        <div class="dbm-chart-title">[% text:row_alternate %]</div>
                                        <div class="dbm-chart-note">[% text:row %]</div>
                                    </div>
                                    <div class="dbm-chart-list" id="dbmRowsChart"></div>
                                </div>
                            </div>
                            <div class="dbm-table-wrap dbm-tables-overview-wrap" id="dbmTablesOverviewWrap">
                                <table class="table table-row-bordered align-middle w-100 mb-0" id="dbmTablesOverviewTable"></table>
                                <div class="dbm-empty" id="dbmTablesOverviewEmpty" role="status">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]...</div>
                            </div>
                            <div class="dbm-table-wrap dbm-rows-data-wrap d-none" id="dbmRowsWrap">
                                <table class="table table-row-bordered table-hover align-middle w-100 mb-0" id="dbmRowsTable"></table>
                                <div class="dbm-empty d-none" id="dbmRowsEmpty"></div>
                            </div>
                            <div class="dbm-save-bar d-none" id="dbmPendingBar">
                                <div class="min-w-0">
                                    <div class="fw-bold" id="dbmPendingTitle">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</div>
                                    <div class="text-muted fs-8" id="dbmPendingCount">0</div>
                                </div>
                                <div class="d-flex gap-2 flex-wrap">
                                    <button type="button" class="btn btn-sm btn-light" id="dbmPendingDiscardBtn">[% text:cancel_alternate %]</button>
                                    <button type="button" class="btn btn-sm btn-primary" id="dbmPendingSaveBtn">[% text:changes_save_alternate %]</button>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="tab-pane fade" id="dbmStructurePane" role="tabpanel">
                        <div class="dbm-pane">
                            <div class="row g-4">
                                <div class="col-12 col-xl-7">
                                    <div class="dbm-panel h-100">
                                        <div class="dbm-panel-title">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</div>
                                        <div class="table-responsive">
                                            <table class="table table-row-bordered dbm-drawer-table mb-0" id="dbmStructureColumnsTable">
                                                <thead>
                                                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                        <th>[% text:buyer %]</th>
                                                        <th>[% text:type %]</th>
                                                        <th>[% _("Null") %]</th>
                                                        <th>[% _("Key") %]</th>
                                                        <th>[% text:default_alternate %]</th>
                                                        <th>[% text:extra_alternate %]</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-5">
                                    <div class="dbm-panel mb-4">
                                        <div class="dbm-panel-title">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</div>
                                        <div id="dbmStructureIndexesList"></div>
                                    </div>
                                    <div class="dbm-panel">
                                        <div class="dbm-panel-title">[% _("CREATE TABLE") %]</div>
                                        <pre class="dbm-pre" id="dbmStructureCreateSql"></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="tab-pane fade" id="dbmInsertPane" role="tabpanel">
                        <div class="dbm-pane">
                            <form class="dbm-panel d-flex flex-column gap-3" id="dbmInsertForm">
                                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                    <div class="dbm-panel-title mb-0">[% text:row_add %]</div>
                                    <button type="button" class="btn btn-sm btn-primary" id="dbmInsertSaveBtn">[% text:save %]</button>
                                </div>
                                <div class="dbm-row-fields" id="dbmInsertFields"></div>
                            </form>
                        </div>
                    </section>

                    <section class="tab-pane fade" id="dbmBackupPane" role="tabpanel">
                        <div class="dbm-pane">
                            <div class="row g-4">
                                <div class="col-12 col-xl-6">
                                    <div class="dbm-panel h-100">
                                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                                            <div class="dbm-panel-title mb-0">[% text:json %]</div>
                                            <label class="form-check form-check-sm form-check-custom form-check-solid mb-0">
                                                <input class="form-check-input" type="checkbox" id="dbmBackupSelectAll" checked>
                                                <span class="form-check-label">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</span>
                                            </label>
                                        </div>
                                        <div class="dbm-backup-list" id="dbmBackupTableList"></div>
                                        <div class="row g-3 mt-2">
                                            <div class="col-6">
                                                <label class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" id="dbmBackupSchema" checked>
                                                    <span class="form-check-label">[% text:admin_main_database_message_fallback %]</span>
                                                </label>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" id="dbmBackupData" checked>
                                                    <span class="form-check-label">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</span>
                                                </label>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">[% text:row_secondary %]</label>
                                                <input type="number" class="form-control" id="dbmBackupMaxRows" min="1" max="100000" value="10000">
                                            </div>
                                            <div class="col-12 col-md-6 d-flex align-items-end">
                                                <button type="button" class="btn btn-light-success w-100" id="dbmBackupExportBtn">[% text:download_alternate %]</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-xl-6">
                                    <form class="dbm-panel h-100" id="dbmRestoreForm" enctype="multipart/form-data">
                                        <div class="dbm-panel-title">[% text:json_alternate %]</div>
                                        <div class="mb-3">
                                            <input type="file" class="form-control" id="dbmRestoreFile" name="backup_file" accept="application/json,.json">
                                        </div>
                                        <div class="mb-3">
                                            <textarea class="form-control" id="dbmRestoreJson" name="backup_json" rows="6" spellcheck="false" placeholder='{"format":"zonely-db"}'></textarea>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12 col-md-4">
                                                <label class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" id="dbmRestoreCreate" checked>
                                                    <span class="form-check-label">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</span>
                                                </label>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" id="dbmRestoreTruncate">
                                                    <span class="form-check-label">[% text:previously_alternate %]</span>
                                                </label>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <label class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" id="dbmRestoreRows" checked>
                                                    <span class="form-check-label">[% text:row_add_alternate %]</span>
                                                </label>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-light-warning w-100 mt-4" id="dbmRestoreStartBtn">[% text:upload %]</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="tab-pane fade" id="dbmOperationsPane" role="tabpanel">
                        <div class="dbm-pane">
                            <div class="dbm-panel">
                                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
                                    <div class="dbm-panel-title mb-0">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</div>
                                </div>
                                <div class="dbm-maintenance-actions">
                                    <button type="button" class="btn btn-light-primary dbm-table-action" data-action="check">[% _("CHECK") %]</button>
                                    <button type="button" class="btn btn-light-info dbm-table-action" data-action="analyze">[% _("ANALYZE") %]</button>
                                    <button type="button" class="btn btn-light-success dbm-table-action" data-action="optimize">[% _("OPTIMIZE") %]</button>
                                    <button type="button" class="btn btn-light-warning dbm-table-action" data-action="repair">[% _("REPAIR") %]</button>
                                </div>
                                <div class="dbm-table-wrap dbm-operation-result mt-4">
                                    <div class="dbm-empty" id="dbmOperationsEmpty">[% text:result_secondary %]</div>
                                    <table class="table table-row-bordered align-middle mb-0 d-none" id="dbmOperationsTable"></table>
                                </div>
                            </div>

                            <div class="dbm-panel dbm-danger-panel">
                                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                    <div>
                                        <div class="dbm-panel-title mb-1">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</div>
                                        <div class="text-muted fs-8">[% text:or_delete %]</div>
                                    </div>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-light-danger dbm-table-action" data-action="truncate">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</button>
                                        <button type="button" class="btn btn-danger dbm-table-action" data-action="drop">[% text:delete_additional %]</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="tab-pane fade" id="dbmLogsPane" role="tabpanel">
                        <div class="dbm-pane">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-sm btn-light-primary" id="dbmLogsRefreshBtn">[% text:users_view_message_additional %]</button>
                            </div>
                            <div class="dbm-table-wrap">
                                <table class="table table-row-bordered align-middle mb-0" id="dbmLogsTable">
                                    <thead>
                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                            <th>#</th>
                                            <th>[% text:action %]</th>
                                            <th>[% text:target %]</th>
                                            <th>[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</th>
                                            <th>[% _("IP") %]</th>
                                            <th>[% text:date %]</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                    <!-- dbm-transfer-pane -->
                </div>
            </main>
        </div>
    </div>
</div>

<div id="drawer_database_structure"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-close="#drawer_database_structure_close"
    data-zonely-drawer-width="{default:'360px','md':'980px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title min-w-0">
                <div class="d-flex justify-content-center flex-column me-3 min-w-0">
                    <span class="fs-4 fw-bolder text-gray-900 text-truncate" id="dbmDrawerTitle">[% text:admin_main_database_message_fallback %]</span>
                    <span class="text-muted fs-7" id="dbmDrawerMeta">-</span>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-light" id="drawer_database_structure_close" data-zonely-drawer-dismiss="true">[% text:close %]</button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">
            <div class="dbm-panel mb-4">
                <div class="dbm-panel-title">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</div>
                <div class="table-responsive">
                    <table class="table table-row-bordered dbm-drawer-table mb-0" id="dbmColumnsTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th>[% text:buyer %]</th>
                                <th>[% text:type %]</th>
                                <th>[% _("Null") %]</th>
                                <th>[% _("Key") %]</th>
                                <th>[% text:default_alternate %]</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="dbm-panel mb-4">
                <div class="dbm-panel-title">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</div>
                <div id="dbmIndexesList"></div>
            </div>
            <div class="dbm-panel">
                <div class="dbm-panel-title">[% _("CREATE TABLE") %]</div>
                <pre class="dbm-pre" id="dbmCreateSql"></pre>
            </div>
        </div>
    </div>
</div>

<div id="drawer_database_row"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-close="#drawer_database_row_close"
    data-zonely-drawer-width="{default:'360px','md':'760px'}">
    <form class="card rounded-0 w-100" id="dbmRowForm">
        <div class="card-header pe-5">
            <div class="card-title min-w-0">
                <div class="d-flex justify-content-center flex-column me-3 min-w-0">
                    <span class="fs-4 fw-bolder text-gray-900 text-truncate" id="dbmRowDrawerTitle">[% text:row %]</span>
                    <span class="text-muted fs-7" id="dbmRowDrawerMeta">-</span>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-light" id="drawer_database_row_close" data-zonely-drawer-dismiss="true">[% text:close %]</button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">
            <div class="dbm-row-fields" id="dbmRowFields"></div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light" id="dbmRowCancelBtn">[% text:cancel_alternate %]</button>
            <button type="button" class="btn btn-primary" id="dbmRowSaveBtn">[% text:save %]</button>
        </div>
    </form>
</div>

[% server:if_is_database_manager_demo_primary %]
    <div class="modal fade" id="dbmPluginConfigModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="min-w-0">
                        <h5 class="modal-title mb-0">[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-12 col-lg-3">
                            <div class="dbm-plugin-list" id="dbmPluginConfigList">
                                <button type="button" class="dbm-plugin-option is-active" data-plugin-config="authme">
                                    <span>[% _("AuthMe") %]</span>
                                </button>
                                <button type="button" class="dbm-plugin-option" data-plugin-config="luckperms">
                                    <span>[% _("LuckPerms") %]</span>
                                </button>
                                <button type="button" class="dbm-plugin-option" data-plugin-config="limboauth">
                                    <span>[% _("LimboAuth") %]</span>
                                </button>
                                <button type="button" class="dbm-plugin-option" data-plugin-config="skinsrestorer">
                                    <span>[% _("SkinsRestorer") %]</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-lg-9">
                            <pre class="dbm-config-output" id="dbmPluginConfigOutput" tabindex="0"></pre>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    <button type="button" class="btn btn-primary" id="dbmPluginCopyBtn">[% text:copy %]</button>
                </div>
            </div>
        </div>
    </div>

[% server:end_if_admin_main_database_primary %]

<div class="modal fade" id="dbmRestoreConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:backup_upload %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="text-muted fs-7">[% text:selected_backup %]</div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                <button type="button" class="btn btn-light-warning" id="dbmRestoreConfirmBtn">[% text:upload %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dbmDeleteRowModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:row_delete %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="text-muted fs-7">[% text:row_tertiary %]</div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                <button type="button" class="btn btn-light-danger" id="dbmDeleteRowConfirmBtn">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dbmTableActionConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dbmTableActionConfirmTitle">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="text-muted fs-7">[% text:selected_additional %]</div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                <button type="button" class="btn btn-light-danger" id="dbmTableActionConfirmBtn">[% text:admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_admin_main_database_message %]</button>
            </div>
        </div>
    </div>
</div>

[% server:if_is_database_manager_demo_secondary %]
    <div class="modal fade dbm-connection-modal" id="dbmConnectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="min-w-0">
                        <h5 class="modal-title mb-0">[% text:database_information_alternate %]</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                </div>
                <div class="modal-body">
                    <div class="dbm-connection-summary">
                        <div class="dbm-connection-summary-title" id="dbmConnectionSummaryTitle">-</div>
                        <div class="dbm-connection-summary-line" id="dbmConnectionSubtitle">-</div>
                    </div>
                    <div class="dbm-info-grid" id="dbmConnectionFields"></div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light-info" id="dbmConnectionPasswordToggleBtn">[% text:show_fallback %]</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

[% server:end_if_admin_main_database_secondary %]

<div class="modal fade" id="dbmCellModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content" id="dbmCellForm">
            <div class="modal-header">
                <div class="min-w-0">
                    <h5 class="modal-title mb-0" id="dbmCellTitle">[% text:admin_main_database_edit %]</h5>
                    <div class="text-muted fs-7 text-truncate" id="dbmCellMeta">-</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div id="dbmCellEditor"></div>
                <label class="form-check form-check-sm form-check-custom form-check-solid mt-3" id="dbmCellNullWrap">
                    <input class="form-check-input" type="checkbox" id="dbmCellNull">
                    <span class="form-check-label">[% _("NULL") %]</span>
                </label>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                <button type="button" class="btn btn-primary" id="dbmCellSaveBtn">[% text:apply_alternate %]</button>
            </div>
        </form>
    </div>
</div>

[% script "Scripts/Pages/main.database.php" bundle="data_table" %]

<div class="modal fade" id="dbmPhpMyAdminModal" tabindex="-1" aria-labelledby="dbmPhpMyAdminTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="dbmPhpMyAdminTitle">[% _("phpMyAdmin") %]</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button></div>
        <div class="modal-body"><a href="https://phpmyadmin.zonely.gen.tr:8443/phpMyAdmin/" target="_blank" rel="noopener noreferrer" class="btn btn-primary w-100">[% _("phpMyAdmin’e Giriş") %]</a></div>
    </div></div>
</div>
