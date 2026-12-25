<?php

return [
    'controller_url_admin_orders_admin_orders_action_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AdminOrders", "AdminOrdersActionController");
ZONELY_MVC_CODE,
    ],
    'controller_url_admin_orders_products_minecraft_transfer_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AdminOrders", "ProductsMinecraftTransferController");
ZONELY_MVC_CODE,
    ],
    'controller_url_admin_orders_products_move_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AdminOrders", "ProductsMoveController");
ZONELY_MVC_CODE,
    ],
    'controller_url_admin_orders_licenses_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AdminOrders", "LicensesListController");
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_0_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (($addons["smmPanel"] ?? 0) == 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_orders' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'controller_url_admin_orders_licenses_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AdminOrders", "LicensesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_admin_orders_licenses_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AdminOrders", "LicensesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
];
