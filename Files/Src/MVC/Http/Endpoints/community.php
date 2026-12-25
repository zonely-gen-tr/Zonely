<?php

declare(strict_types=1);

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/PollService.php';
require_once dirname(__DIR__, 2) . '/Services/SeasonCommunityService.php';
require_once dirname(__DIR__, 2) . '/Services/SeasonSchemaService.php';
require_once dirname(__DIR__, 2) . '/Services/SocialWidgetService.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
try {
    $action = (string) ($_GET['action'] ?? 'polls');
    $user = (int) ($GLOBALS['getAccount']['id'] ?? 0);
    $permissions = $user && function_exists('getMergedPermissions') ? getMergedPermissions($user) : [];
    if (is_string($permissions))
        $permissions = json_decode($permissions, true) ?: [];
    $isPollAdmin = $user > 0 && (in_array('users', $permissions, true) || in_array('polls', $permissions, true));
    $isSeasonAdmin = $user > 0 && in_array('seasons', $permissions, true);
    $isWidgetAdmin = $user > 0 && in_array('themesettings', $permissions, true);
    if (in_array($action, ['widget-list', 'widget-save'], true) && !$isWidgetAdmin) {
        http_response_code(403);
        throw new RuntimeException(\mvc_i18n_label('ui_e4b3a29307e7d26c'));
    }
    $pollAdminActions = ['poll-admin', 'poll-save', 'poll-delete'];
    $seasonAdminActions = ['season-admin', 'season-save', 'season-options', 'season-deliveries', 'season-image', 'season-schema'];
    if ((in_array($action, $pollAdminActions, true) && !$isPollAdmin) || (in_array($action, $seasonAdminActions, true) && !$isSeasonAdmin)) {
        http_response_code(403);
        throw new RuntimeException(\mvc_i18n_label('ui_d43e1c7786f4cd25'));
    }
    $write = in_array($action, ['poll-save', 'poll-delete', 'poll-vote', 'season-save', 'season-buy', 'season-claim', 'widget-save', 'season-image', 'season-schema'], true);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== ($write ? 'POST' : 'GET')) {
        http_response_code(405);
        header('Allow: ' . ($write ? 'POST' : 'GET'));
        throw new RuntimeException(\mvc_i18n_label('ui_3264285ecd6e3f38'));
    }
    if ($write) {
        $body = str_contains((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') ? json_decode(file_get_contents('php://input'), true, 64, JSON_THROW_ON_ERROR) : $_POST;
        if (!$user) {
            http_response_code(401);
            throw new RuntimeException(\mvc_i18n_label('ui_decfc021b065b048'));
        }
        if (!is_array($body) || empty($_SESSION['community_csrf']) || !hash_equals($_SESSION['community_csrf'], (string) ($body['csrf'] ?? ''))) {
            http_response_code(403);
            throw new RuntimeException(\mvc_i18n_label('ui_ec54208d315e1b38'));
        }
    }
    $_SESSION['community_csrf'] ??= bin2hex(random_bytes(24));
    $repo = \Zonely\MVC\Services\CommunityRepository::runtime();
    $polls = new \Zonely\MVC\Services\PollService($repo);
    $seasons = new \Zonely\MVC\Services\SeasonCommunityService($repo);
    $addons = $GLOBALS['getSettings']['addons'] ?? [];
    if (is_string($addons))
        $addons = json_decode($addons, true) ?: [];
    if (str_starts_with($action, 'season-') && !$isSeasonAdmin && empty($addons['ingame'])) {
        http_response_code(403);
        throw new RuntimeException(\mvc_i18n_label('ui_20a35a6dad6c6ebe'));
    }
    switch ($action) {
        case 'season-schema':
            $result = (new \Zonely\MVC\Services\SeasonSchemaService($repo))->describe($body);
            break;
        case 'season-image':
            $file = $_FILES['file'] ?? null;
            $image = $file ? @getimagesize($file['tmp_name']) : false;
            if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024 || !$image || $image[0] > 10000 || $image[1] > 10000 || !in_array($image['mime'], ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true))
                throw new InvalidArgumentException(\mvc_i18n_label('ui_c5dae4436ae31657'));
            if ($repo->isDemo()) {
                $dir = __ROOT__ . '/Files/Assets/img/uploads/';
                if (!is_dir($dir))
                    mkdir($dir, 0755, true);
                $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'][$image['mime']];
                $name = bin2hex(random_bytes(16)) . '.' . $ext;
                if (!move_uploaded_file($file['tmp_name'], $dir . $name))
                    throw new RuntimeException(\mvc_i18n_label('ui_8162cb2cffe348d6'));
                $result = ['status' => 'success', 'link' => '/Files/Assets/img/uploads/' . $name];
            } else {
                require_once __ROOT__ . '/Files/Middlewares/froalaeditor/lib/FroalaEditor.php';
                $upload = FroalaEditor_Image::upload('/Files/Assets/img/uploads/', ['validation' => ['allowedExts' => ['gif', 'jpeg', 'jpg', 'png', 'webp'], 'allowedMimeTypes' => ['image/gif', 'image/jpeg', 'image/pjpeg', 'image/x-png', 'image/png', 'image/webp']]]);
                if (empty($upload->link) || !is_file(__ROOT__ . $upload->link))
                    throw new RuntimeException(\mvc_i18n_label('ui_8162cb2cffe348d6'));
                $result = ['status' => 'success', 'link' => $upload->link];
            }
            break;
        case 'widget-list':
            $result = ['status' => 'success', 'widgets' => (new \Zonely\MVC\Services\SocialWidgetService($repo))->listing()];
            break;
        case 'widget-save':
            $result = (new \Zonely\MVC\Services\SocialWidgetService($repo))->save($body, $user, $isWidgetAdmin);
            break;
        case 'polls':
            $result = $polls->listing($user);
            break;
        case 'poll-admin':
            $result = $polls->listing($user, true);
            break;
        case 'poll-save':
            $result = $polls->save($body);
            break;
        case 'poll-delete':
            $result = $polls->delete(is_array($body['ids'] ?? null) ? $body['ids'] : []);
            break;
        case 'poll-vote':
            $result = $polls->vote($user, (int) ($body['id'] ?? 0), is_array($body['choices'] ?? null) ? $body['choices'] : []);
            break;
        case 'season-catalog':
            $result = $seasons->catalog();
            break;
        case 'season-profile':
            $result = $seasons->profileCards((int) ($_GET['user_id'] ?? $user));
            break;
        case 'season-admin':
            $result = $seasons->catalog(true);
            break;
        case 'season-options':
            $result = ['status' => 'success', 'servers' => array_map(fn($s) => ['id' => (int) $s['id'], 'name' => $s['name']], $repo->rows('plugin_servers')), 'rewards' => $seasons->rewardCatalog()];
            break;
        case 'season-save':
            $result = $seasons->save($body, $user);
            break;
        case 'season-details':
            $result = $seasons->details((int) ($_GET['id'] ?? 0), isset($_GET['user_id']) ? (int) $_GET['user_id'] : $user, \Zonely\MVC\Services\CommunityRepository::date($_GET['from'] ?? null), \Zonely\MVC\Services\CommunityRepository::date($_GET['to'] ?? null), isset($_GET['week']) ? \Zonely\MVC\Services\CommunityRepository::integer($_GET['week'], 1, 100000) : null);
            break;
        case 'season-buy':
            $result = $seasons->buy((int) ($body['id'] ?? 0), $user);
            break;
        case 'season-claim':
            $result = $seasons->claim((int) ($body['id'] ?? 0), $user, (int) ($body['level'] ?? 0), (string) ($body['lane'] ?? ''));
            if (($result['receipt']['delivery'] ?? '') === 'pending' && isset($result['key']))
                $result['dispatch'] = $seasons->deliver($result['key']);
            break;
        case 'season-deliveries':
            $result = $repo->transaction(fn(&$s) => ['status' => 'success', 'deliveries' => $s['deliveries'], 'claims' => $s['claims']]);
            break;
        default:
            http_response_code(404);
            throw new RuntimeException(\mvc_i18n_label('ui_8feded5ece21bdfc'));
    }
    $result['csrf'] = $_SESSION['community_csrf'];
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException|JsonException $e) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if (http_response_code() < 400)
        http_response_code(500);
    error_log('[Community] ' . $e);
    echo json_encode(['status' => 'error', 'message' => http_response_code() >= 500 ? \mvc_i18n_label('ui_8bf5f64454f15c38') : $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
