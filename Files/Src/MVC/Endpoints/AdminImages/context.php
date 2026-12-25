<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__, 2) . '/Http/runtime.php';
require_once dirname(__DIR__, 2) . '/Support/helpers.php';
require_once dirname(__DIR__, 2) . '/Admin/Core/ImageRemoval.php';
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
try {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET')
        throw new RuntimeException(\mvc_i18n_label('ui_55a629805d376c0c'), 405);
    echo json_encode(\Zonely\MVC\Admin\Core\ImageRemoval::settingsContext(), JSON_UNESCAPED_UNICODE);
} catch (Throwable $error) {
    $status = in_array($error->getCode(), array(401, 403, 404, 405, 503), true) ? $error->getCode() : 500;
    http_response_code($status);
    if ($status === 500)
        error_log('[Zonely Image Context] ' . (string) $error);
    echo json_encode(array('status' => 'error', 'message' => $status === 500 ? \mvc_i18n_label('ui_1008d9ab0ffa2fe0') : $error->getMessage()), JSON_UNESCAPED_UNICODE);
}
