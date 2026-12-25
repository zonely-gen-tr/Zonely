<?php

declare(strict_types=1);

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/XFeedService.php';

use Zonely\MVC\Services\XFeedService;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        throw new RuntimeException();
    }
    $account = XFeedService::account(is_string($_GET['account'] ?? null) ? $_GET['account'] : '');
    if (!XFeedService::allowed($account)) {
        http_response_code(404);
        throw new RuntimeException();
    }
    if (session_status() === PHP_SESSION_ACTIVE)
        session_write_close();
    $feed = XFeedService::data($account);
    header('Cache-Control: public, max-age=30');
    echo json_encode(['status' => 'success', 'feed' => $feed], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    if ($e instanceof InvalidArgumentException && http_response_code() < 400)
        http_response_code(404);
    if (http_response_code() < 400)
        http_response_code(503);
    header('Cache-Control: no-store');
    echo json_encode(['status' => 'error', 'message' => \mvc_i18n_label('ui_462e7aed938f8452')]);
}
