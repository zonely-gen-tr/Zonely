[% server:prepare_csrf %]
[% server:if_get_id %]

    [% script "Scripts/Auctions/auction_user_update.php" bundle="runtime" %]

    [% server:prepare_license_id %]
    <form id="auctionsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_auctions_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_auctions_edit_button" data-zonely-drawer-close="#drawer_auctions_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:value_request_id %]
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

                                [% icon "close_x" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="input-group input-group-solid mb-5">
                        <span class="input-group-text" id="auctionUserIdLabel">[% _("ID") %]</span>
                        <input class="form-control" disabled value="#
                            [% server:value_labellastedbuys_id %]
                            " id="auctionUserId" aria-describedby="auctionUserIdLabel" />
                    </div>
                    <div class="input-group mb-5">
                        <span class="input-group-text" id="auctionUserTitleLabel">[% text:item_title %]</span>
                        <input type="text" class="form-control" name="title" value="
                            [% server:value_labellastedbuys_custom_title %]
                            " id="auctionUserTitle" aria-describedby="auctionUserTitleLabel" />
                    </div>
                    <div class="input-group mb-5">
                        <span class="input-group-text" id="auctionUserDescriptionLabel">[% text:item %]</span>
                        <input type="text" class="form-control" name="description" value="
                            [% server:value_labellastedbuys_description %]
                            " id="auctionUserDescription" aria-describedby="auctionUserDescriptionLabel" />
                    </div>
                    <div class="input-group mb-5">
                        <span class="input-group-text" id="auctionUserCreditLabel">
                            [% server:value_settings_cash_name %]
                        </span>
                        <input type="number" class="form-control" name="credit" value="
                            [% server:value_labellastedbuys_credit_cost %]
                            " id="auctionUserCredit" aria-describedby="auctionUserCreditLabel auctionUserCurrencyLabel" />
                        <span class="input-group-text" id="auctionUserCurrencyLabel">[% text:tl_uppercase %]</span>
                    </div>

                </div>
                <input type="hidden" value="
                    [% server:value_request_id_primary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Auctions/auction_user_update.php" bundle="form_submit" %]

    [% server:end_auction_user_update %]
