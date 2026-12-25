<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "routefilters");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$imagesEmptyImage = '/Files/Assets/media/svg/avatars/blank.svg';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('deleteImages');
ZONELY_MVC_CODE,
    ],
    'value_images_empty_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($imagesEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_images_empty_image_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($imagesEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertImages');
ZONELY_MVC_CODE,
    ],
];
