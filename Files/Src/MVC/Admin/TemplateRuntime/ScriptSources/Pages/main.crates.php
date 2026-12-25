<?php

return [
    'value_product_variant_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($productVariantMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_plugin_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($pluginServers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_crates_crates_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Crates", "CratesListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_crates_crates_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Crates", "CratesReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_crates_crates_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Crates", "CratesDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_crates_crates_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Crates", "CratesAddController");
ZONELY_MVC_CODE,
    ],
];
