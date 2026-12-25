<?php

declare(strict_types=1);

require_once __DIR__ . '/../../I18n/Runtime.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

$reply = static function (int $code, string $status, string $message, ?bool $online = null): void {
    http_response_code($code);
    $data = ['status' => $status, 'message' => $message];
    if ($online !== null)
        $data['online'] = $online;
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST')
    $reply(405, 'error', \mvc_i18n_label('ui_3678bc226df40b51'));
if (($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin') === 'cross-site')
    $reply(403, 'error', \mvc_i18n_label('ui_4ba81e7ff9229ff6'));

require dirname(__DIR__) . '/runtime.php';
if (!function_exists('zonely_admin_endpoint_authorized') ||
        !zonely_admin_endpoint_authorized((array) ($GLOBALS['getAccount'] ?? []))) {
    $reply(403, 'error', \mvc_i18n_label('ui_bd68d2a1e5b341e2'));
}

$kind = (string) ($_POST['form_kind'] ?? '');
if (!in_array($kind, ['add', 'copy', 'update'], true))
    $reply(422, 'error', \mvc_i18n_label('ui_3f07dd8fdd2afc17'));
require_once dirname(__DIR__, 2) . '/Services/WebsenderAdminCheckGuard.php';
if (!\Zonely\MVC\Services\WebsenderAdminCheckGuard::validate((string) ($_POST['admin_check_token'] ?? ''))) {
    $reply(403, 'error', \mvc_i18n_label('ui_c3c06603116166a8'));
}

$db = $GLOBALS['db'] ?? null;
if (!($db instanceof PDO))
    $reply(503, 'error', \mvc_i18n_label('ui_c1a32730814231d6'));

$host = trim((string) ($_POST['ip'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
if ($host === '' ||
        $password === '' ||
        strlen($host) > 255 ||
        strlen($password) > 2048 ||
        (string) ($_POST['port'] ?? '') !== '0' ||
        (string) ($_POST['plugin_id'] ?? '') !== '1') {
    $reply(422, 'error', \mvc_i18n_label('ui_a0aeeaa364c50eb5'));
}

try {
    require_once dirname(__DIR__, 2) . '/Services/WebsenderPortlessBridge.php';
    $bridge = new \Zonely\MVC\Services\WebsenderPortlessBridge($db);
    $serverId = $bridge->server($host, $password);
    if ($serverId === null)
        $reply(200, 'warning', \mvc_i18n_label('ui_b6f902b5b2c42d86'), false);

    if ($kind === 'update') {
        $expectedId = (int) ($_POST['server_id'] ?? 0);
        if ($expectedId <= 0 || $expectedId !== $serverId) {
            $reply(403, 'error', \mvc_i18n_label('ui_266fea24c984de81'));
        }
    }
    $online = $bridge->online($serverId);
    $reply(200, $online ? 'success' : 'warning', $online
        ? \mvc_i18n_label('ui_63407f70508b752f')
        : \mvc_i18n_label('ui_4474f4c2594d5a98'), $online);
} catch (Throwable $error) {
    error_log('[Zonely WebSender Admin Check] ' . $error->getMessage());
    $reply(503, 'error', \mvc_i18n_label('ui_ff6479398870a0cc'));
}
