[% server:prepare_addons %]

[% script "Scripts/Recovers/two_factor_recover.php" bundle="open_modal" %]

[% server:if_show_verify_form %]
<form action="" id="tfaRecoverForm" data-id="
    [% server:value_id %]
    " data-token="
    [% server:value_token %]
    " method="post" enctype="multipart/form-data">
    <div class="modal fade" tabindex="-1" id="category_edit">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:two_factor_recover_message %]</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </div>
                </div>
                <div class="modal-body">

                    [% style "Styles/Recovers/two_factor_recover.php" %]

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
                    <div class="form-group">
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
                    [% server:csrf_verify_tfarecover_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:verify %]</button>
                </div>
            </div>
        </div>
    </div>
</form>
[% server:elseif_show_email_form %]
<form action="" id="sendTFAEmailForm" method="post" enctype="multipart/form-data">
    <div class="modal fade" tabindex="-1" id="category_edit">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:link_send %]</h5>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close_x" %]
                        </span>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="[% _("Email") %]">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    [% server:csrf_send_tfaemail_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:send %]</button>
                </div>
            </div>
        </div>
    </div>
</form>
[% server:else_two_factor_recover %]
<div class="modal fade" tabindex="-1" id="category_edit">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">[% text:two_factor_recover_message %]</h5>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="[% text:close %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close_x" %]
                    </span>
                </div>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">[% text:link_invalid_or_expired %]</div>
            </div>
        </div>
    </div>
</div>
[% server:end_two_factor_recover %]

[% script "Scripts/Recovers/two_factor_recover.php" bundle="form_submit" %]

[% script "Scripts/Recovers/two_factor_recover.php" bundle="form_submit_primary" %]
