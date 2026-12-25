<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
if (!isset($getAccount["id"])) {
    load("/404");
}
ZONELY_DRAWER_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_check_message' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$checkMessage = $db->prepare("SELECT * FROM talk WHERE id = ?");
    $checkMessage->execute(array(get("id")));
    $getCheckMessage = $checkMessage->fetch();
ZONELY_DRAWER_CODE,
    ],
    'if_get_check_message_sender_id_get_account_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($getCheckMessage["senderID"] == $getAccount["id"]):
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_check_message_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getCheckMessage["title"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_check_message_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getCheckMessage["content"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('messageEditContent');
ZONELY_DRAWER_CODE,
    ],
    'end_user_chat_messages_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_user_chat_messages_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
