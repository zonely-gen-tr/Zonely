<div class="developer-page developer-page--utility developer-page--verify" data-developer-view="main.verify">
[% server:prepare_csrf_addons_tokenparam_mvcfragmentvars_rec %]
        <section class="card mx-auto col-lg-8">
        <div class="card-body d-grid gap-3 p-4 p-lg-5">
            <div>
                <h1 class="h4">[% text:account_verified_alert %]</h1>
                <p class="text-body-secondary mb-0">[% server:value_message %]</p>
            </div>
            <div>
                [% server:if_has_getaccount_id %]
                    <a href="/profile" class="btn btn-primary">[% text:go_to_my_profile %]</a>
                [% server:else_has_getaccount_id %]
                    <a href="/login" class="btn btn-primary">[% text:sign_in %]</a>
                [% server:end_has_getaccount_id %]
            </div>
        </div>
    </section>
        [% script "Scripts/Main/main.verify.php" bundle="icons"  %]
        [% server:prepare_mvcfragmentvars_row_csrf %]
        <section class="card mx-auto col-lg-8">
        <div class="card-body d-grid gap-3 p-4 p-lg-5">
            <div>
                <h1 class="h4">[% text:email_verification %]</h1>
                <p class="text-body-secondary mb-0">[% text:account_verification_required_check_email_or_resend %]</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button id="updateMail" type="button" class="btn btn-outline-secondary">[% text:email_address_update %]</button>
                <button id="resendEmailBtn" type="button" class="btn btn-primary">[% text:again_verification_send %]</button>
            </div>
        </div>
    </section>
        <div id="twoFactorContainer"></div>
        [% script "Scripts/Main/main.verify.php" bundle="two-factor" config="pages_main_main_verify_two_factor"  %]
</div>
