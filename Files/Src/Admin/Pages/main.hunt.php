[% server:prepare_csrf %]

[% style "Styles/Pages/main.hunt.php" %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_hunt_add_button">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %] [% text:add %]</button>
                <button id="deleteSelectedHuntBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedHuntCount"></span>
                </button>
                <button id="saveHuntOrderBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="huntSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="huntTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;"></th>
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllHuntCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-220px">[% text:title %]</th>
                    <th class="min-w-160px">[% text:reward %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-180px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="huntLogsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:records_extended %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-row-bordered align-middle mb-0">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th>[% text:user %]</th>
                                <th>[% text:reward %]</th>
                                <th>[% text:page %]</th>
                                <th>[% text:ip_uppercase %]</th>
                                <th>[% text:date %]</th>
                            </tr>
                        </thead>
                        <tbody id="huntLogsBody">
                            <tr>
                                <td colspan="5" class="text-center py-8">[% text:registration_not_found %]</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmHuntDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:sure_question %]</h1>
                                    <div class="fw-bold fs-3">[% text:selected_records_secondary %]</div>
                                </div>
                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                    <button type="button" id="confirmHuntDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmHuntSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center flex-column">
                                <div class="mb-5 text-center">
                                    <h1 class="mb-3">[% text:ordering_tertiary %]</h1>
                                    <div class="fw-bold fs-3">[% text:admin_main_hunt_message %]</div>
                                </div>
                                <div class="d-flex flex-center flex-wrap">
                                    <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                    <button type="button" id="confirmHuntSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="huntCreateForm" action="" method="post" enctype="multipart/form-data">
    <div id="drawer_hunt_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_hunt_add_button"
        data-zonely-drawer-close="#drawer_hunt_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '1100px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_hunt_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_hunt_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

                [% server:prepare_hunt_empty_image %]
                <div class="border rounded p-4 mb-3 card col-12">
                    <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-hunt" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#genel-hunt" role="tab">
                                [% text:general %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#zamanlama-hunt" role="tab">
                                [% text:hunt_update_message %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#sinirlama-hunt" role="tab">
                                [% text:hunt_update_message_alternate %]
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#ayarlar-hunt" role="tab">
                                [% text:settings_alternate %]
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="genel-hunt" role="tabpanel">
                            <div class="row g-4 d-flex align-items-center">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">[% text:name_additional %]</label>
                                        <input type="text" class="form-control" name="name" placeholder="[% text:title_enter_variant %]">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">[% text:hunt_update_message_secondary %]</label>
                                        <input type="number" step="0.01" min="0.01" class="form-control" name="reward_amount" value="5">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">[% text:description %]</label>
                                        <input type="text" class="form-control" name="description" placeholder="[% text:description_extended %]">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row mb-6 d-flex justify-content-end">
                                        <div class="col-sm-10 mt-6">
                                            <div id="image_input_hunt_create"
                                                class="image-input image-input-outline"
                                                style="width:100%;"
                                                data-zonely-image-input="true"
                                                data-hunt-image-input
                                                data-initial-image=""
                                                data-empty-image="
                                                [% server:value_hunt_empty_image %]
                                                ">
                                                <div class="image-input-wrapper d-flex align-items-center bg-light"
                                                    style="width: 100%; height: 220px; background-image: url('
                                                    [% server:value_hunt_empty_image_primary %]
                                                    '); background-size: cover; background-position: center;"></div>
                                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-zonely-image-input-action="change">
                                                    <i class="fa fa-edit"></i>
                                                    <input type="file" name="image_file" accept="image/*" hidden />
                                                </label>
                                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-zonely-image-input-action="cancel">
                                                    <i class="fa fa-trash"></i>
                                                </span>
                                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                    data-zonely-image-input-action="remove">
                                                    <i class="fa fa-remove"></i>
                                                </span>
                                            </div>
                                            <div class="fs-7 mt-3">
                                                <input type="hidden" name="image_url" value="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="zamanlama-hunt" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">[% text:bettings_update_message_extended %]</label>
                                    <input type="datetime-local" class="form-control" name="start_at">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">[% text:end_alternate %]</label>
                                    <input type="datetime-local" class="form-control" name="end_at">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:sub %]</label>
                                    <input type="number" step="1" min="5" class="form-control" name="spawn_min_delay" value="20">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:hunt_update_message_tertiary %]</label>
                                    <input type="number" step="1" min="5" class="form-control" name="spawn_max_delay" value="60">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:hunt_update_message_additional %]</label>
                                    <input type="number" step="1" min="1" class="form-control" name="priority" value="1">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="sinirlama-hunt" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="form-label">[% text:hunt_update_message_extended %]</label>
                                    <input type="number" step="1" min="0" class="form-control" name="cooldown_seconds" value="300">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">[% text:hunt_update_message_variant %]</label>
                                    <input type="number" step="1" min="0" class="form-control" name="daily_limit" value="5">
                                    <div class="fs-7 mt-2">
                                        [% text:unlimited_secondary %]
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">[% text:total_additional %]</label>
                                    <input type="number" step="1" min="0" class="form-control" name="global_cap" value="0">
                                    <div class="fs-7 mt-2">
                                        [% text:users_by_unlimited %]
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="ayarlar-hunt" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label d-block">[% text:active %]</label>
                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                        <input type="hidden" name="is_active" value="0">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                                        <span class="form-check-label ms-3">[% text:hunt_update_message_other %]</span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label d-block">[% text:hunt_update_message_fallback %]</label>
                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                        <input type="hidden" name="show_leaderboard" value="0">
                                        <input class="form-check-input" type="checkbox" name="show_leaderboard" value="1" checked>
                                        <span class="form-check-label ms-3">[% text:show_tertiary %]</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <div class="d-flex gap-3">
                    [% server:value_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

<div id="hunt-update-container"></div>

[% script "Scripts/Pages/main.hunt.php" bundle="data_table" %]
