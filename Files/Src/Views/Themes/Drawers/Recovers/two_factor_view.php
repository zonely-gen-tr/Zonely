[% server:prepare_addons %]

[% script "Scripts/Recovers/two_factor_view.php" bundle="open_modal" %]

<form action="" id="tfaForm" method="post" enctype="multipart/form-data">
    <div class="modal fade" tabindex="-1" id="category_edit">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:two_factor_verification %]</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </div>
                </div>
                <div class="modal-body">

                    [% server:if_account_auth_row_count_0_zone_user_tfa_status_0 %]

                    [% style "Styles/Recovers/two_factor_view.php" %]

                    <div class="form-group text-center">
                        <div class="qr-card">
                            <h3>[% text:google_authenticator_setup %]</h3>
                            <img src="
                                [% server:value_qr_code %]
                                " alt="[% text:authenticator_qr_code %]">
                            <p>[% text:qr_code_cannot_scan_below_key_manually_as_enter %]</p>
                            <span class="secret-key">
                                [% server:value_session_tfa %]
                            </span>
                        </div>
                    </div>

                    [% server:end_two_factor_view %]

                    <div class="form-group">

                        [% server:if_account_auth_row_count_0_zone_user_tfa_status_1 %]
                        <div class="row mb-2">
                            <div class="col">
                                <label for="oneCode" class="form-control-label">[% text:one_time_code %]</label>
                            </div>
                            <div class="col-auto">
                                <a href="#"
                                    id="tfaRecoverLink"
                                    data-url="[% endpoint:two_factor_recover %]">
                                    [% text:code_access_without_click %]
                                </a>
                            </div>
                        </div>

                        [% server:end_two_factor_view_primary %]
                        <input
                            type="text"
                            id="oneCode"
                            name="oneCode"
                            class="form-control mb-3"
                            placeholder="[% text:single_code_enter %]"
                            autocomplete="off">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_verify_tfa_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:verify %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Recovers/two_factor_view.php" bundle="form_submit" %]
