<?php

return [
    'controller_url_giveaways_giveaways_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Giveaways", "GiveawaysListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_giveaways_giveaways_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Giveaways", "GiveawaysReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_giveaways_giveaways_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Giveaways", "GiveawaysDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_giveaways_giveaways_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Giveaways", "GiveawaysAddController");
ZONELY_MVC_CODE,
    ],
];
