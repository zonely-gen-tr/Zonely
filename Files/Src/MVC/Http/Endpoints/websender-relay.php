<?php

declare(strict_types=1);

use Zonely\MVC\Services\WebsenderPortlessBridge;

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

$respond = static function (int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if (($GLOBALS['__ZONELY_WEBSENDER_CONTROLLER_RELAY__'] ?? false) !== true) {
    $respond(404, ['error' => 'not_found']);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST')
    $respond(405, ['error' => 'method_not_allowed']);
$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    if (!$isLocal || getenv('ZONELY_WEBSENDER_ALLOW_HTTP_LOCAL') !== '1')
        $respond(403, ['error' => 'https_required']);
}

$user = (string) ($_SERVER['PHP_AUTH_USER'] ?? '');
$password = (string) ($_SERVER['PHP_AUTH_PW'] ?? '');
if ((!$user || !$password) && isset($_SERVER['HTTP_AUTHORIZATION']) && preg_match('/^Basic\s+(.+)$/i', $_SERVER['HTTP_AUTHORIZATION'], $match)) {
    $decoded = base64_decode($match[1], true);
    if ($decoded !== false && strpos($decoded, ':') !== false)
        [$user, $password] = explode(':', $decoded, 2);
}
if ($user !== 'websender' || $password === '')
    $respond(401, ['error' => 'invalid_credentials']);

$raw = (string) file_get_contents('php://input', false, null, 0, 4097);
if (strlen($raw) > 4096)
    $respond(413, ['error' => 'request_too_large']);
$input = json_decode($raw, true);
if (!is_array($input))
    $respond(400, ['error' => 'invalid_json']);
$action = (string) ($input['action'] ?? '');
if (!in_array($action, ['poll', 'ack', 'status'], true))
    $respond(400, ['error' => 'invalid_action']);

require_once dirname(__DIR__, 2) . '/Services/WebsenderPortlessBridge.php';
try {
    $db = $GLOBALS['db'] ?? null;
    if (!($db instanceof PDO)) {
        $respond(503, ['error' => 'controller_database_unavailable']);
    }
    $relay = new WebsenderPortlessBridge($db);
    $serverId = $relay->passwordServer($password);
    if ($serverId === null)
        $respond(401, ['error' => 'invalid_credentials']);
    if ($action === 'status')
        $respond(200, ['ok' => true, 'online' => $relay->online($serverId)]);
    $relay->heartbeat($serverId);
    if ($action === 'poll') {
        $item = $relay->poll($serverId);
        $respond(200, ['ok' => true, 'job' => $item ? [
            'id' => (int) $item['id'],
            'action' => $item['action'],
            'payload' => $item['payload'],
        ] : null]);
    }
    $jobId = (int) ($input['id'] ?? 0);
    if ($jobId <= 0)
        $respond(400, ['error' => 'invalid_id']);
    $relay->acknowledge($serverId, $jobId, ($input['success'] ?? false) === true);
    $respond(200, ['ok' => true]);
} catch (Throwable $error) {
    error_log('[Zonely WebSender Relay] ' . $error->getMessage());
    $respond(503, ['error' => 'relay_unavailable']);
}
