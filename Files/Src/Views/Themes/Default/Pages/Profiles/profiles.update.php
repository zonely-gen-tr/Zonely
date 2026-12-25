<div class="developer-page developer-page--account developer-page--update" data-developer-view="profiles.update">
[% server:prepare_mvcfragmentvars %]
[% server:prepare_mvcfragmentvars_primary %]


<div class="zn-profile-settings-page">
    <div class="zn-profile-settings-card developer-settings">
        <header class="developer-settings-heading">
            <div class="d-flex flex-column">
                <h1 class="card-title m-0 fw-bolder text-gray-800">
                    [% text:profile_settings %]</h1>
            </div>
        </header>
<div class="card-body py-4">
            <form id="profileSettings" class="vstack gap-4" action="" method="post" enctype="multipart/form-data">

                <div class="row g-2">
                    <label for="email" class="col-12 col-lg-3 col-form-label text-lg-end">
                        [% text:email_address_alternate %]:
                    </label>
                    <div class="col-12 col-lg-9">
                        <input
                            id="email"
                            type="email"
                            class="form-control"
                            name="email"
                            placeholder="[% text:example %]: name@example.com"
                            value="[% server:value_getaccount_email_field_value %]"
                            required>
                    </div>
                </div>

                [% server:if_addons_privateavatars_equal %]
                    

                    <div class="row g-2">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:profile_picture %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <div class="d-flex flex-column flex-sm-row gap-4 align-items-start align-items-sm-center">
                                <div class="image-input image-input-outline" data-zonely-image-input="true" data-zonely-image-kind="avatar" data-empty-image="/Files/Assets/media/svg/avatars/blank.svg" style="background-image: url(/Files/Assets/media/svg/avatars/blank.svg)">
                                    <div class="image-input-wrapper w-125px h-125px" style="background-image: url([% server:value_getaccount_id %])"></div>

                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" value="0" data-zonely-image-remove>
                                    </label>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:profile_top_image %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <div class="zn-settings-image-shell">
                                <div class="image-input image-input-outline w-100" data-zonely-image-input="true" data-zonely-image-kind="header" data-empty-image="/Files/Assets/media/svg/avatars/blank.svg" style="background-image: url(/Files/Assets/media/svg/avatars/blank.svg)">
                                    <div class="image-input-wrapper w-100" style="min-height: 160px; background: url([% server:value_getaccount_id_primary %]) center / cover no-repeat;"></div>

                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image2" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" value="0" data-zonely-image-remove>
                                    </label>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:profile_background %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <div class="zn-settings-image-shell">
                                <div class="image-input image-input-outline w-100" data-zonely-image-input="true" data-zonely-image-kind="body" data-empty-image="/Files/Assets/media/svg/avatars/blank.svg" style="background-image: url(/Files/Assets/media/svg/avatars/blank.svg)">
                                    <div class="image-input-wrapper w-100" style="min-height: 180px; background: url([% server:value_getaccount_id_tertiary %]) center / cover no-repeat;"></div>

                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image3" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" value="0" data-zonely-image-remove>
                                    </label>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                                        data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                [% server:end_addons_privateavatars_equal %]
                

                [% server:prepare_addonssettings_istfaon %]

                [% server:if_addonssettings_tfa_status_equal %]
                    <div class="row g-2">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">[% text:two_fa_label_uppercase %]</label>

                        <div class="col-12 col-lg-9">
                            <div class="profile-2fa">
                                <div class="d-flex justify-content-between align-items-center gap-3">

                                    <div class="pe-md-4">
                                        <div class="fw-bolder text-gray-900 mb-1">
                                            [% text:two_factor_verification %]</div>
                                        <div id="profile-two-factor-description" class="text-body-secondary">
                                            [% text:mobile_login_security_prompt %]</div>
                                    </div>

                                    <div class="form-check form-switch developer-inline-switch"><input
                                        type="checkbox"
                                        class="form-check-input" role="switch" aria-describedby="profile-two-factor-description" aria-label="[% text:two_factor_open_close_aria_label %]"
                                        name="tfa_status"
                                        id="tfa_status_input"
                                        value="1"
                                        [% server:value_istfaon %]></div>
                                </div>
                            </div>
                        </div>
                    </div>

                [% server:end_addonssettings_tfa_status_equal %]
                <div class="row g-2"><label for="firstName" class="col-12 col-lg-3 col-form-label text-lg-end">
                                    [% text:first_name %]</label><div class="col-12 col-lg-9"><input
                                    type="text"
                                    id="firstName"
                                    class="form-control"
                                    name="adin"
                                    placeholder="[% text:first_name %]"
                                    value="[% server:value_getaccount_realsubname_field_value %]"></div></div>
<div class="row g-2"><label for="lastName" class="col-12 col-lg-3 col-form-label text-lg-end">
                                    [% text:last_name_alternate %]</label><div class="col-12 col-lg-9"><input
                                    type="text"
                                    id="lastName"
                                    class="form-control"
                                    name="soyadin"
                                    placeholder="[% text:last_name_alternate %]"
                                    value="[% server:value_getaccount_lastname_field_value %]"></div></div>

                [% server:if_has_getaccount_discord_id %]

                [% server:elseif_has_getaccount_google_avatar %]

                [% server:else_has_getaccount_discord_id %]
                    <div class="row g-2">
                        <label for="password" class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:password %]:
                        </label>
                        <div class="col-12 col-lg-9">
                            <input
                                id="password"
                                type="password"
                                class="form-control"
                                name="password"
                                placeholder="[% text:enter_current_password_to_confirm_changes_placeholder %]">
                        </div>
                    </div>

                [% server:end_has_getaccount_discord_id %]
                <div class="row g-2 mt-2"><div class="col-12 col-lg-9 offset-lg-3">
                    [% server:value_csrf %] <button
                        type="submit"
                        id="profileSettingsSubmit"
                        name="updateuserslist"
                        class="btn btn-primary">
                        [% text:save %]</button></div>
                </div>

            </form>
        </div>

    </div>
</div>

<div id="profile-update-tfa-container"></div>

[% script "Scripts/Profiles/profiles.update.php" bundle="icons" config="pages_profiles_profiles_update_icons"  %]

[% script "Scripts/Profiles/profiles.update.php" bundle="account-recovery" config="pages_profiles_profiles_update_account_recovery"  %]
</div>
</div>
</div>
</div>
</div>
</div>
</div>
