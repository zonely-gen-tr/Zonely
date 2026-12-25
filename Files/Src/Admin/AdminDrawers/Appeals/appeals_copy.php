[% server:if_get_id %]

    [% server:prepare_appeals %]
    <form id="appealsCopyForm" action="" method="post" enctype="multipart/form-data" data-ze-ajax-url="[% server:ajax_copy_url %]">
        <div id="drawer_appeals_copy" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_appeals_copy_button" data-zonely-drawer-close="#drawer_appeals_copy_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100" id="script_area_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:copy_alternate %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_appeals_copy_close" aria-label="[% text:close %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="mb-5">
                        <label for="appealsCopyTitle" class="form-label">[% text:title %]</label>
                        <input type="text" id="appealsCopyTitle" class="form-control" name="title" placeholder="[% text:title_enter_additional %]" value="
                            [% server:value_get_appeals %]
                            ">
                    </div>
                    <div class="mb-5">
                        <label for="appealsCopyDescription" class="form-label">[% text:description %]</label>
                        <textarea id="appealsCopyDescription" class="form-control" data-toggle="textEditor" name="description" placeholder="[% text:appeal_enter %]">
                            [% server:value_get_appeals_primary %]
                        </textarea>
                    </div>
                    <div class="form-check form-switch form-check-custom form-check-solid mb-7">
                        <input class="form-check-input" type="checkbox" id="appealsCopyReapply" name="reapply"
                            [% server:value_get_appeals_secondary %]
                            >
                        <label class="form-check-label" for="appealsCopyReapply">[% text:appeals_copy_message_extended %]</label>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">[% text:questions %]</h5>
                        <button type="button" class="btn btn-light-info" onclick="addQuestion3()">[% text:add_alternate %]</button>
                    </div>
                    <div id="questionList3" class="sortable-list" style="gap: 20px;"></div>
                    <input type="hidden" value="
                        [% server:request_id_primary %]
                        " name="id">
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf %]
                    <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Appeals/appeals_copy.php" bundle="drawer_runtime" %]

    [% script "Scripts/Appeals/appeals_copy.php" bundle="runtime" %]

    [% script "Scripts/Appeals/appeals_copy.php" bundle="runtime_primary" %]

    [% script "Scripts/Appeals/appeals_copy.php" bundle="data_table" %]

[% server:end_if_appeals_copy %]
