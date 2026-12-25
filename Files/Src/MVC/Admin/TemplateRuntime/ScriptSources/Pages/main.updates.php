<?php

return [
    'controller_url_updates_updates_file_upload_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo '/Files/Api/digital-release/upload.php';
ZONELY_MVC_CODE,
    ],
    'controller_url_updates_updates_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Updates", "UpdatesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_updates_updates_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Updates", "UpdatesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_updates_updates_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Updates", "UpdatesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_updates_updates_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Updates", "UpdatesAddController");
ZONELY_MVC_CODE,
    ],
];
