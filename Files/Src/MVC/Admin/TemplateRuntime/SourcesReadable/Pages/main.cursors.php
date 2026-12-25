<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "routefilters");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$cursorEmptyImage = '/Files/Assets/media/svg/avatars/blank.svg';

$cursorTypeMeta = [
    'DEFAULT' => [
        'label' => _('Standart'),
    ],
    'POINTER' => [
        'label' => _('Tıklanabilir'),
    ],
    'TEXT' => [
        'label' => _('Yazı'),
    ],
    'MOVE' => [
        'label' => _('Taşıma'),
    ],
    'GRAB' => [
        'label' => _('Tutma'),
    ],
    'GRABBING' => [
        'label' => _('Tutuluyor'),
    ],
    'NOT_ALLOWED' => [
        'label' => _('Yasaklı'),
    ],
    'WAIT' => [
        'label' => _('Bekleme'),
    ],
    'PROGRESS' => [
        'label' => _('İşlemde'),
    ],
    'HELP' => [
        'label' => _('Yardım'),
    ],
    'CROSSHAIR' => [
        'label' => _('Nişangâh'),
    ],
    'ZOOM_IN' => [
        'label' => _('Yakınlaştır'),
    ],
    'ZOOM_OUT' => [
        'label' => _('Uzaklaştır'),
    ],
];
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('deleteCursors');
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
    'value_cursor_type_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$cursorTypeItem['label'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_cursors' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_cursor_empty_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cursorEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_cursor_empty_image_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cursorEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertCursors');
ZONELY_MVC_CODE,
    ],
];
