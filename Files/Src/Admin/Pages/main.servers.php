[% server:prepare_csrf %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:latest_server_records %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_servers_add_button">[% text:server_add_alternate %]</button>
                <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="sunucular_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2 ze-servers-list" data-server-list-state="loading">
        <div class="ze-server-list-loading d-flex justify-content-center align-items-center gap-2 text-muted" role="status">
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
            [% _("Sunucular yükleniyor") %]
        </div>
        <div class="ze-server-list-error d-flex justify-content-center align-items-center gap-2" role="status">
            [% _("Sunucu listesi yüklenemedi.") %]
            <button type="button" class="btn btn-sm btn-light" data-server-list-retry>[% _("Tekrar dene") %]</button>
        </div>
        <table class="table table-row-bordered" id="sunucular">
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
                    <th>[% text:server_name %]</th>
                    <th>[% text:admin_main_servers_message %]</th>
                    <th>[% text:server_ip_address %]</th>
                    <th>[% text:admin_main_servers_server %]</th>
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

<form id="serversForm" data-zonely-server-form="add" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_servers_add" class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_servers_add_button"
        data-zonely-drawer-close="#drawer_servers_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'350px','md':'800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">
                            [% text:server_add_alternate %]
                        </a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_servers_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_secondary" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y">
                <div class="form-group row mb-6">
                    <label for="inputName" class="col-sm-2 col-form-label">[% text:server %] [% text:name_placeholder %]:</label>
                    <div class="col-sm-10">
                        <input type="text" id="inputName" class="form-control"
                            name="name" placeholder="[% text:server_enter %]">
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label for="selectConsoleID" class="col-sm-2 col-form-label">[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]:</label>
                    <div class="col-sm-10">
                        <select id="selectConsoleID" class="form-control" name="plugin_id">
                            <option value="2">[% _("ZonelyCore") %]</option>
                            <option value="1">[% _("Websender") %]</option>
                            <option value="5">[% _("RCON") %]</option>
                            <option value="6">ZonelyCore GTA VI</option>
                            <option value="3">[% _("ZonelyCoreFiveM") %]</option>
                            <option value="4">[% _("ZonelyCoreRust") %]</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-6 d-none" id="websenderModeRow">
                    <label for="websenderMode" class="col-sm-2 col-form-label">[% _("Bağlantı:") %]</label>
                    <div class="col-sm-10">
                        <select id="websenderMode" class="form-control" name="websender_mode">
                            <option value="port">[% _("Portlu") %]</option>
                            <option value="portless">[% _("Portsuz") %]</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-6 d-none" id="pluginDownloadRow">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <div class="alert alert-primary mb-0">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                                <div>
                                    <div class="fw-bolder" id="pluginDownloadTitle"></div>
                                    <div class="small mt-1" id="pluginDownloadDescription"></div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 flex-shrink-0" id="pluginDownloadButtons">
                                    <a href="#"
                                        id="pluginDownloadLink"
                                        class="btn btn-sm btn-light-primary d-none"
                                        target="_blank"
                                        rel="noopener noreferrer">
                                        [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                                    </a>

                                    <a href="https://github.com/zonely-gen-tr/ZonelyCore/releases/latest"
                                        id="zonelyCoreMinecraftDownload"
                                        class="btn btn-sm btn-light-primary d-none"
                                        target="_blank"
                                        rel="noopener noreferrer">
                                        [% text:minecraft_for %]
                                    </a>

                                    <a href="https://github.com/zonely-gen-tr/ZonelyCoreHytale/releases/latest"
                                        id="zonelyCoreHytaleDownload"
                                        class="btn btn-sm btn-light-primary d-none"
                                        target="_blank"
                                        rel="noopener noreferrer">
                                        [% text:for_alternate %]
                                    </a>
                                </div>
                            </div>

                            <div class="separator separator-dashed my-4" data-server-integration-help></div>

                            <div class="small" data-server-integration-help>
                                [% text:database_for %]
                                <strong>
                                    [% text:settings_alternate %] &gt;
                                    [% text:database %] &gt;
                                    [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                                </strong>
                                [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-6" id="ipRow">
                    <label for="inputIP" class="col-sm-2 col-form-label">[% text:server %] [% text:ip_address %]:</label>
                    <div class="col-sm-10">
                        <input type="text" id="inputIP" class="form-control"
                            name="ip" placeholder="[% text:server_ip_enter %]">
                    </div>
                </div>

                <div class="form-group row mb-6" id="portRow">
                    <label for="inputPort" class="col-sm-2 col-form-label" id="portLabel">[% text:servers_copy_message_alternate %]:</label>
                    <div class="col-sm-10">
                        <input type="number" id="inputPort" class="form-control"
                            name="port" placeholder="[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_enter %]">
                    </div>
                </div>

                <div class="form-group row mb-6" id="passwordWrapper">
                    <label for="inputConsolePassword" class="col-sm-2 col-form-label" id="passwordLabel">
                        [% text:servers_copy_message_fallback %]
                    </label>
                    <div class="col-sm-10">
                        <input type="password" id="inputConsolePassword" class="form-control"
                            name="password" placeholder="[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_enter %]">
                    </div>
                </div>

                <div class="form-group row mb-6 d-none" id="tokenWrapper">
                    <label for="inputToken" class="col-sm-2 col-form-label" id="tokenLabel">[% text:servers_copy_message %]:</label>
                    <div class="col-sm-10">
                        <div class="input-group">
                            <input type="password" id="inputToken" name="token" class="form-control"
                                placeholder="[% text:servers_copy_enter %]">
                            <button class="btn btn-light" type="button" id="toggleTokenVisibility">
                                [% text:show_additional %]
                            </button>
                            <button class="btn btn-secondary" type="button" id="generateToken">
                                [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                            </button>
                        </div>
                        <small class="form-text text-white" id="tokenHelp" style="margin-top:6px;"></small>
                    </div>
                </div>
            </div>

            

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">
                    [% text:close %]
                </button>

                <a id="checkConnectionBtn" class="btn btn-light-primary">
                    <span id="spinner" class="spinner-border spinner-border-sm mr-2 d-none"
                        role="status" aria-hidden="true"></span>
                    [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                </a>

                [% server:value_csrf %]
                <button type="submit" class="btn btn-light-primary">
                    [% text:admin_main_appeals_message %]
                </button>
            </div>

            [% script "Scripts/Pages/main.servers.php" bundle="runtime" %]

        </div>
    </div>
</form>

[% script "Scripts/Pages/main.servers.php" bundle="form_submit" %]



















[% script "Scripts/Pages/main.servers.php" bundle="data_table" %]

<div id="update-container"></div>
<div id="copy-container"></div>
