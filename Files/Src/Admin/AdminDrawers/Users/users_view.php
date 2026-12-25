[% server:if_get_id %]

    [% server:prepare_view_user_id %]

    <div id="drawer_users_view" class="drawer drawer-end admin-user-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_users_view_button" data-zonely-drawer-close="#drawer_users_view_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '1200px'}">
        <div class="card rounded-0 w-100 admin-user-shell">
            <div class="card-header admin-user-header">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <h3 class="card-title mb-0">[% text:users_view_users_view_users_view_users_view_message %]</h3>
                    <button type="button" class="btn btn-icon admin-user-close drawer-users-view-close" id="drawer_users_view_close" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y admin-user-body">
                                    <div class="card admin-user-card admin-action-card">
                        <div class="card-body p-3">
                            <div class="admin-actions-grid">
                                <button type="button" class="btn btn-light-info admin-user-action-btn admin-role-add-btn" data-bs-toggle="modal" data-bs-target="#userRoleModal_
                                    [% server:extended_extended_extended_extended_additional_value_view_user_id %]
                                    ">[% text:role_additional %]</button>
                                <button type="button" class="btn btn-light-info admin-user-action-btn user-credit-give" data-id="
                                    [% server:extended_extended_extended_extended_extended_additional_value_view_user_id %]
                                    ">
                                    [% server:value_get_settings_secondary %]
                                    [% text:send %]</button>
                                <button type="button" class="btn btn-light-info admin-user-action-btn user-product-give" data-id="
                                    [% server:extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
                                    ">[% text:product_send %]</button>
                                <button type="button" class="btn btn-light-info admin-user-action-btn user-ban" data-id="
                                    [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
                                    ">[% text:banneds_copy_message %]</button>
                            </div>
                        </div>
                    </div>
<div class="row g-3">
                    <div class="col-12 col-xl-8">
                        <div class="card admin-user-card admin-orders-card mb-2">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">[% text:orders_alternate %]</h3>
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <div class="admin-orders-search mb-3">
                                    <input type="text" id="userOrdersSearch_
                                        [% server:value_view_user_id %]
                                        " class="form-control form-control-sm form-control-solid admin-search" placeholder="[% text:search %]">
                                </div>
                                <div class="admin-table-wrap">
                                    <table class="table table-row-bordered align-middle" id="userOrdersTable_
                                        [% server:value_view_user_id_primary %]
                                        ">
                                        <thead>
                                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                <th>[% text:id_uppercase %]</th>
                                                <th>[% text:product %]</th>
                                                <th>[% text:total_alternate %]</th>
                                                <th>[% text:payment_method %]</th>
                                                <th>[% text:status %]</th>
                                                <th>[% text:date %]</th>
                                                <th>[% text:action %]</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="accordion admin-accordion" id="userManagerAccordion_
                            [% server:value_view_user_id_secondary %]
                            ">

                            [% server:prepare_sections %]
                            <div class="accordion-item mb-2">
                                <h2 class="accordion-header" id="heading_
                                    [% server:value_key %]
                                    ">
                                    <button class="accordion-button
                                        [% server:value_open %]
                                        " type="button" data-bs-toggle="collapse" data-bs-target="#
                                        [% server:value_collapse_id %]
                                        " aria-expanded="
                                        [% server:value_open_primary %]
                                        " aria-controls="
                                        [% server:value_collapse_id_primary %]
                                        ">
                                        [% server:value_title %]
                                    </button>
                                </h2>
                                <div id="
                                    [% server:value_collapse_id_secondary %]
                                    " class="accordion-collapse collapse
                                    [% server:value_open_secondary %]
                                    " aria-labelledby="heading_
                                    [% server:value_key_primary %]
                                    " data-bs-parent="#userManagerAccordion_
                                    [% server:value_view_user_id_alternate %]
                                    ">
                                    <div class="accordion-body">

                                        [% server:if_key_products %]
                                            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                                                <input type="text" id="userProductsSearch_
                                                    [% server:value_view_user_id_additional %]
                                                    " class="form-control form-control-sm form-control-solid admin-search" placeholder="[% text:search_products %]">
                                                <button id="deleteUserProducts_
                                                    [% server:value_view_user_id_extended %]
                                                    " class="btn btn-sm btn-danger d-none">[% text:users_view_users_view_users_view_users_view_users_view_message %] <span id="deleteUserProductsCount_
                                                    [% server:value_view_user_id_fallback %]
                                                    "></span></button>
                                        </div>
                                        <div class="admin-table-wrap">
                                            <table class="table table-row-bordered align-middle" id="userProductsTable_
                                                [% server:value_view_user_id_final %]
                                                ">
                                                <thead>
                                                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                                        <th class="admin-select-cell" style="width:0px !important;">
                                                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                                                <input type="checkbox" class="form-check-input" id="selectUserProducts_
                                                                    [% server:value_view_user_id_detail %]
                                                                    " />
                                                            </div>
                                                        </th>
                                                        <th>[% text:product %]</th>
                                                        <th>[% text:total_alternate %]</th>
                                                        <th>[% text:status %]</th>
                                                        <th>[% text:users_view_users_view_users_view_users_view_users_view_users_view_message %]</th>
                                                        <th>[% text:date %]</th>
                                                        <th>[% text:actions %]</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>

                                    [% server:elseif_elseif_key_credit_loads %]
                                        <div class="admin-table-wrap">
                                            <table class="table table-row-bordered align-middle" id="userCreditLoadsTable_
                                                [% server:value_view_user_id_summary %]
                                                ">
                                                <thead><tr class="text-start fw-bolder fs-7 text-uppercase"><th>[% text:id_uppercase %]</th><th>[% text:amount %]</th><th>[% text:appeals_copy_message %]</th><th>[% text:date %]</th></tr></thead>
                                            </table>
                                        </div>

                                    [% server:elseif_elseif_key_supports %]
                                        <div class="admin-table-wrap">
                                            <table class="table table-row-bordered align-middle" id="userSupportsTable_
                                                [% server:value_view_user_id_current %]
                                                ">
                                                <thead><tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase"><th>[% text:title %]</th><th>[% text:category %]</th><th>[% text:status %]</th><th>[% text:date %]</th></tr></thead>
                                            </table>
                                        </div>

                                    [% server:elseif_elseif_key_credit_moves %]
                                        <div class="admin-table-wrap">
                                            <table class="table table-row-bordered align-middle" id="userCreditMovesTable_
                                                [% server:value_view_user_id_next %]
                                                ">
                                                <thead><tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase"><th>[% text:type %]</th><th>[% text:amount %]</th><th>[% text:earnings %]</th><th>[% text:api_secondary %]</th><th>[% text:status %]</th><th>[% text:date %]</th></tr></thead>
                                            </table>
                                        </div>

                                    [% server:elseif_elseif_key_redemptions %]
                                        <div class="admin-table-wrap">
                                            <table class="table table-row-bordered align-middle" id="userRedemptionsTable_
                                                [% server:value_view_user_id_previous %]
                                                ">
                                                <thead><tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase"><th>[% text:currency_update_message %]</th><th>[% text:status %]</th><th>[% text:date %]</th></tr></thead>
                                            </table>
                                        </div>

                                    [% server:elseif_elseif_key_appeals %]
                                        <div class="admin-table-wrap">
                                            <table class="table table-row-bordered align-middle" id="userAppealsTable_
                                                [% server:additional_value_view_user_id %]
                                                ">
                                                <thead><tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase"><th>[% text:title %]</th><th>[% text:status %]</th><th>[% text:reason %]</th><th>[% text:date %]</th></tr></thead>
                                            </table>
                                        </div>

                                    [% server:elseif_elseif_key_sessions %]
                                        <div class="admin-table-wrap">
                                            <table class="table table-row-bordered align-middle" id="userSessionsTable_
                                                [% server:extended_additional_value_view_user_id %]
                                                ">
                                                <thead><tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase"><th>[% text:ip_uppercase %]</th><th>[% text:browser_os %]</th><th>[% text:login %]</th><th>[% text:end %]</th></tr></thead>
                                            </table>
                                        </div>

                                    [% server:end_if_users_view %]
                                </div>
                            </div>
                        </div>

                    [% server:end_loop_users_view %]
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="admin-profile-card">
                    <div class="card admin-user-card mb-6">
                        <div class="admin-profile-hero">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="admin-avatar-wrap">
                                    <div class="admin-avatar-ring">
                                        <img src="
                                            [% server:value_avatar_url %]
                                            " class="avatar-img" alt="">
                                    </div>

                                    [% server:if_frame_url %]
                                        <img src="
                                            [% server:value_frame_url %]
                                            " class="avatar-frame-overlay" alt="">

                                    [% server:end_if_users_view_primary %]
                                </div>
                                <div class="min-w-0">
                                    <div class="fs-3 fw-bolder text-gray-900 text-truncate">
                                        [% server:value_display_name %]
                                    </div>
                                    <div class="text-muted text-break">
                                        [% server:value_email %]
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        [% server:extended_extended_additional_value_view_user_id %]
                                    </div>
                                </div>
                            </div>

                            <div class="admin-mini-stats">
                                <div class="admin-mini-stat"><span>[% text:total_fallback %]</span><strong>
                                        [% server:value_sum_orders %]
                                        [% server:value_get_settings %]
                                    </strong></div>
                                <div class="admin-mini-stat"><span>
                                        [% server:value_get_settings_primary %]
                                    </span><strong>
                                        [% server:value_view_user %]
                                    </strong></div>
                                <div class="admin-mini-stat"><span>[% text:latest_seen %]</span><strong>
                                        [% server:value_last_login %]
                                    </strong></div>
                                <div class="admin-mini-stat"><span>[% text:registration_date %]</span><strong>
                                        [% server:value_created_at %]
                                    </strong></div>
                            </div>

                            [% server:prepare_ip_version %]
                            <div class="admin-ip-card">
                                <div class="admin-ip-row"><span>[% text:record_ip %]</span><strong>
                                        [% server:value_created_ip %]
                                    </strong></div>
                                <div class="admin-ip-row"><span>[% text:ip_type %]</span><strong>
                                        [% server:value_ip_version %]
                                    </strong></div>

                                [% server:if_ip_location %]
                                    <div class="admin-ip-row"><span>[% text:users_view_users_view_users_view_users_view_users_view_users_view_users_view_message %]</span><strong>
                                            [% server:value_ip_location %]
                                        </strong></div>

                                [% server:end_if_users_view_secondary %]
                            </div>
                        </div>

                    </div>

                    <div class="card admin-user-card mb-6">
                        <div class="card-body p-3">
                            <div class="admin-roles-inline">
                                <div class="admin-roles-title">[% text:roles_alternate %]</div>
                                <div class="admin-roles-list" id="userRoleChips_
                                    [% server:extended_extended_extended_additional_value_view_user_id %]
                                    ">

                                    [% server:if_empty_current_roles %]

                                        [% server:loop_foreach_current_roles_as_role %]
                                            <span class="badge badge-secondary d-inline-flex align-items-center gap-2 admin-role-chip" data-role-name="
                                                [% server:value_role %]
                                                ">
                                                <span class="admin-role-chip-label">
                                                    [% server:value_role_primary %]
                                                </span>

                                                [% server:if_perm_player %]
                                                    <button type="button" class="btn remove-user-role" data-uuid="
                                                        [% server:value_perm_player %]
                                                        " data-role="
                                                        [% server:value_role_secondary %]
                                                        ">x</button>

                                                [% server:end_if_users_view_alternate %]
                                            </span>

                                        [% server:end_loop_users_view_primary %]

                                    [% server:else_users_view %]
                                        <span class="text-muted">[% text:role_none %]</span>

                                    [% server:end_if_users_view_additional %]
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

</div>
</div>

[% script "Scripts/Users/users_view.php" bundle="drawer_runtime" %]

<div class="modal fade" id="confirmUserProductsDelete_
    [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
    " tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">[% text:deletion_confirmation %]</h5></div>
            <div class="modal-body">[% text:selected_products_sure_question %]</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                <button type="button" class="btn btn-danger" id="confirmUserProductsDeleteBtn_
                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
                    ">[% text:remove_title %]</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade admin-role-modal" id="userRoleModal_
    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
    " tabindex="-1" aria-hidden="true" style="z-index: 5010 !important; pointer-events: auto;">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" style="z-index: 5011 !important;">
        <form class="modal-content" id="userRoleForm_
            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
            ">
            <div class="modal-header">
                <h5 class="modal-title">[% text:role_extended %]</h5>
                <button type="button" class="btn btn-icon usersview-modal-close-btn ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="user" value="
                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
                    ">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="[% server:value_avatar_url %]" alt="" class="rounded-circle" width="48" height="48" style="object-fit:cover">
                    <span class="fw-bold">[% server:value_display_name_primary %]</span>
                </div>
                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:role_user %]:</label>
                    <div class="col-sm-9">
                        <div class="mt-2 fw-bolder fs-4">
                            [% server:value_display_name_primary %]
                        </div>
                        <div class="text-muted">
                            [% server:value_email_primary %]
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-3 col-form-label">[% text:roles_alternate %]:</label>
                    <div class="col-sm-9">
                        <select name="roles[]" class="form-select form-select-solid" id="userRoleSelect_
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_view_user_id %]
                            " data-control="select2" data-placeholder="[% text:role_select %]" multiple>

                            [% server:loop_foreach_available_roles_as_role_name %]
                                <option value="
                                    [% server:value_role_name %]
                                    ">
                                    [% server:value_role_name_primary %]
                                </option>

                            [% server:end_loop_users_view_secondary %]
                        </select>
                    </div>
                </div>
                [% server:value_csrf %]
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">[% text:close %]</button>
                <button type="submit" class="btn btn-info">[% text:give %]</button>
            </div>
        </form>
    </div>
</div>

<div id="credits-container"></div>
<div id="ban-container"></div>
<div id="products-container"></div>
<div id="user-update-container"></div>
<div id="user-license-container"></div>
<div id="user-license-modal-container"></div>

[% style "Styles/Users/users_view.php" %]

<div id="user-order-view-container"></div>
<div id="user-payment-view-container"></div>

[% script "Scripts/Users/users_view.php" bundle="data_table" %]

[% server:end_if_users_view_extended %]
