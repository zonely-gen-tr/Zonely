<?php

return [
    'value_get_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserName($getAccount['id']);
ZONELY_MVC_CODE,
    ],
    'controller_url_badges_badges_image_upload_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Badges", "BadgesImageUploadController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_role_users_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsRoleUsersController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_user_add_role_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsUserAddRoleController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_user_remove_role_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsUserRemoveRoleController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_delete_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsDeleteController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_give_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsGiveController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsAddController");
ZONELY_MVC_CODE,
    ],
    'value_get_account_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getUserName($getAccount['id']);
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_list_controller_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_give_all_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsGiveAllController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_remove_all_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsRemoveAllController");
ZONELY_MVC_CODE,
    ],
];
