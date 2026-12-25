<div class="developer-page developer-page--utility developer-page--web-join" data-developer-view="main.web-join">
[% style "Styles/Global/developer-standalone.php" attrs="id=\"zonely-developer-web-join\"" %]
        [% server:prepare_host %]
        [% script "Scripts/Main/main.web-join.php" bundle="search" config="pages_main_main_web_join_search"  %]
        <main class="ze-webclient-overlay" id="zeWebClientPage" data-redirect-url="[% server:value_zewebclientsrc_data_redirect_url %]">
            <section class="ze-webclient-shell">
                <header class="ze-webclient-hero">
                    <img class="ze-webclient-logo" src="[% server:value_zewebclientlogo_source %]" alt="[% text:logo %]"
                        onerror="this.hidden=true">
                    <h1 class="ze-webclient-title">[% text:client_uppercase %]</h1>
                </header>
                <div class="ze-webclient-loading">
                    <p role="status" data-webclient-status>[% text:client_preparing_uppercase %]</p>
                    <div class="ze-webclient-progress" aria-hidden="true"><div class="ze-webclient-progress-bar"></div></div>
                </div>
            </section>
        </main>
        [% script "Scripts/Main/main.web-join.php" bundle="setstatus"  %]
        [% server:server_logic %]
</div>
