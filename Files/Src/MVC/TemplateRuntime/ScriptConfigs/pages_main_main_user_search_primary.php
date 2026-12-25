<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['profilepageuserid'] = mvc_script_normalize(((int)$profilePageUserId), true);
    $__config['json_profilemessageslisturl'] = mvc_script_normalize((json_encode($profileMessagesListUrl, JSON_UNESCAPED_SLASHES)), true);
    $__config['json_profilemessagescreateurl'] = mvc_script_normalize((json_encode($profileMessagesCreateUrl, JSON_UNESCAPED_SLASHES)), true);
    $__config['json_profilemessageslikeurl'] = mvc_script_normalize((json_encode($profileMessagesLikeUrl, JSON_UNESCAPED_SLASHES)), true);
    $__config['json_profilemessagesdeleteurl'] = mvc_script_normalize((json_encode($profileMessagesDeleteUrl, JSON_UNESCAPED_SLASHES)), true);
    $__config['canpostprofilemessage'] = mvc_script_normalize(($canPostProfileMessage ? 'true' : 'false'), true);
    $__config['profilemessageviewerid'] = mvc_script_normalize(((int)$profileMessageViewerId), true);
    $__config['canmanageprofilemessages'] = mvc_script_normalize(($canManageProfileMessages ? 'true' : 'false'), true);
    $__config['json_profilemessageavatar'] = mvc_script_normalize((json_encode($profileMessageAvatar, JSON_UNESCAPED_SLASHES)), true);
    return $__config;
};
