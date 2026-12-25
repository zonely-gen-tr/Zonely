<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_banneds' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$banneds = $db->prepare("SELECT * FROM nodes WHERE id = ?");
    $banneds->execute(array(get("id")));
    $listenersList = $banneds->fetch();
    $banneds2 = $db->prepare("SELECT * FROM hostingnodes WHERE nodeID = ?");
    $banneds2->execute(array(get("id")));
    $getNode = $banneds2->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["title"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["ip"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["alias"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["content"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["svg"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["eggOption"] == 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_node_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["eggOption"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_node_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["eggOption"] == 2) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_node_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["ram"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["disk"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["cpu"];
ZONELY_MVC_CODE,
    ],
    'value_get_node_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["serverOption"] == 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_node_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["serverOption"] != 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["serverOption"] == 0) ? "display: none;" : "display: block;";
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["price"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["port"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["mysql"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["backup"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["serverOption"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["serverOption"] == 2) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["serverOption"] == 3) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNode["serverOption"] == 4) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["color"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["image"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["image_type"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["image"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_node' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNode["image_type"];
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
                    echo $csrf->input('updateHosting');
ZONELY_MVC_CODE,
    ],
    'end_if_hosting_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
