<div class="developer-page developer-page--utility developer-page--status" data-developer-view="main.status">
[% server:prepare_mvcfragmentvars %]
        <section class="zn-status-page vstack gap-4">
            <header class="card card-body d-flex flex-row align-items-center gap-3 p-3 p-md-4">
                <div id="global-status-icon" class="zn-status-summary-icon" aria-hidden="true"></div>
                <div>
                    <h1 id="global-text" class="h4 mb-1"></h1>
                    <p class="text-body-secondary mb-0">[% text:service_status_summary_last_ninety_days %]</p>
                </div>
            </header>
            <div class="vstack gap-3" id="status-container" role="region" aria-label="[% t "Hizmetler" %]"></div>
            <div id="zn-status-tooltip" class="zn-status-tooltip" aria-hidden="true"></div>
        </section>
        [% script "Scripts/Main/main.status.php" bundle="icons" config="pages_main_main_status_icons"  %]
        [% server:server_logic %]
</div>
