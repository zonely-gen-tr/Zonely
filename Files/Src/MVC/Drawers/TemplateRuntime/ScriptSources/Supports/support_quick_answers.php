<?php

return [
    'controller_url_supports_quick_answers_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "QuickAnswersListController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_quick_answers_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "QuickAnswersAddController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_quick_answers_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "QuickAnswersReorderController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_quick_answers_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "QuickAnswersDeleteSelectedController");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_supports_quick_answers_add_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "QuickAnswersAddController");
ZONELY_DRAWER_CODE,
    ],
];
