[% server:prepare_csrf %]

[% style "Styles/Pages/main.mysteryboxes.php" %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:mystery_boxes %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_mysteryboxes_add_button">[% text:mystery_box %] [% text:add %]</button>
                <button id="deleteSelectedMysteryBoxesBtn" class="btn btn-light-danger d-none">
                    [% text:selected_delete %] <span id="selectedMysteryBoxesCount"></span>
                </button>
                <button id="saveMysteryBoxesOrderBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="mysteryboxesSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>

    <div class="card-body py-2">
        <table class="table table-row-bordered" id="mysteryboxesTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;"></th>
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllMysteryBoxesCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-200px">[% text:mystery_box %]</th>
                    <th class="min-w-220px">[% text:game_variant %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-120px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="confirmMysteryBoxesDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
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
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmMysteryBoxesDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmMysteryBoxesSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end; height: 98%; max-width: 1200px;">
        <div class="modal-content">

            <div class="modal-content">
                <div class="modal-body">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-12 card me-n2 mb-5">
                            <div class="card-body">
                                <p class="fw-bolder fs-3">[% text:ordering_tertiary %]</p>
                                <p class="mt-3 fs-5">[% text:admin_main_mysteryboxes_message %]
                                </p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                    <button type="button" id="confirmMysteryBoxesSaveBtn" class="btn btn-light-primary">[% text:admin_main_mysteryboxes_message_alternate %]</button>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="mysteryboxesCreateForm" action="" method="post">
    <div id="drawer_mysteryboxes_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_mysteryboxes_add_button"
        data-zonely-drawer-close="#drawer_mysteryboxes_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '1100px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_mysteryboxes_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_mysteryboxes_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
                <div class="row g-6 mb-6">
                    <div class="col-md-6">
                        <label class="form-label">[% text:name_extended %]</label>
                        <input type="text" class="form-control" name="name" placeholder="[% text:title_enter_variant %]">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">[% text:mysteryboxes_update_message %]</label>
                        <input type="number" step="1" min="4" max="64" class="form-control" name="box_count" value="25">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">[% text:mysteryboxes_update_message_alternate %]</label>
                        <input type="number" step="1" min="1" max="20" class="form-control" name="scoreboard_limit" value="5">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:minimum_credit %]</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" name="min_bet" value="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:credit_secondary %]</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" name="max_bet" value="50">
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="mb-1">[% text:mysteryboxes_update_message_secondary %]</h5>
                    <div class="fs-7">[% text:for_and %]</div>
                </div>

                <div class="row g-6">

                    [% server:loop_foreach_default_difficulties_as_key_difficulty %]
                        <div class="col-md-4">
                            <div class="mysterybox-difficulty-card p-5 h-100">
                                <input type="hidden" name="difficulties[
                                    [% server:value_key %]
                                    ][enabled]" value="0">
                                <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                                    <input class="form-check-input" type="checkbox" name="difficulties[
                                        [% server:value_key_primary %]
                                        ][enabled]" value="1" checked>
                                    <label class="form-check-label fw-bold ms-3">
                                        [% server:value_difficulty %]
                                    </label>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">[% text:mysteryboxes_update_message_tertiary %]</label>
                                    <input type="text" class="form-control" name="difficulties[
                                        [% server:value_key_secondary %]
                                        ][label]" value="
                                        [% server:value_difficulty_primary %]
                                        ">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">[% text:mysteryboxes_update_message_additional %]</label>
                                    <input type="number" step="0.01" min="1.01" class="form-control" name="difficulties[
                                        [% server:value_key_alternate %]
                                        ][multiplier]" value="
                                        [% server:value_difficulty_secondary %]
                                        ">
                                </div>
                                <div>
                                    <label class="form-label">[% text:mysteryboxes_update_message_extended %]</label>
                                    <input type="number" step="0.01" min="0.01" max="100" class="form-control" name="difficulties[
                                        [% server:value_key_additional %]
                                        ][chance]" value="
                                        [% server:value_difficulty_alternate %]
                                        ">
                                </div>
                            </div>
                        </div>

                    [% server:end_loop_admin_main_mysteryboxes %]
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

<div id="mysteryboxes-update-container"></div>

[% script "Scripts/Pages/main.mysteryboxes.php" bundle="data_table" %]
