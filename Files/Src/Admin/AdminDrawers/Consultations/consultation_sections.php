[% server:prepare_csrf %]

[% script "Scripts/Consultations/consultation_sections.php" bundle="runtime" %]

<div id="ze_category_manager_data" class="d-none" aria-hidden="true">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:latest_consultation_records %]</a>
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
                    <button class="btn btn-light-info" data-bs-toggle="modal" data-bs-target="#category_create">[% text:section %] [% text:add %]</button>
                    <button id="deleteSectionsSelectedBtn" class="btn btn-light-danger d-none">
                        [% text:selected_delete %] <span id="selectedSectionsCount"></span>
                    </button>
                    <button id="saveSectionsChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                    <div>
                        <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                            [% icon "appeal_object_icon" %]
                        </span>
                        <input type="text" id="sonistisarebolumleri_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                    </div>
                </div>
            </div>
            <table class="table table-row-bordered" id="sonistisarebolumleri">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th></th>
                        <th>
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input type="checkbox" class="form-check-input" id="selectAllCheckbox2" />
                            </div>
                        </th>
                        <th>[% text:avatar %]</th>
                        <th class="min-w-50px">[% text:account %]</th>
                        <th>[% text:section_name %]</th>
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
    <div class="modal fade ze-section-form-modal" tabindex="-1" id="category_create">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:create_category %]</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="form-group row mb-6">
                        <label for="inputName" class="col-sm-2 col-form-label">[% text:section %] [% text:name_placeholder %]:</label>
                        <div class="col-sm-10">
                            <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:section_name_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="selectCategoryID" class="col-sm-2 col-form-label">[% text:main_category %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_stmt %]
                            <select id="selectCategoryID"
                                class="form-control selectpicker"
                                data-live-search="true"
                                data-minimum-results-for-search="-1"
                                name="categoryID">
                                <option></option>

                                [% server:run_consultation_sections %]
                            </select>
                            <span hidden data-ze-consultation-section-tree="[% server:value_sections_tree_json %]"></span>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent" class="col-sm-2 col-form-label">[% text:section %] [% text:content_secondary %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaContent" class="form-control form-control-solid" data-toggle="textEditor" name="content" placeholder="[% text:section_content_enter %]"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="fileImage" class="col-sm-2 col-form-label">[% text:section %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-3">
                            <div class="image-input image-input-outline category-image" id="image_input" data-zonely-image-input="true" style="width:100%; background-image: none">
                                <div class="image-input-wrapper d-flex align-items-center category-image" style="width:100%; background: none;"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" name="image" accept="image/*" />
                                    <input type="hidden" name="avatar_remove" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                    <i class="fa fa-trash"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                    <i class="fa fa-remove"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_insert_consultations_sections_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:publish %]</button>
                </div>
            </div>
        </div>
    </div>
</form>
<div id="sections-update-container"></div>
<div id="sections-copy-container"></div>
<div class="modal fade" id="confirmSectionsDeleteModal" tabindex="-1" aria-hidden="true">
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
                <button type="button" id="confirmSectionsDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="confirmSectionsSaveModal" tabindex="-1" aria-hidden="true">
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
                <button type="button" id="confirmSectionsSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Consultations/consultation_sections.php" bundle="open_modal" %]
