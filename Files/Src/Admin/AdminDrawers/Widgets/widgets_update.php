[% server:if_get_id %]

    [% script "Scripts/Widgets/widgets_update.php" bundle="drawer_runtime" %]

    [% server:prepare_widget_stmt %]

    <form id="widgetEditForm" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_widget_edit" class="bg-white drawer drawer-end"
            data-zonely-drawer="true"
            data-zonely-drawer-activate="true"
            data-zonely-drawer-toggle="#drawer_widget_edit_button"
            data-zonely-drawer-close="#drawer_widget_edit_close"
            data-zonely-drawer-overlay="true"
            data-zonely-drawer-width="{default:'350px', 'md': '800px'}">

            <div class="card rounded-0 w-100" id="script_widget_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:widgets_update_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_widget_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>

                <div class="card-body hover-scroll-overlay-y">
                    <div class="form-group row mb-6">
                        <label for="widgetTitleEdit" class="col-sm-2 col-form-label">[% text:title %]:</label>
                        <div class="col-sm-10">
                            <input type="text"
                                id="widgetTitleEdit"
                                class="form-control"
                                value="
                                [% server:value_get_widget %]
                                "
                                name="title"
                                placeholder="[% text:widgets_copy_enter %]">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label for="widgetTypeEdit" class="col-sm-2 col-form-label">[% text:type_secondary %]:</label>
                        <div class="col-sm-10">
                            <select id="widgetTypeEdit" class="form-select widget-type-select" name="widget_type">
                                <optgroup label="[% text:home %]">

                                    [% server:loop_foreach_widget_types_as_value_label %]
                                        <option value="[% server:value_value %]"
                                            [% server:value_widget_type %]
                                            >
                                            [% server:value_label %]
                                        </option>

                                    [% server:end_loop_widgets_update %]
                                </optgroup>
                            </select>
                        </div>
                    </div>
[% server:community_widget_editor %]

                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:buyer %]:</label>
                        <div class="col-sm-10 d-flex align-items-center gap-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input widget-area-toggle"
                                    type="checkbox"
                                    id="widget_area_short_edit"
                                    data-area="short"
                                    [% server:value_widget_area %]
                                    >
                                <label class="form-check-label" for="widget_area_short_edit">[% text:domain %]</label>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input widget-area-toggle"
                                    type="checkbox"
                                    id="widget_area_wide_edit"
                                    data-area="wide"
                                    [% server:value_widget_area_primary %]
                                    >
                                <label class="form-check-label" for="widget_area_wide_edit">[% text:domain_alternate %]</label>
                            </div>

                            <input type="hidden"
                                class="widget-area-value"
                                name="area"
                                value="
                                [% server:value_widget_area_secondary %]
                                ">
                        </div>
                    </div>

                    <div class="form-group row mb-6">
                        <label class="col-sm-2 col-form-label">[% text:inactive %]:</label>
                        <div class="col-sm-10">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                    type="checkbox"
                                    name="is_passive"
                                    value="1"
                                    id="widget_passive_edit"
                                    [% server:value_get_widget_primary %]
                                    >
                                <label class="form-check-label" for="widget_passive_edit">[% text:inactive %]</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-6 widget-custom-html-wrap d-none" id="widget_custom_html_wrap_edit">
                        <label for="widget_custom_html_edit" class="col-sm-2 col-form-label">[% text:domain_secondary %]:</label>
                        <div class="col-sm-10">
                            <textarea id="widget_custom_html_edit"
                                class="form-control widget-custom-html"
                                name="custom_html"
                                rows="6"
                                placeholder="[% text:domain_html_content_enter %]">
                                [% server:value_get_widget_secondary %]
                            </textarea>

                        </div>
                    </div>
                
</div>

                <input type="hidden" value="
                    [% server:request_id_primary %]
                    " name="id">

                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                    [% server:value_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Widgets/widgets_update.php" bundle="data_table" %]

[% server:end_if_widgets_update %]
