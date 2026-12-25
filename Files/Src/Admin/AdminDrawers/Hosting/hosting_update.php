[% server:if_get_id %]

    [% script "Scripts/Hosting/hosting_update.php" bundle="drawer_runtime" %]

    [% server:prepare_banneds %]
    <form id="hostingEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_hosting_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_hosting_edit_button" data-zonely-drawer-close="#drawer_hosting_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '900px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:hosting_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_hosting_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="hostingEditTitle" class="col-sm-2 col-form-label">[% text:server %] [% text:title_additional %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="hostingEditTitle" class="form-control" name="title" placeholder="[% text:title_enter_tertiary %]" value="
                                [% server:value_get_node %]
                                ">
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-between">
                        <div class="form-group row mb-6 col-6">
                            <label for="hostingEditIp" class="col-sm-4 col-form-label">[% text:ip_address_alternate %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" id="hostingEditIp" class="form-control" name="ip" placeholder="[% text:ip_enter %]" value="
                                    [% server:value_get_node_primary %]
                                    ">
                            </div>
                        </div>
                        <div class="form-group row mb-6 col-6">
                            <label for="hostingEditAlias" class="col-sm-4 col-form-label">[% text:hosting_update_message %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" id="hostingEditAlias" class="form-control" name="alias" placeholder="free1.mac.zonely.com.tr" value="
                                    [% server:value_get_node_secondary %]
                                    ">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent" class="col-sm-2 col-form-label">[% text:server %] [% text:content_secondary %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaContents2" class="form-control" data-toggle="textEditor" name="content" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_node_alternate %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent" class="col-sm-2 col-form-label">[% text:server %] [% _("SVG") %] [% text:image_alternate %]: <span class="text-danger">[% _("SVG olarak ekleyin.") %]</span></label>
                        <div class="col-sm-10">
                            <textarea class="form-control form-control-solid" name="svg" placeholder="[% text:enter_svg_tag %]" rows="5">
                                [% server:value_get_node_additional %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent" class="col-sm-2 col-form-label">[% text:hosting_update_message_alternate %] <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-select" data-control="select2" name="eggOption" data-placeholder="[% text:giveaway_copy_message_secondary %]" id="serverEggSelect">
                                <option value=""></option>
                                <option value="0"
                                    [% server:value_get_node_extended %]
                                    >[% _("Minecraft") %]</option>
                                <option value="1"
                                    [% server:value_get_node_fallback %]
                                    >[% _("Discord Bot") %]</option>
                                <option value="2"
                                    [% server:value_get_node_final %]
                                    >[% _("AFK Client") %]</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex col-12 row justify-content-between gap-4">
                        <div class="col-4 form-group row mb-6">
                            <label for="inputsubname" class="col-sm-3 col-form-label">[% _("RAM:") %]</label>
                            <div class="col-sm-9">
                                <input type="number" name="ram" placeholder="[% _("MB olarak girin.") %]" class="form-control" value="
                                    [% server:value_get_node_detail %]
                                    ">
                            </div>
                        </div>
                        <div class="col-4 form-group row mb-6">
                            <label for="inputsubname" class="col-sm-3 col-form-label">[% _("DISK:") %]</label>
                            <div class="col-sm-9">
                                <input type="number" name="disk" placeholder="[% _("MB olarak girin.") %]" class="form-control" value="
                                    [% server:value_get_node_summary %]
                                    ">
                            </div>
                        </div>
                        <div class="col-4 form-group row mb-6">
                            <label for="inputsubname" class="col-sm-3 col-form-label">[% _("CPU %:") %]</label>
                            <div class="col-sm-9">
                                <input type="number" name="cpu" placeholder="[% text:hosting_update_hosting_update_hosting_update_message %]" class="form-control" value="
                                    [% server:value_get_node_current %]
                                    ">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent" class="col-sm-2 col-form-label">[% text:server %] [% text:unit %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <select class="form-select" data-control="select2" name="serverOption" data-placeholder="[% text:giveaway_copy_message_secondary %]" id="serverUnitSelect" onchange="toggleCostField()">
                                <option value="0"
                                    [% server:value_get_node_next %]
                                    >[% text:free %]</option>
                                <option value="1"
                                    [% server:value_get_node_previous %]
                                    >[% text:advertising_package_update_message_alternate %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="costRow" style="
                        [% server:additional_value_get_node %]
                        ">
                        <div class="form-group row mb-6 d-flex">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:server %] [% text:hosting_update_message_secondary %]:</label>
                            <div class="col-sm-10">
                                <input type="number" name="price" placeholder="[% text:enter_fallback %]" class="form-control" id="costInput" value="
                                    [% server:extended_additional_value_get_node %]
                                    ">
                            </div>
                        </div>

                        <div class="d-flex col-12 row justify-content-between gap-4">
                            <div class="col-4 form-group row mb-6">
                                <label for="inputsubname" class="col-sm-4 col-form-label">[% text:hosting_update_message_tertiary %]</label>
                                <div class="col-sm-8">
                                    <input type="number" name="port" placeholder="[% text:enter_fallback %]" class="form-control" value="
                                        [% server:extended_extended_additional_value_get_node %]
                                        ">
                                </div>
                            </div>
                            <div class="col-4 form-group row mb-6">
                                <label for="inputsubname" class="col-sm-4 col-form-label">[% text:database_alternate %]</label>
                                <div class="col-sm-8">
                                    <input type="number" name="mysql" placeholder="[% text:enter_fallback %]" class="form-control" value="
                                        [% server:extended_extended_extended_additional_value_get_node %]
                                        ">
                                </div>
                            </div>
                            <div class="col-4 form-group row mb-6">
                                <label for="inputsubname" class="col-sm-4 col-form-label">[% text:hosting_update_message_additional %]</label>
                                <div class="col-sm-8">
                                    <input type="number" name="backup" placeholder="[% text:enter_fallback %]" class="form-control" value="
                                        [% server:extended_extended_extended_extended_additional_value_get_node %]
                                        ">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputsubname" class="col-sm-2 col-form-label">[% text:purchase %]</label>
                            <div class="col-sm-10">
                                <select class="form-select" data-control="select2" name="suspension" data-placeholder="[% text:giveaway_copy_message_secondary %]">
                                    <option></option>
                                    <option value="1"
                                        [% server:extended_extended_extended_extended_extended_additional_value_get_node %]
                                        >[% text:hosting_update_message_extended %]</option>
                                    <option value="2"
                                        [% server:extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                        >[% text:hosting_update_message_variant %]</option>
                                    <option value="3"
                                        [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                        >[% text:hosting_update_message_other %]</option>
                                    <option value="4"
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                        >[% text:hosting_update_message_fallback %]</option>
                                </select>

                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="textareaContent" class="col-sm-2 col-form-label">[% text:hosting_update_hosting_update_message %]</label>
                        <div class="col-sm-10">
                            <input type="color" id="colorPicker" class="rounded border-0" name="color" value="
                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label for="inputsubname" class="col-sm-2 col-form-label">[% text:server %] [% _("Header") %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <div class="image-input image-input-outline" id="image_input" style="width:100%;" data-zonely-image-input="true" style="background-image: none">
                                <div class="image-input-wrapper d-flex align-items-center" style="width: 100%;background: url(/Files/Assets/img/hosting/
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                    .
                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                    );"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" name="image" value="/Files/Assets/img/hosting/
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                        .
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node %]
                                        " accept="image/*" />
                                    <input type="hidden" name="avatar_remove" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                    <i class="fa fa-trash"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                    <i class="fa fa-remove"></i>
                                </span>
                            </div>
                        </div>
                    </div>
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

    [% script "Scripts/Hosting/hosting_update.php" bundle="data_table" %]

[% server:end_if_hosting_update %]
