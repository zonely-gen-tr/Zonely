<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__, 2) . '/Http/runtime.php';
require_once dirname(__DIR__, 2) . '/Admin/Core/ImageRemoval.php';
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
try {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        throw new RuntimeException(\mvc_i18n_label('ui_01f5a7469cf5d4e1'), 405);
    }
    echo json_encode(\Zonely\MVC\Admin\Core\ImageRemoval::remove($_POST), JSON_UNESCAPED_UNICODE);
} catch (Throwable $error) {
    $status = in_array($error->getCode(), array(400, 401, 403, 404, 405, 409, 503), true) ? $error->getCode() : 500;
    http_response_code($status);
    if ($status === 500)
        error_log('[Zonely Image Removal] ' . (string) $error);
    echo json_encode(array('status' => 'error', 'message' => $status === 500 ? \mvc_i18n_label('ui_55ebcc33a486b726') : $error->getMessage()), JSON_UNESCAPED_UNICODE);
}
