<div class="developer-page developer-page--payment developer-page--goldbanks" data-developer-view="profiles.goldbanks">
[% server:prepare_mvcfragmentvars %]

[% server:prepare_decpayd_units_checked_i %]
<article class="card product-container zl-shop-product mb-3 overflow-hidden">
            <figure class="m-0 p-3 bg-body-tertiary text-center">
                [% server:if_ismultiple %]
                    <div class="d-flex justify-content-center flex-wrap gap-2">
                        [% server:loop_images_as_image %]
                            <img src="[% server:value_image_source %]" class="object-fit-cover rounded" width="40" height="40" alt="">
                        [% server:end_images_as_image %]
                    </div>
                [% server:elseif_not_empty_images %]
                    <img class="lozad object-fit-contain img-fluid" data-src="[% server:value_images_data_src %]" width="160" height="110" alt="">
                [% server:end_ismultiple %]
            </figure>
            <div class="card-body">
                <h2 class="h5">
                    [% server:if_card_view_url_not_equal %]
                        <a href="[% server:value_card_view_url_alternate %]">[% server:value_title %]</a>
                    [% server:else_card_view_url_not_equal %]
                        <a class="[% server:value_card_action_class %]" [% server:value_card_action_attrs_primary %]>[% server:value_title_primary %]</a>
                    [% server:end_card_view_url_not_equal %]
                </h2>
                <p class="text-body-secondary mb-2">[% server:value_card_description %]</p>
                [% server:if_paidfree_not_equal %]
                    <p class="fw-semibold mb-0">-[% server:value_offer_gold %] [% text:gold %]</p>
                [% server:end_paidfree_not_equal %]
            </div>
            <footer class="card-footer d-flex flex-wrap align-items-center gap-2 justify-content-between">
                <div>[% server:text_price_or_sales_label %] [% server:run_zonelygoldrenderrating %]</div>
                <div class="d-flex flex-wrap gap-2">
                    [% server:if_not_empty_card_show_view_card_view_url %]
                        <a class="btn btn-outline-secondary" href="[% server:value_card_view_url_alternate %]">[% text:view %]</a>
                    [% server:end_not_empty_card_show_view_card_view_url %]
                    [% server:if_not_ismultiple_empty_card_show_view %]
                        <button type="button" class="btn btn-primary [% server:value_card_action_class_css_class %]"
                            [% server:value_card_action_attrs %]>[% text:buy_now %]</button>
                    [% server:end_not_ismultiple_empty_card_show_view %]
                </div>
            </footer>
        </article>

[% server:prepare_mvcfragmentvars_afksummary_today_date_getafkcoinsreader %]
<div class="row g-0 g-xl-5 g-xxl-8 zn-gold-page">
    <div class="mb-4">
        <div class="">

            [% server:if_addons_goldstatus_equal %]
                <section class="vstack gap-3 mb-3">
                <header class="card card-body flex-row flex-wrap align-items-center justify-content-between gap-2">
                    <h1 class="h3 mb-0">[% text:gold_central_bank %]</h1>
                    <span class="badge text-bg-secondary fs-6">[% server:result_usergolds %] [% text:gold %]</span>
                </header>
                <div class="nav nav-pills flex-wrap gap-2 zn-gold-tabbar" role="tablist">
                    <button type="button" data-bs-toggle="tab" href="#ilerleme1"
                        class="bukkitserver nav-link active">
                        [% text:rewards %]
                    </button>
<button type="button" data-bs-toggle="tab" href="#ilerleme2"
                        class="bukkitserver nav-link">
                        [% text:store_data_bs_original_title %]
                    </button>
<button type="button" data-bs-toggle="tab" href="#ilerleme3"
                        class="bukkitserver nav-link">
                        [% text:terms %]
                    </button>
<button type="button" data-bs-toggle="tab" href="#ilerleme4"
                        class="bukkitserver nav-link [% server:value_getnavigationveriabletertiary_css_class %]">
                        [% text:gift_do %]
                    </button>
<button type="button" data-bs-toggle="tab" href="#ilerleme5"
                        class="bukkitserver nav-link">
                        [% text:play_win %]
                    </button>
                </div>
            </section>
        </div>

<div class="tab-content" id="myTabContent">
                <div class="tab-pane fade active show" id="ilerleme1" role="tabpanel">
                    <div class="row">
                        <div class="col-xxl-12">
                            <div class="card card-docs flex-row-fluid mb-2 zn-gold-rewards-card">
                                <div class="card-body fs-6 px-10px-lg-15 text-gray-700 row">
                                    <div class="col-xxl-7 px-md-4 pt-md-4 pb-md-3">
                                        <div class="text-center">

                                            <div class="card border-0 bg-body-tertiary mb-3">
                                                <div class="card-body p-4 p-lg-5">
                                                    <div class="d-flex align-items-start align-items-lg-center gap-4">

                                                        <div class="flex-shrink-0 position-relative d-flex align-items-center justify-content-center"
                                                            style="width:80px;height:80px;">
                                                            <span class="svg-icon svg-icon-warning position-absolute opacity-15">

                                                                [% icon "warning" %]
                                                            </span>

                                                            <span class="svg-icon svg-icon-warning position-absolute">

                                                                [% icon "earn_gold_every_30_seconds" %]
                                                            </span>
                                                        </div>

                                                        <div class="text-start flex-grow-1">
                                                            <p class="text-body mb-0">
                                                                [% text:earn_gold_every_30_seconds %] <br>[% text:earning_gold_again %] <span class="malafatiye">[% text:loading_alternate %]</span>
                                                                [% text:remaining %] <br>
                                                                [% text:total %]                                                                        [% server:value_today_date %] [% text:duration_suffix %]                                                                        [% server:value_getafkcoinsreader_coinim %] [% text:gold_earned %]</p>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card border-0 bg-body-tertiary mb-3">
                                                <div class="card-body p-4 p-lg-5">

                                                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mb-3">
                                                        <div class="fw-semibold text-body">
                                                            [% text:connection_create %] <span class="badge text-bg-warning ms-2">[% text:zero_2_gold %]</span>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex justify-content-center">
                                                        <iframe src="[% endpoint:linkvertise_router %]"
                                                            class="border-0 rounded-3"
                                                            style="width: 260px; height: 60px;"></iframe>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-xxl-5 pt-md-4">

                                        [% server:if_getaccount_discord_id %]
                                            <div class="timeline-label">

                                                <div class="timeline-item align-middle">

                                                    [% server:prepare_data %]

                                                    [% server:loop_data_as_getgiveawayservers %]

                                                        [% server:prepare_mvcfragmentvars_primary %]
                                                        <div class="col-12 rounded p-4 ribbon ribbon-top" style="background:#23272A;">

                                                            [% server:if_getdiscordservercheckerminenix_status_equal %]
                                                                <div class="ribbon-label fw-bolder bg-primary" style="margin-right:-5px;color:#fff;">[% text:joined %]

                                                                    [% icon "check_lg" %]
                                                                </div>

                                                            [% server:end_getdiscordservercheckerminenix_status_equal %]
                                                            <p class="fw-bolder text-uppercase" style="color:#AFAFAF;font-size:10px;">
                                                                [% text:invited_to_join_a_server %]</p>

                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div class="col-2 symbol symbol-50px align-middle">
                                                                    <img id="server_logo_[% server:value_getgiveawayservers_discord_id_element_id %]" src="" alt="[% text:server_logo %]" />
                                                                </div>
                                                                <div class="col" style="margin-left:-10px;">
                                                                    <span class="fw-bolder text-white" style="font-size:12px;">
                                                                        <span id="server_name_[% server:value_getgiveawayservers_discord_id %]"></span>
                                                                    </span>
                                                                    <span class="d-flex justify-content-start gap-2" style="color:#B2B1B1;font-size:12px;">
                                                                        <span>

                                                                            [% icon "goldbanks_circle_fill" %]
                                                                            <span id="counting_[% server:value_getgiveawayservers_discord_id_primary %]"></span>
                                                                            [% text:online %]</span>
                                                                        <span>

                                                                            [% icon "circle_fill_alternate" %]
                                                                            <span id="total_members_[% server:value_getgiveawayservers_discord_id_tertiary %]"></span>
                                                                            [% text:total_user %]</span>
                                                                    </span>
                                                                </div>

                                                                [% server:if_getdiscordservercheckerminenix_status_not_equal %]
                                                                    <div class="col-2">
                                                                        <a href="[% server:value_getgiveawayservers_discord_url %]" class="btn btn-sm btn-primary btn-hover-primary" style="background:#008080;">[% text:join %]</a>
                                                                    </div>

                                                                [% server:end_getdiscordservercheckerminenix_status_not_equal %]
                                                            </div>
                                                        </div>

                                                        [% script "Scripts/Profiles/profiles.goldbanks.php" bundle="guildid" config="pages_profiles_profiles_goldbanks_guildid"  %]

                                                    [% server:end_prepare_mvcfragmentvars_primary %]
                                                </div>
                                            </div>

                                        [% server:else_data_as_getgiveawayservers %]
                                            <div class="card card-body bg-body-tertiary border-0 gap-2">
                                                <span class="svg-icon svg-icon-2hx svg-icon-light me-4 mb-5 mb-sm-0">

                                                    [% icon "discord_account_must_be_linked" %]
                                                </span>
                                                <div class="d-flex flex-column text-body">
                                                    <h4 class="h5 mb-2">[% text:discord_account_must_be_linked %]</h4>
                                                    <span>[% text:account_linking_required_to_earn_gold %]</span>
                                                    <a target="popup" onclick="window.open('/discord-verify-round-router','name','width=600,height=10000')" class="d-flex align-items-center col mt-4 btn btn-dark">
                                                        <span class="svg-icon svg-icon-1">

                                                            [% icon "account_linking_required_to_earn_gold" %]
                                                        </span>[% text:account_link %]</a>
                                                </div>
                                            </div>

                                        [% server:end_data_as_getgiveawayservers %]
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="tab-pane fade" id="ilerleme2" role="tabpanel">
                    <div class="card card-body zn-gold-shop-panel">
                        <div class="row g-3 g-xl-4 d-flex justify-content-start">

                            [% server:prepare_mvcfragmentvars_tertiary %]

                            [% server:loop_goldoffers_as_offer %]
                                <div class="col-xxl-3 col-lg-12 product-container zl-shop-product-card">

                                    [% server:if_offer_hooktype_equal %]
                                        <div class="symbol" style="display:block!important;">
                                            <div class="card zl-shop-product h-100">
                                                <div class="card-body p-0">
                                                    <div class="overlay rounded overflow-hidden">
                                                        <div class="overlay-wrapper rounded text-center">
                                                            <img data-src="https://pics.clipartpng.com/Gold_Coins_PNG_Clipart-664.png" alt="" class="lozad mw-100 w-150px py-4">
                                                        </div>
                                                    </div>
                                                    <span class="ribbon ribbon-start ribbon-clip start-0 zl-shop-price-ribbon">
                                                        <div class="ribbon-label zl-shop-price">
                                                            <span class="d-flex align-items-center">-[% server:value_offer_gold_primary %] [% text:gold %]</span>
                                                            <span class="ribbon-inner bg-warning"></span>
                                                        </div>
                                                    </span>
                                                    <div class="text-center mt-5 mb-md-0 mb-lg-5 mb-5 d-flex flex-column zl-shop-card-content">
                                                        <a class="fs-4 fw-bolder text-gray-800 text-hover-info mb-1">[% server:value_offer_credit %] [% server:value_getsettings_cashname %]</a>
                                                        <span class="fs-6 p-3">[% text:when_purchasing_with_gold %] [% server:value_getsettings_cashname_primary %] [% text:credited_to_your_account_lowercase %]</span>
                                                    </div>
                                                </div>
                                                <div class="card-footer d-flex justify-content-between zonely-shop-card-actions">
                                                    <a class="btn fw-bolder btn-light-info col-12 goldCreditBuy zonely-shop-card-action" data-credit="[% server:value_offer_credit_data_credit %]" data-gold="[% server:value_offer_gold_data_gold %]">[% text:buy_now %]</a>
                                                </div>
                                            </div>
                                        </div>

                                    [% server:elseif_offer_hooktype_equal %]

                                        [% server:prepare_offerproducts_productid %]

                                    [% server:else_offer_hooktype_equal %]

                                        [% server:prepare_npay %]

                                        [% server:if_npay %]

                                            [% server:prepare_slugcreate %]
                                            <div class="card zl-shop-product h-100">
                                                <div class="card-header border-0 justify-content-end ribbon ribbon-start ribbon-clip card-whutebombom-suri">
                                                    <div class="ribbon-label" style="background:#EAB210;">-[% server:value_offer_gold_tertiary %] [% text:gold %]<span class="ribbon-inner"></span></div>
                                                    <div class="card-title">[% text:server %] #[% server:value_npay_npayid %]</div>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="symbol" style="display:block!important;margin-top:-5px;">
                                                        <div class="bg-info rounded text-center mb-5 p-4">
                                                            <span style="filter:grayscale(100%) brightness(1) invert();">[% server:value_npay_svg %]</span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 d-flex justify-content-center mb-4">
                                                            <div class="card" style="margin-top:-10%;">
                                                                <div class="card-body"><span class="fw-bolder">[% server:value_npay_title %] #[% server:value_npay_npayid_primary %]<span class="d-inline-block position-absolute h-3px bottom-0 end-0 start-0 bg-dark translate rounded"></span></span></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12" style="margin-top:-20px;">
                                                            <a href="/server/gold/[% server:value_offer_id_url %]/process/[% server:value_npay_npayid_url %]" class="col-12 btn btn-dark my-2 d-flex align-items-center text-center justify-content-center">
                                                                <span class="svg-icon svg-icon-1">

                                                                    [% icon "pc_display" %]
                                                                </span>
                                                                <span>[% text:view %]</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        [% server:end_npay %]

                                    [% server:end_offer_hooktype_equal %]
                                </div>

                            [% server:end_goldoffers_as_offer %]
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="ilerleme3" role="tabpanel">
                    <div class="card zn-gold-rules-card">
                        <div class="p-4">
                            <h1 class="py-4">[% text:terms_of_use_alternate %]
                            </h1>
                            <p>
                                - [% text:gold_cannot_be_gifted_in_fraud_cases %]</p>
                            <p>
                                - [% server:result_content %] </p>
                            <p>
                                - [% text:leaving_discord_servers_reduces_gold_notice %]</p>
                            <p>
                                - [% server:result_content_primary %] </p>
                            <h1 class="py-4">[% text:how_it_works %]
                            </h1>
                            <p>
                                - [% text:spent_gold_cannot_be_refunded %]</p>
                            <p>
                                - [% text:deleted_item_liability_notice %]</p>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="ilerleme4" role="tabpanel">
                    <form id="giveGold" action="" class="mx-auto form" method="post" enctype="multipart/form-data" id="identifier">

                        <div class="card zn-gold-gift-card">
                            <div class="card-body row">
                                <div class="form-group row mb-4">
                                    <label for="inputname" class="col-sm-2 col-form-label">[% text:user %]: <span class="text-danger">*</span></label>
                                    <div class="col-sm-10">
                                        <select class="form-select form-select-transparent" data-zonely-select2="true" name="user" id="zonely_docs_select2_users3">
                                            <option></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group row">
                                        <label for="inputPrice" class="col-sm-2 col-form-label">[% text:amount %]:</label>
                                        <div class="col-sm-10">
                                            <div class="input-group">
                                                <input type="number" id="inputPrice" class="form-control" name="gold" placeholder="[% text:send_amount_placeholder %]" aria-label="[% text:amount_to_send %]" aria-describedby="ariaPrice">
                                                <span class="input-group-text">[% text:gold %]</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer ">
                                <div class="clearfix">
                                    <div class="d-flex justify-content-end">
                                        [% server:value_csrf %] <button type="submit" class="btn btn-rounded btn-dark" name="giftGold">[% text:send %]</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="tab-pane fade mt-3 zn-gold-play-pane" id="ilerleme5" role="tabpanel">
                    <div class="alert alert-dark py-4">
                        [% server:result_content_tertiary %] </div>
                    <iframe id="my-iframe" src="about:blank" data-src="https://www.krunker.io/" data-loaded="false" width="100%" height="500"></iframe>
                </div>
            </div>
        </div>

        

    [% server:else_prepare_mvcfragmentvars_tertiary %]
    </div>
    <div class="col-12" style="margin-bottom:400px;">
        <div class="alert alert-dismissible bg-light-danger d-flex flex-column flex-sm-row align-items-center px-5">
            <span class="svg-icon svg-icon-2hx svg-icon-light-danger me-4 mb-5 mb-sm-0">

                [% icon "droplet_fill" %]

            </span>
            <div class="d-flex flex-column text-danger pe-0 pe-sm-4">
                <h4 class="mb-2 text-danger">[% text:gold_system_active_disabled %]</h4>
                <span class="d-flex gap-6 align-items-center">
                    [% text:this_area_current_temporarily_closed %]</span>
            </div>
        </div>
    </div>
</div>

[% server:end_prepare_mvcfragmentvars_tertiary %]
</div>
</div>
</div>
<div id="gold-container"></div>
<div id="product-container"></div>
<div id="minecraft-container"></div>
<div id="skin-viewer-container"></div>
<div id="cosmetic-view-container"></div>
<div id="skin-affiliation-container"></div>
<div id="packets-container"></div>
[% script "Scripts/Profiles/profiles.goldbanks.php" bundle="select-fields" config="pages_profiles_profiles_goldbanks_select_fields"  %]

</div>
</div>
</div>
</div>
</div>
</div>
</div>
