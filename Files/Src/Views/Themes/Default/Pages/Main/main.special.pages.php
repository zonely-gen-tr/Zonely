<div class="developer-page developer-page--document developer-page--special-pages" data-developer-view="main.special.pages">
[% server:prepare_mvcfragmentvars %]
        <article class="card">
            <header class="card-header px-4 py-3"><h1 class="h4 mb-0">[% server:value_readpage_name %]</h1></header>
            <div class="card-body px-4 developer-custom-page-content">[% server:value_readpage_content %]</div>
        </article>

        [% script "Scripts/Main/main.special.pages.php" bundle="icons" config="pages_main_main_special_pages_icons"  %]
</div>
