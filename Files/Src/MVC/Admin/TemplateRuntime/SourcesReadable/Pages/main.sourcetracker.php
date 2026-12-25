<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "routefilters");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$sourceTrackerSettings = [
    'is_enabled' => 1,
    'is_required' => 1,
    'allow_skip' => 0,
    'reward_amount' => 0,
    'intro_title' => 'Katılım Soruları',
    'intro_description' => 'Kaydını tamamlamak için birkaç kısa soruyu yanıtla.',
    'success_title' => 'Yanıtların Kaydedildi',
    'success_description' => 'Katılım sorularını tamamladın.',
    'rules_enabled' => 0,
    'rules_intro_label' => 'Son bir adım!',
    'rules_title' => 'Sunucu Kurallarını Oku ve Kabul Et',
    'rules_items' => '',
    'modal_background_image' => '',
    'top_count' => 5,
];

$legacySourceTrackerSettings = [];
try {
    $settingsStmt = $db->query("SELECT `setting_key`, `setting_value` FROM `source_tracker_settings`");
    foreach (($settingsStmt ? $settingsStmt->fetchAll(PDO::FETCH_ASSOC) : []) as $row) {
        $key = trim((string)($row['setting_key'] ?? ''));
        $legacySourceTrackerSettings[$key] = (string)($row['setting_value'] ?? '');

        if (!array_key_exists($key, $sourceTrackerSettings)) {
            continue;
        }

        if (in_array($key, ['is_enabled', 'is_required', 'allow_skip', 'rules_enabled'], true)) {
            $sourceTrackerSettings[$key] = (int)($row['setting_value'] ?? 0) === 1 ? 1 : 0;
        } elseif ($key === 'reward_amount') {
            $sourceTrackerSettings[$key] = round((float)($row['setting_value'] ?? 0), 2);
        } elseif ($key === 'top_count') {
            $sourceTrackerSettings[$key] = max(1, (int)($row['setting_value'] ?? 5));
        } else {
            $sourceTrackerSettings[$key] = (string)($row['setting_value'] ?? '');
        }
    }
} catch (Throwable $ignored) {
}

if ($sourceTrackerSettings['intro_title'] === '' && !empty($legacySourceTrackerSettings['question_title'])) {
    $sourceTrackerSettings['intro_title'] = (string)$legacySourceTrackerSettings['question_title'];
}
if ($sourceTrackerSettings['intro_description'] === '' && !empty($legacySourceTrackerSettings['question_description'])) {
    $sourceTrackerSettings['intro_description'] = (string)$legacySourceTrackerSettings['question_description'];
}

$sourceTrackerModalBackgroundPreview = trim((string)($sourceTrackerSettings['modal_background_image'] ?? ''));
if ($sourceTrackerModalBackgroundPreview === '') {
    $sourceTrackerModalBackgroundPreview = '/Files/Assets/media/svg/avatars/blank.svg';
}
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$sourceTrackerSettings['is_enabled'] === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$sourceTrackerSettings['is_required'] === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$sourceTrackerSettings['allow_skip'] === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$sourceTrackerSettings['intro_title'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!function_exists("p2_load_ZonelySourceTrackerText")) { $__p2Unit = "@boot"; require __ROOT__."/Files/Controllers/ControllersAll.php"; } \p2_load_ZonelySourceTrackerText();
echo htmlspecialchars(ZonelySourceTrackerText::html((string)$sourceTrackerSettings['intro_description']), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$sourceTrackerSettings['success_title'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!function_exists("p2_load_ZonelySourceTrackerText")) { $__p2Unit = "@boot"; require __ROOT__."/Files/Controllers/ControllersAll.php"; } \p2_load_ZonelySourceTrackerText();
echo htmlspecialchars(ZonelySourceTrackerText::html((string)$sourceTrackerSettings['success_description']), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$sourceTrackerSettings['rules_enabled'] === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$sourceTrackerSettings['rules_intro_label'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$sourceTrackerSettings['rules_title'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$sourceTrackerSettings['rules_items'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_modal_background_preview' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($sourceTrackerModalBackgroundPreview, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_modal_background_preview_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($sourceTrackerModalBackgroundPreview, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$sourceTrackerSettings['reward_amount'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_source_tracker_settings_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$sourceTrackerSettings['top_count'];
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('saveSourceTrackerSettings');
ZONELY_MVC_CODE,
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertSourceTrackerSource');
ZONELY_MVC_CODE,
    ],
];
