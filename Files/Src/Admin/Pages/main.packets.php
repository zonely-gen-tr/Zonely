[% server:run_admin_main_packets %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:latest_product_records %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_packets_add_button">[% text:package %] [% text:add %]</button>
                <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="sonurunpaketleri_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="sonurunpaketleri">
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
                    <th>[% text:package_name %]</th>
                    <th>[% text:fee %]</th>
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
<form id="packetsForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_packets_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_packets_add_button" data-zonely-drawer-close="#drawer_packets_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:package_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_packets_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">
                <div class="form-group row mb-6">
                    <label for="selectCategoryID" class="col-sm-2 col-form-label">[% text:category %]:</label>
                    <div class="col-sm-10">
                        <div id="product-categories">

                            [% server:prepare_stmt %]
                            <select name="categoryID"
                                class="form-select form-select-solid product-select"
                                data-control="select2">

                                [% server:run_admin_main_packets_primary %]
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-6">
                    <label for="inputTitle" class="col-sm-2 col-form-label">[% text:package_name %]: <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" id="inputTitle" class="form-control" name="name" placeholder="[% text:product_name_enter %]">
                    </div>
                </div>
                <div class="form-group row mb-6">
                    <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:package_extended %]:</label>
                    <div class="col-sm-10">
                        <select id="selectDurationStatusAdd" class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1">
                            <option value="1">[% text:timed %]</option>
                        </select>
                    </div>
                </div>

                [% script "Scripts/Pages/main.packets.php" bundle="runtime" %]

                <div id="durationBlock" class="form-group row mb-6">
                    <div class="col-sm-10 offset-sm-2">
                        <div class="form-group row mb-6">
                            <div class="col-sm-12">
                                <div class="input-group mb-5 ze-duration-input-group">
                                    <input class="form-control form-control-solid ze-duration-input" placeholder="[% _("YYYY-MM-DD") %]" name="duration" id="zonely_datepicker_2" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-6">
                    <label for="inputPrice" class="col-sm-2 col-form-label">[% text:price %]:</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <input type="number" id="inputPrice" class="form-control" name="price" placeholder="[% text:product_enter_alternate %]">
                            <div class="input-group-text">
                                <span class="fa fa-try"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-6">
                    <label for="selectProductsStatus" class="col-sm-2 col-form-label">[% text:category %]:</label>
                    <div class="col-sm-10">
                        <select id="selectProductsStatusAdd" class="form-control" name="productsStatus" data-toggle="select" data-minimum-results-for-search="-1">
                            <option value="1">[% text:products_alternate %]</option>
                        </select>
                    </div>
                </div>
                <div id="productsBlockAdd" class="form-group row mb-6">
                    <label for="inputname" class="col-sm-2 col-form-label">[% text:products %]:</label>
                    <div class="col-sm-10">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" data-toggle="jstree-search" id="searchBoxAdd" placeholder="[% text:search_products_alternate %]">
                                <div class="input-group-text">
                                    <span class="fa fa-search"></span>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="products">
                        <div id="jstree_ajax_couponsAdd" class="bulk-discount-tree ze-product-tree"></div>

                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.packets.php" bundle="data_table" %]

<div id="update-container"></div>
<div id="copy-container"></div>

