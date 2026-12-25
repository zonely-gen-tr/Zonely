<div class="developer-page developer-page--payment developer-page--redemptions" data-developer-view="profiles.redemptions">
[% server:prepare_mvcfragmentvars %]


<section class="vstack gap-3">
            <form id="useRedemptionForm" class="card card-body">
                <label class="h5 mb-3" for="redemptionCode">[% text:voucher_code %]</label>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <input type="text" name="code" id="redemptionCode" class="form-control"
                        placeholder="[% text:voucher_code_enter %]" required>
                    <button type="submit" class="btn btn-primary text-nowrap">[% text:code_use %]</button>
                </div>
            </form>
            <section class="card" data-developer-table-search>
        <header class="card-header py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h2 class="h5 mb-0">[% text:used_vouchers %]</h2>
            <div class="d-flex flex-wrap gap-2">
                
                <input id="usedRedemptionsSearch" class="form-control w-auto mw-100" type="search"
                    aria-label="[% text:search %]" placeholder="[% text:search %]">
            </div>
        </header>
        <div class="table-responsive">
            <table id="usedRedemptionsTable" class="table datatable table-hover align-middle mb-0" data-datatable="true">
                <thead>
                    <tr><th scope="col">[% text:avatar %]</th><th scope="col">[% text:user %]</th><th scope="col">[% text:voucher_code %]</th><th scope="col">[% text:usage_date %]</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
        </section>

[% script "Scripts/Profiles/profiles.redemptions.php" bundle="data-table" config="pages_profiles_profiles_redemptions_data_table"  %]

[% script "Scripts/Profiles/profiles.redemptions.php" bundle="form" config="pages_profiles_profiles_redemptions_form"  %]

</div>
</div>
</div>
</div>
