[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Updates/product_updates_list.php" bundle="runtime" %]

    [% server:prepare_license_id %]
    <div id="updates-content-container"></div>
    <div id="drawer_updates_list" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_updates_list_button" data-zonely-drawer-close="#drawer_updates_list_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '900px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:latest_update_records %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_updates_list_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative justify-content-end my-1 gap-3">
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "appeal_object_icon" %]
                            </span>
                            <input type="text" id="songuncellemeler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
                <table class="table table-row-bordered" id="songuncellemeler">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th>[% text:avatar %]</th>
                            <th class="min-w-50px">[% text:account %]</th>
                            <th>[% text:update_name %]</th>
                            <th>[% text:downloads %]</th>
                            <th>[% text:publish_date %]</th>
                            <th class="min-w-100px">[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle">
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
            </div>
        </div>
    </div>

    [% script "Scripts/Updates/product_updates_list.php" bundle="data_table" %]

    [% server:end_product_updates_list %]
