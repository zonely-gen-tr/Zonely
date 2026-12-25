<div class="developer-page developer-page--catalog developer-page--forks" data-developer-view="main.forks">
[% server:prepare_mvcfragmentvars %]
        <section class="row row-cols-1 row-cols-lg-2 g-3">
            [% server:if_listenerforksforeached_rowcount %]
                [% server:loop_listenerforksforeached_as_getlistenerforksforeached %]
                    <div class="col">
                        <article class="card h-100 overflow-hidden">
                            <div class="ratio ratio-21x9 bg-body-tertiary">
                                <img loading="lazy" class="object-fit-cover" src="[% server:value_getlistenerforksforeached_forkimage_data_src %]"
                                    alt="[% server:value_getlistenerforksforeached_forkname_alt_text %]">
                            </div>
                            <div class="card-body">
                                <h2 class="h5">[% server:value_getlistenerforksforeached_forkname %]</h2>
                                <div class="text-body-secondary">[% server:value_getlistenerforksforeached_forkdescription %]</div>
                            </div>
                            <footer class="card-footer">
                                [% server:prepare_mvcfragmentvars_primary %]
                                <form class="d-flex align-items-center justify-content-between gap-2" action="" method="post" enctype="multipart/form-data">
                                    <button type="submit" name="updateDownloadsIssue-[% server:value_getlistenerforksforeached_forkid_field_name %]"
                                        class="btn btn-outline-primary">[% text:download_alternate %]</button>
                                    <span class="badge text-bg-secondary">[% server:value_getlistenerforksforeached_downloadlist %]</span>
                                </form>
                            </footer>
                        </article>
                    </div>
                [% server:end_prepare_mvcfragmentvars_primary %]
            [% server:else_listenerforksforeached_as_getlistenerforksforeached %]
                <div class="col">
                    <div class="alert alert-secondary mb-0">
                        <h2 class="h5">[% text:uploaded_file_not_found %]</h2>
                        <p class="mb-0">[% text:downloads_are_currently_unavailable %]</p>
                    </div>
                </div>
            [% server:end_listenerforksforeached_as_getlistenerforksforeached %]
        </section>
</div>
