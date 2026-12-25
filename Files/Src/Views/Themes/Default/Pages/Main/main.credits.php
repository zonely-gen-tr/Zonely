<div class="developer-page developer-page--payment developer-page--credits" data-developer-view="main.credits">
[% server:prepare_sourcecpay_activecpay_sourcecpay %]


<main class="zn-credit-store">
    <div class="developer-page-body">
        [% server:if_shopier_notice %]
        <div class="alert alert-info zn-credit-notice" role="note">
            [% t "Shopier, ödemenizin doğrulanabilmesi için e-posta adresinizi talep etmektedir. Ödeme sırasında lütfen web sitesi hesabınızda kayıtlı olan e-posta adresini kullanın." %]
        </div>
        [% server:end_shopier_notice %]

        [% server:prepare_mvcfragmentvars %]
        <div data-developer-paged=".col:has(.zn-credit-card)" data-page-size="20" data-page-label="[% t "Sayfalama" %]" data-page-prev="[% text:back %]" data-page-next="[% text:next %]" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3">

            [% server:if_remoteprovider_equal_shopier %]

                [% server:if_shopiererror %]
                    <div class="col-12">
                        <div class="alert alert-danger border-0">

                            [% server:if_shopiererror_equal_store_not_found %]
                                [% text:invalid_shopier_store_link_or_slug %]

                            [% server:else_shopiererror_equal_store_not_found %]
                                [% text:failed_to_load_shopier_products %]

                            [% server:end_shopiererror_equal_store_not_found %]
                        </div>
                    </div>

                [% server:elseif_empty_shopierproducts %]
                    <div class="col-12">
                        <div class="alert alert-warning border-0">[% text:shopier_product_not_found %]</div>
                    </div>

                [% server:else_shopiererror %]

                    [% server:loop_shopierproducts_as_product %]

                        [% server:prepare_productid_productname_productimage_producturl_productprice %]
<div class="col">
        <article class="card h-100 overflow-hidden zn-credit-card">
            <div class="bg-body-tertiary ratio ratio-16x9">[% server:if_not_empty_productimage %]
        <img class="object-fit-contain p-3" src="[% server:value_productimage_source %]" alt="[% server:value_productname_alt_text %]" loading="lazy">
        [% server:else_not_empty_productimage %]
            <span class="d-grid align-content-center justify-content-center"><i data-developer-icon="credit-card" aria-hidden="true"></i></span>
        [% server:end_not_empty_productimage %]</div>
            <div class="card-body">
                <h2 class="h5 mb-2">[% server:value_productname %]</h2>
                <p class="mb-0 fw-semibold">[% server:value_creditamount %] [% server:value_cashname %]</p>
                
            </div>
            <div class="card-footer"><button type="button" class="btn btn-primary w-100 shopier-buy" data-product-url="[% server:value_producturl_data_product_url %]"
                data-product-id="[% server:value_productid_data_product_id %]">[% server:value_productprice_productcurrency %]</button></div>
        </article>
    </div>

[% server:end_shopierproducts_as_product %]

                [% server:end_shopiererror %]

            [% server:elseif_remoteprovider_equal_tebex %]

                [% server:if_tebexerror %]
                    <div class="col-12">
                        <div class="alert alert-danger border-0">[% text:failed_to_load_tebex_products %]</div>
                    </div>

                [% server:elseif_empty_tebexpackages %]
                    <div class="col-12">
                        <div class="alert alert-warning border-0">[% text:tebex_product_not_found %]</div>
                    </div>

                [% server:else_tebexerror %]

                    [% server:loop_tebexpackages_as_package %]

                        [% server:prepare_packageid_packagename_packageimage_packageprice_packagecurrency %]
<div class="col">
        <article class="card h-100 overflow-hidden zn-credit-card">
            <div class="bg-body-tertiary ratio ratio-16x9">[% server:if_not_empty_packageimage %]
        <img class="object-fit-contain p-3" src="[% server:value_packageimage_source %]" alt="[% server:value_packagename_alt_text %]" loading="lazy">
        [% server:else_not_empty_packageimage %]
            <span class="d-grid align-content-center justify-content-center"><i data-developer-icon="credit-card" aria-hidden="true"></i></span>
        [% server:end_not_empty_packageimage %]</div>
            <div class="card-body">
                <h2 class="h5 mb-2">[% server:value_packagename %]</h2>
                <p class="mb-0 fw-semibold">[% server:value_creditamount_primary %] [% server:value_cashname_primary %]</p>
                
            </div>
            <div class="card-footer"><button type="button" class="btn btn-primary w-100 tebex-buy" data-package-id="[% server:value_packageid_data_package_id %]">
                [% server:value_packageprice_packagecurrency %]
            </button></div>
        </article>
    </div>

[% server:end_tebexpackages_as_package %]

                [% server:end_tebexerror %]

            [% server:else_remoteprovider_equal_shopier %]

                [% server:loop_credits_as_credit %]

                    [% server:prepare_id_data_creditamountlocal_bonus_image_name %]
<div class="col">
        <article class="card h-100 overflow-hidden zn-credit-card">
            <div class="bg-body-tertiary ratio ratio-16x9"><img class="object-fit-contain p-3" src="[% server:value_image_source %]" alt="[% server:value_name_alt_text %]" loading="lazy"></div>
            <div class="card-body">
                <h2 class="h5 mb-2">[% server:value_name %]</h2>
                <p class="mb-0 fw-semibold">[% server:value_creditamountlocal %] [% server:value_cashname_tertiary %]</p>
                [% server:if_bonus %]
                <p class="mb-0 text-success">+[% server:value_bonus %] [% server:value_cashname_alternate %] [% text:bonus_alert_uppercase %]</p>
            [% server:end_bonus %]
            [% server:if_stocktype_equal_limited_stock_not_equal %]
                <p class="mb-0 text-body-secondary">[% text:limited_stock %]: [% server:value_stock %] [% text:quantity %]</p>
            [% server:end_stocktype_equal_limited_stock_not_equal %]
            </div>
            <div class="card-footer"><button type="button" id="go" class="btn btn-primary w-100" data-id="[% server:value_id_data_id %]" data-credit="[% server:value_finalprice_data_credit %]">
                [% server:if_globaldiscountactive_hasproductdiscount %]
                    <del class="me-1 opacity-75">[% server:value_pricewithcomm %]</del> [% server:value_finalprice %]
                [% server:else_globaldiscountactive_hasproductdiscount %]
                    [% server:value_finalprice_primary %]
                [% server:end_globaldiscountactive_hasproductdiscount %]
            </button></div>
        </article>
    </div>

[% server:end_credits_as_credit %]

            [% server:end_remoteprovider_equal_shopier %]
        </div>
    </div>
</main>
[% script "Scripts/Main/main.credits.php" bundle="direct-checkout" config="pages_main_main_credits_direct_checkout"  %]
</div>
