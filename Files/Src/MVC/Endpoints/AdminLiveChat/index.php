<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__, 2) . '/Http/runtime.php';
require_once dirname(__DIR__, 2) . '/Admin/Support/DashboardPresentation.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

function zn_admin_chat_json($payload, $status = 200)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (empty($getAccount['id'])) {
    zn_admin_chat_json(['success' => false, 'message' => 'Oturum gerekli.'], 401);
}

try {
    if (!zonely_admin_endpoint_authorized($getAccount)) {
        zn_admin_chat_json(['success' => false, 'message' => \mvc_i18n_label('ui_af3381050a3ef4fa')], 403);
    }
    $db->exec("CREATE TABLE IF NOT EXISTS admin_live_chat_messages (id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, user_id BIGINT UNSIGNED NOT NULL, user_name VARCHAR(190) NOT NULL, message TEXT NULL, attachment_url TEXT NULL, created_at DATETIME NOT NULL, PRIMARY KEY (id), KEY idx_admin_live_chat_user (user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $db->exec("CREATE TABLE IF NOT EXISTS admin_live_chat_reads (user_id BIGINT UNSIGNED NOT NULL, last_message_id BIGINT UNSIGNED NOT NULL DEFAULT 0, updated_at DATETIME NOT NULL, PRIMARY KEY (user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $userId = (int) $getAccount['id'];
    $userName = '';
    foreach (['nick', 'username', 'userName', 'name', 'displayName', 'subname'] as $key) {
        if (!empty($getAccount[$key])) {
            $userName = trim((string) $getAccount[$key]);
            break;
        }
    }
    if ($userName === '')
        $userName = 'Yetkili #' . $userId;
    $action = isset($_POST['action']) ? strtolower(trim((string) $_POST['action'])) : 'fetch';

    if ($action === 'send') {
        $message = isset($_POST['message']) ? trim((string) $_POST['message']) : '';
        $attachment = isset($_POST['attachment']) ? trim((string) $_POST['attachment']) : '';
        if ($attachment !== '' && !preg_match('~^(?:/|https?://)~i', $attachment))
            $attachment = '';
        if ($message === '' && $attachment === '')
            zn_admin_chat_json(['success' => false], 422);
        if (function_exists('mb_substr')) {
            $message = mb_substr($message, 0, 2000, 'UTF-8');
        } elseif (function_exists('iconv_substr')) {
            $message = (string) iconv_substr($message, 0, 2000, 'UTF-8');
        } else {
            $message = substr($message, 0, 2000);
        }
        $insert = $db->prepare('INSERT INTO admin_live_chat_messages (user_id, user_name, message, attachment_url, created_at) VALUES (?, ?, ?, ?, ?)');
        $insert->execute([$userId, $userName, $message, $attachment, date('Y-m-d H:i:s')]);
        zn_admin_chat_json(['success' => true]);
    }

    if ($action === 'read') {
        $lastId = (int) $db->query('SELECT COALESCE(MAX(id), 0) FROM admin_live_chat_messages')->fetchColumn();
        $read = $db->prepare('INSERT INTO admin_live_chat_reads (user_id, last_message_id, updated_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE last_message_id = VALUES(last_message_id), updated_at = VALUES(updated_at)');
        $read->execute([$userId, $lastId, date('Y-m-d H:i:s')]);
        zn_admin_chat_json(['success' => true, 'last_message_id' => $lastId]);
    }

    $lastRead = 0;
    $readQuery = $db->prepare('SELECT last_message_id FROM admin_live_chat_reads WHERE user_id = ? LIMIT 1');
    $readQuery->execute([$userId]);
    $readValue = $readQuery->fetchColumn();
    if ($readValue !== false)
        $lastRead = (int) $readValue;

    $query = $db->query('SELECT id, user_id, user_name, message, attachment_url, created_at FROM admin_live_chat_messages ORDER BY id DESC LIMIT 60');
    $rows = $query ? array_reverse($query->fetchAll(PDO::FETCH_ASSOC)) : [];
    $rolesByUser = [];
    if ($rows) {
        $userIds = array_values(array_unique(array_map('intval', array_column($rows, 'user_id'))));
        $placeholders = implode(',', array_fill(0, count($userIds), '?'));
        $roleCatalog = zonely_admin_role_catalog($db);
        $roleQuery = $db->prepare("SELECT pl.userid, SUBSTRING(up.permission, 7) AS role_name
            FROM zonely_perms_players pl JOIN zonely_perms_user_permissions up ON up.uuid = pl.uuid
            WHERE pl.userid IN ($placeholders) AND up.permission LIKE 'group.%' AND up.value = 1
              AND (up.expiry = 0 OR up.expiry > UNIX_TIMESTAMP())");
        $roleQuery->execute($userIds);
        foreach ($roleQuery->fetchAll(PDO::FETCH_ASSOC) as $membership) {
            $role = $roleCatalog[(string) $membership['role_name']] ?? null;
            $memberId = (int) $membership['userid'];
            if (!$role || $role['default_role'])
                continue;
            if (!isset($rolesByUser[$memberId]) || $role['weight'] > $rolesByUser[$memberId]['weight']) {
                $rolesByUser[$memberId] = $role;
            }
        }
    }
    $messages = [];
    foreach ($rows as $row) {
        $messages[] = [
            'id' => (int) $row['id'],
            'user_id' => (int) $row['user_id'],
            'user_name' => (string) $row['user_name'],
            'role' => $rolesByUser[(int) $row['user_id']] ?? null,
            'message' => (string) $row['message'],
            'attachment_url' => (string) $row['attachment_url'],
            'created_at' => (string) $row['created_at'],
            'created_at_label' => date('d.m H:i', strtotime((string) $row['created_at'])),
            'is_mine' => (int) $row['user_id'] === $userId,
        ];
    }

    $unreadQuery = $db->prepare('SELECT COUNT(*) FROM admin_live_chat_messages WHERE id > ? AND user_id <> ?');
    $unreadQuery->execute([$lastRead, $userId]);
    zn_admin_chat_json(['success' => true, 'messages' => $messages, 'unread' => (int) $unreadQuery->fetchColumn()]);
} catch (Throwable $e) {
    error_log('[Zonely Admin Chat] ' . $e->getMessage());
    zn_admin_chat_json(['success' => false, 'message' => \mvc_i18n_label('ui_c26367c418906c7f')], 500);
}
