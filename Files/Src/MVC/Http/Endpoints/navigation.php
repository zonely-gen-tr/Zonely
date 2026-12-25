<?php

declare(strict_types=1);

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/NavigationService.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
try {
    $user = (int) ($GLOBALS['getAccount']['id'] ?? 0);
    $permissions = $user && function_exists('getMergedPermissions') ? getMergedPermissions($user) : [];
    if (is_string($permissions))
        $permissions = json_decode($permissions, true) ?: [];
    $routeAdmin = $user && in_array('routefilters', $permissions, true);
    $themeAdmin = $user && in_array('themesettings', $permissions, true);
    $shopAdmin = $user && in_array('shopsettings', $permissions, true);
    $action = (string) ($_GET['action'] ?? 'catalog');
    $writes = ['filter-save', 'filter-delete', 'filter-toggle', 'reset'];
    if (!$user || (!$routeAdmin && !$themeAdmin && !$shopAdmin)) {
        http_response_code(403);
        throw new RuntimeException(\mvc_i18n_label('ui_d43e1c7786f4cd25'));
    }
    if ((str_starts_with($action, 'filter-') && !$routeAdmin) || ($action === 'reset' && !$themeAdmin)) {
        http_response_code(403);
        throw new RuntimeException(\mvc_i18n_label('ui_d43e1c7786f4cd25'));
    }
    $write = in_array($action, $writes, true);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== ($write ? 'POST' : 'GET')) {
        http_response_code(405);
        header('Allow: ' . ($write ? 'POST' : 'GET'));
        throw new RuntimeException(\mvc_i18n_label('ui_3264285ecd6e3f38'));
    }
    if ($write) {
        $body = json_decode(file_get_contents('php://input'), true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($body) || empty($_SESSION['navigation_csrf']) || !hash_equals($_SESSION['navigation_csrf'], (string) ($body['csrf'] ?? ''))) {
            http_response_code(403);
            throw new RuntimeException(\mvc_i18n_label('ui_ec54208d315e1b38'));
        }
    }
    $_SESSION['navigation_csrf'] ??= bin2hex(random_bytes(24));
    $service = \Zonely\MVC\Services\NavigationService::runtime();
    switch ($action) {
        case 'catalog':
            $state = $service->state();
            $filters = $service->filters($state);
            $routes = $service->catalog->all($filters);
            if (!$routeAdmin)
                $routes = array_values(array_filter($routes, fn($r) => $r['scope'] === 'theme'));
            foreach ($routes as &$r) {
                $r['enabled'] = empty($state['disabledRoutes'][$r['canonical']]);
                $r['canToggle'] = $routeAdmin && $service->catalog->canDisable($r['canonical'], $filters);
                unset($r['query'], $r['constraints'], $r['ignoreCase']);
            }
            unset($r);
            $result = ['routes' => $routes, 'filters' => $routeAdmin ? $filters : [], 'installation' => $service->defaultsKey()];
            break;
        case 'filter-save':
            $result = ['filter' => $service->saveFilter($body)];
            break;
        case 'filter-toggle':
            if (!is_string($body['canonical'] ?? null) || !is_bool($body['enabled'] ?? null)) {
                throw new InvalidArgumentException(\mvc_i18n_label('ui_c44b6b9fb5b88a42'));
            }
            $service->setRouteEnabled($body['canonical'], $body['enabled']);
            $result = [];
            break;
        case 'filter-delete':
            $id = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
            if (!$id)
                throw new InvalidArgumentException(\mvc_i18n_label('ui_4dba321ba7974651'));
            $service->deleteFilter($id);
            $result = [];
            break;
        case 'reset':
            if (($body['confirm'] ?? '') !== 'reset-navigation')
                throw new InvalidArgumentException(\mvc_i18n_label('ui_14afcc1ac2dc3a7f'));
            $result = $service->reset((string) ($body['table'] ?? ''));
            break;
        default:
            http_response_code(404);
            throw new RuntimeException(\mvc_i18n_label('ui_8feded5ece21bdfc'));
    }
    echo json_encode(['status' => 'success', 'csrf' => $_SESSION['navigation_csrf']] + $result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException|JsonException $e) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if (http_response_code() < 400)
        http_response_code(500);
    error_log('[Navigation] ' . $e);
    echo json_encode(['status' => 'error', 'message' => http_response_code() >= 500 ? \mvc_i18n_label('ui_8bf5f64454f15c38') : $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
