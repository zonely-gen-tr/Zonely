<div class="developer-page developer-page--records developer-page--myproducts" data-developer-view="profiles.myproducts">
[% server:prepare_mvcfragmentvars %]
[% server:prepare_mvcfragmentvars_primary %]
[% server:prepare_mvcfragmentvars_map_s_open %]
[% server:prepare_mvcfragmentvars_tertiary %]

<div class="d-flex flex-column flex-column-fluid zn-myproducts-page">
    <div class="developer-orders-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 zn-myproducts-head">
            <h2 class="fw-bolder text-dark fs-2 mb-0">[% text:my_orders %]</h2>
            <div class="d-flex justify-content-between align-items-center gap-3">

                [% server:if_labellooplicensehistory_rowcount %]

                    [% server:if_getsettings_discordloginstatus_equal %]

                        [% server:if_getaccount_discord_id %]

                        [% server:else_getaccount_discord_id %]
                            <a target="popup" onclick="window.open('/discord-verify-router','name','width=600,height=10000')" class="btn btn-info btn-sm fw-bolder">[% text:discord_link %]</a>

                        [% server:end_getaccount_discord_id %]

                    [% server:end_getsettings_discordloginstatus_equal %]

                    [% server:if_getsettings_reviewstatus_equal %]
                        <button id="zonely_drawer_example_dismiss_button" class="btn btn-warning btn-sm fw-bolder">[% text:leave_your_review %]</button>

                    [% server:end_getsettings_reviewstatus_equal %]

                [% server:end_labellooplicensehistory_rowcount %]
            </div>
        </div>
        <div class="row g-0 g-xl-5 g-xxl-8">

            <div class="col-12">

                [% server:prepare_mvcfragmentvars_licenseitems_mvcfragmentvars_uid_auctionitems %]
            </div>
            <div class="row g-3 align-items-stretch zn-product-license-grid">

                [% server:if_labellastedbuys_rowcount %]

                    [% server:loop_combineditems_as_getlabellastedbuys %]

                        [% server:prepare_producttype_plugindata_selectedproduct_order %]
                        <div class="col-12 zn-product-license-column">
                            <article class="card developer-order-entry">
    <header class="developer-order-identity">
        <span class="developer-order-thumbnail"><img src="[% server:value_imagestatus_source %]" class="zn-product-license-img" alt=""></span>
        <div class="min-w-0">
            <h2 class="h6 mb-1">[% server:value_getlabellastedbuys_server_id_getlabellastedbuys_custom_title %] [% server:value_listlastversion_version %]</h2>
            <div class="developer-order-status">[% server:value_mainstatus %]</div>
            <p class="small text-body-secondary mb-0">[% server:value_getlabellastedbuys_created_kick %]</p>
        </div>
    </header>
    <div class="developer-order-description"><div class="col-12 zn-product-license-description">

                                            [% server:if_has_getlabellastedbuys_server_id %]
                                                <div class="mb-3">
                                                    [% server:value_getlabellastedbuys_description %] </div>

                                                [% server:if_getlabellastedbuys_buyer_user_id %]

                                                    [% server:if_getlabellastedbuys_creator_id_equal_getaccount_id %]

                                                        [% server:prepare_uid_avatarurl_frameurl %]
                                                        <div class="d-flex align-items-center mb-3 justify-content-center">
                                                            <div class="symbol symbol-45px symbol avatar-stack me-2">
                                                                <img src="[% server:value_avatarurl_source %]" class="avatar-img" alt="[% text:avatar %]">

                                                                [% server:if_not_empty_frameurl %]
                                                                    <img src="[% server:value_frameurl_source %]" class="avatar-frame-overlay" alt="">

                                                                [% server:end_not_empty_frameurl %]
                                                            </div>
                                                            <div class="text-start">
                                                                <small class="text-muted">[% text:purchase_buyer_label %]</small><br>
                                                                <span class="fw-semibold text-info-emphasis">
                                                                    [% server:value_uid %] </span>
                                                            </div>
                                                        </div>

                                                    [% server:end_getlabellastedbuys_creator_id_equal_getaccount_id %]

                                                    [% server:if_getlabellastedbuys_buyer_user_id_equal_getaccount_id %]

                                                        [% server:if_getlabellastedbuys_creator_id_not_equal_getaccount_id %]

                                                            [% server:prepare_uid_avatarurl_frameurl_primary %]
                                                            <div class="d-flex align-items-center mb-3 justify-content-center">
                                                                <div class="symbol symbol-45px symbol avatar-stack me-2">
                                                                    <img src="[% server:value_avatarurl %]" class="avatar-img" alt="[% text:avatar %]">

                                                                    [% server:if_not_empty_frameurl_primary %]
                                                                        <img src="[% server:value_frameurl %]" class="avatar-frame-overlay" alt="">

                                                                    [% server:end_not_empty_frameurl_primary %]
                                                                </div>
                                                                <div class="text-start">
                                                                    <small class="text-muted">[% text:sale_seller_label %]</small><br>
                                                                    <span class="fw-semibold text-info-emphasis">
                                                                        [% server:value_uid_primary %] </span>
                                                                </div>
                                                            </div>

                                                        [% server:end_getlabellastedbuys_creator_id_not_equal_getaccount_id %]

                                                    [% server:end_getlabellastedbuys_buyer_user_id_equal_getaccount_id %]

                                                [% server:else_getlabellastedbuys_buyer_user_id %]

                                                    [% server:if_getlabellastedbuys_creator_id_not_equal_getaccount_id_primary %]

                                                        [% server:prepare_uid_avatarurl_frameurl_tertiary %]
                                                        <div class="d-flex align-items-center mb-3 justify-content-center">
                                                            <div class="symbol symbol-45px symbol avatar-stack me-2">
                                                                <img src="[% server:value_avatarurl_primary %]" class="avatar-img" alt="[% text:avatar %]">

                                                                [% server:if_not_empty_frameurl_tertiary %]
                                                                    <img src="[% server:value_frameurl_primary %]" class="avatar-frame-overlay" alt="">

                                                                [% server:end_not_empty_frameurl_tertiary %]
                                                            </div>
                                                            <div class="text-start">
                                                                <small class="text-muted">[% text:purchase_buyer_label %]</small><br>
                                                                <span class="fw-semibold text-info-emphasis">
                                                                    [% server:value_uid_tertiary %] </span>
                                                            </div>
                                                        </div>

                                                    [% server:end_getlabellastedbuys_creator_id_not_equal_getaccount_id_primary %]

                                                [% server:end_getlabellastedbuys_buyer_user_id %]
                                                <div class="d-flex justify-content-center gap-5 mb-4">
                                                    <div class="text-center">
                                                        <small class="text-muted d-block mb-1">[% text:enchantments %]</small>
                                                        <div>

                                                            [% server:prepare_enchs_enchantmentnames_key_name %]
                                                            <span class="badge border text-dark rounded-pill px-3 py-2 me-1 mb-1">
                                                                [% server:value_name %] ×[% server:value_lvl %] </span>

                                                            [% server:server_logic %]
                                                            <span class="badge bg-light-secondary bg-opacity-25 text-dark px-3 py-2">
                                                                [% text:none %]</span>

                                                        [% server:end_combineditems_as_getlabellastedbuys %]
                                                    </div>
                                                </div>

                                                <div class="text-center">
                                                    <small class="text-muted d-block mb-1">[% text:quantity %]</small>
                                                    <span class="badge bg-light-primary text-white rounded-pill px-4 py-2">
                                                        [% server:value_getlabellastedbuys_quantity %] </span>
                                                </div>
                                                <div class="text-center">
                                                    <small class="text-muted d-block mb-1">[% text:price %]</small>
                                                    <span class="badge bg-light-warning text-white rounded-pill px-4 py-2">
                                                        [% server:value_getlabellastedbuys_credit_cost %] </span>
                                                </div>
                                            </div>

                                        [% server:else_labellastedbuys_rowcount %]
                                            <span class="fs-6">

                                                [% server:run_if_in_array_isset_emoji %]
                                            </span>

                                        [% server:end_run_in_array_isset_emoji %]
                                    </div>
                                    [% server:value_bodystatus %]
                                </div>
    <footer class="zn-product-actions">[% server:value_buttonexpirity %]
                                [% server:value_buttonsuspended %]
                                [% server:value_buttonupdates %]
                                [% server:value_buttonmoveproduct %]
                                [% server:value_buttonupgradeproduct %]
                                [% server:value_buttonlicensesettings %]</footer>
</article></div>

                [% server:end_labellastedbuys_rowcount %]

            [% server:end_prepare_mvcfragmentvars_tertiary %]
</div></div>

        [% server:if_getsettings_reviewstatus_equal_primary %]
            <div class="card zn-myproducts-reviews-card">
                <div class="card-header developer-section-header">
                    <h3 class="card-title">[% text:latest_customer_reviews_records %]</h3>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <div class="d-flex align-items-center position-relative my-1 gap-3">
                            <button id="deleteSelectedBtn" class="btn btn-danger d-none">
                                [% text:selected_delete %] <span id="selectedCount"></span>
                            </button>
                            <div class="developer-table-search">
                                <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                    [% icon "search" %]
                                </span>
                                <input type="text" id="latest_reviews_search" data-developer-search-field class="form-control" placeholder="[% text:search %]" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body py-2">
                    <div class="table-responsive"><table class="table table-hover align-middle" id="latest_reviews">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th style="width:0px !important;">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                        <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                                    </div>
                                </th>
                                <th>[% text:avatar %]</th>
                                <th class="min-w-50px">[% text:account %]</th>
                                <th>[% text:product_name %]</th>
                                <th>[% text:product_review %]</th>
                                <th>[% text:rating %]</th>
                                <th>[% text:publish_date %]</th>
                            </tr>
                        </thead>
                        <tbody class="fw-bold text-gray-600 align-middle">
                        </tbody>
                    </table></div>
                </div>
            </div>


        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger">[% text:delete %]</button>
                    </div>
                </div>
            </div>
        </div>

        [% script "Scripts/Profiles/profiles.myproducts.php" bundle="product-reviews-table" config="pages_profiles_profiles_myproducts_product_reviews_table"  %]
        [% server:end_getsettings_reviewstatus_equal_primary %]
</div></div>
<div id="skin-3d-container"></div>
<div id="license-container"></div>
<div id="duets-container"></div>
<div id="updates-container"></div>
<div id="auctionsweb-container"></div>
<div id="refresh-container"></div>
<div id="skin-refresh-container"></div>
<div id="move-products-token" class="d-none">[% server:value_csrf %]</div>
<div id="product-upgrade-token" class="d-none">[% server:value_csrf_primary %]</div>

[% script "Scripts/Profiles/profiles.myproducts.php" bundle="spa-navigation" config="pages_profiles_profiles_myproducts_spa_navigation"  %]
[% server:if_labellastedbuys_rowcount_primary %]
    <form id="addReviews" action="" method="post">
        <div id="zonely_drawer_example_dismiss" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#zonely_drawer_example_dismiss_button" data-zonely-drawer-close="#zonely_drawer_example_dismiss_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:leave_review_as_customer %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <div class="btn btn-sm btn-icon btn-active-light-primary" id="zonely_drawer_example_dismiss_close">
                            <span class="svg-icon svg-icon-2">

                                [% icon "send_alternate" %]
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-5">
                        <label for="selectCategory" class="col-sm-2 col-form-label">[% text:product_label_possessive %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_mvcfragmentvars_alternate %]
                            <select class="form-select" data-control="select2" name="urununForID" data-placeholder="[% text:select_your_product_placeholder %]" [% server:value_product_reviews %]>

                                [% server:if_product_reviews_rowcount %]
                                    <option></option>

                                    [% server:loop_product_reviews_as_get_product_reviews %]

                                        [% server:prepare_mvcfragmentvars_detail %]

                                        [% server:if_my_product_reviews_rowcount %]

                                        [% server:else_my_product_reviews_rowcount %]
                                            <option value="[% server:value_get_product_reviews_product_field_value %]">[% server:value_get_product_reviews_name %]</option>

                                        [% server:end_my_product_reviews_rowcount %]

                                    [% server:end_prepare_mvcfragmentvars_detail %]

                                [% server:else_product_reviews_as_get_product_reviews %]
                                    <option>[% text:product_not_found %]</option>

                                [% server:end_product_reviews_as_get_product_reviews %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row" style="margin-bottom:50px;">
                        <label for="textareaMessage" class="col-sm-2 col-form-label">[% text:comment_alternate %]:</label>
                        <div class="col-sm-10">
                            <textarea class="codeEditor rounded form-control d-none" name="yorumun" placeholder="[% text:review_enter %]"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-5" style="margin-top:100px;">

                        <label for="selectCategory" class="col-sm-3 col-form-label">[% text:your_vote %]:</label>

                        <div class="col-sm-9">
                            <div class="rating">
                                <input class="rating-input" name="rating" value="0" checked type="radio" id="zonely_rating_input_0" />
                                <label class="rating-label" for="zonely_rating_input_1">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "your_vote" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="1" type="radio" id="zonely_rating_input_1" />
                                <label class="rating-label" for="zonely_rating_input_2">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "your_vote" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="2" type="radio" id="zonely_rating_input_2" />
                                <label class="rating-label" for="zonely_rating_input_3">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "your_vote" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="3" type="radio" id="zonely_rating_input_3" />
                                <label class="rating-label" for="zonely_rating_input_4">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "your_vote" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="4" type="radio" id="zonely_rating_input_4" />
                                <label class="rating-label" for="zonely_rating_input_5">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "your_vote" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="5" type="radio" id="zonely_rating_input_5" />
                                <label class="btn btn-secondary fw-bolder btn-sm rating-label me-4" for="zonely_rating_input_0" style="margin-left:30px;">
                                    [% text:reset %]</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <button class="btn btn-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                    [% server:value_csrf_tertiary %] <button tyoe="submit" class="btn btn-primary" name="musteriYorum">[% text:save %]</button>
                </div>
            </div>
        </div>
    </form>
[% server:end_product_reviews_rowcount %]
[% server:if_getsettings_reviewstatus_equal %]
[% script "Scripts/Profiles/profiles.myproducts.php" bundle="product-reviews-table-primary" config="pages_profiles_profiles_myproducts_product_reviews_table_primary"  %]
[% server:end_getsettings_reviewstatus_equal %]
[% script "Scripts/Profiles/profiles.myproducts.php" bundle="loadduetsdata" config="pages_profiles_profiles_myproducts_loadduetsdata"  %]
[% script "Scripts/Profiles/profiles.myproducts.php" bundle="select-fields" config="pages_profiles_profiles_myproducts_select_fields"  %]
</div>
