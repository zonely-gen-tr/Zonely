<div class="developer-page developer-page--catalog developer-page--videos" data-developer-view="main.videos">
<section class="zn-videos-page">
            <h1 class="h3 mb-3">[% text:videos %]</h1>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
                [% server:prepare_mvcfragmentvars %]
                [% server:if_not_empty_videourls %]
                    [% server:prepare_i_videolink_thumb %]
                    <div class="col">
                        <article class="card h-100 overflow-hidden">
                            <a href="[% server:value_videolink_url %]" class="d-block link-body-emphasis"
                                data-developer-video target="_blank" rel="noopener">
                                <div class="ratio ratio-16x9 bg-body-tertiary">
                                    <img src="[% server:value_thumb %]" alt="" loading="lazy" class="object-fit-cover">
                                </div>
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <span>[% text:videos %] <span class="text-body-secondary">[% server:value_i %]</span></span>
                                    <i data-developer-icon="play" aria-hidden="true"></i>
                                </div>
                            </a>
                        </article>
                    </div>
                [% server:end_not_empty_videourls %]
                [% server:else_prepare_mvcfragmentvars %]
                    <div class="col"><p class="alert alert-secondary mb-0">[% server:text_video_not_found %]</p></div>
                [% server:end_prepare_mvcfragmentvars %]
            </div>
            <dialog class="developer-video-dialog" aria-label="[% text:videos %]" data-developer-video-dialog>
                <form method="dialog" class="d-flex justify-content-end p-2">
                    <button type="submit" class="btn-close" aria-label="[% text:close %]"></button>
                </form>
                <div data-developer-video-player></div>
            </dialog>
        </section>

[% script "Scripts/Main/main.videos.php" bundle="icons"  %]
</div>
