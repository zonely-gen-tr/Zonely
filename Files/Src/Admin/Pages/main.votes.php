[% server:prepare_csrf %]

[% script "Scripts/Pages/main.votes.php" bundle="runtime" %]

<div class="card shadow-sm mb-8">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_main_votes_message %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <button class="btn btn-light-info" id="drawer_votes_site_add_button">[% text:admin_main_general_settings_message %] [% text:add %]</button>
                <button class="btn btn-light-primary" id="drawer_votes_settings_button">[% text:settings_alternate %]</button>
                <button id="deleteSelectedVoteSitesBtn" class="btn btn-light-danger d-none">[% text:selected_delete %]</button>
                <button id="saveVoteSitesOrderBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="voteSitesSearch" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="voteSitesTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;"></th>
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="selectAllVoteSitesCheckbox" />
                        </div>
                    </th>
                    <th class="min-w-220px">[% text:admin_main_general_settings_message %]</th>
                    <th class="min-w-200px">[% text:reward %]</th>
                    <th class="min-w-160px">[% text:admin_main_votes_message_alternate %]</th>
                    <th class="min-w-150px">[% text:status %]</th>
                    <th class="min-w-180px">[% text:admin_main_bettings_message_alternate %]</th>
                    <th class="min-w-180px text-end">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600 align-middle"></tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm mt-8">
    <div class="card-header">
        <h3 class="card-title">[% text:admin_main_votes_message_secondary %] <span class="text-muted fs-7 ms-2">(
                [% server:value_supported_vote_sites %]
                )</span></h3>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">

            [% server:loop_foreach_supported_vote_sites_as_supported_vote_site %]
                <span class="votes-mini-badge">
                    [% server:value_supported_vote_site %]
                </span>

            [% server:end_loop_admin_main_votes %]
        </div>
    </div>
</div>

<div class="modal fade" id="voteLogsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:admin_main_votes_message_tertiary %]</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-row-bordered align-middle mb-0">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th>[% text:user %]</th>
                                <th>[% text:admin_main_general_settings_message %]</th>
                                <th>[% text:reward %]</th>
                                <th>[% text:admin_main_votes_message_alternate %]</th>
                                <th>[% text:date %]</th>
                            </tr>
                        </thead>
                        <tbody id="voteLogsBody">
                            <tr><td colspan="5" class="text-center text-muted py-8">[% text:registration_not_found %]</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="votesSettingsForm" action="" method="post">
    <div id="drawer_votes_settings"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_votes_settings_button"
        data-zonely-drawer-close="#drawer_votes_settings_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '640px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_votes_message_additional %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_votes_settings_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
                <div class="row g-6">
                    <div class="col-12">
                        <label class="form-label">[% text:admin_main_votes_user %]</label>
                        <input type="number" class="form-control" name="top_players_count" min="1" max="50" value="
                            [% server:value_vote_settings %]
                            ">
                    </div>
                    <div class="col-12">
                        <label class="form-label d-block">[% text:admin_main_votes_show %]</label>
                        <div class="form-check form-switch form-check-custom form-check-solid mt-2">
                            <input class="form-check-input" type="checkbox" name="show_rewards" value="1"
                                [% server:value_vote_settings_primary %]
                                >
                            <span class="form-check-label ms-3">[% text:active_show %]</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <div class="d-flex gap-3">
                    [% server:value_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:save %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

<form id="voteSiteCreateForm" action="" method="post">
    <div id="drawer_votes_site_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_votes_site_add_button"
        data-zonely-drawer-close="#drawer_votes_site_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '900px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_votes_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_votes_site_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">
                <div class="row g-6" data-vote-reward-editor>
                    <div class="col-md-6">
                        <label class="form-label">[% text:votes_site_update_name %]</label>
                        <input type="text" class="form-control" name="name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">[% text:status %]</label>
                        <select class="form-select" name="is_enabled">
                            <option value="1">[% text:active %]</option>
                            <option value="0">[% text:inactive %]</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">[% text:description %]</label>
                        <input type="text" class="form-control" name="description">
                    </div>
                    <div class="col-12">
                        <label class="form-label">[% text:url_additional %]</label>
                        <input type="text" class="form-control" name="url_template">
                    </div>

                    <div class="col-12">
                        <div class="crate-reward-item p-4 mb-0" data-vote-reward-row>
                            <div class="row g-4 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                    <select class="form-select crate-reward-type" name="reward_type" data-vote-reward-type>
                                        <option value="CREDIT">[% text:credit %]</option>
                                        <option value="PRODUCT">[% text:product %]</option>
                                        <option value="COMMAND">[% text:command_alternate %]</option>
                                    </select>
                                </div>
                                <div class="col-md-3 crate-reward-credit-wrap" data-vote-reward-credit-wrap>
                                    <label class="form-label">[% text:credit_amount %]</label>
                                    <input type="number" step="0.01" min="0.01" class="form-control" name="reward_amount" value="10">
                                </div>
                                <div class="col-md-4 crate-reward-product-wrap d-none" data-vote-reward-product-wrap>
                                    <label class="form-label">[% text:product_select %]</label>
                                    <select class="form-select" name="product_id" data-vote-reward-product>
                                        <option value="">[% text:product_select %]</option>

                                        [% server:prepare_visited_vote_products_create %]
                                    </select>
                                </div>
                            </div>
                            <div class="row g-4 crate-reward-variant-row crate-reward-variant-wrap d-none" data-vote-reward-product-variant-wrap>
                                <div class="col-md-4 offset-md-3">
                                    <label class="form-label">[% text:sub_product %]</label>
                                    <select class="form-select" name="product_variant" data-vote-reward-product-variant disabled>
                                        <option value="">[% text:sub_product_select %]</option>
                                    </select>
                                </div>
                            </div>
                            <div class="crate-reward-command-wrap d-none mt-4" data-vote-reward-command-wrap>
                                <input type="hidden" name="reward_servers_json" value="[]" data-vote-command-json>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div></div>
                                    <button type="button" class="btn btn-sm btn-light-primary" data-vote-command-server-add>[% text:server_add %]</button>
                                </div>
                                <div class="vote-command-server-list d-flex flex-column gap-3" data-vote-command-list></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">[% text:votes_site_update_message %]</label>
                        <select class="form-select" name="delay_mode">
                            <option value="INTERVAL">[% text:duration_tertiary %]</option>
                            <option value="DAILY">[% text:votes_site_update_message_alternate %]</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">[% text:duration_additional %]</label>
                        <input type="number" class="form-control" name="delay_minutes" min="0" value="720">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">[% text:votes_site_update_message_secondary %]</label>
                        <input type="time" class="form-control" name="reset_time" value="00:00">
                    </div>

                    <input type="hidden" name="verify_type" value="AUTO">
                    <input type="hidden" name="verify_url" value="">
                    <input type="hidden" name="verify_success_value" value="">
                    <input type="hidden" name="verify_json_path" value="">
                    <input type="hidden" name="secret_key" value="">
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

<div id="votes-site-update-container"></div>

[% script "Scripts/Pages/main.votes.php" bundle="data_table" %]
