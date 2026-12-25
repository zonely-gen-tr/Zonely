[% server:prepare_mvcfragmentvars %]
[% server:prepare_default_auth_background %]

<script src="/Files/Assets/plugins/formrepeater/formrepeater.bundle.js"></script>

<script id="zonely-auth-page-marker">document.documentElement.classList.add('zn-auth-route');</script>
<div class="zn-auth-layout zn-auth-register">
    <div class="developer-entry-frame">
        <div class="developer-entry-header">
            <a class="zn-auth-logo" href="/" aria-label="[% server:value_brandtitle_aria_label %]">
                <img src="[% server:value_authlogourl_source %]" alt="[% server:value_brandtitle_alt_text %]" width="140" height="42" fetchpriority="high">
            </a>
            <a class="developer-entry-home" href="/">[% text:back_to_home %]</a>
        </div>
        <div class="developer-entry-main">
            <div class="developer-entry-intro">
            <h1 id="entry-title">[% text:create_your_account %]</h1>
            <div class="zn-auth-subtitle">
                <p>[% text:complete_your_details_and_join_the_community %]</p>
                <a href="/login" class="developer-entry-action">[% text:sign_in %]</a>
            </div>
        </div>
        [% server:privacy_open %]
        <form id="registerForm" class="form developer-entry-form" action="" method="post" aria-labelledby="entry-title">
            [% server:if_getsettings_namelastnameregister_equal %]
            <div class="developer-entry-fields-pair">
                <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-register-first-name">[% text:first_name %]</label>
                <input class="form-control" id="entry-register-first-name" type="text" name="subname" autocomplete="given-name">
            </div>
                <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-register-last-name">[% text:last_name %]</label>
                <input class="form-control" id="entry-register-last-name" type="text" name="lastname" autocomplete="family-name">
            </div>
            </div>
            [% server:end_getsettings_namelastnameregister_equal %]

            [% server:if_getsettings_usernameregister_equal %]
            <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-register-user">[% text:user_name %]</label>
                <input class="form-control" id="entry-register-user" type="text" name="nick" autocomplete="username">
            </div>
            [% server:end_getsettings_usernameregister_equal %]

            [% server:loop_areas_as_area %]
            <div class="fv-row developer-entry-field">
                <label class="developer-entry-custom-field">
                    <span class="form-label">[% server:value_area_name %]
                        [% server:if_area_is_required_equal %]<span class="text-danger">*</span>[% server:end_area_is_required_equal %]
                    </span>
                    [% server:if_area_type_equal_text %]
                    <input class="form-control" type="text" name="area[[% server:value_area_id_field_name %]]"
                        placeholder="[% server:value_area_description_placeholder %]" [% server:value_area_is_required %]>
                    [% server:elseif_area_type_equal_number %]
                    <input class="form-control" type="number" name="area[[% server:value_area_id %]]"
                        placeholder="[% server:value_area_description %]" [% server:value_area_is_required_primary %]>
                    [% server:end_area_type_equal_text %]
                </label>
            </div>
            [% server:end_areas_as_area %]

            <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-register-email">[% text:email %]</label>
                <input class="form-control" id="entry-register-email" type="email" name="email" autocomplete="email">
            </div>
            <div class="developer-entry-fields-pair">
                <div class="fv-row developer-entry-field zonely-password-meter" id="zonely_password_meter_password" data-zonely-password-meter="true">
                <label class="form-label" for="entry-register-password">[% text:password_alternate %]</label>
                <div class="input-group password-toggle">
                    <input class="form-control" id="entry-register-password" type="password" name="password" autocomplete="new-password">
                    <button type="button" class="btn btn-outline-secondary developer-entry-password"
                        data-zonely-password-meter-control2="visibility" aria-pressed="false" aria-controls="entry-register-password" aria-label="[% text:toggle_password_visibility %]">
                        <span data-icon-hidden aria-hidden="true">[% icon "eye_slash_fill" %]</span>
                        <span data-icon-visible class="d-none" aria-hidden="true">[% icon "eye_fill" %]</span>
                    </button>
                </div>
                <div class="login-meter developer-entry-meter" data-zonely-meter="highlight" aria-hidden="true"><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span></div>
            </div>
                <div class="fv-row developer-entry-field zonely-password-meter" id="zonely_password_meter_confirm" data-zonely-password-meter="true" data-zonely-match="password">
                <label class="form-label" for="entry-register-confirm-password">[% text:confirm_password %]</label>
                <div class="input-group password-toggle">
                    <input class="form-control" id="entry-register-confirm-password" type="password" name="cpassword" autocomplete="new-password">
                    <button type="button" class="btn btn-outline-secondary developer-entry-password"
                        data-zonely-password-meter-control2="visibility" aria-pressed="false" aria-controls="entry-register-confirm-password" aria-label="[% text:toggle_password_visibility %]">
                        <span data-icon-hidden aria-hidden="true">[% icon "eye_slash_fill" %]</span>
                        <span data-icon-visible class="d-none" aria-hidden="true">[% icon "eye_fill" %]</span>
                    </button>
                </div>
                <div class="login-meter developer-entry-meter" data-zonely-meter="highlight" aria-hidden="true"><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span></div>
            </div>
            </div>

            [% server:if_getsettings_turnstilestatus_equal %]
            <div class="cf-turnstile" data-sitekey="[% server:value_getsettings_turnstilesitekey_data_sitekey %]"></div>
            [% server:end_getsettings_turnstilestatus_equal %]

            [% server:prepare_mvcfragmentvars_primary %]
            <button type="submit" id="registerButton" name="registeruserslist" class="btn btn-primary developer-entry-submit">[% text:sign_up %]</button>
        </form>
        [% server:privacy_close %]
        </div>
        <div class="developer-entry-footer">
            <nav class="zn-auth-links" aria-label="[% text:all_agreements %]">
                <a href="/terms/register">[% text:registration_policy %]</a>
                <a href="/terms/privacy">[% text:privacy %]</a>
            </nav>

        </div>
    </div>
</div>
[% server:prepare_mvcfragmentvars_tertiary %]
[% script "Scripts/Global/scripts.php" bundle="header-account" config="navigations_scripts_login_form" %]
[% script "Scripts/Global/spa-core.php" bundle="spa-core" config="navigations_scripts_login_form" attrs="type=\"application/zonely-spa-core\" data-zonely-embedded-spa-core=\"1\"" %]
[% script "Scripts/Global/scripts.php" bundle="spa-navigation-primary" %]
[% script "Scripts/Entries/entries.register.php" bundle="source-tracker" config="pages_entries_entries_register_source_tracker"  %]

[% script "Scripts/Entries/entries.register.php" bundle="register-form" config="pages_entries_entries_register_register_form"  %]
[% script "Scripts/Entries/entries.register.php" bundle="clamp"  %]

[% server:if_getsettings_turnstilestatus_equal_primary %]

    [% script "Scripts/Entries/entries.register.php" bundle="turnstile"  %]
[% server:end_getsettings_turnstilestatus_equal_primary %]

