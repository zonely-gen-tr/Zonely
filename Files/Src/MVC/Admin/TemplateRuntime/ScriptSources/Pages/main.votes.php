<?php

return [
    'value_vote_product_rows' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($voteProductRows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_vote_product_variant_map' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($voteProductVariantMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'value_vote_plugin_servers' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($votePluginServers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_MVC_CODE,
    ],
    'controller_url_votes_votes_sites_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Votes', 'VotesSitesListController');
ZONELY_MVC_CODE,
    ],
    'controller_url_votes_votes_logs_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Votes', 'VotesLogsController');
ZONELY_MVC_CODE,
    ],
    'controller_url_votes_votes_sites_delete_selected_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Votes', 'VotesSitesDeleteSelectedController');
ZONELY_MVC_CODE,
    ],
    'controller_url_votes_votes_sites_reorder_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Votes', 'VotesSitesReorderController');
ZONELY_MVC_CODE,
    ],
    'controller_url_votes_votes_settings_save_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Votes', 'VotesSettingsSaveController');
ZONELY_MVC_CODE,
    ],
    'controller_url_votes_votes_site_add_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('Votes', 'VotesSiteAddController');
ZONELY_MVC_CODE,
    ],
];
