[% server:if_get_id %]

    [% server:prepare_provider_stmt %]

    [% server:if_get_provider %]

        [% script "Scripts/Smm/smm_update.php" bundle="drawer_runtime" %]

        <form id="providerEditForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_provider_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_provider_edit_button" data-zonely-drawer-close="#drawer_provider_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:smm_update_update %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_provider_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:smm_copy_name %]:</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="
                                    [% server:value_get_provider %]
                                    " name="providerName" placeholder="[% text:smm_copy_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:api_url %]:</label>
                            <div class="col-sm-9">
                                <input type="url" class="form-control" value="
                                    [% server:value_get_provider_primary %]
                                    " name="providerApiUrl" placeholder="[% text:api_alternate %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:api_key_secondary %]:</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="
                                    [% server:value_get_provider_secondary %]
                                    " name="providerApiKey" placeholder="[% text:api_enter_secondary %]">
                            </div>
                        </div>
                    </div>
                    <input type="hidden" value="
                        [% server:request_id %]
                        " name="provider_id">
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                        [% server:value_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                    </div>
                </div>
            </div>
        </form>

        [% script "Scripts/Smm/smm_update.php" bundle="data_table" %]

    [% server:else_smm_update %]

        [% script "Scripts/Smm/smm_update.php" bundle="runtime" %]

    [% server:end_if_smm_update %]
[% server:end_if_smm_update_primary %]
