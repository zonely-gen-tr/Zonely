<?php

return [
    'value_mg_reward_product_variant_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(
    $mgRewardProductVariantMap,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
ZONELY_MVC_CODE,
    ],
    'value_mg_reward_plugin_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode(
    $mgRewardPluginServers,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
ZONELY_MVC_CODE,
    ],
];
