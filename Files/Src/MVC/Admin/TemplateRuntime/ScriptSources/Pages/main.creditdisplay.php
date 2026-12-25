<?php

return [
    'controller_url_credits_manage_credits_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("CreditsManage", "CreditsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_credits_manage_credits_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("CreditsManage", "CreditsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_credits_manage_credits_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("CreditsManage", "CreditsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_credits_manage_credits_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("CreditsManage", "CreditsAddController");
ZONELY_MVC_CODE,
    ],
];
