<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$seasons = $db->prepare("SELECT * FROM seasons WHERE id = ?");
    $seasons->execute(array(get("id")));
    $getSeasons = $seasons->fetch();
    $table_columns = json_decode($getSeasons['table_columns'] ?? '[]', true);
    $servers_json  = json_decode($getSeasons['servers_json']   ?? '[]', true);
    $pluginServers = $db->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")
        ->fetchAll(PDO::FETCH_ASSOC);
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['title']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['connection_type'] === 'local' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['connection_type'] === 'remote' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['connection_type'] === 'remote' ? 'block' : 'none';
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['host']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['database']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['port']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['username']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['password']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['table_name']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['username_column']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getSeasons['score_column']);
ZONELY_MVC_CODE,
    ],
    'value_get_seasons_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['season_mode'] === 'fixed' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['season_mode'] === 'permanent' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['season_mode'] === 'permanent' ? 'none' : 'flex';
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['season_start'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['season_end'];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['season_active'] == 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['season_active'] == 0 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'prepare_table_columns' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$table_columns = json_decode($getSeasons['table_columns'] ?? '[]', true);
ZONELY_MVC_CODE,
    ],
    'if_empty_table_columns' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($table_columns)):
ZONELY_MVC_CODE,
    ],
    'loop_foreach_table_columns_as_col' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($table_columns as $col):
ZONELY_MVC_CODE,
    ],
    'value_col' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($col['title']);
ZONELY_MVC_CODE,
    ],
    'value_col_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($col['name']);
ZONELY_MVC_CODE,
    ],
    'end_loop_seasons_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'else_seasons_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_seasons_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['has_reward'] === '0' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['has_reward'] === '1' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_seasons' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSeasons['has_reward'] === '1' ? 'block' : 'none';
ZONELY_MVC_CODE,
    ],
    'prepare_servers_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$servers_json = json_decode($getSeasons['servers_json'] ?? '[]', true);
                        $plugin_servers = $db->query("SELECT id, name FROM plugin_servers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_servers_json_as_s_index_server' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($servers_json as $sIndex => $server):
ZONELY_MVC_CODE,
    ],
    'value_s_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sIndex;
ZONELY_MVC_CODE,
    ],
    'value_s_index_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sIndex;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_plugin_servers_as_srv' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($plugin_servers as $srv):
ZONELY_MVC_CODE,
    ],
    'value_srv' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $srv['id'];
ZONELY_MVC_CODE,
    ],
    'value_srv_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $srv['id'] == $server['id'] ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_srv_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($srv['name']);
ZONELY_MVC_CODE,
    ],
    'end_loop_seasons_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_s_index_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sIndex;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_server_commands_as_c_index_cmd' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($server['commands'] as $cIndex => $cmd):
ZONELY_MVC_CODE,
    ],
    'value_s_index_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sIndex;
ZONELY_MVC_CODE,
    ],
    'value_c_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cIndex;
ZONELY_MVC_CODE,
    ],
    'value_cmd' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cmd['cmd']);
ZONELY_MVC_CODE,
    ],
    'value_s_index_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sIndex;
ZONELY_MVC_CODE,
    ],
    'value_c_index_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cIndex;
ZONELY_MVC_CODE,
    ],
    'value_cmd_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($cmd['desc']);
ZONELY_MVC_CODE,
    ],
    'end_loop_seasons_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_s_index_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $sIndex;
ZONELY_MVC_CODE,
    ],
    'end_loop_seasons_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateSeasons');
ZONELY_MVC_CODE,
    ],
    'end_if_seasons_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'community_season_editor' => ['kind'=>'php','code'=><<<'ZONELY_COMMUNITY_CODE'
require __ROOT__.'/Files/Src/MVC/Views/Community/season-editor.php';
ZONELY_COMMUNITY_CODE
    ],
];
