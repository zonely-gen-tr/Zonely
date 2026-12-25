<?php

return [
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["favicon"] . '.' . $getSettings["faviconType"];
ZONELY_MVC_CODE,
    ],
    'if_addons_tebex_store_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons['tebexStoreStatus'] == 1):
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_addons_shopier_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif ($addons['shopierStatus'] == 1):
ZONELY_MVC_CODE,
    ],
    'else_admin_sidebar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_admin_sidebar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_in_array_email_json_decode_get_merged_permissions_get_admin_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (in_array("mail", zonely_admin_navigation_permissions($getAdmin["id"]))):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_sidebar_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_sidebar_account_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$sidebarAccountName = htmlspecialchars(
                !empty($getAccount['nick'])
                    ? $getAccount['nick']
                    : $getAccount['subname'] . ' ' . limitedSubNames(strip_tags($getAccount['lastname']), 1),
                ENT_QUOTES,
                'UTF-8'
            );
ZONELY_MVC_CODE,
    ],
    'value_get_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserAvatarOnlineDefault($getAccount["id"]);
ZONELY_MVC_CODE,
    ],
    'value_sidebar_account_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sidebarAccountName;
ZONELY_MVC_CODE,
    ],
    'prepare_uid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$uid            = $getAccount['id'];
                            $avatarDisplay  = getUserAvatar($uid);
                            $avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? '';
ZONELY_MVC_CODE,
    ],
    'value_avatar_display' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($avatarDisplay);
ZONELY_MVC_CODE,
    ],
    'if_empty_avatar_frame_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($avatarFrameUrl)):
ZONELY_MVC_CODE,
    ],
    'value_avatar_frame_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($avatarFrameUrl);
ZONELY_MVC_CODE,
    ],
    'end_if_admin_sidebar_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_sidebar_account_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sidebarAccountName;
ZONELY_MVC_CODE,
    ],
];
