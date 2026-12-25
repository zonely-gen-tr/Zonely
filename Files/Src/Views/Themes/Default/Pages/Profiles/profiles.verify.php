<div class="developer-page developer-page--account developer-page--verify" data-developer-view="profiles.verify">
[% server:prepare_mvcfragmentvars %]


<section class="card developer-required-verification">
            <header class="card-header py-3">
                <h1 class="h4 mb-1">[% text:action_required %]</h1>
                <p class="mb-0 text-body-secondary">[% text:account_sign_in_to_be_able_for_email_address_enter %]</p>
            </header>
            <form id="loginForm" data-developer-verify-form class="card-body d-grid gap-3" action="" method="post" enctype="multipart/form-data">
                <div>
                    <label class="form-label" for="requiredMail">[% text:email %]</label>
                    <input id="requiredMail" class="form-control" type="email" name="email" autocomplete="email" maxlength="254" required
                        aria-describedby="developer-required-mail-note" placeholder="[% text:email_secondary %]">
                    <p class="form-text mb-0" id="developer-required-mail-note">[% text:add_the_email_address_for_your_account_to_continue %]</p>
                </div>
                [% server:value_csrf %]
                <div><button type="submit" id="resendEmailBtn" name="login" class="btn btn-primary">[% text:save %]</button></div>
            </form>
        </section>

[% script "Scripts/Profiles/profiles.verify.php" bundle="page-progress" config="pages_profiles_profiles_verify_page_progress"  %]

</div>
</div>
</div>
</div>
</div>
</div>
</div>
