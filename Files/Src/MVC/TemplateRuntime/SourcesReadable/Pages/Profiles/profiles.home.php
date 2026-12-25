<?php

return [
 'render_profile_layout'=>['kind'=>'php','code'=>"require __ROOT__.'/Files/Src/MVC/Views/Community/profile-layout.php';"],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.home/prepare/csrf_header_display\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_uid_avatardisplay_avatarframeurl_profileemail_profilecreatedat_profilelastlogin' => [
        'kind' => 'php',
        'code' => '        $uid = $getAccount[\'id\'];
        $avatarDisplay = getUserAvatar($uid);
        $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? \'\';

        $profileEmail = trim((string)($getAccount[\'email\'] ?? \'\'));
        $profileCreatedAt = !empty($getAccount[\'created_at\'])
            ? convertTime($getAccount[\'created_at\'], 2, true)
            : \'-\';
        $profileLastLogin = !empty($getAccount[\'lastlogin\'])
            ? convertTime($getAccount[\'lastlogin\'], 2, true)
            : \'-\';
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
    'value_uid' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeThree($uid); ',
    ],
    'value_uid_primary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeTwo($uid); ',
    ],
    'value_getsettings_cashname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$getSettings["cashName"], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getaccount_credit' => [
        'kind' => 'echo',
        'code' => ' number_format((float)$getAccount["credit"], 2, ",", ".") ',
    ],
    'value_profileemail' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($profileEmail !== \'\' ? $profileEmail : \'-\', ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_profilecreatedat' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($profileCreatedAt, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_profilelastlogin' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($profileLastLogin, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.home/data/count_userssesions\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Profiles/profiles.home/data/load_buyer_permission\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getbuyerpermission_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($getBuyerPermission->rowCount() > 0) : ',
    ],
    'else_getbuyerpermission_rowcount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_getbuyerpermission_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_get_action_equal_notifications' => [
        'kind' => 'php',
        'code' => 'if (get("action") == "bildirimler") : ',
    ],
    'elseif_get_action_equal_conversations' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == "konusmalar") : ',
    ],
    'else_get_action_equal_notifications' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_getsettings_cashname_primary' => [
        'kind' => 'echo',
        'code' => ' $getSettings["cashName"]; ',
    ],
    'end_get_action_equal_notifications' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'community_profile_open' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \Zonely\MVC\Services\CommunityPresentation::profileOpen((int)($getAccount["id"]??0));
ZONELY_COMMUNITY_CODE
    ],
    'community_profile_close' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \Zonely\MVC\Services\CommunityPresentation::profileClose((int)($getAccount["id"]??0));
ZONELY_COMMUNITY_CODE
    ],
    'community_own_profile_tab'=>['kind'=>'php','code'=>"require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \\Zonely\\MVC\\Services\\CommunityPresentation::ownProfileTab();"],
    'community_own_profile_panel'=>['kind'=>'php','code'=>"require_once __ROOT__.'/Files/Src/MVC/Services/CommunityPresentation.php'; \\Zonely\\MVC\\Services\\CommunityPresentation::ownProfilePanel();"],
];
