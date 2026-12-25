<div class="developer-page developer-page--catalog developer-page--mycosmetics" data-developer-view="profiles.mycosmetics">
[% server:prepare_mvcfragmentvars %]
[% server:prepare_mvcfragmentvars_primary %]
[% server:prepare_mvcfragmentvars_tertiary %]


<div class="zn-cosmetics-page">
    <div class="d-flex justify-content-between align-items-center zn-cosmetics-section-head">
        <h2 class="fw-bolder text-dark fs-2 mb-0">[% text:my_skins %]</h2>
    </div>
    <div class="row g-3 g-xl-4">

        <div class="col-12">

            [% server:prepare_mvcfragmentvars_licenseitems_combineditems_anull_bnull %]
        </div>
        <div class="row g-3 g-xl-4">

            [% server:if_labellastedbuys_rowcount %]

                [% server:loop_combineditems_as_getlabellastedbuys %]

                    [% server:prepare_mvcfragmentvars_alternate %]

                    [% server:prepare_selectedskintop_selectedskinbadgename_selectedbutton %]
            <article class="col-12 col-md-6 skin-card" data-id="[% server:value_getlabellastedbuys_license_id_data_id %]">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="status-area bg-light-[% server:value_selectedskintop_css_class %] developer-skin-stage rounded">
                            [% server:value_imagestatus %]
                            <span class="badge rounded-pill badge-light-[% server:value_selectedskintop %] badge-text">[% server:value_selectedskinbadgename %]</span>
                        </div>
                    </div>
                    <footer class="card-footer d-flex flex-wrap align-items-center gap-2 justify-content-between">
                        <span class="text-body-secondary">[% server:value_getlabellastedbuys_created_kick %]</span>
                        <button type="button" class="btn [% server:value_getlabellastedbuys_selectedskin_css_class %] gameSelect"
                            data-id="[% server:value_getlabellastedbuys_license_id %]">[% server:text_skin_select %]</button>
                    </footer>
                </div>
            </article>

[% server:end_prepare_selectedskintop_selectedskinbadgename_selectedbutton %]

            [% server:end_prepare_mvcfragmentvars_alternate %]
        </div>

    </div>
</div>

[% server:prepare_mcname_mvcfragmentvars_rowcos_usercos_mvcfragmentvars %]

[% server:prepare_catkey_hasatleastone_skindata_selected_type_jsonkey %]
<div class="zn-cosmetic-section">
    <div class="d-flex justify-content-between align-items-center zn-cosmetics-section-head">
        <h2 class="fw-bolder text-dark fs-2 mb-0">[% server:value_cattitle %]</h2>
    </div>
    <div class="row g-3 g-xl-4">

        [% server:prepare_hasitem_skindata_selected_type_jsonkey_idx %]
            <article class="col-12 col-md-6 skin-card" data-id="[% server:value_item_license_id_data_id %]">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="status-area bg-light-[% server:value_sel_css_class %] developer-skin-stage rounded">
                            [% server:value_containers %]
                            <span class="badge badge-light-[% server:value_sel %] badge-text">[% server:text_selected %]</span>
                        </div>
                    </div>
                    <footer class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span class="text-body-secondary">[% server:value_item_created_kick %]</span>
                        [% server:prepare_typelabels_selectlabel_unselectlabel %]
                        <button type="button" class="btn [% server:value_sel_primary %] cosmeticSelect"
                            data-id="[% server:value_item_license_id %]" data-name="[% server:value_type_data_name %]"
                            data-cosmetic-id="[% server:value_idx_data_cosmetic_id %]">[% server:value_sel_unselectlabel_selectlabel %]</button>
                    </footer>
                </div>
            </article>

[% server:end_prepare_catkey_hasatleastone_skindata_selected_type_jsonkey %]

    [% server:if_not_hasitem %]
        <div class="alert alert-dismissible bg-light-warning text-dark p-5 mb-4">
            [% text:no_cosmetic_products_in_this_category %]</div>

    [% server:end_not_hasitem %]
</div>
</div>

[% server:end_combineditems_as_getlabellastedbuys %]

</div>
[% script "Scripts/Profiles/profiles.mycosmetics.php" bundle="typelabels" config="pages_profiles_profiles_mycosmetics_typelabels"  %]

[% script "Scripts/Profiles/profiles.mycosmetics.php" bundle="btn" config="pages_profiles_profiles_mycosmetics_btn"  %]

[% script "Scripts/Profiles/profiles.mycosmetics.php" bundle="init"  %]
</div>
</div>
</div>
</div>
</div>
