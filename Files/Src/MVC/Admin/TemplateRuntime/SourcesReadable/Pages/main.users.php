<?php

return [
    'run_admin_main_users' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "users");
ZONELY_MVC_CODE,
    ],
    'if_get_target_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'account') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'if_get_settings_usernameregister_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["usernameregister"] == 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_users' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_get_settings_namelastnameregister_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["namelastnameregister"] == 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_users_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'if_get_settings_tfa_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["tfa_status"] == 1) :
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_users_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');
            echo $csrf->input('insertUsers');
ZONELY_MVC_CODE,
    ],
    'else_admin_main_users' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_users_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_users_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_users_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_users_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_users_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
