<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount['id'], 'settings');
require_once __ROOT__ . '/Files/Middlewares/csrf/csrf.php';
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$scheduleFormId = 'schedulesAddForm';
$schedulePrefix = 'schedule_add';
$scheduleValues = [
    'action_type' => 'broadcast_create_publish',
    'schedule_type' => 'once',
    'interval_value' => 1,
    'run_at' => date('Y-m-d H:i', strtotime('+10 minutes')),
    'finish_at' => '',
    'max_retries' => 5,
    'is_active' => 1,
];
$schedulePayload = [];
$scheduleIsEdit = false;
ZONELY_MVC_CODE,
    ],
    'value_schedule_form_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $scheduleFormId;
ZONELY_MVC_CODE,
    ],
    'prepare_form_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
 
$formId = $scheduleFormId ?? 'schedulesForm';
$prefix = $schedulePrefix ?? 'schedule_add';
$values = $scheduleValues ?? [];
$payload = $schedulePayload ?? [];

$actionType = (string)($values['action_type'] ?? 'broadcast_create_publish');
$scheduleType = (string)($values['schedule_type'] ?? 'once');
$runAt = (string)($values['run_at'] ?? date('Y-m-d H:i', strtotime('+10 minutes')));
$finishAt = (string)($values['finish_at'] ?? '');
$productIds = array_values(array_map('intval', $payload['product_ids'] ?? []));
$productScope = (string)($payload['scope'] ?? 'selected');

$globalDiscountPayload = isset($payload['api_payload']) && is_array($payload['api_payload'])
    ? $payload['api_payload']
    : $payload;
$globalDiscountStatus = (int)($globalDiscountPayload['globaldiscountsStatus'] ?? 1) === 1 ? 1 : 0;
$globalDiscountRate = (string)($globalDiscountPayload['globaldiscounts'] ?? '');
$globalDiscountDurationStatus = (int)($globalDiscountPayload['globaldiscountsDurationStatus'] ?? 0) === 1 ? 1 : 0;
$globalDiscountDuration = (string)($globalDiscountPayload['globaldiscountsDuration'] ?? '');
$globalDiscountProductStatus = (int)($globalDiscountPayload['globaldiscountsProductStatus'] ?? 0) === 1 ? 1 : 0;
$globalDiscountProducts = (string)($globalDiscountPayload['globaldiscountsProducts'] ?? '0');
if ($globalDiscountProducts === '') {
    $globalDiscountProducts = '0';
}

$serverCommandRows = [];
if (!empty($payload['servers']) && is_array($payload['servers'])) {
    foreach ($payload['servers'] as $serverRow) {
        if (!is_array($serverRow)) {
            continue;
        }
        $commands = [];
        foreach (($serverRow['commands'] ?? []) as $commandRow) {
            if (is_array($commandRow)) {
                $commands[] = [
                    'cmd' => (string)($commandRow['cmd'] ?? ''),
                    'desc' => (string)($commandRow['desc'] ?? ''),
                ];
            } else {
                $commands[] = ['cmd' => (string)$commandRow, 'desc' => ''];
            }
        }
        $serverCommandRows[] = [
            'id' => (string)($serverRow['id'] ?? ''),
            'commands' => $commands ?: [['cmd' => '', 'desc' => '']],
        ];
    }
}

if (!$serverCommandRows && !empty($payload['server_ids'])) {
    $legacyCommands = array_values(array_map('strval', $payload['commands'] ?? []));
    foreach ((array)$payload['server_ids'] as $legacyServerId) {
        $serverCommandRows[] = [
            'id' => (string)(int)$legacyServerId,
            'commands' => array_map(static function ($command) {
                return ['cmd' => (string)$command, 'desc' => ''];
            }, $legacyCommands ?: ['']),
        ];
    }
}

$serverCommandsJson = json_encode(
    $serverCommandRows,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

$broadcastCategories = [];
try {
    $broadcastCategories = $db->query('SELECT id, name FROM broadcastscategories ORDER BY name ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $ignored) {
}

$gameServers = [];
try {
    $gameServers = $db->query('SELECT id, name, plugin_id, ip, port FROM plugin_servers ORDER BY name ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $ignored) {
}
$gameServerPluginLabels = [
    1 => 'Websender',
    2 => 'ZonelyCore',
    3 => 'ZonelyCoreFiveM',
    4 => 'ZonelyCoreRust',
    5 => 'RCON',
];

$campaignProducts = [];
try {
    $campaignProductStmt = $db->query("
        SELECT
            P.id,
            P.name,
            P.price AS base_price,
            P.productType,
            P.gametype,
            P.plugin_data,
            P.skin_data,
            P.cosmetic_data,
            COALESCE(PC.name, '') AS category_name
        FROM products P
        LEFT JOIN productcategories PC ON PC.id = P.categoryID
        ORDER BY PC.name ASC, P.name ASC, P.id ASC
    ");
    $campaignProducts = $campaignProductStmt ? $campaignProductStmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

foreach ($campaignProducts as &$campaignProduct) {
    $productType = strtolower(trim((string)($campaignProduct['productType'] ?? 'software')));
    $gameType = (int)($campaignProduct['gametype'] ?? 0);
    $campaignType = 'normal';
    $variants = [];

    if ($productType === 'minecraft') {
        if ($gameType === 1) {
            $campaignType = 'plugin_data';
            $pluginRows = json_decode((string)($campaignProduct['plugin_data'] ?? '[]'), true);
            if (is_array($pluginRows)) {
                foreach ($pluginRows as $pluginIndex => $pluginRow) {
                    if (!is_array($pluginRow)) {
                        continue;
                    }
                    $variantOrder = isset($pluginRow['order']) && is_numeric($pluginRow['order'])
                        ? (int)$pluginRow['order']
                        : ($pluginIndex + 1);
                    $variantName = trim((string)($pluginRow['name'] ?? ''));
                    $variants[] = [
                        'value' => (string)$variantOrder,
                        'label' => $variantName !== '' ? $variantName : ('Plugin #' . $variantOrder),
                    ];
                }
            }
        } elseif ($gameType === 2 || $gameType === 3) {
            $campaignType = 'skin_data';
        } elseif ($gameType === 4) {
            $campaignType = 'cosmetic_data';
        }
    }

    $campaignProduct['campaign_type'] = $campaignType;
    $campaignProduct['variants'] = $variants;
    unset(
        $campaignProduct['plugin_data'],
        $campaignProduct['skin_data'],
        $campaignProduct['cosmetic_data']
    );
}
unset($campaignProduct);

$campaignSelectionMode = (string)($payload['selection_mode'] ?? $payload['campaign_selection_mode'] ?? 'normal');
$campaignSelectionMode = $campaignSelectionMode === 'random' ? 'random' : 'normal';
$campaignRandomDisplayCount = max(1, (int)($payload['random_display_count'] ?? $payload['campaign_random_display_count'] ?? 5));

$campaignRows = [];
$campaignPayloadRows = $payload['campaign_products'] ?? $payload['products'] ?? [];
if (is_string($campaignPayloadRows) && trim($campaignPayloadRows) !== '') {
    $decodedCampaignRows = json_decode($campaignPayloadRows, true);
    $campaignPayloadRows = is_array($decodedCampaignRows) ? $decodedCampaignRows : [];
}
if (is_array($campaignPayloadRows)) {
    foreach ($campaignPayloadRows as $campaignIndex => $campaignRow) {
        if (!is_array($campaignRow)) {
            continue;
        }
        $campaignRows[] = [
            'product_id' => (string)($campaignRow['product_id'] ?? $campaignRow['id'] ?? ''),
            'order' => (string)($campaignRow['order'] ?? ''),
            'campaign_type' => (string)($campaignRow['campaign_type'] ?? $campaignRow['type'] ?? 'normal'),
            'discount_rate' => (string)($campaignRow['discount_rate'] ?? $campaignRow['discount'] ?? $campaignRow['price'] ?? ''),
            'display_rate' => (string)($campaignRow['display_rate'] ?? $campaignRow['chance'] ?? '50'),
            'stock' => (string)($campaignRow['stock'] ?? '-1'),
            'sort_order' => (int)($campaignRow['sort_order'] ?? $campaignIndex),
        ];
    }
}

$legacyWebhookPayload = isset($payload['api_payload']) && is_array($payload['api_payload'])
    ? $payload['api_payload']
    : [];
$webhookUrl = (string)($payload['webhook_url'] ?? ($legacyWebhookPayload['webhookurl'] ?? ''));
$webhookTitle = (string)($payload['webhook_title'] ?? ($legacyWebhookPayload['title'] ?? ''));
$webhookDescription = (string)($payload['webhook_description'] ?? ($legacyWebhookPayload['description'] ?? ''));
$webhookImagePath = '';
if (!empty($payload['uploads']['image']['web_path'])) {
    $webhookImagePath = (string)$payload['uploads']['image']['web_path'];
} elseif (!empty($payload['webhook_image'])) {
    $webhookImagePath = (string)$payload['webhook_image'];
}

$notificationPayload = isset($payload['api_payload']) && is_array($payload['api_payload'])
    ? $payload['api_payload']
    : $payload;
$notificationDetails = (string)($notificationPayload['details'] ?? $notificationPayload['content'] ?? $notificationPayload['title'] ?? '');
$notificationLink = (string)($notificationPayload['baglanti'] ?? $notificationPayload['url'] ?? '');
$notificationImagePath = '';
if ($actionType === 'notification_send' && !empty($payload['uploads']['image']['web_path'])) {
    $notificationImagePath = (string)$payload['uploads']['image']['web_path'];
}

$popupPayload = isset($payload['api_payload']) && is_array($payload['api_payload'])
    ? $payload['api_payload']
    : $payload;
$popupTitle = (string)($popupPayload['name'] ?? $popupPayload['title'] ?? '');
$popupContent = (string)($popupPayload['content'] ?? '');
$popupImagePath = '';
if (!empty($payload['uploads']['image']['web_path']) && $actionType === 'popup_enable') {
    $popupImagePath = (string)$payload['uploads']['image']['web_path'];
} elseif (!empty($payload['popup_image'])) {
    $popupImagePath = (string)$payload['popup_image'];
}

$pagePayload = isset($payload['api_payload']) && is_array($payload['api_payload'])
    ? $payload['api_payload']
    : $payload;
$pageTitle = (string)($pagePayload['name'] ?? $pagePayload['title'] ?? '');
$pageContent = (string)($pagePayload['contents'] ?? $pagePayload['content'] ?? '');
$pageTags = (string)($pagePayload['tags'] ?? '');

$emailSubject = (string)($payload['subject'] ?? ($payload['api_payload']['subject'] ?? ''));
$emailContent = (string)($payload['content'] ?? ($payload['api_payload']['content'] ?? $payload['api_payload']['message'] ?? ''));
ZONELY_MVC_CODE,
    ],
    'value_values' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($values['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_regular_action_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$regularActionOptions = [
    'broadcast_create_publish' => _('Duyuru oluştur ve yayınla'),
    'slider_create' => _('Kaydırıcı oluştur'),
    'coupon_create' => _('Ürün kuponu oluştur'),
    'campaign_update' => _('Haftalık kampanyayı planla'),
    'announcement_enable' => _('Duyuru bandını aç'),
    'announcement_disable' => _('Duyuru bandını kapat'),
    'maintenance_enable' => _('Bakım modunu aç'),
    'maintenance_disable' => _('Bakım modunu kapat'),
    'notification_send' => _('Site içi bildirim gönder'),
    'email_send' => _('Toplu e-posta gönder'),
    'webhook_send' => _('Webhook gönder'),
    'popup_enable' => _('Popup yayınla'),
    'page_publish' => _('Sayfayı yayınla'),
    'product_discounts_update' => _('Toplu indirimi planla'),
    'backup_create' => _('Yedek oluştur'),
    'server_command' => _('Oyun sunucusuna komut gönder'),
];
$visibleActionType = isset($regularActionOptions[$actionType]) ? $actionType : 'broadcast_create_publish';
ZONELY_MVC_CODE,
    ],
    'loop_foreach_regular_action_options_as_key_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($regularActionOptions as $key => $label):
ZONELY_MVC_CODE,
    ],
    'value_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $key;
ZONELY_MVC_CODE,
    ],
    'value_visible_action_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $visibleActionType === $key ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_schedules' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_payload' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['title'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['content'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['tags'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_broadcast_categories_as_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($broadcastCategories as $category):
ZONELY_MVC_CODE,
    ],
    'value_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$category['id'];
ZONELY_MVC_CODE,
    ],
    'value_payload_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($payload['category_id'] ?? 0) === (int)$category['id'] ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_category_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$category['name'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_schedules_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_payload_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($payload['commentscheck'] ?? 1) === 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_payload_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($payload['commentscheck'] ?? 1) === 0 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_payload_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['date_timeout'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['slider_name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['slider_content'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['coupon_name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['coupon_duration'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['coupon_piece'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_payload_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['coupon_discount'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'additional_value_payload' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['coupon_products'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_prefix' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_monday_tuesday_wednesday_thursday_friday_saturday_sunday' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'] as $campaignDay):
ZONELY_MVC_CODE,
    ],
    'value_campaign_day' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($campaignDay, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_campaign_day_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($campaignDay, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_schedules_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_campaign_selection_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $campaignSelectionMode === 'normal' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_campaign_selection_mode_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $campaignSelectionMode === 'random' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_campaign_random_display_count' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$campaignRandomDisplayCount;
ZONELY_MVC_CODE,
    ],
    'value_campaign_rows' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(json_encode($campaignRows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_payload' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['message'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_payload' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['message'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_payload' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($payload['color'] ?? '#ff6200'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_notification_details' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($notificationDetails, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_notification_link' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($notificationLink, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_notification_image_path' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($notificationImagePath !== '' ? $notificationImagePath : '/Files/Assets/media/svg/avatars/blank.svg', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_email_subject' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($emailSubject, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_email_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($emailContent, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_webhook_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($webhookUrl, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_webhook_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($webhookTitle, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_webhook_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($webhookDescription, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_webhook_image_path' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($webhookImagePath !== '' ? $webhookImagePath : '/Files/Assets/media/svg/avatars/blank.svg', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_popup_image_path' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($popupImagePath !== '' ? $popupImagePath : '/Files/Assets/media/svg/avatars/blank.svg', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_popup_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($popupTitle, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_popup_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($popupContent, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_page_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_page_tags' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($pageTags, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_page_content' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($pageContent, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_server_commands_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$serverCommandsJson, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_game_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$gameServers):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_schedules' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_global_discount_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $globalDiscountStatus === 0 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_global_discount_status_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $globalDiscountStatus === 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_global_discount_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($globalDiscountRate, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_global_discount_duration_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $globalDiscountDurationStatus === 0 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_global_discount_duration_status_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $globalDiscountDurationStatus === 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_global_discount_duration' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($globalDiscountDuration, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_global_discount_product_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $globalDiscountProductStatus === 0 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_global_discount_product_status_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $globalDiscountProductStatus === 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_global_discount_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($globalDiscountProducts, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_prefix_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_product_ids' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(json_encode($productIds), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_prefix_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_run_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($runAt, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_finish_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($finishAt, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_schedule_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $scheduleType === 'once' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_schedule_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $scheduleType === 'hourly' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_schedule_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $scheduleType === 'daily' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_schedule_type_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $scheduleType === 'weekly' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_schedule_type_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $scheduleType === 'monthly' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_values_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo max(1, (int)($values['interval_value'] ?? 1));
ZONELY_MVC_CODE,
    ],
    'loop_foreach_0_1_2_3_5_10_as_retry' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ([0, 1, 2, 3, 5, 10] as $retry):
ZONELY_MVC_CODE,
    ],
    'value_retry' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $retry;
ZONELY_MVC_CODE,
    ],
    'value_values_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($values['max_retries'] ?? 5) === $retry ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_retry_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $retry === 0 ? _('Tekrar deneme') : $retry . ' ' . _('kez tekrar dene');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_schedules_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_values_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($values['is_active'] ?? 1) === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('schedulesAction');
ZONELY_MVC_CODE,
    ],
    'prepare_form_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$formId = $scheduleFormId ?? 'schedulesForm';
ZONELY_MVC_CODE,
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('schedulesAction');
ZONELY_MVC_CODE,
    ],
];
