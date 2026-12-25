[% script "Scripts/Votes/votes_site_update.php" bundle="runtime" %]

[% script "Scripts/Votes/votes_site_update.php" bundle="drawer_runtime" %]

<div id="drawer_votes_site_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'900px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:votes_site_update_update %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_votes_site_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_site %]
                <div class="alert alert-light-danger mb-0">[% text:not_found_other %]</div>

            [% server:else_votes_site_update %]
                <form id="voteSiteUpdateForm" action="" method="post">
                    <input type="hidden" name="id" value="
                        [% server:value_site %]
                        ">

                    <div class="row g-6" data-vote-reward-editor>
                        <div class="col-md-6">
                            <label class="form-label">[% text:votes_site_update_name %]</label>
                            <input type="text" class="form-control" name="name" value="
                                [% server:value_site_primary %]
                                ">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">[% text:status %]</label>
                            <select class="form-select" name="is_enabled">
                                <option value="1"
                                    [% server:value_site_secondary %]
                                    >[% text:active %]</option>
                                <option value="0"
                                    [% server:value_site_alternate %]
                                    >[% text:inactive %]</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">[% text:description %]</label>
                            <input type="text" class="form-control" name="description" value="
                                [% server:value_site_additional %]
                                ">
                        </div>
                        <div class="col-12">
                            <label class="form-label">[% text:url_additional %]</label>
                            <input type="text" class="form-control" name="url_template" value="
                                [% server:value_site_extended %]
                                ">
                        </div>

                        <div class="col-12">
                            <div class="crate-reward-item p-4 mb-0" data-vote-reward-row>
                                <div class="row g-4 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                        <select class="form-select crate-reward-type" name="reward_type" data-vote-reward-type>
                                            <option value="CREDIT"
                                                [% server:value_vote_reward_type %]
                                                >[% text:credit %]</option>
                                            <option value="PRODUCT"
                                                [% server:value_vote_reward_type_primary %]
                                                >[% text:product %]</option>
                                            <option value="COMMAND"
                                                [% server:value_vote_reward_type_secondary %]
                                                >[% text:command_alternate %]</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 crate-reward-credit-wrap
                                        [% server:value_vote_reward_type_alternate %]
                                        " data-vote-reward-credit-wrap>
                                        <label class="form-label">[% text:credit_amount %]</label>
                                        <input type="number" step="0.01" min="0.01" class="form-control" name="reward_amount" value="
                                            [% server:value_site_fallback %]
                                            ">
                                    </div>
                                    <div class="col-md-4 crate-reward-product-wrap
                                        [% server:value_vote_reward_type_additional %]
                                        " data-vote-reward-product-wrap>
                                        <label class="form-label">[% text:product_select %]</label>
                                        <select class="form-select" name="product_id" data-vote-reward-product>
                                            <option value="">[% text:product_select %]</option>

                                            [% server:prepare_visited_vote_products_update %]
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-4 crate-reward-variant-row crate-reward-variant-wrap d-none" data-vote-reward-product-variant-wrap>
                                    <div class="col-md-4 offset-md-3">
                                        <label class="form-label">[% text:sub_product %]</label>
                                        <select class="form-select" name="product_variant" data-vote-reward-product-variant data-selected-value="
                                            [% server:value_site_final %]
                                            " disabled>
                                            <option value="">[% text:sub_product_select %]</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="crate-reward-command-wrap
                                    [% server:value_vote_reward_type_extended %]
                                    mt-4" data-vote-reward-command-wrap>
                                    <input type="hidden" name="reward_servers_json" value="
                                        [% server:value_site_detail %]
                                        " data-vote-command-json>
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

                            [% server:prepare_delay_mode %]
                            <select class="form-select" name="delay_mode">
                                <option value="INTERVAL"
                                    [% server:value_delay_mode %]
                                    >[% text:duration_tertiary %]</option>
                                <option value="DAILY"
                                    [% server:value_delay_mode_primary %]
                                    >[% text:votes_site_update_message_alternate %]</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">[% text:duration_additional %]</label>
                            <input type="number" class="form-control" name="delay_minutes" min="0" value="
                                [% server:value_site_summary %]
                                ">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">[% text:votes_site_update_message_secondary %]</label>
                            <input type="time" class="form-control" name="reset_time" value="
                                [% server:value_reset_time_value %]
                                ">
                        </div>

                        [% server:prepare_verify_type %]
                        <input type="hidden" name="verify_type" value="
                            [% server:value_verify_type %]
                            ">
                        <input type="hidden" name="verify_url" value="
                            [% server:value_site_current %]
                            ">
                        <input type="hidden" name="verify_success_value" value="
                            [% server:value_site_next %]
                            ">
                        <input type="hidden" name="verify_json_path" value="
                            [% server:value_site_previous %]
                            ">
                        <input type="hidden" name="secret_key" value="
                            [% server:additional_value_site %]
                            ">
                    </div>

                    [% server:value_csrf %]
                </form>

            [% server:end_if_votes_site_update %]
        </div>

        [% server:if_site_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="voteSiteUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_votes_site_update_primary %]
    </div>
</div>

[% script "Scripts/Votes/votes_site_update.php" bundle="form_submit" %]
