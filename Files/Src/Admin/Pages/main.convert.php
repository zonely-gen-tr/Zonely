[% server:prepare_csrf %]
<div class="card ze-convert-card">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% _("Veri Aktarımı") %]</h3>
    </div>
    <div class="card-body">
        <form id="settingsForm" action="javascript:void(0)" method="post" enctype="multipart/form-data">
            [% server:value_csrf %]

            <div class="ze-convert-section">
                <label for="softwareType" class="form-label">[% _("Aktarım Türü") %]</label>
                <select class="form-select" id="softwareType" name="softwareType">
                    <option value="authme_db">[% text:admin_main_convert_message_secondary %]</option>
                    <option value="authme_export">[% text:create_secondary %]</option>
                </select>
            </div>

            <div id="authmeBox" class="ze-convert-section">
                <label for="authmeDbFile" class="form-label">[% text:admin_main_convert_message_tertiary %]</label>
                <input type="file" class="form-control" id="authmeDbFile" name="authmeDbFile" accept=".db,.sqlite,.sqlite3,.db3">
                <div id="authmeSelectedFile" class="form-text"></div>
            </div>

            <div id="exportPanel" class="ze-convert-section d-none">
                <div class="card-body d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-6">
                    <div class="flex-grow-1">
                        <div class="mt-1">
                            <span class="small">[% text:admin_main_convert_user %]:</span>
                            <span id="exportCount" class="badge badge-light-danger"></span>
                        </div>
                    </div>
                    <a id="downloadLink" href="#" target="_blank" class="btn btn-dark btn-sm">[% text:download_alternate %]</a>
                </div>
            </div>

            <div class="ze-convert-footer">
                <button type="button" id="startBtn" class="btn btn-primary">
                    [% text:admin_main_convert_message_additional %]
                </button>
            </div>
        </form>
    </div>
</div>

[% script "Scripts/Pages/main.convert.php" bundle="form_submit" %]
