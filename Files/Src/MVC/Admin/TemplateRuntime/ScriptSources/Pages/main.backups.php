<?php

return [
    'controller_url_backups_backups_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Backups', 'BackupsListController');
ZONELY_MVC_CODE,
    ],
    'controller_url_backups_backups_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Backups", "BackupsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_backups_backups_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Backups", "BackupsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_backups_backups_restore_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Backups', 'BackupsRestoreController');
ZONELY_MVC_CODE,
    ],
    'controller_url_backups_backups_create_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Backups', 'BackupsCreateController');
ZONELY_MVC_CODE,
    ],
];
