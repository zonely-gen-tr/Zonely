<?php

return [
    'value_view_user_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $viewUserId;
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode((string)($getSettings['cashName'] ?? ''), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(array_map(static function ($name, $idx) { return ['name' => (string)$name, 'weight' => $idx, 'prefix' => ['text' => (string)$name, 'color' => '#94a3b8', 'style' => 'solid']]; }, $availableRoles, array_keys($availableRoles)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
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
    'controller_url_users_view_user_orders_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UserOrdersListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_user_products_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UserProductsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_user_credits_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UserCreditsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_supports_supports_user_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Supports", "SupportsUserListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_user_credits_list_controller_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UserCreditsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_user_redemptions_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UserRedemptionsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_user_appeals_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UserAppealsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_user_sessions_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UserSessionsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_admin_orders_licenses_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AdminOrders", "LicensesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_users_view_action_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "UsersViewActionController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_products_minecraft_transfer_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "ProductsMinecraftTransferController");
ZONELY_MVC_CODE,
    ],
    'controller_url_users_view_products_move_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("UsersView", "ProductsMoveController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_give_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsGiveController");
ZONELY_MVC_CODE,
    ],
    'controller_url_perms_perms_user_remove_role_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Perms", "PermsUserRemoveRoleController");
ZONELY_MVC_CODE,
    ],
];
