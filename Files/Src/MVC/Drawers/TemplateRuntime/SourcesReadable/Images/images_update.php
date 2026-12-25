<?php

return [
    'if_image_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$imageRow):
ZONELY_MVC_CODE,
    ],
    'else_images_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_image_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$imageRow['id'];
ZONELY_MVC_CODE,
    ],
    'value_image_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($imageRow['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_image_row_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($imageRow['slug'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_image_row_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($imageRow['image_url'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_image_row_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($imageRow['image_url'] ?? '#'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateImages');
ZONELY_MVC_CODE,
    ],
    'end_if_images_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_image_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($imageRow):
ZONELY_MVC_CODE,
    ],
    'end_if_images_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_image_row_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($imageRow):
ZONELY_MVC_CODE,
    ],
    'end_if_images_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
