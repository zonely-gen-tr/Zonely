<?php

return [
    'controller_url_games_games_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Games", "GamesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_games_games_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Games", "GamesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_games_games_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Games", "GamesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_games_games_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Games", "GamesAddController");
ZONELY_MVC_CODE,
    ],
];
