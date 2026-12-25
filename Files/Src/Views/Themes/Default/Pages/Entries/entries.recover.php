[% server:prepare_brandtitle_headerbgname_headerbgtype_headerbgurl_authlogourl %]
[% server:prepare_default_auth_background %]

<script src="/Files/Assets/plugins/formrepeater/formrepeater.bundle.js"></script>

<script id="zonely-auth-page-marker">document.documentElement.classList.add('zn-auth-route');</script>
<div class="zn-auth-layout zn-auth-recover">
    <div class="developer-entry-frame">
        <div class="developer-entry-header">
            <a class="zn-auth-logo" href="/" aria-label="[% server:value_brandtitle_aria_label %]">
                <img src="[% server:value_authlogourl_source %]" alt="[% server:value_brandtitle_alt_text %]" width="140" height="42" fetchpriority="high">
            </a>
            <a class="developer-entry-home" href="/">[% text:back_to_home %]</a>
        </div>
        <div class="developer-entry-main">
            [% server:if_get_id_get_token %]
        [% server:prepare_mvcfragmentvars %]
        [% server:if_checktoken_rowcount %]
        <div class="developer-entry-intro">
            <h1 id="entry-title">[% text:password_change %]</h1>
            <div class="zn-auth-subtitle">
                <p>[% text:you_are_about_to_change_your_account_password %]</p>
                <a href="/login" class="developer-entry-action">[% text:cancel %]</a>
            </div>
        </div>
        <form id="recoveryAddForm" class="form developer-entry-form" action="" method="post" aria-labelledby="entry-title">
            <div class="fv-row developer-entry-field zonely-password-meter" id="zonely_password_meter_example_recover" data-zonely-password-meter="true">
                <label class="form-label" for="entry-recover-password">[% text:password_alternate %]</label>
                <div class="input-group password-toggle">
                    <input class="form-control" id="entry-recover-password" type="password" name="password" autocomplete="new-password">
                    <button type="button" class="btn btn-outline-secondary developer-entry-password"
                        data-zonely-password-meter-control="visibility" aria-pressed="false" aria-controls="entry-recover-password" aria-label="[% text:toggle_password_visibility %]">
                        <span data-icon-hidden aria-hidden="true">[% icon "eye_slash_fill" %]</span>
                        <span data-icon-visible class="d-none" aria-hidden="true">[% icon "eye_fill" %]</span>
                    </button>
                </div>
                <div class="login-meter developer-entry-meter" data-zonely-password-meter-control="highlight" aria-hidden="true"><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span></div>
            </div>
            <div class="fv-row developer-entry-field zonely-password-meter" id="zonely_password_meter_example_recover_re" data-zonely-password-meter="true" data-zonely-match="password">
                <label class="form-label" for="entry-recover-confirm-password">[% text:confirm_password %]</label>
                <div class="input-group password-toggle">
                    <input class="form-control" id="entry-recover-confirm-password" type="password" name="passwordRe" autocomplete="new-password">
                    <button type="button" class="btn btn-outline-secondary developer-entry-password"
                        data-zonely-password-meter-control="visibility" aria-pressed="false" aria-controls="entry-recover-confirm-password" aria-label="[% text:toggle_password_visibility %]">
                        <span data-icon-hidden aria-hidden="true">[% icon "eye_slash_fill" %]</span>
                        <span data-icon-visible class="d-none" aria-hidden="true">[% icon "eye_fill" %]</span>
                    </button>
                </div>
                <div class="login-meter developer-entry-meter" data-zonely-password-meter-control="highlight" aria-hidden="true"><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span></div>
            </div>
            <input type="hidden" value="[% server:request_id_field_value %]" name="id">
            [% server:prepare_mvcfragmentvars_primary %]
            <button type="submit" id="recoveruserslist" name="recoverAccount" class="btn btn-primary developer-entry-submit">[% text:change_password_alternate %]</button>
        </form>
        [% server:else_checktoken_rowcount %]
        [% server:run_load %]
        [% server:end_checktoken_rowcount %]
        [% server:else_get_id_get_token %]
        <div class="developer-entry-intro">
            <h1 id="entry-title">[% text:forgot_your_password_question %]</h1>
            <div class="zn-auth-subtitle">
                <p>[% text:enter_email_and_confirm_reminder %]</p>
                <a href="/login" class="developer-entry-action">[% text:remembered_your_password_question %]</a>
            </div>
        </div>
        <form id="recoveryAddForm" class="form developer-entry-form" action="" method="post" aria-labelledby="entry-title">
            <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-recovery-email">[% text:email %]</label>
                <input class="form-control" id="entry-recovery-email" type="email" name="email" autocomplete="email">
            </div>
            [% server:if_getsettings_maillogin_equal %]
            <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-recovery-name">[% text:first_and_last_name %]</label>
                <input class="form-control" id="entry-recovery-name" type="text" name="subname" autocomplete="name">
            </div>
            [% server:end_getsettings_maillogin_equal %]
            [% server:if_getsettings_usernamelogin_equal %]
            <div class="fv-row developer-entry-field">
                <label class="form-label" for="entry-recovery-user">[% text:user_first_name %]</label>
                <input class="form-control" id="entry-recovery-user" type="text" name="subname" autocomplete="username">
            </div>
            [% server:end_getsettings_usernamelogin_equal %]
            [% server:prepare_mvcfragmentvars_tertiary %]
            <button type="submit" id="sendEmails" name="sendEmail" class="btn btn-primary developer-entry-submit">[% text:try_to_remember %]</button>
        </form>
        [% server:end_get_id_get_token %]
        </div>
        <div class="developer-entry-footer">
            <nav class="zn-auth-links" aria-label="[% text:all_agreements %]">
                <a href="/terms/register">[% text:registration_policy %]</a>
                <a href="/terms/privacy">[% text:privacy %]</a>
            </nav>

        </div>
    </div>
</div>

[% script "Scripts/Entries/entries.recover.php" bundle="ktpasswordmeter"  %]

[% script "Scripts/Entries/entries.recover.php" bundle="account-recovery" config="pages_entries_entries_recover_account_recovery"  %]

[% script "Scripts/Entries/entries.recover.php" bundle="control"  %]

[% script "Scripts/Global/spa-core.php" bundle="spa-core" config="navigations_scripts_login_form" attrs="type=\"application/zonely-spa-core\" data-zonely-embedded-spa-core=\"1\"" %]
[% script "Scripts/Global/scripts.php" bundle="header-account" config="navigations_scripts_login_form" %]
[% script "Scripts/Global/scripts.php" bundle="spa-navigation-primary" %]

