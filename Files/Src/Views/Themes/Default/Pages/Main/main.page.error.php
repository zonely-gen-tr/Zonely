<div class="developer-page developer-page--utility developer-page--page-error" data-developer-view="main.page.error">
[% server:prepare_mvcfragmentvars %]
        <main class="developer-error-layout py-4 py-lg-5" id="zonely-error-page">
            <section class="card mx-auto col-lg-8">
        <div class="card-body d-grid gap-3 p-4 p-lg-5">
                <h1 id="zn-error-heading" class="h3 mb-0">[% _("Sayfa bulunamadı") %]</h1>
                <div class="text-body-secondary">[% server:result_content %]</div>
                <div><a class="btn btn-primary" href="/">[% _("Ana sayfaya dön") %]</a></div>
            </div>
    </section>
        </main>
</div>
