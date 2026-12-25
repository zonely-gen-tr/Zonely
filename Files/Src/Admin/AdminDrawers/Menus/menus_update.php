[% server:if_get_id %]

    [% script "Scripts/Menus/menus_update.php" bundle="drawer_runtime" %]

    [% server:prepare_product %]
    <form id="menusEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_menus_edit" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_menus_edit_button" data-zonely-drawer-close="#drawer_menus_edit_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:menus_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_menus_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <input type="hidden" name="id" value="
                        [% server:value_get_menu %]
                        ">
                    <div class="mb-3">
                        <label for="menu_title" class="form-label">[% text:title_variant %]</label>
                        <input type="text" name="title" id="menu_title" class="form-control" required value="
                            [% server:value_get_menu_primary %]
                            ">
                    </div>

                    <div class="mb-3" id="featherPickerWrap2">
                        <label for="menu_icon2" class="form-label">[% _("Icon") %] [% text:footer_menus_update_message %]</label>

                        <div class="input-group">
                            <input
                                type="text"
                                name="icon2"
                                id="menu_icon2"
                                class="form-control iconpicker-input"
                                placeholder="[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]"
                                value="
                                [% server:value_get_menu_secondary %]
                                "
                                autocomplete="off">

                            <span class="input-group-text p-0">
                                <div class="dropdown">
                                    <button
                                        type="button"
                                        class="btn btn-secondary dropdown-toggle"
                                        id="iconpickerBtn2"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        data-json="/Files/Assets/js/icon_picker/icons.json"
                                        aria-expanded="false">
                                        <span id="iconpickerPreview2"></span>
                                    </button>

                                    <div class="dropdown-menu dropdown-menu-end p-3 iconpicker-menu"
                                        style="width: 560px; max-height: 520px; overflow: auto;">
                                        <div class="d-flex gap-2 mb-3">
                                            <input type="text" class="form-control form-control-sm iconpicker-input-bg" id="iconSearch2"
                                                placeholder="[% text:search_loading %]">
                                            <button type="button" class="btn btn-light btn-sm iconpicker-btn-bg" id="iconSearchClear2">
                                                [% text:footer_menus_update_message_alternate %]
                                            </button>
                                        </div>

                                        <div id="iconGrid2" class="icon-grid iconpicker-surface-bg rounded-3 p-1"></div>

                                        <div class="d-flex justify-content-between align-items-center mt-3 iconpicker-surface-bg py-2 px-2 rounded-3">
                                            <div class="btn-group" id="iconPager2"></div>
                                            <div class="d-flex align-items-center gap-2">
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="firstIcons2" title="[% text:page_alternate %]"></button>
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="prevIcons2" title="[% text:previous %]"></button>
                                                <div class="small d-flex align-items-center gap-1">
                                                    <span id="pageNow2">1</span>/<span id="pageTotal2">1</span>
                                                </div>
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="nextIcons2" title="[% text:next_alternate %]"></button>
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="lastIcons2" title="[% text:latest_page %]"></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </span>
                        </div>
                    </div>

                    [% style "Styles/Menus/menus_update.php" %]

                    [% script "Scripts/Menus/menus_update.php" bundle="search" %]

                    <div class="mb-3">
                        <label for="menu_type2" class="form-label">[% text:footer_menus_update_message_secondary %]</label>
                        <select name="menu_type2" id="menu_type2" class="form-select">
                            <option value="link"
                                [% server:if_get_menu_menu_type_link_echo_selected %]
                                >[% text:footer_menus_update_message_tertiary %]</option>
                            <option value="modal"
                                [% server:if_get_menu_menu_type_modal_echo_selected %]
                                >[% _("Modal") %]</option>
                        </select>
                    </div>

                    <div class="mb-3" id="modalTypeContainer2" style="
                        [% server:value_get_menu_alternate %]
                        ">
                        <label for="modal_type2" class="form-label">[% text:content_additional %]</label>
                        <select name="modal_type2" id="modal_type2" class="form-select">
                            <option value="">[% text:select %]</option>
                            <option value="text"
                                [% server:if_get_menu_modal_type_text_echo_selected %]
                                >[% text:footer_menus_update_message_additional %]</option>
                            <option value="buttons"
                                [% server:if_get_menu_modal_type_buttons_echo_selected %]
                                >[% text:footer_menus_update_message_extended %]</option>
                        </select>
                    </div>

                    <div class="mb-3" id="modalTextContainer2" style="
                        [% server:value_get_menu_additional %]
                        ">
                        <label for="modal_text" class="form-label">[% text:footer_menus_update_message_variant %]</label>
                        <textarea name="modal_text" id="modal_text" class="form-control" rows="4">
                            [% server:value_get_menu_extended %]
                        </textarea>
                    </div>

                    <div class="mb-3" id="buttonTableContainer2" style="
                        [% server:value_get_menu_fallback %]
                        ">
                        <label class="form-label">[% text:footer_menus_update_message_extended %]</label>
                        <table class="table align-middle" id="buttonsTable2">
                            <thead>
                                <tr>
                                    <th>[% text:title_other %]</th>
                                    <th>[% text:url_alternate %]</th>
                                    <th>[% text:footer_menus_update_message_other %]</th>
                                    <th>[% text:delete %]</th>
                                </tr>
                            </thead>
                            <tbody>

                                [% server:loop_foreach_button_array_as_btn %]
                                    <tr>
                                        <td><input type="text" name="button_title[]" class="form-control" value="
                                            [% server:value_btn %]
                                            "></td>
                                        <td><input type="text" name="button_url[]" class="form-control" value="
                                            [% server:value_btn_primary %]
                                            "></td>
                                        <td><input type="text" name="button_color[]" class="form-control" value="
                                            [% server:value_btn_secondary %]
                                            "></td>
                                        <td><button type="button" class="btn btn-sm btn-danger removeRow">[% text:delete %]</button></td>
                                    </tr>

                                [% server:end_loop_menus_update %]
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-secondary" id="addButtonRow2">[% text:footer_menus_update_message_fallback %] [% text:add %]</button>
                    </div>

                    <div class="mb-3" id="menuLinkWrapper2" style="
                        [% server:value_get_menu_final %]
                        ">
                        <label for="menu_link2" class="form-label">[% text:link_url %]</label>
                        <input type="text" name="link" id="menu_link2" class="form-control" value="
                            [% server:value_get_menu_detail %]
                            ">
                    </div>

                    <div class="mb-3" id="menuLinkWrapper22" style="
                        [% server:value_get_menu_summary %]
                        ">
                        <label for="menu_target" class="form-label">[% text:footer_menus_update_footer_menus_update_message %]</label>
                        <select name="target" id="menu_target" class="form-select">
                            <option value="_self"
                                [% server:if_get_menu_target_self_echo_selected %]
                                >[% text:footer_menus_update_footer_menus_update_footer_menus_update_message %]</option>
                            <option value="_blank"
                                [% server:if_get_menu_target_blank_echo_selected %]
                                >[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="menu_description" class="form-label">[% text:description %]</label>
                        <textarea name="description" id="menu_description" class="form-control" rows="2">
                            [% server:value_get_menu_current %]
                        </textarea>
                    </div>

                    <div class="mb-3">
                        <label for="parent_menu" class="form-label">[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]</label>
                        <select name="parent_id" id="parent_menu" class="form-select">
                            <option value="">[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]</option>

                            [% server:prepare_menus %]
                            <option value="
                                [% server:value_m %]
                                "
                                [% server:value_sel %]
                                >
                                [% server:value_m_primary %]
                            </option>

                        [% server:end_loop_menus_update_primary %]
                    </select>

                    [% server:prepare_rgb_checked %]
                    <div class="fv-row mt-6">
                        <div class="form-check form-check-custom form-check-solid d-flex align-items-center gap-3 user-select-none">
                            <input type="hidden" name="rgb" value="0" />
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="rgb"
                                name="rgb"
                                value="1"
                                [% server:value_rgb_checked %]
                                />
                            <label
                                class="form-check-label mb-0"
                                for="rgb"
                                style="cursor:pointer;-webkit-user-select:none;-moz-user-select:none;user-select:none;">
                                [% text:menus_update_message %]
                            </label>
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf %]
                <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>
        </div>
    </div>
</form>

[% script "Scripts/Menus/menus_update.php" bundle="form_submit" %]

[% server:end_if_menus_update %]
