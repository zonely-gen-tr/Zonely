[% server:prepare_csrf %]

<div class="card shadow-sm ze-conditions-card">
    <div class="card-header align-items-center">
        <h3 class="card-title">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</h3>
    </div>
    <div class="card-body">

        <form id="pagesForm" class="ze-conditions-form" action="" method="post" enctype="multipart/form-data">
            <table class="table table-row-bordered ze-conditions-table" id="pagesSettingsTable">
                <thead class="d-none">
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase">
                        <th class="min-w-100px">&nbsp;</th>
                        <th class="d-flex justefy-content-end">&nbsp;</th>
                    </tr>
                </thead>

                [% server:prepare_current_type %]
                <tbody class="fw-bold text-gray-600">
                    [% server:privacy_inline %]
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle">
                            [% text:admin_main_pages_message %]:
                        </td>
                        <td class="col-12 align-middle">
                            <select class="form-select" data-control="select2" id="editorTypeSelect" name="editorType" data-placeholder="[% text:giveaway_copy_message_secondary %]">
                                <option></option>
                                <option value="1"
                                    [% server:value_get_pages_listener %]
                                    >[% text:game_in_game_alternate %]</option>
                                <option value="2"
                                    [% server:value_get_pages_listener_primary %]
                                    >[% text:other_secondary %]</option>
                            </select>
                        </td>
                    </tr>
                    <tr
                        class="align-items-center justify-content-between text-start htmlHeaderRow"
                        style="
                        [% server:value_current_type %]
                        ">
                        <td class="align-middle">
                            [% text:main_page_sub_html %]:
                        </td>
                        <td class="col-12 align-middle">
                            <textarea class="form-control ze-conditions-rich-editor" data-toggle="textEditor" data-editor-height="220" name="htmlHeaderAlt" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_pages_listener_secondary %]
                            </textarea>
                        </td>
                    </tr>

                    <tr class="align-items-center justify-content-between text-start htmlHeaderRow" style="
                        [% server:value_current_type_primary %]
                        ">
                        <td class="align-middle">
                            [% text:main_page_code %]:
                        </td>
                        <td class="col-12 align-middle">
                            <textarea class="form-control" id="codeEditor3" data-zonely-code-editor="true" name="scriptsHome">
                                [% server:value_get_pages_listener_alternate %]
                            </textarea>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle">
                            [% text:privacy_agreement %]:
                        </td>
                        <td class="col-12 align-middle">
                            <textarea class="form-control ze-conditions-rich-editor" data-toggle="textEditor" data-editor-height="220" name="htmlGizlilik" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_pages_listener_additional %]
                            </textarea>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle">
                            [% text:other_agreement %]:
                        </td>
                        <td class="col-12 align-middle">
                            <textarea class="form-control ze-conditions-rich-editor" data-toggle="textEditor" data-editor-height="220" name="htmlSatis" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_pages_listener_extended %]
                            </textarea>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start">
                        <td class="align-middle">
                            [% text:registration_agreement %]:
                        </td>
                        <td class="col-12 align-middle">
                            <textarea class="form-control ze-conditions-rich-editor" data-toggle="textEditor" data-editor-height="220" name="htmlKayit" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_pages_listener_fallback %]
                            </textarea>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start htmlHeaderRow" style="
                        [% server:value_current_type_alternate %]
                        ">
                        <td class="align-middle">
                            [% text:admin_main_pages_message_secondary %]:
                        </td>
                        <td class="col-12 align-middle">
                            <textarea class="form-control ze-conditions-rich-editor" data-toggle="textEditor" data-editor-height="220" name="portfolyo" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_pages_listener_detail %]
                            </textarea>
                        </td>
                    </tr>
                    <tr class="align-items-center justify-content-between text-start htmlHeaderRow" style="
                        [% server:value_current_type_additional %]
                        ">
                        <td class="align-middle">
                            [% text:admin_main_pages_message_tertiary %]:
                        </td>
                        <td class="col-12 align-middle">
                            <textarea class="form-control ze-conditions-rich-editor" data-toggle="textEditor" data-editor-height="220" name="whois" placeholder="[% text:html_content_enter %]">
                                [% server:value_get_pages_listener_summary %]
                            </textarea>
                        </td>
                    </tr>
                </tbody>
                </table>
                [% server:value_csrf %]
                <div class="d-flex justify-content-end gap-4 pt-4">
                    <button type="submit" class="btn btn-rounded btn-primary" name="updatePageSettings">[% text:changes_save %]</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-12 mt-3">
        <div class="row g-0 g-xl-5 g-xxl-8 d-flex justify-content-center">
        </div>
    </div>


    [% script "Scripts/Pages/main.pages.php" bundle="runtime" %]

    [% script "Scripts/Pages/main.pages.php" bundle="form_submit" %]

    [% script "Scripts/Pages/main.pages.php" bundle="runtime_primary" %]

