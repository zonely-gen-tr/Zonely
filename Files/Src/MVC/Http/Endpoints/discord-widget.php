<?php

declare(strict_types=1);

require_once __DIR__ . '/../../I18n/Runtime.php';

require_once dirname(__DIR__) . '/runtime.php';
require_once dirname(__DIR__, 2) . '/Services/DiscordWidgetService.php';

use Zonely\MVC\Services\DiscordWidgetService;

header('X-Content-Type-Options: nosniff');
$guild = is_string($_GET['guild'] ?? null) ? $_GET['guild'] : '';
try {
    if (($_GET['showcase'] ?? null) === '1' &&
            DiscordWidgetService::isShowcaseHost() &&
            $guild === DiscordWidgetService::SHOWCASE_GUILD &&
            !isset($_GET['avatar'])) {
        $data = DiscordWidgetService::data($guild);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: public, max-age=30');
        echo json_encode(['status' => 'success', 'guild' => ['online' => $data['online']]], JSON_THROW_ON_ERROR);
        exit;
    }
    if (!DiscordWidgetService::allowed($guild)) {
        http_response_code(404);
        throw new RuntimeException(\mvc_i18n_label('ui_124e44d5993402d5'));
    }
    if (isset($_GET['avatar'])) {
        $image = DiscordWidgetService::avatar($guild, is_string($_GET['avatar']) ? $_GET['avatar'] : '');
        header('Content-Type: ' . $image['type']);
        header('Cache-Control: public, max-age=3600');
        echo $image['body'];
        exit;
    }
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: public, max-age=30');
    echo json_encode(['status' => 'success', 'guild' => DiscordWidgetService::publicData($guild)], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    if (http_response_code() < 400)
        http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['status' => 'error', 'message' => http_response_code() === 404 ? \mvc_i18n_label('ui_124e44d5993402d5') : \mvc_i18n_label('ui_bf43a9412851557c')], JSON_UNESCAPED_UNICODE);
}
