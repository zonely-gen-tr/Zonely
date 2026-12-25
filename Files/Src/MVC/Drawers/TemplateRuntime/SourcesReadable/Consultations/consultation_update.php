<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'if_messages_only' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (isset($_GET['messages_only']) && (string) $_GET['messages_only'] === '1') :
ZONELY_MVC_CODE,
    ],
    'else_messages_only' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'end_if_messages_only' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$product = $db->prepare("SELECT * FROM consultations WHERE id = ?");
    $product->execute(array(get("id")));
    $getNotifications = $product->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["name"];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications["content"];
ZONELY_MVC_CODE,
    ],
    'render_topic_messages' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$topicId = (int) get('id');
$topicCountStmt = $db->prepare('SELECT COUNT(*) FROM consultationsmessages WHERE consultationsid = ?');
$topicCountStmt->execute(array($topicId));
$topicCount = (int) $topicCountStmt->fetchColumn();
$topicPageSize = 10;
$topicPages = max(1, (int) ceil($topicCount / $topicPageSize));
$topicPage = min($topicPages, max(1, (int) ($_GET['page'] ?? 1)));
$topicMessagesStmt = $db->prepare('SELECT cm.*, u.nick, u.subname, u.lastname FROM consultationsmessages cm LEFT JOIN userslist u ON u.id = cm.userid WHERE cm.consultationsid = :topic_id ORDER BY cm.id DESC LIMIT :page_size OFFSET :page_offset');
$topicMessagesStmt->bindValue(':topic_id', $topicId, PDO::PARAM_INT);
$topicMessagesStmt->bindValue(':page_size', $topicPageSize, PDO::PARAM_INT);
$topicMessagesStmt->bindValue(':page_offset', ($topicPage - 1) * $topicPageSize, PDO::PARAM_INT);
$topicMessagesStmt->execute();
$topicMessages = $topicMessagesStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
echo '<span hidden data-ze-sublist-meta data-page="' . $topicPage . '" data-pages="' . $topicPages . '" data-total="' . $topicCount . '"></span>';

if (!$topicMessages) {
    echo '<div class="ze-topic-message-empty"><i data-feather="message-square"></i><strong>Henüz mesaj yok</strong><small>Bu konu için gönderilmiş bir mesaj bulunmuyor.</small></div>';
} else {
    echo '<div class="ze-topic-message-list">';
    foreach ($topicMessages as $topicMessage) {
        $messageId = (int)($topicMessage['id'] ?? 0);
        $userName = trim((string)($topicMessage['nick'] ?? ''));
        if ($userName === '') {
            $userName = trim((string)($topicMessage['subname'] ?? '') . ' ' . (string)($topicMessage['lastname'] ?? ''));
        }
        if ($userName === '') $userName = 'Kullanıcı #' . (int)($topicMessage['userid'] ?? 0);
        $createdAt = htmlspecialchars((string)($topicMessage['created_at'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeName = htmlspecialchars($userName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $messageHtml = filteredContent((string)($topicMessage['message'] ?? ''));
        echo '<article class="ze-topic-message-card" data-message-id="' . $messageId . '">';
        echo '<div class="ze-topic-message-main"><div class="ze-topic-message-head"><strong>' . $safeName . '</strong><span>' . $createdAt . '</span></div><div class="ze-topic-message-content">' . $messageHtml . '</div></div>';
        echo '<button type="button" class="btn btn-sm btn-icon btn-light ze-consultation-message-edit" data-id="' . $messageId . '" title="Mesajı düzenle" aria-label="Mesajı düzenle"><i data-feather="edit-3"></i></button>';
        echo '</article>';
    }
    echo '</div>';
}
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
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateConsultations');
ZONELY_MVC_CODE,
    ],
    'end_if_consultation_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
