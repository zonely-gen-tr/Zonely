<div class="developer-page developer-page--records developer-page--appeals" data-developer-view="profiles.appeals">
[% server:prepare_mvcfragmentvars %]
<div class="row g-4 zn-appeals-page">
    <div class="col-12">

        [% server:prepare_formid_userid_mvcfragmentvars_forms_formscount %]
        <header class="d-flex align-items-center justify-content-between mb-3 zn-appeals-section-head"><h2 class="h4 mb-0">[% text:open_applications_alternate %]</h2>
            <span class="badge text-bg-secondary">[% server:value_formscount %]</span></header>

        <div class="row g-4">

            [% server:if_formscount %]

                [% server:loop_forms_as_form %]
<div class="col">
            <article class="card h-100">
                <div class="card-body">
                    <h3 class="h5">[% server:value_form_title %]</h3>
                    <p class="text-body-secondary mb-0">[% server:value_form_description %]</p>
                </div>
                <footer class="card-footer">
                    <a href="/appeals/[% server:value_form_id_url %]" class="btn btn-outline-primary">[% text:form_view %]</a>
                </footer>
            </article>
        </div>

[% server:end_forms_as_form %]

            [% server:else_formscount %]
                <div class="col-12">
                    [% server:text_active_application_not_found %] </div>

            [% server:end_formscount %]
        </div>

        <header class="d-flex align-items-center justify-content-between mt-5 mb-3 zn-appeals-section-head"><h2 class="h4 mb-0">[% text:your_applications %]</h2>
            <span class="badge text-bg-secondary">[% server:value_userappealscount %]</span></header>

        <div class="row g-4">

            [% server:if_userappealscount %]

                [% server:loop_userappeals_as_app %]

                    [% server:prepare_badgeclass_badgetext %]
<div class="col">
            <article class="card h-100">
                <header class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
                    <h3 class="h5 mb-0">[% server:value_app_title %]</h3>
                    <span class="badge [% server:value_badgeclass_css_class %]">[% server:value_badgetext %]</span>
                </header>
                <div class="card-body">
                    <p class="text-body-secondary mb-0">[% server:value_app_description %]</p>
                    [% server:if_not_empty_app_reason %]
                        <button class="btn btn-sm btn-outline-secondary mt-3" type="button" data-bs-toggle="collapse"
                            data-bs-target="#[% server:value_collapseid_target %]" aria-expanded="false"
                            aria-controls="[% server:value_collapseid_aria_controls %]">[% text:reason_show %]</button>
                        <div class="collapse mt-2" id="[% server:value_collapseid_element_id %]">
                            <p class="mb-0"><strong>[% text:reason %]</strong> [% server:value_app_reason %]</p>
                        </div>
                    [% server:end_not_empty_app_reason %]
                </div>
            </article>
        </div>

[% server:end_userappeals_as_app %]

            [% server:else_userappealscount %]
                <div class="col-12">
                    [% server:text_your_application_not_found %] </div>

            [% server:end_userappealscount %]
        </div>

        [% server:prepare_mvcfragmentvars_form_mvcfragmentvars_questions %]
        <div class="card zn-appeal-form-card">
            <div class="card-body">
                <h1 class="h3 mb-2">[% server:value_form_title_primary %]</h1>
                <div class="text-muted mb-4">
                    [% server:value_form_description_primary %] </div>

                <form class="zn-appeal-form" id="appealForm">
                    <div class="card-body p-0">
                        <input type="hidden" name="form_id" value="[% server:value_form_id_field_value %]">

                        [% server:loop_questions_as_q %]
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    [% server:value_q_question %] </label>

                                [% server:if_q_type_equal_short %]
                                    <input type="text"
                                        class="form-control"
                                        name="answers[[% server:value_q_id_field_name %]]"
                                        placeholder="[% text:response_enter %]">

                                [% server:elseif_q_type_equal_long %]
                                    <textarea class="form-control"
                                        name="answers[[% server:value_q_id %]]"
                                        rows="4"
                                        placeholder="[% text:description_enter %]"></textarea>

                                [% server:elseif_q_type_equal_radio %]

                                    [% server:loop_q_variables_as_option %]

                                        [% server:prepare_opt %]

                                        [% server:prepare_optid %]
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                type="radio"
                                                name="answers[[% server:value_q_id_primary %]]"
                                                value="[% server:value_opt_field_value %]"
                                                id="[% server:value_optid_element_id %]">
                                            <label class="form-check-label" for="[% server:value_optid %]">
                                                [% server:value_opt %] </label>
                                        </div>

                                    [% server:end_q_variables_as_option %]

                                [% server:elseif_q_type_equal_checkbox %]

                                    [% server:loop_q_variables_as_option_primary %]

                                        [% server:prepare_opt_primary %]

                                        [% server:prepare_optid_primary %]
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                type="checkbox"
                                                name="answers[[% server:value_q_id_tertiary %]][]"
                                                value="[% server:value_opt_primary %]"
                                                id="[% server:value_optid_primary %]">
                                            <label class="form-check-label" for="[% server:value_optid_tertiary %]">
                                                [% server:value_opt_tertiary %] </label>
                                        </div>

                                    [% server:end_q_variables_as_option_primary %]

                                [% server:end_q_type_equal_short %]
                            </div>

                        [% server:end_questions_as_q %]
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary zn-appeal-submit">
                            [% text:send %]</button>
                    </div>
                </form>
            </div>
        </div>

        [% server:server_logic %]


        [% script "Scripts/Profiles/profiles.appeals.php" bundle="page-progress" config="pages_profiles_profiles_appeals_page_progress"  %]

    </div>
</div>
</div>
</div>
</div>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
