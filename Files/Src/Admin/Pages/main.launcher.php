[% server:prepare_csrf %]

[% style "Styles/Pages/main.launcher.php" %]

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center">
        <div class="card-title d-flex flex-column">
            <h3 class="fw-bold">[% text:admin_main_launcher_message_additional %]</h3>
        </div>
        <div class="card-toolbar gap-3">
            <a class="btn btn-light-primary btn-sm" target="_blank" rel="noopener"
                href="
                [% server:value_download_url %]
                ">
                [% text:admin_main_launcher_message_extended %]
            </a>
        </div>
    </div>
    <div class="card-body">
        <form id="launcherConfigForm" enctype="multipart/form-data">
            <input type="hidden" name="versions" id="launcherVersions" value="
                [% server:value_versions_json %]
                ">

            <div class="mb-10">
                <div class="row g-5">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">[% text:minecraft_server_address %]</label>
                        <input type="text" class="form-control form-control-solid" name="ingameServer"
                            placeholder="mc.ornek.net" value="
                            [% server:value_ingame_server %]
                            ">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">[% text:admin_main_launcher_message_variant %]</label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-solid" value="
                                [% server:value_profile_token %]
                                " readonly>
                            <button type="button" class="btn btn-outline-secondary" id="copyTokenBtn">[% text:copy %]</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-10">
                <h4 class="fw-semibold mb-3">[% text:theme_secondary %]</h4>
                <div class="row g-4">
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" id="primaryColorLabel" for="primaryColorInput">[% text:admin_main_launcher_message_other %]</label>
                        <div class="input-group coloris-input-group">

                            <input
                                type="text"
                                class="form-control coloris-input"
                                id="primaryColorInput"
                                name="primaryColor"
                                data-coloris
                                aria-labelledby="primaryColorLabel"
                                autocomplete="off"
                                spellcheck="false"
                                inputmode="text"
                                pattern="^#?[0-9A-Fa-f]{3,8}$"
                                value="
                                [% server:value_primary_color %]
                                ">
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" id="secondaryColorLabel" for="secondaryColorInput">[% text:admin_main_launcher_message_fallback %]</label>
                        <div class="input-group coloris-input-group">

                            <input
                                type="text"
                                class="form-control coloris-input"
                                id="secondaryColorInput"
                                name="secondaryColor"
                                data-coloris
                                aria-labelledby="secondaryColorLabel"
                                autocomplete="off"
                                spellcheck="false"
                                inputmode="text"
                                pattern="^#?[0-9A-Fa-f]{3,8}$"
                                value="
                                [% server:value_secondary_color %]
                                ">
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" id="accentColorLabel" for="accentColorInput">[% text:admin_main_launcher_admin_main_launcher_message %]</label>
                        <div class="input-group coloris-input-group">

                            <input
                                type="text"
                                class="form-control coloris-input"
                                id="accentColorInput"
                                name="accentColor"
                                data-coloris
                                aria-labelledby="accentColorLabel"
                                autocomplete="off"
                                spellcheck="false"
                                inputmode="text"
                                pattern="^#?[0-9A-Fa-f]{3,8}$"
                                value="
                                [% server:value_accent_color %]
                                ">
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <label class="form-label" id="textColorLabel" for="textColorInput">[% text:admin_main_launcher_admin_main_launcher_admin_main_launcher_message %]</label>
                        <div class="input-group coloris-input-group">

                            <input
                                type="text"
                                class="form-control coloris-input"
                                id="textColorInput"
                                name="textColor"
                                data-coloris
                                aria-labelledby="textColorLabel"
                                autocomplete="off"
                                spellcheck="false"
                                inputmode="text"
                                pattern="^#?[0-9A-Fa-f]{3,8}$"
                                value="
                                [% server:value_text_color %]
                                ">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-10">
                <div class="row g-5">
                    <div class="col-md-6">
                        <label class="form-label">[% text:admin_main_launcher_admin_main_launcher_admin_main_launcher_admin_main_launcher_message %]</label>
                        <input type="file" class="form-control" name="backgroundFile" accept=".png,.jpg,.jpeg,.gif,.webp">

                        [% server:if_empty_background_url %]
                            <div class="mt-3 d-flex align-items-center gap-3" data-launcher-background-preview>
                                <img src="
                                    [% server:value_background_url %]
                                    " alt="[% _("Background") %]" style="max-height:70px;" class="border rounded">
                            </div>

                        [% server:end_if_admin_main_launcher %]
                    </div>
                </div>
            </div>

            <div class="mb-10">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3">
                    <div>
                        <h4 class="fw-semibold mb-1">[% text:server_other %]</h4>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-xl-8">
                        <div class=" rounded position-relative">
                            <input type="text"
                                id="versionsSearchBox"
                                class="form-control form-control-sm mb-3"
                                placeholder="[% text:admin_main_launcher_admin_main_launcher_admin_main_launcher_admin_main_launcher_admin_main_launcher_message %]">
                            <div id="versionsTree"
                                class="rounded launcher-versions-tree"
                                style="height: 340px; overflow: auto;"></div>
                            <div id="treeOverlay"
                                class="top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-muted fw-bold"
                                style="">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class=" rounded p-4 h-100 d-flex flex-column gap-3">
                            <div>
                                <h5 class="fw-semibold mb-2">[% text:selected_extended %]</h5>
                                <div id="selectedVersion" class="fs-5 fw-bold">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <span class="indicator-label">[% text:save %]</span>
                    <span class="indicator-progress d-none">[% text:templates_update_message_alternate %]...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
[% script "Scripts/Pages/main.launcher.php" bundle="search" %]
