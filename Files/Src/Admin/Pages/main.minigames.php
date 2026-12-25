[% server:prepare_csrf %]

[% script "Scripts/Pages/main.minigames.php" bundle="runtime" %]

[% style "Styles/Pages/main.minigames.php" %]

<div id="minigameAdminV2" data-build="
    [% server:value_minigame_console_build %]
    " data-controller="
    [% server:value_minigame_controller_url %]
    ">
    <form id="mgCsrfForm" class="d-none">
        [% server:value_csrf %]
    </form>

    <ul class="nav nav-tabs mg-main-tabs mb-3" style="border-bottom:0!important" role="tablist">
        <li class="nav-item">
            <button type="button"
                class="nav-link active btn btn-active-light btn-color-muted"
                data-mg-page-tab="list">
                [% text:admin_main_minigames_message %]
            </button>
        </li>
        <li class="nav-item">
            <button type="button"
                class="nav-link btn btn-active-light btn-color-muted"
                data-mg-page-tab="agents">
                [% text:admin_main_minigames_message_alternate %]
            </button>
        </li>

    </ul>

    <section class="mg-page-panel active" data-mg-page-panel="list">
        <div class="card shadow-sm">
            <div class="card-header align-items-center mg-list-heading">
                <h3 class="card-title">[% text:admin_main_minigames_message %]</h3>

                <div class="card-toolbar">
                    <div class="mg-list-actions d-flex align-items-center gap-2">
                        <button type="button"
                            class="btn btn-light-danger d-none"
                            id="mgDeleteSelectedButton">
                            [% text:selected_delete %]
                            <span id="mgSelectedCount"></span>
                        </button>

                        <button type="button"
                            class="btn btn-primary"
                            id="mgAddButton">
                            [% text:admin_main_minigames_add %]
                        </button>

                        <input type="text"
                                id="mgSearch"
                                class="form-control form-control-solid"
                                placeholder="[% text:search %]">
                    </div>
                </div>
            </div>

            <div class="card-body py-2">
                <div class="table-responsive">
                    <table class="table table-row-bordered align-middle mb-0" id="minigamesTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th style="width:0!important;">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                        <input type="checkbox"
                                            class="form-check-input"
                                            id="mgSelectAllCheckbox">
                                    </div>
                                </th>
                                <th class="min-w-260px">[% text:admin_main_minigames_message_secondary %]</th>
                                <th class="min-w-200px">[% text:link_alternate %]</th>
                                <th class="min-w-110px">[% text:status %]</th>
                                <th class="min-w-140px">[% text:admin_main_minigames_message_tertiary %]</th>
                                <th class="min-w-160px">[% text:update %]</th>
                                <th class="min-w-220px text-end">[% text:actions %]</th>
                            </tr>
                        </thead>
                        <tbody id="mgTableBody" class="fw-bold text-gray-600 align-middle">
                            <tr>
                                <td colspan="7" class="text-center py-10 text-muted">
                                    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </section>

    <section class="mg-page-panel" data-mg-page-panel="agents">
        <div class="card shadow-sm">
            <div class="card-header align-items-center mg-list-heading">
                <h3 class="card-title">[% text:admin_main_minigames_message_alternate %]</h3>

                <div class="card-toolbar">
                    <div class="mg-list-actions d-flex align-items-center gap-2">
                        <button type="button"
                            class="btn btn-light-danger d-none"
                            id="mgDeleteSelectedServersButton">
                            [% text:selected_delete %]
                            <span id="mgSelectedServersCount"></span>
                        </button>

                        <input type="text"
                            id="mgServerSearch"
                            class="form-control form-control-solid"
                            placeholder="[% text:search %]">

                        <a href="
                            [% server:value_minigame_server_package_url %]
                            "
                            class="btn btn-light d-inline-flex align-items-center gap-2"
                            target="_blank"
                            rel="noopener noreferrer">
                            <i data-feather="download"></i>
                            <span>Sunucu uygulaması</span>
                        </a>

                        <button type="button"
                            class="btn btn-primary"
                            id="mgCreateAgent">
                            [% text:admin_main_minigames_admin_main_minigames_add %]
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body py-2">
                <div class="mg-gateway" data-service-panel="minigame" data-mg-gateway>
                    <div data-panel-body></div>
                    <div data-panel-status role="status" hidden></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-row-bordered align-middle mb-0"
                        id="mgServersTable">
                        <thead>
                            <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                <th style="width:0!important;">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                        <input type="checkbox"
                                            class="form-check-input"
                                            id="mgSelectAllServersCheckbox">
                                    </div>
                                </th>
                                <th class="min-w-220px">[% text:server %]</th>
                                <th class="min-w-180px">[% text:admin_main_minigames_message_secondary %]</th>
                                <th class="min-w-150px">[% text:link_alternate %]</th>
                                <th class="min-w-150px">[% text:admin_main_minigames_message_additional %]</th>
                                <th class="min-w-180px">[% text:latest_seen %]</th>
                                <th class="min-w-280px text-end">[% text:actions %]</th>
                            </tr>
                        </thead>
                        <tbody id="mgAgentTableBody"
                            class="fw-bold text-gray-600 align-middle">
                            <tr>
                                <td colspan="7" class="text-center py-10 text-muted">
                                    <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="mgDeleteSelectedServersModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"
            style="align-items:flex-end;height:98%;max-width:1200px;">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-12 card me-n2 mb-5">
                            <div class="card-body">
                                <div class="d-flex justify-content-center align-items-center flex-column">
                                    <div class="mb-5 text-center">
                                        <h1 class="mb-3">[% text:sure_question %]</h1>
                                        <div class="fw-bold fs-3">
                                            [% text:selected_as %]
                                        </div>
                                    </div>

                                    <div class="d-flex flex-center flex-wrap">
                                        <button type="button"
                                            class="btn btn-light me-3"
                                            data-bs-dismiss="modal">
                                            [% text:cancel_alternate %]
                                        </button>
                                        <button type="button"
                                            id="mgConfirmDeleteSelectedServersButton"
                                            class="btn btn-light-danger">
                                            [% text:delete %]
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="mgDeleteSelectedModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="align-items:flex-end;height:98%;max-width:1200px;">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-12 card me-n2 mb-5">
                            <div class="card-body">
                                <div class="d-flex justify-content-center align-items-center flex-column">
                                    <div class="mb-5 text-center">
                                        <h1 class="mb-3">[% text:sure_question %]</h1>
                                        <div class="fw-bold fs-3">[% text:selected_as_alternate %]</div>
                                    </div>
                                    <div class="d-flex flex-center flex-wrap">
                                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                                        <button type="button" id="mgConfirmDeleteSelectedButton" class="btn btn-light-danger">[% text:delete %]</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="drawer_minigames_edit"
        class="bg-body drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'100%', 'md':'1360px'}">
        <div class="card rounded-0 w-100 h-100 border-0 d-flex flex-column mg-drawer-card">
            <div class="card-header mg-drawer-header">
                <div class="card-title">
                    <h3 class="mb-0" id="mgDrawerTitle">[% text:admin_main_minigames_add %]</h3>
                </div>
                <div class="card-toolbar">
                    <button type="button"
                        class="btn btn-sm btn-icon btn-light mg-drawer-close"
                        id="mgDrawerClose"
                        data-zonely-drawer-dismiss="true"
                        title="[% text:close %]"
                        aria-label="[% text:close %]">
                        <i data-feather="x" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="border-bottom mg-drawer-tabs-wrap">
                <ul class="nav nav-tabs mg-drawer-tabs" role="tablist" aria-labelledby="mgDrawerTitle" style="border-bottom:0!important">
                    <li class="nav-item">
                        <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-mg-drawer-tab="general">
                            [% text:game_information %]
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-mg-drawer-tab="html">
                            [% text:admin_main_minigames_message_extended %]
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-mg-drawer-tab="schema">
                            [% text:game_secondary %]
                        </button>
                    </li>
                    <li class="nav-item" id="mgDrawerRewardsTabItem">
                        <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-mg-drawer-tab="rewards">
                            [% text:rewards %]
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-mg-drawer-tab="preview">
                            [% text:admin_main_minigames_message_variant %]
                        </button>
                    </li>

                    <li class="nav-item">
                        <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-mg-drawer-tab="console">
                            [% text:admin_main_minigames_message_other %]
                        </button>
                    </li>
                    <li class="nav-item d-none" id="mgDrawerPlayersTabItem">
                        <button type="button"
                            class="nav-link btn btn-active-light btn-color-muted"
                            data-mg-drawer-tab="players">
                            [% text:active_fallback %]
                            <span class="ms-2 text-muted fw-bold"
                                id="mgActivePlayersTabCount">0</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-mg-drawer-tab="docs">
                            [% text:admin_main_minigames_message_fallback %]
                        </button>
                    </li>
                </ul>
            </div>

            <div class="mg-drawer-body d-flex flex-column">
                <section class="mg-drawer-panel active p-6" data-mg-drawer-panel="general">
                    <div class="mg-general-layout">
                        <div class="mg-cover-column">
                            <div class="mb-3">
                                <label class="form-label">[% text:admin_main_minigames_admin_main_minigames_message %]</label>
                                <div id="mgCoverInput"
                                    class="image-input image-input-outline mg-cover-image-input"
                                    data-zonely-image-input="true">
                                    <div id="mgCoverPreview" class="image-input-wrapper d-flex align-items-center bg-light">
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 mt-3">
                                        <label class="btn btn-sm btn-light-primary"
                                            data-zonely-image-input-action="change">
                                            [% text:change %]
                                            <input type="file" id="mgCoverFile" name="cover_image" accept="image/png,image/jpeg,image/webp,image/gif" hidden>
                                            <input type="hidden" id="mgCoverRemoveInput" name="image_remove" value="0">
                                        </label>
                                        <button type="button"
                                            class="btn btn-sm btn-light"
                                            id="mgCancelCover"
                                            data-zonely-image-input-action="cancel">
                                            [% text:cancel_secondary %]
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-light-danger"
                                            id="mgRemoveCover"
                                            data-zonely-image-input-action="remove">
                                            [% text:remove_title %]
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mg-general-fields">
                            <div class="row g-5">
                                <div class="col-md-8">
                                    <label class="form-label required" for="mgName">[% text:admin_main_minigames_name %]</label>
                                    <input type="text" id="mgName" class="form-control" maxlength="160" placeholder="[% text:quick %]">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label d-block">[% text:status %]</label>
                                    <label class="form-check form-switch form-check-custom form-check-solid mt-3">
                                        <input class="form-check-input" type="checkbox" id="mgActive" checked>
                                        <span class="form-check-label ms-3" id="mgActiveLabel">[% text:active %]</span>
                                    </label>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="mgDescription">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</label>
                                    <textarea id="mgDescription"
                                        name="description"
                                        class="form-control"
                                        rows="7"
                                        placeholder="[% text:enter_content %]"
                                        data-editor-height="160"
                                        data-toggle="textEditor"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="mg-network-fields" id="mgNetworkFields" data-mode="zonely">
                         <div class="mg-network-type">
                            <label class="form-label" for="mgNetworkMode">[% text:link_alternate %]</label>
                            <div class="d-flex align-items-stretch gap-2">
                                <select id="mgNetworkMode" class="form-select form-select-solid flex-grow-1">
                                    <option value="zonely_agent" selected>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                                    <option value="custom_socketio">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                                    <option value="custom_websocket">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                                </select>
                                <a href="
                                    [% server:value_minigame_server_package_url_primary %]
                                    "
                                    id="mgServerPackageDownload"
                                    class="btn btn-light d-none align-items-center justify-content-center gap-2 flex-shrink-0"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="[% text:admin_main_minigames_server %]">
                                    <i data-feather="download"></i>
                                    <span>[% text:download_alternate %]</span>
                                </a>
                            </div>
                         </div>
                        <div class="d-none" id="mgCustomSocketUrlWrap">
                            <label class="form-label" for="mgCustomSocketUrl">[% text:server_address %]</label>
                            <input type="text"
                                id="mgCustomSocketUrl"
                                class="form-control form-control-solid"
                                maxlength="500"
                                placeholder="https://oyun-api.example.com">
                        </div>
                        <div class="d-none" id="mgCustomSocketPathWrap">
                            <label class="form-label" for="mgCustomSocketPath">Socket.IO yolu</label>
                            <input type="text"
                                id="mgCustomSocketPath"
                                class="form-control form-control-solid"
                                maxlength="190"
                                value="/socket.io"
                                placeholder="[% _("/socket.io") %]">
                        </div>
                        <div class="form-text" id="mgConnectionHelp"></div>
                        </div>
                    </div>
                </section>

                <section class="mg-drawer-panel" data-mg-drawer-panel="html">
                    <div class="mg-code-layout">
                        <div class="mg-editor-pane">
                            <div class="mg-pane-header">
                                <div class="fw-bold">[% text:admin_main_minigames_message_extended %]</div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="text-muted fs-8" id="mgCodeSize">[% _("0 KB") %]</span>
                                    <button type="button" class="btn btn-sm btn-light" id="mgFormatCode">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</button>
                                </div>
                            </div>
                            <div class="mg-editor-host">
                                <textarea id="mgHtmlEditor" spellcheck="false"></textarea>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mg-drawer-panel" data-mg-drawer-panel="schema">
                    <textarea id="mgSchemaEditor" class="d-none" spellcheck="false"></textarea>

                    <div class="mg-blueprint-studio">
                        <div class="mg-blueprint-toolbar">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <strong>[% text:game_tertiary %]</strong>
                            </div>

                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <select id="mgGraphNodeType"
                                    class="form-select form-select-sm form-select-solid w-175px">
                                    <option value="start">[% text:start %]</option>
                                    <option value="player_join">[% text:player_secondary %]</option>
                                    <option value="event">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                                    <option value="condition">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                                    <option value="action">[% text:action %]</option>
                                    <option value="score">[% text:admin_main_creatorcenter_message_tertiary %]</option>
                                    <option value="message">[% text:message %]</option>
                                    <option value="reward">[% text:reward %]</option>
                                    <option value="finish">[% text:game_additional %]</option>
                                </select>

                                <button type="button"
                                    class="btn btn-sm btn-light-primary d-inline-flex align-items-center gap-2"
                                    id="mgGraphAddNode">
                                    <i data-feather="plus"></i>
                                    <span>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_add %]</span>
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-light d-inline-flex align-items-center gap-2"
                                    id="mgGraphFit">
                                    <i data-feather="crosshair"></i>
                                    <span>[% text:center %]</span>
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-light d-inline-flex align-items-center gap-2"
                                    id="mgGraphFullscreen">
                                    <i data-feather="maximize"></i>
                                    <span>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</span>
                                </button>

                                <button type="button"
                                    class="btn btn-sm btn-light-danger d-inline-flex align-items-center gap-2"
                                    id="mgGraphDelete"
                                    disabled>
                                    <i data-feather="trash-2"></i>
                                    <span>[% text:delete %]</span>
                                </button>
                            </div>
                        </div>

                        <div class="mg-blueprint-body">
                            <div class="mg-blueprint-canvas-wrap" id="mgGraphViewport">
                                <div class="mg-blueprint-grid" id="mgGraphCanvas">

                                    [% icon "admin_main_minigames_icon" %]
                                    <div class="mg-blueprint-nodes" id="mgGraphNodes"></div>
                                </div>
                            </div>

                            <aside class="mg-blueprint-inspector">
                                <div class="mg-blueprint-inspector-head">
                                    <strong>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</strong>
                                </div>

                                <div id="mgGraphInspectorEmpty"
                                    class="text-muted text-center py-10 px-4">
                                    [% text:for_a_select %]
                                </div>

                                <div id="mgGraphInspectorForm" class="d-none p-5">
                                    <div class="mb-5">
                                        <label class="form-label">[% text:title %]</label>
                                        <input type="text"
                                            class="form-control form-control-solid"
                                            id="mgGraphNodeTitle"
                                            maxlength="80">
                                    </div>

                                    <div class="mb-5">
                                        <label class="form-label">[% text:operation_name %]</label>
                                        <input type="text"
                                            class="form-control form-control-solid"
                                            id="mgGraphNodeEvent"
                                            maxlength="120"
                                            placeholder="[% _("player.score") %]">
                                    </div>

                                    <div class="mb-5">
                                        <label class="form-label">[% text:value %]</label>
                                        <input type="text"
                                            class="form-control form-control-solid"
                                            id="mgGraphNodeValue"
                                            maxlength="255"
                                            placeholder="10">
                                    </div>

                                    <div>
                                        <label class="form-label" for="mgGraphNodeNote">[% text:report_update_report_update_report_update_report_update_message %]</label>
                                        <textarea class="form-control form-control-solid"
                                            id="mgGraphNodeNote"
                                            data-zonely-editor="plain"
                                            rows="5"
                                            maxlength="500"></textarea>
                                    </div>
                                </div>

                            </aside>
                        </div>
                    </div>
                </section>
                <section class="mg-drawer-panel p-6" data-mg-drawer-panel="rewards">
                    <div id="mgRewardWorkspace" class="mg-reward-card">
                        <div class="mg-reward-card-header">
                            <div>
                                <h3 class="mb-0">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</h3>
                            </div>

                            <div class="mg-reward-toolbar">
                                <button type="button"
                                    class="btn btn-light-danger d-none"
                                    id="mgRewardDeleteSelectedButton">
                                    [% text:selected_delete %]
                                    <span id="mgRewardSelectedCount"></span>
                                </button>
                                <div class="position-relative mg-reward-search">
                                    <i data-feather="search" class="position-absolute top-50 translate-middle-y ms-4 text-muted"></i>
                                    <input type="text"
                                        class="form-control form-control-solid ps-12"
                                        id="mgRewardSearch"
                                        placeholder="[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]">
                                </div>
                                <button type="button"
                                    class="btn btn-light-primary d-inline-flex align-items-center gap-2"
                                    id="mgRewardDownloadJsonButton"
                                    title="[% text:json_as %]">
                                    <i data-feather="download"></i>
                                    [% text:json_secondary %]
                                </button>
                                <button type="button"
                                    class="btn btn-primary d-inline-flex align-items-center gap-2"
                                    id="mgRewardNewButton">
                                    <i data-feather="plus"></i>
                                    [% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]
                                </button>
                            </div>
                        </div>

                        <div class="card-body py-2">
                            <div class="table-responsive mg-reward-table-wrap">
                                <table class="table table-row-bordered align-middle mb-0 mg-reward-table"
                                    id="mgRewardsTable">
                                    <thead>
                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                            <th style="width:0!important">
                                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                                    <input type="checkbox" class="form-check-input" id="mgRewardSelectAll">
                                                </div>
                                            </th>
                                            <th class="min-w-230px">[% text:reward %]</th>
                                            <th class="min-w-140px">[% text:appeals_copy_message %]</th>
                                            <th class="min-w-300px">[% text:key_extended %]</th>
                                            <th class="min-w-100px">[% text:status %]</th>
                                            <th class="min-w-160px">[% text:admin_main_bettings_message_alternate %]</th>
                                            <th class="min-w-150px text-end">[% text:actions %]</th>
                                        </tr>
                                    </thead>
                                    <tbody id="mgRewardRows" class="fw-bold text-gray-600 align-middle">
                                        <tr>
                                            <td colspan="7" class="mg-reward-empty">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mg-drawer-panel" data-mg-drawer-panel="preview">
                    <div class="mg-preview-studio" id="mgPreviewStudio">
                        <div class="mg-preview-toolbar">
                            <div class="d-flex align-items-center gap-4 flex-wrap">
                                <div class="fw-bold">[% text:admin_main_minigames_message_variant %]</div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button"
                                    class="btn btn-sm btn-light-success d-inline-flex align-items-center gap-2"
                                    id="mgPreviewToggle">
                                    <i data-feather="play"></i>
                                    <span>[% text:start_alternate %]</span>
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-light d-inline-flex align-items-center gap-2"
                                    id="mgRefreshPreview"
                                    disabled>
                                    <i data-feather="refresh-cw"></i>
                                    <span>[% text:users_view_message_additional %]</span>
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-light d-inline-flex align-items-center gap-2"
                                    id="mgPreviewFullscreen">
                                    <i data-feather="maximize"></i>
                                    <span>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</span>
                                </button>
                            </div>
                        </div>
                        <div class="mg-preview-stage">
                            <iframe id="mgPreviewFrame"
                                class="mg-preview-frame"
                                sandbox="allow-scripts allow-forms allow-pointer-lock allow-modals"
                                referrerpolicy="no-referrer"></iframe>
                        </div>

                        <div class="mg-browser-console" id="mgBrowserConsole">
                            <div class="mg-console-toolbar">
                                <div class="d-flex align-items-center gap-2">
                                    <strong>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</strong>
                                    <span class="mg-browser-console-count"
                                        id="mgBrowserConsoleCount">[% text:main_esports_data_table_records_alternate %]</span>
                                </div>

                                <div class="mg-browser-console-actions">
                                    <button type="button"
                                        class="btn btn-sm btn-light"
                                        id="mgCopyBrowserConsoleAll">
                                        [% text:admin_main_minigames_copy %]
                                    </button>
                                    <button type="button"
                                        class="btn btn-sm btn-light-danger"
                                        id="mgClearBrowserConsole">
                                        [% text:footer_menus_update_message_alternate %]
                                    </button>
                                </div>
                            </div>

                            <div class="mg-console-output"
                                id="mgBrowserConsoleOutput">
                                <div class="mg-console-empty">
                                    [% text:yet_record %]
                                </div>
                            </div>
                        </div>

                    </div>
                </section>

                <section class="mg-drawer-panel" data-mg-drawer-panel="console">
                    <div class="mg-console-studio">
                        <div class="row g-3 m-0 align-items-stretch mg-console-columns">
                            <div class="col-12 col-xl-9 p-0 pe-xl-2 h-100">
                                <div class="mg-console-main-column h-100">
                                    <div class="mg-browser-console mg-console-standalone"
                                        id="mgGameConsole">
                                        <div class="mg-console-output"
                                            id="mgConsoleOutput">
                                            <div class="mg-console-empty">
                                                [% text:records_game %]
                                            </div>
                                        </div>
                                    </div>

                                    <form class="mg-console-commandbar"
                                        id="mgConsoleCommandForm"
                                        autocomplete="off">
                                        <span class="mg-console-command-prefix">&gt;</span>
                                        <input type="text"
                                            class="mg-console-command-input"
                                            id="mgConsoleCommandInput"
                                            maxlength="1000"
                                            placeholder="[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]">
                                        <button type="button"
                                            class="btn btn-sm btn-light"
                                            id="mgConsoleHelpButton">
                                            [% text:admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_admin_main_addons_message %]
                                        </button>
                                        <button type="submit"
                                            class="btn btn-sm btn-light-primary"
                                            id="mgConsoleCommandSend">
                                            [% text:send %]
                                        </button>
                                        <button type="button"
                                            class="btn btn-sm btn-light d-inline-flex align-items-center gap-2"
                                            id="mgOpenConsolePopup">
                                            <i data-feather="external-link"></i>
                                            <span>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</span>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="col-12 col-xl-3 p-3 h-100">
                                <div id="mgConsoleMetrics" role="status" aria-live="polite" aria-atomic="true"></div>
                            </div>
                        </div>

                        <div class="card shadow-sm mt-4 mx-0 mb-0 d-none"
                            id="mgConsoleChartCard"
                            style="position:relative;z-index:0;clear:both">
                            <div class="card-header align-items-center">
                                <h4 class="card-title mb-0"
                                    id="mgConsoleChartTitle">
                                    [% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]
                                </h4>
                                <div class="card-toolbar fw-bold text-primary"
                                    id="mgConsoleChartValue"></div>
                            </div>
                            <div class="card-body p-4 pt-2">
                                <div id="mgConsoleUsageChart"
                                    style="width:100%;height:320px"></div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mg-drawer-panel p-6"
                    data-mg-drawer-panel="players">
                    <div class="card shadow-sm">
                        <div class="card-header align-items-center">
                            <h3 class="card-title">[% text:active_fallback %]</h3>

                            <div class="card-toolbar flex-row-fluid justify-content-end">
                                <div class="mg-search-wrap">
                                    <input type="text"
                                        id="mgPlayersSearch"
                                        class="form-control form-control-solid"
                                        placeholder="[% text:player_tertiary %]">
                                </div>
                            </div>
                        </div>

                        <div class="card-body py-2">
                            <div class="mg-player-summary py-4">
                                <span class="text-muted fw-bold">
                                    <span id="mgActivePlayersCount">0</span>
                                    [% text:active_player %]
                                </span>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle mb-0"
                                    id="mgActivePlayersTable">
                                    <thead>
                                        <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                                            <th class="min-w-260px">[% text:player %]</th>
                                            <th class="min-w-180px">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</th>
                                            <th class="min-w-300px text-end">[% text:actions %]</th>
                                        </tr>
                                    </thead>
                                    <tbody id="mgActivePlayersBody"
                                        class="fw-bold text-gray-600 align-middle">
                                        <tr>
                                            <td colspan="3"
                                                class="text-center py-10 text-muted">
                                                [% text:admin_main_minigames_active %]
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mg-drawer-panel p-6" data-mg-drawer-panel="docs">
                    <div class="mg-doc-toolbar">
                        <div>
                            <h3 class="mb-0">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</h3>
                        </div>
                        <button type="button"
                            class="btn btn-light"
                            data-copy-target="mgDeveloperGuide">
                            [% text:admin_main_minigames_copy %]
                        </button>
                    </div>

                    <div class="mg-doc-card">
                        <label class="form-label fw-bold" for="mgDeveloperGameBrief">
                            [% text:game_extended %]
                        </label>
                        <textarea id="mgDeveloperGameBrief"
                            data-zonely-editor="plain"
                            class="form-control"
                            rows="4"
                            placeholder="[% text:single_and %]"></textarea>
                        <div class="text-muted fs-7 mt-2">
                            [% text:domain_max_added_single_as %]
                        </div>
                    </div>

                    <div class="mg-doc-card">
                        <div class="fw-bold mb-1">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</div>
                        <div class="text-muted" id="mgDeveloperRewardNotice">
                            [% text:previously_and_information_added %]
                        </div>
                    </div>

                    <div class="mg-doc-card mb-0">
                        <div class="mg-doc-code-wrap mt-0">
                            <pre class="mg-doc-code" id="mgDeveloperGuide"></pre>
                        </div>
                    </div>
                </section>
            </div>

            <div class="card-footer mg-drawer-footer d-flex justify-content-between align-items-center gap-3 flex-wrap">
                <button type="button" class="btn btn-light-danger" id="mgDrawerFooterClose">[% text:close %]</button>
                <button type="button" class="btn btn-light-primary" id="mgSaveButton">[% text:save %]</button>
            </div>
        </div>
    </div>

    <div class="modal fade mg-admin-modal"
        id="mgPlayerDetailsModal"
        tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:player_information %]</h5>
                    <button type="button"
                        class="btn btn-icon btn-sm btn-active-light-primary"
                        data-bs-dismiss="modal"
                        aria-label="[% text:close %]">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div class="modal-body" id="mgPlayerDetailsBody"></div>
                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        [% text:close %]
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade mg-admin-modal"
        id="mgPlayerActionModal"
        tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content" id="mgPlayerActionForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="mgPlayerActionTitle">
                        [% text:player_additional %]
                    </h5>
                    <button type="button"
                        class="btn btn-icon btn-sm btn-active-light-primary"
                        data-bs-dismiss="modal"
                        aria-label="[% text:close %]">
                        <i data-feather="x"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <label class="form-label" for="mgPlayerActionReason">
                        [% text:reason %]
                    </label>
                    <textarea id="mgPlayerActionReason"
                        data-zonely-editor="plain"
                        class="form-control form-control-solid"
                        rows="5"
                        maxlength="500"
                        required
                        placeholder="[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]"></textarea>

                    <div id="mgPlayerBanOptions" class="d-none">
                        <label class="form-label mt-5"
                            for="mgPlayerBanDuration">
                            [% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]
                        </label>
                        <select id="mgPlayerBanDuration"
                            class="form-select form-select-solid">
                            <option value="3600">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                            <option value="86400">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                            <option value="604800">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                            <option value="2592000">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                            <option value="0">[% text:unlimited %]</option>
                        </select>

                        <label class="form-check form-check-custom form-check-solid mt-5">
                            <input class="form-check-input"
                                type="checkbox"
                                id="mgPlayerBanIp">
                            <span class="form-check-label ms-3">
                                [% text:ip_secondary %]
                            </span>
                        </label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        [% text:cancel_alternate %]
                    </button>
                    <button type="submit"
                        class="btn btn-light-primary"
                        id="mgPlayerActionSubmit">
                        [% text:apply_alternate %]
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade mg-admin-modal"
        id="mgCreateAgentModal"
        tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="mgCreateAgentForm">
                <div class="modal-header">
                    <h5 class="modal-title">
                        [% text:admin_main_minigames_admin_main_minigames_add %]
                    </h5>
                    <button type="button"
                        class="btn btn-icon btn-sm btn-active-light-primary"
                        data-bs-dismiss="modal"
                        aria-label="[% text:close %]">
                        <i data-feather="x"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <label class="form-label" for="mgAgentGameModal">
                        [% text:admin_main_minigames_message_secondary %]
                    </label>
                    <select id="mgAgentGameModal"
                        class="form-select form-select-solid mb-5"
                        required></select>

                    <label class="form-label" for="mgAgentPlatformModal">
                        [% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]
                    </label>
                    <select id="mgAgentPlatformModal"
                        class="form-select form-select-solid mb-5"
                        required>
                        <option value="auto">[% text:admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_admin_main_cloudflare_message %]</option>
                        <option value="windows">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                        <option value="linux">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</option>
                    </select>

                    <label class="form-label" for="mgAgentLabelModal">
                        [% text:server_name %]
                    </label>
                    <input id="mgAgentLabelModal"
                        class="form-control form-control-solid"
                        value="[% text:main %]"
                        maxlength="120"
                        required>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        [% text:cancel_secondary %]
                    </button>
                    <button type="submit"
                        class="btn btn-light-primary"
                        id="mgCreateAgentSubmit">
                        [% text:create %]
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade mg-admin-modal"
        id="mgAgentInfoModal"
        tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        [% text:link_ready %]
                    </h5>
                    <button type="button"
                        class="btn btn-icon btn-sm btn-active-light-primary"
                        data-bs-dismiss="modal"
                        aria-label="[% text:close %]">
                        <i data-feather="x"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <p class="text-muted mb-4">
                        [% text:below_information_settings_link_enter_save_and %]
                    </p>
                    <pre class="mg-agent-code mb-0"
                        id="mgAgentConfigCode"></pre>
                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        [% text:close %]
                    </button>
                    <button type="button"
                        class="btn btn-light-primary"
                        id="mgCopyAgentConfig">
                        [% text:information_copy %]
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade mg-admin-modal" id="mgServerMonitorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="mgServerMonitorTitle">[% text:admin_main_minigames_admin_main_minigames_server %]</h5>
                        <div class="text-muted fs-8" id="mgServerMonitorSubtitle"></div>
                    </div>
                    <button type="button" class="btn btn-icon btn-sm btn-active-light-primary" data-bs-dismiss="modal" aria-label="[% text:close %]"><i data-feather="x"></i></button>
                </div>
                <div class="modal-body"><div class="mg-monitor-shell" id="mgServerMonitorBody"><div class="mg-monitor-empty">[% text:server_information_alternate %]</div></div></div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade mg-admin-modal"
        id="mgRewardModal"
        tabindex="-1"
        aria-labelledby="mgRewardFormTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <form id="mgRewardForm" class="modal-content" novalidate>
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title" id="mgRewardFormTitle">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</h5>
                        </div>
                        <button type="button"
                            class="btn btn-icon btn-sm btn-active-light-primary"
                            data-bs-dismiss="modal"
                            aria-label="[% text:close %]">
                            <i data-feather="x"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" id="mgRewardId" value="0">

                        <div class="mg-reward-modal-grid">
                            <div class="mg-reward-span-2 d-none" id="mgRewardKeyPreviewWrap">
                                <label class="form-label">[% text:key_extended %]</label>
                                <div class="mg-reward-key-preview d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                    <span id="mgRewardKeyPreview" class="mg-plain-inline"></span>
                                    <button type="button" class="btn btn-sm btn-light-primary" id="mgRewardKeyPreviewCopy">
                                        [% text:key_copy %]
                                    </button>
                                </div>
                            </div>

                            <div class="mg-reward-span-2">
                                <label class="form-label required" for="mgRewardType">[% text:crates_update_message_tertiary %]</label>
                                <select id="mgRewardType" class="form-select form-select-solid" data-mg-reward-type-select onchange="window.zonelyMinigameRewardTypeSwitch(this)">
                                    <option value="CREDIT">[% text:credit %]</option>
                                    <option value="PRODUCT">[% text:product %]</option>
                                    <option value="COMMAND">[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_server %]</option>
                                </select>
                            </div>

                            <div class="mg-reward-span-2 mg-reward-type-fields">
                                <div data-mg-reward-fields="CREDIT">
                                    <label class="form-label required" for="mgRewardCreditAmount">[% text:credit_amount %]</label>
                                    <input type="number"
                                        id="mgRewardCreditAmount"
                                        class="form-control form-control-solid"
                                        min="0.01"
                                        step="0.01"
                                        value="10">
                                </div>

                                <div data-mg-reward-fields="PRODUCT" class="d-none">
                                    <label class="form-label required" for="mgRewardProductId">[% text:product_select %]</label>
                                    <select id="mgRewardProductId" class="form-select form-select-solid">
                                        <option value="">[% text:product_select %]</option>

                                        [% server:prepare_mg_reward_visited_products %]
                                    </select>

                                    <div id="mgRewardProductVariantWrap" class="mg-reward-product-variant-wrap d-none">
                                        <label class="form-label" for="mgRewardProductVariant">[% text:sub_product %]</label>
                                        <select id="mgRewardProductVariant" class="form-select form-select-solid" disabled>
                                            <option value="">[% text:sub_product_select %]</option>
                                        </select>
                                    </div>
                                </div>

                                <div data-mg-reward-fields="COMMAND" class="d-none">
                                    <input type="hidden" id="mgRewardCommandJson" value="[]">
                                    <div id="mgRewardCommandEditor" class="mg-reward-command-editor mt-4">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div></div>
                                            <button type="button"
                                                class="btn btn-sm btn-light-primary"
                                                id="mgRewardCommandServerAdd"
                                                onclick="return window.zonelyMinigameRewardAddServer(this, event);">
                                                [% text:server_add %]
                                            </button>
                                        </div>
                                        <div id="mgRewardCommandServerList" class="mg-reward-command-server-list d-flex flex-column gap-3"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mg-reward-span-2">
                                <label class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" id="mgRewardStatus" checked>
                                    <span class="form-check-label ms-3">[% text:active %]</span>
                                </label>
                            </div>

                            <div class="mg-reward-span-2">
                                <div class="alert alert-light-primary mb-0">
                                    <strong>[% text:admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_admin_main_minigames_message %]</strong>
                                    <span class="mg-plain-inline">[% text:key_variant %]</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_alternate %]</button>
                        <button type="submit" class="btn btn-primary" id="mgRewardSaveButton">[% text:save_extended %]</button>
                    </div>
            </form>
        </div>
    </div>

    <div class="mg-fallback-overlay" id="mgFallbackOverlay"></div>
</div>

[% script "Scripts/Pages/main.minigames.php" bundle="drawer_runtime" %]

[% script "Scripts/Pages/main.minigames.php" bundle="data_table" %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
