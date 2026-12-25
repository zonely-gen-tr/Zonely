<?php
declare(strict_types=1);

use Zonely\MVC\Workspace\Services\ThemeShowcase;

require_once dirname(__DIR__, 2).'/Workspace/Services/ThemeShowcase.php';
$theme = $_GET['theme'] ?? '';
$mode = $_GET['mode'] ?? 'light';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET','HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}
if (!is_string($theme) || !is_string($mode) || ThemeShowcase::url($theme, $mode) === null) {
    http_response_code(404);
    exit;
}
$cache = function_exists('apcu_enabled') && apcu_enabled();
$key = 'zonely:showcase:'.hash('sha256', __DIR__.':'.$theme.':'.$mode);
$entry = $cache ? apcu_fetch($key) : false;
if (is_array($entry) && is_string($entry[0] ?? null)) {
    [$bytes, $remote] = $entry;
} else {
    $bytes = ThemeShowcase::download($theme, $mode);
    $remote = $bytes !== null;
    $bytes ??= ThemeShowcase::fallback($theme, $mode);
    if ($bytes !== null && $cache) apcu_store($key, [$bytes, $remote], $remote ? 86400 : 300);
}
if ($bytes === null) {
    http_response_code(503);
    header('Cache-Control: no-store');
    exit;
}
$etag = '"'.hash('sha256', $bytes).'"';
header('X-Content-Type-Options: nosniff');
header('Access-Control-Allow-Origin: *');
header('Cross-Origin-Resource-Policy: cross-origin');
header('Content-Type: image/webp');
header('Cache-Control: public, max-age='.($remote ? '86400' : '300'));
header('ETag: '.$etag);
if (in_array($etag, array_map('trim', explode(',', $_SERVER['HTTP_IF_NONE_MATCH'] ?? '')), true)) {
    http_response_code(304);
    exit;
}
header('Content-Length: '.strlen($bytes));
if ($method !== 'HEAD') echo $bytes;
