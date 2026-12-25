[% server:prepare_csrf %]

[% script "Scripts/Mails/mail_update.php" bundle="open_modal" %]

<form action="" id="mailUpdate" method="post" enctype="multipart/form-data">
    <div class="modal fade" tabindex="-1" id="category_edit">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:email_address_update %]</h5>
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
                    [% server:csrf_update_email_input %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Mails/mail_update.php" bundle="form_submit" %]
