<div class="developer-page developer-page--community developer-page--votepage" data-developer-view="main.votepage">
[% server:prepare_voteslisturl_votesbeginurl_votesverifyurl_votesloggedin %]
        <section id="zeVotesPage" class="zn-votes-page vstack gap-3"
            data-list-url="[% server:value_voteslisturl_data_list_url %]"
            data-begin-url="[% server:value_votesbeginurl_data_begin_url %]"
            data-verify-url="[% server:value_votesverifyurl_data_verify_url %]"
            data-logged-in="[% server:value_votesloggedin_data_logged_in %]">
            <header class="card card-body">
                <h1 class="h3 mb-3">[% text:vote_give %]</h1>
                <dl class="row row-cols-2 row-cols-md-4 g-3 mb-0">
                    <div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:total_vote %]</dt>
                            <dd class="h4 mb-0" data-vote-stat-total>0</dd>
                        </div>
<div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:this_month %]</dt>
                            <dd class="h4 mb-0" data-vote-stat-month>0</dd>
                        </div>
<div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:this_week %]</dt>
                            <dd class="h4 mb-0" data-vote-stat-week>0</dd>
                        </div>
<div class="col">
                            <dt class="text-body-secondary fw-normal">[% text:today %]</dt>
                            <dd class="h4 mb-0" data-vote-stat-today>0</dd>
                        </div>
                </dl>
            </header>
            [% server:if_not_votesloggedin %]
                <p class="alert alert-secondary mb-0" role="alert">[% text:sign_in_to_claim_voting_reward %]</p>
            [% server:end_not_votesloggedin %]
            <div class="row g-3">
                <div class="col-12 col-lg-8"><div class="row g-3" data-vote-sites-grid></div></div>
                <aside class="col-12 col-lg-4">
                    <div class="vstack gap-3">
                        <section class="card">
                            <header class="card-header py-3"><h2 class="h5 mb-0">[% text:top_voters %]</h2></header>
                            <div class="card-body vstack gap-2" data-vote-top-list></div>
                        </section>
                        <section class="card">
                            <header class="card-header py-3"><h2 class="h5 mb-0">[% text:reward_pool %]</h2></header>
                            <div class="card-body vstack gap-2" data-vote-rewards-list></div>
                        </section>
                    </div>
                </aside>
            </div>
        </section>
        [% script "Scripts/Main/main.votepage.php" bundle="credit"  %]
</div>
