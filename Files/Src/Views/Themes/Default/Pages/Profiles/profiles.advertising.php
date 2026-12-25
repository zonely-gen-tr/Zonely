<div class="developer-page developer-page--account developer-page--advertising" data-developer-view="profiles.advertising">
[% server:prepare_mvcfragmentvars %]

<div id="zeAdvertisingPage"
    data-list-url="[% server:value_advertisinglisturl_data_list_url %]"
    data-purchase-url="[% server:value_advertisingpurchaseurl_data_purchase_url %]"
    data-update-url="[% server:value_advertisingupdateurl_data_update_url %]"
    data-logged-in="[% server:value_advertisingloggedin_data_logged_in %]"
    class="zn-advertising-page">

    <div class="vstack gap-4 developer-advertising">
            <header class="card card-body p-3 p-md-4 d-flex flex-row flex-wrap align-items-center justify-content-between gap-3">
                <h1 class="h3 mb-0">[% text:ad_placements %]</h1>
                <output class="fw-semibold px-3 py-2 rounded bg-body-tertiary" data-user-credit>-</output>
            </header>
            [% server:if_not_advertisingloggedin %]
                <p class="alert alert-secondary mb-0" role="alert">[% text:sign_in_to_buy_ads_and_track_approval %]</p>
            [% server:end_not_advertisingloggedin %]
            <div class="row g-4">
                <aside class="col-lg-3">
                    <nav class="card p-3 d-flex flex-row flex-wrap flex-lg-column gap-2"
                        aria-label="[% text:all_packages %]" data-advertising-categories></nav>
                </aside>
                <section class="col-lg-9" aria-label="[% text:all_packages %]">
                    <div class="row row-cols-1 row-cols-md-2 g-3" data-advertising-packages></div>
                </section>
            </div>
            <section class="card">
                <header class="card-header py-3"><h2 class="h5 mb-0">[% text:my_ads %]</h2></header>
                <div class="list-group list-group-flush" data-advertising-campaigns
                    data-position-label="[% text:position %]" data-estimate-label="[% text:estimated_publish %]"
                    data-empty-message="[% text:registration_not_found %]">
                    <p class="list-group-item text-body-secondary mb-0">[% text:registration_not_found %]</p>
                </div>
            </section>
        </div>

<div class="modal fade" id="advertisingPurchaseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <form class="modal-content zn-adv-modal-content" id="advertisingPurchaseForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" data-purchase-title>[% text:ad_purchase_buy %]</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% text:close %]"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="package_id" value="">
                    <input type="hidden" name="remove_logo" value="0">
                    <input type="hidden" name="remove_background" value="0">
                    <ul class="nav nav-tabs mb-4" style="border-bottom:0px !important;">
                        <li class="nav-item"><button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-purchase-general">[% text:general %]</button></li>
                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-purchase-media">[% text:images %]</button></li>
                        <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#adv-purchase-preview">[% text:color_and_preview %]</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="adv-purchase-general">
                            <div class="row g-4">
                                <div class="col-md-6" data-field-title>
                                    <label class="form-label">[% text:title %]</label>
                                    <input type="text" class="form-control" name="title" maxlength="180">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">[% text:target_link %]</label>
                                    <input type="text" class="form-control" name="target_url" placeholder="[% text:url_lowercase %]">
                                </div>
                                <div class="col-md-12" data-field-text>
                                    <label class="form-label">[% text:ad_copy %]</label>
                                    <textarea class="form-control" name="body_text" rows="3" maxlength="700"></textarea>
                                </div>
                                <div class="col-md-12 d-none" data-field-revision>
                                    <label class="form-label">[% text:revision_note %]</label>
                                    <textarea class="form-control" name="revision_note" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="adv-purchase-media">
                            <div class="row g-4">
                                <div class="col-md-6" data-field-logo>
                                    <label class="form-label">[% text:logo %]</label>
                                    <div class="adv-image-input" data-adv-image-input data-logo-preview-wrap data-empty-image="/Files/Assets/media/svg/avatars/blank.svg">
                                        <div class="adv-image-input-wrapper" data-adv-image-preview style="background-image:url('/Files/Assets/media/svg/avatars/blank.svg');"></div>
                                        <div class="adv-image-actions">
                                            <label class="adv-image-action" title="[% text:logo_select %]">
                                                <i class="fa fa-edit"></i>
                                                <input type="file" name="logo_file" accept="image/*" hidden>
                                            </label>
                                            <button type="button" class="adv-image-action d-none" data-adv-image-cancel title="[% text:cancel_alternate %]"><i class="fa fa-undo"></i></button>
                                            <button type="button" class="adv-image-action" data-remove-logo title="[% text:remove_logo %]"><i class="fa fa-remove"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" data-field-background>
                                    <label class="form-label">[% text:banner_area %]</label>
                                    <div class="adv-image-input" data-adv-image-input data-background-preview-wrap data-empty-image="/Files/Assets/media/svg/avatars/blank.svg">
                                        <div class="adv-image-input-wrapper" data-adv-image-preview style="background-image:url('/Files/Assets/media/svg/avatars/blank.svg');"></div>
                                        <div class="adv-image-actions">
                                            <label class="adv-image-action" title="[% text:select_image %]">
                                                <i class="fa fa-edit"></i>
                                                <input type="file" name="background_file" accept="image/*" hidden>
                                            </label>
                                            <button type="button" class="adv-image-action d-none" data-adv-image-cancel title="[% text:cancel_alternate %]"><i class="fa fa-undo"></i></button>
                                            <button type="button" class="adv-image-action" data-remove-background title="[% text:remove_image %]"><i class="fa fa-remove"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="adv-purchase-preview">
                            <div class="row g-4">
                                <div class="col-md-6" data-field-color>
                                    <label class="form-label">[% text:background_plan_color %]</label>
                                    <input type="color" class="form-control form-control-color" name="background_color" value="#111827">
                                </div>
                                <div class="col-md-6" data-field-color>
                                    <label class="form-label">[% text:text_color %]</label>
                                    <input type="color" class="form-control form-control-color" name="text_color" value="#ffffff">
                                </div>
                                <div class="col-lg-7">
                                    <div class="adv-live-preview" data-form-preview></div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="card border">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between py-2"><span class="text-muted">[% text:package %]</span><span class="fw-bold" data-purchase-package>-</span></div>
                                            <div class="d-flex justify-content-between py-2"><span class="text-muted">[% text:buyer %]</span><span class="fw-bold" data-purchase-placement>-</span></div>
                                            <div class="d-flex justify-content-between py-2"><span class="text-muted">[% text:duration %]</span><span class="fw-bold" data-purchase-duration>-</span></div>
                                            <div class="d-flex justify-content-between py-2"><span class="text-muted">[% text:fee %]</span><span class="fw-bold" data-purchase-price>-</span></div>
                                            <div class="text-muted fs-7 mt-3" data-purchase-note></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <span data-advertising-token="purchase">[% server:value_csrf %]</span>
                    <span data-advertising-token="update" class="d-none">[% server:value_csrf_primary %]</span>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    <button type="submit" class="btn btn-primary zn-adv-submit" data-submit-label>[% text:approval_send %]</button>
                </div>
            </form>
        </div>
    </div>
</div>

[% script "Scripts/Profiles/profiles.advertising.php" bundle="page-progress" config="pages_profiles_profiles_advertising_page_progress"  %]
</div>
