<?php

return [
    'controller_url_users_users_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Users", "UsersListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_users_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Users", "UsersReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_users_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Users", "UsersDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_users_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Users", "UsersAddController");
ZONELY_MVC_CODE,
    ],
];
