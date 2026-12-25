[% server:run_admin_main_news %]
[% server:if_get_target_broadcasts_get_route_home %]

    [% server:if_get_action_get_all_get_route_home %]
        [% server:if_broadcast_panel %]
        <div class="card shadow-sm" data-ze-group-catalog="[% server:value_group_catalog %]" data-ze-group-reorder-url="[% server:value_group_reorder_url %]" data-ze-group-catalog-url="[% endpoint:broadcast_categories %]">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_announcement_records %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <a href="/admin/broadcasts/create"  class="btn btn-light-info" id="drawer_broadcasts_add_button">[% text:announcement_secondary %] [% text:add %]</a>
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sonhaberler_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="sonhaberler">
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
                            <th>[% text:title %]</th>
                            <th>[% text:reviews %]</th>
                            <th>[% text:views %]</th>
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
                    <div class="modal-body">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-12 card me-n2 mb-5">
                                <div class="card-body">
                                    <p class="fw-bolder fs-3">[% text:deletion_confirmation %]</p>
                                    <p class="mt-3 fs-5">[% text:selected_delete_want_sure_question_alternate %]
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
                    <div class="modal-body">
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
        [% server:end_broadcast_panel %]
        [% server:if_broadcast_create %]
        <form id="broadcastsForm" class="ze-content-form" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_broadcasts_add" class="ze-broadcast-editor">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <h2 class="fs-4 fw-bolder text-gray-900 m-0">[% text:announcement_add %]</h2>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_broadcasts_add_close" aria-label="[% text:close %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body ze-content-form-grid">
                        <div class="form-group row mb-6 ze-field-title">
                            <label class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="title" placeholder="[% text:announcement_title_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6 ze-field-editor">
                            <label for="textareaContent" class="col-sm-2 col-form-label">[% text:content %]:</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" data-toggle="textEditor" name="content" placeholder="[% text:announcement_content_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6 ze-field-tags">
                            <label class="col-sm-3 col-form-label">[% text:tags %]:</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" style="border: 0px solid;" data-toggle="tagsinput" id="tagsinput3" name="tags" placeholder="[% text:schedules_update_enter %]">
                            </div>
                        </div>

                        [% server:prepare_broadcasts_categories %]
                        <div class="form-group row mb-6 ze-field-meta">
                            <label for="selectBroadcastCategory" class="col-sm-3 col-form-label">[% text:category %]:</label>
                            <div class="col-sm-9">
                                <select id="selectBroadcastCategory"
                                    class="form-control"
                                    name="category_id"
                                    data-toggle="select"
                                    data-minimum-results-for-search="-1">
                                    <option value="">[% text:schedules_update_message_tertiary %]</option>

                                    [% server:loop_foreach_broadcasts_categories_as_cat %]
                                        <option value="
                                            [% server:value_cat %]
                                            "
                                            [% server:value_cat_primary %]
                                            >
                                            [% server:value_cat_secondary %]
                                        </option>

                                    [% server:end_loop_admin_main_news %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6 ze-field-meta">
                            <label class="col-sm-3 col-form-label">[% text:reviews %]:</label>
                            <div class="col-sm-9">
                                <select class="form-control" name="commentscheck" data-toggle="select" data-minimum-results-for-search="-1">
                                    <option value="1" selected="selected">[% text:open_alternate %]</option>
                                </select>
                            </div>
                        </div>

                        [% script "Scripts/Pages/main.news.php" bundle="runtime" %]

                        <div class="form-group row mb-6 ze-field-schedule">
                            <label class="col-sm-2 col-form-label">[% text:admin_main_news_message %]:</label>
                            <div class="col-sm-10">
                                <div class="form-group row mb-6">
                                    <div class="col-sm-12">
                                        <div class="input-group mb-5">
                                            <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" name="date_timeout" id="zonely_datepicker_25" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6 ze-field-media">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:image %]:</label>
                            <div class="col-sm-10">
                                <div class="image-input image-input-outline" style="width:100%;background-image:none;" data-zonely-image-input="true">
                                    <div class="image-input-wrapper d-flex align-items-center" style="width: 100%;background: none;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" value="/Files/Assets/media/svg/avatars/blank.svg" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                    </div>
                </div>
            </div>
        </form>
        [% server:end_broadcast_panel %]
        [% server:if_broadcast_edit %]
        <form id="broadcastsEditForm" class="ze-content-form" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_broadcasts_edit" class="ze-broadcast-editor">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <h2 class="fs-4 fw-bolder text-gray-900 m-0">[% text:admin_main_news_edit %]</h2>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_broadcasts_edit_close" aria-label="[% text:close %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group row mb-6">
                            <label for="inputTitle" class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTitle" class="form-control" name="title" placeholder="[% text:announcement_title_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="textareaContent" class="col-sm-2 col-form-label">[% text:content %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContent" class="form-control" data-toggle="textEditor" name="content" placeholder="[% text:announcement_content_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputTags" class="col-sm-2 col-form-label">[% text:tags %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTags" class="form-control" name="tags" data-toggle="tagsinput" placeholder="[% text:schedules_update_enter %]">
                            </div>
                        </div>

                        [% server:prepare_broadcasts_categories_primary %]
                        <div class="form-group row mb-6">
                            <label for="selectBroadcastCategoryEdit" class="col-sm-3 col-form-label">[% text:category %]:</label>
                            <div class="col-sm-9">
                                <select id="selectBroadcastCategoryEdit"
                                    class="form-control"
                                    name="category_id"
                                    data-toggle="select"
                                    data-minimum-results-for-search="-1">
                                    <option value="">[% text:schedules_update_message_tertiary %]</option>

                                    [% server:loop_foreach_broadcasts_categories_as_cat_primary %]
                                        <option value="
                                            [% server:value_cat_alternate %]
                                            "
                                            [% server:value_cat_additional %]
                                            >
                                            [% server:value_cat_extended %]
                                        </option>

                                    [% server:end_loop_admin_main_news_primary %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="selectcommentscheck" class="col-sm-2 col-form-label">[% text:reviews %]:</label>
                            <div class="col-sm-10">
                                <select id="selectcommentscheck" class="form-control" name="commentscheck">
                                    <option value="0">[% text:offline %]</option>
                                    <option value="1">[% text:open_alternate %]</option>
                                </select>
                            </div>
                        </div>

                        [% script "Scripts/Pages/main.news.php" bundle="runtime_primary" %]

                        <div class="form-group row mb-6">
                            <label for="broadcastEditDate" class="col-sm-2 col-form-label">[% text:admin_main_news_message %]:</label>
                            <div class="col-sm-10">
                                <div class="form-group row mb-6">
                                    <div class="col-sm-12">
                                        <div class="input-group mb-5">
                                            <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" name="date_timeout" id="broadcastEditDate" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:image %]:</label>
                            <div class="col-sm-10">
                                <div class="image-input image-input-outline broadcasts-image" style="width:100%; background-image: none;" data-zonely-image-input="true">
                                    <div class="image-input-wrapper d-flex align-items-center broadcasts-image" style="width: 100%;background: none;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" value="" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="inputID" name="id">
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf_primary %]
                        <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
                    </div>
                </div>
            </div>
        </form>
        [% server:end_broadcast_panel %]
        [% server:if_broadcast_copy %]
        <form id="broadcastsCopyForm" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_broadcasts_copy" class="ze-broadcast-editor">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <h2 class="fs-4 fw-bolder text-gray-900 m-0">[% text:admin_main_news_copy %]</h2>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_broadcasts_copy_close" aria-label="[% text:close %]">
                                <span class="svg-icon svg-icon-2">

                                    [% icon "close" %]
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group row mb-6">
                            <label for="inputTitle2" class="col-sm-2 col-form-label">[% text:title %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTitle2" class="form-control" name="title" placeholder="[% text:announcement_title_enter %]">
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="textareaContent2" class="col-sm-2 col-form-label">[% text:content %]:</label>
                            <div class="col-sm-10">
                                <textarea id="textareaContent2" class="form-control" data-toggle="textEditor" name="content" placeholder="[% text:announcement_content_enter %]"></textarea>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="inputTags2" class="col-sm-2 col-form-label">[% text:tags %]:</label>
                            <div class="col-sm-10">
                                <input type="text" id="inputTags2" class="form-control" name="tags" data-toggle="tagsinput" placeholder="[% text:schedules_update_enter %]">
                            </div>
                        </div>

                        [% server:prepare_broadcasts_categories_secondary %]
                        <div class="form-group row mb-6">
                            <label for="selectBroadcastCategoryCopy" class="col-sm-3 col-form-label">[% text:category %]:</label>
                            <div class="col-sm-9">
                                <select id="selectBroadcastCategoryCopy"
                                    class="form-control"
                                    name="category_id"
                                    data-toggle="select"
                                    data-minimum-results-for-search="-1">
                                    <option value="">[% text:schedules_update_message_tertiary %]</option>

                                    [% server:loop_foreach_broadcasts_categories_as_cat_secondary %]
                                        <option value="
                                            [% server:value_cat_fallback %]
                                            "
                                            [% server:value_cat_final %]
                                            >
                                            [% server:value_cat_detail %]
                                        </option>

                                    [% server:end_loop_admin_main_news_secondary %]
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="selectcommentscheck" class="col-sm-2 col-form-label">[% text:reviews %]:</label>
                            <div class="col-sm-10">
                                <select id="selectcommentscheck2" class="form-control" name="commentscheck">
                                    <option value="0">[% text:offline %]</option>
                                    <option value="1">[% text:open_alternate %]</option>
                                </select>
                            </div>
                        </div>

                        [% script "Scripts/Pages/main.news.php" bundle="runtime_secondary" %]

                        <div class="form-group row mb-6">
                            <label for="broadcastCopyDate" class="col-sm-2 col-form-label">[% text:admin_main_news_message %]:</label>
                            <div class="col-sm-10">
                                <div class="form-group row mb-6">
                                    <div class="col-sm-12">
                                        <div class="input-group mb-5">
                                            <input class="form-control form-control-solid" placeholder="[% text:click_placeholder %]!" name="date_timeout" id="broadcastCopyDate" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-6">
                            <label for="fileImage" class="col-sm-2 col-form-label">[% text:image %]:</label>
                            <div class="col-sm-10">
                                <div class="image-input image-input-outline broadcasts-image" style="width:100%; background-image: none;" data-zonely-image-input="true">
                                    <div class="image-input-wrapper d-flex align-items-center broadcasts-image" style="width: 100%;background: none;"></div>
                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                        <i class="fa fa-edit"></i>
                                        <input type="file" name="image" value="" accept="image/*" />
                                        <input type="hidden" name="avatar_remove" />
                                    </label>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                        <i class="fa fa-trash"></i>
                                    </span>
                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="inputID2" name="id">
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf_secondary %]
                        <button type="submit" class="btn btn-light-primary">[% text:copy %]</button>
                    </div>
                </div>
            </div>
        </form>
        [% server:end_broadcast_panel %]

    [% server:else_admin_main_news %]

        [% server:run_admin_main_news_primary %]

    [% server:end_if_admin_main_news %]
[% server:elseif_elseif_get_target_comment %]

    [% server:if_get_action_get_all %]
        <div class="card shadow-sm">
            <div class="card-header align-items-center">
                <h3 class="card-title">[% text:latest_comment_records %]</h3>
                <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                    <div class="d-flex align-items-center position-relative my-1 gap-3">
                        <button id="deleteSelectedBtn" class="btn btn-light-danger d-none">
                            [% text:selected_delete %] <span id="selectedCount"></span>
                        </button>
                        <button id="saveChangesBtn" class="btn btn-light-primary d-none">[% text:changes_save %]</button>
                        <div>
                            <span class="svg-icon svg-icon-1 position-absolute ms-4 my-3">

                                [% icon "drawer_supportcenter_categories_icon" %]
                            </span>
                            <input type="text" id="sonyorumlar_arama" class="form-control form-control-solid ps-14" placeholder="[% text:search %]" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body py-2">
                <table class="table table-row-bordered" id="sonyorumlar">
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
                            <th>[% text:comment_content %]</th>
                            <th>[% text:admin_main_news_message_alternate %]</th>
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
                    <div class="modal-body">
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
                    <div class="modal-body">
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

        [% script "Scripts/Pages/main.news.php" bundle="data_table" %]

        <div id="update-container"></div>
        <div id="copy-container"></div>

    [% server:end_if_admin_main_news_primary %]
[% server:else_admin_main_news_primary %]

    [% server:run_admin_main_news_secondary %]
[% server:end_if_admin_main_news_secondary %]

[% script "Scripts/Pages/main.news.php" bundle="data_table_primary" %]

