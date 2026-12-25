<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/RewardGamesRepository.php';
require_once dirname(__DIR__, 2) . '/Services/RewardGamesService.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
try {
    $repo = \Zonely\MVC\Services\RewardGamesRepository::runtime();
    $service = new \Zonely\MVC\Services\RewardGamesService($repo);
    $user = (int) ($GLOBALS['getAccount']['id'] ?? 0);
    $action = (string) ($_GET['action'] ?? 'list');
    $permissions = $user > 0 && function_exists('getMergedPermissions') ? getMergedPermissions($user) : [];
    if (is_string($permissions))
        $permissions = json_decode($permissions, true) ?: [];
    $admin = $user > 0 && (($repo->isDemo() && function_exists('zonelyDemoAdminRequest') && zonelyDemoAdminRequest()) || in_array('games', $permissions ?: [], true) || in_array('addons', $permissions ?: [], true));
    if (in_array($action, ['save', 'delete', 'delete-selected', 'reorder', 'toggle', 'admin-list', 'admin-table'], true) && !$admin) {
        http_response_code(403);
        throw new \RuntimeException(\mvc_i18n_label('ui_d43e1c7786f4cd25'));
    }
    if (in_array($action, ['save', 'delete', 'delete-selected', 'reorder', 'toggle', 'play'], true)) {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            throw new \RuntimeException('POST gerekli.');
        }
        $body = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($body) || !hash_equals((string) ($_SESSION['rewardgames_csrf'] ?? ''), (string) ($body['csrf'] ?? '')) || empty($_SESSION['rewardgames_csrf'])) {
            http_response_code(403);
            throw new \RuntimeException(\mvc_i18n_label('ui_5887008b6325f2bd'));
        }
    }
    $_SESSION['rewardgames_csrf'] ??= bin2hex(random_bytes(24));
    switch ($action) {
        case 'list':
        case 'admin-list':
            $result = $service->listing($user, $action === 'admin-list');
            if (isset($_GET['mode']) && $_GET['mode'] !== '') {
                $mode = (string) $_GET['mode'];
                if (!in_array($mode, ['PICK', 'SPIN'], true))
                    throw new \InvalidArgumentException(\mvc_i18n_label('ui_65209ac8c189c46d'));
                $result['games'] = array_values(array_filter($result['games'], fn($g) => $g['mode'] === $mode));
            }
            $result['csrf'] = $_SESSION['rewardgames_csrf'];
            break;
        case 'admin-table':
            $result = $service->adminTable((string) ($_GET['mode'] ?? ''), $_GET);
            break;
        case 'save':
            $result = $service->save($body);
            break;
        case 'delete':
            $result = $service->delete((int) ($body['id'] ?? 0));
            break;
        case 'delete-selected':
            $result = $service->deleteSelected((string) ($body['mode'] ?? ''), is_array($body['ids'] ?? null) ? $body['ids'] : []);
            break;
        case 'reorder':
            $result = $service->reorder((string) ($body['mode'] ?? ''), is_array($body['ids'] ?? null) ? $body['ids'] : []);
            break;
        case 'toggle':
            $mode = (string) ($body['mode'] ?? '');
            if (!in_array($mode, ['SPIN', 'PICK'], true))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_a20d417d7ffd406b'));
            $result = $service->toggle(!empty($body['enabled']), $mode);
            break;
        case 'play':
            $result = $service->play($user, (string) ($GLOBALS['getAccount']['nick'] ?? \mvc_i18n_label('ui_f67d72c7a7e405b1')), (int) ($body['id'] ?? 0), (string) ($body['request_key'] ?? ''), (int) ($body['pick'] ?? 0));
            break;
        default:
            http_response_code(404);
            throw new \RuntimeException(\mvc_i18n_label('ui_8feded5ece21bdfc'));
    }
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (\InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (\Throwable $e) {
    if (http_response_code() < 400)
        http_response_code(500);
    error_log('[RewardGames] ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => http_response_code() >= 500 ? \mvc_i18n_label('ui_8bf5f64454f15c38') : $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
