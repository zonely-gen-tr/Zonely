<div class="developer-page developer-page--document developer-page--page-terms" data-developer-view="main.page.terms">
[% server:prepare_mvcfragmentvars %]
        [% server:if_get_target_equal_agreements %]
            [% server:if_get_action_equal_registration %]
                <article class="card">
        <header class="card-header px-4 py-3">
            <h1 class="h4 mb-1">[% text:registration_agreement %]</h1>
            <p class="small text-body-secondary mb-0">[% text:last_updated_label %] [% server:value_getpageslistener_updated_kick %]</p>
        </header>
        <div class="card-body px-4 zn-agreement-content">[% server:value_getpageslistener_html_registration %]</div>
    </article>
            [% server:elseif_get_action_equal_privacy %]
                <article class="card">
        <header class="card-header px-4 py-3">
            <h1 class="h4 mb-1">[% text:privacy_agreement %]</h1>
            <p class="small text-body-secondary mb-0">[% text:last_updated_label %] [% server:value_getpageslistener_updated_kick_primary %]</p>
        </header>
<p class="px-4"><button type="button" data-zonely-privacy-preferences>Çerez tercihleri</button></p>
        <div class="card-body px-4 zn-agreement-content">[% server:value_get_pages_listener_privacy_html %]</div>
    </article>
            [% server:elseif_get_action_equal_sale %]
                <article class="card">
        <header class="card-header px-4 py-3">
            <h1 class="h4 mb-1">[% text:other_agreement %]</h1>
            <p class="small text-body-secondary mb-0">[% text:last_updated_label %] [% server:value_getpageslistener_updated_kick_tertiary %]</p>
        </header>
        <div class="card-body px-4 zn-agreement-content">[% server:value_get_pages_listener_sales_html %]</div>
    </article>
            [% server:else_get_action_equal_registration %]
                [% server:run_load %]
            [% server:end_get_action_equal_registration %]
        [% server:else_get_target_equal_agreements %]
            [% server:run_load_primary %]
        [% server:end_get_target_equal_agreements %]
        [% script "Scripts/Main/main.page.terms.php" bundle="icons"  %]
</div>
