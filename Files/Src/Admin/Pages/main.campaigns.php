[% server:prepare_csrf %]

[% style "Styles/Pages/main.campaigns.php" %]

<form action="" id="campaingsForm" method="post" enctype="multipart/form-data">
    [% server:value_admin_main_campaigns %]

    <div class="card shadow-sm mb-6">
        <div class="card-body">
            <div class="mb-5">
                <h5 class="mb-0">[% text:product_display %]</h5>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4">
                    <label class="campaign-mode-option d-flex gap-3
                        [% server:value_is_random_mode %]
                        ">
                        <input
                            class="form-check-input campaign-mode-input"
                            type="radio"
                            name="selection_mode"
                            value="normal"
                            [% server:value_is_random_mode_primary %]
                            >

                        <span>
                            <span class="campaign-mode-title d-block">
                                [% text:display_secondary %]
                            </span>
                            <span class="campaign-mode-description">
                                [% text:products_tertiary %]
                            </span>
                        </span>
                    </label>
                </div>

                <div class="col-lg-4">
                    <label class="campaign-mode-option d-flex gap-3
                        [% server:value_is_random_mode_secondary %]
                        ">
                        <input
                            class="form-check-input campaign-mode-input"
                            type="radio"
                            name="selection_mode"
                            value="random"
                            [% server:value_is_random_mode_alternate %]
                            >

                        <span>
                            <span class="campaign-mode-title d-block">
                                [% text:display_tertiary %]
                            </span>
                            <span class="campaign-mode-description">
                                [% text:products_additional %]
                            </span>
                        </span>
                    </label>
                </div>

                <div
                    class="col-lg-4"
                    id="campaignRandomCountColumn"
                    [% server:value_is_random_mode_additional %]
                    >
                    <label class="form-label">[% text:admin_main_campaigns_product %]</label>
                    <input
                        type="number"
                        id="campaignRandomDisplayCount"
                        name="random_display_count"
                        class="form-control card"
                        min="1"
                        step="1"
                        value="
                        [% server:value_current_random_count %]
                        "
                        [% server:value_is_random_mode_extended %]
                        >
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm campaings-wrapper mb-6">
        <div class="card-body">
            <div class="row d-flex align-items-center">
                <div class="col-4">
                    <select
                        id="selectCategoryID"
                        class="form-control card"
                        data-toggle="select"
                        data-minimum-results-for-search="-1"
                        name="week">

                        [% server:prepare_days %]
                        <option value="
                            [% server:value_day %]
                            "
                            [% server:value_selected %]
                            >
                            [% server:value_day_primary %]
                        </option>

                    [% server:end_loop_admin_main_campaigns %]
                </select>
            </div>

            <div class="col-4">
                <input
                    type="text"
                    name="start"
                    class="form-control start-date card"
                    placeholder="[% text:date_variant %]"
                    value="
                    [% server:value_row %]
                    ">
            </div>

            <div class="col-4">
                <input
                    type="text"
                    name="end"
                    class="form-control end-date card"
                    placeholder="[% text:end_date_alternate %]"
                    value="
                    [% server:value_row_primary %]
                    ">
            </div>
        </div>
    </div>
</div>

<template id="product-item-template">
    <div
        class="campaign-product-row product-item
        [% server:value_is_random_mode_fallback %]
        "
        draggable="true">

        <div>
            <button
                type="button"
                class="campaign-drag-handle"
                title="[% text:variants_copy_message_alternate %]"
                aria-label="[% text:variants_copy_message_alternate %]">

                <i data-feather="menu"></i>
            </button>
        </div>

        <div>
            <select class="form-select form-select-solid product-select" data-control="select2">

                [% server:run_admin_main_campaigns %]
            </select>
        </div>

        <div class="campaign-percent-field">
            <input
                type="number"
                class="form-control text-white border-0 product-discount-rate"
                placeholder="[% text:discount %]"
                min="0"
                max="100"
                step="0.01">
        </div>

        <div class="campaign-normal-only">
            <input
                type="number"
                class="form-control text-white border-0 product-stock"
                placeholder="[% text:stock %]"
                step="1">
        </div>

        <div class="campaign-percent-field campaign-random-only">
            <input
                type="number"
                class="form-control text-white border-0 product-display-rate"
                placeholder="[% text:schedules_update_message_alternate %]"
                min="0"
                max="100"
                step="0.01"
                value="50">
        </div>

        <div class="campaign-product-action">
            <button
                type="button"
                class="w-50px btn btn-icon btn-sm btn-light-danger delete-product">
                <i data-feather="trash-2"></i><span class="visually-hidden">[% text:remove_title %]</span>
            </button>
        </div>
    </div>
</template>

<div class="card campaign-products-card bg-dark text-white p-5 rounded mb-6">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h5 class="mb-0">[% text:products %]</h5>
        <button type="button" class="btn btn-sm btn-light-primary" id="addProductBtn">
            [% text:add %]
        </button>
    </div>

    <div class="campaign-products-table">
        <div
            id="campaignProductHeader"
            class="campaign-product-row campaign-product-header
            [% server:value_is_random_mode_final %]
            ">
            <div></div>
            <div>[% text:product_name %]</div>
            <div>[% text:discount %]</div>
            <div class="campaign-normal-only">[% text:stock %]</div>
            <div class="campaign-random-only">[% text:schedules_update_message_alternate %]</div>
            <div></div>
        </div>

        <div id="productList" class="d-flex flex-column gap-3">

            [% server:if_empty_existing_items %]

                [% server:loop_foreach_existing_items_as_index_item %]

                    [% server:prepare_product_id %]

                    <div
                        class="campaign-product-row product-item
                        [% server:value_is_random_mode_detail %]
                        "
                        draggable="true"
                        data-index="
                        [% server:value_index %]
                        ">

                        <div>
                            <button
                                type="button"
                                class="campaign-drag-handle"
                                title="[% text:variants_copy_message_alternate %]"
                                aria-label="[% text:variants_copy_message_alternate %]">

                                <i data-feather="menu"></i>
                            </button>
                        </div>

                        <div>
                            <select
                                name="products[
                                [% server:value_index_primary %]
                                ][id]"
                                class="form-select form-select-solid product-select"
                                data-control="select2">

                                [% server:prepare_visited %]
                            </select>
                        </div>

                        <div class="campaign-percent-field">
                            <input
                                type="number"
                                name="products[
                                [% server:value_index_secondary %]
                                ][discount_rate]"
                                class="form-control text-white border-0 product-discount-rate"
                                placeholder="[% text:discount %]"
                                min="0"
                                max="100"
                                step="0.01"
                                value="
                                [% server:value_saved_discount_rate %]
                                ">
                        </div>

                        <div class="campaign-normal-only">
                            <input
                                type="number"
                                name="products[
                                [% server:value_index_alternate %]
                                ][stock]"
                                class="form-control text-white border-0 product-stock"
                                placeholder="[% text:stock %]"
                                step="1"
                                value="
                                [% server:value_item %]
                                ">
                        </div>

                        <div class="campaign-percent-field campaign-random-only">
                            <input
                                type="number"
                                name="products[
                                [% server:value_index_additional %]
                                ][display_rate]"
                                class="form-control text-white border-0 product-display-rate"
                                placeholder="[% text:schedules_update_message_alternate %]"
                                min="0"
                                max="100"
                                step="0.01"
                                value="
                                [% server:value_saved_display_rate %]
                                ">
                        </div>

                        <div class="campaign-product-action">
                            <button
                                type="button"
                                class="w-50px btn btn-icon btn-sm btn-light-danger delete-product">
                                <i data-feather="trash-2"></i><span class="visually-hidden">[% text:remove_title %]</span>
                            </button>
                        </div>
                    </div>

                [% server:end_loop_admin_main_campaigns_primary %]

            [% server:end_if_admin_main_campaigns %]
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-4 mt-6">
    <button
        type="submit"
        class="btn btn-rounded btn-sm btn-light-info"
        name="updateCampaings">
        [% text:changes_save %]
    </button>
</div>
</form>

[% script "Scripts/Pages/main.campaigns.php" bundle="search" %]

[% script "Scripts/Pages/main.campaigns.php" bundle="form_submit" %]
