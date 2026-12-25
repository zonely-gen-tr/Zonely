<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__, 2) . '/Http/runtime.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

try {
    if (empty($getAccount['id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Oturum gerekli.']);
        exit;
    }
    if (!zonely_admin_endpoint_authorized($getAccount)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_af3381050a3ef4fa')], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $today = new DateTimeImmutable('today');
    $end = $today;
    $start = $today->modify('-29 days');
    foreach (['start', 'end'] as $key) {
        if (!isset($_GET[$key]) || $_GET[$key] === '')
            continue;
        $raw = (string) $_GET[$key];
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
        if (!$date || $date->format('Y-m-d') !== $raw) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_fd2aed1f9eb8ed90')], JSON_UNESCAPED_UNICODE);
            exit;
        }
        if ($key === 'start')
            $start = $date;
        else
            $end = $date;
    }
    if ($start > $end) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_64c4a5fd698e9948')], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $start = max($start, $end->modify('-139 days'));
    $until = $end->modify('+1 day');
    $stmt = $db->prepare('SELECT DATE(created_at) AS day, COUNT(*) AS registrations
        FROM userslist WHERE created_at >= ? AND created_at < ?
        GROUP BY DATE(created_at)');
    $stmt->execute([$start->format('Y-m-d'), $until->format('Y-m-d')]);
    $byDay = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $byDay[(string) $row['day']] = (int) $row['registrations'];
    }

    $labels = [];
    $registrations = [];
    $totalNew = 0;
    for ($day = $start; $day < $until; $day = $day->modify('+1 day')) {
        $key = $day->format('Y-m-d');
        $count = $byDay[$key] ?? 0;
        $labels[] = $key;
        $registrations[] = $count;
        $totalNew += $count;
    }

    $totalUsers = (int) $db->query('SELECT COUNT(*) FROM userslist')->fetchColumn();
    echo json_encode([
        'success' => true,
        'registration_only' => true,
        'login_available' => false,
        'total_users' => $totalUsers,
        'new_users' => $totalNew,
        'labels' => $labels,
        'registrations' => $registrations,
        'logins' => [],
        'unique_logins' => [],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $error) {
    error_log('[Zonely Admin Auth Activity] ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => \mvc_i18n_label('ui_1c2de5ef2f1897db')], JSON_UNESCAPED_UNICODE);
}
