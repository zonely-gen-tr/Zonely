<?php

return [
    'privacy_inline' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
\p2_load_ZonelyPrivacy();
\ZonelyPrivacy::adminRows($db,'policy',(int)$getAccount['id']);
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "pages");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$queryies = $db->query("SELECT * FROM pages WHERE 1");
$getPagesListener = $queryies->fetch();
ZONELY_MVC_CODE,
    ],
    'prepare_current_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$currentType = $getPagesListener["editorType"];
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getPagesListener["editorType"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getPagesListener["editorType"] == 2) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_current_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($currentType == 2 ? '' : 'display: none;');
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPagesListener["htmlHeaderAlt"];
ZONELY_MVC_CODE,
    ],
    'value_current_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($currentType == 2 ? '' : 'display: none;');
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPagesListener["scriptsHome"];
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPagesListener["htmlGizlilik"];
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPagesListener["htmlSatis"];
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPagesListener["htmlKayit"];
ZONELY_MVC_CODE,
    ],
    'value_current_type_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($currentType == 2 ? '' : 'display: none;');
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPagesListener["portfolyo"];
ZONELY_MVC_CODE,
    ],
    'value_current_type_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($currentType == 2 ? '' : 'display: none;');
ZONELY_MVC_CODE,
    ],
    'value_get_pages_listener_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getPagesListener["whois"];
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updatePageSettings');
ZONELY_MVC_CODE,
    ],
];
