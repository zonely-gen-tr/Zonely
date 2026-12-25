[% server:if_get_id %]

    [% server:prepare_permia %]

    [% script "Scripts/Perms/roles_update.php" bundle="drawer_runtime" %]

    <form id="permsCopyForm" class="ze-role-form" action="" method="post" enctype="multipart/form-data">
        <div id="drawer_perms_update" class="bg-white drawer drawer-end ze-role-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_perms_update_button" data-zonely-drawer-close="#drawer_perms_update_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '960px'}">
            <div class="card rounded-0 w-100" id="script_product_
                [% server:request_id %]
                ">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:roles_copy_edit %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_perms_update_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <i data-feather="x" class="w-18px h-18px"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="border rounded p-4 mb-3 card col-12">

                        <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-permissions2" role="tablist">
                            <li class="nav-item">
                                <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" href="#genel-permissions2" role="tab">[% text:view_alternate %]</button>
                            </li>
                            <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                href="#izinler-permissions2" role="tab">[% text:roles_copy_message %]</button></li>
                            <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                href="#fiyat-permissions2" role="tab">[% text:duration %]</button></li>
                            <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                href="#game-permissions2" role="tab">[% text:game %] [% text:roles_copy_message_alternate %]</button></li>
                            <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                href="#discord-permissions2" role="tab">[% _("Discord") %]</button></li>
                            <li class="nav-item">
                                <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" href="#html-permissions2" role="tab">[% _("HTML") %]</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="genel-permissions2" role="tabpanel">

                                <div class="role-ui" id="roleUIRoot">
                                    <div class="px-1 mt-3">

                                        <div class="live-bar mb-4">
                                            <div class="live-left">
                                                <img src="
                                                    [% server:value_get_account %]
                                                    " class="rounded-circle img-fluid border border-2 border-white" style="max-height:50px;">
                                                <span id="pfxPreview" class="badge-edit" contenteditable="true" data-placeholder="[% text:role_name_enter %]"></span>
                                                <span id="liveName" class="name-chip">
                                                    [% server:value_get_account_primary %]
                                                </span>
                                                <span id="liveBadgeSlot"></span>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-6">
                                            <div class="row align-items-center">
                                                <div class="col-12 col-md-12">
                                                    <label class="form-label text-muted small">[% text:roles_copy_message_secondary %]</label>
                                                    <div class="d-flex gap-3 align-items-start rowSolid">
                                                        <button id="pfxDefault" type="button" class="box-lg bg-secondary-subtle position-relative">
                                                            <span class="sel"><i data-feather="check"></i></span>
                                                        </button>
                                                        <div class="position-relative d-inline-block">
                                                            <button id="pfxColorBtn" type="button" class="box-lg dark position-relative">
                                                                <i class="icon" data-feather="droplet"></i>
                                                            </button>
                                                            <input id="pfxColor" type="text" class="coloris instance3 picker-anchor picker-left" value="#7c3aed">
                                                        </div>
                                                        <div id="pfxGrid" class="d-grid gap-2" style="grid-template-rows:repeat(2,28px);grid-auto-flow:column;grid-auto-columns:34px;"></div>
                                                    </div>
                                                </div>

                                                <div class="col-12 d-none">
                                                    <label class="form-label text-muted small">[% text:extra %]</label>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div id="pfxBadge" class="badge-edit" contenteditable="true" data-placeholder="[% text:here_enter_alternate %]"></div>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-12 d-flex justify-content-start align-items-center mt-3">
                                                    <div class="d-flex kt-style-switch">
                                                        <input class="btn-check" type="radio" name="pfxStyle" id="pfxSolid" value="solid" checked>
                                                        <label class="btn btn-light btn-active-info btn-color-muted text-black" for="pfxSolid">[% text:roles_copy_message_tertiary %]</label>

                                                        <input class="btn-check" type="radio" name="pfxStyle" id="pfxSoft" value="soft">
                                                        <label class="btn btn-light btn-active-info btn-color-muted text-black" for="pfxSoft">[% text:roles_copy_message_additional %]</label>

                                                        <input class="btn-check" type="radio" name="pfxStyle" id="pfxOutline" value="outline">
                                                        <label class="btn btn-light btn-active-info btn-color-muted text-black" for="pfxOutline">[% text:roles_copy_message_extended %]</label>

                                                        <input class="btn-check" type="radio" name="pfxStyle" id="pfxGradient" value="gradient">
                                                        <label class="btn btn-light btn-active-info btn-color-muted text-black" for="pfxGradient">[% text:roles_copy_message_variant %]</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <input type="hidden" id="prefix_opts" name="prefix_opts" value='{"text":"","style":"solid","color":"#7c3aed"}'>
                                        </div>

                                        <div class="mt-6 mb-6 col-12">
                                            <div class="fw-bold mb-3">[% text:user_name %] [% text:roles_copy_message_other %]</div>

                                            <div class="mb-3">
                                                <div class="d-flex kt-style-switch">
                                                    <input type="radio" class="btn-check" name="roleStyleRadio" id="ktSolid" value="solid" checked>
                                                    <label class="btn btn-light btn-active-info btn-color-muted text-black" for="ktSolid">[% text:roles_copy_message_tertiary %]</label>

                                                    <input type="radio" class="btn-check" name="roleStyleRadio" id="ktGradient" value="gradient">
                                                    <label class="btn btn-light btn-active-info btn-color-muted text-black" for="ktGradient">[% text:roles_copy_message_variant %]</label>

                                                    <input type="radio" class="btn-check" name="roleStyleRadio" id="ktHolo" value="holo">
                                                    <label class="btn btn-light btn-active-info btn-color-muted text-black" for="ktHolo">[% text:roles_copy_message_fallback %]</label>
                                                </div>
                                            </div>

                                            <div id="rowSolid">
                                                <div class="d-flex align-items-center gap-2 mb-2 row-no-username d-none">
                                                    <span id="prevSolidName" class="name-chip" style="color:#94a3b8">
                                                        [% server:value_get_account_secondary %]
                                                    </span>
                                                </div>
                                                <div class="d-flex gap-3 align-items-start">
                                                    <div class="d-flex gap-3 position-relative">
                                                        <button id="solidDefault" type="button" class="box-lg bg-secondary-subtle position-relative">
                                                            <span class="sel"><i data-feather="check"></i></span>
                                                        </button>
                                                        <div class="position-relative d-inline-block">
                                                            <button id="solidCustomBtn" type="button" class="box-lg dark position-relative">
                                                                <i class="icon" data-feather="droplet"></i>
                                                            </button>
                                                            <input id="solidPicker" type="text" class="coloris instance3 picker-anchor picker-left">
                                                        </div>
                                                    </div>
                                                    <div id="solidGrid" class="d-grid gap-2" style="grid-template-rows:repeat(2,28px);grid-auto-flow:column;grid-auto-columns:34px;"></div>
                                                </div>
                                            </div>

                                            <div id="rowGradient" class="hidden">
                                                <div class="d-flex align-items-center gap-2 mb-2 row-no-username d-none">
                                                    <span class="avatar"></span><span id="prevGradName" class="name-chip name-grad name-glow flow">
                                                        [% server:value_get_account_alternate %]
                                                    </span>
                                                </div>
                                                <div class="row g-3 align-items-center">
                                                    <div class="col-12 col-md-5 col-lg-4">
                                                        <div class="grad-box">
                                                            <div id="gradBG" class="grad-bg flow"></div>
                                                            <button id="btnG1" type="button" class="pipette p1"><i data-feather="droplet"></i></button>
                                                            <button id="btnG2" type="button" class="pipette p2"><i data-feather="droplet"></i></button>
                                                            <input id="g1" type="text" class="coloris instance3 picker-anchor picker-left" value="#06b6d4">
                                                            <input id="g2" type="text" class="coloris instance3 picker-anchor picker-right" value="#67e8f9">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md">
                                                        <div id="gradGrid" class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 g-3"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="rowHolo" class="hidden">
                                                <div class="d-flex align-items-center gap-2 mb-2 row-no-username d-none">
                                                    <span class="avatar"></span><span id="prevHoloName" class="name-chip name-grad name-glow flow">
                                                        [% server:value_get_account_additional %]
                                                    </span>
                                                </div>
                                                <div class="row g-3 align-items-center">
                                                    <div class="col-12 col-md-5 col-lg-4">
                                                        <div class="grad-box">
                                                            <div id="holoBG" class="grad-bg flow"></div>
                                                            <button id="btnH1" type="button" class="pipette p1"><i data-feather="droplet"></i></button>
                                                            <button id="btnH2" type="button" class="pipette p3"><i data-feather="droplet"></i></button>
                                                            <button id="btnH3" type="button" class="pipette p2"><i data-feather="droplet"></i></button>
                                                            <input id="h1" type="text" class="coloris instance3 picker-anchor picker-left" value="#ff00ea">
                                                            <input id="h2" type="text" class="coloris instance3 picker-anchor picker-center" value="#00dbde">
                                                            <input id="h3" type="text" class="coloris instance3 picker-anchor picker-right" value="#fc00ff">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="flowSpeedRow" class="hidden mt-3">
                                                <label class="form-label text-muted small">[% text:roles_copy_roles_copy_message %]</label>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div id="flowSlider" class="flex-grow-1"></div>
                                                    <span id="flowValue" class="badge bg-secondary-subtle text-dark-emphasis">[% _("2.00s") %]</span>
                                                </div>
                                                <input type="hidden" id="flow_opts" name="flow_opts" value='{"seconds":2,"percentPerSec":100,"easing":"linear"}'>
                                            </div>

                                            <input type="hidden" id="role_style" name="role_style" value="solid">
                                            <input type="hidden" id="role_value" name="role_value" value="default">
                                        </div>

                                        <div class="form-group row mb-6">
                                            <label class="form-label text-muted small">[% text:roles_copy_roles_copy_roles_copy_message %]</label>
                                            <div class="col-sm-10">
                                                <div class="fv-row">
                                                    <input type="hidden" name="resimler" id="dosyaListesiHidden">
                                                    <input type="hidden" id="badge_opts" name="badge_opts" value='{"url":"","name":""}'>

                                                    <div class="badge-row">
                                                        <div class="badge-card" id="badgeCard" style="zoom:90%;">
                                                            <div class="preview" id="badgeCardPreview">
                                                                <span class="empty-hint">[% text:select_secondary %]</span>
                                                                <input type="file" id="badgeFile" accept="image/*" class="file-layer" aria-label="[% text:select_secondary %]" />
                                                            </div>

                                                            <button type="button" class="btn-fab btn-add"
                                                                id="btnBadgeAdd" data-bs-toggle="tooltip" data-bs-placement="left" title="[% text:add_extended %]">
                                                                <i data-feather="upload"></i>
                                                            </button>
                                                            <button type="button" class="btn-fab btn-remove"
                                                                id="btnBadgeRemove" data-bs-toggle="tooltip" data-bs-placement="left" title="[% text:remove_title %]">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                            <div class="progress-wrap" id="uploadProgress">
                                                                <div class="progress-bar" id="uploadBar"></div>
                                                            </div>
                                                        </div>
                                                        <div class="progress-text text-white-50" id="uploadText" style="display:none" role="status">0%</div>

                                                        <div class="badge-side">
                                                            <label class="form-label text-muted small">[% text:message_alternate %]</label>
                                                            <div class="input-group input-group">
                                                                <input id="badgeName" type="text" class="form-control" placeholder="[% text:roles_copy_roles_copy_roles_copy_roles_copy_message %]">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    [% server:prepare_current_weight %]
                                    <div class="px-4">

                                        [% server:prepare_current_frame %]

                                        [% style "Styles/Perms/roles_update.php" %]

                                        <div class="form-group row mb-6">
                                            <label class="form-label text-muted small">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</label>
                                            <div class="col-sm-12">

                                                <div class="af-picker" data-af-root>
                                                    <button type="button" class="af-trigger form-control" data-af-trigger>
                                                        <img data-af-thumb src="
                                                            [% server:value_current_frame %]
                                                            " alt=""
                                                            style="
                                                            [% server:value_current_frame_primary %]
                                                            ">
                                                        <span class="af-label" data-af-text>
                                                            [% server:value_current_label %]
                                                        </span>
                                                    </button>

                                                    <div class="af-panel" data-af-panel>
                                                        <div class="af-none" data-url=""><span>[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</span></div>
                                                        <div class="af-grid">

                                                            [% server:loop_foreach_files_as_abs_base_basename_abs_url_avatar_base_base %]
                                                            <div class="af-item
                                                                [% server:value_current_frame_secondary %]
                                                                " data-url="
                                                                [% server:value_url %]
                                                                ">
                                                                <img src="
                                                                    [% server:value_url_primary %]
                                                                    " alt="">
                                                                <div class="af-name">
                                                                    [% server:value_name_map %]
                                                                </div>
                                                            </div>

                                                        [% server:end_loop_roles_update %]
                                                    </div>
                                                </div>

                                                <input type="hidden" name="avatar_frame" value="
                                                    [% server:value_current_frame_alternate %]
                                                    " data-af-input>

                                                <select class="form-control" style="display:none" aria-hidden="true" data-af-select>
                                                    <option value="">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</option>

                                                    [% server:loop_foreach_files_as_abs_base_basename_abs_url_avatar_base_base_primary %]
                                                    <option value="
                                                        [% server:value_url_secondary %]
                                                        "
                                                        [% server:value_current_frame_additional %]
                                                        >
                                                        [% server:value_name_map_primary %]
                                                    </option>

                                                [% server:end_loop_roles_update_primary %]
                                            </select>
                                        </div>

                                    </div>
                                </div>

                                [% script "Scripts/Perms/roles_update.php" bundle="drawer_runtime_primary" %]

                                <div class="col-md-12 mb-6">
                                    <label for="weightInput" class="form-label text-black">[% text:position %]</label>
                                    <input type="number"
                                        id="weightInput"
                                        class="form-control"
                                        name="weight"
                                        min="0"
                                        step="1"
                                        value="
                                        [% server:value_current_weight %]
                                        ">
                                </div>

                                [% server:prepare_is_reapply %]
                                <div class="card-body py-1 mt-5 px-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <label class="form-check-label m-0 fw-bolder text-muted" for="reapplySwitch">
                                            [% text:remaining_show %]
                                        </label>
                                        <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                            <input type="hidden" name="reapply" value="0">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                id="reapplySwitch"
                                                name="reapply"
                                                value="1"
                                                [% server:value_is_reapply %]
                                                >
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <label class="form-check-label m-0 fw-bolder text-muted" for="defaultSwitch">
                                            [% text:for_role %]
                                        </label>
                                        <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                            <input class="form-check-input" type="checkbox" id="defaultSwitch" name="default_role"
                                                [% server:value_is_default %]
                                                >
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <label class="form-check-label m-0 fw-bolder text-muted" for="bannedSwitch">
                                            [% text:a %]
                                        </label>
                                        <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                            <input class="form-check-input" type="checkbox" id="bannedSwitch" name="banned_role"
                                                [% server:value_is_banned %]
                                                >
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3">
                                        <label class="form-check-label m-0 fw-bolder text-muted" for="mutedSwitch">
                                            [% text:a_alternate %]
                                        </label>
                                        <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                            <input class="form-check-input" type="checkbox" id="mutedSwitch" name="muted_role"
                                                [% server:value_is_muted %]
                                                >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    [% server:prepare_grp %]

                    <div class="tab-pane fade" id="game-permissions2" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="prefixStyle
                                    [% server:request_id_primary %]
                                    " class="form-label text-black">[% text:roles_copy_message_secondary %]</label>
                                <input type="text" class="form-control" id="prefixStyle
                                    [% server:request_id_secondary %]
                                    " name="prefix_game" placeholder="[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="nameStyle
                                    [% server:request_id_alternate %]
                                    " class="form-label text-black">[% text:user_name %] [% text:roles_copy_message_other %]</label>
                                <input type="text" class="form-control" id="nameStyle
                                    [% server:request_id_additional %]
                                    " name="suffix_game" placeholder="[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]">
                            </div>

                            <div class="col-12">
                                <label id="previewLabel
                                    [% server:request_id_extended %]
                                    " class="form-label text-muted small mb-2 d-none">[% text:preview %]</label>
                                <div id="mcPreview
                                    [% server:request_id_fallback %]
                                    Wrap" class="mc-preview-wrap d-none">
                                    <div id="mcPreview
                                        [% server:request_id_final %]
                                        " class="mc-preview">
                                        <span class="mc-muted">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-3">
                                <label class="form-label text-muted small">[% text:permission %] [% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</label>
                                <button id="btnAddRow
                                    [% server:request_id_detail %]
                                    " type="button" class="btn btn-light-info btn-sm">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %] [% text:add %]</button>
                            </div>

                            <div id="permRows
                                [% server:request_id_summary %]
                                " class="list-group list-group-flush d-flex justify-content-center px-1">
                                <template id="rowTemplate
                                    [% server:request_id_current %]
                                    " class="d-flex justify-content-center">
                                    <div class="card perm-card">
                                        <div class="py-2 px-1 d-flex align-items-center perm-row">
                                            <button type="button" class="btn btn-light-info drag-btn drag-handle" title="[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]"
                                                style="background-color: var(--variant-bg) !important; backdrop-filter: blur(5px) !important;">
                                                <i data-feather="menu"></i>
                                            </button>
                                            <input type="text" class="form-control form-control-sm" placeholder="[% _("group.kurucu") %]" name="permission">
                                            <select class="form-select form-select-sm w-auto flex-grow-1" name="scope">
                                                <option value="" selected>[% _("global") %]</option>
                                            </select>
                                            <button type="button" class="btn btn-sm btn-icon btn-light-danger btn-delete" title="[% text:delete %]" aria-label="[% text:delete %]"><i data-feather="trash-2"></i></button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            [% script "Scripts/Perms/roles_update.php" bundle="runtime" %]

                        </div>
                    </div>

                    <div class="tab-pane fade" id="izinler-permissions2" role="tabpanel">

                        <div class="form-group row mb-6 ze-permissions-field">
                            <div class="col-12 mb-3 ze-permission-search-wrap">
                                <input type="search" class="form-control" data-zonely-permission-search placeholder="[% text:search %]">
                            </div>
                            <div class="row gy-2 ze-permission-grid">
                                <div class="col-12 mb-2">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="selectAllPerms2">
                                        <label class="form-check-label fw-bolder" for="selectAllPerms2">
                                            [% text:admin_alternate %]
                                        </label>
                                    </div>
                                </div>

                                [% server:prepare_current_perms %]
                                <div class="col-sm-6">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                                        <input
                                            class="form-check-input perm-checkbox2"
                                            type="checkbox"
                                            name="perms[]"
                                            id="perm_
                                            [% server:value_value %]
                                            "
                                            value="
                                            [% server:value_value_primary %]
                                            "
                                            [% server:value_is_checked %]
                                            >
                                        <label class="form-check-label fw-bold" for="perm_
                                            [% server:value_value_secondary %]
                                            ">
                                            [% server:value_label %]
                                            [% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]
                                        </label>
                                    </div>
                                </div>

                            [% server:end_loop_roles_update_secondary %]
                        </div>

                    </div>
                </div>
                <div class="tab-pane fade" id="fiyat-permissions2" role="tabpanel">
                    <div class="form-group row mb-6">
                        <label for="selectDurationStatus2" class="col-sm-2 col-form-label">[% text:duration %]:</label>
                        <div class="col-sm-10">
                            <select id="selectDurationStatus2" class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-duration-toggle="true">
                                <option value="0"
                                    [% server:value_get_perm_check %]
                                    >[% text:permanent %]</option>
                                <option value="1"
                                    [% server:value_get_perm_check_primary %]
                                    >[% text:limited %]</option>
                            </select>
                        </div>
                    </div>
                    <div id="durationBlock2" class="form-group row mb-6"
                        [% server:value_get_perm_check_secondary %]
                        >
                        <div class="col-sm-10 offset-sm-2">
                            <div class="input-group input-group-merge">
                                <input type="text" id="inputDuration" class="form-control" name="duration" value="
                                    [% server:value_get_perm_check_alternate %]
                                    " placeholder="[% text:example_ten_minutes %]">
                                <div class="input-group-text">
                                    <i data-feather="clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="discord-permissions2" role="tabpanel">
                    <div class="row g-4">
                        <input type="hidden" id="discordGuildIdUpdate" name="discord_guild_id" value="
                            [% server:value_selected_discord_guild_id %]
                            ">
                        <div class="col-12">
                            <label class="form-label text-black">[% text:discord_secondary %]</label>
                            <select id="discordRoleSelectUpdate" name="discord_role_id" class="form-select">
                                <option value="">[% text:select %]</option>

                                [% server:loop_foreach_discord_role_options_as_role_row %]

                                    [% server:prepare_rgid %]
                                    <option value="
                                        [% server:value_rid %]
                                        " data-guild-id="
                                        [% server:value_rgid %]
                                        " data-role-color="
                                        [% server:value_rcolor %]
                                        "
                                        [% server:value_selected_discord_role_id %]
                                        >
                                        [% server:value_rname %]
                                    </option>

                                [% server:end_loop_roles_update_alternate %]
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="discordSyncNicknameUpdate" name="discord_sync_nickname" value="1"
                                    [% server:value_selected_discord_sync_nickname %]
                                    >
                                <label class="form-check-label" for="discordSyncNicknameUpdate">[% text:user_name_discord_name_as %]</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" id="discordOnlyLinkedUpdate" name="discord_only_linked" value="1"
                                    [% server:value_selected_discord_only_linked %]
                                    >
                                <label class="form-check-label" for="discordOnlyLinkedUpdate">[% text:discord_account %]</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="html-permissions2" role="tabpanel">
                    <div class="card-body px-1 py-3">
                        <div class="col-12 col-lg-12">
                            <div class="live-bar mb-4">
                                <div class="live-left">
                                    <img src="
                                        [% server:value_get_account_extended %]
                                        " class="rounded-circle img-fluid border border-2 border-white" style="max-height:50px;">
                                    <div id="htmlLivePreview"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-12">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <label class="form-label text-muted small">[% text:html_code %]</label>
                                <button id="btnResetFromHtml" type="button" class="btn btn-light-info btn-sm">[% text:upload_secondary %]</button>
                            </div>
                            <textarea id="htmlCode" name="html_perm" class="form-control" rows="14" spellcheck="false" style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono','Courier New', monospace;">
                                [% server:value_get_perm_check_additional %]
                            </textarea>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <input type="hidden" value="
        [% server:request_id_next %]
        " name="id">
    <div class="card-footer d-flex justify-content-between">
        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

        [% server:prepare_csrf %]
        <button type="submit" class="btn btn-light-primary">[% text:update_alternate %]</button>
    </div>
</div>
</div>
</form>

[% script "Scripts/Perms/roles_update.php" bundle="runtime_primary" %]

[% script "Scripts/Perms/roles_update.php" bundle="search" %]

[% server:end_if_roles_update %]
