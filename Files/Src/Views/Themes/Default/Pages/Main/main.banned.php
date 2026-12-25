<div class="developer-page developer-page--utility developer-page--banned" data-developer-view="main.banned">
[% style "Styles/Global/developer-standalone.php" %]
        [% server:prepare_map_s_open_s_cpay %]
        <main class="developer-message-panel">
            <header>
                <p>[% server:value_server_http_host %]</p>
                <h1>[% text:failed_to_connect_to_the_server %]</h1>
                <p>[% text:you_have_blocked_it_from %] [% server:value_getsettings_team %] [% text:servers_lowercase %]</p>
            </header>
            <dl>
                <dt>[% text:reason_label %]</dt><dd>[% server:value_reason %]</dd>
                [% server:if_hasduration %]
                    <dt>[% text:time_remaining_label %]</dt><dd>[% server:value_remainingraw %]</dd>
                [% server:else_hasduration %]
                    <dd>[% text:permanent_alternate %]</dd>
                [% server:end_hasduration %]
            </dl>
            <details>
                <summary>[% text:why_was_i_blocked_question %]</summary>
                <p>[% text:main_has_detected_that_you_are_using_prohibited_items_in_the_system %]</p>
                <p>[% text:one_of_the_main_reasons_for_your_blocking_is_label %]</p>
                <ul>
                    <li>[% text:sharing_or_selling_your_private_information_with_others %]</li>
                    <li>[% text:taking_advantage_of_errors_and_using_them_as_access %]</li>
                    <li>[% text:not_making_any_afk_transactions_kick_the_access_point_for_a_long_time %]</li>
                    <li>[% text:attacking_the_access_point %]</li>
                </ul>
                <p>[% text:do_not_object_to_your_disability_your_barrier_will_not_be_opened %]</p>
            </details>
            <footer>
                [% server:prepare_developer_banned_languages %]
                <div hidden id="developer-banned-languages">
                    [% foreach developerBannedLanguages as language %]
                        <button type="button" class="lang-switch [% value language.active %]" data-country-name="[% value language.name %]" data-country-flag="[% value language.flag %]">[% value language.name %]</button>
                    [% endforeach %]
                </div>
                <div id="developer-banned-language-menu"></div>
                <button type="button" class="btn" onclick="window.close()">[% text:close_alternate %]</button>
            </footer>
        </main>
        [% script "Scripts/Global/footer.php" bundle="search" config="navigations_footer_search" %]
</div>
