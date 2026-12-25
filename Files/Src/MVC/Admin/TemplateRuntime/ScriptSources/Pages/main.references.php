<?php

return [
    'controller_url_references_references_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("References", "ReferencesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_references_references_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("References", "ReferencesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_references_references_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("References", "ReferencesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_references_references_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("References", "ReferencesAddController");
ZONELY_MVC_CODE,
    ],
];
