[% script "Scripts/Dailychests/dailychests_update.php" bundle="runtime" %]

[% script "Scripts/Dailychests/dailychests_update.php" bundle="drawer_runtime" %]

<div id="drawer_dailychests_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'1100px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:update_variant %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_dailychests_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" data-dailychest-reward-scope style="max-height: calc(100vh - 150px);">

            [% server:if_daily_chest %]
                <div class="alert alert-light-danger mb-0">[% text:not_found_tertiary %]</div>

            [% server:else_dailychests_update %]
                <form id="dailychestsUpdateForm" action="" method="post">
                    <input type="hidden" name="id" value="
                        [% server:value_daily_chest %]
                        ">

                    <div class="border rounded p-4 mb-3 card col-12">
                        <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-dailychests-update" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#genel-dailychests-update" role="tab">
                                    [% text:general %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#fiyat-dailychests-update" role="tab">
                                    [% text:crates_update_message %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#reward-dailychests-update" role="tab">
                                    [% text:rewards %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#gosterim-dailychests-update" role="tab">
                                    [% text:view_alternate %]
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="genel-dailychests-update" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">[% text:name_secondary %]</label>
                                            <input type="text" class="form-control" name="name" value="
                                                [% server:value_daily_chest_primary %]
                                                ">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="alert alert-light-primary mb-0">[% text:user_by_a %]</div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="fiyat-dailychests-update" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">[% text:advertising_package_update_message %]</label>
                                    <select class="form-control dailychest-pricing-type" name="pricing_type">
                                        <option value="FREE"
                                            [% server:value_daily_chest_secondary %]
                                            >[% text:free %]</option>
                                        <option value="PAID"
                                            [% server:value_daily_chest_alternate %]
                                            >[% text:advertising_package_update_message_alternate %]</option>
                                    </select>
                                </div>
                                <div class="mb-3 dailychest-price-wrap
                                    [% server:value_daily_chest_additional %]
                                    ">
                                    <label class="form-label">[% text:dailychests_update_message %]</label>
                                    <input type="number" step="0.01" min="0" class="form-control dailychest-price-input" name="price_amount" value="
                                        [% server:value_daily_chest_extended %]
                                        ">
                                </div>
                            </div>

                            <div class="tab-pane fade" id="reward-dailychests-update" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h5 class="mb-1">[% text:rewards %]</h5>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-light-primary" data-dailychest-reward-add>[% text:add_secondary %]</button>
                                </div>

                                <template data-dailychest-reward-template>
                                    <div class="dailychest-reward-item p-4 mb-4">
                                        <div class="row g-4 align-items-end">
                                            <div class="col-md-1 text-center">
                                                <button type="button" class="btn btn-icon btn-light dailychest-reward-handle"><i class="fa fa-bars"></i></button>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                                <select class="form-select dailychest-reward-type" data-field="type">
                                                    <option value="CREDIT">[% text:credit %]</option>
                                                    <option value="PRODUCT">[% text:product %]</option>
                                                    <option value="COMMAND">[% text:command_alternate %]</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 dailychest-reward-credit-wrap">
                                                <label class="form-label">[% text:credit_amount %]</label>
                                                <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" placeholder="[% text:credit %]">
                                            </div>
                                            <div class="col-md-4 dailychest-reward-product-wrap d-none">
                                                <label class="form-label">[% text:product_select %]</label>
                                                <select class="form-select" data-field="product_id">
                                                    <option value="">[% text:product_select %]</option>

                                                    [% server:prepare_visited_products_template %]
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">[% text:dailychests_update_message_alternate %]</label>
                                                <input type="number" step="0.01" min="0" class="form-control" data-field="chance" placeholder="[% text:crates_update_message_variant %]" value="1">
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <button type="button" class="btn btn-light-danger" data-dailychest-reward-remove>[% text:remove_title %]</button>
                                            </div>
                                        </div>
                                        <div class="row g-4 dailychest-reward-variant-row dailychest-reward-variant-wrap d-none">
                                            <div class="col-md-4 offset-md-4">
                                                <label class="form-label">[% text:sub_product %]</label>
                                                <select class="form-select" data-field="product_variant" disabled>
                                                    <option value="">[% text:sub_product_select %]</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="dailychest-reward-command-wrap d-none mt-4">
                                            <input type="hidden" data-field="servers_json" value="[]">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div></div>
                                                <button type="button" class="btn btn-sm btn-light-primary" data-dailychest-command-server-add>[% text:server_add %]</button>
                                            </div>
                                            <div class="dailychest-command-server-list d-flex flex-column gap-3"></div>
                                        </div>
                                    </div>
                                </template>

                                <div data-dailychest-reward-list>

                                    [% server:loop_foreach_rewards_as_index_reward %]

                                        [% server:prepare_reward_type %]
                                        <div class="dailychest-reward-item p-4 mb-4" data-index="
                                            [% server:value_index %]
                                            ">
                                            <div class="row g-4 align-items-end">
                                                <div class="col-md-1 text-center">
                                                    <button type="button" class="btn btn-icon btn-light dailychest-reward-handle"><i class="fa fa-bars"></i></button>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                                    <select class="form-select dailychest-reward-type" data-field="type" name="rewards[
                                                        [% server:value_index_primary %]
                                                        ][type]">
                                                        <option value="CREDIT"
                                                            [% server:value_is_credit %]
                                                            >[% text:credit %]</option>
                                                        <option value="PRODUCT"
                                                            [% server:value_is_product %]
                                                            >[% text:product %]</option>
                                                        <option value="COMMAND"
                                                            [% server:value_is_command %]
                                                            >[% text:command_alternate %]</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 dailychest-reward-credit-wrap
                                                    [% server:value_is_credit_primary %]
                                                    ">
                                                    <label class="form-label">[% text:credit_amount %]</label>
                                                    <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" name="rewards[
                                                        [% server:value_index_secondary %]
                                                        ][credit_amount]" value="
                                                        [% server:value_reward %]
                                                        "
                                                        [% server:value_is_credit_secondary %]
                                                        >
                                                </div>
                                                <div class="col-md-4 dailychest-reward-product-wrap
                                                    [% server:value_is_product_primary %]
                                                    ">
                                                    <label class="form-label">[% text:product_select %]</label>
                                                    <select class="form-select" data-field="product_id" name="rewards[
                                                        [% server:value_index_alternate %]
                                                        ][product_id]"
                                                        [% server:value_is_product_secondary %]
                                                        >
                                                        <option value="">[% text:product_select %]</option>

                                                        [% server:prepare_visited_products %]
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">[% text:dailychests_update_message_alternate %]</label>
                                                    <input type="number" step="0.01" min="0" class="form-control" data-field="chance" name="rewards[
                                                        [% server:value_index_additional %]
                                                        ][chance]" value="
                                                        [% server:value_reward_primary %]
                                                        ">
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <button type="button" class="btn btn-light-danger" data-dailychest-reward-remove>[% text:remove_title %]</button>
                                                </div>
                                            </div>
                                            <div class="row g-4 dailychest-reward-variant-row dailychest-reward-variant-wrap
                                                [% server:value_show_reward_variant %]
                                                ">
                                                <div class="col-md-4 offset-md-4">
                                                    <label class="form-label">[% text:sub_product %]</label>
                                                    <select class="form-select" data-field="product_variant" name="rewards[
                                                        [% server:value_index_extended %]
                                                        ][product_variant]" data-selected-value="
                                                        [% server:value_reward_variant %]
                                                        "
                                                        [% server:value_show_reward_variant_primary %]
                                                        >
                                                        <option value="">[% text:sub_product_select %]</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="dailychest-reward-command-wrap
                                                [% server:value_is_command_primary %]
                                                mt-4">
                                                <input type="hidden" data-field="servers_json" name="rewards[
                                                    [% server:value_index_fallback %]
                                                    ][servers_json]" value="
                                                    [% server:value_reward_servers_json %]
                                                    "
                                                    [% server:value_is_command_secondary %]
                                                    >
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div></div>
                                                    <button type="button" class="btn btn-sm btn-light-primary" data-dailychest-command-server-add>[% text:server_add %]</button>
                                                </div>
                                                <div class="dailychest-command-server-list d-flex flex-column gap-3"></div>
                                            </div>
                                        </div>

                                    [% server:end_loop_dailychests_update %]
                                </div>
                            </div>

                            <div class="tab-pane fade" id="gosterim-dailychests-update" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label d-block">[% text:show_secondary %]</label>
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="show_history" value="0">
                                            <input class="form-check-input" type="checkbox" name="show_history" value="1"
                                                [% server:value_daily_chest_fallback %]
                                                >
                                            <span class="form-check-label ms-3">[% text:latest_show %]</span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label d-block">[% text:latest_information %]</label>
                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                            <input type="hidden" name="show_last_opened" value="0">
                                            <input class="form-check-input" type="checkbox" name="show_last_opened" value="1"
                                                [% server:value_daily_chest_final %]
                                                >
                                            <span class="form-check-label ms-3">[% text:latest_show_alternate %]</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    [% server:value_csrf %]
                </form>

            [% server:end_if_dailychests_update %]
        </div>

        [% server:if_daily_chest_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="dailychestsUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_dailychests_update_primary %]
    </div>
</div>

[% script "Scripts/Dailychests/dailychests_update.php" bundle="form_submit" %]
