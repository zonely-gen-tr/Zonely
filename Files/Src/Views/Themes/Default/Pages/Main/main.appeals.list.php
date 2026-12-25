<div class="developer-page developer-page--records developer-page--appeals-list" data-developer-view="main.appeals.list">
[% server:prepare_mvcfragmentvars_forms_formscount_appealesc %]
<section>
            <header class="d-flex flex-wrap align-items-center gap-3 mb-3">
                <h1 class="h3 mb-0">[% text:open_applications %]</h1>
                [% server:if_formscount %]
                    <span class="badge text-bg-secondary">[% server:value_formscount %] [% text:active_application_lowercase %]</span>
                [% server:end_formscount %]
            </header>
            [% server:if_formscount_primary %]
                <div class="row row-cols-1 row-cols-lg-2 g-3">
                    [% server:loop_forms_as_form %]
                        [% server:prepare_formid_applicationcount %]
                        <div class="col">
                            <article class="card h-100">
                                <div class="card-body">
                                    <h2 class="h5">[% server:value_form_title %]</h2>
                                    [% server:if_not_empty_form_description %]
                                        <div class="text-body-secondary">[% server:value_form_description %]</div>
                                    [% server:end_not_empty_form_description %]
                                </div>
                                <footer class="card-footer d-flex flex-wrap gap-2 align-items-center justify-content-between">
                                    <span class="text-body-secondary small">[% server:value_applicationcount %] [% text:person_applied_lowercase %]</span>
                                    <a href="/appeals/[% server:value_formid_url %]" class="btn btn-outline-primary">[% text:apply %]</a>
                                </footer>
                            </article>
                        </div>
                    [% server:end_forms_as_form %]
                </div>
            [% server:else_formscount_primary %]
                <div class="alert alert-secondary mb-0">
                    <h2 class="h5">[% text:no_active_application_found %]</h2>
                    <p class="mb-0">[% text:no_application_form_is_currently_open %]</p>
                </div>
            [% server:end_formscount_primary %]
        </section>

[% script "Scripts/Main/main.appeals.list.php" bundle="icons"  %]
</div>
