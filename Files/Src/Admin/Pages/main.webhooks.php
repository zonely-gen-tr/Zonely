[% server:prepare_csrf %]

<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/10.4.1/highlight.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/twemoji@14.0.2/dist/twemoji.min.js"></script>

<script src="/Files/Assets/plugins/discord-embed/assets/libs/color-picker/color-picker.min.js"></script>
<link rel="stylesheet" href="/Files/Assets/plugins/discord-embed/assets/libs/color-picker/color-picker.min.css">

<script src="/Files/Assets/plugins/discord-embed/assets/js/components.js"></script>
<script src="/Files/Assets/plugins/discord-embed/builder.config.js"></script>
<script src="/Files/Assets/plugins/discord-embed/assets/js/script.js" defer></script>

[% style "Styles/Pages/main.webhooks.php" %]

[% server:if_get_target_all %]

    <div class="col-12 card shadow-sm">
        <div class="card-header align-items-center">
            <h3 class="card-title">[% text:latest_webhook_records %]</h3>
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <div class="d-flex align-items-center position-relative my-1 gap-3">
                    <button class="btn btn-light-info" id="drawer_webhooks_add_button">[% _("Webhook") %] [% text:add %]</button>
                    <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                        [% text:selected_delete %] <span id="selectedCount"></span>
                    </button>
                    <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                    <div>
                        <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                            [% icon "drawer_supportcenter_categories_icon" %]
                        </span>
                        <input type="text" id="webhook_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body py-2">
            <table class="table table-row-bordered" id="webhook">
                <thead>
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th style="width:0px !important;"></th>
                        <th style="width:0px !important;">
                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                <input type="checkbox" class="form-check-input" id="selectAllCheckbox" />
                            </div>
                        </th>
                        <th>[% text:avatar %]</th>
                        <th class="min-w-50px">[% text:account %]</th>
                        <th>[% text:type_extended %]</th>
                        <th>[% text:publish_date %]</th>
                        <th class="min-w-100px">[% text:actions %]</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600 align-middle">
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
            <div class="modal-content">
                <div class="modal-zonely-webhooks">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-12 card me-n2 mb-5">
                            <div class="card-body">
                                <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                <p class="mt-3 fs-5">[% text:confirm_delete_selected_rows %]
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                    <button type="button" id="confirmDeleteBtn" class="btn btn-light-danger">[% text:delete %]</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="align-items: flex-end;height: 98%;max-width: 1200px;">
            <div class="modal-content">
                <div class="modal-zonely-webhooks">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-12 card me-n2 mb-5">
                            <div class="card-body">
                                <p class="fw-bolder fs-3">[% text:changes_save %]</p>
                                <p class="mt-3 fs-5">[% text:row_ordering_changed_changes_save_want_sure_question %]
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:cancel_secondary %]</button>
                    <button type="button" id="confirmSaveBtn" class="btn btn-light-primary">[% text:approve %]</button>
                </div>
            </div>
        </div>
    </div>
    <form id="webhooksForm" class="ze-webhook-form" action="" method="post" enctype="multipart/form-data" data-webhook-mode="add">
        <div id="drawer_webhooks_add" class="drawer drawer-end ze-webhook-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_webhooks_add_button" data-zonely-drawer-close="#drawer_webhooks_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '1220px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1 ze-webhook-drawer-title"
                                data-add-title="[% text:webhook_add %]"
                                data-edit-title="[% text:webhook_edit %]"
                                data-copy-title="Webhook [% text:copy %]">[% text:webhook_add %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_webhooks_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">

                    <div class="discord-webhooks discord-webhook-builder">
                        <div class="container-fluid p-0 gui emptyEmbed">
                            <div class="row g-0 flex-column flex-lg-row">

                                <div class="col-12 col-lg-7 border-end pb-4 pb-lg-0 ze-webhook-compose-column">
                                    <div class="card shadow-sm rounded-4 border p-6 m-3 ze-webhook-identity-card">
                                        <div class="form-group row mb-6 d-flex align-items-center">
                                            <label for="botName" class="col-sm-2 col-form-label">[% _("Bot") %] [% text:name_placeholder %]:</label>
                                            <div class="col-sm-10">
                                                <input id="botName" name="botName" class="form-control form-control-solid" type="text" value="Zonely Bot" placeholder="[% text:admin_main_webhooks_enter %]">
                                            </div>
                                        </div>
                                        <div class="form-group row d-flex align-items-center mb-6">
                                            <label for="botAvatar" class="col-sm-2 col-form-label">[% _("Avatar URL:") %]</label>
                                            <div class="col-sm-10">
                                                <input id="botAvatar" name="botAvatar" class="form-control form-control-solid" type="text"
                                                    value="https://[% server:value_domain %]/Api/Avatar/1"
                                                    placeholder="https://[% server:value_domain_primary %]/Api/Avatar/{userid}">
                                            </div>
                                        </div>
                                        <span
                                            class="badge badge-light-danger
                                            d-inline-block w-auto
                                            text-center text-md-start
                                            px-2 py-1 px-md-4 py-md-4">
                                            [% text:user_for %]
                                            <span class="fw-bolder">1</span>
                                            [% text:instead %]
                                            <span class="fw-bolder">{userid}</span>
                                            [% text:admin_main_webhooks_message_additional %]
                                        </span>
                                    </div>
                                    <div class="card shadow-sm rounded-4 border m-3 sticky-top zonely-sticky ze-webhook-editor-card">
                                        <div class="card-body">
                                            <ul class="nav nav-tabs mb-3 px-3" style="border-bottom:0 !important;" id="discordWebhookTabs" role="tablist" data-mode="gui">
                                                <li class="nav-item">
                                                    <button type="button" class="nav-link active btn btn-active-light btn-color-muted gui opt" id="gui-tab"
                                                        data-bs-toggle="tab" data-bs-target="#gui" role="tab">[% text:admin_main_webhooks_message_extended %]</button>
                                                </li>
                                                <li class="nav-item">
                                                    <button type="button" class="nav-link btn btn-active-light btn-color-muted json opt" id="json-tab"
                                                        data-bs-toggle="tab" data-bs-target="#json" role="tab">[% _("JSON") %]</button>
                                                </li>
                                                <li class="nav-item ms-auto">
                                                    <button
                                                        id="variablesShowBtn"
                                                        type="button"
                                                        class="btn btn-sm btn-light-info"
                                                        aria-label="[% text:admin_main_webhooks_show %]">
                                                        [% text:admin_main_webhooks_show %]
                                                    </button>
                                                </li>
                                            </ul>
                                            <div class="tab-content p-3">
                                                <div class="tab-pane fade show active" id="gui" role="tabpanel">
                                                    <section class="side1 noDisplay">
                                                        <div class="p-6">
                                                            <div>
                                                                <section id="discordWebhookBuilderForm" class="side1">
                                                                    <div class="top item">
                                                                        <div id="guiItems" class="gui">
                                                                            <div class="item content active mt-0">
                                                                                <p class="ttle" style="margin-top:-20px;">[% text:message_content %]</p>
                                                                            </div>
                                                                            <div class="edit">
                                                                                <textarea class="editContent py-5" placeholder="[% text:message_content_alternate %]"
                                                                                    maxlength="2000" autocomplete="off"></textarea>
                                                                            </div>
                                                                            <div class="item guiEmbedName ">
                                                                                <span class="text">[% _("Embed 1") %]</span>
                                                                                <span class="icon">

                                                                                    [% icon "admin_main_webhooks_icon" %]
                                                                                </span>
                                                                            </div>
                                                                            <div class="guiEmbed">
                                                                                <div class="item author rows2 active">
                                                                                    <p class="ttle">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</p>
                                                                                </div>
                                                                                <div class="edit py-5">
                                                                                    <div class="linkName">
                                                                                        <div class="editIcon">
                                                                                            <span class="imgParent"></span>
                                                                                            <input class="editAuthorLink" type="text"
                                                                                                placeholder="[% text:image_link %]"
                                                                                                autocomplete="off">
                                                                                        </div>
                                                                                        <div class="editName">
                                                                                            <input class="editAuthorName" type="text" maxlength="256"
                                                                                                placeholder="[% text:admin_main_webhooks_admin_main_webhooks_name %]"
                                                                                                autocomplete="off">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="browse">

                                                                                        [% icon "admin_main_webhooks_icon_primary" %]

                                                                                        [% icon "admin_main_webhooks_icon_secondary" %]
                                                                                        <p></p>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="item title active">
                                                                                    <p class="ttle">[% text:title %]</p>
                                                                                </div>
                                                                                <div class="edit py-5">
                                                                                    <input class="editTitle" type="text"
                                                                                        placeholder="[% text:admin_main_webhooks_title %]" autocomplete="off"
                                                                                        maxlength="256" style="margin-left: 0; width: 100%">
                                                                                </div>
                                                                                <div class="item xasddas active">
                                                                                    <p class="ttle">[% text:color %]</p>
                                                                                </div>
                                                                                <div class="edit py-5 colors high h-125px">
                                                                                    <div class="hex d-none">
                                                                                        <div>
                                                                                            <span>
                                                                                                <span>#</span>
                                                                                                <input placeholder="[% text:code_fallback %]" autocomplete="off">
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="col colLeft d-none">
                                                                                        <div class="picker">
                                                                                        </div>
                                                                                        <div class="color" style="background: #41f097"></div>
                                                                                    </div>
                                                                                    <div class=" colRight">
                                                                                        <div class="cTop">
                                                                                            <h2><span class="embedText">[% _("Embed") %] <span class="pointer"></span></span> [% text:admin_main_webhooks_message_variant %]
                                                                                            </h2>
                                                                                            <p class="desc mt-1">[% text:admin_main_webhooks_and %]</p>
                                                                                        </div>
                                                                                        <div class="pallets">
                                                                                            <div class="color" class="color" style="background: #00bb9c"></div>
                                                                                            <div class="color" style="background: #00cb74"></div>
                                                                                            <div class="color" style="background: #0098d9"></div>
                                                                                            <div class="color" style="background: #a05bb4"></div>
                                                                                            <div class="color" style="background: #f52565"></div>
                                                                                            <div class="color" style="background: #f6c42f"></div>
                                                                                            <div class="color" style="background: #ef7f31"></div>
                                                                                            <div class="color" style="background: #f24e43"></div>
                                                                                            <div class="color" style="background: #93a5a6"></div>
                                                                                            <div class="color" style="background: #5c7d8a"></div>
                                                                                            <div class="color" style="background: #00806a"></div>
                                                                                            <div class="color" style="background: #008a4e"></div>
                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                                <div class="item description active">
                                                                                    <p class="ttle">[% text:content %]</p>
                                                                                </div>
                                                                                <div class="edit">
                                                                                    <textarea class="editDescription py-5"
                                                                                        placeholder="[% text:admin_main_webhooks_content %]"
                                                                                        maxlength="2048" autocomplete="off"></textarea>
                                                                                </div>
                                                                                <div class="item fields">
                                                                                    <p class="ttle">[% text:admin_rightbar_message_tertiary %]</p>
                                                                                </div>
                                                                                <div class="edit">
                                                                                    <div class="fields">
                                                                                        <div class="field">
                                                                                            <div class="fieldNumber"></div>
                                                                                            <div class="fieldInner">
                                                                                                <div class="designerFieldName">
                                                                                                    <input type="text"
                                                                                                        placeholder="[% text:domain_extended %]"
                                                                                                        value="[% text:domain_extended %]"
                                                                                                        autocomplete="off" maxlength="256">
                                                                                                </div>
                                                                                                <div class="designerFieldValue">
                                                                                                    <textarea
                                                                                                        placeholder="[% text:domain_content %]"
                                                                                                        autocomplete="off"
                                                                                                        maxlength="1024">[% text:domain_content %]</textarea>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="flex items-center">
                                                                                                <div class="inlineCheck">
                                                                                                    <label>
                                                                                                        <input type="checkbox" class="form-checkbox"
                                                                                                            autocomplete="off">
                                                                                                        <span>[% text:admin_main_webhooks_message_other %]</span>
                                                                                                    </label>
                                                                                                </div>
                                                                                                <div class="removeBtn">

                                                                                                    [% icon "admin_main_webhooks_icon_alternate" %]
                                                                                                    <span>[% text:delete %]</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="addField">
                                                                                        <p>[% text:domain_variant %]</p>

                                                                                        [% icon "admin_main_webhooks_icon_additional" %]
                                                                                    </div>
                                                                                </div>
                                                                                <div class="item thumbnail largeImg">
                                                                                    <p class="ttle">[% text:admin_main_webhooks_image %]</p>
                                                                                </div>
                                                                                <div class="edit">
                                                                                    <div class="linkName">
                                                                                        <div class="editIcon">
                                                                                            <span class="imgParent"></span>
                                                                                            <div class="txtCol">
                                                                                                <input class="editThumbnailLink" type="text"
                                                                                                    placeholder="[% text:image_link_alternate %]"
                                                                                                    autocomplete="off">
                                                                                                <div class="browse">

                                                                                                    [% icon "admin_main_webhooks_icon_primary" %]

                                                                                                    [% icon "admin_main_webhooks_icon_extended" %]
                                                                                                    <p></p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="item image largeImg">
                                                                                    <p class="ttle">[% text:admin_main_webhooks_admin_main_webhooks_image %]</p>
                                                                                </div>
                                                                                <div class="edit">
                                                                                    <div class="linkName">
                                                                                        <div class="editIcon">
                                                                                            <span class="imgParent"></span>
                                                                                            <div class="txtCol">
                                                                                                <input class="editImageLink" type="text"
                                                                                                    placeholder="[% text:image_link_secondary %]"
                                                                                                    autocomplete="off">
                                                                                                <div class="browse">

                                                                                                    [% icon "admin_main_webhooks_icon_primary" %]

                                                                                                    [% icon "admin_main_webhooks_icon_extended" %]
                                                                                                    <p></p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="item footer rows2">
                                                                                    <p class="ttle">[% text:sub_section %]</p>
                                                                                </div>
                                                                                <div class="edit py-5">
                                                                                    <div class="linkName">
                                                                                        <div class="editIcon">
                                                                                            <span class="imgParent"></span>
                                                                                            <input class="editFooterLink" type="text"
                                                                                                placeholder="[% text:image_link %]"
                                                                                                autocomplete="off">
                                                                                        </div>
                                                                                        <div class="editName">
                                                                                            <input class="editFooterText" type="text" maxlength="2048"
                                                                                                value="[% text:sub_alternate %]"
                                                                                                placeholder="[% text:sub_alternate %]"
                                                                                                autocomplete="off">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="browse">

                                                                                        [% icon "admin_main_webhooks_icon_fallback" %]

                                                                                        [% icon "admin_main_webhooks_icon_extended" %]
                                                                                        <p></p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class=" mt-6">
                                                                                <div class="guiEmbedAdd pointer btn btn-sm btn-light-info">
                                                                                    <div class="icon">

                                                                                        [% icon "admin_main_webhooks_icon_final" %]
                                                                                    </div>
                                                                                    <div class="text">[% text:a_before %] [% text:add %]</div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </section>
                                                            </div>

                                                        </section>
                                                    </div>

                                                    <div class="tab-pane fade" id="json" role="tabpanel">
                                                        <textarea id="editorHolder" name="data" class="form-control" rows="15">
                                                            {
                                                            "content": "[% text:admin_footer_message_tertiary %]",
                                                            "embeds": [
                                                            {
                                                            "title": "[% text:a_title %]",
                                                            "description": "[% text:a_content %]"
                                                            }
                                                            ]
                                                            }
                                                        </textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                <div class="col-12 col-lg-5 p-4 ze-webhook-preview-column">

                                        <section class="side2">
                                            <div class="msgEmbed">
                                                <div class="contents d-flex align-items-center">
                                                    <img src="https://cdn.discordapp.com/embed/avatars/1.png" class="avatar rounded-circle me-2"
                                                        width="40" height="40" alt=" " />

                                                    <div>
                                                        <h2 class="mb-0 d-flex align-items-center">
                                                            <span class="username me-2" role="button">[% _("Zonely Bot") %]</span>
                                                            <span class="botTag d-flex align-items-center me-2">

                                                                [% icon "admin_main_webhooks_icon_detail" %]
                                                                <span class="botText">[% _("BOT") %]</span>
                                                            </span>
                                                            <small class="timeText text-muted"></small>
                                                        </h2>
                                                    </div>
                                                </div>
                                                <div class="markup messageContent"></div>
                                                <div class="container">
                                                    <div class="embed markup">
                                                        <div class="embedGrid">
                                                            <div class="embedAuthor embedMargin"></div>
                                                            <div class="embedTitle embedMargin"></div>
                                                            <div class="embedDescription embedMargin"></div>
                                                            <div class="embedFields"></div>
                                                            <div class="imageWrapper clickable embedMedia embedImage">
                                                                <img class="img embedImageLink"
                                                                    onload="this.nextElementSibling?.style.removeProperty('display');" />
                                                                <div class="spinner-container" style="display: block;">
                                                                    <span class="spinner">
                                                                        <span class="inner">
                                                                            <span class="wanderingCubesItem"></span>
                                                                            <span class="wanderingCubesItem"></span>
                                                                        </span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="imageWrapper clickable embedThumbnail">
                                                                <img class="img embedThumbnailLink"
                                                                    onload="this.nextElementSibling?.style.removeProperty('display');" />
                                                                <div class="spinner-container" style="display: block;">
                                                                    <span class="spinner">
                                                                        <span class="inner">
                                                                            <span class="wanderingCubesItem"></span>
                                                                            <span class="wanderingCubesItem"></span>
                                                                        </span>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="embedFooter embedMargin"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="emptyTxt">[% text:none_fallback %]</div>
                                            </div>
                                            <div class="bottomSide">
                                                <div class="notification">[% text:a_error %]</div>
                                            </div>

                                            <div class="card shadow-sm rounded-4 border p-6 m-3 sticky-top ze-webhook-target-card" style="top:0px;">
                                                <div class="form-group row mb-6 d-flex align-items-center">
                                                    <label for="webhookName" class="col-sm-2 col-form-label">[% text:areas_copy_message %]:</label>
                                                    <div class="col-sm-10">
                                                        <input id="webhookName" name="webhook" class="form-control form-control-solid" type="text" placeholder="[% text:webhook_enter_alternate %]">
                                                    </div>
                                                </div>
                                                <div class="form-group row d-flex align-items-center mb-6">
                                                    <label for="webhookUrl" class="col-sm-2 col-form-label">[% _("URL:") %]</label>
                                                    <div class="col-sm-10">
                                                        <input id="webhookUrl" name="webhookurl" class="form-control form-control-solid" type="text"
                                                            placeholder="[% text:webhook_url_enter_alternate %]">
                                                    </div>
                                                </div>

                                                <div class="card ze-webhook-events-card" data-webhook-event-picker>
                                                    <div class="ze-webhook-events-top">
                                                        <div class="ze-webhook-events-head">
                                                            <div>
                                                                <div class="ze-webhook-events-title">[% text:type_extended %]</div>
                                                                <div class="ze-webhook-events-subtitle">[% _("Webhook'un hangi işlemde çalışacağını seçin.") %]</div>
                                                            </div>
                                                            <div class="ze-webhook-event-current">
                                                                <span class="ze-webhook-event-current-dot"></span>
                                                                <span data-webhook-event-selected>[% _("Olay seçilmedi") %]</span>
                                                            </div>
                                                        </div>
                                                        <div class="ze-webhook-event-filters" role="toolbar" aria-label="[% _("Olay türü filtreleri") %]">
                                                            <button type="button" class="ze-webhook-event-filter is-active" data-webhook-event-filter="all"><i data-feather="grid"></i><span>[% _("Tümü") %]</span></button>
                                                            <button type="button" class="ze-webhook-event-filter" data-webhook-event-filter="store"><i data-feather="shopping-bag"></i><span>[% _("Mağaza") %]</span></button>
                                                            <button type="button" class="ze-webhook-event-filter" data-webhook-event-filter="support"><i data-feather="headphones"></i><span>[% _("Destek") %]</span></button>
                                                            <button type="button" class="ze-webhook-event-filter" data-webhook-event-filter="community"><i data-feather="message-square"></i><span>[% _("İçerik") %]</span></button>
                                                            <button type="button" class="ze-webhook-event-filter" data-webhook-event-filter="license"><i data-feather="key"></i><span>[% _("Lisans") %]</span></button>
                                                            <button type="button" class="ze-webhook-event-filter" data-webhook-event-filter="system"><i data-feather="shield"></i><span>[% _("Sistem") %]</span></button>
                                                        </div>
                                                    </div>

                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="buy" id="buy">
                                                        <label class="form-check-label" for="buy">
                                                            <div class="fw-bold">[% text:product %] [% text:purchase_tertiary %]</div>
                                                            <div class="text-muted fs-7">[% text:a_user_a_item_purchase %]</div>
                                                        </label>
                                                    </div>

                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="credit_load" id="credit_load">
                                                        <label class="form-check-label" for="credit_load">
                                                            <div class="fw-bold">[% text:credit %] [% text:admin_main_webhooks_message_fallback %]</div>
                                                            <div class="text-muted fs-7">[% text:a_user_credit %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="support_on" id="support_on">
                                                        <label class="form-check-label" for="support_on">
                                                            <div class="fw-bold">[% text:admin_main_webhooks_support %]</div>
                                                            <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="support_message_send" id="support_message_send">
                                                        <label class="form-check-label" for="support_message_send">
                                                            <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                            <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="support_off" id="support_off">
                                                        <label class="form-check-label" for="support_off">
                                                            <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                            <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="support_ban" id="support_ban">
                                                        <label class="form-check-label" for="support_ban">
                                                            <div class="fw-bold">[% text:admin_main_webhooks_user %]</div>
                                                            <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="broadcasts_on" id="broadcasts_on">
                                                        <label class="form-check-label" for="broadcasts_on">
                                                            <div class="fw-bold">[% text:admin_main_webhooks_announcement %]</div>
                                                            <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_announcement %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="broadcasts_message_send" id="broadcasts_message_send">
                                                        <label class="form-check-label" for="broadcasts_message_send">
                                                            <div class="fw-bold">[% text:comment_additional %]</div>
                                                            <div class="text-muted fs-7">[% text:comment_tertiary %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="appeals_on" id="appeals_on">
                                                        <label class="form-check-label" for="appeals_on">
                                                            <div class="fw-bold">[% text:application_tertiary %]</div>
                                                            <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_message %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="consultations_add" id="consultations_add">
                                                        <label class="form-check-label" for="consultations_add">
                                                            <div class="fw-bold">[% text:consultation_topic %]</div>
                                                            <div class="text-muted fs-7">[% text:topic_secondary %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="license_start" id="license_start">
                                                        <label class="form-check-label" for="license_start">
                                                            <div class="fw-bold">[% text:license_additional %]</div>
                                                            <div class="text-muted fs-7">[% text:a_ip_linked_license %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="license_suspend" id="license_suspend">
                                                        <label class="form-check-label" for="license_suspend">
                                                            <div class="fw-bold">[% text:license_tertiary %]</div>
                                                            <div class="text-muted fs-7">[% text:a_ip_address_license %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="introductions_add" id="introductions_add">
                                                        <label class="form-check-label" for="introductions_add">
                                                            <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_server %]</div>
                                                            <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_server %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="admin_login" id="admin_login">
                                                        <label class="form-check-label" for="admin_login">
                                                            <div class="fw-bold">[% text:management_panel_alternate %]</div>
                                                            <div class="text-muted fs-7">[% text:management_additional %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="register" id="register">
                                                        <label class="form-check-label" for="register">
                                                            <div class="fw-bold">[% text:user_record %]</div>
                                                            <div class="text-muted fs-7">[% text:a_user_record %]</div>
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-custom form-check-solid mb-5">
                                                        <input class="form-check-input" type="radio" name="type" value="login" id="login">
                                                        <label class="form-check-label" for="login">
                                                            <div class="fw-bold">[% text:user_login %]</div>
                                                            <div class="text-muted fs-7">[% text:a_user_login %]</div>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                        </section>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                        [% server:value_csrf %]
                        <div class="d-flex justify-content-end gap-6">

                            <button type="button" id="test_webhook" class="btn btn-light-info">[% text:send_secondary %]</button>
                            <button type="button" id="publish_webhook" class="btn btn-light-primary"
                                data-add-label="[% text:admin_main_appeals_message %]"
                                data-edit-label="[% text:update_alternate %]"
                                data-copy-label="[% text:copy %]">[% text:admin_main_appeals_message %]</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="modal fade" id="variablesModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 py-3 px-4">
                        <h2 class="modal-title fw-bolder mb-0">[% text:appeals_copy_message_tertiary %]</h2>
                    </div>
                    <div class="modal-body p-4">
                    </div>
                    <div class="modal-footer d-flex justify-content-end">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                    </div>
                </div>
            </div>
        </div>

        [% script "Scripts/Pages/main.webhooks.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

        [% script "Scripts/Pages/main.webhooks.php" bundle="runtime" %]

    [% server:elseif_elseif_get_target_update %]

        [% server:if_get_id %]

            [% server:prepare_webhook %]
            <form id="statusEditForm" class="ze-webhook-form" action="" method="post" enctype="multipart/form-data">
                <div class="col-12 card shadow-sm">
                    <div class="card-header align-items-center">
                        <h3 class="card-title">[% text:webhook_edit %]</h3>
                    </div>
                    <div class="card-body py-2">

                        <div class="discord-webhooks discord-webhook-builder">
                            <div class="container-fluid p-0 gui emptyEmbed">
                                <div class="row g-0 flex-column flex-lg-row">

                                    <div class="col-12 col-lg-7 border-end pb-4 pb-lg-0">
                                        <div class="card shadow-sm rounded-4 border p-6 m-3">
                                            <div class="form-group row mb-6 d-flex align-items-center">
                                                <label for="inputname" class="col-sm-2 col-form-label">[% _("Bot") %] [% text:name_placeholder %]:</label>
                                                <div class="col-sm-10">
                                                    <input id="botName" name="botName" class="form-control form-control-solid" type="text" value="
                                                        [% server:value_get_webhooks %]
                                                        " placeholder="[% text:admin_main_webhooks_enter %]">
                                                </div>
                                            </div>
                                            <div class="form-group row d-flex align-items-center mb-6">
                                                <label for="inputname" class="col-sm-2 col-form-label">[% _("Avatar URL:") %]</label>
                                                <div class="col-sm-10">
                                                    <input id="botAvatar" name="botAvatar" class="form-control form-control-solid" type="text"
                                                        value="
                                                        [% server:value_get_webhooks_primary %]
                                                        "
                                                        placeholder="https://
                                                        [% server:value_domain_secondary %]
                                                        /Api/Avatar/{userid}">
                                                </div>
                                            </div>
                                            <span
                                                class="badge badge-light-danger
                                                d-inline-block w-auto
                                                text-center text-md-start
                                                px-2 py-1 px-md-4 py-md-4">
                                                [% text:user_for %]
                                                <span class="fw-bolder">1</span>
                                                [% text:instead %]
                                                <span class="fw-bolder">{userid}</span>
                                                [% text:admin_main_webhooks_message_additional %]
                                            </span>
                                        </div>
                                        <div class="card shadow-sm rounded-4 border m-3  sticky-top zonely-sticky">
                                            <div class="card-body">
                                                <ul class="nav nav-tabs mb-3 px-3" style="border-bottom:0 !important;" id="discordWebhookTabs" role="tablist" data-mode="gui">
                                                    <li class="nav-item">
                                                        <button type="button" class="nav-link active btn btn-active-light btn-color-muted gui opt" id="gui-tab"
                                                            data-bs-toggle="tab" data-bs-target="#gui" role="tab">[% text:admin_main_webhooks_message_extended %]</button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button type="button" class="nav-link btn btn-active-light btn-color-muted json opt" id="json-tab"
                                                            data-bs-toggle="tab" data-bs-target="#json" role="tab">[% _("JSON") %]</button>
                                                    </li>
                                                    <li class="nav-item ms-auto">
                                                        <button
                                                            id="variablesShowBtn"
                                                            type="button"
                                                            class="btn btn-sm btn-light-info"
                                                            aria-label="[% text:admin_main_webhooks_show %]">
                                                            [% text:admin_main_webhooks_show %]
                                                        </button>
                                                    </li>
                                                </ul>
                                                <div class="tab-content p-3">
                                                    <div class="tab-pane fade show active" id="gui" role="tabpanel">
                                                        <section class="side1 noDisplay">
                                                            <div class="p-6">
                                                                <div>
                                                                    <section id="discordWebhookBuilderForm" class="side1">
                                                                        <div class="top item">
                                                                            <div id="guiItems" class="gui">
                                                                                <div class="item content active mt-0">
                                                                                    <p class="ttle" style="margin-top:-20px;">[% text:message_content %]</p>
                                                                                </div>
                                                                                <div class="edit">
                                                                                    <textarea class="editContent py-5" placeholder="[% text:message_content_alternate %]"
                                                                                        maxlength="2000" autocomplete="off"></textarea>
                                                                                </div>
                                                                                <div class="item guiEmbedName ">
                                                                                    <span class="text">[% _("Embed 1") %]</span>
                                                                                    <span class="icon">

                                                                                        [% icon "admin_main_webhooks_icon" %]
                                                                                    </span>
                                                                                </div>
                                                                                <div class="guiEmbed">
                                                                                    <div class="item author rows2 active">
                                                                                        <p class="ttle">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</p>
                                                                                    </div>
                                                                                    <div class="edit py-5">
                                                                                        <div class="linkName">
                                                                                            <div class="editIcon">
                                                                                                <span class="imgParent"></span>
                                                                                                <input class="editAuthorLink" type="text"
                                                                                                    placeholder="[% text:image_link %]"
                                                                                                    autocomplete="off">
                                                                                            </div>
                                                                                            <div class="editName">
                                                                                                <input class="editAuthorName" type="text" maxlength="256"
                                                                                                    placeholder="[% text:admin_main_webhooks_admin_main_webhooks_name %]"
                                                                                                    autocomplete="off">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="browse">

                                                                                            [% icon "admin_main_webhooks_icon_primary" %]

                                                                                            [% icon "admin_main_webhooks_icon_secondary" %]
                                                                                            <p></p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="item title active">
                                                                                        <p class="ttle">[% text:title %]</p>
                                                                                    </div>
                                                                                    <div class="edit py-5">
                                                                                        <input class="editTitle" type="text"
                                                                                            placeholder="[% text:admin_main_webhooks_title %]" autocomplete="off"
                                                                                            maxlength="256" style="margin-left: 0; width: 100%">
                                                                                    </div>
                                                                                    <div class="item xasddas active">
                                                                                        <p class="ttle">[% text:color %]</p>
                                                                                    </div>
                                                                                    <div class="edit py-5 colors high h-125px">
                                                                                        <div class="hex d-none">
                                                                                            <div>
                                                                                                <span>
                                                                                                    <span>#</span>
                                                                                                    <input placeholder="[% text:code_fallback %]" autocomplete="off">
                                                                                                </span>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="col colLeft d-none">
                                                                                            <div class="picker">
                                                                                            </div>
                                                                                            <div class="color" style="background: #41f097"></div>
                                                                                        </div>
                                                                                        <div class=" colRight">
                                                                                            <div class="cTop">
                                                                                                <h2><span class="embedText">[% _("Embed") %] <span class="pointer"></span></span> [% text:admin_main_webhooks_message_variant %]
                                                                                                </h2>
                                                                                                <p class="desc mt-1">[% text:admin_main_webhooks_and %]</p>
                                                                                            </div>
                                                                                            <div class="pallets">
                                                                                                <div class="color" class="color" style="background: #00bb9c"></div>
                                                                                                <div class="color" style="background: #00cb74"></div>
                                                                                                <div class="color" style="background: #0098d9"></div>
                                                                                                <div class="color" style="background: #a05bb4"></div>
                                                                                                <div class="color" style="background: #f52565"></div>
                                                                                                <div class="color" style="background: #f6c42f"></div>
                                                                                                <div class="color" style="background: #ef7f31"></div>
                                                                                                <div class="color" style="background: #f24e43"></div>
                                                                                                <div class="color" style="background: #93a5a6"></div>
                                                                                                <div class="color" style="background: #5c7d8a"></div>
                                                                                                <div class="color" style="background: #00806a"></div>
                                                                                                <div class="color" style="background: #008a4e"></div>
                                                                                            </div>
                                                                                        </div>

                                                                                    </div>
                                                                                    <div class="item description active">
                                                                                        <p class="ttle">[% text:content %]</p>
                                                                                    </div>
                                                                                    <div class="edit">
                                                                                        <textarea class="editDescription py-5"
                                                                                            placeholder="[% text:admin_main_webhooks_content %]"
                                                                                            maxlength="2048" autocomplete="off"></textarea>
                                                                                    </div>
                                                                                    <div class="item fields">
                                                                                        <p class="ttle">[% text:admin_rightbar_message_tertiary %]</p>
                                                                                    </div>
                                                                                    <div class="edit">
                                                                                        <div class="fields">
                                                                                            <div class="field">
                                                                                                <div class="fieldNumber"></div>
                                                                                                <div class="fieldInner">
                                                                                                    <div class="designerFieldName">
                                                                                                        <input type="text"
                                                                                                            placeholder="[% text:domain_extended %]"
                                                                                                            value="[% text:domain_extended %]"
                                                                                                            autocomplete="off" maxlength="256">
                                                                                                    </div>
                                                                                                    <div class="designerFieldValue">
                                                                                                        <textarea
                                                                                                            placeholder="[% text:domain_content %]"
                                                                                                            autocomplete="off"
                                                                                                            maxlength="1024">[% text:domain_content %]</textarea>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="flex items-center">
                                                                                                    <div class="inlineCheck">
                                                                                                        <label>
                                                                                                            <input type="checkbox" class="form-checkbox"
                                                                                                                autocomplete="off">
                                                                                                            <span>[% text:admin_main_webhooks_message_other %]</span>
                                                                                                        </label>
                                                                                                    </div>
                                                                                                    <div class="removeBtn">

                                                                                                        [% icon "admin_main_webhooks_icon_alternate" %]
                                                                                                        <span>[% text:delete %]</span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="addField">
                                                                                            <p>[% text:domain_variant %]</p>

                                                                                            [% icon "admin_main_webhooks_icon_additional" %]
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="item thumbnail largeImg">
                                                                                        <p class="ttle">[% text:admin_main_webhooks_image %]</p>
                                                                                    </div>
                                                                                    <div class="edit">
                                                                                        <div class="linkName">
                                                                                            <div class="editIcon">
                                                                                                <span class="imgParent"></span>
                                                                                                <div class="txtCol">
                                                                                                    <input class="editThumbnailLink" type="text"
                                                                                                        placeholder="[% text:image_link_alternate %]"
                                                                                                        autocomplete="off">
                                                                                                    <div class="browse">

                                                                                                        [% icon "admin_main_webhooks_icon_primary" %]

                                                                                                        [% icon "admin_main_webhooks_icon_extended" %]
                                                                                                        <p></p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="item image largeImg">
                                                                                        <p class="ttle">[% text:admin_main_webhooks_admin_main_webhooks_image %]</p>
                                                                                    </div>
                                                                                    <div class="edit">
                                                                                        <div class="linkName">
                                                                                            <div class="editIcon">
                                                                                                <span class="imgParent"></span>
                                                                                                <div class="txtCol">
                                                                                                    <input class="editImageLink" type="text"
                                                                                                        placeholder="[% text:image_link_secondary %]"
                                                                                                        autocomplete="off">
                                                                                                    <div class="browse">

                                                                                                        [% icon "admin_main_webhooks_icon_primary" %]

                                                                                                        [% icon "admin_main_webhooks_icon_extended" %]
                                                                                                        <p></p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="item footer rows2">
                                                                                        <p class="ttle">[% text:sub_section %]</p>
                                                                                    </div>
                                                                                    <div class="edit py-5">
                                                                                        <div class="linkName">
                                                                                            <div class="editIcon">
                                                                                                <span class="imgParent"></span>
                                                                                                <input class="editFooterLink" type="text"
                                                                                                    placeholder="[% text:image_link %]"
                                                                                                    autocomplete="off">
                                                                                            </div>
                                                                                            <div class="editName">
                                                                                                <input class="editFooterText" type="text" maxlength="2048"
                                                                                                    value="[% text:sub_alternate %]"
                                                                                                    placeholder="[% text:sub_alternate %]"
                                                                                                    autocomplete="off">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="browse">

                                                                                            [% icon "admin_main_webhooks_icon_fallback" %]

                                                                                            [% icon "admin_main_webhooks_icon_extended" %]
                                                                                            <p></p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class=" mt-6">
                                                                                    <div class="guiEmbedAdd pointer btn btn-sm btn-light-info">
                                                                                        <div class="icon">

                                                                                            [% icon "admin_main_webhooks_icon_final" %]
                                                                                        </div>
                                                                                        <div class="text">[% text:a_before %] [% text:add %]</div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </section>
                                                                </div>

                                                            </section>
                                                        </div>

                                                        <div class="tab-pane fade" id="json" role="tabpanel">
                                                            <textarea id="editorHolder" name="data" class="form-control" rows="15">
                                                                [% server:value_get_webhooks_secondary %]
                                                            </textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-lg-5 p-4">

                                            <section class="side2">
                                                <div class="msgEmbed">
                                                    <div class="contents d-flex align-items-center">
                                                        <img src="https://cdn.discordapp.com/embed/avatars/1.png" class="avatar rounded-circle me-2"
                                                            width="40" height="40" alt=" " />

                                                        <div>
                                                            <h2 class="mb-0 d-flex align-items-center">
                                                                <span class="username me-2" role="button">[% _("Zonely Bot") %]</span>
                                                                <span class="botTag d-flex align-items-center me-2">

                                                                    [% icon "admin_main_webhooks_icon_detail" %]
                                                                    <span class="botText">[% _("BOT") %]</span>
                                                                </span>
                                                                <small class="timeText text-muted"></small>
                                                            </h2>
                                                        </div>
                                                    </div>
                                                    <div class="markup messageContent"></div>
                                                    <div class="container">
                                                        <div class="embed markup">
                                                            <div class="embedGrid">
                                                                <div class="embedAuthor embedMargin"></div>
                                                                <div class="embedTitle embedMargin"></div>
                                                                <div class="embedDescription embedMargin"></div>
                                                                <div class="embedFields"></div>
                                                                <div class="imageWrapper clickable embedMedia embedImage">
                                                                    <img class="img embedImageLink"
                                                                        onload="this.nextElementSibling?.style.removeProperty('display');" />
                                                                    <div class="spinner-container" style="display: block;">
                                                                        <span class="spinner">
                                                                            <span class="inner">
                                                                                <span class="wanderingCubesItem"></span>
                                                                                <span class="wanderingCubesItem"></span>
                                                                            </span>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div class="imageWrapper clickable embedThumbnail">
                                                                    <img class="img embedThumbnailLink"
                                                                        onload="this.nextElementSibling?.style.removeProperty('display');" />
                                                                    <div class="spinner-container" style="display: block;">
                                                                        <span class="spinner">
                                                                            <span class="inner">
                                                                                <span class="wanderingCubesItem"></span>
                                                                                <span class="wanderingCubesItem"></span>
                                                                            </span>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div class="embedFooter embedMargin"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="emptyTxt">[% text:none_fallback %]</div>
                                                </div>
                                                <div class="bottomSide">
                                                    <div class="notification">[% text:a_error %]</div>
                                                </div>

                                                <div class="card shadow-sm rounded-4 border p-6 m-3 sticky-top" style="top:0px;">
                                                    <div class="form-group row mb-6 d-flex align-items-center">
                                                        <label for="inputname" class="col-sm-2 col-form-label">[% text:areas_copy_message %]:</label>
                                                        <div class="col-sm-10">
                                                            <input id="botName" name="webhook" class="form-control form-control-solid" type="text" value="
                                                                [% server:value_get_webhooks_alternate %]
                                                                " placeholder="[% text:webhook_enter_alternate %]">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row d-flex align-items-center mb-6">
                                                        <label for="inputname" class="col-sm-2 col-form-label">[% _("URL:") %]</label>
                                                        <div class="col-sm-10">
                                                            <input id="botAvatar" name="webhookurl" class="form-control form-control-solid" value="
                                                                [% server:value_get_webhooks_additional %]
                                                                " type="text"
                                                                placeholder="[% text:webhook_url_enter_alternate %]">
                                                        </div>
                                                    </div>

                                                <div class="card p-6 ze-webhook-events-card">
                                                        <label class="fs-6 fw-bold mb-4">[% text:type_extended %]</label>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="buy"
                                                                id="buy"
                                                                [% server:value_get_webhooks_extended %]
                                                                >
                                                            <label class="form-check-label" for="buy">
                                                                <div class="fw-bold">[% text:product %] [% text:purchase_tertiary %]</div>
                                                                <div class="text-muted fs-7">[% text:a_user_a_item_purchase %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="credit_load"
                                                                id="credit_load"
                                                                [% server:value_get_webhooks_fallback %]
                                                                >
                                                            <label class="form-check-label" for="credit_load">
                                                                <div class="fw-bold">[% text:credit %] [% text:admin_main_webhooks_message_fallback %]</div>
                                                                <div class="text-muted fs-7">[% text:a_user_credit %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="support_on"
                                                                id="support_on"
                                                                [% server:value_get_webhooks_final %]
                                                                >
                                                            <label class="form-check-label" for="support_on">
                                                                <div class="fw-bold">[% text:admin_main_webhooks_support %]</div>
                                                                <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="support_message_send"
                                                                id="support_message_send"
                                                                [% server:value_get_webhooks_detail %]
                                                                >
                                                            <label class="form-check-label" for="support_message_send">
                                                                <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="support_off"
                                                                id="support_off"
                                                                [% server:value_get_webhooks_summary %]
                                                                >
                                                            <label class="form-check-label" for="support_off">
                                                                <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="support_ban"
                                                                id="support_ban"
                                                                [% server:value_get_webhooks_current %]
                                                                >
                                                            <label class="form-check-label" for="support_ban">
                                                                <div class="fw-bold">[% text:admin_main_webhooks_user %]</div>
                                                                <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="broadcasts_on"
                                                                id="broadcasts_on"
                                                                [% server:value_get_webhooks_next %]
                                                                >
                                                            <label class="form-check-label" for="broadcasts_on">
                                                                <div class="fw-bold">[% text:admin_main_webhooks_announcement %]</div>
                                                                <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_announcement %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="broadcasts_message_send"
                                                                id="broadcasts_message_send"
                                                                [% server:value_get_webhooks_previous %]
                                                                >
                                                            <label class="form-check-label" for="broadcasts_message_send">
                                                                <div class="fw-bold">[% text:comment_additional %]</div>
                                                                <div class="text-muted fs-7">[% text:comment_tertiary %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="appeals_on"
                                                                id="appeals_on"
                                                                [% server:additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="appeals_on">
                                                                <div class="fw-bold">[% text:application_tertiary %]</div>
                                                                <div class="text-muted fs-7">[% text:application_additional %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="consultations_add"
                                                                id="consultations_add"
                                                                [% server:extended_additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="consultations_add">
                                                                <div class="fw-bold">[% text:consultation_topic %]</div>
                                                                <div class="text-muted fs-7">[% text:topic_secondary %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="license_start"
                                                                id="license_start"
                                                                [% server:extended_extended_additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="license_start">
                                                                <div class="fw-bold">[% text:license_secondary %]</div>
                                                                <div class="text-muted fs-7">[% text:a_ip_linked_license %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="license_suspend"
                                                                id="license_suspend"
                                                                [% server:extended_extended_extended_additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="license_suspend">
                                                                <div class="fw-bold">[% text:license_tertiary %]</div>
                                                                <div class="text-muted fs-7">[% text:a_ip_address_license_alternate %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="introductions_add"
                                                                id="introductions_add"
                                                                [% server:extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="introductions_add">
                                                                <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_server %]</div>
                                                                <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_server %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="admin_login"
                                                                id="admin_login"
                                                                [% server:extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="admin_login">
                                                                <div class="fw-bold">[% text:management_panel_alternate %]</div>
                                                                <div class="text-muted fs-7">[% text:management_additional %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="register"
                                                                id="register"
                                                                [% server:extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="register">
                                                                <div class="fw-bold">[% text:user_record %]</div>
                                                                <div class="text-muted fs-7">[% text:a_user_record %]</div>
                                                            </label>
                                                        </div>

                                                        <div class="form-check form-check-custom form-check-solid mb-5">
                                                            <input
                                                                class="form-check-input"
                                                                type="radio"
                                                                name="type"
                                                                value="login"
                                                                id="login"
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                >
                                                            <label class="form-check-label" for="login">
                                                                <div class="fw-bold">[% text:user_login %]</div>
                                                                <div class="text-muted fs-7">[% text:a_user_login %]</div>
                                                            </label>
                                                        </div>
                                                    </div>

                                                </div>

                                            </section>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <input type="hidden" value="
                            [% server:request_id %]
                            " name="id">
                        <div class="card-footer d-flex justify-content-between gap-6" style="z-index:109000;">
                            <a href="/admin/webhooks" class="btn btn-light-danger">[% text:close %]</a>

                            [% server:prepare_csrf_primary %]
                            <button type="button" id="test_webhook" class="btn btn-light-info">[% text:send_secondary %]</button>
                            <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                        </div>
                    </div>
                </form>
                <div class="modal fade" id="variablesModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header border-0 py-3 px-4">
                                <h2 class="modal-title fw-bolder mb-0">[% text:appeals_copy_message_tertiary %]</h2>
                            </div>
                            <div class="modal-body p-4">
                            </div>
                            <div class="modal-footer d-flex justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                            </div>
                        </div>
                    </div>
                </div>

                [% script "Scripts/Pages/main.webhooks.php" bundle="drawer_runtime" %]

                [% script "Scripts/Pages/main.webhooks.php" bundle="form_submit" %]

            [% server:end_if_admin_main_webhooks %]

        [% server:elseif_elseif_get_target_copy %]

            [% server:if_get_id_primary %]

                [% server:prepare_webhook_primary %]
                <form id="statusEditForm" class="ze-webhook-form" action="" method="post" enctype="multipart/form-data">
                    <div class="col-12 card shadow-sm">
                        <div class="card-header align-items-center">
                            <h3 class="card-title">[% _("Webhook") %] [% text:copy %]</h3>
                        </div>
                        <div class="card-body py-2">

                            <div class="discord-webhooks discord-webhook-builder">
                                <div class="container-fluid p-0 gui emptyEmbed">
                                    <div class="row g-0 flex-column flex-lg-row">

                                        <div class="col-12 col-lg-7 border-end pb-4 pb-lg-0">
                                            <div class="card shadow-sm rounded-4 border p-6 m-3">
                                                <div class="form-group row mb-6 d-flex align-items-center">
                                                    <label for="inputname" class="col-sm-2 col-form-label">[% _("Bot") %] [% text:name_placeholder %]:</label>
                                                    <div class="col-sm-10">
                                                        <input id="botName" name="botName" class="form-control form-control-solid" type="text" value="
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                            " placeholder="[% text:admin_main_webhooks_enter %]">
                                                    </div>
                                                </div>
                                                <div class="form-group row d-flex align-items-center mb-6">
                                                    <label for="inputname" class="col-sm-2 col-form-label">[% _("Avatar URL:") %]</label>
                                                    <div class="col-sm-10">
                                                        <input id="botAvatar" name="botAvatar" class="form-control form-control-solid" type="text"
                                                            value="
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                            "
                                                            placeholder="https://
                                                            [% server:value_domain_alternate %]
                                                            /Api/Avatar/{userid}">
                                                    </div>
                                                </div>
                                                <span
                                                    class="badge badge-light-danger
                                                    d-inline-block w-auto
                                                    text-center text-md-start
                                                    px-2 py-1 px-md-4 py-md-4">
                                                    [% text:user_for %]
                                                    <span class="fw-bolder">1</span>
                                                    [% text:instead %]
                                                    <span class="fw-bolder">{userid}</span>
                                                    [% text:admin_main_webhooks_message_additional %]
                                                </span>
                                            </div>
                                            <div class="card shadow-sm rounded-4 border m-3  sticky-top zonely-sticky">
                                                <div class="card-body">
                                                    <ul class="nav nav-tabs mb-3 px-3" style="border-bottom:0 !important;" id="discordWebhookTabs" role="tablist" data-mode="gui">
                                                        <li class="nav-item">
                                                            <button type="button" class="nav-link active btn btn-active-light btn-color-muted gui opt" id="gui-tab"
                                                                data-bs-toggle="tab" data-bs-target="#gui" role="tab">[% text:admin_main_webhooks_message_extended %]</button>
                                                        </li>
                                                        <li class="nav-item">
                                                            <button type="button" class="nav-link btn btn-active-light btn-color-muted json opt" id="json-tab"
                                                                data-bs-toggle="tab" data-bs-target="#json" role="tab">[% _("JSON") %]</button>
                                                        </li>
                                                        <li class="nav-item ms-auto">
                                                            <button
                                                                id="variablesShowBtn"
                                                                type="button"
                                                                class="btn btn-sm btn-light-info"
                                                                aria-label="[% text:admin_main_webhooks_show %]">
                                                                [% text:admin_main_webhooks_show %]
                                                            </button>
                                                        </li>
                                                    </ul>
                                                    <div class="tab-content p-3">
                                                        <div class="tab-pane fade show active" id="gui" role="tabpanel">
                                                            <section class="side1 noDisplay">
                                                                <div class="p-6">
                                                                    <div>
                                                                        <section id="discordWebhookBuilderForm" class="side1">
                                                                            <div class="top item">
                                                                                <div id="guiItems" class="gui">
                                                                                    <div class="item content active mt-0">
                                                                                        <p class="ttle" style="margin-top:-20px;">[% text:message_content %]</p>
                                                                                    </div>
                                                                                    <div class="edit">
                                                                                        <textarea class="editContent py-5" placeholder="[% text:message_content_alternate %]"
                                                                                            maxlength="2000" autocomplete="off"></textarea>
                                                                                    </div>
                                                                                    <div class="item guiEmbedName ">
                                                                                        <span class="text">[% _("Embed 1") %]</span>
                                                                                        <span class="icon">

                                                                                            [% icon "admin_main_webhooks_icon" %]
                                                                                        </span>
                                                                                    </div>
                                                                                    <div class="guiEmbed">
                                                                                        <div class="item author rows2 active">
                                                                                            <p class="ttle">[% text:admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_admin_main_email_message %]</p>
                                                                                        </div>
                                                                                        <div class="edit py-5">
                                                                                            <div class="linkName">
                                                                                                <div class="editIcon">
                                                                                                    <span class="imgParent"></span>
                                                                                                    <input class="editAuthorLink" type="text"
                                                                                                        placeholder="[% text:image_link %]"
                                                                                                        autocomplete="off">
                                                                                                </div>
                                                                                                <div class="editName">
                                                                                                    <input class="editAuthorName" type="text" maxlength="256"
                                                                                                        placeholder="[% text:admin_main_webhooks_admin_main_webhooks_name %]"
                                                                                                        autocomplete="off">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="browse">

                                                                                                [% icon "admin_main_webhooks_icon_primary" %]

                                                                                                [% icon "admin_main_webhooks_icon_secondary" %]
                                                                                                <p></p>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="item title active">
                                                                                            <p class="ttle">[% text:title %]</p>
                                                                                        </div>
                                                                                        <div class="edit py-5">
                                                                                            <input class="editTitle" type="text"
                                                                                                placeholder="[% text:admin_main_webhooks_title %]" autocomplete="off"
                                                                                                maxlength="256" style="margin-left: 0; width: 100%">
                                                                                        </div>
                                                                                        <div class="item xasddas active">
                                                                                            <p class="ttle">[% text:color %]</p>
                                                                                        </div>
                                                                                        <div class="edit py-5 colors high h-125px">
                                                                                            <div class="hex d-none">
                                                                                                <div>
                                                                                                    <span>
                                                                                                        <span>#</span>
                                                                                                        <input placeholder="[% text:code_fallback %]" autocomplete="off">
                                                                                                    </span>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col colLeft d-none">
                                                                                                <div class="picker">
                                                                                                </div>
                                                                                                <div class="color" style="background: #41f097"></div>
                                                                                            </div>
                                                                                            <div class=" colRight">
                                                                                                <div class="cTop">
                                                                                                    <h2><span class="embedText">[% _("Embed") %] <span class="pointer"></span></span> [% text:admin_main_webhooks_message_variant %]
                                                                                                    </h2>
                                                                                                    <p class="desc mt-1">[% text:admin_main_webhooks_and %]</p>
                                                                                                </div>
                                                                                                <div class="pallets">
                                                                                                    <div class="color" class="color" style="background: #00bb9c"></div>
                                                                                                    <div class="color" style="background: #00cb74"></div>
                                                                                                    <div class="color" style="background: #0098d9"></div>
                                                                                                    <div class="color" style="background: #a05bb4"></div>
                                                                                                    <div class="color" style="background: #f52565"></div>
                                                                                                    <div class="color" style="background: #f6c42f"></div>
                                                                                                    <div class="color" style="background: #ef7f31"></div>
                                                                                                    <div class="color" style="background: #f24e43"></div>
                                                                                                    <div class="color" style="background: #93a5a6"></div>
                                                                                                    <div class="color" style="background: #5c7d8a"></div>
                                                                                                    <div class="color" style="background: #00806a"></div>
                                                                                                    <div class="color" style="background: #008a4e"></div>
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                        <div class="item description active">
                                                                                            <p class="ttle">[% text:content %]</p>
                                                                                        </div>
                                                                                        <div class="edit">
                                                                                            <textarea class="editDescription py-5"
                                                                                                placeholder="[% text:admin_main_webhooks_content %]"
                                                                                                maxlength="2048" autocomplete="off"></textarea>
                                                                                        </div>
                                                                                        <div class="item fields">
                                                                                            <p class="ttle">[% text:admin_rightbar_message_tertiary %]</p>
                                                                                        </div>
                                                                                        <div class="edit">
                                                                                            <div class="fields">
                                                                                                <div class="field">
                                                                                                    <div class="fieldNumber"></div>
                                                                                                    <div class="fieldInner">
                                                                                                        <div class="designerFieldName">
                                                                                                            <input type="text"
                                                                                                                placeholder="[% text:domain_extended %]"
                                                                                                                value="[% text:domain_extended %]"
                                                                                                                autocomplete="off" maxlength="256">
                                                                                                        </div>
                                                                                                        <div class="designerFieldValue">
                                                                                                            <textarea
                                                                                                                placeholder="[% text:domain_content %]"
                                                                                                                autocomplete="off"
                                                                                                                maxlength="1024">[% text:domain_content %]</textarea>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="flex items-center">
                                                                                                        <div class="inlineCheck">
                                                                                                            <label>
                                                                                                                <input type="checkbox" class="form-checkbox"
                                                                                                                    autocomplete="off">
                                                                                                                <span>[% text:admin_main_webhooks_message_other %]</span>
                                                                                                            </label>
                                                                                                        </div>
                                                                                                        <div class="removeBtn">

                                                                                                            [% icon "admin_main_webhooks_icon_alternate" %]
                                                                                                            <span>[% text:delete %]</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="addField">
                                                                                                <p>[% text:domain_variant %]</p>

                                                                                                [% icon "admin_main_webhooks_icon_additional" %]
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="item thumbnail largeImg">
                                                                                            <p class="ttle">[% text:admin_main_webhooks_image %]</p>
                                                                                        </div>
                                                                                        <div class="edit">
                                                                                            <div class="linkName">
                                                                                                <div class="editIcon">
                                                                                                    <span class="imgParent"></span>
                                                                                                    <div class="txtCol">
                                                                                                        <input class="editThumbnailLink" type="text"
                                                                                                            placeholder="[% text:image_link_alternate %]"
                                                                                                            autocomplete="off">
                                                                                                        <div class="browse">

                                                                                                            [% icon "admin_main_webhooks_icon_primary" %]

                                                                                                            [% icon "admin_main_webhooks_icon_extended" %]
                                                                                                            <p></p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="item image largeImg">
                                                                                            <p class="ttle">[% text:admin_main_webhooks_admin_main_webhooks_image %]</p>
                                                                                        </div>
                                                                                        <div class="edit">
                                                                                            <div class="linkName">
                                                                                                <div class="editIcon">
                                                                                                    <span class="imgParent"></span>
                                                                                                    <div class="txtCol">
                                                                                                        <input class="editImageLink" type="text"
                                                                                                            placeholder="[% text:image_link_secondary %]"
                                                                                                            autocomplete="off">
                                                                                                        <div class="browse">

                                                                                                            [% icon "admin_main_webhooks_icon_primary" %]

                                                                                                            [% icon "admin_main_webhooks_icon_extended" %]
                                                                                                            <p></p>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="item footer rows2">
                                                                                            <p class="ttle">[% text:sub_section %]</p>
                                                                                        </div>
                                                                                        <div class="edit py-5">
                                                                                            <div class="linkName">
                                                                                                <div class="editIcon">
                                                                                                    <span class="imgParent"></span>
                                                                                                    <input class="editFooterLink" type="text"
                                                                                                        placeholder="[% text:image_link %]"
                                                                                                        autocomplete="off">
                                                                                                </div>
                                                                                                <div class="editName">
                                                                                                    <input class="editFooterText" type="text" maxlength="2048"
                                                                                                        value="[% text:sub_alternate %]"
                                                                                                        placeholder="[% text:sub_alternate %]"
                                                                                                        autocomplete="off">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="browse">

                                                                                                [% icon "admin_main_webhooks_icon_fallback" %]

                                                                                                [% icon "admin_main_webhooks_icon_extended" %]
                                                                                                <p></p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class=" mt-6">
                                                                                        <div class="guiEmbedAdd pointer btn btn-sm btn-light-info">
                                                                                            <div class="icon">

                                                                                                [% icon "admin_main_webhooks_icon_final" %]
                                                                                            </div>
                                                                                            <div class="text">[% text:a_before %] [% text:add %]</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </section>
                                                                    </div>

                                                                </section>
                                                            </div>

                                                            <div class="tab-pane fade" id="json" role="tabpanel">
                                                                <textarea id="editorHolder" name="data" class="form-control" rows="15">
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                </textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-5 p-4">

                                                <section class="side2">
                                                    <div class="msgEmbed">
                                                        <div class="contents d-flex align-items-center">
                                                            <img src="https://cdn.discordapp.com/embed/avatars/1.png" class="avatar rounded-circle me-2"
                                                                width="40" height="40" alt=" " />

                                                            <div>
                                                                <h2 class="mb-0 d-flex align-items-center">
                                                                    <span class="username me-2" role="button">[% _("Zonely Bot") %]</span>
                                                                    <span class="botTag d-flex align-items-center me-2">

                                                                        [% icon "admin_main_webhooks_icon_detail" %]
                                                                        <span class="botText">[% _("BOT") %]</span>
                                                                    </span>
                                                                    <small class="timeText text-muted"></small>
                                                                </h2>
                                                            </div>
                                                        </div>
                                                        <div class="markup messageContent"></div>
                                                        <div class="container">
                                                            <div class="embed markup">
                                                                <div class="embedGrid">
                                                                    <div class="embedAuthor embedMargin"></div>
                                                                    <div class="embedTitle embedMargin"></div>
                                                                    <div class="embedDescription embedMargin"></div>
                                                                    <div class="embedFields"></div>
                                                                    <div class="imageWrapper clickable embedMedia embedImage">
                                                                        <img class="img embedImageLink"
                                                                            onload="this.nextElementSibling?.style.removeProperty('display');" />
                                                                        <div class="spinner-container" style="display: block;">
                                                                            <span class="spinner">
                                                                                <span class="inner">
                                                                                    <span class="wanderingCubesItem"></span>
                                                                                    <span class="wanderingCubesItem"></span>
                                                                                </span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="imageWrapper clickable embedThumbnail">
                                                                        <img class="img embedThumbnailLink"
                                                                            onload="this.nextElementSibling?.style.removeProperty('display');" />
                                                                        <div class="spinner-container" style="display: block;">
                                                                            <span class="spinner">
                                                                                <span class="inner">
                                                                                    <span class="wanderingCubesItem"></span>
                                                                                    <span class="wanderingCubesItem"></span>
                                                                                </span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="embedFooter embedMargin"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="emptyTxt">[% text:none_fallback %]</div>
                                                    </div>
                                                    <div class="bottomSide">
                                                        <div class="notification">[% text:a_error %]</div>
                                                    </div>

                                                    <div class="card shadow-sm rounded-4 border p-6 m-3 sticky-top" style="top:0px;">
                                                        <div class="form-group row mb-6 d-flex align-items-center">
                                                            <label for="inputname" class="col-sm-2 col-form-label">[% text:areas_copy_message %]:</label>
                                                            <div class="col-sm-10">
                                                                <input id="botName" name="webhook" class="form-control form-control-solid" type="text" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    " placeholder="[% text:webhook_enter_alternate %]">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row d-flex align-items-center mb-6">
                                                            <label for="inputname" class="col-sm-2 col-form-label">[% _("URL:") %]</label>
                                                            <div class="col-sm-10">
                                                                <input id="botAvatar" name="webhookurl" class="form-control form-control-solid" value="
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    " type="text"
                                                                    placeholder="[% text:webhook_url_enter_alternate %]">
                                                            </div>
                                                        </div>

                                                    <div class="card p-6 ze-webhook-events-card">
                                                            <label class="fs-6 fw-bold mb-4">[% text:type_extended %]</label>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="buy"
                                                                    id="buy"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="buy">
                                                                    <div class="fw-bold">[% text:product %] [% text:purchase_tertiary %]</div>
                                                                    <div class="text-muted fs-7">[% text:a_user_a_item_purchase %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="credit_load"
                                                                    id="credit_load"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="credit_load">
                                                                    <div class="fw-bold">[% text:credit %] [% text:admin_main_webhooks_message_fallback %]</div>
                                                                    <div class="text-muted fs-7">[% text:a_user_credit %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="support_on"
                                                                    id="support_on"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="support_on">
                                                                    <div class="fw-bold">[% text:admin_main_webhooks_support %]</div>
                                                                    <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="support_message_send"
                                                                    id="support_message_send"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="support_message_send">
                                                                    <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                    <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="support_off"
                                                                    id="support_off"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="support_off">
                                                                    <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                    <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="support_ban"
                                                                    id="support_ban"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="support_ban">
                                                                    <div class="fw-bold">[% text:admin_main_webhooks_user %]</div>
                                                                    <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_support %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="broadcasts_on"
                                                                    id="broadcasts_on"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="broadcasts_on">
                                                                    <div class="fw-bold">[% text:admin_main_webhooks_announcement %]</div>
                                                                    <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_announcement %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="broadcasts_message_send"
                                                                    id="broadcasts_message_send"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="broadcasts_message_send">
                                                                    <div class="fw-bold">[% text:comment_additional %]</div>
                                                                    <div class="text-muted fs-7">[% text:comment_tertiary %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="appeals_on"
                                                                    id="appeals_on"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="appeals_on">
                                                                    <div class="fw-bold">[% text:application_tertiary %]</div>
                                                                    <div class="text-muted fs-7">[% text:application_additional %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="consultations_add"
                                                                    id="consultations_add"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="consultations_add">
                                                                    <div class="fw-bold">[% text:consultation_topic %]</div>
                                                                    <div class="text-muted fs-7">[% text:topic_secondary %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="license_start"
                                                                    id="license_start"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="license_start">
                                                                    <div class="fw-bold">[% text:license_secondary %]</div>
                                                                    <div class="text-muted fs-7">[% text:a_ip_linked_license %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="license_suspend"
                                                                    id="license_suspend"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="license_suspend">
                                                                    <div class="fw-bold">[% text:license_tertiary %]</div>
                                                                    <div class="text-muted fs-7">[% text:a_ip_address_license_alternate %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="introductions_add"
                                                                    id="introductions_add"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="introductions_add">
                                                                    <div class="fw-bold">[% text:admin_main_webhooks_admin_main_webhooks_server %]</div>
                                                                    <div class="text-muted fs-7">[% text:admin_main_webhooks_admin_main_webhooks_admin_main_webhooks_server %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="admin_login"
                                                                    id="admin_login"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="admin_login">
                                                                    <div class="fw-bold">[% text:management_panel_alternate %]</div>
                                                                    <div class="text-muted fs-7">[% text:management_additional %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="register"
                                                                    id="register"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="register">
                                                                    <div class="fw-bold">[% text:user_record %]</div>
                                                                    <div class="text-muted fs-7">[% text:a_user_record %]</div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check form-check-custom form-check-solid mb-5">
                                                                <input
                                                                    class="form-check-input"
                                                                    type="radio"
                                                                    name="type"
                                                                    value="login"
                                                                    id="login"
                                                                    [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_webhooks %]
                                                                    >
                                                                <label class="form-check-label" for="login">
                                                                    <div class="fw-bold">[% text:user_login %]</div>
                                                                    <div class="text-muted fs-7">[% text:a_user_login %]</div>
                                                                </label>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </section>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <input type="hidden" value="
                                [% server:request_id_primary %]
                                " name="id">
                            <div class="card-footer d-flex justify-content-between gap-6" style="z-index:109000;">
                                <a href="/admin/webhooks" class="btn btn-light-danger">[% text:close %]</a>

                                [% server:prepare_csrf_secondary %]
                                <button type="button" id="test_webhook" class="btn btn-light-info">[% text:send_secondary %]</button>
                                <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                            </div>
                        </div>
                    </form>
                    <div class="modal fade" id="variablesModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header border-0 py-3 px-4">
                                    <h2 class="modal-title fw-bolder mb-0">[% text:appeals_copy_message_tertiary %]</h2>
                                </div>
                                <div class="modal-body p-4">
                                </div>
                                <div class="modal-footer d-flex justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    [% script "Scripts/Pages/main.webhooks.php" bundle="drawer_runtime_primary" %]

                    [% script "Scripts/Pages/main.webhooks.php" bundle="form_submit_primary" %]

                [% server:end_if_admin_main_webhooks_primary %]

            [% server:else_admin_main_webhooks %]

                [% server:run_admin_main_webhooks %]

            [% server:end_if_admin_main_webhooks_secondary %]

            [% script "Scripts/Pages/main.webhooks.php" bundle="runtime_primary" %]
