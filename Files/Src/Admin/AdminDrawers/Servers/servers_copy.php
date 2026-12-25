[% server:if_get_id %]

    

    [% server:prepare_product %]

    <form id="serversCopyForm" data-zonely-server-form="copy" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_servers_copy"
            class="bg-white drawer drawer-end"
            data-zonely-drawer="true"
            data-zonely-drawer-activate="true"
            data-zonely-drawer-toggle="#drawer_servers_copy_button"
            data-zonely-drawer-close="#drawer_servers_copy_close"
            data-zonely-drawer-overlay="true"
            data-zonely-drawer-width="{default:'350px','md':'800px'}">
            <div class="card rounded-0 w-100" id="script_product_copy_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">
                                [% text:servers_copy_copy %]
                            </a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_servers_copy_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y">

                    <div class="form-group row mb-6">
                        <label for="inputNameCopy" class="col-sm-2 col-form-label">[% text:server %] [% text:name_placeholder %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputNameCopy" class="form-control"
                                name="name" value="[% server:value_get_notifications %]"
                                placeholder="[% text:server_enter %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="selectConsoleIDCopy" class="col-sm-2 col-form-label">[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]:</label>
                        <div class="col-sm-10">
                            <select id="selectConsoleIDCopy" class="form-control" name="plugin_id">
                                <option value="2"
                                    [% server:value_get_notifications_primary %]
                                    >[% _("ZonelyCore") %]</option>
                                <option value="1"
                                    [% server:value_get_notifications_secondary %]
                                    >[% _("Websender") %]</option>
                                <option value="5"
                                    [% server:value_get_notifications_alternate %]
                                    >[% _("RCON") %]</option>
                                <option value="6"
                                    [% server:value_get_notifications_alternate %]
                                    >ZonelyCore GTA VI</option>
                                <option value="3"
                                    [% server:value_get_notifications_additional %]
                                    >[% _("ZonelyCoreFiveM") %]</option>
                                <option value="4"
                                    [% server:value_get_notifications_extended %]
                                    >[% _("ZonelyCoreRust") %]</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6 d-none" id="websenderModeRowCopy">
                        <label for="websenderModeCopy" class="col-sm-2 col-form-label">[% _("Bağlantı:") %]</label>
                        <div class="col-sm-10">
                            <select id="websenderModeCopy" class="form-control" name="websender_mode">
                                <option value="port">[% _("Portlu") %]</option>
                                <option value="portless">[% _("Portsuz") %]</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6 d-none" id="pluginDownloadRowCopy">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                            <div class="alert alert-primary mb-0">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                                    <div>
                                        <div class="fw-bolder" id="pluginDownloadTitleCopy"></div>
                                        <div class="small mt-1" id="pluginDownloadDescriptionCopy"></div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                                        <a href="#"
                                            id="pluginDownloadLinkCopy"
                                            class="btn btn-sm btn-light-primary d-none"
                                            target="_blank"
                                            rel="noopener noreferrer">
                                            [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                                        </a>

                                        <a href="https://github.com/zonely-gen-tr/ZonelyCore/releases/latest"
                                            id="zonelyCoreMinecraftDownloadCopy"
                                            class="btn btn-sm btn-light-primary d-none"
                                            target="_blank"
                                            rel="noopener noreferrer">
                                            [% text:minecraft_for %]
                                        </a>

                                        <a href="https://github.com/zonely-gen-tr/ZonelyCoreHytale/releases/latest"
                                            id="zonelyCoreHytaleDownloadCopy"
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

                    <div class="form-group row mb-6" id="ipRowCopy">
                        <label for="inputIPCopy" class="col-sm-2 col-form-label">[% text:server %] [% text:ip_address %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputIPCopy" class="form-control"
                                name="ip" value="[% server:value_get_notifications_fallback %]"
                                placeholder="[% text:server_ip_enter %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6" id="portRowCopy">
                        <label for="inputPortCopy" class="col-sm-2 col-form-label" id="portLabelCopy">[% text:servers_copy_message_alternate %]:</label>
                        <div class="col-sm-10">
                            <input type="number" id="inputPortCopy" class="form-control"
                                name="port" value="[% server:value_get_notifications_final %]"
                                placeholder="[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_enter %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6" id="passwordWrapperCopy">
                        <label for="inputConsolePasswordCopy" class="col-sm-2 col-form-label" id="passwordLabelCopy">
                            [% text:servers_copy_message_fallback %]
                        </label>
                        <div class="col-sm-10">
                            <input type="password" id="inputConsolePasswordCopy" class="form-control"
                                name="password" value="[% server:value_get_notifications_detail %]"
                                placeholder="[% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_enter %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6 d-none" id="tokenWrapperCopy">
                        <label for="inputTokenCopy" class="col-sm-2 col-form-label" id="tokenLabelCopy">[% text:servers_copy_message %]:</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="password" id="inputTokenCopy" name="token" class="form-control"
                                    value="[% server:value_get_notifications_summary %]"
                                    placeholder="[% text:servers_copy_enter %]">
                                <button class="btn btn-light" type="button" id="toggleTokenVisibilityCopy">
                                    [% text:show_additional %]
                                </button>
                                <button class="btn btn-secondary" type="button" id="generateTokenCopy">
                                    [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                                </button>
                            </div>
                            <small class="form-text text-white" id="tokenHelpCopy" style="margin-top:6px;"></small>
                        </div>
                    </div>

                </div>

                <input type="hidden" value="[% server:request_id_primary %]" name="id">

                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">
                        [% text:close %]
                    </button>
                    <a id="checkConnectionBtnCopy" class="btn btn-light-primary">
                        <span id="spinnerCopy"
                            class="spinner-border spinner-border-sm mr-2 d-none"
                            role="status" aria-hidden="true"></span>
                        [% text:servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_servers_copy_message %]
                    </a>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">
                        [% text:copy %]
                    </button>
                </div>

                

                [% script "Scripts/Servers/servers_copy.php" bundle="form_submit" %]

            </div>
        </div>
    </form>

    [% script "Scripts/Servers/servers_copy.php" bundle="drawer_runtime" %]

[% script "Scripts/Servers/servers_copy.php" bundle="search" %]

    



    



    



    



    



    



    



    



    



    

    

    

    [% script "Scripts/Servers/servers_copy.php" bundle="data_table" %]

[% server:end_if_servers_copy %]
