[% server:run_admin_main_hosting %]
[% server:if_get_target_hosting %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_records_extended %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sondugumler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="sondugumler">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                            <th>[% text:avatar %]</th>
                            <th class="min-w-50px">[% text:account %]</th>
                            <th>[% text:product %] [% text:name_placeholder %]</th>
                            <th>[% text:product %] [% text:admin_main_hosting_message %]</th>
                            <th>[% _("RAM") %]</th>
                            <th>[% _("DISK") %]</th>
                            <th>[% text:publish_date %]</th>
                            <th>[% text:actions %]</th>
                        </tr>
                    </thead>
                    <tbody class="fw-bold text-gray-600 align-middle">
                    </tbody>
                </table>
            </div>
        </div>

        [% script "Scripts/Pages/main.hosting.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:end_if_admin_main_hosting %]
[% server:else_admin_main_hosting %]

    [% server:run_admin_main_hosting_primary %]
[% server:end_if_admin_main_hosting_primary %]
