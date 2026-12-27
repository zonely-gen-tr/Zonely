<?php
// This file handles the bare site URL only. Other routes keep the normal dispatcher.
if (!in_array(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), ['/', '/index.php'], true)) {
    http_response_code(404);
    exit;
}
$_GET = ['main'=>'Handlers', 'container'=>'MainHandlers', 'route'=>'main.home'];
$_REQUEST = array_replace($_REQUEST, $_GET);
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/Files/Controllers/ControllersAll.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . $_SERVER['SCRIPT_NAME'];
if (in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET','HEAD'], true)
    && !in_array((int)($_SERVER['REDIRECT_STATUS'] ?? 0), [403,404], true)) {
    // Read only the installation marker. Leave license and database handling to the controller.
    $pendingInstall = (static function (): bool {
        $dir = getenv('PREMIUM2_PRIVATE_DIR') ?: dirname(__DIR__).'/.premium2';
        $file = $dir.'/local.json';
        if (!is_file($file)) return false; // Fresh installs already redirect in ControllersAll.
        $state = json_decode((string)@file_get_contents($file), true, 12);
        return is_array($state) && !empty($state['setup_hash']);
    })();
    if ($pendingInstall) {
        header('Cache-Control: private, no-store');
        header('Location: /zonely/setup', true, 302);
        exit;
    }
    unset($pendingInstall);
}
require __DIR__.'/Files/Controllers/ControllersAll.php';
