[% server:if_get_id %]

    [% script "Scripts/Goals/goals_update.php" bundle="drawer_runtime" %]

    [% server:prepare_goals %]
    <form id="goalsEditForm" class="ze-admin-form" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_goals_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_goals_edit_button" data-zonely-drawer-close="#drawer_goals_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:edit_other %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_goals_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="ze-admin-field ze-goal-switch-row">
                        <label class="form-label">[% text:active_secondary %]</label>
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input type="checkbox" name="active" id="toggleActive2" class="form-check-input"
                                [% server:value_get_goals %]
                                >
                        </div>
                    </div>

                    <div id="goalFields2"
                        [% server:value_get_goals_primary %]
                        >
                        <div class="ze-admin-field">
                            <label class="form-label">[% text:title %]</label>
                            <input type="text" name="name" class="form-control" placeholder="[% _("Topluluk Hedefi") %]" value="
                                [% server:value_get_goals_secondary %]
                                ">
                        </div>

                        <div class="ze-admin-field">
                            <label class="form-label">[% text:description %]</label>
                            <textarea id="textareaContents" class="form-control" name="description" data-toggle="textEditor">
                                [% server:value_get_goals_alternate %]
                            </textarea>
                        </div>

                        <div class="row mb-5">
                            <div class="col-md-6">
                                <div class="ze-admin-field h-100">
                                    <label class="form-label">[% text:current %]</label>
                                    <div class="input-group">
                                        <input type="number" name="current" class="form-control" value="
                                            [% server:value_get_goals_additional %]
                                            ">
                                        <span class="input-group-text">[% text:credit %]</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ze-admin-field h-100">
                                    <label class="form-label">[% text:target %]</label>
                                    <div class="input-group">
                                        <input type="number" name="target" class="form-control" value="
                                            [% server:value_get_goals_extended %]
                                            ">
                                        <span class="input-group-text">[% text:credit %]</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ze-admin-field ze-goal-switch-row">
                            <label class="form-label">[% text:goals_copy_message %]</label>
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input type="checkbox" name="repeatable" class="form-check-input"
                                    [% server:value_get_goals_fallback %]
                                    >
                            </div>
                        </div>

                        <div class="ze-admin-field ze-goal-switch-row">
                            <label class="form-label">[% text:areas_copy_message_secondary %]</label>
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input type="checkbox" name="is_required" class="form-check-input"
                                    [% server:value_get_goals_final %]
                                    >
                            </div>
                        </div>
                    </div>
                </div>

                [% script "Scripts/Goals/goals_update.php" bundle="initialize" %]

                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Goals/goals_update.php" bundle="data_table" %]

[% server:end_if_goals_update %]
