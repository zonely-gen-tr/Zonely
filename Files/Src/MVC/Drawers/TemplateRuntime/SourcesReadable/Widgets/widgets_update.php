<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_widget_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$widgetTypes = require __ROOT__ . '/Files/Src/MVC/Config/widget-types.php';
$widgetStmt = $db->prepare("SELECT * FROM widgets WHERE id = ?");
    $widgetStmt->execute(array(get("id")));
    $getWidget = $widgetStmt->fetch();
    if (!$getWidget) {
        exit;
    }

    $widgetArea = $getWidget["area"] ?? "short";
    $widgetType = $getWidget["widget_type"] ?? "custom";
$legacyWidgetConfig = json_decode((string)($getWidget['custom_html'] ?? ''), true) ?: [];
if ($widgetType === 'social' && in_array($legacyWidgetConfig['platform'] ?? '', ['youtube','x'], true)) $widgetType = $legacyWidgetConfig['platform'];
if ($widgetType === 'discord' || ($widgetType === 'social' && ($legacyWidgetConfig['platform'] ?? '') === 'discord')) {
    $widgetType = 'legacy_discord';
    $widgetTypes = ['legacy_discord' => _('Discord (eklenti)')] + $widgetTypes;
}

ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_widget' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getWidget["title"] ?? '', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_widget_types_as_value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($widgetTypes as $value => $label) :
ZONELY_MVC_CODE,
    ],
    'value_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $value;
ZONELY_MVC_CODE,
    ],
    'value_widget_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $widgetType === $value ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $label;
ZONELY_MVC_CODE,
    ],
    'end_loop_widgets_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_widget_area' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $widgetArea === 'short' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_widget_area_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $widgetArea === 'wide' ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_widget_area_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($widgetArea, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_get_widget_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo !empty($getWidget["is_passive"]) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_widget_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $widgetType === 'custom' ? '' : 'd-none';
ZONELY_MVC_CODE,
    ],
    'value_get_widget_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getWidget["custom_html"] ?? '', ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateWidget');
ZONELY_MVC_CODE,
    ],
    'end_if_widgets_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'community_widget_editor' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require __ROOT__.'/Files/Src/MVC/Views/Community/widget-editor.php';
ZONELY_COMMUNITY_CODE
    ],
];
