<?php

return [
 'render_profile_layout'=>['kind'=>'php','code'=>"require __ROOT__.'/Files/Src/MVC/Views/Community/profile-layout.php';"],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.user.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'if_get_id_not_equal' => [
        'kind' => 'php',
        'code' => 'if (get("id") !== null) : ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_profile_user\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_headerdisplay' => [
        'kind' => 'php',
        'code' => 'echo $headerDisplay; ',
    ],
    'if_has_profile_cover' => [
        'kind' => 'php',
        'code' => 'if (!empty($getSeelectTableForuserslist["header_background"]) && !empty($getSeelectTableForuserslist["header_background_type"])): ',
    ],
    'end_has_profile_cover' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl' => [
        'kind' => 'php',
        'code' => '                        $uid            = $getSeelectTableForuserslist[\'id\'];
                        $avatarDisplay  = getUserAvatar($uid);
                        $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                        ',
    ],
    'value_avatardisplay_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarDisplay) ',
    ],
    'if_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'if (!empty($avatarFrameUrl)): ',
    ],
    'value_avatarframeurl_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarFrameUrl) ',
    ],
    'end_not_empty_avatarframeurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getseelecttableforuserslist_id' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeThree($getSeelectTableForuserslist["id"]); ',
    ],
    'value_getseelecttableforuserslist_id_primary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeTwo($getSeelectTableForuserslist["id"]); ',
    ],
    'if_has_getaccount_id_getaccount_id_not_equal_get' => [
        'kind' => 'php',
        'code' => 'if ((isset($getAccount["id"])) && ($getAccount["id"] != get("id")) && (get("action") != "konusma")) : ',
    ],
    'request_id_url' => [
        'kind' => 'php',
        'code' => 'echo get("id"); ',
    ],
    'end_has_getaccount_id_getaccount_id_not_equal_get' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_addons' => [
        'kind' => 'php',
        'code' => '                $addons = json_decode($getSettings["addons"], true);
                ',
    ],
    'if_addons_inventory_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["envanter"] == 1): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_profile_id\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_not_playerrow' => [
        'kind' => 'php',
        'code' => 'if (!$playerRow): ',
    ],
    'else_not_playerrow' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'loop_output_content_as_slotkey' => [
        'kind' => 'php',
        'code' => 'foreach ([\'HELMET\', \'CHESTPLATE\'] as $slotKey): ',
    ],
    'value_slotkey_data_slot_name' => [
        'kind' => 'echo',
        'code' => ' $slotKey ',
    ],
    'end_output_content_as_slotkey' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'loop_output_content_as_slotkey_primary' => [
        'kind' => 'php',
        'code' => 'foreach ([\'LEGGINGS\', \'BOOTS\'] as $slotKey): ',
    ],
    'value_slotkey' => [
        'kind' => 'echo',
        'code' => ' $slotKey ',
    ],
    'end_output_content_as_slotkey_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'value_profileid' => [
        'kind' => 'echo',
        'code' => ' $profileId > 0 ? \'\' : \'disabled\'; ',
    ],
    'loop_inventoryrows_as_rowslots' => [
        'kind' => 'php',
        'code' => 'foreach ($inventoryRows as $rowSlots): ',
    ],
    'loop_rowslots_as_slot' => [
        'kind' => 'php',
        'code' => 'foreach ($rowSlots as $slot): ',
    ],
    'value_slot_data_slot' => [
        'kind' => 'echo',
        'code' => ' $slot ',
    ],
    'end_rowslots_as_slot' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_inventoryrows_as_rowslots' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'loop_hotbarslots_as_slot' => [
        'kind' => 'php',
        'code' => 'foreach ($hotbarSlots as $slot): ',
    ],
    'value_slot' => [
        'kind' => 'echo',
        'code' => ' $slot ',
    ],
    'end_hotbarslots_as_slot' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_not_playerrow' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_get_id_not_equal_get_action_equal_home' => [
        'kind' => 'php',
        'code' => 'if (get("id") !== null  && (get("action") == "anasayfa")) : ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_profiles_alternate\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_profileisonline_css_class' => [
        'kind' => 'echo',
        'code' => ' $profileIsOnline ? \'is-online\' : \'\'; ',
    ],
    'value_profilelastseentext' => [
        'kind' => 'echo',
        'code' => <<<'PHP'
htmlspecialchars((string)$profileLastSeenText, ENT_QUOTES, 'UTF-8')
    . (($profileLastSeenTimestamp ?? null) === null ? '' :
        '<time class="d-block small text-body-secondary" datetime="' . gmdate('c', $profileLastSeenTimestamp)
        . '" data-zonely-relative-time="' . $profileLastSeenTimestamp . '">'
        . htmlspecialchars((string)$profileLastSeenRelative, ENT_QUOTES, 'UTF-8') . '</time>')
PHP,
    ],
    'value_profileregisteredtext' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$profileRegisteredText, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_profilepageuserid' => [
        'kind' => 'echo',
        'code' => ' (int)$profilePageUserId; ',
    ],
    'if_has_getprofiles_info_trim_getprofiles_info_not_equal' => [
        'kind' => 'php',
        'code' => 'if (isset($getprofiles["info"]) && trim((string)$getprofiles["info"]) !== \'\'): ',
    ],
    'value_getprofiles_info' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["info"]; ',
    ],
    'end_has_getprofiles_info_trim_getprofiles_info_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_profilemessageavatar_source' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($profileMessageAvatar, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_canpostprofilemessage' => [
        'kind' => 'echo',
        'code' => ' $canPostProfileMessage ? \'\' : \'disabled\'; ',
    ],
    'value_canpostprofilemessage_primary' => [
        'kind' => 'echo',
        'code' => ' $canPostProfileMessage ? \'\' : \'disabled\'; ',
    ],
    'if_not_canpostprofilemessage' => [
        'kind' => 'php',
        'code' => 'if (!$canPostProfileMessage): ',
    ],
    'end_not_canpostprofilemessage' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_get_id_not_equal_get_action_equal_conversation' => [
        'kind' => 'php',
        'code' => 'elseif (get("id") !== null && (get("action") == "konusma")) : ',
    ],
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/requests/handle_insert_message\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_has_broadcasting' => [
        'kind' => 'php',
        'code' => 'if (isset($broadcasting)) : ',
    ],
    'value_broadcasting' => [
        'kind' => 'php',
        'code' => 'echo $broadcasting; ',
    ],
    'end_has_broadcasting' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'insertMessage\'); ',
    ],
    'elseif_get_id_not_equal_get_action_equal_conversation_thread' => [
        'kind' => 'php',
        'code' => 'elseif (get("id") !== null && (get("action") == "konusmada") && get("messageID") !== null) : ',
    ],
    'prepare_mvcfragmentvars_detail' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_check_message\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getcheckmessage_checktype_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getCheckMessage["checkType"] !== \'0\') : ',
    ],
    'end_getcheckmessage_checktype_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getcheckmessage_senderid_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'if ($getCheckMessage["senderID"] === $getAccount["id"]) : ',
    ],
    'if_getcheckmessage_checktype_equal' => [
        'kind' => 'php',
        'code' => 'if ($getCheckMessage["checkType"] === \'0\') : ',
    ],
    'prepare_mvcfragmentvars_item' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/requests/handle_update_downloads_issue\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'else_prepare_mvcfragmentvars_item' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_prepare_mvcfragmentvars_item' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getcheckmessage_checktype_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckmessage_title' => [
        'kind' => 'php',
        'code' => 'echo $getCheckMessage["title"]; ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl_primary' => [
        'kind' => 'php',
        'code' => '                                $uid            = $getCheckCreator["id"];
                                $avatarDisplay  = getUserAvatar($uid);
                                $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                                ',
    ],
    'value_avatardisplay' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarDisplay) ',
    ],
    'if_not_empty_avatarframeurl_primary' => [
        'kind' => 'php',
        'code' => 'if (!empty($avatarFrameUrl)): ',
    ],
    'value_avatarframeurl' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarFrameUrl) ',
    ],
    'end_not_empty_avatarframeurl_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_state' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_documentent_online_get_documentent_online\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_documententonline_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($documententOnline->rowCount() > 0): ',
    ],
    'value_getdocumententonline_created_kick_title' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(convertTime($getDocumententOnline[\'created_at\'])) ',
    ],
    'end_documententonline_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckcreator_id_user_id' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getCheckCreator["id"], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getcheckcreator_id' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeThree($getCheckCreator["id"]); ',
    ],
    'prepare_headerdisplay' => [
        'kind' => 'php',
        'code' => '                                    if (isset($getCheckCreator["header_background"])) {
                                        $headerDisplay = (\'/Files/Assets/img/profile-header/\' . $getCheckIssue["header_background"] . \'.\' . $getCheckIssue["header_background_type"]);
                                    } else {
                                        $headerDisplay = "https://i.hizliresim.com/ji4ua3c.png";
                                    }
                                    ',
    ],
    'prepare_mvcfragmentvars_content' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_profiles_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getprofiles_minecraft_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["minecraft"] == null) : ',
    ],
    'else_getprofiles_minecraft_equal' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_getprofiles_minecraft_data_src' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'end_getprofiles_minecraft_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckcreator_id_primary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeTwo($getCheckCreator["id"]); ',
    ],
    'if_getprofiles_instagram_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["instagram"] != null) : ',
    ],
    'value_getprofiles_instagram_url' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["instagram"]; ',
    ],
    'end_getprofiles_instagram_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_facebook_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["facebook"] != null) : ',
    ],
    'value_getprofiles_facebook_url' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["facebook"]; ',
    ],
    'end_getprofiles_facebook_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_twitter_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["twitter"] != null) : ',
    ],
    'value_getprofiles_twitter_url' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["twitter"]; ',
    ],
    'end_getprofiles_twitter_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckcreator_joined_at' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckCreator["katilimTarihi"], 2, false); ',
    ],
    'prepare_mvcfragmentvars_label' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_statistic_message_primary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_statisticmessage' => [
        'kind' => 'php',
        'code' => 'echo $statisticMessage->rowCount(); ',
    ],
    'if_getprofiles_location_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["location"] != null) : ',
    ],
    'value_getprofiles_location' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["location"]; ',
    ],
    'end_getprofiles_location_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_minecraft_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["minecraft"] != null) : ',
    ],
    'value_getprofiles_minecraft' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'value_getprofiles_minecraft_primary' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'end_getprofiles_minecraft_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_discord_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["discord"] != null) : ',
    ],
    'value_getprofiles_discord' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["discord"]; ',
    ],
    'end_getprofiles_discord_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckmessage_content' => [
        'kind' => 'php',
        'code' => 'echo $getCheckMessage["content"]; ',
    ],
    'value_getprofiles_signature' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["imza"]; ',
    ],
    'if_getcheckmessage_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getCheckMessage["updated_at"] != \'1000-01-01 00:00:00\') : ',
    ],
    'value_getcheckmessage_updated_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckMessage["updated_at"]); ',
    ],
    'end_getcheckmessage_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'request_messageid_data_id' => [
        'kind' => 'php',
        'code' => 'echo get("messageID"); ',
    ],
    'if_getcheckmessage_senderid_equal_getaccount_id_primary' => [
        'kind' => 'php',
        'code' => 'if ($getCheckMessage["senderID"] == $getAccount["id"]) : ',
    ],
    'request_messageid' => [
        'kind' => 'php',
        'code' => 'echo get("messageID"); ',
    ],
    'end_getcheckmessage_senderid_equal_getaccount_id_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_has_session_login' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login_primary' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'prepare_mvcfragmentvars_action' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_check_issue_messages\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_checkissuemessages_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($checkIssueMessages->rowCount() > 0) : ',
    ],
    'loop_checkissuemessages_as_getcheckissuemessages' => [
        'kind' => 'php',
        'code' => 'foreach ($checkIssueMessages as $getCheckIssueMessages) : ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl_tertiary' => [
        'kind' => 'php',
        'code' => '                                                $uid            = $getCheckIssueMessages[\'userid\'];
                                                $avatarDisplay  = getUserAvatar($uid);
                                                $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                                                ',
    ],
    'value_avatardisplay_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarDisplay) ',
    ],
    'if_not_empty_avatarframeurl_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!empty($avatarFrameUrl)): ',
    ],
    'value_avatarframeurl_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarFrameUrl) ',
    ],
    'end_not_empty_avatarframeurl_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_result' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_documentent_online_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_documententonline_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'if ($documententOnline->rowCount() > 0): ',
    ],
    'value_getdocumententonline_created_kick' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(convertTime($getDocumententOnline[\'created_at\'])) ',
    ],
    'end_documententonline_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckissuemessages_userid_user_id' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getCheckIssueMessages[\'userid\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getcheckissuemessages_userid' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeThree($getCheckIssueMessages["userid"]); ',
    ],
    'prepare_headerdisplay_primary' => [
        'kind' => 'php',
        'code' => '                                                    if (isset($getCheckIssueMessages["header_background"])) {
                                                        $headerDisplay = (\'/Files/Assets/img/profile-header/\' . $getCheckIssue["header_background"] . \'.\' . $getCheckIssue["header_background_type"]);
                                                    } else {
                                                        $headerDisplay = "https://i.hizliresim.com/ji4ua3c.png";
                                                    }
                                                    ',
    ],
    'prepare_mvcfragmentvars_fallback' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_profiles_getprofiles\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getprofiles_minecraft_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["minecraft"] == null) : ',
    ],
    'else_getprofiles_minecraft_equal_primary' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_getprofiles_minecraft_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'end_getprofiles_minecraft_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckissuemessages_userid_primary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeTwo($getCheckIssueMessages["userid"]); ',
    ],
    'if_getprofiles_instagram_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["instagram"] != null) : ',
    ],
    'value_getprofiles_instagram' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["instagram"]; ',
    ],
    'end_getprofiles_instagram_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_facebook_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["facebook"] != null) : ',
    ],
    'value_getprofiles_facebook' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["facebook"]; ',
    ],
    'end_getprofiles_facebook_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_twitter_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["twitter"] != null) : ',
    ],
    'value_getprofiles_twitter' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["twitter"]; ',
    ],
    'end_getprofiles_twitter_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckissuemessages_joined_at' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssueMessages["katilimTarihi"], 2, false); ',
    ],
    'prepare_mvcfragmentvars_next' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/data/load_statistic_message_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_statisticmessage_primary' => [
        'kind' => 'php',
        'code' => 'echo $statisticMessage->rowCount(); ',
    ],
    'if_getprofiles_location_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["location"] != null) : ',
    ],
    'value_getprofiles_location_primary' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["location"]; ',
    ],
    'end_getprofiles_location_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_minecraft_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["minecraft"] != null) : ',
    ],
    'value_getprofiles_minecraft_alternate' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'value_getprofiles_minecraft_detail' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'end_getprofiles_minecraft_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_discord_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["discord"] != null) : ',
    ],
    'value_getprofiles_discord_primary' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["discord"]; ',
    ],
    'end_getprofiles_discord_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckissuemessages_messagecontent' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssueMessages["messageContent"]; ',
    ],
    'value_getprofiles_signature_primary' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["imza"]; ',
    ],
    'if_getcheckissuemessages_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getCheckIssueMessages["updated_at"] != \'1000-01-01 00:00:00\') : ',
    ],
    'value_getcheckissuemessages_updated_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssueMessages["updated_at"]); ',
    ],
    'end_getcheckissuemessages_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login_tertiary' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'value_getcheckissuemessages_message_id_element_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssueMessages["mesajID"]; ',
    ],
    'if_getcheckissuemessages_userid_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'if ($getCheckIssueMessages["userid"] == $getAccount["id"]) : ',
    ],
    'value_getcheckissuemessages_message_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssueMessages["mesajID"]; ',
    ],
    'end_getcheckissuemessages_userid_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_has_session_login_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login_alternate' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'end_has_session_login_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_next' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_prepare_mvcfragmentvars_fallback' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'if_has_session_login_detail' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'prepare_verticalcolor_verticalheader_verticalbody_veriablesload' => [
        'kind' => 'php',
        'code' => '                                                $verticalColor = "light-info";
                                                $verticalHeader = _("Mesaj bulunamadı!");
                                                $verticalBody = _("Konuşmaya hiç mesaj gönderilmemiş hemen ilk mesajı sen gönder.");
                                                $veriablesLoad = (\'<div class="alert alert-dismissible bg-\' . $verticalColor . \' d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-white">\' . $verticalHeader . \'</h5> <span>\' . $verticalBody . \'</span> </div> </div>\');
                                                echo $veriablesLoad;
                                                ',
    ],
    'end_has_session_login_detail' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_fallback' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getcheckmessage_checktype_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getCheckMessage["checkType"] === \'0\') : ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl_alternate' => [
        'kind' => 'php',
        'code' => '                                                    $uid            = $getAccount[\'id\'];
                                                    $avatarDisplay  = getUserAvatar($uid);
                                                    $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                                                    ',
    ],
    'value_avatardisplay_tertiary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarDisplay) ',
    ],
    'if_not_empty_avatarframeurl_alternate' => [
        'kind' => 'php',
        'code' => 'if (!empty($avatarFrameUrl)): ',
    ],
    'value_avatarframeurl_tertiary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarFrameUrl) ',
    ],
    'end_not_empty_avatarframeurl_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_additional' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.user/requests/handle_issue_message\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_broadcastingmessage' => [
        'kind' => 'php',
        'code' => 'echo $broadcastingMessage; ',
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'issueMessage\'); ',
    ],
    'end_getcheckmessage_checktype_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_headerdisplay_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_result' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_primary' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_prepare_mvcfragmentvars_result' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_has_getseelecttableforuserslist_body_background_not_has_getseelecttableforuserslist' => [
        'kind' => 'php',
        'code' => 'if ((!isset($getSeelectTableForuserslist["body_background"])) && (!isset($getSeelectTableForuserslist["body_background_type"]))) : ',
    ],
    'else_not_has_getseelecttableforuserslist_body_background_not_has_getseelecttableforuserslist' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_getseelecttableforuserslist_body_background_getseelecttableforuserslist_body_background_type' => [
        'kind' => 'php',
        'code' => 'echo (\'/Files/Assets/img/profile-body/\' . $getSeelectTableForuserslist["body_background"] . \'.\' . $getSeelectTableForuserslist["body_background_type"]); ',
    ],
    'end_not_has_getseelecttableforuserslist_body_background_not_has_getseelecttableforuserslist' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'community_profile_open' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \Zonely\MVC\Services\CommunityPresentation::profileOpen((int)($_GET["id"]??0));
ZONELY_COMMUNITY_CODE
    ],
    'community_profile_close' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \Zonely\MVC\Services\CommunityPresentation::profileClose((int)($_GET["id"]??0));
ZONELY_COMMUNITY_CODE
    ],
];
