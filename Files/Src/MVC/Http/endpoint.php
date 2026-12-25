<?php

require_once __DIR__ . '/../I18n/Runtime.php';

$endpointKey = defined('ZONELY_MVC_ENDPOINT') ? (string) ZONELY_MVC_ENDPOINT : '';
$endpointMap = require dirname(__DIR__) . '/Config/endpoints.php';

if ($endpointKey === '' || !isset($endpointMap[$endpointKey])) {
    http_response_code(404);
    exit;
}

$projectRoot = defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4);
$entry = $endpointMap[$endpointKey];

if (!empty($entry['content_type']) && !headers_sent()) {
    header('Content-Type: ' . (string) $entry['content_type']);
}

if (!empty($entry['drawer'])) {
    try {
        require_once rtrim((string) $projectRoot, '/\\') . '/Files/Src/MVC/Drawers/bootstrap.php';
        $scope = is_string($_GET['scope'] ?? null) ? $_GET['scope'] : null;
        $markup = zonely_mvc_drawer_dispatch((string) $entry['drawer'], $scope);
        $record = $_GET['id'] ?? null;
        if ($scope === 'admin' && ($record === null || (is_string($record) && preg_match('/^[1-9][0-9]{0,17}$/D', $record)))) {
            $source = $entry['public'] === 'payment-view.php' && ($_GET['source'] ?? '') === 'invoice' ? 'invoice' : '';
            printf('<template data-admin-drawer-endpoint="%s" data-admin-drawer-record="%s" data-admin-drawer-source="%s"></template>',
                htmlspecialchars((string) $entry['public'], ENT_QUOTES, 'UTF-8'), $record ?? '', $source);
        }
        echo $markup;
    } catch (\Throwable $error) {
        http_response_code(500);
        $errorRef = bin2hex(random_bytes(6));
        if (!headers_sent())
            header('X-Zonely-Error-Ref: ' . $errorRef);
        error_log('[Zonely MVC Endpoint] ref=' . $errorRef . ' key=' . $endpointKey . ': '
            . (string) $error);
        echo '<div class="alert alert-danger" role="alert">'
            . \mvc_i18n_label('ui_913c9dfad27790d8') . htmlspecialchars($errorRef, ENT_QUOTES, 'UTF-8')
            . '</div>';
    }
    exit;
}

if (isset($entry['compiled'])) {
    $__p2Unit = $entry['compiled'];
    require dirname(__DIR__, 3) . '/Controllers/ControllersAll.php';
    return;
}

if (empty($entry['legacy'])) {
    http_response_code(404);
    exit;
}

$target = rtrim((string) $projectRoot, '/\\') . '/' . ltrim((string) $entry['legacy'], '/');
if (!is_file($target)) {
    http_response_code(404);
    exit;
}

require $target;
