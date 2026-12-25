<div class="developer-page developer-page--payment developer-page--credit-give" data-developer-view="profiles.credit-give">
[% server:prepare_mvcfragmentvars %]
[% server:prepare_mvcfragmentvars_primary %]
[% server:if_addons_creditgive_equal_not_has_addons_creditgive %]


    <div class="zn-credit-send-page">
        <div class="zn-credit-card developer-settings">
            <header class="developer-settings-heading">
                <h1 class="card-title">
                    [% server:text_send %] </h1>
            </header>
<div class="card-body">
                <form id="profileCredits" class="form zn-credit-form" action="" method="post">

                    <div class="row g-2 developer-credit-row">
                        <label for="zonely_docs_select2_users" class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:user %]: <span class="text-danger">*</span>
                        </label>

                        <div class="col-12 col-lg-9">
                            <div class="zn-credit-select-wrap">
                                <select
                                    class="form-select"
                                    data-zonely-select2="true"
                                    name="user"
                                    id="zonely_docs_select2_users"
                                    required>
                                    <option></option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 developer-credit-row">
                        <label for="inputPrice" class="col-12 col-lg-3 col-form-label text-lg-end">
                            [% text:amount %]:
                        </label>

                        <div class="col-12 col-lg-9">
                            <div class="input-group">
                                <input
                                    type="number"
                                    id="inputPrice"
                                    class="form-control"
                                    name="price"
                                    placeholder="[% text:amount_to_send %]"
                                    aria-label="[% text:amount_to_send %]"
                                    aria-describedby="ariaPrice"
                                    min="0"
                                    step="1">

                                <span class="input-group-text" id="ariaPrice">
                                    [% server:value_getsettings_cashname %] </span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mt-2"><div class="col-12 col-lg-9 offset-lg-3">
                        [% server:value_csrf %]
                        <button
                            type="submit"
                            id="profileCreditsSubmit"
                            name="sendCredit"
                            class="btn btn-primary">
                            [% text:send %]</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    [% script "Scripts/Profiles/profiles.credit-give.php" bundle="page-progress" config="pages_profiles_profiles_credit_give_page_progress"  %]

    [% script "Scripts/Profiles/profiles.credit-give.php" bundle="select-fields" config="pages_profiles_profiles_credit_give_select_fields"  %]
[% server:end_addons_creditgive_equal_not_has_addons_creditgive %]
</div>
</div>
</div>
</div>
</div>
</div>
</div>
