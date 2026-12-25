<?php

declare(strict_types=1);

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/AuditLogService.php';

use Zonely\MVC\Services\AuditLogService;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
try {
    if (!AuditLogService::authorized()) {
        http_response_code(403);
        throw new RuntimeException(\mvc_i18n_label('ui_33060f8bf429d52f'));
    }
    $action = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'list';
    if (!in_array($action, ['list', 'details'], true)) {
        http_response_code(404);
        throw new RuntimeException(\mvc_i18n_label('ui_8feded5ece21bdfc'));
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        throw new RuntimeException(\mvc_i18n_label('ui_3264285ecd6e3f38'));
    }
    $service = AuditLogService::runtime();
    switch ($action) {
        case 'list':
            $result = $service->listing($_GET);
            break;
        case 'details':
            $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
            if (!$id || $id < 1)
                throw new InvalidArgumentException(\mvc_i18n_label('ui_36c3555097b6bcda'));
            $result = ['record' => $service->details((string) ($_GET['source'] ?? 'current'), $id)];
            break;
    }
    echo json_encode(['status' => 'success'] + $result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException|JsonException $e) {
    if (http_response_code() < 400)
        http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (OutOfBoundsException $e) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if (http_response_code() < 400)
        http_response_code(500);
    error_log('[Audit API] ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => http_response_code() >= 500 ? \mvc_i18n_label('ui_feeec69b8aaed8da') : $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
