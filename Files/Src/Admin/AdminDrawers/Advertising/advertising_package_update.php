[% script "Scripts/Advertising/advertising_package_update.php" bundle="drawer_runtime" %]

<div id="drawer_advertising_package_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'1100px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:package_update %]</a>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_advertising_package_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <i class="fa fa-times"></i>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_package %]
                <div class="alert alert-light-danger mb-0">[% text:package_not_found %]</div>

            [% server:else_advertising_package_update %]
                <form id="advertisingPackageUpdateForm" action="" method="post">
                    <input type="hidden" name="id" value="
                        [% server:value_package %]
                        ">
                    <ul class="nav nav-tabs mb-4" style="border-bottom:0px !important;">
                        <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-package-update-general">[% text:general %]</button></li>
                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-package-update-rules">[% text:domain_and %]</button></li>
                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-package-update-html">[% text:template %]</button></li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="adv-package-update-general">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">[% text:package_name %]</label>
                                    <input type="text" class="form-control" name="name" value="
                                        [% server:value_package_primary %]
                                        ">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">[% text:category %]</label>
                                    <select class="form-select" name="category_id" data-advertising-category-select>
                                        <option value="0">[% text:category_select %]</option>

                                        [% server:loop_foreach_categories_as_category %]
                                            <option value="
                                                [% server:value_category %]
                                                "
                                                [% server:value_package_secondary %]
                                                >
                                                [% server:value_category_primary %]
                                            </option>

                                        [% server:end_loop_advertising_package_update %]
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">[% text:description %]</label>
                                    <textarea class="form-control" name="description" rows="3">
                                        [% server:value_package_alternate %]
                                    </textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:advertising_package_update_message %]</label>
                                    <select class="form-select adv-pricing-type" name="pricing_type">
                                        <option value="FREE"
                                            [% server:value_pricing_type %]
                                            >[% text:free %]</option>
                                        <option value="PAID"
                                            [% server:value_pricing_type_primary %]
                                            >[% text:advertising_package_update_message_alternate %]</option>
                                    </select>
                                </div>
                                <div class="col-md-4 adv-price-wrap
                                    [% server:value_pricing_type_secondary %]
                                    ">
                                    <label class="form-label">[% text:price %]</label>
                                    <input type="number" step="0.01" min="0" class="form-control adv-price-input" name="price_amount" value="
                                        [% server:value_package_additional %]
                                        ">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:status %]</label>
                                    <label class="form-check form-switch form-check-custom form-check-solid mt-2">
                                        <input type="hidden" name="is_active" value="0">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                            [% server:value_package_extended %]
                                            >
                                        <span class="form-check-label ms-3">[% text:active %]</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="adv-package-update-rules">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <label class="form-label">[% text:advertising_package_update_message_secondary %]</label>
                                    <select class="form-select" name="slot_id" data-advertising-slot-select>
                                        <option value="0">[% text:domain_select %]</option>

                                        [% server:loop_foreach_slots_as_slot %]

                                            [% server:prepare_slot_placement %]
                                            <option value="
                                                [% server:value_slot %]
                                                "
                                                data-placement="
                                                [% server:value_slot_placement %]
                                                "
                                                data-requires-logo="
                                                [% server:value_slot_primary %]
                                                "
                                                data-requires-text="
                                                [% server:value_slot_secondary %]
                                                "
                                                data-allow-background-image="
                                                [% server:value_slot_alternate %]
                                                "
                                                data-allow-color="
                                                [% server:value_slot_additional %]
                                                "
                                                data-closable="
                                                [% server:value_slot_extended %]
                                                "
                                                data-background-color="
                                                [% server:value_slot_fallback %]
                                                "
                                                data-text-color="
                                                [% server:value_slot_final %]
                                                "
                                                [% server:value_package_fallback %]
                                                >
                                                [% server:value_slot_detail %]
                                                -
                                                [% server:value_placements %]
                                                /
                                                [% server:value_slot_size %]
                                            </option>

                                        [% server:end_loop_advertising_package_update_primary %]
                                    </select>
                                    <input type="hidden" name="placement" value="
                                        [% server:value_package_final %]
                                        ">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:duration_alternate %]</label>
                                    <select class="form-select adv-duration-type" name="duration_type">
                                        <option value="LIMITED"
                                            [% server:value_duration_type %]
                                            >[% text:timed %]</option>
                                        <option value="UNLIMITED"
                                            [% server:value_duration_type_primary %]
                                            >[% text:unlimited %]</option>
                                    </select>
                                </div>
                                <div class="col-md-4 adv-duration-wrap
                                    [% server:value_duration_type_secondary %]
                                    ">
                                    <label class="form-label">[% text:day %]</label>
                                    <input type="number" min="1" step="1" class="form-control" name="duration_days" value="
                                        [% server:value_package_detail %]
                                        ">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:advertising_package_update_message_tertiary %]</label>
                                    <input type="number" min="0" step="1" class="form-control" name="max_queue" value="
                                        [% server:value_package_summary %]
                                        ">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">[% text:display %]</label>
                                    <input type="number" min="0" step="1" class="form-control" name="display_limit" value="
                                        [% server:value_package_current %]
                                        ">
                                </div>
                                <div class="col-md-12">
                                    <input type="hidden" name="requires_logo" value="
                                        [% server:value_package_next %]
                                        ">
                                    <input type="hidden" name="requires_text" value="
                                        [% server:value_package_previous %]
                                        ">
                                    <input type="hidden" name="allow_background_image" value="
                                        [% server:additional_value_package %]
                                        ">
                                    <input type="hidden" name="allow_color" value="
                                        [% server:extended_additional_value_package %]
                                        ">
                                    <input type="hidden" name="closable" value="
                                        [% server:extended_extended_additional_value_package %]
                                        ">
                                    <div class="alert alert-light-info mb-0" data-slot-rule-summary>[% text:information_tertiary %]</div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">[% text:advertising_package_update_message_additional %]</label>
                                    <input type="text" class="form-control" name="preview_note" value="
                                        [% server:value_settings %]
                                        ">
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="adv-package-update-html">
                            <div class="alert alert-light-info">
                                [% text:advertising_package_update_message_extended %] <span class="fw-bolder">{{title}}</span>, <span class="fw-bolder">{{logo}}</span>, <span class="fw-bolder">{{url}}</span>, <span class="fw-bolder">{{background}}</span>, <span class="fw-bolder">{{backgroundStyle}}</span>, <span class="fw-bolder">{{bgColor}}</span>, <span class="fw-bolder">{{textColor}}</span>, <span class="fw-bolder">{{close}}</span>, <span class="fw-bolder">{{arrow}}</span>, <span class="fw-bolder">{{cooldownDays}}</span>
                            </div>
                            <textarea class="form-control" name="html_template" rows="11" data-package-template-field>
                                [% server:extended_extended_extended_additional_value_package %]
                            </textarea>
                            <div class="mt-4" data-package-template-preview></div>
                        </div>
                    </div>
                    [% server:value_csrf %]
                </form>

            [% server:end_if_advertising_package_update %]
        </div>

        [% server:if_package_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="advertisingPackageUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_advertising_package_update_primary %]
    </div>
</div>

[% server:if_package_secondary %]

    [% script "Scripts/Advertising/advertising_package_update.php" bundle="form_submit" %]

[% server:end_if_advertising_package_update_secondary %]
