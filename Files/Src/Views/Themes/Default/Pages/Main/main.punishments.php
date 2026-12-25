<div class="developer-page developer-page--records developer-page--punishments" data-developer-view="main.punishments">
<nav class="row row-cols-1 row-cols-sm-3 g-3 mb-4 developer-punishment-nav" aria-label="[% text:bans %]">
            <div class="col"><a class="card card-body d-flex flex-row align-items-center gap-3" href="/punishments/bans">
                <i data-feather="slash" data-developer-action-icon aria-hidden="true"></i><span class="fw-semibold">[% text:bans %]</span></a></div>
<div class="col"><a class="card card-body d-flex flex-row align-items-center gap-3" href="/punishments/mutes">
                <i data-feather="volume-x" data-developer-action-icon aria-hidden="true"></i><span class="fw-semibold">[% text:mutes %]</span></a></div>
<div class="col"><a class="card card-body d-flex flex-row align-items-center gap-3" href="/punishments/warnings">
                <i data-feather="alert-triangle" data-developer-action-icon aria-hidden="true"></i><span class="fw-semibold">[% text:warnings %]</span></a></div>
        </nav>
        [% server:if_get_action_equal_getall %]
            <section data-punishment-category="all" data-label-bans="[% text:bans %]"
                data-label-mutes="[% text:mutes %]" data-label-warnings="[% text:warnings %]">
                <section class="card" data-developer-table-search>
        <header class="card-header py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h2 class="h5 mb-0">[% t "Tüm Cezalar" %]</h2>
            <div class="d-flex flex-wrap gap-2">
                
                <input id="latest_punishments_search" class="form-control w-auto mw-100" type="search"
                    aria-label="[% text:search %]" placeholder="[% text:search %]">
            </div>
        </header>
        <div class="table-responsive">
            <table id="soncezalar" class="table datatable table-hover align-middle mb-0" data-datatable="true">
                <thead>
                    <tr><th scope="col">[% text:type %]</th><th scope="col">[% text:admin %]</th><th scope="col">[% text:user %]</th><th scope="col">[% text:reason %]</th><th scope="col">[% text:duration %]</th><th scope="col">[% text:publish_date %]</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
            </section>
            [% script "Scripts/Main/main.punishments.php" bundle="data-table" config="pages_main_main_punishments_data_table"  %]
        [% server:elseif_get_action_equal_bans %]
                <section class="zn-punishments-page" data-punishment-category="bans">
                    <section class="card" data-developer-table-search>
        <header class="card-header py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h2 class="h5 mb-0">[% text:latest_bans %]</h2>
            <div class="d-flex flex-wrap gap-2">
                
                <input id="latest_punishments_search" class="form-control w-auto mw-100" type="search"
                    aria-label="[% text:search %]" placeholder="[% text:search %]">
            </div>
        </header>
        <div class="table-responsive">
            <table id="soncezalar" class="table datatable table-hover align-middle mb-0" data-datatable="true">
                <thead>
                    <tr><th scope="col">[% text:admin %]</th><th scope="col">[% text:user %]</th><th scope="col">[% text:reason %]</th><th scope="col">[% text:duration %]</th><th scope="col">[% text:publish_date %]</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
                </section>
                [% script "Scripts/Main/main.punishments.php" bundle="data-table" config="pages_main_main_punishments_data_table"  %]
[% server:elseif_get_action_equal_mutes %]
                <section class="zn-punishments-page" data-punishment-category="mutes">
                    <section class="card" data-developer-table-search>
        <header class="card-header py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h2 class="h5 mb-0">[% text:latest_mutes %]</h2>
            <div class="d-flex flex-wrap gap-2">
                
                <input id="latest_punishments_search" class="form-control w-auto mw-100" type="search"
                    aria-label="[% text:search %]" placeholder="[% text:search %]">
            </div>
        </header>
        <div class="table-responsive">
            <table id="soncezalar" class="table datatable table-hover align-middle mb-0" data-datatable="true">
                <thead>
                    <tr><th scope="col">[% text:admin %]</th><th scope="col">[% text:user %]</th><th scope="col">[% text:reason %]</th><th scope="col">[% text:duration %]</th><th scope="col">[% text:publish_date %]</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
                </section>
                [% script "Scripts/Main/main.punishments.php" bundle="data-table-primary" config="pages_main_main_punishments_data_table_primary"  %]
[% server:elseif_get_action_equal_warnings %]
                <section class="zn-punishments-page" data-punishment-category="warnings">
                    <section class="card" data-developer-table-search>
        <header class="card-header py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h2 class="h5 mb-0">[% text:latest_warnings %]</h2>
            <div class="d-flex flex-wrap gap-2">
                
                <input id="latest_punishments_search" class="form-control w-auto mw-100" type="search"
                    aria-label="[% text:search %]" placeholder="[% text:search %]">
            </div>
        </header>
        <div class="table-responsive">
            <table id="soncezalar" class="table datatable table-hover align-middle mb-0" data-datatable="true">
                <thead>
                    <tr><th scope="col">[% text:admin %]</th><th scope="col">[% text:user %]</th><th scope="col">[% text:reason %]</th><th scope="col">[% text:duration %]</th><th scope="col">[% text:publish_date %]</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
                </section>
                [% script "Scripts/Main/main.punishments.php" bundle="data-table-secondary" config="pages_main_main_punishments_data_table_secondary"  %]
        [% server:else_get_action_equal_getall %]
            [% server:result_go %]
        [% server:end_get_action_equal_getall %]
        [% script "Scripts/Main/main.punishments.php" bundle="icons"  %]
</div>
