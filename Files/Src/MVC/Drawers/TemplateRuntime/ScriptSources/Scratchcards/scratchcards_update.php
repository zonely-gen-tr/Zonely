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
    'controller_url_scratchcards_scratchcards_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Scratchcards", "ScratchcardsUpdateController");
ZONELY_MVC_CODE,
    ],
];
