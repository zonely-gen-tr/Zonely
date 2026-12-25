<?php

return [
    'prepare_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$servers = $db->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
                                echo json_encode($servers);
ZONELY_MVC_CODE,
    ],
    'controller_url_seasons_seasons_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Seasons", "SeasonsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_seasons_seasons_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Seasons", "SeasonsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_seasons_seasons_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Seasons", "SeasonsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_seasons_seasons_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Seasons", "SeasonsAddController");
ZONELY_MVC_CODE,
    ],
];
