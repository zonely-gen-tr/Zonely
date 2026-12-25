<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "supportsettings");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["limitedBoxNumber"] == 0) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["limitedBoxNumber"] == 0) ? 'disabled' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["limitedBoxNumber"] != 0) ? $getSettings["limitedBoxNumber"] : '';
ZONELY_MVC_CODE,
    ],
    'run_admin_main_supportsettings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["supporttemplate"]
ZONELY_MVC_CODE,
    ],
    'value_get_settings_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getSettings["mailSupport"] == 1) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateSupportSettings');
ZONELY_MVC_CODE,
    ],
];
