<?php

return [
    'controller_url_images_images_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Images", "ImagesListController");
ZONELY_MVC_CODE,
    ],
    'value_images_empty_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($imagesEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'controller_url_images_images_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Images", "ImagesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_images_images_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Images", "ImagesAddController");
ZONELY_MVC_CODE,
    ],
];
