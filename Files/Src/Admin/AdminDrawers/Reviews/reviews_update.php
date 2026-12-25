[% server:if_get_id_get_user_id %]

    [% script "Scripts/Reviews/reviews_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="reviewsEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_reviews_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_reviews_edit_button" data-zonely-drawer-close="#drawer_reviews_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '600px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:customer_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_reviews_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-5">
                        <label for="selectCategory" class="col-sm-2 col-form-label">[% text:product %]:</label>
                        <div class="col-sm-10">

                            [% server:prepare_comment_for_product %]
                            <select class="form-select" data-control="select2" name="urununForID" data-placeholder="[% text:select_your_product_placeholder %]"
                                [% server:value_comment_for_product %]
                                >

                                [% server:if_comment_for_product_row_count_0 %]

                                    [% server:loop_foreach_comment_for_product_as_get_comment_for_product %]
                                        <option value="
                                            [% server:value_get_comment_for_product %]
                                            ">
                                            [% server:value_get_comment_for_product_primary %]
                                        </option>

                                    [% server:end_loop_reviews_update %]

                                [% server:else_reviews_update %]
                                    <option>[% text:product_not_found %]</option>

                                [% server:end_if_reviews_update %]
                            </select>
                        </div>
                    </div>
                    <div class="form-group row" style="margin-bottom:50px;">
                        <label for="textareaMessage" class="col-sm-2 col-form-label">[% text:comment_alternate %]:</label>
                        <div class="col-sm-10">
                            <textarea id="textareaMessage_
                                [% server:request_id_primary %]
                                " name="yorumun" class="rounded form-control d-none" placeholder="Yorumunuzu girin.">
                                [% server:value_get_notifications %]
                            </textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-5" style="margin-top:100px;">
                        <label for="selectCategory" class="col-sm-3 col-form-label">[% text:reviews_update_message %]:</label>
                        <div class="col-sm-9">
                            <div class="rating">
                                <input class="rating-input" name="rating" value="0" checked type="radio" id="zonely_rating_input_0" />
                                <label class="rating-label" for="zonely_rating_input_1">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "drawer_reviews_update_icon" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="1" type="radio" id="zonely_rating_input_1" />
                                <label class="rating-label" for="zonely_rating_input_2">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "drawer_reviews_update_icon" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="2" type="radio" id="zonely_rating_input_2" />
                                <label class="rating-label" for="zonely_rating_input_3">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "drawer_reviews_update_icon" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="3" type="radio" id="zonely_rating_input_3" />
                                <label class="rating-label" for="zonely_rating_input_4">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "drawer_reviews_update_icon" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="4" type="radio" id="zonely_rating_input_4" />
                                <label class="rating-label" for="zonely_rating_input_5">
                                    <span class="svg-icon svg-icon-1">

                                        [% icon "drawer_reviews_update_icon" %]
                                    </span>
                                </label>
                                <input class="rating-input" name="rating" value="5" type="radio" id="zonely_rating_input_5" />
                                <label class="btn btn-light fw-bolder btn-sm rating-label me-4" for="zonely_rating_input_0" style="margin-left:30px;">
                                    [% text:reset %]
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" value="
                    [% server:request_id_secondary %]
                    " name="id">
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Reviews/reviews_update.php" bundle="data_table" %]

[% server:end_if_reviews_update_primary %]
