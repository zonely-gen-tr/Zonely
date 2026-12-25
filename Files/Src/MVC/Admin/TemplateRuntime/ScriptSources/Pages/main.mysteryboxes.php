<?php

return [
    'controller_url_mystery_boxes_mystery_boxes_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("MysteryBoxes", "MysteryBoxesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_mystery_boxes_mystery_boxes_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("MysteryBoxes", "MysteryBoxesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_mystery_boxes_mystery_boxes_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("MysteryBoxes", "MysteryBoxesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_mystery_boxes_mystery_boxes_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("MysteryBoxes", "MysteryBoxesAddController");
ZONELY_MVC_CODE,
    ],
];
