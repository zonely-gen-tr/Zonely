<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "generalsettings");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$addons = json_decode($getSettings["addons"], true);
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["team"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["slogan"];
ZONELY_MVC_CODE,
    ],
    'if_addons_ingame_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($addons["ingame"] == 1):
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars(trim((string)($getSettings["ingameServer"] ?? "")), ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_general_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["tags"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["desc"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["facebook"] != '0') ? $getSettings["facebook"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["discord"] != '0') ? $getSettings["discord"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["twitter"] != '0') ? $getSettings["twitter"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["instagram"] != '0') ? $getSettings["instagram"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["youtube"] != '0') ? $getSettings["youtube"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["mail"] != '0') ? $getSettings["mail"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["phone"] != '0') ? $getSettings["phone"] : null;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["whatsapp"] != '0') ? $getSettings["whatsapp"] : null;
ZONELY_MVC_CODE,
    ],
    'additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["adress"];
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo mvc_asset_file_component($getSettings['logo'] ?? '');
ZONELY_MVC_CODE,
    ],
    'extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo mvc_asset_extension_component($getSettings['logoType'] ?? 'png', 'png');
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["favicon"];
ZONELY_MVC_CODE,
    ],
    'extended_extended_extended_extended_additional_value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["faviconType"];
ZONELY_MVC_CODE,
    ],
    'value_admin_main_general_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (file_exists(__ROOT__ . "/Files/Assets/img/extras/favicon.png")) ? "/Files/Assets/img/extras/favicon.png" : null;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateSettings');
ZONELY_MVC_CODE,
    ],
];
