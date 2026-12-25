[% script "Scripts/Mysteryboxes/mysteryboxes_update.php" bundle="drawer_runtime" %]

<div id="drawer_mysteryboxes_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'1100px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:mysteryboxes_update_update %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_mysteryboxes_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_mystery_box %]
                <div class="alert alert-light-danger mb-0">[% text:not_found_extended %]</div>

            [% server:else_mysteryboxes_update %]
                <form id="mysteryboxesUpdateForm" action="" method="post">
                    <input type="hidden" name="id" value="
                        [% server:value_mystery_box %]
                        ">

                    <div class="row g-6 mb-6">
                        <div class="col-md-6">
                            <label class="form-label">[% text:name_extended %]</label>
                            <input type="text" class="form-control" name="name" value="
                                [% server:value_mystery_box_primary %]
                                ">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">[% text:mysteryboxes_update_message %]</label>
                            <input type="number" step="1" min="4" max="64" class="form-control" name="box_count" value="
                                [% server:value_mystery_box_secondary %]
                                ">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">[% text:mysteryboxes_update_message_alternate %]</label>
                            <input type="number" step="1" min="1" max="20" class="form-control" name="scoreboard_limit" value="
                                [% server:value_mystery_box_alternate %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:minimum_credit %]</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" name="min_bet" value="
                                [% server:value_mystery_box_additional %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:credit_secondary %]</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" name="max_bet" value="
                                [% server:value_mystery_box_extended %]
                                ">
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-1">[% text:mysteryboxes_update_message_secondary %]</h5>
                        <div class="text-muted fs-7">[% text:and %]</div>
                    </div>

                    <div class="row g-6">

                        [% server:loop_foreach_difficulties_as_key_difficulty %]
                            <div class="col-md-4">
                                <div class="card border border-dashed h-100">
                                    <div class="card-body">
                                        <input type="hidden" name="difficulties[
                                            [% server:value_key %]
                                            ][enabled]" value="0">
                                        <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                                            <input class="form-check-input" type="checkbox" name="difficulties[
                                                [% server:value_key_primary %]
                                                ][enabled]" value="1"
                                                [% server:value_difficulty %]
                                                >
                                            <label class="form-check-label fw-bold ms-3">
                                                [% server:value_difficulty_primary %]
                                            </label>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label">[% text:mysteryboxes_update_message_tertiary %]</label>
                                            <input type="text" class="form-control" name="difficulties[
                                                [% server:value_key_secondary %]
                                                ][label]" value="
                                                [% server:value_difficulty_secondary %]
                                                ">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label">[% text:mysteryboxes_update_message_additional %]</label>
                                            <input type="number" step="0.01" min="1.01" class="form-control" name="difficulties[
                                                [% server:value_key_alternate %]
                                                ][multiplier]" value="
                                                [% server:value_difficulty_alternate %]
                                                ">
                                        </div>
                                        <div>
                                            <label class="form-label">[% text:mysteryboxes_update_message_extended %]</label>
                                            <input type="number" step="0.01" min="0.01" max="100" class="form-control" name="difficulties[
                                                [% server:value_key_additional %]
                                                ][chance]" value="
                                                [% server:value_difficulty_additional %]
                                                ">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        [% server:end_loop_mysteryboxes_update %]
                    </div>

                    [% server:value_csrf %]
                </form>

            [% server:end_if_mysteryboxes_update %]
        </div>

        [% server:if_mystery_box_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="mysteryboxesUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_mysteryboxes_update_primary %]
    </div>
</div>

[% script "Scripts/Mysteryboxes/mysteryboxes_update.php" bundle="form_submit" %]
