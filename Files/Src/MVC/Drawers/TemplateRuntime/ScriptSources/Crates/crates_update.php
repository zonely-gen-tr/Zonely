<?php

return [
    'value_product_variant_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($productVariantMap ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
ZONELY_MVC_CODE,
    ],
    'value_plugin_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($pluginServers ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
ZONELY_MVC_CODE,
    ],
    'controller_url_crates_crates_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Crates", "CratesUpdateController");
ZONELY_MVC_CODE,
    ],
];
