[% server:prepare_csrf %]

[% style "Styles/Pages/main.sourcetracker.php" %]

<div id="drawer_sourcetracker_settings"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-toggle="#drawer_sourcetracker_settings_button"
    data-zonely-drawer-close="#drawer_sourcetracker_settings_close"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px', 'md': '760px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_sourcetracker_message_alternate %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_sourcetracker_settings_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
            <form id="sourceTrackerSettingsForm" class="row g-6">
                <div class="col-12">
                    <label class="form-label d-block">[% text:admin_main_sourcetracker_active %]</label>
                    <div class="form-check form-switch form-check-custom form-check-solid mt-3">
                        <input class="form-check-input" type="checkbox" name="is_enabled" value="1"
                            [% server:value_source_tracker_settings %]
                            >
                        <span class="form-check-label ms-3">[% text:record_after_show %]</span>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">[% text:response_alternate %]</label>
                    <div class="form-check form-switch form-check-custom form-check-solid mt-3">
                        <input class="form-check-input" type="checkbox" name="is_required" value="1"
                            [% server:value_source_tracker_settings_primary %]
                            >
                        <span class="form-check-label ms-3">[% text:admin_main_sourcetracker_user %]</span>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">[% text:admin_main_sourcetracker_message_secondary %]</label>
                    <div class="form-check form-switch form-check-custom form-check-solid mt-3">
                        <input class="form-check-input" type="checkbox" name="allow_skip" value="1"
                            [% server:value_source_tracker_settings_secondary %]
                            >
                        <span class="form-check-label ms-3">[% text:optional_question %]</span>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:title_fallback %]</label>
                    <textarea class="form-control" data-zonely-editor="plain" name="intro_title" rows="2">
                        [% server:value_source_tracker_settings_alternate %]
                    </textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_message_tertiary %]</label>
                    <textarea class="form-control" data-toggle="textEditor" name="intro_description" rows="3">
                        [% server:value_source_tracker_settings_additional %]
                    </textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_title %]</label>
                    <textarea class="form-control" data-zonely-editor="plain" name="success_title" rows="2">
                        [% server:value_source_tracker_settings_extended %]
                    </textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_message_additional %]</label>
                    <textarea class="form-control" data-toggle="textEditor" name="success_description" rows="3">
                        [% server:value_source_tracker_settings_fallback %]
                    </textarea>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">[% text:admin_main_sourcetracker_admin_main_sourcetracker_active %]</label>
                    <div class="form-check form-switch form-check-custom form-check-solid mt-3">
                        <input class="form-check-input" type="checkbox" name="rules_enabled" value="1"
                            [% server:value_source_tracker_settings_final %]
                            >
                        <span class="form-check-label ms-3">[% text:latest_show_secondary %]</span>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_admin_main_sourcetracker_title %]</label>
                    <textarea class="form-control" data-zonely-editor="plain" name="rules_intro_label" rows="2">
                        [% server:value_source_tracker_settings_detail %]
                    </textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_admin_main_sourcetracker_admin_main_sourcetracker_title %]</label>
                    <textarea class="form-control" data-zonely-editor="plain" name="rules_title" rows="2">
                        [% server:value_source_tracker_settings_summary %]
                    </textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_message_extended %]</label>
                    <textarea class="form-control" data-zonely-editor="plain" name="rules_items" rows="8" placeholder="[% text:a_write %]">
                        [% server:value_source_tracker_settings_current %]
                    </textarea>
                    <div class="text-muted fs-7 mt-2">[% text:row_a_as %]</div>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_message_variant %]</label>
                    <div class="st-settings-image-input image-input image-input-outline"
                        style="width:100%;"
                        data-zonely-image-input="true"
                        data-st-settings-background-input
                        data-initial-image="
                        [% server:value_source_tracker_modal_background_preview %]
                        "
                        data-empty-image="/Files/Assets/media/svg/avatars/blank.svg">
                        <div class="image-input-wrapper d-flex align-items-center bg-light"
                            style="background-image: url('
                            [% server:value_source_tracker_modal_background_preview_primary %]
                            ');"></div>
                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-zonely-image-input-action="change">
                            <i data-feather="edit-3"></i>
                            <input type="file" name="modal_background_image_file" accept="image/*" hidden />
                        </label>
                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-zonely-image-input-action="cancel">
                            <i data-feather="trash-2"></i>
                        </span>
                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-zonely-image-input-action="remove">
                            <i data-feather="x"></i>
                        </span>
                    </div>
                    <input type="hidden" name="modal_background_image_remove" value="0" data-st-settings-background-remove>
                </div>
                <div class="col-12">
                    <label class="form-label">[% text:admin_main_sourcetracker_message_other %]</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="reward_amount" value="
                        [% server:value_source_tracker_settings_next %]
                        ">
                </div>
                <input type="hidden" name="top_count" value="
                    [% server:value_source_tracker_settings_previous %]
                    ">
                <div class="col-12">
                    [% server:value_csrf %]
                </div>
            </form>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
            <button type="submit" form="sourceTrackerSettingsForm" class="btn btn-light-primary">[% text:save %]</button>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_sourcetracker_add_button">[% text:question_add %]</button>
                <button id="sourceTrackerLogsBtn" class="btn btn-light-primary">[% text:admin_main_sourcetracker_message_fallback %]</button>
                <button id="drawer_sourcetracker_settings_button" class="btn btn-light-warning">[% text:settings_alternate %]</button>
                <button id="deleteSelectedSourceTrackerBtn" class="btn btn-light-danger d-none">[% text:selected_delete %]</button>
                <button id="saveSourceTrackerOrderBtn" class="btn btn-light-warning d-none">[% text:save_alternate %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="sourceTrackerSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="sourceTrackerTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;"></th>
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllSourceTrackerCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-260px">[% text:question %]</th>
                    <th class="min-w-140px">[% text:selection_secondary %]</th>
                    <th class="min-w-140px">[% text:admin_main_sourcetracker_admin_main_sourcetracker_message %]</th>
                    <th class="min-w-140px">[% text:status %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-180px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="sourceTrackerLogsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:admin_main_sourcetracker_admin_main_sourcetracker_admin_main_sourcetracker_message %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4" id="sourceTrackerTopSources"></div>
                <div class="table-responsive">
                    <table class="table table-row-bordered align-middle mb-0" id="sourceTrackerLogsTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th>[% text:user %]</th>
                                <th>[% text:response_summary %]</th>
                                <th>[% text:extra_secondary %]</th>
                                <th>[% text:status %]</th>
                                <th>[% text:reward %]</th>
                                <th>[% text:date %]</th>
                            </tr>
                        </thead>
                        <tbody id="sourceTrackerLogsBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="sourceTrackerCreateForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_sourcetracker_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_sourcetracker_add_button"
        data-zonely-drawer-close="#drawer_sourcetracker_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '980px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:question_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_sourcetracker_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
                <div data-st-question-form>
                    <ul class="nav nav-tabs mb-4" style="border-bottom:0 !important;">
                        <li class="nav-item">
                            <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#st-question-general-create">[% text:question %]</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#st-question-options-create">[% text:options %]</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="st-question-general-create">
                            <div class="row g-6">
                                <div class="col-md-6">
                                    <label class="form-label">[% text:question_title %]</label>
                                    <input type="text" class="form-control" name="name" placeholder="[% text:admin_main_sourcetracker_admin_main_sourcetracker_admin_main_sourcetracker_admin_main_sourcetracker_message %]">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">[% text:selection_secondary %]</label>
                                    <select class="form-select" name="selection_mode">
                                        <option value="single">[% text:single_selection %]</option>
                                        <option value="multiple">[% text:selection_alternate %]</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">[% text:status %]</label>
                                    <select class="form-select" name="is_enabled">
                                        <option value="1">[% text:active %]</option>
                                        <option value="0">[% text:inactive %]</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">[% text:description_alternate %]</label>
                                    <textarea class="form-control" data-toggle="textEditor" name="description" rows="3" placeholder="[% text:a_tertiary %]"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="st-question-options-create">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <div class="fw-bolder">[% text:options %]</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-light-primary" data-st-option-add>[% text:add_variant %]</button>
                            </div>
                            <div class="d-flex flex-column gap-4" data-st-option-list></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <div class="d-flex gap-3">
                    [% server:value_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="sourcetracker-update-container"></div>

<div class="modal fade" id="sourceTrackerIconPickerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title">[% text:admin_main_sourcetracker_select %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex gap-2 mb-3">
                    <input type="text" class="form-control form-control-sm st-iconpicker-surface" id="sourceTrackerIconPickerSearch" placeholder="[% text:search_loading %]">
                    <button type="button" class="btn btn-light btn-sm st-iconpicker-surface" id="sourceTrackerIconPickerClear">[% text:footer_menus_update_message_alternate %]</button>
                </div>
                <div id="sourceTrackerIconPickerGrid" class="st-icon-grid rounded-3 p-1 st-iconpicker-surface"></div>
                <div class="d-flex justify-content-between align-items-center mt-3 st-iconpicker-surface py-2 px-2 rounded-3">
                    <div class="btn-group" id="sourceTrackerIconPickerPager"></div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-light st-iconpicker-surface" type="button" id="sourceTrackerIconPickerFirst" title="[% text:page_alternate %]"></button>
                        <button class="btn btn-sm btn-light st-iconpicker-surface" type="button" id="sourceTrackerIconPickerPrev" title="[% text:previous %]"></button>
                        <div class="small d-flex align-items-center gap-1">
                            <span id="sourceTrackerIconPickerPageNow">1</span>/<span id="sourceTrackerIconPickerPageTotal">1</span>
                        </div>
                        <button class="btn btn-sm btn-light st-iconpicker-surface" type="button" id="sourceTrackerIconPickerNext" title="[% text:next_alternate %]"></button>
                        <button class="btn btn-sm btn-light st-iconpicker-surface" type="button" id="sourceTrackerIconPickerLast" title="[% text:latest_page %]"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.sourcetracker.php" bundle="data_table" %]
