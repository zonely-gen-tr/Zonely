<?php

return [
    'value_vote_product_rows' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($voteProductRows ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
ZONELY_MVC_CODE,
    ],
    'value_vote_product_variant_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($voteProductVariantMap ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
ZONELY_MVC_CODE,
    ],
    'value_vote_plugin_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($votePluginServers ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
ZONELY_MVC_CODE,
    ],
    'controller_url_votes_votes_site_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Votes', 'VotesSiteUpdateController');
ZONELY_MVC_CODE,
    ],
];
