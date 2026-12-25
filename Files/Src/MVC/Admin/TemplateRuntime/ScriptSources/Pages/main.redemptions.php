<?php

return [
    'controller_url_redemptions_redemptions_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Redemptions", "RedemptionsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_redemptions_redemptions_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Redemptions", "RedemptionsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_redemptions_redemptions_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Redemptions", "RedemptionsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_redemptions_redemptions_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Redemptions", "RedemptionsAddController");
ZONELY_MVC_CODE,
    ],
];
