<?php

return [
    'if_get_id_get_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id") && get("type")) :
ZONELY_MVC_CODE,
    ],
    'if_strpos_get_type_ban_false_banneds_db_prepare_select_from_punishme' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (strpos(get("type"), "BAN") !== false) {
        $banneds = $db->prepare("SELECT * FROM punishments WHERE id = ?");
        $banneds->execute(array(get("id")));
        $listenersList = $banneds->fetch();
    } elseif (strpos(get("type"), "MUTE") !== false) {
        $banneds = $db->prepare("SELECT * FROM mutes WHERE id = ?");
        $banneds->execute(array(get("id")));
        $listenersList = $banneds->fetch();
    } elseif (strpos(get("type"), "WARNING") !== false) {
        $banneds = $db->prepare("SELECT * FROM warnings WHERE id = ?");
        $banneds->execute(array(get("id")));
        $listenersList = $banneds->fetch();
    }
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $listenersList["reason"];
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "BAN") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "BAN") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "IP_BAN") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "IP_BAN") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "HWID_BAN") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "HWID_BAN") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "MUTE") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "MUTE") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "IP_MUTE") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "IP_MUTE") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "HWID_MUTE") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'value_listeners_list_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "HWID_MUTE") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "WARNING") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "WARNING") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "IP_WARNING") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "IP_WARNING") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "HWID_WARNING") ? 'active' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["type"] == "HWID_WARNING") ? 'checked="checked"' : null;
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["duration"] == null) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["duration"] != null) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($listenersList["duration"] == null) ? "display: none;" : "display: block;";
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_listeners_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $listenersList["duration"];
ZONELY_MVC_CODE,
    ],
    'request_id_additional' => [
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
                    echo $csrf->input('updateBanneds');
ZONELY_MVC_CODE,
    ],
    'end_if_banneds_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
