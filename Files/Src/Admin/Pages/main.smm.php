[% server:prepare_csrf %]
<div id="update-container"></div>
<div id="copy-container"></div>
<div class="card shadow-sm mt-10">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_rightbar_message_variant %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_provider_add_button">[% text:admin_main_smm_add %]</button>
                <button id="providerDeleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="providerSelectedCount"></span>
                </button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="providers_arama" class="form-control form-control-solid ps-14" placeholder="[% text:admin_main_smm_message_secondary %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="providersTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0px !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllProviders" />
                        </div>
                    </th>
                    <th>[% text:provider %]</th>
                    <th>[% text:api_url %]</th>
                    <th>[% text:api_key_secondary %]</th>
                    <th>[% text:product_copy_product_copy_product_copy_product_copy_product_copy_message %]</th>
                    <th>[% text:latest_fallback %]</th>
                    <th>[% text:creation %]</th>
                    <th class="min-w-100px">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="confirmProviderDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:selected_delete_want_sure_question_extended %]</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmProviderDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>

<form id="providerForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_provider_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_provider_add_button" data-zonely-drawer-close="#drawer_provider_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_smm_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_provider_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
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
                        <input type="text" class="form-control" name="providerName" placeholder="[% text:admin_main_smm_message_tertiary %]">
                    </div>
                </div>
                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:api_url %]:</label>
                    <div class="col-sm-9">
                        <input type="url" class="form-control" name="providerApiUrl" placeholder="[% text:api_alternate %]">
                    </div>
                </div>
                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:api_key_secondary %]:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="providerApiKey" placeholder="[% text:api_enter_tertiary %]">
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                [% server:value_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.smm.php" bundle="data_table" %]
