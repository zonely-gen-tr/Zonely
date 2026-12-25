<?php

return [
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('updateAppeals');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "appeals");
ZONELY_DRAWER_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_answer_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$answer_id = filter_var(get('id'), FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
$entry = false;
$qa = array();
if ($answer_id !== false) {

    $stmt = $db->prepare("SELECT aa.*, u.nick, u.subname, u.lastname, a.title AS form_title, a.description, a.allow_reapply
                      FROM appeal_answers aa
                      LEFT JOIN userslist u ON u.id = aa.userid
                      LEFT JOIN appeals a ON a.id = aa.appeal_id
                      WHERE aa.id = ?");
    $stmt->execute([$answer_id]);
    $entry = $stmt->fetch(PDO::FETCH_ASSOC);
}
if ($entry) {
    $stmt = $db->prepare("SELECT aq.question, aq.id AS question_id, aa.answer
                      FROM appeal_answers aa
                      INNER JOIN appeal_questions aq ON aq.id = aa.question_id
                      WHERE aa.appeal_id = ? AND aa.userid = ?
                      ORDER BY aq.row_order ASC, aq.id ASC");
    $stmt->execute([$entry["appeal_id"], $entry["userid"]]);
    $qa = $stmt->fetchAll(PDO::FETCH_ASSOC);

    switch ($entry["status"]) {
        case "approved":
            $statusBadge = '<span class="badge badge-light-success">' . _('Onaylandı') . '</span>';
            break;
        case "rejected":
            $statusBadge = '<span class="badge badge-light-danger">' . _('Reddedildi') . '</span>';
            break;
        default:
            $statusBadge = '<span class="badge badge-light-warning">' . _('Onay Bekliyor') . '</span>';
    }
}
ZONELY_DRAWER_CODE,
    ],
    'if_entry_exists' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($entry):
ZONELY_DRAWER_CODE,
    ],
    'else_entry_exists' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'end_entry_exists' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_entry_nick' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(
                                                                    !empty($entry['nick'])
                                                                        ? $entry['nick']
                                                                        : $entry['subname'] . ' ' . $entry['lastname'],
                                                                    ENT_QUOTES,
                                                                    'UTF-8'
                                                                );
ZONELY_DRAWER_CODE,
    ],
    'value_entry_form_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($entry["form_title"]);
ZONELY_DRAWER_CODE,
    ],
    'value_status_badge' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $statusBadge;
ZONELY_DRAWER_CODE,
    ],
    'value_entry_created_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$createdAt = (string) ($entry['created_at'] ?? '');
if ($createdAt !== '' && function_exists('convertTime')) {
    echo convertTime($createdAt, 2, true);
} elseif ($createdAt !== '') {
    $timestamp = strtotime($createdAt);
    echo htmlspecialchars($timestamp === false ? $createdAt : date('d.m.Y H:i', $timestamp), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
} else {
    echo '-';
}
ZONELY_DRAWER_CODE,
    ],
    'loop_qa_as_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($qa as $item):
ZONELY_DRAWER_CODE,
    ],
    'value_item_question' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($item["question"]);
ZONELY_DRAWER_CODE,
    ],
    'value_item_answer' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo nl2br(htmlspecialchars($item["answer"]));
ZONELY_DRAWER_CODE,
    ],
    'end_loop_appeal_object_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'value_support_category_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($entry['reason'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)($entry['appeal_id'] ?? 0);
ZONELY_DRAWER_CODE,
    ],
    'value_entry_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $entry["id"];
ZONELY_DRAWER_CODE,
    ],
    'value_entry_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $entry["id"];
ZONELY_DRAWER_CODE,
    ],
    'end_appeal_object_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
