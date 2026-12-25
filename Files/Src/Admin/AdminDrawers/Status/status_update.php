[% server:if_get_id %]

    [% script "Scripts/Status/status_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="statusEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_status_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_status_edit_button" data-zonely-drawer-close="#drawer_status_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:status_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_status_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="statusNameEdit" class="col-sm-2 col-form-label">[% text:areas_copy_message %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="statusNameEdit" class="form-control" value="
                                [% server:value_get_notifications %]
                                " name="name" placeholder="[% text:status_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="statusIpEdit" class="col-sm-2 col-form-label">[% text:ip %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="statusIpEdit" class="form-control" value="
                                [% server:value_get_notifications_primary %]
                                " name="ipSite" placeholder="[% text:ip_enter_alternate %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="statusPortEdit" class="col-sm-2 col-form-label">[% text:status_copy_message %]</label>
                        <div class="col-sm-10">
                            <input type="number" id="statusPortEdit" class="form-control" value="
                                [% server:value_get_notifications_secondary %]
                                " name="port" placeholder="[% text:server_enter_alternate %]">
                        </div>
                    </div>
                </div>
                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Status/status_update.php" bundle="data_table" %]

[% server:end_if_status_update %]
