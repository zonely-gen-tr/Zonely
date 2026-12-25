[% server:prepare_mvcfragmentvars %]
[% server:prepare_default_auth_background %]

<input type="hidden" name="next" id="loginNext" value="[% server:value_next_field_value %]">
[% script "Scripts/Entries/entries.login.php" bundle="login-next" config="pages_entries_entries_login_login_next"  %]

<script id="zonely-auth-page-marker">document.documentElement.classList.add('zn-auth-route');</script>
<script src="/Files/Assets/plugins/formrepeater/formrepeater.bundle.js"></script>

<div class="zn-auth-layout zn-auth-login">
    <div class="developer-entry-frame">
        <div class="developer-entry-header">
            <a class="zn-auth-logo" href="/" aria-label="[% server:value_brandtitle_aria_label %]">
                <img src="[% server:value_authlogourl_source %]" alt="[% server:value_brandtitle_alt_text %]" width="140" height="42" fetchpriority="high">
            </a>
            <a class="developer-entry-home" href="/">[% text:back_to_home %]</a>
        </div>
        <div class="developer-entry-main">
            <div class="developer-entry-intro">
            <h1 id="entry-title">[% text:welcome_back %]</h1>
            <div class="zn-auth-subtitle">
                <p>[% text:sign_in_and_continue_with_the_community %]</p>
                <a href="/register" class="developer-entry-action">[% text:create_account_alert %]</a>
            </div>
        </div>
        <form id="loginForm" class="form developer-entry-form" action="" method="post" aria-labelledby="entry-title">
            [% server:if_getsettings_maillogin_equal %]
            <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-login-mail">[% text:email %]</label>
                <input class="form-control" id="entry-login-mail" type="text" name="mail" autocomplete="email" inputmode="email" value="[% server:value_host_field_value %]">
            </div>
            [% server:end_getsettings_maillogin_equal %]

            [% server:if_getsettings_usernamelogin_equal %]
            <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-login-user">[% text:user_name %]</label>
                <input class="form-control" id="entry-login-user" type="text" name="username" autocomplete="username" value="[% server:value_host %]">
            </div>
            [% server:end_getsettings_usernamelogin_equal %]

            <div class="fv-row developer-entry-field zonely-password-meter">
                <label class="form-label" for="entry-login-password">[% text:password %]</label>
                <div class="input-group password-toggle" id="zonely_password_meter_example2" data-kt-password-meter="true">
                    <input class="form-control" id="entry-login-password" type="password" name="password" autocomplete="current-password" value="[% server:value_host_primary %]">
                    <button type="button" class="btn btn-outline-secondary developer-entry-password"
                        data-zonely-password-meter-control2="visibility" aria-pressed="false" aria-controls="entry-login-password" aria-label="[% text:toggle_password_visibility %]">
                        <span data-icon-hidden aria-hidden="true">[% icon "eye_slash_fill" %]</span>
                        <span data-icon-visible class="d-none" aria-hidden="true">[% icon "eye_fill" %]</span>
                    </button>
                </div>

            </div>
            <div class="developer-entry-options">
                [% server:if_not_empty_addons_remember_me_addons_remember_me %]
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="rememberMe" name="rememberMe" value="1">
                    <label class="form-check-label" for="rememberMe">[% text:remember_me %]</label>
                </div>
                [% server:end_prepare_mvcfragmentvars_primary %]
                <a href="/recovery" id="zonely_login_signin_form_password_reset_button">[% text:forgot_password_question %]</a>
            </div>

            [% server:if_getsettings_turnstilestatus_equal %]
            <div class="cf-turnstile" data-sitekey="[% server:value_getsettings_turnstilesitekey_data_sitekey %]"></div>
            [% server:end_getsettings_turnstilestatus_equal %]
            [% server:prepare_mvcfragmentvars_tertiary %]
            <button type="submit" id="loginButton" name="login" class="btn btn-primary developer-entry-submit">[% text:sign_in %]</button>

            [% server:prepare_addons %]
            <div class="social-grid developer-entry-providers">
                    [% server:if_addon_on_addons_google_verify_google_verify_google %]
                    <button type="button" class="btn btn-outline-secondary social-btn"
                        onclick="window.open('[% endpoint:social_start %]?provider=google', 'socialPopup', 'width=600,height=900')">[% text:google %]</button>
                    [% server:end_addon_on_addons_google_verify_google_verify_google %]
                    [% server:if_addon_on_addons_discord_verify_discord_verify_discord %]
                    <button type="button" class="btn btn-outline-secondary social-btn"
                        onclick="window.open('[% endpoint:social_start %]?provider=discord', 'socialPopup', 'width=600,height=900')">[% text:discord %]</button>
                    [% server:end_addon_on_addons_discord_verify_discord_verify_discord %]
                    [% server:if_addon_on_addons_steam_verify_steam_verify_steam %]
                    <button type="button" class="btn btn-outline-secondary social-btn"
                        onclick="window.open('[% endpoint:social_start %]?provider=steam', 'socialPopup', 'width=600,height=900')">[% text:steam %]</button>
                    [% server:end_addon_on_addons_steam_verify_steam_verify_steam %]
                    [% server:if_addon_on_addons_cfx_verify_cfx_verify_fivem %]
                    <button type="button" class="btn btn-outline-secondary social-btn"
                        onclick="window.open('[% endpoint:social_start %]?provider=cfx', 'socialPopup', 'width=600,height=900')">[% text:cfx_uppercase %]</button>
                    [% server:end_addon_on_addons_cfx_verify_cfx_verify_fivem %]
                    [% server:if_addon_on_addons_microsoft_verify_microsoft_verify_microsoft %]
                    <button type="button" class="btn btn-outline-secondary social-btn"
                        onclick="window.open('[% endpoint:social_start %]?provider=microsoft', 'socialPopup', 'width=600,height=900')">[% text:microsoft %]</button>
                    [% server:end_addon_on_addons_microsoft_verify_microsoft_verify_microsoft %]
                    [% server:if_addon_on_addons_xbox_verify_xbox_verify_xbox %]
                    <button type="button" class="btn btn-outline-secondary social-btn"
                        onclick="window.open('[% endpoint:social_start %]?provider=xbox', 'socialPopup', 'width=600,height=900')">[% text:xbox %]</button>
                    [% server:end_addon_on_addons_xbox_verify_xbox_verify_xbox %]
            </div>
        </form>
        </div>
        <div class="developer-entry-footer">
            <nav class="zn-auth-links" aria-label="[% text:all_agreements %]">
                <a href="/terms/register">[% text:registration_policy %]</a>
                <a href="/terms/privacy">[% text:privacy %]</a>
            </nav>

        </div>
    </div>
</div>

<div id="twoFactorContainer"></div>

[% server:prepare_mvcfragmentvars_alternate %]
[% script "Scripts/Global/scripts.php" bundle="header-account" config="navigations_scripts_login_form" %]
[% script "Scripts/Global/spa-core.php" bundle="spa-core" config="navigations_scripts_login_form" attrs="type=\"application/zonely-spa-core\" data-zonely-embedded-spa-core=\"1\"" %]
[% script "Scripts/Global/scripts.php" bundle="spa-navigation-primary" %]
[% script "Scripts/Entries/entries.login.php" bundle="source-tracker" config="pages_entries_entries_login_source_tracker"  %]

[% script "Scripts/Entries/entries.login.php" bundle="login-form" config="pages_entries_entries_login_login_form"  %]
[% script "Scripts/Entries/entries.login.php" bundle="getscore"  %]

[% server:if_getsettings_turnstilestatus_equal_primary %]

    [% script "Scripts/Entries/entries.login.php" bundle="turnstile"  %]
[% server:end_getsettings_turnstilestatus_equal_primary %]
[% server:if_get_token_get_id %]

    [% script "Scripts/Entries/entries.login.php" bundle="account-recovery" config="pages_entries_entries_login_account_recovery"  %]
[% server:end_get_token_get_id %]

