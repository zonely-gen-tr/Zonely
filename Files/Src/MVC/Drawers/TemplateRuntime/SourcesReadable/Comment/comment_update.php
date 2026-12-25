<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM broadcastscomments WHERE id = ? LIMIT 1");
    $product->execute(array((int)get("id")));
    $getSupport = $product->fetch(PDO::FETCH_ASSOC);
    if (!$getSupport) { http_response_code(404); return; }
    $product = $db->prepare("SELECT * FROM broadcasts WHERE id = ? LIMIT 1");
    $product->execute(array((int)($getSupport['broadcastsID'] ?? 0)));
    $getBroadcasts = $product->fetch(PDO::FETCH_ASSOC) ?: array('title' => '');
    $getBroadcastsComment = $getSupport;
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_support' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo convertTime($getSupport["created_at"]);
ZONELY_MVC_CODE,
    ],
    'if_get_support_status_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSupport["status"] == 0) :
ZONELY_MVC_CODE,
    ],
    'else_comment_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_comment_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_broadcasts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getBroadcasts["title"];
ZONELY_MVC_CODE,
    ],
    'prepare_avatar_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$messageClass = 'start';
                        $firstMessageHtml = '';
                        $avatarHtml = getUserAvatarOnline($getSupport['userid']);
                        $firstMessageHtml .= '<div class="d-flex justify-content-' . $messageClass . ' mb-10" data-message-id="' . $getSupport['id'] . '">';
                        $firstMessageHtml .= '<div class="d-flex flex-column align-items-' . $messageClass . '">';
                        $firstMessageHtml .= '<div class="d-flex align-items-center mb-2">';
                        $firstMessageHtml .= $avatarHtml . '<div class="d-flex align-items-center align-middle">';
                        $firstMessageHtml .= '<span data-zonely-menu-trigger="click" data-zonely-menu-placement="bottom-end" data-user-id="' . $getSupport["userid"] . '" class="user-span text-dark text-hover-primary">' . getUserProfileLinkPermed($getSupport["userid"]) . '</span>';
                        $firstMessageHtml .= '<p class="text-muted fs-7 mt-5" style="margin-left:20px;">' . convertTime($getSupport['created_at'], 2, true) . '</p>';
                        $firstMessageHtml .= '</div>';
                        $firstMessageHtml .= '</div>';
                        $firstMessageHtml .= '<div class="p-5 rounded bg-light-info text-white fw-semibold mw-lg-400px text-start" data-zonely-element="message-text">';
                        $firstMessageHtml .= emoji($getSupport['message']);
                        $firstMessageHtml .= '</div>';
                        $firstMessageHtml .= '</div>';
                        $firstMessageHtml .= '</div>';
                        echo $firstMessageHtml;
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!isset($csrf) || !($csrf instanceof CSRF)) {
                        if (!class_exists('CSRF', false)) require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
                        $csrf = $GLOBALS['csrf'] ?? new CSRF('csrf-sessions', 'csrf-token');
                    }
                    echo $csrf->input('updateComments');
ZONELY_MVC_CODE,
    ],
    'if_get_broadcasts_comment_status_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getBroadcastsComment["status"] == 0) :
ZONELY_MVC_CODE,
    ],
    'else_comment_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_comment_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_if_comment_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
