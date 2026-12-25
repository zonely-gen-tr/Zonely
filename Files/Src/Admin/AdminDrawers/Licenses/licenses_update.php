[% server:if_get_id %]

    [% script "Scripts/Licenses/licenses_update.php" bundle="drawer_runtime" %]

    [% server:prepare_license_id %]
    <form id="licensesEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_licenses_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_licenses_edit_button" data-zonely-drawer-close="#drawer_licenses_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:update_fallback %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_licenses_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="suspendStatus" class="col-sm-2 col-form-label">
                            [% text:licenses_update_message_tertiary %]
                        </label>
                        <div class="col-sm-10">
                            <select name="suspendStatuse" id="selectproductid" class="form-control" data-toggle="select" data-minimum-results-for-search="-1">
                                <option value="1"
                                    [% server:value_get_license_server %]
                                    >[% text:suspended %]</option>
                                <option value="0"
                                    [% server:value_get_license_server_primary %]
                                    >[% text:licenses_update_message %]</option>
                            </select>
                        </div>
                    </div>

                    [% script "Scripts/Licenses/licenses_update.php" bundle="runtime" %]

                    <div class="form-group row mb-6">
                        <label for="inputname" class="col-sm-2 col-form-label">[% text:date_tertiary %]:</label>
                        <div class="col-sm-10">
                            <input class="form-control form-control-solid" placeholder="[% text:licenses_update_message_alternate %]!" name="duetdate" value="
                                [% server:value_get_duet_status %]
                                " id="zonely_datepicker_2" />
                        </div>
                    </div>

                </div>
                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="button" id="duetReset" class="btn btn-light-info">[% text:licenses_update_message_secondary %]</button>
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Licenses/licenses_update.php" bundle="data_table" %]

    [% script "Scripts/Licenses/licenses_update.php" bundle="data_table_primary" %]

[% server:end_if_licenses_update %]
