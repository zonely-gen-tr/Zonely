<?php

return [
    'controller_url_smm_provider_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SMM", "ProviderListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_smm_provider_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SMM", "ProviderDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_smm_provider_sync_services_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SMM", "ProviderSyncServicesController");
ZONELY_MVC_CODE,
    ],
    'controller_url_smm_provider_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("SMM", "ProviderAddController");
ZONELY_MVC_CODE,
    ],
];
