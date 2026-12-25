<?php

return [
    'render_support_requester' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($ticketOwnerId > 0) {
    $requesterName = htmlspecialchars((string) getUserName($ticketOwnerId), ENT_QUOTES, 'UTF-8', false);
    if ($requesterName !== '') {
        echo '<div class="support-ticket-requester"><img src="' . $ticketOwnerAvatar
            . '" width="28" height="28" alt=""><span>' . $requesterName . '</span></div>';
    }
}
ZONELY_DRAWER_CODE,
    ],
    'value_initial_support_message' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$message = trim((string) ($getSupport['message'] ?? ''));
if ($message !== '') {
    echo '<div class="p-4 rounded bg-light text-dark" data-initial-support-message data-zonely-element="message-text">'
        . nl2br(htmlspecialchars(strip_tags(str_ireplace(['<br>', '<br/>', '<br />'], "\n", $message)), ENT_QUOTES, 'UTF-8'))
        . '</div>';
}
ZONELY_DRAWER_CODE,
    ],
    'support_panel_attributes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!empty($zonelyStandaloneEditor)) {
    echo 'class="ze-support-drawer show"';
} else {
    echo <<<'DRAWER_ATTRIBUTES'
class="drawer drawer-end ze-support-drawer"
data-zonely-drawer="true" data-zonely-drawer-activate="true"
data-zonely-drawer-toggle="#drawer_supports_edit_button"
data-zonely-drawer-close="#drawer_supports_edit_close"
data-zonely-drawer-overlay="true"
data-zonely-drawer-width="{default:'350px', 'md': '800px'}"
DRAWER_ATTRIBUTES;
}
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "support");
ZONELY_DRAWER_CODE,
    ],
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (get("id")) :
ZONELY_DRAWER_CODE,
    ],
    'prepare_supports' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$supports = $db->prepare("SELECT S.*, SC.name as categoryName FROM supports S INNER JOIN supportcategories SC ON S.categoryID = SC.id WHERE S.id = ?");
    $supports->execute(array(get("id")));
    $getSupport = $supports->fetch();
    $ticketOwnerId = (int)$getSupport["userid"];
    $ticketOwnerAvatar = htmlspecialchars(getUserAvatar($ticketOwnerId));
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
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_support_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($getSupport["title"]);
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get('id');
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'prepare_support_answers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$supportAnswers = $db->query("SELECT * FROM supportanswers");
ZONELY_DRAWER_CODE,
    ],
    'if_support_answers_row_count_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($supportAnswers->rowCount() > 0) :
ZONELY_DRAWER_CODE,
    ],
    'loop_support_answers_as_get_support_answers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($supportAnswers as $getSupportAnswers) :
ZONELY_DRAWER_CODE,
    ],
    'value_support_answers_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlentities($getSupportAnswers["content"]);
ZONELY_DRAWER_CODE,
    ],
    'value_support_answers_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $getSupportAnswers["title"];
ZONELY_DRAWER_CODE,
    ],
    'end_loop_support_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'else_support_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else :
ZONELY_DRAWER_CODE,
    ],
    'end_support_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                        $csrf = new CSRF('csrf-sessions', 'csrf-token');
                        echo $csrf->input('updateSupports');
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'value_request_id_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'end_support_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
