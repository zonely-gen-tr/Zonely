[% script "Scripts/Hunt/hunt_update.php" bundle="drawer_runtime" %]

<div id="drawer_hunt_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'1100px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:update_other %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_hunt_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_hunt %]
                <div class="alert alert-light-danger mb-0">[% text:not_found_additional %]</div>

            [% server:else_hunt_update %]
                <form id="huntUpdateForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="
                        [% server:value_hunt %]
                        ">
                    <input type="hidden" name="remove_hunt_image" value="0" data-hunt-image-remove-input>

                    <div class="border rounded p-4 mb-3 card col-12">
                        <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-hunt-update" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#genel-hunt-update" role="tab">
                                    [% text:general %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#zamanlama-hunt-update" role="tab">
                                    [% text:hunt_update_message %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#sinirlama-hunt-update" role="tab">
                                    [% text:hunt_update_message_alternate %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#ayarlar-hunt-update" role="tab">
                                    [% text:settings_alternate %]
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="genel-hunt-update" role="tabpanel">
                                <div class="row g-4 d-flex align-items-center">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">[% text:name_additional %]</label>
                                            <input type="text" class="form-control" name="name" value="
                                                [% server:value_hunt_primary %]
                                                ">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">[% text:hunt_update_message_secondary %]</label>
                                            <input type="number" step="0.01" min="0.01" class="form-control" name="reward_amount" value="
                                                [% server:value_hunt_secondary %]
                                                ">
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label">[% text:description %]</label>
                                            <input type="text" class="form-control" name="description" value="
                                                [% server:value_hunt_alternate %]
                                                ">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group row mb-6 d-flex justify-content-end">
                                            <div class="col-sm-10 mt-6">
                                                <div id="image_input_hunt_update_
                                                    [% server:value_hunt_additional %]
                                                    "
                                                    class="image-input image-input-outline"
                                                    style="width:100%;"
                                                    data-zonely-image-input="true"
                                                    data-hunt-image-input
                                                    data-initial-image="
                                                    [% server:value_hunt_extended %]
                                                    "
                                                    data-empty-image="
                                                    [% server:value_hunt_empty_image %]
                                                    ">
                                                    <div class="image-input-wrapper d-flex align-items-center bg-light"
                                                        style="width: 100%; height: 220px; background-image: url('
                                                        [% server:value_hunt_preview %]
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
                                                <div class="text-muted fs-7 mt-3">
                                                    <input type="hidden" name="image_url" value="
                                                        [% server:value_hunt_fallback %]
                                                        ">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="zamanlama-hunt-update" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">[% text:bettings_update_message_extended %]</label>
                                        <input type="datetime-local" class="form-control" name="start_at" value="
                                            [% server:value_start_at_value %]
                                            ">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">[% text:end_alternate %]</label>
                                        <input type="datetime-local" class="form-control" name="end_at" value="
                                            [% server:value_end_at_value %]
                                            ">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">[% text:sub %]</label>
                                        <input type="number" step="1" min="5" class="form-control" name="spawn_min_delay" value="
                                            [% server:value_hunt_final %]
                                            ">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">[% text:hunt_update_message_tertiary %]</label>
                                        <input type="number" step="1" min="5" class="form-control" name="spawn_max_delay" value="
                                            [% server:value_hunt_detail %]
                                            ">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">[% text:hunt_update_message_additional %]</label>
                                        <input type="number" step="1" min="1" class="form-control" name="priority" value="
                                            [% server:value_hunt_summary %]
                                            ">
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="sinirlama-hunt-update" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <label class="form-label">[% text:hunt_update_message_extended %]</label>
                                        <input type="number" step="1" min="0" class="form-control" name="cooldown_seconds" value="
                                            [% server:value_hunt_current %]
                                            ">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">[% text:hunt_update_message_variant %]</label>
                                        <input type="number" step="1" min="0" class="form-control" name="daily_limit" value="
                                            [% server:value_hunt_next %]
                                            ">
                                        <div class="text-muted fs-7 mt-2">[% text:unlimited_secondary %]</div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">[% text:total_additional %]</label>
                                        <input type="number" step="1" min="0" class="form-control" name="global_cap" value="
                                            [% server:value_hunt_previous %]
                                            ">
                                        <div class="text-muted fs-7 mt-2">[% text:users_by_unlimited %]</div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="ayarlar-hunt-update" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label d-block">[% text:active %]</label>
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="is_active" value="0">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                [% server:additional_value_hunt %]
                                                >
                                            <span class="form-check-label ms-3">[% text:hunt_update_message_other %]</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label d-block">[% text:hunt_update_message_fallback %]</label>
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="show_leaderboard" value="0">
                                            <input class="form-check-input" type="checkbox" name="show_leaderboard" value="1"
                                                [% server:extended_additional_value_hunt %]
                                                >
                                            <span class="form-check-label ms-3">[% text:show_tertiary %]</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    [% server:value_csrf %]
                </form>

            [% server:end_if_hunt_update %]
        </div>

        [% server:if_hunt_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="huntUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_hunt_update_primary %]
    </div>
</div>

[% script "Scripts/Hunt/hunt_update.php" bundle="form_submit" %]
