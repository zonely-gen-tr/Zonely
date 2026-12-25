<?php

return [
    'controller_url_special_pages_special_pages_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SpecialPages", "SpecialPagesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_special_pages_special_pages_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SpecialPages", "SpecialPagesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_special_pages_special_pages_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SpecialPages", "SpecialPagesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_special_pages_special_pages_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SpecialPages", "SpecialPagesAddController");
ZONELY_MVC_CODE,
    ],
];
