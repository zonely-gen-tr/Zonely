<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_area' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$area = $db->prepare("SELECT * FROM areas WHERE id = ?");
    $area->execute(array(get("id")));
    $getAreas = $area->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_areas' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getAreas['name']);
ZONELY_MVC_CODE,
    ],
    'value_get_areas_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getAreas['description']);
ZONELY_MVC_CODE,
    ],
    'value_get_areas_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAreas['type'] === 'text' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_areas_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAreas['type'] === 'number' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_areas_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAreas['is_public'] ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_areas_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAreas['is_required'] ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateAreas');
ZONELY_MVC_CODE,
    ],
    'end_if_areas_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
