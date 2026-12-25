[% script "Scripts/Sourcetracker/sourcetracker_source_update.php" bundle="drawer_runtime" %]

<div id="drawer_sourcetracker_update"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'420px','md':'980px'}">

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <div class="d-flex justify-content-center flex-column me-3">
                    <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:question_update %]</a>
                </div>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_sourcetracker_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y" style="max-height: calc(100vh - 150px);">

            [% server:if_question %]
                <div class="alert alert-light-danger mb-0">[% text:question_not_found %]</div>

            [% server:else_sourcetracker_source_update %]
                <form id="sourceTrackerUpdateForm" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="
                        [% server:value_question %]
                        ">

                    <div data-st-question-form>
                        <ul class="nav nav-tabs mb-4" style="border-bottom:0 !important;">
                            <li class="nav-item">
                                <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#st-question-general-update">[% text:question %]</button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" data-bs-target="#st-question-options-update">[% text:options %]</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="st-question-general-update">
                                <div class="row g-6">
                                    <div class="col-md-6">
                                        <label class="form-label">[% text:question_title %]</label>
                                        <input type="text" class="form-control" name="name" value="
                                            [% server:value_question_primary %]
                                            ">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">[% text:selection_secondary %]</label>
                                        <select class="form-select" name="selection_mode">
                                            <option value="single"
                                                [% server:value_question_secondary %]
                                                >[% text:single_selection %]</option>
                                            <option value="multiple"
                                                [% server:value_question_alternate %]
                                                >[% text:selection_alternate %]</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">[% text:status %]</label>
                                        <select class="form-select" name="is_enabled">
                                            <option value="1"
                                                [% server:value_question_additional %]
                                                >[% text:active %]</option>
                                            <option value="0"
                                                [% server:value_question_extended %]
                                                >[% text:inactive %]</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">[% text:description_alternate %]</label>
                                        <textarea class="form-control" data-toggle="textEditor" name="description" rows="3">
                                            [% server:value_question_fallback %]
                                        </textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="st-question-options-update">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <div class="fw-bolder">[% text:options %]</div>
                                        <div class="text-muted fs-7">[% text:question_for_edit %]</div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-light-primary" data-st-option-add>[% text:add_variant %]</button>
                                </div>
                                <div class="d-flex flex-column gap-4" data-st-option-list></div>
                            </div>
                        </div>
                    </div>

                    [% server:value_csrf %]
                </form>

            [% server:end_if_sourcetracker_source_update %]
        </div>

        [% server:if_question_primary %]
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
                <button type="submit" form="sourceTrackerUpdateForm" class="btn btn-light-primary">[% text:update_alternate %]</button>
            </div>

        [% server:end_if_sourcetracker_source_update_primary %]
    </div>
</div>

[% server:if_question_secondary %]

    [% script "Scripts/Sourcetracker/sourcetracker_source_update.php" bundle="form_submit" %]

[% server:end_if_sourcetracker_source_update_secondary %]
