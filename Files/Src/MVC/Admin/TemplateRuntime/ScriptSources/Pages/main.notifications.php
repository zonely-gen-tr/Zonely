<?php

return [
    'controller_url_notifications_notifications_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Notifications", "NotificationsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_notifications_notifications_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Notifications", "NotificationsCopyController");
ZONELY_MVC_CODE,
    ],
    'controller_url_notifications_notifications_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Notifications", "NotificationsUpdateController");
ZONELY_MVC_CODE,
    ],
    'controller_url_notifications_notifications_edit_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Notifications", "NotificationsEditController");
ZONELY_MVC_CODE,
    ],
    'controller_url_notifications_notifications_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Notifications", "NotificationsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_notifications_notifications_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Notifications", "NotificationsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_notifications_notifications_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Notifications", "NotificationsAddController");
ZONELY_MVC_CODE,
    ],
];
