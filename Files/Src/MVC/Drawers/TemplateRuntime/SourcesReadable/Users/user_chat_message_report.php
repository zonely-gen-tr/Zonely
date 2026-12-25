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
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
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
                    echo $csrf->input('reportMessages');
ZONELY_DRAWER_CODE,
    ],
    'end_user_chat_message_report' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_report_category_insult' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo 'Hakaret';
ZONELY_DRAWER_CODE,
    ],
    'value_report_category_spam' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo 'Spam Kullanımı';
ZONELY_DRAWER_CODE,
    ],
    'value_report_category_flood' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo 'Flood Kullanımı';
ZONELY_DRAWER_CODE,
    ],
    'value_report_category_other' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo 'Diğer';
ZONELY_DRAWER_CODE,
    ],
];
