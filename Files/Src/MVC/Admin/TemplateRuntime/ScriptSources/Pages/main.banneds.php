<?php

return [
    'controller_url_banneds_banneds_histories_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Banneds", "BannedsHistoriesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_banneds_banneds_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Banneds", "BannedsController");
ZONELY_MVC_CODE,
    ],
    'controller_url_banneds_banneds_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Banneds", "BannedsController");
ZONELY_MVC_CODE,
    ],
];
