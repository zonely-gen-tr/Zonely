[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Auctions/auction_servers_copy.php" bundle="open_modal" %]

    [% server:prepare_product_category %]
    <form action="" id="auctionsCopyForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="auctions_copy">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">[% text:server_alternate %]</h5>
                        <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close_x" %]
                            </span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <ul class="nav nav-tabs mb-4" style="border-bottom:0 !important;" id="auctionsCopyTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active btn btn-active-light btn-color-muted"
                                    id="copy-genel-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#copy-genel-pane"
                                    type="button"
                                    role="tab"
                                    aria-controls="copy-genel-pane"
                                    aria-selected="true">
                                    [% text:general %]
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link btn btn-active-light btn-color-muted"
                                    id="copy-zonely-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#copy-zonely-pane"
                                    type="button"
                                    role="tab"
                                    aria-controls="copy-zonely-pane"
                                    aria-selected="false">
                                    [% _("GUI") %]
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="auctionsCopyTabContent">
                            <div class="tab-pane fade show active" id="copy-genel-pane" role="tabpanel" aria-labelledby="copy-genel-tab">

                                [% server:prepare_servers %]
                                <div class="form-group row mb-6">
                                    <label for="server_id" class="col-sm-2 col-form-label">[% text:command %]:</label>
                                    <div class="col-sm-10">
                                        <select name="server_id" id="server_id" class="form-select">

                                            [% server:loop_servers_as_srv %]
                                            <option
                                                value="
                                                [% server:value_srv_id %]
                                                "
                                                [% server:value_srv_id_primary %]
                                                >
                                                [% server:value_srv_name %]
                                            </option>

                                            [% server:end_loop_auction_servers_copy %]
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row mb-6">
                                    <label for="copyInputName" class="col-sm-2 col-form-label">[% text:server %] [% text:name_placeholder %]:</label>
                                    <div class="col-sm-10">
                                        <input type="text"
                                            id="copyInputName"
                                            class="form-control"
                                            name="name"
                                            value="
                                            [% server:value_product_category_name %]
                                            "
                                            placeholder="[% text:server_name_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="copyTextareaContent" class="col-sm-2 col-form-label">[% text:server %] [% text:content_secondary %]:</label>
                                    <div class="col-sm-10">
                                        <textarea id="copyTextareaContent"
                                            class="form-control form-control-solid"
                                            data-toggle="textEditor"
                                            name="content"
                                            placeholder="[% text:server_content_enter %]">
                                            [% server:value_product_category_content %]
                                        </textarea>
                                    </div>
                                </div>

                                <div class="form-group row mb-6">
                                    <label for="copyFileImage" class="col-sm-2 col-form-label">[% text:server %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                                    <div class="col-sm-3">
                                        <div class="image-input image-input-outline auctions-image"
                                            id="copy_image_input"
                                            data-zonely-image-input="true"
                                            style="width:100%; background-image: url('/Files/Assets/img/store/auctionsservers/
                                            [% server:value_product_category_image_id %]
                                            .
                                            [% server:value_product_category_image_type %]
                                            ')">
                                            <div class="image-input-wrapper d-flex align-items-center auctions-image"
                                                style="width:100%; background: url('/Files/Assets/img/store/auctionsservers/
                                                [% server:value_product_category_image_id_primary %]
                                                .
                                                [% server:value_product_category_image_type_primary %]
                                                ');">
                                            </div>
                                            <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-zonely-image-input-action="change"
                                                data-bs-toggle="tooltip"
                                                data-bs-dismiss="click"
                                                title="[% text:change %]">
                                                <i data-feather="edit-3"></i>
                                                <input type="file" name="image" accept="image/*" />
                                                <input type="hidden" name="avatar_remove" />
                                            </label>
                                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-zonely-image-input-action="cancel"
                                                data-bs-toggle="tooltip"
                                                data-bs-dismiss="click"
                                                title="[% text:cancel_secondary %]">
                                                <i data-feather="x"></i>
                                            </span>
                                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                                data-zonely-image-input-action="remove"
                                                data-bs-toggle="tooltip"
                                                data-bs-dismiss="click"
                                                title="[% text:remove_title %]">
                                                <i data-feather="trash-2"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="copy-zonely-pane" role="tabpanel" aria-labelledby="copy-zonely-tab">
                                <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        name="zonely[showInGame]"
                                        id="copyZonelyShowInGame"
                                        [% server:value_product_category_gui %]
                                        >
                                    <label class="form-check-label" for="copyZonelyShowInGame">[% text:show_alternate %]</label>
                                </div>

                                <div id="copyZonelyContent" style="display: none;">
                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:title %]</label>
                                        <div class="col-sm-10">
                                            <input type="text"
                                                name="zonely[title]"
                                                class="form-control"
                                                placeholder="[% text:title_enter %]"
                                                value="

                                                [% server:prepare_z %]
                                                ">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:description %]</label>
                                        <div class="col-sm-10">
                                            <textarea name="zonely[description]"
                                                class="form-control"
                                                rows="3"
                                                placeholder="[% text:auction_servers_message %]">

                                                [% server:prepare_z_primary %]
                                            </textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:auction_servers_message_alternate %]</label>
                                        <div class="col-sm-10">
                                            <select name="zonely[icon]"
                                                id="copyZonelyIconSelect"
                                                class="form-control zonely-select"
                                                style="width: 100%;">
                                                <option value="">[% text:a_item_select %]</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-4">
                                        <label class="col-sm-2 col-form-label">[% text:model_id_optional_linked %]</label>
                                        <div class="col-sm-10">
                                            <input type="text"
                                                name="zonely[modelId]"
                                                class="form-control"
                                                placeholder="[% text:model_id_enter %]"
                                                value="

                                                [% server:prepare_z_secondary %]
                                                ">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" value="
                        [% server:value_request_id %]
                        " name="id">

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        [% server:csrf_copy_product_auctions_servers_input %]
                        <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Auctions/auction_servers_copy.php" bundle="search" %]

    [% script "Scripts/Auctions/auction_servers_copy.php" bundle="form_submit" %]

    [% server:end_auction_servers_copy %]
