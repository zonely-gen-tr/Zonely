<form id="
    [% server:value_form_id %]
    " action="" method="post" enctype="multipart/form-data" autocomplete="off">
    <div
        id="
        [% server:value_drawer_id %]
        "
        class="bg-white drawer drawer-end ze-admin-drawer ze-variant-drawer"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-close="#
        [% server:value_drawer_id_primary %]
        _close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'350px', 'md':'800px'}"
        >
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 me-1 lh-1">[% text:variants_update_edit %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light" id="
                        [% server:value_drawer_id_secondary %]
                        _close" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y">
                <div class="mb-8">
                    <h4 class="fw-bolder mb-5">[% text:information_fallback %]</h4>
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label class="form-label required" for="variant_edit_name_
                                [% server:value_variant_id %]
                                ">[% text:variant_name %]</label>
                            <input
                                type="text"
                                id="variant_edit_name_
                                [% server:value_variant_id_primary %]
                                "
                                name="name"
                                class="form-control"
                                value="
                                [% server:value_get_variants %]
                                "
                                placeholder="[% text:package_alternate %]"
                                required
                                >
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="variant_edit_identifier_
                                [% server:value_variant_id_secondary %]
                                ">[% text:variant_code %]</label>
                            <input
                                type="text"
                                id="variant_edit_identifier_
                                [% server:value_variant_id_alternate %]
                                "
                                name="identifier"
                                class="form-control"
                                value="
                                [% server:value_get_variants_primary %]
                                "
                                placeholder="[% _("paket_secimi") %]"
                                required
                                >
                        </div>
                    </div>
                </div>

                <div class="separator my-8"></div>

                <div class="mb-8 ze-variant-type-section">
                    <h4 class="fw-bolder mb-5 ze-variant-type-title">[% text:variant_type %]</h4>
                    <div class="d-flex flex-wrap gap-3 ze-variant-type-picker">
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input variant-edit-type" type="radio" name="type" value="dropdown" id="
                                [% server:value_type_name %]
                                _dropdown"
                                [% server:value_type %]
                                >
                            <label class="form-check-label" for="
                                [% server:value_type_name_primary %]
                                _dropdown">[% text:variants_copy_message %]</label>
                        </div>
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input variant-edit-type" type="radio" name="type" value="text" id="
                                [% server:value_type_name_secondary %]
                                _text"
                                [% server:value_type_primary %]
                                >
                            <label class="form-check-label" for="
                                [% server:value_type_name_alternate %]
                                _text">[% text:text %]</label>
                        </div>
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input variant-edit-type" type="radio" name="type" value="number" id="
                                [% server:value_type_name_additional %]
                                _number"
                                [% server:value_type_secondary %]
                                >
                            <label class="form-check-label" for="
                                [% server:value_type_name_extended %]
                                _number">[% text:numeric %]</label>
                        </div>
                    </div>
                </div>

                <div class="variant-options-section 
                    [% server:value_type_alternate %]
                    " id="
                    [% server:value_section_id %]
                    ">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-5">
                        <h4 class="fw-bolder mb-0">[% text:variant_options %]</h4>
                        <button type="button" class="btn btn-sm btn-light variant-edit-add-option">[% text:add_variant %]</button>
                    </div>
                    <div class="variant-options-list" id="
                        [% server:value_list_id %]
                        ">

                        [% server:loop_foreach_variant_options_as_option %]
                            <div class="variant-option-row border-bottom pb-5 mb-5">
                                <div class="row g-3 align-items-end">
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-sm btn-icon btn-light variant-option-drag" title="[% text:variants_copy_message_alternate %]" aria-label="[% text:variants_copy_message_alternate %]"><i data-feather="menu"></i></button>
                                    </div>
                                    <div class="col-md">
                                        <label class="form-label">[% text:variants_copy_name %]</label>
                                        <input type="text" name="option_name[]" class="form-control variant-option-name" value="
                                            [% server:value_option %]
                                            " placeholder="[% text:package_secondary %]" required>
                                    </div>
                                    <div class="col-md">
                                        <label class="form-label">[% text:code_secondary %]</label>
                                        <input type="text" name="option_value[]" class="form-control variant-option-value" value="
                                            [% server:value_option_primary %]
                                            " placeholder="[% _("baslangic_paketi") %]" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">[% text:price_extended %]</label>
                                        <div class="input-group">
                                            <input type="number" name="option_price[]" class="form-control text-end" value="
                                                [% server:value_option_secondary %]
                                                " step="0.01">
                                            <span class="input-group-text">+ / -</span>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-sm btn-icon btn-light-danger delete-option" title="[% text:delete %]" aria-label="[% text:delete %]"><i data-feather="trash-2"></i></button>
                                    </div>
                                </div>
                            </div>

                        [% server:end_loop_variants_update %]
                    </div>
                </div>
            </div>

            <input type="hidden" name="id" value="
                [% server:value_variant_id_additional %]
                ">
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger variant-edit-cancel" id="
                    [% server:value_drawer_id_alternate %]
                    _cancel">[% text:close %]</button>
                [% server:value_csrf %]
                <button type="submit" class="btn btn-light">[% text:update_alternate %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Variants/variants_update.php" bundle="data_table" %]
