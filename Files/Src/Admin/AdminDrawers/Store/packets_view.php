[% server:if_get_id %]

    [% script "Scripts/Store/packets_view.php" bundle="search" %]

    [% server:prepare_packet %]

    <form action="" id="categoryEditForm" method="post" enctype="multipart/form-data">
        <div class="modal fade" tabindex="-1" id="category_edit">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered product-container-two">
                <div class="modal-content">
                    <div class="modal-body p-0 card shadow-none">
                        <div class="card-body bg-light px-12 py-10 rounded-top">
                            <h3 class="fw-bolder fs-1 mb-1">
                                <a href="#" class="text-gray-800">
                                    [% server:value_get_products %]
                                </a>
                            </h3>
                            <div class="text-primary fs-3 mb-9">
                                [% server:value_product_price %]
                            </div>

                            <div class="fs-6 text-gray-600 mb-6">
                                [% text:products %]:
                                <ul class="mt-3">

                                    [% server:loop_foreach_names_as_name %]
                                        <li>-
                                            [% server:value_name %]
                                        </li>

                                    [% server:end_loop_packets_view %]
                                </ul>
                            </div>

                            <table class="table table-borderless align-middle fw-bold">
                                <tbody>

                                    [% server:if_empty_commission_amount_commission_amount_0 %]
                                        <tr>
                                            <td class="text-gray-600 ps-0">[% text:tax %] (%
                                                [% server:value_commission_percent %]
                                                ):</td>
                                            <td class="text-dark pe-0 text-end">
                                                <span class="text-danger">+
                                                    [% server:value_commission_amount %]
                                                    [% server:value_get_settings %]
                                                </span>
                                            </td>
                                        </tr>

                                    [% server:end_if_packets_view %]
                                    <tr>
                                        <td class="text-gray-600 ps-0">[% text:payable_amount %]:</td>
                                        <td class="text-dark pe-0 text-end">
                                            <span
                                                id="newPrice"
                                                data-amount="
                                                [% server:value_product_price_primary %]
                                                "
                                                class="text-primary">
                                                [% server:value_product_price_secondary %]
                                                [% server:value_get_settings_primary %]
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <input type="hidden" class="inputPackets" id="inputPackets" name="inputPackets" value="
                                [% server:value_get_products_primary %]
                                ">
                        </div>
                    </div>

                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                        <div class="d-flex flex-row-reverse gap-3">
                            <button type="button" id="buyProductButton" class="btn btn-primary">[% text:buy_now %]</button>
                            <button type="button" class="btn btn-rounded btn-light-info addToCartButton" data-buynow="false">[% text:add_to_cart %]</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

[% server:end_if_packets_view_primary %]

[% script "Scripts/Store/packets_view.php" bundle="drawer_runtime" %]

[% script "Scripts/Store/packets_view.php" bundle="drawer_runtime_primary" %]

[% script "Scripts/Store/packets_view.php" bundle="runtime" %]
