[% server:prepare_csrf %]

[% script "Scripts/Broadcasts/broadcast_categories.php" bundle="runtime" %]

[% style "Styles/Broadcasts/broadcast_categories.php" %]

<div id="ze_category_manager_data" data-ze-group-catalog="[% server:value_group_catalog %]" class="d-none" aria-hidden="true">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:latest_announcement_categories_records %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_category_list_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close_x" %]
                    </span>
                </button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <div class="d-flex align-items-center position-relative justify-content-end my-1 gap-3">
                    <button class="btn btn-light-info" data-bs-toggle="modal" data-bs-target="#category_create">[% text:category %] [% text:add %]</button>
                    <button id="deleteCategoriesSelectedBtn" class="btn btn-light-danger d-none">
                        [% text:selected_delete %] <span id="selectedCategoriesCount"></span>
                    </button>
                    <button id="saveCategoriesChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                    <div>
                        <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                            [% icon "appeal_object_icon" %]
                        </span>
                        <input type="text" id="sonurunkategorileri_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                    </div>
                </div>
            </div>
            <table class="table table-row-bordered" id="sonurunkategorileri">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th></th>
                        <th>
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input type="checkbox" class="form-check-input" id="selectAllCheckbox3" />
                            </div>
                        </th>
                        <th>[% text:avatar %]</th>
                        <th class="min-w-50px">[% text:account %]</th>
                        <th>[% text:category_name %]</th>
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
<form action="" id="categoryAddForm" method="post" enctype="multipart/form-data">
    <div class="modal fade" tabindex="-1" id="category_create">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:create_category %]</h5>
                    <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row mb-6">
                        <label for="inputName" class="col-sm-2 col-form-label">[% text:category %] [% text:name_placeholder %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:category_name_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputName" class="col-sm-2 col-form-label">[% text:color %]:</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <span class="input-group-text colorpickers">
                                    <input type="text" class="rounded border-0 coloris instance3 w-40px" name="color" value="#c6ed00ff">
                                </span>
                            </div>
                        </div>
                    </div>

                    [% script "Scripts/Broadcasts/broadcast_categories.php" bundle="runtime_primary" %]

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_insert_broadcasts_categories_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:publish %]</button>
                </div>
            </div>
        </div>

    </div>
</form>

<div id="categories-update-container"></div>
<div id="categories-copy-container"></div>
<div class="modal fade" id="confirmCategoriesDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:selected_categories_delete_want_sure_question %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmCategoriesDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="confirmCategoriesSaveModal" tabindex="-1" aria-hidden="true">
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
                <button type="button" id="confirmCategoriesSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Broadcasts/broadcast_categories.php" bundle="open_modal" %]
