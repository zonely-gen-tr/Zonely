<div class="developer-page developer-page--records developer-page--logs" data-developer-view="profiles.logs">
[% server:prepare_currentsessionip_forwardedips %]


<section class="vstack gap-4 developer-login-history">
            <div class="card card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h1 class="h5">[% text:this_session %]</h1>
                        <p class="mb-2 fw-semibold" id="currentSessionDevice">[% text:loading_device_information %]</p>
                        <ul class="list-unstyled d-flex flex-wrap gap-2 text-body-secondary mb-0">
                            <li>[% text:device_you_are_currently_using %]</li>
                            [% server:if_currentsessionip_not_equal %]
                                <li>[% server:value_currentsessionip %]</li>
                            [% server:end_currentsessionip_not_equal %]
                            <li id="currentSessionBrowser"></li>
                        </ul>
                    </div>
                    <a class="btn btn-outline-danger" href="/logout" data-no-spa="1">[% t "Çıkış Yap" %]</a>
                </div>
            </div>
            <section class="card" data-developer-table-search>
        <header class="card-header py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h2 class="h5 mb-0">[% text:latest_account_login_records %]</h2>
            <div class="d-flex flex-wrap gap-2">
                
                <input id="sonlog_arama" class="form-control w-auto mw-100" type="search"
                    aria-label="[% text:search %]" placeholder="[% text:search %]">
            </div>
        </header>
        <div class="table-responsive">
            <table id="sonlog" class="table datatable table-hover align-middle mb-0" data-datatable="true">
                <thead>
                    <tr><th scope="col">[% text:avatar %]</th><th scope="col">[% text:account %]</th><th scope="col">[% text:ip_address %]</th><th scope="col">[% text:date %]</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
        </section>

[% script "Scripts/Profiles/profiles.logs.php" bundle="data-table" config="pages_profiles_profiles_logs_data_table"  %]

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
