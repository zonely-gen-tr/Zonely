[% server:run_admin_main_seasons %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_main_seasons_latest_records %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_seasons_add_button">[% text:admin_main_seasons_message %] [% text:add %]</button>
                <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="sonsezonlar_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="sonsezonlar">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0px !important;"></th>
                    <th style="width:0px !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                        </div>
                    </th>
                    <th>[% text:avatar %]</th>
                    <th class="min-w-50px">[% text:account %]</th>
                    <th>[% text:seasons_update_name %]</th>
                    <th>[% text:end_date %]</th>
                    <th>[% text:publish_date %]</th>
                    <th class="min-w-100px">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle">
            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                            <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>
<form id="seasonsForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_seasons_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_seasons_add_button" data-zonely-drawer-close="#drawer_seasons_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'calc(100vw - 12px)', 'md': '1180px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_seasons_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_seasons_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y">
                <div class="mb-4">
                    <label class="form-label">[% text:seasons_update_name %]</label>
                    <input type="text" name="title" class="form-control">
                </div>

                <div class="mb-4">
                    <label class="form-label">[% text:link_secondary %]</label>
                    <select id="connectionType" class="form-select" disabled aria-disabled="true">
                        <option value="local" selected>[% text:seasons_update_message %]</option>
                    </select>
                    <input type="hidden" name="connection_type" value="local">
                </div>

                <div id="mysqlInputs" class="row" style="display: none;">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">[% text:seasons_update_message_alternate %]</label>
                        <input type="text" name="host" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">[% text:database_tertiary %]</label>
                        <input type="text" name="database" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">[% text:seasons_update_message_secondary %]</label>
                        <input type="text" name="port" class="form-control" value="3306">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">[% text:user_name_alternate %]</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">[% text:seasons_update_message_tertiary %]</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-4">
                        <button type="button" id="checkConnection" class="btn btn-info btn-sm mt-2">[% text:database_fallback %]</button>
                        <div id="connectionResult" class="mt-2 small"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">[% text:seasons_update_message_additional %]</label>
                    <input type="text" name="table" class="form-control">
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">[% text:user_name %] [% text:seasons_update_message_extended %]</label>
                        <input type="text" name="username_column" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:ordering_alternate %] [% text:seasons_update_message_extended %]</label>
                        <input type="text" name="score_column" class="form-control">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">[% text:seasons_update_message_variant %]</label>
                    <select id="seasonMode" class="form-select" name="season_mode">
                        <option value="fixed">[% text:end_additional %]</option>
                        <option value="permanent">[% text:seasons_update_message_other %]</option>
                    </select>
                </div>

                [% script "Scripts/Pages/main.seasons.php" bundle="runtime" %]

                <div class="row mb-4" id="seasonDates">
                    <div class="col-md-6">
                        <label class="form-label">[% text:seasons_update_message_fallback %]</label>
                        <input id="zonely_datepicker_2" name="season_start" class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:seasons_update_seasons_update_message %]</label>
                        <input id="zonely_datepicker_31" name="season_end" class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">[% text:active_additional %]</label>
                    <select name="season_active" class="form-select">
                        <option value="1" selected>[% text:yes %]</option>
                        <option value="0">[% text:no %]</option>
                    </select>
                </div>

                <h4 class="text-white mt-4">[% text:seasons_update_seasons_update_seasons_update_message %]</h4>
                <ul id="columnsList" class="list-group mb-3"></ul>
                <button type="button" id="addColumn" class="btn btn-light-info mb-4">[% text:seasons_update_seasons_update_seasons_update_seasons_update_message %] [% text:add %]</button>

                <div class="mb-4">
                    <label class="form-label">[% text:seasons_update_seasons_update_seasons_update_seasons_update_seasons_update_message %]</label>
                    <select id="rewardToggle" class="form-select">
                        <option value="0">[% text:no %]</option>
                        <option value="1">[% text:yes %]</option>
                    </select>
                </div>

                <div id="rewardSection" style="display: none;">
                    <div id="server-list" class="mb-4"></div>
                    <button type="button" id="add-server" class="btn btn-sm btn-primary mb-4">[% text:server_secondary %] [% text:add %]</button>
                    <input type="hidden" name="servers_json" id="servers_json">
                </div>

                [% script "Scripts/Pages/main.seasons.php" bundle="runtime_primary" %]

            
[% server:community_season_editor %]
</div>

            [% script "Scripts/Pages/main.seasons.php" bundle="initialize" %]

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.seasons.php" bundle="data_table" %]

<div id="update-container"></div>
<div id="copy-container"></div>
