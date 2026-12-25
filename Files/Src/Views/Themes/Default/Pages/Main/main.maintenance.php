<div class="developer-page developer-page--utility developer-page--maintenance" data-developer-view="main.maintenance">
[% server:prepare_mvcfragmentvars %]
        <main class="py-4 py-lg-5">
            <section class="card mx-auto col-lg-8">
        <div class="card-body d-grid gap-3 p-4 p-lg-5">
                [% server:if_logofile_not_equal %]
                    <img class="img-fluid col-5 col-md-3" src="[% server:value_logofile_data_src %]" alt="[% text:logo %]">
                [% server:end_logofile_not_equal %]
                <h1 id="maintenance-title" class="h3 mb-0">[% text:under_maintenance %]</h1>
                <div data-maintenance-message>[% server:value_maintenancemessage %]</div>
                <div><a class="btn btn-outline-secondary" href="[% server:value_loginurl_url %]" data-no-spa="1">[% text:admin_login %]</a></div>
            </div>
    </section>
        </main>
</div>
