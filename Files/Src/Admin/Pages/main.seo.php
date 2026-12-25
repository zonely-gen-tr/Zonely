[% server:run_admin_main_seo %]
<div class="card">
    <div class="card-header">
        <h3 class="card-title">[% text:seo_secondary %]</h3>
    </div>
    <div class="card-body d-flex">
        <div class="w-25  pe-4" style="max-height: 500px; overflow-y: auto;">
            <ul class="nav flex-column nav-pills" id="seo-pages-list"></ul>
        </div>
        <div class="w-75 ps-4">
            <form id="seo-form">
                <div class="mb-3">
                    <label for="seo_title" class="form-label">[% text:page %] [% text:title_additional %]</label>
                    <input type="text" id="seo_title" name="title" class="form-control" required />
                </div>
                <div class="mb-3">
                    <label for="seo_description" class="form-label">[% text:description %]</label>
                    <textarea data-zonely-editor="native" id="seo_description" name="description" rows="3" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label for="seo_image" class="form-label">[% text:url_fallback %]</label>
                    <input type="text" id="seo_image" name="image" class="form-control" />
                </div>
                <input type="hidden" name="route" id="seo_route" />
                <button type="submit" class="btn btn-primary">[% text:save %]</button>
            </form>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.seo.php" bundle="form_submit" %]
