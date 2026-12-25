[% server:prepare_csrf %]

[% style "Styles/Pages/main.schedules.php" %]

<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-3">
            <button id="scheduleDeleteSelected" class="btn btn-light-danger d-none">[% text:selected_delete %] <span></span></button>
            <button class="btn btn-light-info" id="drawer_schedules_add_button">[% text:create_additional %]</button>
            <div class="position-relative">
                <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">
                    <i class="fa fa-search text-muted"></i>
                </span>
                <input type="text" id="schedulesSearch" class="form-control form-control-solid ps-12 w-225px" placeholder="[% text:admin_main_schedules_admin_main_schedules_message %]">
            </div>
        </div>
    </div>
    <div class="card-body py-2">
        <table class="table table-row-bordered" id="schedulesTable">
            <thead>
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                    <th style="width:0 !important;">
                        <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                            <input type="checkbox" class="form-check-input" id="scheduleSelectAll">
                        </div>
                    </th>
                    <th>[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</th>
                    <th>[% text:action %]</th>
                    <th>[% text:admin_main_schedules_admin_main_schedules_admin_main_schedules_message %]</th>
                    <th>[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]</th>
                    <th>[% text:status %]</th>
                    <th>[% text:latest_result %]</th>
                    <th class="text-end min-w-180px">[% text:actions %]</th>
                </tr>
            </thead>
            <tbody class="fw-bold text-gray-600"></tbody>
        </table>
    </div>
</div>

<form id="
    [% server:value_schedule_form_id %]
    " method="post" enctype="multipart/form-data">
    <div id="drawer_schedules_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_schedules_add_button"
        data-zonely-drawer-close="#drawer_schedules_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'420px', 'md': '900px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:create_additional %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_schedules_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]"><i class="fa fa-times"></i></button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">

                [% server:prepare_form_id %]
                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:name_other %]:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" name="name" maxlength="150"
                            value="
                            [% server:value_values %]
                            "
                            placeholder="[% text:discount_alternate %]" required>
                    </div>
                </div>

                [% server:prepare_regular_action_options %]
                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:operation_type %]:</label>
                    <div class="col-sm-9">
                        <select class="form-select schedule-action-type" name="action_type">

                            [% server:loop_foreach_regular_action_options_as_key_label %]
                                <option value="
                                    [% server:value_key %]
                                    "
                                    [% server:value_visible_action_type %]
                                    >
                                    [% server:value_label %]
                                </option>

                            [% server:end_loop_admin_main_schedules %]
                        </select>
                    </div>
                </div>

                <input type="hidden" class="schedule-api-payload" name="api_payload_json" value="{}">

                <div class="schedule-section" data-section="broadcast-create">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:announcement_title %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="broadcast_title" maxlength="200"
                                value="
                                [% server:value_payload %]
                                "
                                placeholder="[% text:announcement_enter %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:content %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control schedule-rich-editor"
                                data-toggle="textEditor"
                                name="broadcast_content"
                                placeholder="[% text:announcement_content_enter %]">
                                [% server:value_payload_primary %]
                            </textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:tags %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" data-toggle="tagsinput" name="broadcast_tags"
                                value="
                                [% server:value_payload_secondary %]
                                "
                                placeholder="[% text:schedules_update_enter %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:category %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select" name="broadcast_category_id">
                                <option value="">[% text:schedules_update_message_tertiary %]</option>

                                [% server:loop_foreach_broadcast_categories_as_category %]
                                    <option value="
                                        [% server:value_category %]
                                        "
                                        [% server:value_payload_alternate %]
                                        >
                                        [% server:value_category_primary %]
                                    </option>

                                [% server:end_loop_admin_main_schedules_primary %]
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:reviews %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select" name="broadcast_commentscheck">
                                <option value="1"
                                    [% server:value_payload_additional %]
                                    >[% text:open_alternate %]</option>
                                <option value="0"
                                    [% server:value_payload_extended %]
                                    >[% text:offline %]</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:schedules_update_message_additional %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control schedule-broadcast-timeout" name="broadcast_date_timeout"
                                value="
                                [% server:value_payload_fallback %]
                                "
                                placeholder="[% text:schedules_update_message_tertiary %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:image %]:</label>
                        <div class="col-sm-9">
                            <div class="image-input image-input-outline w-100" data-zonely-image-input="true" style="background-image:none">
                                <div class="image-input-wrapper d-flex align-items-center w-100" style="background-image:none"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="change" data-bs-toggle="tooltip" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" name="broadcast_image" accept="image/*">
                                    <input type="hidden" name="broadcast_image_remove" value="0">
                                </label>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" title="[% text:cancel_secondary %]">
                                    <i class="fa fa-undo"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="remove" data-bs-toggle="tooltip" title="[% text:remove_title %]">
                                    <i class="fa fa-trash"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="slider-create">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:name_fallback %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="slider_name" maxlength="200"
                                value="
                                [% server:value_payload_final %]
                                "
                                placeholder="[% text:name_enter_secondary %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:schedules_update_message_extended %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control schedule-rich-editor" data-toggle="textEditor" name="slider_content"
                                placeholder="[% text:schedules_update_schedules_update_enter %]">
                                [% server:value_payload_detail %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:image_tertiary %]:</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" name="slider_image" accept="image/*">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:image_additional %]:</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" name="slider_image2" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="coupon-create">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:coupon_name %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="coupon_name" maxlength="120"
                                value="
                                [% server:value_payload_summary %]
                                "
                                placeholder="[% text:name_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:duration %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select schedule-coupon-duration-status" name="coupon_duration_status">
                                <option value="0">[% text:unlimited %]</option>
                                <option value="1">[% text:timed %]</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6 schedule-coupon-duration-block">
                        <label class="col-sm-3 col-form-label">[% text:end_date %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control schedule-coupon-duration" name="coupon_duration"
                                value="
                                [% server:value_payload_current %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:quantity %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select schedule-coupon-piece-status" name="coupon_piece_status">
                                <option value="0">[% text:permanent %]</option>
                                <option value="1">[% text:limited %]</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6 schedule-coupon-piece-block">
                        <label class="col-sm-3 col-form-label">[% text:schedules_update_message_variant %]:</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" name="coupon_piece" min="1"
                                value="
                                [% server:value_payload_next %]
                                ">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:duet_user_update_message %]:</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <input type="number" class="form-control" name="coupon_discount" min="1" max="100"
                                    value="
                                    [% server:value_payload_previous %]
                                    ">
                                <span class="input-group-text"><i class="fa fa-percent"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:products %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select schedule-coupon-products-status" name="coupon_products_status">
                                <option value="0">[% text:all %]</option>
                                <option value="1">[% text:products_alternate %]</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6 schedule-coupon-products-block">
                        <label class="col-sm-3 col-form-label">[% text:product_secondary %]:</label>
                        <div class="col-sm-9">
                            <div class="input-group mb-4">
                                <input type="text" class="form-control schedule-coupon-product-search" placeholder="[% text:search_products %]">
                                <span class="input-group-text"><i class="fa fa-search"></i></span>
                            </div>
                            <input type="hidden" class="schedule-coupon-products" name="coupon_products"
                                value="
                                [% server:additional_value_payload %]
                                ">
                            <div class="schedule-coupon-products-tree rounded p-3" id="
                                [% server:value_prefix %]
                                _coupon_products_tree" style="max-height:320px;overflow:auto;"></div>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="campaign-update">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:campaign_alternate %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select" name="campaign_week">

                                [% server:loop_foreach_monday_tuesday_wednesday_thursday_friday_saturday_sunday %]
                                    <option value="
                                        [% server:value_campaign_day %]
                                        ">
                                        [% server:value_campaign_day_primary %]
                                    </option>

                                [% server:end_loop_admin_main_schedules_secondary %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:start %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control schedule-campaign-start" name="campaign_start" placeholder="00:00">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:end %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control schedule-campaign-end" name="campaign_end" placeholder="23:59">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:display_alternate %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select schedule-campaign-selection-mode" name="campaign_selection_mode">
                                <option value="normal"
                                    [% server:value_campaign_selection_mode %]
                                    >[% text:ordering %]</option>
                                <option value="random"
                                    [% server:value_campaign_selection_mode_primary %]
                                    >[% text:schedules_update_message_other %]</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-6 schedule-campaign-random-count-block">
                        <label class="col-sm-3 col-form-label">[% text:product_tertiary %]:</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control schedule-campaign-random-count" name="campaign_random_display_count"
                                min="1" step="1" value="
                                [% server:value_campaign_random_display_count %]
                                ">
                        </div>
                    </div>
                    <input type="hidden" class="schedule-campaign-products-json" name="campaign_products_json"
                        value='
                        [% server:value_campaign_rows %]
                        '>

                    <div class="card p-5 rounded mb-6">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <h5 class="mb-0">[% text:products %]</h5>
                            <button type="button" class="btn btn-sm btn-light-primary" data-schedule-campaign-product-add>[% text:product_add %]</button>
                        </div>
                        <div class="schedule-campaign-product-list d-flex flex-column gap-3"></div>
                    </div>
                </div>

                <div class="schedule-section" data-section="maintenance">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:schedules_update_message_fallback %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="maintenance_message" rows="4" placeholder="[% text:message_secondary %]">
                                [% server:extended_additional_value_payload %]
                            </textarea>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="announcement">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:schedules_update_schedules_update_message %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="announcement_message" rows="4" maxlength="1000" placeholder="[% text:announcement_message %]">
                                [% server:extended_extended_additional_value_payload %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:schedules_update_schedules_update_schedules_update_message %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control coloris" name="announcement_color" maxlength="7"
                                value="
                                [% server:extended_extended_extended_additional_value_payload %]
                                " placeholder="#ff6200">
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="notification">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:schedules_update_schedules_update_schedules_update_schedules_update_message %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control schedule-rich-editor" data-toggle="textEditor" name="notification_details"
                                placeholder="[% text:content_enter_tertiary %]">
                                [% server:value_notification_details %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:link_alternate %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="notification_baglanti"
                                value="
                                [% server:value_notification_link %]
                                "
                                placeholder="[% text:schedules_update_schedules_update_schedules_update_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:image %]:</label>
                        <div class="col-sm-9">
                            <div class="image-input image-input-outline w-100 schedule-notification-image-input"
                                data-zonely-image-input="true"
                                style="background-image:none">
                                <div class="image-input-wrapper d-flex align-items-center w-100"
                                    style="background-image:url('
                                    [% server:value_notification_image_path %]
                                    ')"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="change" data-bs-toggle="tooltip" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" name="notification_image" accept="image/*">
                                    <input type="hidden" name="notification_image_remove" value="0">
                                </label>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" title="[% text:cancel_secondary %]">
                                    <i class="fa fa-undo"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="remove" data-bs-toggle="tooltip" title="[% text:remove_title %]">
                                    <i class="fa fa-trash"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="email">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:topic %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="email_subject" maxlength="200"
                                value="
                                [% server:value_email_subject %]
                                "
                                placeholder="[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:message %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control schedule-rich-editor" data-toggle="textEditor" name="email_content"
                                placeholder="[% text:content_extended %]">
                                [% server:value_email_content %]
                            </textarea>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="webhook">
                    <div class="row g-5 align-items-start">
                        <div class="col-lg-8">
                            <div class="form-group mb-5">
                                <label class="form-label">[% text:webhook_url %]:</label>
                                <input type="url" class="form-control" name="webhook_url" maxlength="2000"
                                    value="
                                    [% server:value_webhook_url %]
                                    "
                                    placeholder="https://discord.com/api/webhooks/..." autocomplete="off">
                            </div>
                            <div class="form-group mb-5">
                                <label class="form-label">[% text:title %]:</label>
                                <input type="text" class="form-control" name="webhook_title" maxlength="256"
                                    value="
                                    [% server:value_webhook_title %]
                                    "
                                    placeholder="[% text:discord_message_enter %]">
                            </div>
                            <div class="form-group mb-0">
                                <label class="form-label">[% text:description %]:</label>
                                <textarea class="form-control" name="webhook_description" rows="8" maxlength="4096"
                                    placeholder="[% text:discord_message_enter_alternate %]">
                                    [% server:value_webhook_description %]
                                </textarea>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-label">[% text:message_tertiary %]:</label>
                                <div class="image-input image-input-outline w-100 schedule-webhook-image-input"
                                    data-zonely-image-input="true"
                                    style="background-image:none">
                                    <div class="image-input-wrapper d-flex align-items-center w-100"
                                        style="background-image:url('
                                        [% server:value_webhook_image_path %]
                                        ')"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="change"
                                        data-bs-toggle="tooltip"
                                        title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="webhook_image" accept="image/*">
                                        <input type="hidden" name="webhook_image_remove" value="0">
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="cancel"
                                        data-bs-toggle="tooltip"
                                        title="[% text:cancel_secondary %]">
                                        <i class="fa fa-undo"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="remove"
                                        data-bs-toggle="tooltip"
                                        title="[% text:remove_title %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="popup">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:image_extended %]: <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="image-input image-input-outline giveaways-image w-100 schedule-popup-image-input"
                                data-zonely-image-input="true"
                                style="background-image:none">
                                <div class="image-input-wrapper d-flex align-items-center giveaways-image w-100"
                                    style="background-image:url('
                                    [% server:value_popup_image_path %]
                                    ')"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="change"
                                    data-bs-toggle="tooltip"
                                    data-bs-dismiss="click"
                                    title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" name="popup_image" accept="image/*">
                                    <input type="hidden" name="popup_image_remove" value="0">
                                </label>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="cancel"
                                    data-bs-toggle="tooltip"
                                    data-bs-dismiss="click"
                                    title="[% text:cancel_secondary %]">
                                    <i class="fa fa-trash"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                    data-zonely-image-input-action="remove"
                                    data-bs-toggle="tooltip"
                                    data-bs-dismiss="click"
                                    title="[% text:remove_title %]">
                                    <i class="fa fa-remove"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:name_variant %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="popup_title" maxlength="180"
                                value="
                                [% server:value_popup_title %]
                                "
                                placeholder="[% text:name_enter_alternate %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:popup_copy_message_secondary %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control schedule-rich-editor" data-toggle="textEditor" name="popup_content"
                                placeholder="[% text:popup_copy_enter %]">
                                [% server:value_popup_content %]
                            </textarea>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="page">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:page_title %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="page_title" maxlength="180"
                                value="
                                [% server:value_page_title %]
                                "
                                placeholder="[% text:page_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:tags %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" data-toggle="tagsinput" name="page_tags"
                                value="
                                [% server:value_page_tags %]
                                "
                                placeholder="[% text:schedules_update_enter %]">
                        </div>
                    </div>
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:page_content %]:</label>
                        <div class="col-sm-9">
                            <textarea class="form-control schedule-rich-editor" data-toggle="textEditor" name="page_content"
                                placeholder="[% text:page_content_enter %]">
                                [% server:value_page_content %]
                            </textarea>
                        </div>
                    </div>
                </div>

                <div class="schedule-section" data-section="backup"></div>

                <div class="schedule-section" data-section="server-command">
                    <input type="hidden"
                        class="schedule-server-commands-json"
                        name="server_commands_json"
                        value="
                        [% server:value_server_commands_json %]
                        ">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div></div>
                        <button type="button" class="btn btn-sm btn-light-primary" data-schedule-command-server-add>[% text:server_add %]</button>
                    </div>

                    <div class="schedule-command-server-list d-flex flex-column gap-4"></div>

                    [% server:if_game_servers %]
                        <div class="alert alert-light-danger mt-4 mb-0">
                            [% text:previously_game_a_server %]
                        </div>

                    [% server:end_if_admin_main_schedules %]
                </div>

                <div class="schedule-section" data-section="bulk-discount">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:product_all_discounts_message %]:</label>
                        <div class="col-sm-9">
                            <select class="form-select schedule-global-discounts-status" name="globaldiscountsStatus">
                                <option value="0"
                                    [% server:value_global_discount_status %]
                                    >[% text:offline %]</option>
                                <option value="1"
                                    [% server:value_global_discount_status_primary %]
                                    >[% text:open_alternate %]</option>
                            </select>
                        </div>
                    </div>

                    <div class="schedule-global-discounts-block">
                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:product_all_discounts_message_alternate %]:</label>
                            <div class="col-sm-9">
                                <div class="input-group">
                                    <input type="number"
                                        class="form-control"
                                        name="globaldiscounts"
                                        min="1"
                                        max="100"
                                        step="0.01"
                                        value="
                                        [% server:value_global_discount_rate %]
                                        "
                                        placeholder="[% text:products_enter %]">
                                    <span class="input-group-text"><i class="fa fa-percent"></i></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:duration %]:</label>
                            <div class="col-sm-9">
                                <select class="form-select schedule-global-discounts-duration-status" name="globaldiscountsDurationStatus">
                                    <option value="0"
                                        [% server:value_global_discount_duration_status %]
                                        >[% text:unlimited %]</option>
                                    <option value="1"
                                        [% server:value_global_discount_duration_status_primary %]
                                        >[% text:timed %]</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-6 schedule-global-discounts-duration-block">
                            <label class="col-sm-3 col-form-label">[% text:end_date %]:</label>
                            <div class="col-sm-9">
                                <input type="text"
                                    class="form-control schedule-global-discounts-duration"
                                    name="globaldiscountsDuration"
                                    value="
                                    [% server:value_global_discount_duration %]
                                    "
                                    placeholder="[% text:date_additional %]">
                            </div>
                        </div>

                        <div class="form-group row mb-6">
                            <label class="col-sm-3 col-form-label">[% text:products %]:</label>
                            <div class="col-sm-9">
                                <select class="form-select schedule-global-discounts-product-status" name="globaldiscountsProductStatus">
                                    <option value="0"
                                        [% server:value_global_discount_product_status %]
                                        >[% text:all %]</option>
                                    <option value="1"
                                        [% server:value_global_discount_product_status_primary %]
                                        >[% text:products_alternate %]</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-6 schedule-global-discounts-products-block">
                            <label class="col-sm-3 col-form-label">[% text:product_secondary %]:</label>
                            <div class="col-sm-9">
                                <div class="input-group mb-4">
                                    <input type="text"
                                        class="form-control schedule-global-discounts-product-search"
                                        placeholder="[% text:search_products %]">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                </div>
                                <input type="hidden"
                                    class="schedule-global-discounts-products"
                                    name="globaldiscountsProducts"
                                    value='
                                    [% server:value_global_discount_products %]
                                    '>
                                <div class="schedule-global-discounts-products-tree border rounded p-3"
                                    id="
                                    [% server:value_prefix_primary %]
                                    _global_discounts_products_tree"
                                    style="max-height:320px;overflow:auto;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="schedule-section schedule-products-block" data-section="products">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:products %]:</label>
                        <div class="col-sm-9">
                            <div class="input-group mb-4">
                                <input type="text" class="form-control schedule-product-search" placeholder="[% text:search_products %]">
                                <span class="input-group-text"><i class="fa fa-search"></i></span>
                            </div>
                            <input type="hidden" class="schedule-product-ids" name="product_ids"
                                value='
                                [% server:value_product_ids %]
                                '>
                            <div class="schedule-products-tree border rounded p-3" id="
                                [% server:value_prefix_secondary %]
                                _products_tree" style="max-height:320px;overflow:auto;"></div>
                        </div>
                    </div>
                </div>

                <div class="separator my-7"></div>

                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:date_extended %]:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control schedule-run-at" name="run_at"
                            value="
                            [% server:value_run_at %]
                            " required>
                    </div>
                </div>

                <div class="schedule-section" data-section="finish">
                    <div class="form-group row mb-6">
                        <label class="col-sm-3 col-form-label">[% text:end_tertiary %]:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control schedule-finish-at" name="finish_at"
                                value="
                                [% server:value_finish_at %]
                                "
                                placeholder="[% text:empty_alternate %]">
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]:</label>
                    <div class="col-sm-5">
                        <select class="form-select schedule-type" name="schedule_type">
                            <option value="once"
                                [% server:value_schedule_type %]
                                >[% text:a_secondary %]</option>
                            <option value="hourly"
                                [% server:value_schedule_type_primary %]
                                >[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]</option>
                            <option value="daily"
                                [% server:value_schedule_type_secondary %]
                                >[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]</option>
                            <option value="weekly"
                                [% server:value_schedule_type_alternate %]
                                >[% text:weekly %]</option>
                            <option value="monthly"
                                [% server:value_schedule_type_additional %]
                                >[% text:monthly %]</option>
                        </select>
                    </div>
                    <div class="col-sm-4 schedule-interval-block">
                        <div class="input-group">
                            <input type="number" class="form-control" min="1" max="365" name="interval_value"
                                value="
                                [% server:value_values_primary %]
                                ">
                            <span class="input-group-text schedule-interval-label">[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]</span>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:error_extended %]:</label>
                    <div class="col-sm-9">
                        <select class="form-select" name="max_retries">

                            [% server:loop_foreach_0_1_2_3_5_10_as_retry %]
                                <option value="
                                    [% server:value_retry %]
                                    "
                                    [% server:value_values_secondary %]
                                    >
                                    [% server:value_retry_primary %]
                                </option>

                            [% server:end_loop_admin_main_schedules_alternate %]
                        </select>
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <label class="col-sm-3 col-form-label">[% text:status %]:</label>
                    <div class="col-sm-9 d-flex align-items-center">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                [% server:value_values_alternate %]
                                >
                            <span class="form-check-label">[% text:active_tertiary %]</span>
                        </label>
                    </div>
                </div>

                <div class="separator my-7"></div>

                <div class="form-group row mb-6">
                    <label class="col-sm-3 col-form-label">[% text:schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_schedules_update_message %]:</label>
                    <div class="col-sm-9">
                        <div class="position-relative">
                            <textarea class="form-control font-monospace schedule-generated-command" rows="6" readonly></textarea>
                            <button type="button"
                                class="btn btn-sm btn-light position-absolute top-0 end-0 mt-2 me-2 schedule-command-copy"
                                title="[% text:schedules_update_copy %]">
                                <i class="fa fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>

                [% server:value_csrf %]
            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" class="btn btn-light-primary">[% text:create_extended %]</button>
            </div>
        </div>
    </div>
</form>
[% server:prepare_form_id_primary %]

[% script "Scripts/Pages/main.schedules.php" bundle="search" %]

<div id="scheduleUpdateContainer"></div>
<div id="scheduleLogsContainer"></div>
<div class="d-none" id="scheduleCsrfTokenWrap">
    [% server:value_csrf_primary %]
</div>

[% script "Scripts/Pages/main.schedules.php" bundle="data_table" %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
