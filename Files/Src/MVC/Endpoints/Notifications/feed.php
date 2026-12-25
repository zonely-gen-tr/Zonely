<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

function zonely_notification_feed(PDO $db, array $account, array $settings, string $kind, bool $markRead): array
{
    $inbox = $kind === 'sender';
    $table = $inbox ? 'inbox' : 'notifications';
    $readTable = $inbox ? 'mailer' : 'reader';
    $foreignKey = $inbox ? 'inboxID' : 'notificationID';
    $userId = (int) $account['id'];
    $since = (string) ($account['created_at'] ?? '1970-01-01 00:00:00');
    $audience = '(N.sendID = ? OR N.sendID = 0) AND N.created_at > ?';
    if ($markRead) {
        $mark = $db->prepare("INSERT INTO {$readTable} (userid, {$foreignKey}, status, created_at)
            SELECT ?, N.id, 1, ? FROM {$table} N WHERE {$audience}
            AND NOT EXISTS (SELECT 1 FROM {$readTable} R WHERE R.{$foreignKey} = N.id AND R.userid = ?)");
        $mark->execute([$userId, date('Y-m-d H:i:s'), $userId, $since, $userId]);
    }
    $list = $db->prepare("SELECT N.* FROM {$table} N WHERE {$audience} ORDER BY N.id DESC LIMIT 5");
    $list->execute([$userId, $since]);
    $rows = $list->fetchAll(PDO::FETCH_ASSOC);
    $unread = $db->prepare("SELECT COUNT(*) FROM {$table} N WHERE {$audience}
        AND NOT EXISTS (SELECT 1 FROM {$readTable} R WHERE R.{$foreignKey} = N.id AND R.userid = ?)");
    $unread->execute([$userId, $since, $userId]);
    $escape = static function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };
    $logo = '/Files/Assets/img/favicon/' . ($settings['favicon'] ?? '') . '.' . ($settings['faviconType'] ?? 'png');
    $html = '';
    foreach ($rows as $row) {
        $href = trim((string) ($row['baglanti'] ?? ''));
        if ($href === '' || preg_match('~^(?:javascript|data|vbscript):~i', $href))
            $href = '#';
        $attrs = 'href="' . $escape($href) . '"';
        if ($inbox && !empty($row['supportID']))
            $attrs = 'href="#" data-id="' . (int) $row['supportID'] . '"';
        $class = 'menu-link px-4 py-3' . ($inbox && !empty($row['supportID']) ? ' edit-supports-notification' : '');
        $date = function_exists('convertTime') ? convertTime($row['created_at']) : $row['created_at'];
        $html .= '<a ' . $attrs . ' class="' . $class . '"><div class="symbol symbol-35px shadow"><img src="'
            . $escape($logo) . '" alt=""></div><div class="ps-4"><span class="menu-title fw-bold">'
            . $escape($row['title'] ?? '') . '</span><span class="text-muted d-block fs-7">'
            . $escape($date) . '</span></div></a>';
    }
    if (!$rows)
        $html = '<li class="text-center"><span>' . $escape($inbox ? _('Gelen kutunuz boş!') : _('Bildirimleriniz bulunamadı!')) . '</span></li>';
    return [$kind => $html, 'unseen_' . $kind => (int) $unread->fetchColumn()];
}

function zonely_notification_respond(string $kind): void
{
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    $account = $GLOBALS['getAccount'] ?? [];
    if (empty($account['id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Oturum gerekli.']);
        return;
    }
    if (session_status() === PHP_SESSION_ACTIVE)
        session_write_close();
    try {
        $data = zonely_notification_feed($GLOBALS['db'], $account, $GLOBALS['getSettings'] ?? [], $kind, !empty($_POST['view']));
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } catch (Throwable $error) {
        $ref = bin2hex(random_bytes(6));
        error_log('[Zonely notifications] ref=' . $ref . ' kind=' . $kind . ': ' . (string) $error);
        http_response_code(500);
        header('X-Zonely-Error-Ref: ' . $ref);
        echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_8d9a1000159d33bc'), 'error_ref' => $ref], JSON_UNESCAPED_UNICODE);
    }
}
