[% server:if_get_id %]

    [% script "Scripts/Seasons/seasons_update.php" bundle="drawer_runtime" %]

    [% server:prepare_seasons %]
    <form id="seasonsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_seasons_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_seasons_edit_button" data-zonely-drawer-close="#drawer_seasons_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'calc(100vw - 12px)', 'md': '1180px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:seasons_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_seasons_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="mb-4">
                        <label class="form-label">[% text:seasons_update_name %]</label>
                        <input type="text" name="title" class="form-control" value="
                            [% server:value_get_seasons %]
                            ">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">[% text:link_secondary %]</label>
                        <select id="connectionType2" class="form-select" disabled aria-disabled="true">
                            <option value="local" selected>[% text:seasons_update_message %]</option>
                        </select>
                        <input type="hidden" name="connection_type" value="local">
                    </div>

                    <div id="mysqlInputs" class="row" style="display:
                        [% server:value_get_seasons_alternate %]
                        ;">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">[% text:seasons_update_message_alternate %]</label>
                            <input type="text" name="host" class="form-control" value="
                                [% server:value_get_seasons_additional %]
                                ">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">[% text:database_tertiary %]</label>
                            <input type="text" name="database" class="form-control" value="
                                [% server:value_get_seasons_extended %]
                                ">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">[% text:seasons_update_message_secondary %]</label>
                            <input type="text" name="port" class="form-control" value="
                                [% server:value_get_seasons_fallback %]
                                ">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">[% text:user_name_alternate %]</label>
                            <input type="text" name="username" class="form-control" value="
                                [% server:value_get_seasons_final %]
                                ">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">[% text:seasons_update_message_tertiary %]</label>
                            <input type="password" name="password" class="form-control" value="
                                [% server:value_get_seasons_detail %]
                                ">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">[% text:seasons_update_message_additional %]</label>
                        <input type="text" name="table" class="form-control" value="
                            [% server:value_get_seasons_summary %]
                            ">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">[% text:user_name %] [% text:seasons_update_message_extended %]</label>
                            <input type="text" name="username_column" class="form-control" value="
                                [% server:value_get_seasons_current %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:ordering_alternate %] [% text:seasons_update_message_extended %]</label>
                            <input type="text" name="score_column" class="form-control" value="
                                [% server:value_get_seasons_next %]
                                ">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">[% text:seasons_update_message_variant %]</label>
                        <select id="seasonMode2" class="form-select" name="season_mode">
                            <option value="fixed"
                                [% server:value_get_seasons_previous %]
                                >[% text:end_additional %]</option>
                            <option value="permanent"
                                [% server:additional_value_get_seasons %]
                                >[% text:seasons_update_message_other %]</option>
                        </select>
                    </div>

                    <div class="row mb-4" id="seasonDates2" style="display:
                        [% server:extended_additional_value_get_seasons %]
                        ;">
                        <div class="col-md-6">
                            <label class="form-label">[% text:seasons_update_message_fallback %]</label>
                            <input id="zonely_datepicker_2" name="season_start" class="form-control form-control-solid" value="
                                [% server:extended_extended_additional_value_get_seasons %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:seasons_update_seasons_update_message %]</label>
                            <input id="zonely_datepicker_31" name="season_end" class="form-control form-control-solid" value="
                                [% server:extended_extended_extended_additional_value_get_seasons %]
                                ">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">[% text:active_additional %]</label>
                        <select name="season_active" class="form-select">
                            <option value="1"
                                [% server:extended_extended_extended_extended_additional_value_get_seasons %]
                                >[% text:yes %]</option>
                            <option value="0"
                                [% server:extended_extended_extended_extended_extended_additional_value_get_seasons %]
                                >[% text:no %]</option>
                        </select>
                    </div>

                    [% server:prepare_table_columns %]

                    <h4 class="text-white mt-4">[% text:seasons_update_seasons_update_seasons_update_message %]</h4>
                    <ul id="columnsList2" class="list-group mb-3">

                        [% server:if_empty_table_columns %]

                            [% server:loop_foreach_table_columns_as_col %]
                                <li class="bg-light-info list-group-item d-flex gap-3 align-items-center">
                                    <input type="text" name="column_titles[]" class="form-control" value="
                                        [% server:value_col %]
                                        " placeholder="[% text:title %]">
                                    <input type="text" name="column_names[]" class="form-control" value="
                                        [% server:value_col_primary %]
                                        " placeholder="[% text:database_name %]">
                                    <button type="button" class="btn btn-sm btn-icon btn-light-danger" onclick="this.closest('li').remove()" title="[% text:delete %]" aria-label="[% text:delete %]"><i data-feather="trash-2"></i></button>
                                </li>

                            [% server:end_loop_seasons_update %]

                        [% server:else_seasons_update %]
                            <li class="bg-light-info list-group-item d-flex gap-3 align-items-center">
                                <input type="text" name="column_titles[]" class="form-control" placeholder="[% text:title %]">
                                <input type="text" name="column_names[]" class="form-control" placeholder="[% text:database_name %]">
                                <button type="button" class="btn btn-sm btn-icon btn-light-danger" onclick="this.closest('li').remove()" title="[% text:delete %]" aria-label="[% text:delete %]"><i data-feather="trash-2"></i></button>
                            </li>

                        [% server:end_if_seasons_update %]
                    </ul>
                    <button type="button" id="addColumn2" class="btn btn-sm btn-light-info mb-4">[% text:seasons_update_seasons_update_seasons_update_seasons_update_message %] [% text:add %]</button>
                    <div class="mb-4">
                        <label class="form-label">[% text:seasons_update_seasons_update_seasons_update_seasons_update_seasons_update_message %]</label>
                        <select id="rewardToggle2" name="has_reward" class="form-select">
                            <option value="0"
                                [% server:extended_extended_extended_extended_extended_extended_additional_value_get_seasons %]
                                >[% text:no %]</option>
                            <option value="1"
                                [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_get_seasons %]
                                >[% text:yes %]</option>
                        </select>
                    </div>

                    <div id="rewardSection2" style="display:
                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_seasons %]
                        ;">

                        [% server:prepare_servers_json %]
                        <div id="server-list2" class="mb-4">

                            [% server:loop_foreach_servers_json_as_s_index_server %]
                                <div class="card p-4 mb-4 server-item" data-index="
                                    [% server:value_s_index %]
                                    ">
                                    <div class="mb-2 d-flex justify-content-between">
                                        <strong>[% text:server %]</strong>
                                        <button type="button" class="btn btn-sm btn-icon btn-light-danger remove-server2" title="[% text:remove_title %]" aria-label="[% text:remove_title %]"><i data-feather="trash-2"></i></button>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">[% text:server %] [% text:select_alternate %]</label>
                                        <select name="servers[
                                            [% server:value_s_index_primary %]
                                            ][id]" class="form-select">

                                            [% server:loop_foreach_plugin_servers_as_srv %]
                                                <option value="
                                                    [% server:value_srv %]
                                                    "
                                                    [% server:value_srv_primary %]
                                                    >
                                                    [% server:value_srv_secondary %]
                                                </option>

                                            [% server:end_loop_seasons_update_primary %]
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">[% text:schedules_update_message %]</label>
                                        <ul class="list-group sortable-commands mb-2" id="commands-
                                            [% server:value_s_index_secondary %]
                                            ">

                                            [% server:loop_foreach_server_commands_as_c_index_cmd %]
                                                <li class="list-group-item d-flex gap-2 bg-light-info align-items-center">
                                                    <input type="text" name="servers[
                                                        [% server:value_s_index_alternate %]
                                                        ][commands][
                                                        [% server:value_c_index %]
                                                        ][cmd]" class="form-control" value="
                                                        [% server:value_cmd %]
                                                        " placeholder="/give &#37;player&#37; diamond 1">
                                                    <input type="text" name="servers[
                                                        [% server:value_s_index_additional %]
                                                        ][commands][
                                                        [% server:value_c_index_primary %]
                                                        ][desc]" class="form-control" value="
                                                        [% server:value_cmd_primary %]
                                                        " placeholder="[% text:description %]">
                                                    <button type="button" class="btn btn-sm btn-icon btn-light-danger remove-command" title="[% text:delete %]" aria-label="[% text:delete %]"><i data-feather="trash-2"></i></button>
                                                </li>

                                            [% server:end_loop_seasons_update_secondary %]
                                        </ul>
                                        <button type="button" class="btn btn-sm btn-light add-command" data-server="
                                            [% server:value_s_index_extended %]
                                            ">[% text:command_tertiary %] [% text:add %]</button>
                                    </div>
                                </div>

                            [% server:end_loop_seasons_update_alternate %]
                        </div>
                        <button type="button" id="add-server2" class="btn btn-sm btn-primary mb-4">[% text:server_secondary %] [% text:add %]</button>
                        <input type="hidden" name="servers_json" id="servers_json2">
                    </div>

                
[% server:community_season_editor %]
</div>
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

    [% script "Scripts/Seasons/seasons_update.php" bundle="runtime" %]

    [% script "Scripts/Seasons/seasons_update.php" bundle="initialize" %]

    [% script "Scripts/Seasons/seasons_update.php" bundle="data_table" %]

[% server:end_if_seasons_update_primary %]
