[% server:prepare_account %]
[% server:if_get_target_permissions %]

    [% server:if_get_action_get_all %]

        <div class="row ze-role-management">
            <div class="col">
                <section class="card ze-role-users-panel" aria-labelledby="ze-role-users-heading">
                    <header class="card-header ze-role-list-header">
                        <h2 class="card-title ze-role-panel-title" id="ze-role-users-heading">
                            <span class="ze-role-panel-icon"><i data-feather="users" aria-hidden="true"></i></span>
                            [% _("Rol Atamaları") %]
                        </h2>
                        <button type="button" class="btn btn-light-info ze-role-primary" id="drawer_perms_give_button">
                            <i data-feather="user-plus" aria-hidden="true"></i>[% text:role_additional %]
                        </button>
                    </header>

                    <div class="card-body ze-role-users-body">
                        <div class="ze-role-list-toolbar">
                            <div class="ze-role-list-search" data-zonely-search-native="true">
                                <i data-feather="search" aria-hidden="true"></i>
                                <input type="search" id="roleUsersSearch" class="form-control form-control-solid" aria-label="[% text:user_search %]" placeholder="[% text:user_search %]">
                            </div>
                            <div class="dropdown ze-role-bulk">
                                <button type="button" class="btn btn-light" data-bs-toggle="dropdown" aria-expanded="false">
                                    [% _("Toplu İşlemler") %]<i data-feather="chevron-down" aria-hidden="true"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button type="button" class="dropdown-item" id="drawer_perms_role_all_give_button"><i data-feather="users" aria-hidden="true"></i>[% text:role_fallback %]</button></li>
                                    <li><button type="button" class="dropdown-item ze-role-danger" id="drawer_perms_role_all_clear_button"><i data-feather="user-minus" aria-hidden="true"></i>[% text:admin_main_permissions_role %]</button></li>
                                </ul>
                            </div>
                        </div>
                        <div id="roleUsersWrap" class="row" aria-busy="true" data-empty-roles="[% _("Rol atanmamış") %]"></div>

                        <div class="ze-dt-bottom" id="roleUsersFooter">
                            <div class="ze-dt-bottom-meta">
                                <div class="ze-dt-length-wrap">
                                    <label for="roleUsersPageSizeBottom">
                                        <i data-feather="list" aria-hidden="true"></i>
                                        <span>[% text:demo_dt_10 %]</span>
                                        <select id="roleUsersPageSizeBottom" class="form-select form-select-sm ze-dt-length">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="250">250</option>
                                            <option value="500">500</option>
                                            <option value="1000">1,000</option>
                                        </select>
                                        <span>[% text:demo_dt_11 %]</span>
                                    </label>
                                </div>
                                <div class="ze-dt-info">
                                    <i data-feather="database" aria-hidden="true"></i>
                                    <span id="roleUsersInfoBottom" aria-live="polite">[% text:admin_main_permissions_message_variant %]</span>
                                </div>
                            </div>

                            <nav class="ze-dt-pagination" aria-label="[% text:admin_main_permissions_admin_main_permissions_user %]">
                                <ul id="roleUsersPagination"></ul>
                            </nav>
                        </div>
                    </div>
                </section>
            </div>

            <section id="rolesPanel" class="card col-4 p-0" aria-labelledby="ze-role-catalog-heading">
                <header class="card-header ze-role-list-header">
                    <h2 class="card-title ze-role-panel-title" id="ze-role-catalog-heading">
                        <span class="ze-role-panel-icon"><i data-feather="shield" aria-hidden="true"></i></span>
                        [% text:roles_alternate %]
                    </h2>
                    <button type="button" class="btn btn-light-info ze-role-primary" id="drawer_perms_add_button">
                        <i data-feather="plus" aria-hidden="true"></i>[% text:role %] [% text:add %]
                    </button>
                </header>
                <div class="card-body ze-role-catalog-body">
                    <ul id="rolesList" class="list-unstyled m-0" data-empty-label="[% _("Henüz rol yok") %]" aria-busy="true"></ul>
                    <div class="drop-hint">
                        <i data-feather="move" aria-hidden="true"></i>
                        <span>[% text:admin_main_permissions_admin_main_permissions_admin_main_permissions_admin_main_permissions_role %]</span>
                    </div>
                </div>
            </section>
        </div>
        <form id="permsFormGive" class="ze-role-form" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_perms_give" class="bg-white drawer drawer-end ze-role-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_perms_give_button" data-zonely-drawer-close="#drawer_perms_give_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '680px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:role_additional %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-info text-black" id="drawer_perms_give_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                                <i data-feather="x" class="w-18px h-18px"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body hover-scroll-overlay-y">
                        <div class="form-group row mb-6">
                            <label for="zonely_docs_select2_users" class="col-sm-2 col-form-label">[% text:user %]: <span class="text-danger">*</span></label>
                            <div class="col-sm-10 ze-role-user-field">
                                <i data-feather="search" aria-hidden="true"></i>
                                <select class="form-select" name="user" data-placeholder="[% text:user_search %]" id="zonely_docs_select2_users">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row mb-6" id="rolesPickerWrap">
                            <label class="col-sm-2 col-form-label">[% text:roles_alternate %]:</label>
                            <div class="col-sm-10">
                                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                    <select id="rolesSelectOne" class="form-select form-select-sm" aria-label="[% text:roles_alternate %]"><option value="">[% text:role_and_select %]</option></select>
                                    <button type="button" class="btn btn-light btn-sm" id="btnToggleAll">[% text:select_extended %]</button>
                                    <span id="allSelectedHint" class="badge bg-secondary-subtle text-dark-emphasis d-none">[% text:product_copy_message_secondary %]</span>
                                </div>
                                <div id="rolesPicked" class="d-flex flex-wrap gap-2"></div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                        [% server:prepare_csrf %]
                        <button type="submit" class="btn btn-light-primary">[% text:give %]</button>
                    </div>
                </div>
            </div>
        </form>
        <form id="permsForm" class="ze-role-form" action="" method="post" enctype="multipart/form-data">
            <div id="drawer_perms_add" class="bg-white drawer drawer-end ze-role-drawer" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_perms_add_button" data-zonely-drawer-close="#drawer_perms_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '960px'}">
                <div class="card rounded-0 w-100">
                    <div class="card-header pe-5">
                        <div class="card-title">
                            <div class="d-flex justify-content-center flex-column me-3">
                                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:role_add %]</a>
                            </div>
                        </div>
                        <div class="card-toolbar">
                            <button type="button" class="btn btn-sm btn-icon btn-active-light-info text-black" id="drawer_perms_add_close" data-zonely-drawer-dismiss="true" aria-label="[% text:close %]">
                                <i data-feather="x" class="w-18px h-18px"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body hover-scroll-overlay-y">
                        <div class="border rounded p-4 mb-3 card col-12">

                            <ul class="nav nav-tabs mb-3" style="border-bottom:0px !important;" id="productTabs-permissions" role="tablist">
                                <li class="nav-item">
                                    <button type="button" class="nav-link active btn btn-active-light btn-color-muted" data-bs-toggle="tab" href="#genel-permissions" role="tab">[% text:view_alternate %]</button>
                                </li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                    href="#izinler-permissions" role="tab">[% text:roles_copy_message %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                    href="#fiyat-permissions" role="tab">[% text:duration %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                    href="#game-permissions" role="tab">[% text:game %] [% text:roles_copy_message_alternate %]</button></li>
                                <li class="nav-item"><button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab"
                                    href="#discord-permissions" role="tab">[% _("Discord") %]</button></li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link btn btn-active-light btn-color-muted" data-bs-toggle="tab" href="#html-permissions" role="tab">[% _("HTML") %]</button>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="genel-permissions" role="tabpanel">

                                    <div class="role-ui" id="roleUIRoot">
                                        <div class="px-1 mt-3">

                                            <div class="live-bar mb-4">
                                                <div class="live-left">
                                                    <img data-src="
                                                        [% server:value_get_account %]
                                                        " class="lozad rounded-circle img-fluid border border-2 border-white" style="max-height:50px;">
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

                                        <div class="px-4">
                                            <div class="form-group row mb-6">
                                                <label class="form-label text-muted small">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</label>
                                                <div class="col-sm-12">

                                                    [% server:prepare_avatar_base %]

                                                    [% style "Styles/Pages/main.permissions.php" %]

                                                    <div class="af-picker" id="avatarFramePicker">
                                                        <button type="button" class="af-trigger form-control" id="afTrigger">
                                                            <img id="afThumb" src="
                                                                [% server:value_current_frame %]
                                                                " alt="" style="
                                                                [% server:value_current_frame_primary %]
                                                                ">
                                                            <span class="af-label" id="afText">
                                                                [% server:value_current_frame_secondary %]
                                                            </span>
                                                        </button>

                                                        <div class="af-panel" id="afPanel">
                                                            <div class="af-none" data-url=""><span>[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</span></div>
                                                            <div class="af-grid">

                                                                [% server:loop_foreach_frames_as_f %]
                                                                    <div class="af-item
                                                                        [% server:value_f %]
                                                                        " data-url="
                                                                        [% server:value_f_primary %]
                                                                        ">
                                                                        <img src="
                                                                            [% server:value_f_secondary %]
                                                                            " alt="">
                                                                        <div class="af-name">
                                                                            [% server:value_f_alternate %]
                                                                        </div>
                                                                    </div>

                                                                [% server:end_loop_admin_main_permissions %]
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="avatar_frame" id="avatar_frame_value" value="
                                                        [% server:value_current_frame_alternate %]
                                                        ">

                                                    <select id="avatar_frame_select_add" class="form-control" style="display:none" aria-hidden="true">
                                                        <option value="">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</option>

                                                        [% server:loop_foreach_frames_as_f_primary %]
                                                            <option value="
                                                                [% server:value_f_additional %]
                                                                "
                                                                [% server:value_f_extended %]
                                                                >
                                                                [% server:value_f_fallback %]
                                                            </option>

                                                        [% server:end_loop_admin_main_permissions_primary %]
                                                    </select>

                                                    [% script "Scripts/Pages/main.permissions.php" bundle="drawer_runtime" %]

                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="permsRoleWeight" class="form-label">[% text:position %]</label>
                                                <input type="number" class="form-control" id="permsRoleWeight" value="0" name="weight">
                                            </div>
                                            <div class="card-body py-1 mt-5 px-4">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <label class="form-check-label m-0 fw-bolder text-muted" for="reapplySwitch">
                                                        [% text:remaining_show %].
                                                    </label>
                                                    <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                                        <input class="form-check-input" type="checkbox" id="reapplySwitch" name="reapply">
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between mt-3">
                                                    <label class="form-check-label m-0 fw-bolder text-muted" for="defaultSwitch">
                                                        [% text:for_role %]
                                                    </label>
                                                    <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                                        <input class="form-check-input" type="checkbox" id="defaultSwitch" name="default_role">
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between mt-3">
                                                    <label class="form-check-label m-0 fw-bolder text-muted" for="bannedSwitch">
                                                        [% text:a %]
                                                    </label>
                                                    <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                                        <input class="form-check-input" type="checkbox" id="bannedSwitch" name="banned_role">
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between mt-3">
                                                    <label class="form-check-label m-0 fw-bolder text-muted" for="mutedSwitch">
                                                        [% text:a_alternate %]
                                                    </label>
                                                    <div class="form-check form-switch form-check-custom form-check-solid m-0">
                                                        <input class="form-check-input" type="checkbox" id="mutedSwitch" name="muted_role">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="tab-pane fade" id="game-permissions" role="tabpanel">

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="prefixStyle" class="form-label text-black">[% text:roles_copy_message_secondary %]</label>
                                            <input type="text" class="form-control" id="prefixStyle" name="prefix_game" placeholder="[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="nameStyle" class="form-label text-black">[% text:user_name %] [% text:roles_copy_message_other %]</label>
                                            <input type="text" class="form-control" id="nameStyle" name="suffix_game" placeholder="[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]">
                                        </div>
                                        <div class="col-12">
                                            <label id="previewLabel" class="form-label text-muted small mb-2 d-none">[% text:preview %]</label>
                                            <div id="mcPreviewWrap" class="mc-preview-wrap d-none">
                                                <div id="mcPreview" class="mc-preview">
                                                    <span class="mc-muted">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between py-3">
                                            <label class="form-label text-muted small">[% text:permission %] [% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]</label>
                                            <button id="btnAddRow" type="button" class="btn btn-light-info btn-sm">[% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %] [% text:add %]</button>
                                        </div>

                                        <div id="permRows" class="list-group list-group-flush d-flex justify-content-center px-1">
                                            <template id="rowTemplate" class="d-flex justify-content-center">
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
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="izinler-permissions" role="tabpanel">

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
                                                        id="selectAllPerms">
                                                    <label class="form-check-label fw-bolder" for="selectAllPerms">
                                                        [% text:admin_alternate %]
                                                    </label>
                                                </div>
                                            </div>

                                            [% server:prepare_options %]
                                            <div class="col-sm-6">
                                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                                    <input
                                                        class="form-check-input perm-checkbox"
                                                        type="checkbox"
                                                        name="perms_web[]"
                                                        id="perm_
                                                        [% server:value_value %]
                                                        "
                                                        value="
                                                        [% server:value_value_primary %]
                                                        "
                                                        [% server:value_value_secondary %]
                                                        >
                                                    <label class="form-check-label fw-bold" for="perm_
                                                        [% server:value_value_alternate %]
                                                        ">
                                                        [% server:value_label %]
                                                        [% text:roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_roles_copy_message %]
                                                    </label>
                                                </div>
                                            </div>

                                        [% server:end_loop_admin_main_permissions_secondary %]
                                    </div>

                                    [% script "Scripts/Pages/main.permissions.php" bundle="runtime" %]

                                </div>
                            </div>
                            <div class="tab-pane fade" id="fiyat-permissions" role="tabpanel">
                                <div class="form-group row mb-6">
                                    <label for="selectDurationStatus" class="col-sm-2 col-form-label">[% text:duration %]:</label>
                                    <div class="col-sm-10">
                                        <select id="selectDurationStatus" class="form-control" name="durationStatus" data-toggle="select" data-minimum-results-for-search="-1" data-zonely-duration-toggle="true">
                                            <option value="0">[% text:permanent %]</option>
                                            <option value="1">[% text:limited %]</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="durationBlock" class="form-group row mb-6" style="display: none;">
                                    <div class="col-sm-10 offset-sm-2">
                                        <div class="input-group input-group-merge">
                                            <input type="text" id="inputDuration" class="form-control" name="duration" placeholder="[% text:example_ten_minutes %]">
                                            <div class="input-group-text">
                                                <i data-feather="clock"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="discord-permissions" role="tabpanel">
                                <div class="row g-4">
                                    <input type="hidden" id="discordGuildIdAdd" name="discord_guild_id" value="
                                        [% server:value_discord_linked_guild_id %]
                                        ">
                                    <div class="col-12">
                                        <label class="form-label text-black">[% text:discord_secondary %]</label>
                                        <select id="discordRoleSelectAdd" name="discord_role_id" class="form-select">
                                            <option value="">[% text:select %]</option>

                                            [% server:loop_foreach_discord_role_options_as_role_row %]

                                                [% server:prepare_rgid %]
                                                <option value="
                                                    [% server:value_rid %]
                                                    " data-guild-id="
                                                    [% server:value_rgid %]
                                                    " data-role-color="
                                                    [% server:value_rcolor %]
                                                    ">
                                                    [% server:value_rname %]
                                                </option>

                                            [% server:end_loop_admin_main_permissions_alternate %]
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" id="discordSyncNicknameAdd" name="discord_sync_nickname" value="1">
                                            <label class="form-check-label" for="discordSyncNicknameAdd">[% text:user_name_discord_name_as %]</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" id="discordOnlyLinkedAdd" name="discord_only_linked" value="1">
                                            <label class="form-check-label" for="discordOnlyLinkedAdd">[% text:discord_account %]</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="html-permissions" role="tabpanel">
                                <div class="card-body px-1 py-3">
                                    <div class="col-12 col-lg-12">
                                        <div class="live-bar mb-4">
                                            <div class="live-left">
                                                <img data-src="
                                                    [% server:value_get_account_extended %]
                                                    " class="lozad rounded-circle img-fluid border border-2 border-white" style="max-height:50px;">
                                                <div id="htmlLivePreview"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-12">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <label class="form-label text-muted small">[% text:html_code %]</label>
                                            <button id="btnResetFromHtml" type="button" class="btn btn-light-info btn-sm">[% text:upload_secondary %]</button>
                                        </div>
                                        <textarea id="htmlCode" name="html_perm" class="form-control" rows="14" spellcheck="false" style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono','Courier New', monospace;"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                    [% server:prepare_csrf_primary %]
                    <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
                </div>
            </div>
        </div>
    </form>

    [% script "Scripts/Pages/main.permissions.php" bundle="search" %]

    [% script "Scripts/Pages/main.permissions.php" bundle="search_primary" %]

    [% script "Scripts/Pages/main.permissions.php" bundle="runtime_primary" %]

    [% script "Scripts/Pages/main.permissions.php" bundle="data_table" %]

    <div id="perm-container"></div>

[% server:else_admin_main_permissions %]

    [% server:run_admin_main_permissions %]

[% server:end_if_admin_main_permissions %]
[% server:else_admin_main_permissions_primary %]

    [% server:run_admin_main_permissions_primary %]
[% server:end_if_admin_main_permissions_primary %]
