<?php

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'HEAD') {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

if (!defined('__ROOT__')) {
    define('__ROOT__', dirname(__DIR__, 4));
}

$mvcRoot = dirname(__DIR__);
require_once $mvcRoot . '/Core/Autoloader.php';
\Zonely\MVC\Core\Autoloader::register($mvcRoot);
require_once $mvcRoot . '/Support/helpers.php';

if (!empty($_GET['theme']) && strtolower((string)($_GET['context'] ?? 'theme')) !== 'drawers') {
    $theme = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$_GET['theme']);
    if ($theme !== '') $GLOBALS['themeName'] = $theme;
}

if (!headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow, noarchive');
}

ob_start();
$served = false;
$themeReadSnapshot = mvc_theme_locator();
$themeReadSnapshotEnabled = method_exists($themeReadSnapshot, 'beginRenderSnapshot');
if ($themeReadSnapshotEnabled) $themeReadSnapshot->beginRenderSnapshot();
try {
    $served = mvc_theme_asset_controller_maybe_serve();
    $body = (string)ob_get_clean();
} catch (\Throwable $e) {
    while (ob_get_level() > 0) { @ob_end_clean(); }
    if (!headers_sent()) {
        http_response_code(500);
        header('Cache-Control: no-store, max-age=0');
        header('Content-Type: text/plain; charset=UTF-8');
    }
    if (defined('ZONELY_DEBUG') && ZONELY_DEBUG) echo 'Theme asset error: ' . $e->getMessage();
    exit;
} finally {
    if ($themeReadSnapshotEnabled) $themeReadSnapshot->endRenderSnapshot();
}

if (!$served) {
    if (!headers_sent()) {
        http_response_code(404);
        header('Cache-Control: no-store, max-age=0');
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
    $status = (int)http_response_code();
    $acceptEncoding = (string)($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '');
    $canGzip = $body !== ''
        && $status !== 204
        && $status !== 304
        && function_exists('gzencode')
        && stripos($acceptEncoding, 'gzip') !== false
        && !ini_get('zlib.output_compression');

    if ($canGzip) {
        $compressed = gzencode($body, 6);
        if (is_string($compressed)) {
            if (function_exists('header_remove')) @header_remove('Content-Length');
            header('Content-Encoding: gzip');
            header('Vary: Accept-Encoding');
            header('Content-Length: ' . strlen($compressed));
            echo $compressed;
            exit;
        }
    }

    echo $body;
}
exit;
