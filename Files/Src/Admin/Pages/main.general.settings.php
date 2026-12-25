[% server:prepare_csrf %]
<div class="card shadow-sm">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:general_settings %]</h3>
        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
            <div class="d-flex align-items-center position-relative my-1 gap-3">
                <div>
                    <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                        [% icon "drawer_supportcenter_categories_icon" %]
                    </span>
                    <input type="text" id="zonely_datatable_search_zonelys" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form id="settingsForm" action="" method="post" enctype="multipart/form-data">
            <table class="table table-row-bordered" id="zonely_datatable_example_zonelys">
                <thead class="d-none">
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th class="min-w-100px">&nbsp;</th>
                        <th class="d-flex justefy-content-end">&nbsp;</th>
                    </tr>
                </thead>
                <tbody class="fw-bold text-gray-600">
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:team_name %]: <span class="text-danger">*</span>
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputSiteName" class="form-control form-control-solid" name="siteName" placeholder="[% text:server_enter %]" value="
                                [% server:value_get_settings %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:admin_main_general_settings_message %] [% text:title_additional %]: <span class="text-danger">*</span>
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputslogan" class="form-control form-control-solid" name="slogan" placeholder="[% text:admin_main_general_settings_enter %]" value="
                                [% server:value_get_settings_primary %]
                                ">
                        </td>
                    </tr>

                    [% server:if_addons_ingame_1 %]
                        <tr class="align-items-center justify-content-between text-start">
                            <td class="align-middle col-3">
                                <label for="inputServerAddress">[% text:server_ip_address %]</label><span class="text-danger">*</span>
                            </td>
                            <td class=" align-middle">
                                <input type="text" id="inputServerAddress" class="form-control form-control-solid" name="serverAdress" placeholder="[% text:server_ip_address_enter %]" value="
                                    [% server:value_get_settings_secondary %]
                                    ">
                            </td>
                        </tr>

                    [% server:end_if_admin_main_general_settings %]
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:seo_alternate %]: <span class="text-danger">*</span>
                        </td>
                        <td class="pe-0 text-end align-middle col-9">
                            <input class="form-control form-control-solid" name="tags" value="
                                [% server:value_get_settings_alternate %]
                                " id="zonely_tagify_1" />
                            <small class="form-text text-muted pt-2">
                                [% text:google_enter_secondary %]
                            </small>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:seo_description %]: <span class="text-danger">*</span>
                        </td>
                        <td class=" align-middle">
                            <textarea data-zonely-editor="native" id="textareadesc" class="form-control form-control-solid" name="desc" maxlength="155" placeholder="[% text:google_enter_tertiary %]" rows="5">
                                [% server:value_get_settings_additional %]
                            </textarea>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% _("Facebook URL:") %]
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputfacebook" class="form-control form-control-solid" name="facebook" placeholder="[% text:url_enter_extended %]" value="
                                [% server:value_get_settings_extended %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% _("Discord URL:") %]
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputdiscord" class="form-control form-control-solid" name="discord" placeholder="[% text:discord_url_enter_alternate %]" value="
                                [% server:value_get_settings_fallback %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% _("Twitter URL:") %]
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputtwitter" class="form-control form-control-solid" name="twitter" placeholder="[% text:url_enter_variant %]" value="
                                [% server:value_get_settings_final %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% _("Instagram URL:") %]
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputinstagram" class="form-control form-control-solid" name="instagram" placeholder="[% text:url_enter_other %]" value="
                                [% server:value_get_settings_detail %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% _("YouTube URL:") %]
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputyoutube" class="form-control form-control-solid" name="youtube" placeholder="[% text:url_enter_fallback %]" value="
                                [% server:value_get_settings_summary %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:admin_main_general_settings_message_alternate %]:
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputmail" class="form-control form-control-solid" name="mail" placeholder="[% text:for_enter %]" value="
                                [% server:value_get_settings_current %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:phone_number %]: <span class="text-danger">*</span>
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputphone" class="form-control form-control-solid" name="phone" placeholder="[% text:for_phone_enter %]" value="
                                [% server:value_get_settings_next %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% _("WhatsApp:") %]
                        </td>
                        <td class=" align-middle">
                            <input type="text" id="inputwhatsapp" class="form-control form-control-solid" name="whatsapp" placeholder="[% text:for_enter_alternate %]" value="
                                [% server:value_get_settings_previous %]
                                ">
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:admin_main_general_settings_message_secondary %]: <span class="text-danger">*</span>
                        </td>
                        <td class=" align-middle">
                            <textarea id="textareaContent" class="form-control ze-conditions-rich-editor" data-toggle="textEditor" data-zonely-html-source="true" data-editor-height="220" name="adress1" placeholder="[% text:html_content_enter %]">
                                [% server:additional_value_get_settings %]
                            </textarea>
                        </td>
                    </tr>

                    [% style "Styles/Pages/main.general.settings.php" %]

                    <tr id="row-team-logo" class="text-start">
                        <td class="align-middle col-3">
                            [% text:admin_main_general_settings_message_tertiary %]: <span class="text-danger">*</span>
                        </td>

                        <td class="align-middle">
                            <div class="zonely-wrap">
                                <div class="image-input zonely-image" data-zonely-image-input="true">
                                    <div id="logoPreview" class="img-preview" style="background-image:url('[% settings_asset:logo %]');"></div>

                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px shadow"
                                        data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:change %]">
                                        <i data-feather="edit"></i>
                                        <input id="fileInput" type="file" name="logo" accept="image/*" data-zonely-image-managed="general.logo" />
                                    </label>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px shadow"
                                        id="cancelChange" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:cancel_secondary %]">
                                        <i data-feather="rotate-ccw"></i>
                                    </span>

                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px shadow"
                                        id="removeLogo" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                        title="[% text:remove_title %]">
                                        <i data-feather="trash-2"></i>
                                    </span>

                                    <input type="hidden" name="avatar_remove" id="avatar_remove" value="0" />
                                </div>
                            </div>

                            <div id="logoTools" class="mt-3 d-flex flex-wrap align-items-center">
                                <button type="button" class="btn btn-light btn-sm" id="ratioFree">
                                    <i data-feather="crop"></i><span class="ms-1">[% text:admin_main_general_settings_message_additional %]</span>
                                </button>
                                <button type="button" class="btn btn-light btn-sm" id="ratio11">
                                    <i data-feather="square"></i><span class="ms-1">1:1</span>
                                </button>

                                <button type="button" class="btn btn-light btn-sm" id="boxSmaller">
                                    <i data-feather="minus-square"></i><span class="ms-1">[% _("Kutu") %]</span>
                                </button>
                                <button type="button" class="btn btn-light btn-sm" id="boxBigger">
                                    <i data-feather="plus-square"></i><span class="ms-1">[% _("Kutu") %]</span>
                                </button>

                                <button type="button" class="btn btn-light btn-sm" id="zoomOut">
                                    <i data-feather="zoom-out"></i><span class="ms-1">[% text:admin_main_general_settings_message_extended %]</span>
                                </button>
                                <button type="button" class="btn btn-light btn-sm" id="zoomIn">
                                    <i data-feather="zoom-in"></i><span class="ms-1">[% text:zoom %]</span>
                                </button>

                                <button type="button" class="btn btn-light btn-sm" id="rotateL">
                                    <i data-feather="rotate-ccw"></i><span class="ms-1">90°</span>
                                </button>
                                <button type="button" class="btn btn-light btn-sm" id="rotateR">
                                    <i data-feather="rotate-cw"></i><span class="ms-1">90°</span>
                                </button>

                                <button type="button" class="btn btn-light btn-sm" id="flipH">
                                    <i data-feather="arrow-left-right"></i><span class="ms-1">[% text:admin_main_general_settings_message_variant %]</span>
                                </button>
                                <button type="button" class="btn btn-light btn-sm" id="flipV">
                                    <i data-feather="arrow-up-down"></i><span class="ms-1">[% text:admin_main_general_settings_message_other %]</span>
                                </button>

                                <button type="button" class="btn btn-light btn-sm" id="resetBtn">
                                    <i data-feather="refresh-ccw"></i><span class="ms-1">[% text:reset %]</span>
                                </button>
                            </div>

                            <div id="logoCropperStage">
                                <img id="image" alt="[% text:admin_main_general_settings_message_fallback %]"
                                    src="[% settings_asset:logo %]"
                                    onerror="this.src='/Files/Assets/media/svg/avatars/blank.svg';" />
                            </div>

                            <input type="hidden" name="cropped_png" id="cropped_png" />
                        </td>
                    </tr>

                    [% script "Scripts/Pages/main.general.settings.php" bundle="form_submit" %]

                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle col-3">
                            [% text:admin_main_general_settings_admin_main_general_settings_message %]: <span class="text-danger">*</span>
                        </td>
                        <td class="d-flex  pe-0 text-end align-middle">
                            <div class="image-input image-input-outline" data-zonely-image-input="true" style="background-image: url([% settings_asset:favicon %]);">
                                <div class="image-input-wrapper w-125px h-125px" style="background-image: url([% settings_asset:favicon %]);"></div>
                                <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                    <i class="fa fa-edit"></i>
                                    <input type="file" name="favicon" accept="image/*" data-zonely-image-managed="general.favicon" />
                                    <input type="hidden" name="favicon_remove" value="0" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                    <i class="fa fa-trash"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                    <i class="fa fa-remove"></i>
                                </span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            [% server:value_csrf %]
            <div class="d-flex justify-content-end gap-4">
                <button type="submit" class="btn btn-rounded btn-dark" name="updateSettings">[% text:save %]</button>
            </div>
        </form>
    </div>
</div>

[% script "Scripts/Pages/main.general.settings.php" bundle="form_submit_primary" %]

[% script "Scripts/Navigations/scripts.php" bundle="editor_experience" %]
