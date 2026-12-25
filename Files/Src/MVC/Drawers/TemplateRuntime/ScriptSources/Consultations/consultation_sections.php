<?php

return [
    'controller_url_consultations_sections_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Consultations", "SectionsListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_consultations_sections_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Consultations", "SectionsAddController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_consultations_sections_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Consultations", "SectionsReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_consultations_sections_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Consultations", "SectionsDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_consultations_sections_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Consultations", "SectionsAddController");
ZONELY_DRAWER_CODE,
    ],
];
