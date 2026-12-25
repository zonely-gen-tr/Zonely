[% server:prepare_csrf %]

[% script "Scripts/Auctions/auction_servers.php" bundle="runtime" %]

<div id="drawer_category_list" data-ze-group-catalog="[% server:value_group_catalog %]" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_category_list_button" data-zonely-drawer-close="#drawer_category_list_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '900px'}">
    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:latest_auction_records %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_category_list_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close_x" %]
                    </span>
                </button>
            </div>
        </div>
        <div class="card-body hover-scroll-overlay-y">
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <div class="d-flex align-items-center position-relative justify-content-end my-1 gap-3">
                    <button class="btn btn-light-info" data-bs-toggle="modal" data-bs-target="#category_create">[% text:server %] [% text:add %]</button>
                    <button id="deleteAuctionsServersSelectedBtn" class="btn btn-light-danger d-none">
                        [% text:selected_delete %] <span id="selectedAuctionsServersCount"></span>
                    </button>
                    <button id="saveAuctionsServersChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                    <div>
                        <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                            [% icon "appeal_object_icon" %]
                        </span>
                        <input type="text" id="sonmezatsunuculari_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                    </div>
                </div>
            </div>
            <table class="table table-row-bordered" id="sonmezatsunuculari">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th></th>
                        <th>
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                            </div>
                        </th>
                        <th>[% text:avatar %]</th>
                        <th class="min-w-50px">[% text:account %]</th>
                        <th>[% text:server_name %]</th>
                        <th>[% text:publish_date %]</th>
                        <th class="min-w-100px">[% text:actions %]</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600 align-middle">
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
        </div>
    </div>
</div>
<form action="" id="categoryAddForm" method="post" enctype="multipart/form-data">
    <div class="modal fade" tabindex="-1" id="category_create">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:server_create %]</h5>
                    <button type="button" class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs mb-4" style="border-bottom:0px !important;" id="categoryTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active btn btn-active-light btn-color-muted" id="genel-tab" data-bs-toggle="tab" data-bs-target="#genel-pane" type="button" role="tab" aria-controls="genel-pane" aria-selected="true">
                                [% text:general %]
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link btn btn-active-light btn-color-muted" id="zonely-tab" data-bs-toggle="tab" data-bs-target="#zonely-pane" type="button" role="tab" aria-controls="zonely-pane" aria-selected="false">
                                [% _("GUI") %]
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="categoryTabContent">
                        <div class="tab-pane fade show active" id="genel-pane" role="tabpanel" aria-labelledby="genel-tab">

                            [% server:prepare_servers %]
                            <div class="form-group row mb-6">
                                <label for="inputName" class="col-sm-2 col-form-label">[% text:command %]:</label>
                                <div class="col-sm-10">
                                    <select name="server_id" id="server_id" class="form-select">

                                        [% server:loop_servers_as_srv %]
                                        <option value="
                                            [% server:value_srv_id %]
                                            ">
                                            [% server:value_srv_name %]
                                        </option>

                                        [% server:end_loop_auction_servers %]
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row mb-6">
                                <label for="inputName" class="col-sm-2 col-form-label">[% text:server %] [% text:name_placeholder %]:</label>
                                <div class="col-sm-10">
                                    <input type="text" id="inputName" class="form-control" name="name" placeholder="[% text:server_name_enter %]">
                                </div>
                            </div>
                            <div class="form-group row mb-6">
                                <label for="textareaContent" class="col-sm-2 col-form-label">[% text:server %] [% text:content_secondary %]:</label>
                                <div class="col-sm-10">
                                    <textarea id="textareaContent" class="form-control form-control-solid" data-toggle="textEditor" name="content" placeholder="[% text:server_content_enter %]"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-6">
                                <label for="fileImage" class="col-sm-2 col-form-label">[% text:server %] [% text:image_alternate %]: <span class="text-danger">*</span></label>
                                <div class="col-sm-3">
                                    <div class="image-input image-input-outline category-image" id="image_input" data-zonely-image-input="true" style="width:100%; background-image: none">
                                        <div class="image-input-wrapper d-flex align-items-center category-image" style="width:100%; background: none;"></div>
                                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                            <i data-feather="edit-3"></i>
                                            <input type="file" name="image" accept="image/*" />
                                            <input type="hidden" name="avatar_remove" />
                                        </label>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                            <i data-feather="x"></i>
                                        </span>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                            <i data-feather="trash-2"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="zonely-pane" role="tabpanel" aria-labelledby="zonely-tab">
                            <div class="form-check form-switch form-check-custom form-check-solid mb-4">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="zonely[showInGame]"
                                    id="zonelyShowInGame">
                                <label class="form-check-label" for="zonelyShowInGame">[% text:show_alternate %]</label>
                            </div>

                            <div id="zonelyContent" style="display: none;">
                                <div class="form-group row mb-4">
                                    <label class="col-sm-2 col-form-label">[% text:title %]</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="text"
                                            name="zonely[title]"
                                            class="form-control"
                                            placeholder="[% text:title_enter %]">
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label class="col-sm-2 col-form-label">[% text:description %]</label>
                                    <div class="col-sm-10">
                                        <textarea
                                            name="zonely[description]"
                                            class="form-control"
                                            rows="3"
                                            placeholder="[% text:auction_servers_message %]"></textarea>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label class="col-sm-2 col-form-label">[% text:auction_servers_message_alternate %]</label>
                                    <div class="col-sm-10">
                                        <select
                                            name="zonely[icon]"
                                            id="zonelyIconSelect"
                                            class="form-control zonely-select"
                                            style="width: 100%;">
                                            <option value="">[% text:a_item_select %]</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row mb-4">
                                    <label class="col-sm-2 col-form-label">[% text:model_id_optional_linked %]</label>
                                    <div class="col-sm-10">
                                        <input
                                            type="text"
                                            name="zonely[modelId]"
                                            class="form-control"
                                            placeholder="[% text:model_id_enter %]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_insert_product_auctions_servers_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:publish %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Auctions/auction_servers.php" bundle="search" %]

<div id="auctionsservers-update-container"></div>
<div id="auctionsservers-copy-container"></div>
<div class="modal fade" id="confirmAuctionsServersDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                            <p class="mt-3 fs-5">[% text:selected_servers_delete_want_sure_question %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmAuctionsServersDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="confirmAuctionsServersSaveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row d-flex justify-content-between align-items-center">
                    <div class="col-12 card me-n2 mb-5">
                        <div class="card-body">
                            <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                            <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" id="confirmAuctionsServersSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
            </div>
        </div>
    </div>
</div>

[% script "Scripts/Auctions/auction_servers.php" bundle="open_modal" %]
