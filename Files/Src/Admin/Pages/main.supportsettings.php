[% server:prepare_csrf %]

<style>
    #zonelySupportSettings .zs-support-header {
        min-height: 74px;
    }

    #zonelySupportSettings .zs-settings-list {
        display: grid;
        gap: 14px;
    }

    #zonelySupportSettings .zs-setting-row {
        display: grid;
        grid-template-columns: minmax(200px, 265px) minmax(0, 1fr);
        gap: 24px;
        align-items: center;
        padding: 18px 20px;
        border: 1px solid var(--bs-gray-300, #e4e6ef);
        border-radius: 14px;
        background: var(--bs-gray-100, #f5f8fa);
    }

    #zonelySupportSettings .zs-setting-row.zs-setting-editor {
        align-items: start;
    }

    #zonelySupportSettings .zs-setting-label {
        color: var(--bs-gray-800, #3f4254);
        font-weight: 700;
        line-height: 1.35;
    }

    #zonelySupportSettings .zs-control-surface {
        min-width: 0;
    }

    #zonelySupportSettings .zs-limit-group {
        border: 1px solid var(--bs-gray-300, #e4e6ef);
        border-radius: 12px;
        overflow: hidden;
    }

    #zonelySupportSettings .zs-limit-group .input-group-text,
    #zonelySupportSettings .zs-limit-group .form-control {
        border: 0 !important;
        min-height: 44px;
    }

    #zonelySupportSettings .zs-token-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 10px;
    }

    #zonelySupportSettings .zs-token {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 8px;
        background: var(--bs-gray-200, #eff2f5);
        color: var(--bs-gray-700, #5e6278);
        font-size: .75rem;
        font-weight: 600;
    }

    #zonelySupportSettings .zs-toggle-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        min-height: 50px;
        padding: 10px 14px;
        border: 1px solid var(--bs-gray-300, #e4e6ef);
        border-radius: 12px;
    }

    #zonelySupportSettings .zs-actions {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid var(--bs-gray-200, #eff2f5);
    }

    body.dark-mode #zonelySupportSettings .zs-setting-row,
    [data-bs-theme="dark"] #zonelySupportSettings .zs-setting-row {
        background: rgba(255, 255, 255, .025);
        border-color: rgba(255, 255, 255, .08);
    }

    body.dark-mode #zonelySupportSettings .zs-setting-label,
    [data-bs-theme="dark"] #zonelySupportSettings .zs-setting-label {
        color: #f1f1f4;
    }

    body.dark-mode #zonelySupportSettings .zs-limit-group,
    body.dark-mode #zonelySupportSettings .zs-toggle-panel,
    [data-bs-theme="dark"] #zonelySupportSettings .zs-limit-group,
    [data-bs-theme="dark"] #zonelySupportSettings .zs-toggle-panel {
        border-color: rgba(255, 255, 255, .08);
    }

    body.dark-mode #zonelySupportSettings .zs-token,
    [data-bs-theme="dark"] #zonelySupportSettings .zs-token {
        background: rgba(255, 255, 255, .06);
        color: #c7c9d1;
    }

    @media (max-width: 991.98px) {
        #zonelySupportSettings .zs-setting-row {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }

    @media (max-width: 575.98px) {
        #zonelySupportSettings .zs-setting-row {
            padding: 15px;
        }

        #zonelySupportSettings .zs-limit-group {
            display: grid;
            grid-template-columns: 1fr;
        }

        #zonelySupportSettings .zs-limit-group .input-group-text {
            border-bottom: 1px solid var(--bs-gray-300, #e4e6ef) !important;
        }
    }
</style>

<div class="card shadow-sm" id="zonelySupportSettings">
    <div class="card-header align-items-center zs-support-header">
        <div class="card-title d-flex flex-column align-items-start">
            <h3 class="mb-0">[% text:admin_main_supportsettings_support %]</h3>
        </div>
    </div>
    <div class="card-body pt-5">
        <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
            <div class="zs-settings-list">
                <section class="zs-setting-row">
                    <div>
                        <div class="zs-setting-label">[% text:active_support %]</div>
                    </div>
                    <div class="zs-control-surface">
                        <div class="input-group zs-limit-group">
                            <span class="input-group-text" id="basic-addon1">
                                <div class="form-check form-check-custom form-check-solid form-check-sm d-flex align-items-center m-0">
                                    <input class="form-check-input" type="checkbox" id="unlimitedCheckbox" name="unlimited" value="1"
                                        [% server:value_get_settings %]
                                        >
                                    <label class="form-check-label ms-2" for="unlimitedCheckbox">
                                        [% text:permanent %]
                                    </label>
                                </div>
                            </span>
                            <input type="number" class="form-control" placeholder="[% text:support_enter %]" id="inputField"
                                [% server:value_get_settings_primary %]
                                value="
                                [% server:value_get_settings_secondary %]
                                " name="customValue" aria-describedby="basic-addon1" />
                        </div>
                    </div>
                </section>

                <section class="zs-setting-row zs-setting-editor">
                    <div>
                        <div class="zs-setting-label">[% text:admin_main_supportsettings_admin_main_supportsettings_support %]</div>
                    </div>
                    <div class="zs-control-surface">
                        <textarea id="textareasupporttemplate" class="form-control form-control-solid" data-toggle="textEditor" name="supporttemplate" placeholder="[% text:support_message_ready_as_incoming %]">

                            [% server:run_admin_main_supportsettings %]
                        </textarea>
                        <div class="zs-token-list" aria-label="[% _("Kullanılabilir değişkenler") %]">
                            <span class="zs-token"><strong>[% text:message %]:</strong> %message%</span>
                            <span class="zs-token"><strong>[% text:user %] [% text:name_placeholder %]:</strong> %username%</span>
                        </div>
                        <small class="form-text text-muted d-block mt-2"><strong>[% text:not %]:</strong> %message% [% text:admin_main_supportsettings_message %]</small>
                    </div>
                </section>

                <section class="zs-setting-row">
                    <div>
                        <div class="zs-setting-label">[% text:support_email %]</div>
                    </div>
                    <div class="zs-control-surface">
                        <div class="zs-toggle-panel">
                            <span class="text-muted fw-semibold fs-7">[% _("E-posta bildirimi") %]</span>
                            <label class="form-check form-switch form-check-custom form-check-solid m-0">
                                <input class="form-check-input" type="checkbox" id="checkttl276" name="mailSupport" value="1"
                                    [% server:value_get_settings_alternate %]
                                    />
                            </label>
                        </div>
                    </div>
                </section>
            </div>
            [% server:value_csrf %]
            <div class="d-flex justify-content-end gap-4 zs-actions">
                <button type="submit" class="btn btn-primary px-6" name="updateSettings">[% text:save %]</button>
            </div>
        </form>
    </div>
</div>

[% script "Scripts/Pages/main.supportsettings.php" bundle="form_submit" %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
