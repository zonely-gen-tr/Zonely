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
    'controller_url_scratchcards_scratchcards_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Scratchcards", "ScratchcardsListController");
ZONELY_MVC_CODE,
    ],
    'controller_url_scratchcards_scratchcards_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Scratchcards", "ScratchcardsReorderController");
ZONELY_MVC_CODE,
    ],
    'controller_url_scratchcards_scratchcards_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Scratchcards", "ScratchcardsDeleteSelectedController");
ZONELY_MVC_CODE,
    ],
    'controller_url_scratchcards_scratchcards_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Scratchcards", "ScratchcardsAddController");
ZONELY_MVC_CODE,
    ],
];
