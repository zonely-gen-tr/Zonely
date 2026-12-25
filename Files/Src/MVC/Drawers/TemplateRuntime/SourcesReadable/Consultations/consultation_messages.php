<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "consultations");
ZONELY_DRAWER_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_zonely' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$zonely = $db->prepare("SELECT * FROM consultationsmessages WHERE id = ?");
    $zonely->execute(array(get("id")));
    $getCheckIssueMessages = $zonely->fetch();
ZONELY_DRAWER_CODE,
    ],
    'prepare_account_info' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$accountInfo = $db->prepare("SELECT * FROM userslist WHERE id = ?");
                        $accountInfo->execute(array($getCheckIssueMessages["userid"]));
                        $getAccountInfo = $accountInfo->fetch();
ZONELY_DRAWER_CODE,
    ],
    'value_account_info_nick' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(
                                                                                                                                                    !empty($getAccountInfo['nick'])
                                                                                                                                                        ? $getAccountInfo['nick']
                                                                                                                                                        : $getAccountInfo['subname'] . ' ' . limitedSubNames(strip_tags($getAccountInfo['lastname']), 1),
                                                                                                                                                    ENT_QUOTES,
                                                                                                                                                    'UTF-8'
                                                                                                                                                );
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_check_issue_messages_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getCheckIssueMessages["userid"];
ZONELY_DRAWER_CODE,
    ],
    'value_account_info_nick_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(
                                            !empty($getAccountInfo['nick'])
                                                ? $getAccountInfo['nick']
                                                : $getAccountInfo['subname'] . ' ' . limitedSubNames(strip_tags($getAccountInfo['lastname']), 1),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        );
ZONELY_DRAWER_CODE,
    ],
    'value_check_issue_messages_message' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getCheckIssueMessages["message"];
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'csrf_update_consultations_messages_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('updateConsultationsMessages');
ZONELY_DRAWER_CODE,
    ],
    'end_consultation_messages' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
