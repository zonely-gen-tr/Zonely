<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/TreasHostingService.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
try {
    if (!\Zonely\MVC\Services\TreasHostingService::authorized($GLOBALS['getAccount'] ?? [])) {
        http_response_code(403);
        throw new \RuntimeException(\mvc_i18n_label('ui_3bfc81c61385daa6'));
    }
    $action = (string) ($_GET['action'] ?? 'status');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $write = in_array($action, ['connect', 'disconnect', 'manage'], true);
    if (($write && $method !== 'POST') || (!$write && $method !== 'GET')) {
        http_response_code(405);
        header('Allow: ' . ($write ? 'POST' : 'GET'));
        throw new \RuntimeException(\mvc_i18n_label('ui_3264285ecd6e3f38'));
    }
    if ($write) {
        if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 4096) {
            http_response_code(413);
            throw new \RuntimeException(\mvc_i18n_label('ui_a1314570212ca38f'));
        }
        $body = json_decode(file_get_contents('php://input'), true);
        if (!is_array($body) || !is_string($body['csrf'] ?? null) || empty($_SESSION['treas_csrf']) || !hash_equals($_SESSION['treas_csrf'], $body['csrf'])) {
            http_response_code(403);
            throw new \RuntimeException(\mvc_i18n_label('ui_d21bd64615bfc79f'));
        }
    }
    $_SESSION['treas_csrf'] = $_SESSION['treas_csrf'] ?? bin2hex(random_bytes(24));
    $service = new \Zonely\MVC\Services\TreasHostingService();
    switch ($action) {
        case 'status':
            $result = $service->status();
            break;
        case 'services':
            $result = $service->services(($_GET['refresh'] ?? '') === '1');
            break;
        case 'server':
            $result = $service->server(is_string($_GET['id'] ?? null) ? $_GET['id'] : '');
            break;
        case 'manage':
            $result = $service->manage(is_string($body['id'] ?? null) ? $body['id'] : '', is_string($body['operation'] ?? null) ? $body['operation'] : '', $body);
            break;
        case 'connect':
            if (!is_string($body['apiKey'] ?? null))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_d26a371485d51521'));
            $result = $service->connect($body['apiKey'], (int) $GLOBALS['getAccount']['id']);
            break;
        case 'disconnect':
            $result = $service->disconnect();
            break;
        default:
            http_response_code(404);
            throw new \RuntimeException(\mvc_i18n_label('ui_8feded5ece21bdfc'));
    }
    echo json_encode(['success' => true, 'data' => $result, 'csrf' => $_SESSION['treas_csrf']], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (\Zonely\MVC\Services\TreasApiException $error) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $error->getMessage()] + $error->details, JSON_UNESCAPED_UNICODE);
} catch (\InvalidArgumentException $error) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $error->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (\Throwable $error) {
    if (http_response_code() < 400)
        http_response_code(500);
    echo json_encode(['success' => false, 'message' => http_response_code() >= 500
        ? \mvc_i18n_label('ui_6d8d6576b153ccd5')
        : $error->getMessage()], JSON_UNESCAPED_UNICODE);
}
