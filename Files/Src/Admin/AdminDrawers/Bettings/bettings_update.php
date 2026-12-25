[% script "Scripts/Bettings/bettings_update.php" bundle="drawer_runtime" %]

<div id="drawer_bettings_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'900px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:update_secondary %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_bettings_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_match %]
                <div class="alert alert-light-danger mb-0">[% text:not_found_alternate %]</div>

            [% server:else_bettings_update %]
                <form id="bettingsUpdateForm" action="" method="post">
                    <input type="hidden" name="id" value="
                        [% server:value_match %]
                        ">

                    <div class="row g-6">
                        <div class="col-md-12">
                            <label class="form-label">[% text:title_tertiary %]</label>
                            <input type="text" class="form-control" name="name" value="
                                [% server:value_match_primary %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:bettings_update_message %]</label>
                            <input type="text" class="form-control" name="home_team" value="
                                [% server:value_match_secondary %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:bettings_update_message_alternate %]</label>
                            <input type="text" class="form-control" name="away_team" value="
                                [% server:value_match_alternate %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:bettings_update_message_secondary %]</label>
                            <input type="number" step="0.01" min="1.01" class="form-control" name="odd_home" value="
                                [% server:value_match_additional %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:bettings_update_message_tertiary %]</label>
                            <input type="number" step="0.01" min="1.01" class="form-control" name="odd_away" value="
                                [% server:value_match_extended %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:minimum %]</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" name="min_bet" value="
                                [% server:value_match_fallback %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:bettings_update_message_additional %]</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" name="max_bet" value="
                                [% server:value_match_final %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:bettings_update_message_extended %]</label>
                            <input type="datetime-local" class="form-control" name="starts_at" value="
                                [% server:value_starts_at_value %]
                                ">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">[% text:status %]</label>
                            <select class="form-select" name="status">

                                [% server:prepare_status_options %]
                                <option value="
                                    [% server:value_value %]
                                    "
                                    [% server:value_current_status %]
                                    >
                                    [% server:value_label %]
                                </option>

                            [% server:end_loop_bettings_update %]
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">[% text:bettings_update_message_variant %]</label>
                        <select class="form-select" name="winner_side">

                            [% server:prepare_winner_side %]
                            <option value=""
                                [% server:value_winner_side %]
                                >[% text:not_selected_alternate %]</option>
                            <option value="HOME"
                                [% server:value_winner_side_primary %]
                                >[% text:bettings_update_message %]</option>
                            <option value="AWAY"
                                [% server:value_winner_side_secondary %]
                                >[% text:bettings_update_message_alternate %]</option>
                        </select>
                    </div>
                </div>

                [% server:value_csrf %]
            </form>

        [% server:end_if_bettings_update %]
    </div>

    [% server:if_match_primary %]
        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
            <button type="submit" form="bettingsUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
        </div>

    [% server:end_if_bettings_update_primary %]
</div>
</div>

[% script "Scripts/Bettings/bettings_update.php" bundle="form_submit" %]
