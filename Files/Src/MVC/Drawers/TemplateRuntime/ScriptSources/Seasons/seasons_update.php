<?php

return [
    'prepare_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$servers = $db->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
                                echo json_encode($servers);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($getSeasons, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'controller_url_seasons_seasons_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Seasons", "SeasonsUpdateController");
ZONELY_MVC_CODE,
    ],
];
