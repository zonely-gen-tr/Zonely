[% server:prepare_csrf %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:latest_variant_records %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3 flex-wrap">
                <button class="btn btn-light" type="button" id="drawer_variants_add_button">
                    [% text:variant_add %]
                </button>

                <button id="deleteSelectedBtn" type="button" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>

                <button id="saveChangesBtn" type="button" class="btn btn-light d-none">
                    [% text:changes_save %]
                </button>

                <div class="position-relative">
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 top-50 translate-middle-y">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input
                        type="text"
                        id="sonvaryantlar_arama"
                        class="form-control ps-14"
                        placeholder="[% text:search %]"
                        autocomplete="off"
                        >
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="sonvaryantlar">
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
                    <th>[% text:variant_code %]</th>
                    <th>[% text:variant_name %]</th>
                    <th>[% text:variant_type %]</th>
                    <th>[% text:admin_main_sourcetracker_message %]</th>
                    <th>[% text:publish_date %]</th>
                    <th class="min-w-100px">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items:flex-end;height:98%;max-width:1200px">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:selected_delete_want_sure_question_variant %]</p>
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
    <div class="modal-dialog modal-dialog-centered" style="align-items:flex-end;height:98%;max-width:1200px">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                            <p class="mt-3 fs-5">[% text:variant_changes_save_want_sure_question %]</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmSaveBtn" class="btn btn-light">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

<form id="variantsForm" action="" method="post" enctype="multipart/form-data" autocomplete="off">
    <div
        id="drawer_variants_add"
        class="bg-white drawer drawer-end ze-admin-drawer ze-variant-drawer"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_variants_add_button"
        data-zonely-drawer-close="#drawer_variants_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'350px', 'md':'800px'}"
        >
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 me-1 lh-1">[% text:variant_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light" id="drawer_variants_add_close" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y">
                <div class="mb-8">
                    <h4 class="fw-bolder mb-5">[% text:information_fallback %]</h4>
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="variant_add_name" class="form-label required">[% text:variant_name %]</label>
                            <input
                                type="text"
                                id="variant_add_name"
                                name="name"
                                class="form-control"
                                placeholder="[% text:package_alternate %]"
                                required
                                >
                        </div>
                        <div class="col-md-6">
                            <label for="variant_add_identifier" class="form-label required">[% text:variant_code %]</label>
                            <input
                                type="text"
                                id="variant_add_identifier"
                                name="identifier"
                                class="form-control"
                                placeholder="[% _("paket_secimi") %]"
                                required
                                >
                        </div>
                    </div>
                </div>

                <div class="separator my-8"></div>

                <div class="mb-8 ze-variant-type-section">
                    <h4 class="fw-bolder mb-5 ze-variant-type-title">[% text:variant_type %]</h4>
                    <div class="d-flex flex-wrap gap-3 ze-variant-type-picker">
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input variant-add-type" type="radio" name="type" value="dropdown" id="variant_add_type_dropdown" checked>
                            <label class="form-check-label" for="variant_add_type_dropdown">[% text:variants_copy_message %]</label>
                        </div>
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input variant-add-type" type="radio" name="type" value="text" id="variant_add_type_text">
                            <label class="form-check-label" for="variant_add_type_text">[% text:text %]</label>
                        </div>
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input variant-add-type" type="radio" name="type" value="number" id="variant_add_type_number">
                            <label class="form-check-label" for="variant_add_type_number">[% text:numeric %]</label>
                        </div>
                    </div>
                </div>

                <div id="variant_add_options_section">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-5">
                        <h4 class="fw-bolder mb-0">[% text:variant_options %]</h4>
                        <button type="button" id="variant_add_option" class="btn btn-sm btn-light">
                            [% text:add_variant %]
                        </button>
                    </div>
                    <div id="variant_add_options_list"></div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" id="drawer_variants_add_cancel">[% text:close %]</button>
                [% server:value_csrf %]
                <button type="submit" class="btn btn-light">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

<div id="update-container"></div>
<div id="copy-container"></div>

[% script "Scripts/Pages/main.variants.php" bundle="data_table" %]
