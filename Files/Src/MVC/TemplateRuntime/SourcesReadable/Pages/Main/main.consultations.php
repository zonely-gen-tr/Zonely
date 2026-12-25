<?php

return [
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.consultations.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'if_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'if (get("action") == "getAll"): ',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/count_consultationssections\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_not_empty_grouped' => [
        'kind' => 'php',
        'code' => 'if (!empty($grouped[0])): ',
    ],
    'loop_grouped_as_parent' => [
        'kind' => 'php',
        'code' => 'foreach ($grouped[0] as $parent): ',
    ],
    'value_parent_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($parent[\'name\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_not_empty_grouped_parent_id' => [
        'kind' => 'php',
        'code' => 'if (!empty($grouped[$parent[\'id\']])): ',
    ],
    'loop_parent_id_as_child' => [
        'kind' => 'php',
        'code' => 'foreach ($grouped[$parent[\'id\']] as $child): ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/count_consultations\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_child_slug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($child[\'slug\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_not_empty_child_image_id_not_empty_child' => [
        'kind' => 'php',
        'code' => 'if (!empty($child[\'image_id\']) && !empty($child[\'image_type\'])): ',
    ],
    'value_child_image_id_child_image_type_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($child[\'image_id\'] . \'.\' . $child[\'image_type\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_child_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($child[\'name\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'else_not_empty_child_image_id_not_empty_child' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_not_empty_child_image_id_not_empty_child' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_child_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($child[\'name\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_not_empty_child_content' => [
        'kind' => 'php',
        'code' => 'if (!empty($child[\'content\'])): ',
    ],
    'value_child_content' => [
        'kind' => 'echo',
        'code' => ' filteredContent($child[\'content\']); ',
    ],
    'value_child_content_excerpt' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(html_entity_decode(strip_tags((string)$child[\'content\']), ENT_QUOTES | ENT_HTML5, \'UTF-8\'), ENT_QUOTES | ENT_SUBSTITUTE, \'UTF-8\'); ',
    ],
    'end_not_empty_child_content' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_totaltopics' => [
        'kind' => 'echo',
        'code' => ' $totalTopics; ',
    ],
    'value_totalmessages' => [
        'kind' => 'echo',
        'code' => ' $totalMessages; ',
    ],
    'if_latest' => [
        'kind' => 'php',
        'code' => 'if ($latest): ',
    ],
    'prepare_latestuid_latestavatar_latestframe' => [
        'kind' => 'php',
        'code' => '                                                    $latestUid = (int)$latest[\'userid\'];
                                                    $latestAvatar = getUserAvatar($latestUid);
                                                    $latestFrame = getUserAvatarFrameUrl($latestUid) ?? \'\';
                                                    ',
    ],
    'value_child_slug' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($child[\'slug\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_latest_id_url' => [
        'kind' => 'echo',
        'code' => ' (int)$latest[\'id\']; ',
    ],
    'value_latest_slug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($latest[\'slug\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_latestavatar_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($latestAvatar, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_not_empty_latestframe' => [
        'kind' => 'php',
        'code' => 'if (!empty($latestFrame)): ',
    ],
    'value_latestframe_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($latestFrame, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_latestframe' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_latest_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(limitText(strip_tags($latest[\'name\']), 34), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_latestuid_user_id' => [
        'kind' => 'echo',
        'code' => ' $latestUid; ',
    ],
    'value_latestuid' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLink($latestUid); ',
    ],
    'value_latest_date' => [
        'kind' => 'echo',
        'code' => ' convertTime($latest[\'date\']); ',
    ],
    'else_latest' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_latest' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_parent_id_as_child' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_not_empty_grouped_parent_id' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_grouped_as_parent' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_grouped_as_parent' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])): ',
    ],
    'end_has_session_login' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_topusers' => [
        'kind' => 'php',
        'code' => 'if (!empty($topUsers)): ',
    ],
    'loop_topusers_as_index_user' => [
        'kind' => 'php',
        'code' => 'foreach ($topUsers as $index => $user): ',
    ],
    'prepare_uid_avatarurl_frameurl' => [
        'kind' => 'php',
        'code' => '                                    $uid = (int)$user[\'userid\'];
                                    $avatarUrl = getUserAvatar($uid);
                                    $frameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                                    ',
    ],
    'value_index' => [
        'kind' => 'echo',
        'code' => ' $index + 1; ',
    ],
    'value_avatarurl_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_not_empty_frameurl' => [
        'kind' => 'php',
        'code' => 'if (!empty($frameUrl)): ',
    ],
    'value_frameurl_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($frameUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_frameurl' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_uid_user_id' => [
        'kind' => 'echo',
        'code' => ' $uid; ',
    ],
    'value_uid' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLink($uid); ',
    ],
    'value_user_totalmessages' => [
        'kind' => 'echo',
        'code' => ' (int)$user[\'totalMessages\']; ',
    ],
    'end_topusers_as_index_user' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_not_empty_topusers' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_not_empty_topusers' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_totalissues' => [
        'kind' => 'echo',
        'code' => ' $totalIssues; ',
    ],
    'if_not_empty_latesttopics' => [
        'kind' => 'php',
        'code' => 'if (!empty($latestTopics)): ',
    ],
    'loop_latesttopics_as_topic' => [
        'kind' => 'php',
        'code' => 'foreach ($latestTopics as $topic): ',
    ],
    'prepare_uid_avatarurl_frameurl_primary' => [
        'kind' => 'php',
        'code' => '                                    $uid = (int)$topic[\'lastUserid\'];
                                    $avatarUrl = getUserAvatar($uid);
                                    $frameUrl = getUserAvatarFrameUrl($uid) ?? \'\';
                                    ',
    ],
    'value_topic_categoryslug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($topic[\'categorySlug\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_topic_issueid_url' => [
        'kind' => 'echo',
        'code' => ' (int)$topic[\'issueId\']; ',
    ],
    'value_topic_issueslug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($topic[\'issueSlug\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_avatarurl' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($avatarUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_not_empty_frameurl_primary' => [
        'kind' => 'php',
        'code' => 'if (!empty($frameUrl)): ',
    ],
    'value_frameurl' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($frameUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_frameurl_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_topic_issuetitle' => [
        'kind' => 'echo',
        'code' => ' emoji(limitText(strip_tags($topic[\'issueTitle\']), 48)); ',
    ],
    'value_topic_categoryname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($topic[\'categoryName\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_uid_primary' => [
        'kind' => 'echo',
        'code' => ' $uid; ',
    ],
    'value_uid_tertiary' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLink($uid); ',
    ],
    'value_topic_lastactivity' => [
        'kind' => 'echo',
        'code' => ' convertTime($topic[\'lastActivity\']); ',
    ],
    'value_topic_issueviews' => [
        'kind' => 'echo',
        'code' => ' (int)$topic[\'issueViews\']; ',
    ],
    'value_topic_msgcount' => [
        'kind' => 'echo',
        'code' => ' (int)$topic[\'msgCount\']; ',
    ],
    'end_latesttopics_as_topic' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_not_empty_latesttopics' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_not_empty_latesttopics' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_totalissues_primary' => [
        'kind' => 'echo',
        'code' => ' $totalIssues; ',
    ],
    'value_totalmsgs' => [
        'kind' => 'echo',
        'code' => ' $totalMsgs; ',
    ],
    'value_totalviews' => [
        'kind' => 'echo',
        'code' => ' $totalViews; ',
    ],
    'elseif_get_categories' => [
        'kind' => 'php',
        'code' => 'elseif (get("categories")): ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_suggestion_category\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_readdsuggestioncategory_name' => [
        'kind' => 'php',
        'code' => 'echo $readdSuggestionCategory["name"]; ',
    ],
    'if_has_session_login_primary' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'end_has_session_login_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_sidebar_sections_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_not_empty_sidebarselecttions' => [
        'kind' => 'php',
        'code' => 'if (!empty($sidebarSections)): ',
    ],
    'loop_sidebarselecttions_as_readsuggestioncategory' => [
        'kind' => 'php',
        'code' => 'foreach ($sidebarSections as $readSuggestionCategory): ',
    ],
    'value_readsuggestioncategory_slug_url' => [
        'kind' => 'php',
        'code' => 'echo $readSuggestionCategory["slug"]; ',
    ],
    'value_readsuggestioncategory_name' => [
        'kind' => 'php',
        'code' => 'echo $readSuggestionCategory["name"]; ',
    ],
    'end_sidebarselecttions_as_readsuggestioncategory' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_not_empty_sidebarselecttions' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_not_empty_sidebarselecttions' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_get_categoryslug_get_id_get_slug' => [
        'kind' => 'php',
        'code' => 'elseif (get("categoryslug") && get("id") && get("slug")): ',
    ],
    'prepare_mvcfragmentvars_detail' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/prepare/get_check_issue_csrf\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_checkissue_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($checkIssue->rowCount() > 0) : ',
    ],
    'if_not_has_cookie_consultationsissue_get_id' => [
        'kind' => 'php',
        'code' => 'if (!isset($_COOKIE[\'consultationsIssue-\' . get("id")])) : ',
    ],
    'prepare_mvcfragmentvars_item' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/increment_consultation_views\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'end_prepare_mvcfragmentvars_item' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_state' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/requests/handle_issue_message\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getcheckissue_name' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["name"]; ',
    ],
    'if_has_session_login_getcheckissue_userid_equal_getaccount' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"]) && $getCheckIssue["userid"] == $getAccount["id"]) : ',
    ],
    'request_id_data_id' => [
        'kind' => 'php',
        'code' => 'echo get("id"); ',
    ],
    'end_has_session_login_getcheckissue_userid_equal_getaccount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl' => [
        'kind' => 'php',
        'code' => '                                            $uid            = $getCheckIssue[\'userid\'];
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
    'prepare_mvcfragmentvars_content' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_documentent_online_secondary\', get_defined_vars());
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
    'value_getcheckissue_userid_user_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["userid"]; ',
    ],
    'value_getcheckissue_userid' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($getCheckIssue[\'userid\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getcheckissue_userid_primary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeThree($getCheckIssue["userid"]); ',
    ],
    'prepare_mvcfragmentvars_label' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_profiles_getprofiles\', get_defined_vars());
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
    'value_getcheckissue_userid_tertiary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeTwo($getCheckIssue["userid"]); ',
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
    'value_getcheckissue_joined_at' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssue["katilimTarihi"], 2, false); ',
    ],
    'prepare_mvcfragmentvars_action' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_statistic_message_primary\', get_defined_vars());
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
    'prepare_mvcfragmentvars_result' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_issue_messages\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_listissuemessages' => [
        'kind' => 'php',
        'code' => 'echo $listIssueMessages->rowCount(); ',
    ],
    'value_getcheckissue_views' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["views"]; ',
    ],
    'value_getcheckissue_content' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["content"]; ',
    ],
    'if_not_empty_getprofiles_signature' => [
        'kind' => 'php',
        'code' => 'if (!empty($getprofiles["imza"])): ',
    ],
    'value_getprofiles_signature' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["imza"]; ',
    ],
    'end_not_empty_getprofiles_signature' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getcheckissue_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getCheckIssue["updated_at"] != null) : ',
    ],
    'value_getcheckissue_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssue["created_at"]); ',
    ],
    'value_getcheckissue_updated_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssue["updated_at"]); ',
    ],
    'end_getcheckissue_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login_tertiary' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'value_getcheckissue_id_data_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["id"]; ',
    ],
    'value_getcheckissue_likes' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["likes"]; ',
    ],
    'value_getcheckissue_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["id"]; ',
    ],
    'value_getcheckissue_dislikes' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["dislikes"]; ',
    ],
    'end_has_session_login_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_fallback' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_check_issue_messages\', get_defined_vars());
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
    'prepare_uid_avatardisplay_avatarframeurl_primary' => [
        'kind' => 'php',
        'code' => '                                                    $uid            = $getCheckIssueMessages[\'userid\'];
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
    'prepare_mvcfragmentvars_next' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_documentent_online_get_documentent_online\', get_defined_vars());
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
    'prepare_headerdisplay' => [
        'kind' => 'php',
        'code' => '                                                        if (isset($getCheckIssueMessages["header_background"])) {
                                                            $headerDisplay = (\'/Files/Assets/img/profile-header/\' . $getCheckIssue["header_background"] . \'.\' . $getCheckIssue["header_background_type"]);
                                                        } else {
                                                            $headerDisplay = "https://i.hizliresim.com/ji4ua3c.png";
                                                        }
                                                        ',
    ],
    'prepare_mvcfragmentvars_additional' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_profiles_secondary\', get_defined_vars());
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
    'prepare_mvcfragmentvars_extended' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.consultations/data/load_statistic_message_prepare_extended\', get_defined_vars());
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
    'value_getcheckissuemessages_message' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssueMessages["message"]; ',
    ],
    'value_getprofiles_signature_primary' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["imza"]; ',
    ],
    'if_getcheckissuemessages_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getCheckIssueMessages["updated_at"] != null) : ',
    ],
    'value_getcheckissuemessages_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssueMessages["created_at"]); ',
    ],
    'value_getcheckissuemessages_updated_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssueMessages["updated_at"]); ',
    ],
    'end_getcheckissuemessages_updated_kick_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login_alternate' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'if_getcheckissuemessages_userid_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'if ($getCheckIssueMessages["userid"] == $getAccount["id"]) : ',
    ],
    'value_getcheckissuemessages_message_id_data_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssueMessages["mesajID"]; ',
    ],
    'end_getcheckissuemessages_userid_equal_getaccount_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_has_session_login_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_extended' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_prepare_mvcfragmentvars_additional' => [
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
                                                $verticalBody = _("İstişareye hiç mesaj gönderilmemiş hemen ilk mesajı sen gönder.");
                                                $veriablesLoad = (\'<div class="alert alert-dismissible bg-\' . $verticalColor . \' d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">\' . $verticalHeader . \'</h5> <span>\' . $verticalBody . \'</span> </div> </div>\');
                                                echo $veriablesLoad;
                                                ',
    ],
    'end_has_session_login_detail' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_additional' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_has_session_login_item' => [
        'kind' => 'php',
        'code' => 'if (isset($_SESSION["login"])) : ',
    ],
    'prepare_uid_avatardisplay_avatarframeurl_tertiary' => [
        'kind' => 'php',
        'code' => '                                                    $uid            = $getAccount[\'id\'];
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
    'value_broadcastingmessage' => [
        'kind' => 'php',
        'code' => 'echo $broadcastingMessage; ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'issueMessage\'); ',
    ],
    'else_has_session_login_item' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'prepare_verticalcolor_verticalheader_verticalbody_veriablesload_primary' => [
        'kind' => 'php',
        'code' => '                                            $verticalColor = "danger";
                                            $verticalHeader = _("Giriş Yapılmalı!");
                                            $verticalBody = _("Mesaj gönderebilmek için giriş yapmanız gerekmektedir.");
                                            $veriablesLoad = (\'<div class="alert alert-dismissible bg-\' . $verticalColor . \' d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column pe-0 pe-sm-10"> <h5 class="mb-1 text-body">\' . $verticalHeader . \'</h5> <span>\' . $verticalBody . \'</span> </div> </div>\');
                                            echo $veriablesLoad;
                                            ',
    ],
    'end_has_session_login_item' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_headerdisplay' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_next' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'run_go' => [
        'kind' => 'php',
        'code' => 'go("/404"); ',
    ],
    'end_prepare_mvcfragmentvars_next' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
