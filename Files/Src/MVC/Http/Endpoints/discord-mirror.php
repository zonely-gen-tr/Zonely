<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/DiscordMirrorService.php';

use Zonely\MVC\Services\DiscordMirrorError;
use Zonely\MVC\Services\DiscordMirrorI18n;
use Zonely\MVC\Services\DiscordMirrorService;

header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');

$action = is_string($_GET['action'] ?? null) ? $_GET['action'] : 'page';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$isPost = in_array($action, ['install', 'configure', 'send'], true);
$account = $GLOBALS['getAccount'] ?? [];
$service = DiscordMirrorService::runtime();
$isPage = $action === 'page';
$readParam = static fn(string $key): string => is_string($_GET[$key] ?? null) ? $_GET[$key] : '';

if (!$isPage)
    header('Content-Type: application/json; charset=utf-8');
try {
    if ($method !== ($isPost ? 'POST' : 'GET')) {
        header('Allow: ' . ($isPost ? 'POST' : 'GET'));
        throw new DiscordMirrorError('method', 405);
    }
    if ($isPage && !$service->status()['enabled'])
        throw new DiscordMirrorError('disabled', 404);
    if (empty($account['id'])) {
        if ($isPage) {
            header('Location: /login', true, 302);
            exit;
        }
        throw new DiscordMirrorError('login', 403);
    }

    $isAdmin = in_array($action, ['status', 'install', 'configure'], true);
    if ($isAdmin && !DiscordMirrorService::canManage($account))
        throw new DiscordMirrorError('manage_settings', 403);
    $csrf = $_SESSION['discord_mirror_csrf'] ??= bin2hex(random_bytes(24));
    if ($isPost) {
        $raw = file_get_contents('php://input', false, null, 0, 16385);
        if ($raw === false || strlen($raw) > 16384)
            throw new DiscordMirrorError('request_size', 413);
        $body = json_decode($raw, true);
        if (!is_string($body['csrf'] ?? null) || !hash_equals($csrf, $body['csrf'])) {
            throw new DiscordMirrorError('refresh', 403);
        }
        if ($action === 'configure' && !is_bool($body['enabled'] ?? null))
            throw new DiscordMirrorError('invalid_settings', 422);
        if ($action === 'install' && !is_bool($body['installed'] ?? null))
            throw new DiscordMirrorError('invalid_installation', 422);
    }
    if (session_status() === PHP_SESSION_ACTIVE)
        session_write_close();

    if ($isPage) {
        header('Content-Type: text/html; charset=utf-8');
        header("Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'self'; connect-src 'self'; "
            . "img-src 'self' https://cdn.discordapp.com https://media.discordapp.net https://media.tenor.com https://c.tenor.com https://*.giphy.com; "
            . "media-src https://cdn.discordapp.com https://media.discordapp.net https://media.tenor.com https://c.tenor.com https://*.giphy.com; "
            . "base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
        $linked = DiscordMirrorService::id($account['discord_id'] ?? null);
        require dirname(__DIR__, 2) . '/Views/DiscordMirror/chat.php';
        exit;
    }

    $string = static fn(string $key): string => is_string($body[$key] ?? null) ? $body[$key] : '';
    $payload = match ($action) {
        'status' => ['csrf' => $csrf] + $service->status(),
        'install' => $service->setInstalled($body['installed']),
        'configure' => $service->configure($body, $account),
        'channels' => $service->catalog($account),
        'messages' => $service->messages($account, $readParam('channel'), $readParam('before')),
        'send' => $service->post($account, $string('channel'), $string('content'), $string('requestId')),
        default => throw new DiscordMirrorError('page_not_found', 404),
    };
    echo json_encode(['ok' => true, 'data' => $payload], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    $status = $error instanceof DiscordMirrorError ? $error->getCode() : 500;
    $message = $error instanceof DiscordMirrorError ? $error->getMessage() : DiscordMirrorI18n::text('unavailable');
    http_response_code($status);
    if ($status === 429)
        header('Retry-After: ' . $error->retryAfter);
    if ($isPage) {
        header('Content-Type: text/plain; charset=utf-8');
        echo $message;
    } else {
        echo json_encode(['ok' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    }
}
