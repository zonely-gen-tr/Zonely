<?php

return [
    'if_cursor_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$cursorRow):
ZONELY_MVC_CODE,
    ],
    'else_cursors_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_cursor_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$cursorRow['id'];
ZONELY_MVC_CODE,
    ],
    'value_cursor_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($cursorRow['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_cursor_type_meta_as_cursor_type_key_cursor_type_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($cursorTypeMeta as $cursorTypeKey => $cursorTypeItem):
ZONELY_MVC_CODE,
    ],
    'value_cursor_type_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cursorTypeKey, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_cursor_row_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strtoupper((string)($cursorRow['cursor_type'] ?? '')) === $cursorTypeKey ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_cursor_type_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$cursorTypeItem['label'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_cursors_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_cursor_row_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($cursorRow['hotspot_x'] ?? 0), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_cursor_row_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($cursorRow['hotspot_y'] ?? 0), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_cursor_row_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($cursorRow['is_active'] ?? 0) === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_cursor_row_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$cursorRow['id'];
ZONELY_MVC_CODE,
    ],
    'value_cursor_row_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($cursorRow['image_url'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_cursor_empty_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cursorEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_preview_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($previewImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateCursors');
ZONELY_MVC_CODE,
    ],
    'end_if_cursors_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_cursor_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($cursorRow):
ZONELY_MVC_CODE,
    ],
    'end_if_cursors_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_cursor_row_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($cursorRow):
ZONELY_MVC_CODE,
    ],
    'end_if_cursors_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
