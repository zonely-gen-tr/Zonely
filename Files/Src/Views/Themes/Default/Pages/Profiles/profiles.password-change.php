<div class="developer-page developer-page--account developer-page--password-change" data-developer-view="profiles.password-change">
[% server:prepare_mvcfragmentvars %]
[% server:prepare_mvcfragmentvars_primary %]


<div class="zn-password-page">
    <div class="zn-password-card developer-settings">
        <header class="developer-settings-heading">
            <h1 class="card-title">
                [% text:password_change_alternate %]</h1>
        </header>
<div class="card-body">
            <form id="profileChangePassword" class="form zn-password-form vstack gap-3" action="" method="post">

                [% server:if_has_getaccount_discord_id %]

                [% server:elseif_has_getaccount_google_avatar %]

                [% server:else_has_getaccount_discord_id %]
                    <div class="row align-items-center developer-password-field">
                        <label class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:current_password %]:
                        </label>

                        <div class="col-12 col-lg-9">
                            <input
                                type="password"
                                class="form-control"
                                name="currentPassword"
                                placeholder="[% text:enter_current_password_placeholder %]">
                        </div>
                    </div>

                [% server:end_has_getaccount_discord_id %]
                <div class="row align-items-center developer-password-field">
                    <label class="col-12 col-lg-3 col-form-label text-lg-end">
                        [% text:new_password %]:
                    </label>

                    <div class="col-12 col-lg-9">
                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            placeholder="[% text:enter_new_password_placeholder %]">
                    </div>
                </div>

                <div class="row align-items-center developer-password-field">
                    <label class="col-12 col-lg-3 col-form-label text-lg-end">
                        [% text:new_password_again %]:
                    </label>

                    <div class="col-12 col-lg-9">
                        <input
                            type="password"
                            class="form-control"
                            name="passwordRe"
                            placeholder="[% text:confirm_new_password_placeholder %]">
                    </div>
                </div>

                <div class="row g-2 mt-2"><div class="col-12 col-lg-9 offset-lg-3">
                    [% server:value_csrf %]
                    <button
                        type="submit"
                        id="profileChangePasswordSubmit"
                        name="changePassword"
                        class="btn btn-primary">
                        [% text:change %]</button></div>
                </div>
            </form>
        </div>
    </div>
</div>

[% script "Scripts/Profiles/profiles.password-change.php" bundle="page-progress" config="pages_profiles_profiles_password_change_page_progress"  %]

</div>
</div>
</div>
</div>
</div>
</div>
</div>
