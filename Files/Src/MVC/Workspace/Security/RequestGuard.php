<?php

namespace Zonely\MVC\Workspace\Security;

require_once __DIR__ . '/../../I18n/Runtime.php';

use Zonely\MVC\Workspace\Core\Runtime;

final class RequestGuard
{
    public static function token($action = 'workspace')
    {
        $action = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $action);
        if ($action === '')
            $action = 'workspace';

        if (function_exists('mvc_csrf')) {
            try {
                $csrf = mvc_csrf('csrf-sessions', 'csrf-token');
                if (method_exists($csrf, 'getHashes')) {
                    return $csrf->getHashes($action);
                }
            } catch (\Throwable $e) {
            }
        }

        if (session_status() !== PHP_SESSION_ACTIVE)
            @session_start();
        if (empty($_SESSION['zonely_workspace_csrf'])) {
            $_SESSION['zonely_workspace_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['zonely_workspace_csrf'];
    }

    public static function verify($action = 'workspace')
    {
        if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'GET') {
            return;
        }

        if (function_exists('mvc_csrf') && function_exists('validateCsrfToken')) {
            try {
                $csrf = mvc_csrf('csrf-sessions', 'csrf-token');
                if (validateCsrfToken($action, $csrf)) {
                    return;
                }
            } catch (\Throwable $e) {
            }
        }

        if (session_status() !== PHP_SESSION_ACTIVE)
            @session_start();
        $expected = isset($_SESSION['zonely_workspace_csrf']) ? (string) $_SESSION['zonely_workspace_csrf'] : '';
        $provided = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? (string) $_SERVER['HTTP_X_CSRF_TOKEN'] : '');
        if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
            throw new \RuntimeException(Runtime::translate(\mvc_i18n_label('ui_f13753338b491d45')));
        }
    }
}
