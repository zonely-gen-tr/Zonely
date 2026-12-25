[% server:if_get_id %]

    [% script "Scripts/Auctions/auctions_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="auctionsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_auctions_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_auctions_edit_button" data-zonely-drawer-close="#drawer_auctions_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '1000px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:edit_alternate %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_auctions_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y ze-auction-form-layout">
                    <aside class="ze-auction-summary">
                        <div class="ze-auction-item-art"><img src="https://minecraftitemids.com/item/128/[% server:value_get_notifications %].png" alt="[% server:value_get_notifications_primary %]" class="ze-auction-item-image" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"><span class="ze-auction-item-fallback" style="display:none" aria-label="[% _("E?ya") %]"><i data-feather="box"></i></span></div>
                        <dl>
                            <div><dt>[% text:quantity %]</dt><dd>[% server:if_empty_get_notifications_quantity %][% server:value_get_notifications_secondary %][% server:else_auctions_update %]1[% server:end_if_auctions_update %]</dd></div>
                            <div><dt>[% text:auctions_copy_message %]</dt><dd>[% server:value_get_notifications_alternate %] / [% server:value_get_notifications_additional %]</dd></div>
                            <div><dt>[% text:enchantments %]</dt><dd>[% server:if_enchants %]<ul class="list-unstyled mb-0">[% server:loop_foreach_enchants_as_e_name_enchantment_names_e_key_ucwords_strtol %]<li>[% server:value_name %] [% server:value_e %]</li>[% server:end_loop_auctions_update %]</ul>[% server:else_auctions_update_primary %][% text:none %][% server:end_if_auctions_update_primary %]</dd></div>
                            <div><dt>[% text:server %]</dt><dd>[% server:value_read_categories %]</dd></div>
                        </dl>
                    </aside>
                    <section class="ze-auction-fields">

                        <div class="form-group row mb-6">
                            <label for="inputname" class="col-sm-2 col-form-label">[% text:user %]:</label>
                            <div class="col-sm-10">
                                <select class="form-select form-select-transparent" data-zonely-select2="true" name="user" data-placeholder="
                                    [% server:value_get_notifications_extended %]
                                    " id="zonely_docs_select2_users_
                                    [% server:request_id_primary %]
                                    ">
                                    <option></option>
                                    <option value="[% server:value_get_notifications_fallback %]" selected>
                                        [% server:value_get_notifications_final %]
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label class="col-sm-2 col-form-label">[% text:item_alternate %]:</label>
                            <div class="col-sm-10">
                                <select name="material"
                                    id="editZonelyIconSelect"
                                    class="form-control zonely-select"
                                    style="width: 100%;">

                                    [% server:if_get_notifications_material_echo_option_value_get_notifications_ma %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="auctionEditName" class="col-sm-2 col-form-label">[% text:item_alternate %] [% text:name_placeholder %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="auctionEditName" class="form-control" name="name" value="[% server:value_get_notifications_detail %]" placeholder="[% text:item_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="auctionEditDescription" class="col-sm-2 col-form-label">[% text:item_alternate %] [% text:auctions_copy_message_alternate %]:</label>
                            <div class="col-sm-10">
                                <textarea id="auctionEditDescription" class="form-control" data-zonely-editor="plain" name="description" placeholder="[% text:item_enter_alternate %]">[% server:value_get_notifications_summary %]</textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="auctionEditCredit" class="col-sm-2 col-form-label">
                                [% server:value_get_settings %]
                                :</label>
                            <div class="col-sm-10">
                                <input type="number" id="auctionEditCredit" class="form-control" name="credit" value="[% server:value_get_notifications_current %]" placeholder="[% text:item_enter_secondary %]">
                            </div>
                        </div>
                    </section>
                </div>
                <input type="hidden" name="id" value="[% server:request_id_secondary %]">
                <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>
            </div>
        </div>
    </form>

[% script "Scripts/Auctions/auctions_update.php" bundle="data_table" %]

[% server:end_if_auctions_update_secondary %]
