<div class="developer-page developer-page--records developer-page--livesupports" data-developer-view="profiles.livesupports">
[% server:prepare_mvcfragmentvars %]
<div class="row gx-0">
    <div class="p-0">
        <div class="row gx-0">

            [% server:if_get_target_equal_support %]

                [% server:if_get_action_equal_getall %]
                    <section class="card" data-developer-table-search>
        <header class="card-header py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h2 class="h5 mb-0">[% text:latest_support_records %]</h2>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="offcanvas" data-bs-target="#support_create"
            aria-controls="support_create">[% text:support_request_create %]</button>
                <input id="latest_supports_search" class="form-control w-auto mw-100" type="search"
                    aria-label="[% text:search %]" placeholder="[% text:search %]">
            </div>
        </header>
        <div class="table-responsive">
            <table id="latest_supports" class="table datatable table-hover align-middle mb-0" data-datatable="true">
                <thead>
                    <tr><th scope="col">[% text:avatar %]</th><th scope="col">[% text:account %]</th><th scope="col">[% text:support_title %]</th><th scope="col">[% text:support_category %]</th><th scope="col">[% text:support_status %]</th><th scope="col">[% text:publish_date %]</th><th scope="col">[% text:actions %]</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

<form action="" id="supportAddForm" method="post" enctype="multipart/form-data">
                        <div class="offcanvas offcanvas-end zn-support-create-drawer" tabindex="-1" id="support_create" aria-labelledby="support_create_label">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="support_create_label">[% text:support_request_create %]</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="[% text:close %]"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
                            </div>

                            <div class="offcanvas-body vstack gap-3">

                                <div class="row g-2">
                                    <label for="inputTitle" class="col-12 form-label">[% text:title %]:</label>
                                    <div class="col-12">
                                        <input type="text" id="inputTitle" class="form-control" name="title" placeholder="[% text:a_title_set_placeholder %]">
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <label for="selectCategory" class="col-12 form-label">[% text:category %]:</label>
                                    <div class="col-12">

                                        [% server:prepare_mvcfragmentvars_primary %]
                                        <select id="selectCategory" class="form-select" name="categoryID" data-placeholder="[% text:category_choose_data_placeholder %]." [% server:value_supportcategories %]>

                                            [% server:if_supportcategories_rowcount %]
                                                <option></option>

                                                [% server:loop_supportcategories_as_getsupportcategories %]
                                                    <option value="[% server:value_getsupportcategories_id_field_value %]">[% server:value_getsupportcategories_name %]</option>

                                                [% server:end_supportcategories_as_getsupportcategories %]

                                            [% server:else_supportcategories_rowcount %]
                                                <option>[% text:category_not_found_alternate %]</option>

                                            [% server:end_supportcategories_rowcount %]
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <label for="textareaMessage" class="col-12 form-label">[% text:message %]:</label>
                                    <div class="col-12">
                                        <textarea id="textareaMessage" rows="5" class="form-control" data-toggle="textEditor" name="message" placeholder="[% text:text_enter_placeholder %]."></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="offcanvas-footer border-0 d-flex flex-wrap justify-content-end gap-2 p-3">
                                <button type="button" class="btn btn-light" data-bs-dismiss="offcanvas">[% text:close %]</button>
                                [% server:value_csrf %] <button type="submit" class="btn btn-primary">[% text:create %]</button>
                            </div>
                        </div>

                    </form>

                    [% script "Scripts/Profiles/profiles.livesupports.php" bundle="actions" config="pages_profiles_profiles_livesupports_data_table"  %]

                    [% script "Scripts/Profiles/profiles.livesupports.php" bundle="data-table"  %]

                    [% script "Scripts/Profiles/profiles.livesupports.php" bundle="theme-runtime" config="pages_profiles_profiles_livesupports_theme_runtime"  %]
                    <div id="update-container" data-ticket-heading="[% t "Destek Talebi" %]" data-ticket-back="[% text:back %]" data-ticket-loading="[% text:loading %]" data-ticket-label="[% text:view %]" data-ticket-staff-empty="[% t "Çevrimiçi yetkili yok" %]"></div>

                [% server:end_prepare_mvcfragmentvars_primary %]

            [% server:else_get_action_equal_getall %]

                [% server:run_load %]

            [% server:end_get_action_equal_getall %]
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
