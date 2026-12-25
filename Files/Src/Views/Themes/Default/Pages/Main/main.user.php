<div class="developer-page developer-page--community developer-page--user" data-developer-view="main.user">
[% server:render_profile_layout %]
[% server:community_profile_open %]

<div id="messages-report-container"></div>
<div id="messages-edit-container"></div>
<div id="messages-edit-container"></div>
<div id="messages-report-container"></div>
<div id="messages-categories"></div>
<div class="col-12 row zn-profile-view">

    [% server:if_get_id_not_equal %]

        [% server:prepare_mvcfragmentvars %]
        <header class="card overflow-hidden mb-3 developer-public-identity" data-community-public-header>
        [% server:if_has_profile_cover %]
            <div class="developer-public-cover" style="background-image:url([% server:value_headerdisplay %])"></div>
        [% server:end_has_profile_cover %]
        <div class="card-body d-flex flex-wrap align-items-center gap-3">
            [% server:prepare_uid_avatardisplay_avatarframeurl %]
            <div class="avatar-stack developer-public-avatar">
                <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_data_src %]" alt="">
                [% server:if_not_empty_avatarframeurl %]
                    <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_data_src %]" alt="">
                [% server:end_not_empty_avatarframeurl %]
            </div>
            <div class="flex-grow-1 text-break">
                <h1 class="h3 mb-1">[% server:value_getseelecttableforuserslist_id %]</h1>
                <div class="d-flex flex-wrap gap-2">[% server:value_getseelecttableforuserslist_id_primary %]</div>
            </div>
            [% server:if_has_getaccount_id_getaccount_id_not_equal_get %]
                <a href="/view/profile/[% server:request_id_url %]/chat/open" class="btn btn-outline-secondary">
                    [% text:start_conversation %]
                </a>
            [% server:end_has_getaccount_id_getaccount_id_not_equal_get %]
        </div>
    </header>

    [% server:else_prepare_mvcfragmentvars %]

        [% server:run_load %]

    [% server:end_prepare_mvcfragmentvars %]
    <div class="container-fluid container-white py-4" data-community-public-body>
        <div class="row g-0 g-xl-5 g-xxl-8">
            <div class="col-12">

                [% server:prepare_addons %]

                [% server:if_addons_inventory_equal %]

                    [% server:prepare_mvcfragmentvars_primary %]

                    [% server:if_not_playerrow %]
                        <div class="alert alert-danger mb-0">
                            [% text:profile_not_found_select_a_valid_player %]</div>

                    [% server:else_not_playerrow %]

                        <div class="row g-5 g-xl-10">
                            <div class="col-12 col-xl-4 d-none">
                                <div class="card card-flush h-100 shadow-sm">
                                    <div class="card-body">
                                        <h3 class="fw-bold mb-3">
                                            [% text:player_status %]</h3>

                                        <dl class="row g-3 small text-gray-600 mb-0">
                                            <dt class="col-6">[% text:saturation %]</dt>
                                            <dd class="col-6 text-end" id="inventoryStatSaturation">-</dd>
                                            <dt class="col-6">[% text:absorption %]</dt>
                                            <dd class="col-6 text-end" id="inventoryStatAbsorption">-</dd>
                                            <dt class="col-6">[% text:game_mode %]</dt>
                                            <dd class="col-6 text-end" id="inventoryStatGamemode">-</dd>
                                            <dt class="col-6">[% text:flight %]</dt>
                                            <dd class="col-6 text-end" id="inventoryStatFlying">-</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-xl-12">
                                <div class="card card-flush inventory-card shadow-sm">
                                    <div class="card-body">

                                        <div class="inventory-skin-bar">
                                            <div class="inventory-skin-armor inventory-skin-armor-left">

                                                [% server:loop_output_content_as_slotkey %]
                                                    <div class="inventory-slot inventory-skin-armor-slot" data-section="ARMOR" data-slot-name="[% server:value_slotkey_data_slot_name %]" data-has-item="false">
                                                        <span class="inventory-slot-label"></span>
                                                    </div>

                                                [% server:end_output_content_as_slotkey %]
                                            </div>
                                            <div class="inventory-skin-frame">
                                                <div id="inventorySkinContainer"></div>

                                            </div>
                                            <div class="inventory-skin-armor inventory-skin-armor-right">

                                                [% server:loop_output_content_as_slotkey_primary %]
                                                    <div class="inventory-slot inventory-skin-armor-slot" data-section="ARMOR" data-slot-name="[% server:value_slotkey %]" data-has-item="false">
                                                        <span class="inventory-slot-label"></span>
                                                    </div>

                                                [% server:end_output_content_as_slotkey_primary %]
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <label for="inventoryServerSelect" class="form-label mb-0 small">[% text:server %]</label>
                                                <select id="inventoryServerSelect" class="form-select" [% server:value_profileid %]>
                                                    <option value="">[% text:loading %]</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div id="inventoryWrapper" class="inventory-wrapper inventory-loading">

                                            <div class="inventory-layout">
                                                <div class="inventory-main0">

                                                    [% server:loop_inventoryrows_as_rowslots %]
                                                        <div class="inventory-row">

                                                            [% server:loop_rowslots_as_slot %]
                                                                <div class="inventory-slot" data-section="MAIN" data-slot="[% server:value_slot_data_slot %]" data-has-item="false"></div>

                                                            [% server:end_rowslots_as_slot %]
                                                        </div>

                                                    [% server:end_inventoryrows_as_rowslots %]
                                                </div>
                                                <div class="inventory-armor">
                                                    <div class="inventory-slot" data-section="OFFHAND" data-slot="150" data-has-item="false">
                                                        <span class="inventory-slot-label"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="inventory-hud">
                                            <div class="inventory-hud-bars py-4 d-flex justify-content-between row gap-0">
                                                <div class="inventory-hud-row col-6 text-start">
                                                    <span class="inventory-hud-label">[% text:health %]</span>
                                                    <div class="stat-icon-row" id="inventoryHeartRow"></div>
                                                    <span class="inventory-hud-value" id="inventoryStatHealthText">-</span>
                                                </div>
                                                <div class="inventory-hud-row col-6 d-flex justify-content-end">
                                                    <span class="inventory-hud-label">[% text:hunger %]</span>
                                                    <div class="stat-icon-row" id="inventoryHungerRow"></div>
                                                    <span class="inventory-hud-value" id="inventoryStatHungerText">-</span>
                                                </div>
                                                <div class="inventory-xp-wrapper">
                                                    <div class="inventory-xp-bar-bg">
                                                        <div class="inventory-xp-bar-fill" id="inventoryXpFill"></div>
                                                    </div>
                                                    <span class="inventory-xp-level" id="inventoryStatExperience">[% text:lv_0 %]</span>
                                                </div>
                                            </div>

                                            <div class="inventory-hotbar">

                                                [% server:loop_hotbarslots_as_slot %]
                                                    <div class="inventory-slot inventory-hotbar-slot" data-section="MAIN" data-slot="[% server:value_slot %]" data-has-item="false"></div>

                                                [% server:end_hotbarslots_as_slot %]
                                            </div>
                                        </div>

                                        <div class="alert alert-light border-dashed text-center mt-4 d-none" id="inventoryEmptyNotice">
                                            [% text:inventory_data_not_found %]</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        [% script "Scripts/Main/main.user.php" bundle="search" config="pages_main_main_user_search"  %]

                    [% server:end_not_playerrow %]

                [% server:end_prepare_mvcfragmentvars_primary %]
                <div class="row g-6 g-xl-9 justify-content-center">

                    [% server:if_get_id_not_equal_get_action_equal_home %]

                        [% server:prepare_mvcfragmentvars_tertiary %]
                        <div class="col-12">
        <div class="row g-3 developer-public-profile">
            <section class="col-12 col-lg-8">
                [% server:if_has_getprofiles_info_trim_getprofiles_info_not_equal %]
                    <div class="card card-body mb-3">[% server:value_getprofiles_info %]</div>
                [% server:end_has_getprofiles_info_trim_getprofiles_info_not_equal %]
                <div class="card developer-public-messages">
                    <div class="card-header py-3">
                        <h2 class="h5 mb-0">[% text:profile_messages %]</h2>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-2 align-items-start">
                            <img class="rounded developer-public-composer-avatar" src="[% server:value_profilemessageavatar_source %]" alt="">
                            <div class="flex-grow-1">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="profileMessageInput"
                                        maxlength="1000" aria-label="[% text:update_status_placeholder %]"
                                        placeholder="[% text:update_status_placeholder %]" [% server:value_canpostprofilemessage %]>
                                    <button type="button" class="btn btn-primary" id="profileMessageSendBtn"
                                        [% server:value_canpostprofilemessage_primary %]>[% text:share %]</button>
                                </div>
                                [% server:if_not_canpostprofilemessage %]
                                    <p class="form-text mb-0">[% text:message_post_for_sign_in_must %]</p>
                                [% server:end_not_canpostprofilemessage %]
                            </div>
                        </div>
                        <div id="profileMessagesList" class="profile-message-feed mt-3"></div>
                    </div>
                </div>
                [% script "Scripts/Main/main.user.php" bundle="search-primary" config="pages_main_main_user_search_primary"  %]
            </section>
            <aside class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header py-3"><h2 class="h5 mb-0">[% text:profile_information %]</h2></div>
                    <dl class="card-body developer-public-facts mb-0">
                        <dt>[% text:latest_seen %]</dt>
                        <dd class="[% server:value_profileisonline_css_class %]">[% server:value_profilelastseentext %]</dd>
                        <dt>[% text:registration_date %]</dt>
                        <dd>[% server:value_profileregisteredtext %]</dd>
                        <dt>[% text:user_id %]</dt>
                        <dd>#[% server:value_profilepageuserid %]</dd>
                    </dl>
                </div>
            </aside>
        </div>
    </div>

                    [% server:elseif_get_id_not_equal_get_action_equal_conversation %]

                        [% server:prepare_mvcfragmentvars_alternate %]
                        <div class="zn-chat-start-heading mb-3">
                            <h1 class="h3 mb-0">[% text:start_conversation %]</h1>
                        </div>

                        [% server:if_has_broadcasting %]
                            <div class="col-12">
                                [% server:value_broadcasting %] </div>

                        [% server:end_has_broadcasting %]
                        <form action="" method="post" enctype="multipart/form-data" id="identifier" class="zn-chat-start-form">
                            <div class="card zn-chat-start-card">
                                <div class="card-header zn-chat-start-card-header">
                                    <div class="input-group zn-chat-title-input">
                                        <span class="input-group-text">[% text:title %]</span>
                                        <input type="text" name="titleMessage" placeholder="[% text:title_enter_placeholder %]" class="form-control">
                                    </div>
                                </div>
                                <div class="card-body zn-chat-editor-body">
                                    <textarea class="form-control codeEditor" rows="6" data-developer-editor aria-label="[% text:message %]" placeholder="[% text:text_enter_placeholder %]" name="contentMessage"></textarea>

                                </div>
                                <div class="card-footer zn-chat-start-footer">
                                    <div class="clearfix w-100">
                                        <div class="d-flex justify-content-end">
                                            [% server:value_csrf %] <button type="submit" class="btn btn-primary zn-chat-submit" name="insertMessage">[% text:start_the_conversation %]</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </form>

                    [% server:elseif_get_id_not_equal_get_action_equal_conversation_thread %]

                        [% server:prepare_mvcfragmentvars_detail %]
                    </div>

                    [% server:if_getcheckmessage_checktype_not_equal %]
                        <div class="alert alert-dismissible bg-danger d-flex flex-column flex-sm-row p-5 mb-4">
                            <div class="d-flex flex-column pe-0 pe-sm-4">
                                <h5 class="mb-1 text-white">[% text:conversation_closed %]</h5> <span>[% text:cannot_reply_to_this_conversation_anymore %]</span>
                            </div>
                        </div>

                    [% server:end_getcheckmessage_checktype_not_equal %]

                    [% server:if_getcheckmessage_senderid_equal_getaccount_id %]

                        [% server:if_getcheckmessage_checktype_equal %]

                            [% server:prepare_mvcfragmentvars_item %]
                            <form action="" method="post" enctype="multipart/form-data" id="identifier">
                                <div class="col-xxl-12 d-flex justify-content-end mb-4">
                                    <button type="submit" name="updateDownloadsIssue" class="btn btn-outline-danger zn-chat-close">[% text:close_conversation %]</button>

                                </div>
                            </form>

                        [% server:else_prepare_mvcfragmentvars_item %]

                        [% server:end_prepare_mvcfragmentvars_item %]

                    [% server:end_getcheckmessage_checktype_equal %]
                    <div class="card zn-chat-heading">
                        <div class="card-header">
                            <h3 class="card-title">
                                <span>
                                    [% server:value_getcheckmessage_title %] </span>
                            </h3>
                        </div>
                    </div>
                    <div class="card zn-chat-stream">
                        <div class="zn-chat-post zn-chat-post-main">
                            <aside class="zn-chat-author">
                                <div class="d-flex justify-content-center" style="margin-top:30px;">

                                    [% server:prepare_uid_avatardisplay_avatarframeurl_primary %]
                                    <div class="symbol symbol-100px shadow avatar-stack" style="width:100px;height:100px;">
                                        <img class="avatar-img lozad" data-src="[% server:value_avatardisplay %]" alt="[% text:avatar %]">

                                        [% server:if_not_empty_avatarframeurl_primary %]
                                            <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl %]" alt="">

                                        [% server:end_not_empty_avatarframeurl_primary %]

                                        [% server:prepare_mvcfragmentvars_state %]

                                        [% server:if_documententonline_rowcount %]
                                            <div
                                                class="symbol-badge bg-primary start-100 top-100 border-4 h-20px w-20px ms-n2 mt-n2"
                                                data-bs-toggle="tooltip"
                                                data-bs-custom-class="tooltip-dark"
                                                data-bs-html="true"
                                                title="[% server:value_getdocumententonline_created_kick_title %]">
                                            </div>

                                        [% server:end_documententonline_rowcount %]
                                    </div>

                                </div>
                                <div class="py-4 d-flex justify-content-center">
                                    <span class="text-body fw-semibold fs-4">
                                        <span
                                            class="user-span"
                                            data-user-id="[% server:value_getcheckcreator_id_user_id %]"
                                            data-zonely-menu-trigger="click"
                                            data-zonely-menu-placement="bottom-end">
                                            [% server:value_getcheckcreator_id %] </span>

                                        [% server:prepare_headerdisplay %]
                                        </span>
                                    </div>

                                    [% server:prepare_mvcfragmentvars_content %]

                                    [% server:if_getprofiles_minecraft_equal %]

                                    [% server:else_getprofiles_minecraft_equal %]
                                        <div class="d-flex justify-content-center">

                                            <img style="max-height:29px;margin-top:10px;" src="https://i.hizliresim.com/joz5vyc.png">
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <img class="rounded lozad" style="max-height:40px;margin-top:-50px;margin-bottom:20px;" data-src="https://minotar.net/armor/bust/[% server:value_getprofiles_minecraft_data_src %]/100.png">
                                        </div>

                                    [% server:end_getprofiles_minecraft_equal %]
                                    <div class="text-center full-role-prefix px-4">
                                        [% server:value_getcheckcreator_id_primary %] </div>
                                    <div class="py-1 d-flex justify-content-center gap-10">

                                        [% server:if_getprofiles_instagram_not_equal %]
                                            <a href="https://www.instagram.com/[% server:value_getprofiles_instagram_url %]/">
                                                <i class="fab fa-instagram text-dark"></i>
                                            </a>

                                        [% server:end_getprofiles_instagram_not_equal %]

                                        [% server:if_getprofiles_facebook_not_equal %]
                                            <a href="https://www.facebook.com/[% server:value_getprofiles_facebook_url %]/">
                                                <i class="fab fa-facebook text-dark"></i>
                                            </a>

                                        [% server:end_getprofiles_facebook_not_equal %]

                                        [% server:if_getprofiles_twitter_not_equal %]
                                            <a href="https://www.twitter.com/[% server:value_getprofiles_twitter_url %]/">
                                                <i class="fab fa-twitter text-dark"></i>
                                            </a>

                                        [% server:end_getprofiles_twitter_not_equal %]
                                    </div>
                                    <div class="py-1 row p-4">
                                        <div class="col-12 d-flex jusfify-content-between">
                                            <div class="col-6 d-flex justify-content-start text-muted">[% text:participation_date %]:
                                            </div>
                                            <div class="col-6 d-flex justify-content-end">
                                                [% server:value_getcheckcreator_joined_at %] </div>
                                        </div>

                                        [% server:prepare_mvcfragmentvars_label %]
                                        <div class="col-12 d-flex jusfify-content-between">
                                            <div class="col-6 d-flex justify-content-start text-muted">[% text:messages_primary %]</div>
                                            <div class="col-6 d-flex justify-content-end">
                                                [% server:value_statisticmessage %] </div>
                                        </div>

                                        [% server:if_getprofiles_location_not_equal %]
                                            <div class="col-12 d-flex jusfify-content-between">
                                                <div class="col-6 d-flex justify-content-start text-muted">[% text:location %]                                            :
                                                </div>
                                                <div class="col-6 d-flex justify-content-end align-items-end">
                                                    [% server:value_getprofiles_location %] </div>
                                            </div>

                                        [% server:end_getprofiles_location_not_equal %]

                                        [% server:if_getprofiles_minecraft_not_equal %]
                                            <div class="col-12 d-flex jusfify-content-between align-items-center">
                                                <div class="col-6 d-flex justify-content-start text-muted">
                                                    [% text:minecraft_label %]
                                                </div>
                                                <div class="col-6 d-flex justify-content-end">
                                                    <span class="py-1 d-flex justify-content-center gap-2 align-items-center">
                                                        [% server:value_getprofiles_minecraft %] <img class="lozad rounded" style="max-height:25px;" data-src="https://minotar.net/avatar/[% server:value_getprofiles_minecraft_primary %]/100.png">
                                                    </span>
                                                </div>
                                            </div>

                                        [% server:end_getprofiles_minecraft_not_equal %]

                                        [% server:if_getprofiles_discord_not_equal %]
                                            <div class="col-12 py-4">
                                                <div class="col-12 d-flex justify-content-center btn btn-flex btn-dark px-4" style="background-color: hsl(235,calc(var(--saturation-factor, 1)*85.6%),64.7%);">
                                                    <span class="svg-icon svg-icon-2x">

                                                        [% icon "discord" %]
                                                    </span>
                                                    <span class="d-flex flex-column align-items-start ms-2">
                                                        <span class="fs-3 fw-bolder">[% text:discord %]</span>
                                                        <span class="fs-7">[% server:value_getprofiles_discord %]</span>
                                                    </span>
                                                </div>
                                            </div>

                                        [% server:end_getprofiles_discord_not_equal %]
                                    </div>
                                </div>
                                <div class="zn-chat-content">
                                    <div class="card zn-chat-content-card">
                                        <div class="card-body">
                                            <div class="zonelymit zn-chat-message">[% server:value_getcheckmessage_content %]</div>
                                        </div>

                                        <div class="zn-chat-signature">[% server:value_getprofiles_signature %]</div>

                                        [% server:if_getcheckmessage_updated_kick_not_equal %]
                                            <div class="zn-chat-edited">
                                                <div class="d-flex align-items-end text-muted" style="font-size:12px;">
                                                    [% text:latest_editing %]:
                                                    [% server:value_getcheckmessage_updated_kick %] </div>
                                            </div>

                                        [% server:end_getcheckmessage_updated_kick_not_equal %]

                                        [% server:if_has_session_login %]
                                            <div class="card-footer">
                                                <div class="d-flex justify-content-between">
                                                    <div class="col-6 text-start">
                                                        <button class="btn btn-sm btn-light-danger" id="reportMessages" data-id="[% server:request_messageid_data_id %]">
                                                            [% text:message_report %]</button>
                                                    </div>

                                                    [% server:if_getcheckmessage_senderid_equal_getaccount_id_primary %]
                                                        <div class="col-6 text-end">
                                                            <button class="btn btn-sm btn-light-success" id="editMessages" data-id="[% server:request_messageid %]">
                                                                [% text:message_edit %]</button>
                                                        </div>

                                                    [% server:end_getcheckmessage_senderid_equal_getaccount_id_primary %]
                                                </div>
                                            </div>

                                        [% server:end_has_session_login %]
                                    </div>
                                </div>

                                [% server:if_has_session_login_primary %]

                                    [% server:prepare_mvcfragmentvars_action %]

                                    [% server:if_checkissuemessages_rowcount %]

                                        [% server:loop_checkissuemessages_as_getcheckissuemessages %]
                                            <div class="zn-chat-post zn-chat-reply">
                                                <aside class="zn-chat-author">
                                                    <div class="d-flex justify-content-center" style="margin-top:30px;">

                                                        [% server:prepare_uid_avatardisplay_avatarframeurl_tertiary %]
                                                        <div class="symbol symbol-100px shadow avatar-stack" style="width:100px;height:100px;">
                                                            <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_primary %]" alt="[% text:avatar %]">

                                                            [% server:if_not_empty_avatarframeurl_tertiary %]
                                                                <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_primary %]" alt="">

                                                            [% server:end_not_empty_avatarframeurl_tertiary %]

                                                            [% server:prepare_mvcfragmentvars_result %]

                                                            [% server:if_documententonline_rowcount_primary %]
                                                                <div
                                                                    class="symbol-badge bg-primary start-100 top-100 border-4 h-20px w-20px ms-n2 mt-n2"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-custom-class="tooltip-dark"
                                                                    data-bs-html="true"
                                                                    title="[% server:value_getdocumententonline_created_kick %]">
                                                                </div>

                                                            [% server:end_documententonline_rowcount_primary %]
                                                        </div>

                                                    </div>
                                                    <div class="py-4 d-flex justify-content-center">
                                                        <span class="text-body fw-semibold fs-4">
                                                            <span
                                                                class="user-span"
                                                                data-user-id="[% server:value_getcheckissuemessages_userid_user_id %]"
                                                                data-zonely-menu-trigger="click"
                                                                data-zonely-menu-placement="bottom-end">
                                                                [% server:value_getcheckissuemessages_userid %] </span>

                                                            [% server:prepare_headerdisplay_primary %]
                                                            </span>
                                                        </div>

                                                        [% server:prepare_mvcfragmentvars_fallback %]

                                                        [% server:if_getprofiles_minecraft_equal_primary %]

                                                        [% server:else_getprofiles_minecraft_equal_primary %]
                                                            <div class="d-flex justify-content-center">

                                                                <img style="max-height:29px;margin-top:10px;" src="https://i.hizliresim.com/joz5vyc.png">
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <img class="rounded lozad" style="max-height:40px;margin-top:-50px;margin-bottom:20px;" data-src="https://minotar.net/armor/bust/[% server:value_getprofiles_minecraft_tertiary %]/100.png">
                                                            </div>

                                                        [% server:end_getprofiles_minecraft_equal_primary %]
                                                        <div class="text-center full-role-prefix px-4">
                                                            [% server:value_getcheckissuemessages_userid_primary %] </div>
                                                        <div class="py-1 d-flex justify-content-center gap-10">

                                                            [% server:if_getprofiles_instagram_not_equal_primary %]
                                                                <a href="https://www.instagram.com/[% server:value_getprofiles_instagram %]/">
                                                                    <i class="fab fa-instagram text-dark"></i>
                                                                </a>

                                                            [% server:end_getprofiles_instagram_not_equal_primary %]

                                                            [% server:if_getprofiles_facebook_not_equal_primary %]
                                                                <a href="https://www.facebook.com/[% server:value_getprofiles_facebook %]/">
                                                                    <i class="fab fa-facebook text-dark"></i>
                                                                </a>

                                                            [% server:end_getprofiles_facebook_not_equal_primary %]

                                                            [% server:if_getprofiles_twitter_not_equal_primary %]
                                                                <a href="https://www.twitter.com/[% server:value_getprofiles_twitter %]/">
                                                                    <i class="fab fa-twitter text-dark"></i>
                                                                </a>

                                                            [% server:end_getprofiles_twitter_not_equal_primary %]
                                                        </div>
                                                        <div class="py-1 row p-4">
                                                            <div class="col-12 d-flex jusfify-content-between">
                                                                <div class="col-6 d-flex justify-content-start text-muted">[% text:participation_date %]:
                                                                </div>
                                                                <div class="col-6 d-flex justify-content-end">
                                                                    [% server:value_getcheckissuemessages_joined_at %] </div>
                                                            </div>

                                                            [% server:prepare_mvcfragmentvars_next %]
                                                            <div class="col-12 d-flex jusfify-content-between">
                                                                <div class="col-6 d-flex justify-content-start text-muted">[% text:messages_primary %]</div>
                                                                <div class="col-6 d-flex justify-content-end">
                                                                    [% server:value_statisticmessage_primary %] </div>
                                                            </div>

                                                            [% server:if_getprofiles_location_not_equal_primary %]
                                                                <div class="col-12 d-flex jusfify-content-between">
                                                                    <div class="col-6 d-flex justify-content-start text-muted">[% text:location %]                                                            :
                                                                    </div>
                                                                    <div class="col-6 d-flex justify-content-end align-items-end">
                                                                        [% server:value_getprofiles_location_primary %] </div>
                                                                </div>

                                                            [% server:end_getprofiles_location_not_equal_primary %]

                                                            [% server:if_getprofiles_minecraft_not_equal_primary %]
                                                                <div class="col-12 d-flex jusfify-content-between align-items-center">
                                                                    <div class="col-6 d-flex justify-content-start text-muted">
                                                                        [% text:minecraft_label %]
                                                                    </div>
                                                                    <div class="col-6 d-flex justify-content-end">
                                                                        <span class="py-1 d-flex justify-content-center gap-2 align-items-center">
                                                                            [% server:value_getprofiles_minecraft_alternate %] <img class="lozad rounded" style="max-height:25px;" data-src="https://minotar.net/avatar/[% server:value_getprofiles_minecraft_detail %]/100.png">
                                                                        </span>
                                                                    </div>
                                                                </div>

                                                            [% server:end_getprofiles_minecraft_not_equal_primary %]

                                                            [% server:if_getprofiles_discord_not_equal_primary %]
                                                                <div class="col-12 py-4">
                                                                    <div class="col-12 d-flex justify-content-center btn btn-flex btn-dark px-4" style="background-color: hsl(235,calc(var(--saturation-factor, 1)*85.6%),64.7%);">
                                                                        <span class="svg-icon svg-icon-2x">

                                                                            [% icon "discord" %]
                                                                        </span>
                                                                        <span class="d-flex flex-column align-items-start ms-2">
                                                                            <span class="fs-3 fw-bolder">[% text:discord %]</span>
                                                                            <span class="fs-7">[% server:value_getprofiles_discord_primary %]</span>
                                                                        </span>
                                                                    </div>
                                                                </div>

                                                            [% server:end_getprofiles_discord_not_equal_primary %]
                                                        </div>
                                                    </div>

                                                    <div class="zn-chat-content">
                                                        <div class="card zn-chat-content-card">
                                                            <div class="card-body">
                                                                <div class="zonelymit zn-chat-message">[% server:value_getcheckissuemessages_messagecontent %]</div>
                                                            </div>

                                                            <div class="zn-chat-signature">[% server:value_getprofiles_signature_primary %]</div>

                                                            [% server:if_getcheckissuemessages_updated_kick_not_equal %]
                                                                <div class="zn-chat-edited">
                                                                    <div class="d-flex align-items-end text-muted" style="font-size:12px;">
                                                                        [% text:latest_editing %]: [% server:value_getcheckissuemessages_updated_kick %] </div>
                                                                </div>

                                                            [% server:end_getcheckissuemessages_updated_kick_not_equal %]

                                                            [% server:if_has_session_login_tertiary %]
                                                                <div class="card-footer">
                                                                    <div class="d-flex justify-content-between">
                                                                        <div class="col-6 text-start">
                                                                            <button class="btn btn-sm btn-light-danger" id="konuraporla_[% server:value_getcheckissuemessages_message_id_element_id %]_example_advanced_button">[% text:report %]
                                                                            </button>
                                                                        </div>

                                                                        [% server:if_getcheckissuemessages_userid_equal_getaccount_id %]
                                                                            <div class="col-6 text-end">
                                                                                <button class="btn btn-sm btn-light-success" id="mesajduzenleme_[% server:value_getcheckissuemessages_message_id %]_example_dismiss_button">[% text:message_edit %]
                                                                                </button>
                                                                            </div>

                                                                        [% server:end_getcheckissuemessages_userid_equal_getaccount_id %]
                                                                    </div>
                                                                </div>

                                                            [% server:end_has_session_login_tertiary %]
                                                        </div>
                                                    </div>

                                                    [% server:if_has_session_login_alternate %]

                                                    [% server:end_has_session_login_alternate %]

                                                [% server:end_prepare_mvcfragmentvars_next %]

                                            [% server:else_prepare_mvcfragmentvars_fallback %]

                                                [% server:if_has_session_login_detail %]
                                                    <div class="col-12 d-flex justify-content-end" style="margin-top:30px;">
                                                        <div class="col-9">

                                                            [% server:prepare_verticalcolor_verticalheader_verticalbody_veriablesload %]
                                                        </div>
                                                    </div>

                                                [% server:end_has_session_login_detail %]

                                            [% server:end_prepare_mvcfragmentvars_fallback %]

                                            [% server:if_getcheckmessage_checktype_equal_primary %]
                                                <div class="zn-chat-composer">
                                                    <div class="zn-chat-composer-author">
                                                        <div class="d-flex justify-content-center">
                                                            <div class="symbol symbol-100px shadow avatar-stack" style="width:100px;height:100px;">

                                                                [% server:prepare_uid_avatardisplay_avatarframeurl_alternate %]
                                                                <img class="avatar-img lozad" data-src="[% server:value_avatardisplay_tertiary %]" alt="[% text:avatar %]">

                                                                [% server:if_not_empty_avatarframeurl_alternate %]
                                                                    <img class="avatar-frame-overlay lozad" data-src="[% server:value_avatarframeurl_tertiary %]" alt="">

                                                                [% server:end_not_empty_avatarframeurl_alternate %]
                                                            </div>

                                                        </div>
                                                    </div>

                                                    [% server:prepare_mvcfragmentvars_additional %]
                                                    <div class="zn-chat-composer-content">
                                                        [% server:value_broadcastingmessage %] <form action="" method="post" enctype="multipart/form-data" id="identifier">
                                                            <textarea class="form-control codeEditor" rows="6" data-developer-editor aria-label="[% text:message %]" placeholder="[% text:text_enter_placeholder %]" name="contentMessage"></textarea>

                                                            <div class="clearfix my-4">
                                                                <div class="d-flex justify-content-end">
                                                                    [% server:value_csrf_primary %] <button type="submit" class="btn btn-primary zn-chat-submit" name="issueMessage">[% text:send %]</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                            [% server:end_getcheckmessage_checktype_equal_primary %]

                                        [% server:end_prepare_headerdisplay_primary %]
                                    </div>

                                [% server:else_prepare_mvcfragmentvars_result %]

                                    [% server:run_load_primary %]

                                [% server:end_prepare_mvcfragmentvars_result %]
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            [% server:if_not_has_getseelecttableforuserslist_body_background_not_has_getseelecttableforuserslist %]

            [% server:else_not_has_getseelecttableforuserslist_body_background_not_has_getseelecttableforuserslist %]


            [% server:end_not_has_getseelecttableforuserslist_body_background_not_has_getseelecttableforuserslist %]

            [% script "Scripts/Main/main.user.php" bundle="loadmessagesreportdata" config="pages_main_main_user_loadmessagesreportdata"  %]

            [% script "Scripts/Main/main.user.php" bundle="init"  %]

            [% script "Scripts/Main/main.user.php" bundle="icons"  %]

[% server:community_profile_close %]
</div>
