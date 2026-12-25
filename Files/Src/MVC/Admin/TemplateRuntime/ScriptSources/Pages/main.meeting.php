<?php

return [
    'value_meeting_endpoints' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($meetingEndpoints, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_site_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($siteKey, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_meeting_csrf_token' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($meetingCsrfToken, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_current_user_id_js' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($currentUserIdJs, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_current_user_dn_js' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($currentUserDnJs, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'value_current_avatar_js' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($currentAvatarJs, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
];
