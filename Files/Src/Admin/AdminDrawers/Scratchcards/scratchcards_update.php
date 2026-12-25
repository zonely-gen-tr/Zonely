[% script "Scripts/Scratchcards/scratchcards_update.php" bundle="runtime" %]

[% script "Scripts/Scratchcards/scratchcards_update.php" bundle="drawer_runtime" %]

<div id="drawer_scratchcards_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'1100px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:scratchcards_update_update %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_scratchcards_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" data-scratchcard-reward-scope style="max-height: calc(100vh - 150px);">

            [% server:if_scratchcard %]
                <div class="alert alert-light-danger mb-0">[% text:not_found_variant %]</div>

            [% server:else_scratchcards_update %]
                <form id="scratchcardsUpdateForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="
                        [% server:value_scratchcard %]
                        ">
                    <div class="border rounded p-4 mb-3 card col-12">
                        <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-scratchcards-update" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#genel-scratchcards-update" role="tab">
                                    [% text:general %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#fiyat-scratchcards-update" role="tab">
                                    [% text:crates_update_message %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#reward-scratchcards-update" role="tab">
                                    [% text:rewards %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#limit-scratchcards-update" role="tab">
                                    [% text:crates_update_message_alternate %]
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="genel-scratchcards-update" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">[% text:scratchcards_update_name %]</label>
                                            <input type="text" class="form-control" name="name" value="
                                                [% server:value_scratchcard_primary %]
                                                ">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="fiyat-scratchcards-update" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">[% text:advertising_package_update_message %]</label>
                                    <select class="form-control scratchcard-pricing-type" name="pricing_type">
                                        <option value="FREE"
                                            [% server:value_scratchcard_secondary %]
                                            >[% text:free %]</option>
                                        <option value="PAID"
                                            [% server:value_scratchcard_alternate %]
                                            >[% text:advertising_package_update_message_alternate %]</option>
                                    </select>
                                </div>
                                <div class="mb-3 scratchcard-price-wrap
                                    [% server:value_scratchcard_additional %]
                                    ">
                                    <label class="form-label">[% text:scratchcards_update_message %]</label>
                                    <input type="number" step="0.01" min="0" class="form-control scratchcard-price-input" name="price_amount" value="
                                        [% server:value_scratchcard_extended %]
                                        ">
                                </div>
                            </div>

                            <div class="tab-pane fade" id="reward-scratchcards-update" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h5 class="mb-1">[% text:rewards %]</h5>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-light-primary" data-scratchcard-reward-add>[% text:add_secondary %]</button>
                                </div>

                                <template data-scratchcard-reward-template>
                                    <div class="scratchcard-reward-item p-4 mb-4">
                                        <div class="row g-4 align-items-end">
                                            <div class="col-md-1 text-center">
                                                <button type="button" class="btn btn-icon btn-light scratchcard-reward-handle"><i class="fa fa-bars"></i></button>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                                <select class="form-select scratchcard-reward-type" data-field="type">
                                                    <option value="CREDIT">[% text:credit %]</option>
                                                    <option value="PRODUCT">[% text:product %]</option>
                                                    <option value="COMMAND">[% text:command_alternate %]</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 scratchcard-reward-credit-wrap">
                                                <label class="form-label">[% text:credit_amount %]</label>
                                                <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" placeholder="[% text:credit %]">
                                            </div>
                                            <div class="col-md-4 scratchcard-reward-product-wrap d-none">
                                                <label class="form-label">[% text:product_select %]</label>
                                                <select class="form-select" data-field="product_id">
                                                    <option value="">[% text:product_select %]</option>

                                                    [% server:prepare_visited_products %]
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">[% text:crates_update_message_extended %]</label>
                                                <input type="number" step="0.01" min="0" class="form-control" data-field="chance" placeholder="[% text:crates_update_message_variant %]" value="1">
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <button type="button" class="btn btn-light-danger" data-scratchcard-reward-remove>[% text:remove_title %]</button>
                                            </div>
                                        </div>
                                        <div class="row g-4 scratchcard-reward-variant-row scratchcard-reward-variant-wrap d-none">
                                            <div class="col-md-4 offset-md-4">
                                                <label class="form-label">[% text:sub_product %]</label>
                                                <select class="form-select" data-field="product_variant" disabled>
                                                    <option value="">[% text:sub_product_select %]</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="scratchcard-reward-command-wrap d-none mt-4">
                                            <input type="hidden" data-field="servers_json" value="[]">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div></div>
                                                <button type="button" class="btn btn-sm btn-light-primary" data-scratchcard-command-server-add>[% text:server_add %]</button>
                                            </div>
                                            <div class="scratchcard-command-server-list d-flex flex-column gap-3"></div>
                                        </div>
                                    </div>
                                </template>

                                <div data-scratchcard-reward-list>

                                    [% server:if_empty_rewards %]

                                        [% server:loop_foreach_rewards_as_index_reward %]

                                            [% server:prepare_reward_type %]
                                            <div class="scratchcard-reward-item p-4 mb-4" data-index="
                                                [% server:value_index %]
                                                ">
                                                <div class="row g-4 align-items-end">
                                                    <div class="col-md-1 text-center">
                                                        <button type="button" class="btn btn-icon btn-light scratchcard-reward-handle"><i class="fa fa-bars"></i></button>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                                        <select class="form-select scratchcard-reward-type" data-field="type" name="rewards[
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
                                                    <div class="col-md-3 scratchcard-reward-credit-wrap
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
                                                    <div class="col-md-4 scratchcard-reward-product-wrap
                                                        [% server:value_is_product_primary %]
                                                        ">
                                                        <label class="form-label">[% text:product_select %]</label>
                                                        <select class="form-select" data-field="product_id" name="rewards[
                                                            [% server:value_index_alternate %]
                                                            ][product_id]"
                                                            [% server:value_is_product_secondary %]
                                                            >
                                                            <option value="">[% text:product_select %]</option>

                                                            [% server:prepare_visited_products_primary %]
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">[% text:crates_update_message_extended %]</label>
                                                        <input type="number" step="0.01" min="0" class="form-control" data-field="chance" name="rewards[
                                                            [% server:value_index_additional %]
                                                            ][chance]" value="
                                                            [% server:value_reward_primary %]
                                                            ">
                                                    </div>
                                                    <div class="col-md-2 text-end">
                                                        <button type="button" class="btn btn-light-danger" data-scratchcard-reward-remove>[% text:remove_title %]</button>
                                                    </div>
                                                </div>
                                                <div class="row g-4 scratchcard-reward-variant-row scratchcard-reward-variant-wrap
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
                                                <div class="scratchcard-reward-command-wrap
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
                                                        <button type="button" class="btn btn-sm btn-light-primary" data-scratchcard-command-server-add>[% text:server_add %]</button>
                                                    </div>
                                                    <div class="scratchcard-command-server-list d-flex flex-column gap-3"></div>
                                                </div>
                                            </div>

                                        [% server:end_loop_scratchcards_update %]

                                    [% server:end_if_scratchcards_update %]
                                </div>
                            </div>

                            <div class="tab-pane fade" id="limit-scratchcards-update" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">[% text:crates_update_message_other %]</label>
                                    <input type="text" class="form-control" name="open_interval" value="
                                        [% server:value_scratchcard_fallback %]
                                        " placeholder="[% text:crates_update_message_fallback %]">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">[% text:crates_update_crates_update_message %]</label>
                                    <input type="number" step="1" min="0" class="form-control" name="usage_limit" value="
                                        [% server:value_scratchcard_final %]
                                        ">
                                    <div class="text-muted fs-7 mt-2">[% text:unlimited_alternate %]</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    [% server:value_csrf %]
                </form>

            [% server:end_if_scratchcards_update_primary %]
        </div>

        [% server:if_scratchcard_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="scratchcardsUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_scratchcards_update_secondary %]
    </div>
</div>

[% script "Scripts/Scratchcards/scratchcards_update.php" bundle="form_submit" %]
