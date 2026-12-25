[% script "Scripts/Crates/crates_update.php" bundle="runtime" %]

[% script "Scripts/Crates/crates_update.php" bundle="drawer_runtime" %]

<div id="drawer_crates_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'1100px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:update_tertiary %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_crates_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" data-crate-reward-scope style="max-height: calc(100vh - 150px);">

            [% server:if_crate %]
                <div class="alert alert-light-danger mb-0">[% text:not_found_secondary %]</div>

            [% server:else_crates_update %]
                <form id="cratesUpdateForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="
                        [% server:value_crate %]
                        ">
                    <input type="hidden" name="remove_cover_image" value="0" data-cover-remove-input>

                    [% server:prepare_cover_preview %]
                    <div class="border rounded p-4 mb-3 card col-12">
                        <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-crates-update" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#genel-crates-update" role="tab">
                                    [% text:general %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#fiyat-crates-update" role="tab">
                                    [% text:crates_update_message %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#reward-crates-update" role="tab">
                                    [% text:rewards %]
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#limit-crates-update" role="tab">
                                    [% text:crates_update_message_alternate %]
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="genel-crates-update" role="tabpanel">
                                <div class="row g-4 d-flex align-items-center">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">[% text:name %]</label>
                                            <input type="text" class="form-control" name="name" value="
                                                [% server:value_crate_primary %]
                                                ">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">[% text:crates_update_message_secondary %]</label>
                                            <input type="color" class="form-control form-control-color" name="color" value="
                                                [% server:value_crate_secondary %]
                                                ">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group row mb-6 d-flex justify-content-end">
                                            <div class="col-sm-10 mt-6">
                                                <div id="image_input_crates_update_
                                                    [% server:value_crate_alternate %]
                                                    "
                                                    class="image-input image-input-outline"
                                                    style="width:100%;"
                                                    data-zonely-image-input="true"
                                                    data-crate-cover-input
                                                    data-initial-image="
                                                    [% server:value_cover_preview %]
                                                    "
                                                    data-empty-image="/Files/Assets/media/svg/avatars/blank.svg">
                                                    <div class="image-input-wrapper d-flex align-items-center bg-light"
                                                        style="width: 100%; background-image: url('
                                                        [% server:value_cover_preview_primary %]
                                                        '); background-size: cover; background-position: center;"></div>
                                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                        data-zonely-image-input-action="change">
                                                        <i class="fa fa-edit"></i>
                                                        <input type="file" name="cover_image" accept="image/*" hidden />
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="fiyat-crates-update" role="tabpanel">
                                <div class="mb-3">
                                    <label class="form-label">[% text:advertising_package_update_message %]</label>
                                    <select class="form-control crate-pricing-type" name="pricing_type">
                                        <option value="FREE"
                                            [% server:value_crate_additional %]
                                            >[% text:free %]</option>
                                        <option value="PAID"
                                            [% server:value_crate_extended %]
                                            >[% text:advertising_package_update_message_alternate %]</option>
                                    </select>
                                </div>
                                <div class="mb-3 crate-price-wrap
                                    [% server:value_crate_fallback %]
                                    ">
                                    <label>[% text:price %]</label>
                                    <input type="number" step="0.01" min="0" class="form-control crate-price-input" name="price_amount" value="
                                        [% server:value_crate_final %]
                                        ">
                                </div>
                            </div>

                            <div class="tab-pane fade" id="reward-crates-update" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h5 class="mb-1">[% text:rewards %]</h5>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-light-primary" data-crate-reward-add>[% text:add_secondary %]</button>
                                </div>

                                <template data-crate-reward-template>
                                    <div class="crate-reward-item p-4 mb-4">
                                        <div class="row g-4 align-items-end">
                                            <div class="col-md-1 text-center">
                                                <button type="button" class="btn btn-icon btn-light crate-reward-handle"><i class="fa fa-bars"></i></button>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                                <select class="form-select crate-reward-type" data-field="type">
                                                    <option value="CREDIT">[% text:credit %]</option>
                                                    <option value="PRODUCT">[% text:product %]</option>
                                                    <option value="COMMAND">[% text:command_alternate %]</option>
                                                    <option value="PASS">[% text:crates_update_message_additional %]</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 crate-reward-credit-wrap">
                                                <label class="form-label">[% text:credit_amount %]</label>
                                                <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" placeholder="[% text:credit %]">
                                            </div>
                                            <div class="col-md-4 crate-reward-product-wrap d-none">
                                                <label class="form-label">[% text:product_select %]</label>
                                                <select class="form-select" data-field="product_id">
                                                    <option value="">[% text:product_select %]</option>

                                                    [% server:prepare_visited_products_update_template %]
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">[% text:crates_update_message_extended %]</label>
                                                <input type="number" step="0.01" min="0" class="form-control" data-field="chance" placeholder="[% text:crates_update_message_variant %]" value="1">
                                            </div>
                                            <div class="col-md-2 text-end">
                                                <button type="button" class="btn btn-light-danger" data-crate-reward-remove>[% text:remove_title %]</button>
                                            </div>
                                        </div>
                                        <div class="row g-4 crate-reward-variant-row crate-reward-variant-wrap d-none">
                                            <div class="col-md-4 offset-md-4">
                                                <label class="form-label">[% text:sub_product %]</label>
                                                <select class="form-select" data-field="product_variant" disabled>
                                                    <option value="">[% text:sub_product_select %]</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="crate-reward-command-wrap d-none mt-4">
                                            <input type="hidden" data-field="servers_json" value="[]">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-light-primary" data-crate-command-server-add>[% text:server_add %]</button>
                                            </div>
                                            <div class="crate-command-server-list d-flex flex-column gap-3"></div>
                                        </div>
                                    </div>
                                </template>

                                <div data-crate-reward-list>

                                    [% server:if_empty_rewards %]
                                        <div class="crate-reward-item p-4 mb-4">
                                            <div class="row g-4 align-items-end">
                                                <div class="col-md-1 text-center">
                                                    <button type="button" class="btn btn-icon btn-light crate-reward-handle"><i class="fa fa-bars"></i></button>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                                    <select class="form-select crate-reward-type" data-field="type">
                                                        <option value="CREDIT">[% text:credit %]</option>
                                                        <option value="PRODUCT">[% text:product %]</option>
                                                        <option value="COMMAND">[% text:command_alternate %]</option>
                                                        <option value="PASS">[% text:crates_update_message_additional %]</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 crate-reward-credit-wrap">
                                                    <label class="form-label">[% text:credit_amount %]</label>
                                                    <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" placeholder="[% text:credit %]">
                                                </div>
                                                <div class="col-md-4 crate-reward-product-wrap d-none">
                                                    <label class="form-label">[% text:product_select %]</label>
                                                    <select class="form-select" data-field="product_id">
                                                        <option value="">[% text:product_select %]</option>

                                                        [% server:prepare_visited_products_empty %]
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">[% text:crates_update_message_extended %]</label>
                                                    <input type="number" step="0.01" min="0" class="form-control" data-field="chance" placeholder="[% text:crates_update_message_variant %]" value="1">
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <button type="button" class="btn btn-light-danger" data-crate-reward-remove>[% text:remove_title %]</button>
                                                </div>
                                            </div>
                                            <div class="row g-4 crate-reward-variant-row crate-reward-variant-wrap d-none">
                                                <div class="col-md-4 offset-md-4">
                                                    <label class="form-label">[% text:sub_product %]</label>
                                                    <select class="form-select" data-field="product_variant" disabled>
                                                        <option value="">[% text:sub_product_select %]</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="crate-reward-command-wrap d-none mt-4">
                                                <input type="hidden" data-field="servers_json" value="[]">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-light-primary" data-crate-command-server-add>[% text:server_add %]</button>
                                                </div>
                                                <div class="crate-command-server-list d-flex flex-column gap-3"></div>
                                            </div>
                                        </div>

                                    [% server:else_crates_update_primary %]

                                        [% server:loop_foreach_rewards_as_reward %]

                                            [% server:prepare_reward_type %]
                                            <div class="crate-reward-item p-4 mb-4">
                                                <div class="row g-4 align-items-end">
                                                    <div class="col-md-1 text-center">
                                                        <button type="button" class="btn btn-icon btn-light crate-reward-handle"><i class="fa fa-bars"></i></button>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">[% text:crates_update_message_tertiary %]</label>
                                                        <select class="form-select crate-reward-type" data-field="type">
                                                            <option value="CREDIT"
                                                                [% server:value_is_credit %]
                                                                >[% text:credit %]</option>
                                                            <option value="PRODUCT"
                                                                [% server:value_is_product %]
                                                                >[% text:product %]</option>
                                                            <option value="COMMAND"
                                                                [% server:value_is_command %]
                                                                >[% text:command_alternate %]</option>
                                                            <option value="PASS"
                                                                [% server:value_is_pass %]
                                                                >[% text:crates_update_message_additional %]</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 crate-reward-credit-wrap
                                                        [% server:value_is_credit_primary %]
                                                        ">
                                                        <label class="form-label">[% text:credit_amount %]</label>
                                                        <input type="number" step="0.01" min="0" class="form-control" data-field="credit_amount" value="
                                                            [% server:value_reward %]
                                                            "
                                                            [% server:value_is_credit_secondary %]
                                                            >
                                                    </div>
                                                    <div class="col-md-4 crate-reward-product-wrap
                                                        [% server:value_is_product_primary %]
                                                        ">
                                                        <label class="form-label">[% text:product_select %]</label>
                                                        <select class="form-select" data-field="product_id"
                                                            [% server:value_is_product_secondary %]
                                                            >
                                                            <option value="">[% text:product_select %]</option>

                                                            [% server:prepare_visited_products_selected %]
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">[% text:crates_update_message_extended %]</label>
                                                        <input type="number" step="0.01" min="0" class="form-control" data-field="chance" value="
                                                            [% server:value_reward_primary %]
                                                            ">
                                                    </div>
                                                    <div class="col-md-2 text-end">
                                                        <button type="button" class="btn btn-light-danger" data-crate-reward-remove>[% text:remove_title %]</button>
                                                    </div>
                                                </div>
                                                <div class="row g-4 crate-reward-variant-row crate-reward-variant-wrap
                                                    [% server:value_show_reward_variant %]
                                                    ">
                                                    <div class="col-md-4 offset-md-4">
                                                        <label class="form-label">[% text:sub_product %]</label>
                                                        <select class="form-select" data-field="product_variant" data-selected-value="
                                                            [% server:value_reward_variant %]
                                                            "
                                                            [% server:value_show_reward_variant_primary %]
                                                            >
                                                            <option value="">[% text:sub_product_select %]</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="crate-reward-command-wrap
                                                    [% server:value_is_command_primary %]
                                                    mt-4">
                                                    <input type="hidden" data-field="servers_json" value="
                                                        [% server:value_reward_servers_json %]
                                                        "
                                                        [% server:value_is_command_secondary %]
                                                        >
                                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                                        <div>
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-light-primary" data-crate-command-server-add>[% text:server_add %]</button>
                                                    </div>
                                                    <div class="crate-command-server-list d-flex flex-column gap-3"></div>
                                                </div>
                                            </div>

                                        [% server:end_loop_crates_update %]

                                    [% server:end_if_crates_update %]
                                </div>
                            </div>

                            <div class="tab-pane fade" id="limit-crates-update" role="tabpanel">
                                <div class="mb-3">
                                    <label>[% text:crates_update_message_other %]</label>
                                    <input type="text" class="form-control" name="open_interval" value="
                                        [% server:value_crate_detail %]
                                        " placeholder="[% text:crates_update_message_fallback %]">
                                </div>
                                <div class="mb-3">
                                    <label>[% text:crates_update_crates_update_message %]</label>
                                    <input type="number" step="1" min="0" class="form-control" name="usage_limit" value="
                                        [% server:value_crate_summary %]
                                        ">
                                    [% text:unlimited_alternate %]
                                </div>
                            </div>
                        </div>
                    </div>
                    [% server:value_csrf %]
                </form>

            [% server:end_if_crates_update_primary %]
        </div>

        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

            [% server:if_crate_primary %]
                <div class="d-flex gap-3">
                    <button type="submit" form="cratesUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>

            [% server:end_if_crates_update_secondary %]
        </div>
    </div>
</div>

[% server:if_crate_secondary %]

    [% script "Scripts/Crates/crates_update.php" bundle="form_submit" %]

[% server:end_if_crates_update_alternate %]
