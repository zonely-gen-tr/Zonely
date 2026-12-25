<div class="developer-page developer-page--utility developer-page--license-check" data-developer-view="main.license.check">
[% server:prepare_mvcfragmentvars %]


<main class="zn-license-page vstack gap-3">
            <div>
                <header class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
                    <h1 class="h3 mb-0">[% text:license_query %]</h1>
                    [% server:if_not_empty_getsettings_uptimeurl %]
                        <a href="[% server:value_getsettings_uptimeurl_url %]" class="btn btn-outline-secondary">
                            [% text:server_status %]
                        </a>
                    [% server:end_not_empty_getsettings_uptimeurl %]
                </header>
                [% server:value_broadcasting %]
                <form class="card card-body gap-3" action="" method="post" enctype="multipart/form-data">
                    <div>
                        <label class="form-label" for="inputTitle">[% text:machine_address %]</label>
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <input type="text" id="inputTitle" class="form-control" name="licenseIP"
                                value="[% server:value_searchedlicenseip_field_value %]" placeholder="1.1.1.1" autocomplete="off">
                            <button type="submit" class="btn btn-primary text-nowrap" name="checkLicenses">[% text:check_do %]</button>
                        </div>
                    </div>
                    [% server:if_getsettings_turnstilestatus_equal %]
                        <div class="cf-turnstile" data-sitekey="[% server:value_getsettings_turnstilesitekey_data_sitekey %]"></div>
                    [% server:end_getsettings_turnstilestatus_equal %]
                    [% server:value_csrf %]
                </form>
            </div>

[% server:if_licenseresults %]
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title h6 fw-bold mb-0">[% text:query_result %]</h2>
                            </div>

                            <div class="zn-license-search">
                                <i data-developer-icon="search" aria-hidden="true"></i>
                                <input
                                    type="text"
                                    class="form-control"
                                    data-license-search
                                    placeholder="[% text:search %]"
                                    autocomplete="off">
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>[% text:product %]</th>
                                            <th>[% text:status %]</th>
                                        </tr>
                                    </thead>
                                    <tbody data-license-rows>

                                        [% server:loop_licenseresults_as_license %]

                                            [% server:prepare_accountid_avatardisplay_displayname_isactive_latestversion %]
                                            <tr
                                                data-license-row
                                                data-license-search-text="[% server:text_active_data_license_search_text %]">
                                                <td>
                                                    <span class="zn-license-product">
                                                        [% server:value_license_productname %] </span>

                                                    [% server:if_latestversion_not_equal %]
                                                        <span class="zn-license-version">
                                                            [% server:value_latestversion %] </span>

                                                    [% server:end_latestversion_not_equal %]
                                                </td>

                                                <td>
                                                    <span class="zn-license-status [% server:value_isactive_css_class %]">
                                                        <i data-feather="[% server:value_isactive_data_feather %]"></i>
                                                        [% server:text_active %] </span>
                                                </td>

                                                </tr>

                                        [% server:end_licenseresults_as_license %]
                                    </tbody>
                                </table>
                            </div>

                            <div class="zn-license-empty-search" data-license-empty>
                                [% text:no_license_matches_your_search %]</div>
                        </div>
                    </div>

                [% server:end_licenseresults %]
            </main>

[% script "Scripts/Main/main.license.check.php" bundle="icons"  %]
</div>
