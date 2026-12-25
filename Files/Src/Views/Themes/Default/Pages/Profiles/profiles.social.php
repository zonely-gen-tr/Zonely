<div class="developer-page developer-page--account developer-page--social" data-developer-view="profiles.social">
[% server:prepare_mvcfragmentvars %]
[% server:prepare_mvcfragmentvars_primary %]

[% server:if_is_null_addons_social_addons_social_equal %]


    <div class="zn-socials-page">
        <div class="zn-socials-card developer-settings">
            <header class="developer-settings-heading">
                <div class="d-flex flex-column">
                    <h1 class="card-title m-0 fw-bolder text-gray-800">
                        [% text:social_media %]</h1>
                </div>
            </header>
<div class="card-body">
                <form id="profileSocials" class="form zn-socials-form vstack gap-3" action="" method="post">

                    <div class="row align-items-center zn-social-row">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:your_discord_name %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <input
                                type="text"
                                class="form-control"
                                name="discordNick"
                                value="[% server:value_getprofiles_discord_field_value %]"
                                placeholder="[% text:enter_your_discord_name_placeholder %]">
                        </div>
                    </div>

                    <div class="row align-items-center zn-social-row">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:location %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <input
                                type="text"
                                class="form-control"
                                name="locationProfile"
                                value="[% server:value_getprofiles_location_field_value %]"
                                placeholder="[% text:enter_your_location_placeholder %]">
                        </div>
                    </div>

                    <div class="row align-items-center zn-social-row">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:instagram_label %]
                        </label>
                        <div class="col-12 col-lg-9">
                            <input
                                type="text"
                                class="form-control"
                                name="instagramProfile"
                                value="[% server:value_getprofiles_instagram_field_value %]"
                                placeholder="[% text:instagram_account_enter_placeholder %]">
                        </div>
                    </div>

                    <div class="row align-items-center zn-social-row">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:facebook_label %]
                        </label>
                        <div class="col-12 col-lg-9">
                            <input
                                type="text"
                                class="form-control"
                                name="facebookProfile"
                                value="[% server:value_getprofiles_facebook_field_value %]"
                                placeholder="[% text:facebook_account_enter_placeholder %]">
                        </div>
                    </div>

                    <div class="row align-items-center zn-social-row">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:twitter_label %]
                        </label>
                        <div class="col-12 col-lg-9">
                            <input
                                type="text"
                                class="form-control"
                                name="twitterProfile"
                                value="[% server:value_getprofiles_twitter_field_value %]"
                                placeholder="[% text:twitter_account_enter_placeholder %]">
                        </div>
                    </div>

                    <div class="row align-items-start zn-social-row">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:signature %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <textarea
                                class="rounded form-control d-none codeEditor"
                                name="profileImza">[% server:value_getprofiles_signature %]</textarea>
                        </div>
                    </div>

                    <div class="row align-items-start zn-social-row">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:information_variant %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <textarea
                                class="form-control d-none codeEditor2"
                                name="profileInfo">[% server:value_getprofiles_info %]</textarea>
                        </div>
                    </div>

                    <div class="row g-2 mt-2"><div class="col-12 col-lg-9 offset-lg-3">
                        [% server:value_csrf %] <button
                            type="submit"
                            id="profileSocialsSubmit"
                            name="socialEdit"
                            class="btn btn-primary">
                            [% text:save %]</button></div>
                    </div>

                </form>
            </div>
        </div>

        [% script "Scripts/Profiles/profiles.social.php" bundle="page-progress" config="pages_profiles_profiles_social_page_progress"  %]
    </div>

[% server:end_is_null_addons_social_addons_social_equal %]
</div>
</div>
</div>
</div>
</div>
</div>
</div>
