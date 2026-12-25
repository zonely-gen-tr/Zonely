[% server:prepare_takvime_eklenenler %]


[% style "Styles/Pages/main.roadmaps.php" %]

<div class="alert alert-info d-flex align-items-center gap-3 roadmap-calendar-help mb-10">
    <span class="svg-icon svg-icon-2hx svg-icon-info">

        [% icon "admin_main_roadmaps_icon" %]
    </span>
    <div>
        <div class="fw-bold">[% text:usage_alternate %]</div>
        <div>[% text:for_other %]</div>
    </div>
</div>

<div class="card mb-10">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">[% text:sections_alternate %]</h3>
        <button class="btn btn-light-info" id="drawer_roadmaps_add_button">
            [% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %] [% text:add %]
        </button>
    </div>

    <div class="card-body d-flex flex-wrap gap-3" id="external-events-list">

        [% server:prepare_roadmapssections %]

        [% server:loop_foreach_roadmapssections_as_section %]

            [% server:if_in_array_section_id_takvime_eklenenler %]
                <div
                    class="fc-event fc-h-event badge bg-primary text-white me-3 my-1"
                    data-id="
                    [% server:value_section %]
                    "
                    data-title="
                    [% server:value_section_primary %]
                    "
                    >
                    <div class="fc-event-main">
                        [% server:value_section_secondary %]
                    </div>
                </div>

            [% server:end_if_admin_main_roadmaps %]

        [% server:end_loop_admin_main_roadmaps %]
    </div>

    <div class="p-7">
        <div class="form-check form-check-custom form-check-solid">
            <input class="form-check-input" type="checkbox" value="" id="drop-remove" checked />
            <label class="form-check-label" for="drop-remove">
                [% text:delete_variant %]
            </label>
        </div>
    </div>
</div>

<div class="card mb-10">
    <div class="card-header">
        <h3 class="card-title">[% text:admin_main_roadmaps_message_additional %]</h3>
    </div>

    <div class="card-body">
        <div id="zonely_docs_fullcalendar_drag"></div>
    </div>
</div>

<form id="roadmapsForm" action="" method="post" enctype="multipart/form-data">
    <div
        id="drawer_roadmaps_add"
        class="bg-white drawer drawer-end"
        data-zonely-drawer="true"
        data-zonely-drawer-activate="true"
        data-zonely-drawer-toggle="#drawer_roadmaps_add_button"
        data-zonely-drawer-close="#drawer_roadmaps_add_close"
        data-zonely-drawer-overlay="true"
        data-zonely-drawer-width="{default:'350px', 'md': '800px'}"
        >
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">
                            [% text:admin_main_roadmaps_add %]
                        </a>
                    </div>
                </div>

                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_roadmaps_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>

            <div class="card-body hover-scroll-overlay-y">
                <div class="mb-3">
                    <label for="bolum_title" class="form-label">[% text:title %]</label>
                    <input type="text" name="title" class="form-control" id="bolum_title" required />
                </div>

                <div class="mb-3">
                    <label for="bolum_desc" class="form-label">
                        [% text:description %] [% text:optional_linked %]
                    </label>
                    <textarea name="description" class="form-control" id="bolum_desc"></textarea>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">
                    [% text:close %]
                </button>

                [% server:prepare_csrf %]

                <button type="submit" class="btn btn-light-primary">
                    [% text:admin_main_appeals_message %]
                </button>
            </div>
        </div>
    </div>
</form>

<div id="update-container"></div>


[% script "Scripts/Pages/main.roadmaps.php" bundle="runtime" %]

[% script "Scripts/Pages/main.roadmaps.php" bundle="form_submit" %]
