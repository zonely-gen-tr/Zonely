<?php

declare(strict_types=1);

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/TrafficService.php';

use Zonely\MVC\Services\TrafficService;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
try {
    $action = (string) ($_GET['action'] ?? 'list');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($action, ['track', 'list', 'details', 'history', 'summary', 'pages'], true)) {
        http_response_code(404);
        throw new RuntimeException(\mvc_i18n_label('ui_8feded5ece21bdfc'));
    }
    if ($method !== ($action === 'track' ? 'POST' : 'GET')) {
        http_response_code(405);
        header('Allow: ' . ($action === 'track' ? 'POST' : 'GET'));
        throw new RuntimeException(\mvc_i18n_label('ui_3264285ecd6e3f38'));
    }
    if ($action !== 'track' && !TrafficService::authorized()) {
        http_response_code(403);
        throw new RuntimeException(\mvc_i18n_label('ui_9edc7b7c7620fafc'));
    }
    $service = TrafficService::runtime();
    if ($action === 'track') {
        if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin') === 'cross-site') {
            http_response_code(403);
            throw new RuntimeException(\mvc_i18n_label('ui_4ba81e7ff9229ff6'));
        }
        $raw = file_get_contents('php://input', false, null, 0, 8193);
        if (strlen($raw) > 8192) {
            http_response_code(413);
            throw new RuntimeException(\mvc_i18n_label('ui_a1314570212ca38f'));
        }
        $body = json_decode($raw, true, 16, JSON_THROW_ON_ERROR);
        if (!is_array($body) || !is_string($body['token'] ?? null) || !is_string($body['event'] ?? null) || !is_string($body['title'] ?? '') || !is_bool($body['pulse'] ?? false))
            throw new InvalidArgumentException(\mvc_i18n_label('ui_5934d32b038f347a'));
        $minute = (int) floor(time() / 60);
        if (($_SESSION['traffic_rate']['minute'] ?? 0) !== $minute)
            $_SESSION['traffic_rate'] = ['minute' => $minute, 'count' => 0];
        if (++$_SESSION['traffic_rate']['count'] > 120) {
            http_response_code(429);
            throw new RuntimeException(\mvc_i18n_label('ui_796e317611ef744a'));
        }
        $account = $GLOBALS['getAccount'] ?? [];
        $data = $service->verify((string) ($body['token'] ?? ''), (int) ($account['id'] ?? 0), session_id(), ($body['pulse'] ?? false) === true);
        if ($data['scope'] === 'admin' && empty($account['id'])) {
            http_response_code(403);
            throw new RuntimeException(\mvc_i18n_label('ui_decfc021b065b048'));
        }
        \p2_load_ZonelyPrivacy();
        if (!\ZonelyPrivacy::allowTraffic($GLOBALS['db'] ?? null, $data['scope'], $data['path'])) {
            http_response_code(204);
            exit;
        }
        $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        if (!TrafficService::bot($ua))
            $service->record($service->identity([], TrafficService::browser($ua)[0], '', session_id()), $data + ['title' => $data['path'], 'status' => 200], (string) ($body['event'] ?? ''), ($body['pulse'] ?? false) === true);
        if (($data['expires'] ?? 0) < time() + 120)
            header('X-Zonely-Traffic-Token: ' . $service->token($data['path'], $data['scope'], (int) ($account['id'] ?? 0), session_id(), (int) ($data['status'] ?? 200)));
        http_response_code(204);
        exit;
    }
    switch ($action) {
        case 'list':
            $result = $service->listing($_GET);
            break;
        case 'details':
            $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
            if (!$id || $id < 1)
                throw new InvalidArgumentException(\mvc_i18n_label('ui_bbb74e11d83eb95d'));
            $result = $service->details($id, max(0, (int) ($_GET['before'] ?? 0)));
            break;
        case 'history':
            $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
            if (!$id || $id < 1)
                throw new InvalidArgumentException(\mvc_i18n_label('ui_bbb74e11d83eb95d'));
            $result = $service->history($id, $_GET);
            break;
        case 'summary':
            $service->prune();
            $result = $service->summary();
            break;
        case 'pages':
            $result = ['pages' => $service->pages(($_GET['active'] ?? '0') === '1')];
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
    error_log('[Traffic API] ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => http_response_code() >= 500 ? \mvc_i18n_label('ui_f50319d5a4142b99') : $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
