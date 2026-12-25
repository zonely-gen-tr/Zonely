<?php

return [
    'controller_url_goals_goals_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Goals", "GoalsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_goals_goals_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Goals", "GoalsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_goals_goals_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Goals", "GoalsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_goals_goals_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Goals", "GoalsAddController");
ZONELY_MVC_CODE,
    ],
];
