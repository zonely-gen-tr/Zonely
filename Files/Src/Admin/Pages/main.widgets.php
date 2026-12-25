[% server:prepare_csrf %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:records_fallback %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_widget_add_button">[% text:admin_main_widgets_message %] [% text:add %]</button>
                <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedCount"></span>
                </button>
                <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="widgets_search" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="widgets_table">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0px !important;"></th>
                    <th style="width:0px !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-150px">[% text:user %]</th>
                    <th class="min-w-150px">[% text:title %]</th>
                    <th class="min-w-150px">[% text:appeals_copy_message %]</th>
                    <th class="min-w-100px">[% text:status %]</th>
                    <th class="min-w-150px">[% text:date %]</th>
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
                            <p class="mt-3 fs-5">[% text:selected_delete_want_sure_question_other %]</p>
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
                            <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]</p>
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

<form id="widgetForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_widget_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_widget_add_button" data-zonely-drawer-close="#drawer_widget_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_widgets_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_widget_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">
                <div class="form-group row mb-6">
                    <label for="widgetTitle" class="col-sm-2 col-form-label">[% text:title %]:</label>
                    <div class="col-sm-10">
                        <input type="text" id="widgetTitle" class="form-control" name="title" placeholder="[% text:widgets_copy_enter %]">
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label for="widgetType" class="col-sm-2 col-form-label">[% text:type_secondary %]:</label>
                    <div class="col-sm-10">
                        <select id="widgetType" class="form-select widget-type-select" name="widget_type" required>
                            <option value="" disabled selected>[% _("Widget türü seçin") %]</option>
                            <optgroup label="[% text:home %]">

                                [% server:loop_foreach_widget_types_as_value_label %]
                                    <option value="[% server:value_value %]">
                                        [% server:value_label %]
                                    </option>

                                [% server:end_loop_admin_main_widgets %]
                            </optgroup>
                        </select>
                    </div>
                </div>
[% server:community_widget_editor %]

                <div class="form-group row mb-6">
                    <label class="col-sm-2 col-form-label">[% text:buyer %]:</label>
                    <div class="col-sm-10 d-flex align-items-center gap-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input widget-area-toggle" type="checkbox" id="widget_area_short_add" data-area="short" checked>
                            <label class="form-check-label" for="widget_area_short_add">[% text:domain %]</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input widget-area-toggle" type="checkbox" id="widget_area_wide_add" data-area="wide">
                            <label class="form-check-label" for="widget_area_wide_add">[% text:domain_alternate %]</label>
                        </div>
                        <input type="hidden" class="widget-area-value" name="area" value="short">
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label class="col-sm-2 col-form-label">[% text:inactive %]:</label>
                    <div class="col-sm-10">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_passive" value="1" id="widget_passive_add">
                            <label class="form-check-label" for="widget_passive_add">[% text:inactive %]</label>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-6 d-none widget-custom-html-wrap" id="widget_custom_html_wrap_add">
                    <label for="widget_custom_html_add" class="col-sm-2 col-form-label">[% text:domain_secondary %]:</label>
                    <div class="col-sm-10">
                        <textarea id="widget_custom_html_add" class="form-control widget-custom-html" name="custom_html" rows="6" placeholder="[% text:domain_html_content_enter %]"></textarea>
                    </div>
                </div>
            
</div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                [% server:value_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Pages/main.widgets.php" bundle="data_table" %]


<div id="update-container"></div>
<div id="copy-container"></div>
