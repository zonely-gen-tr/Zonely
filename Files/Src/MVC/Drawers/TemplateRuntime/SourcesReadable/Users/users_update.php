<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$account = $db->prepare("SELECT * FROM userslist WHERE id = ?");
    $account->execute(array(get("id")));
    $getAccount = $account->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'if_get_settings_usernameregister_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["usernameregister"] == 1):
ZONELY_MVC_CODE,
    ],
    'value_get_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["nick"];
ZONELY_MVC_CODE,
    ],
    'end_if_users_update' => [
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
    'value_get_account_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["subname"];
ZONELY_MVC_CODE,
    ],
    'value_get_account_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["lastname"];
ZONELY_MVC_CODE,
    ],
    'end_if_users_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_get_account_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["email"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getSettings["cashName"];
ZONELY_MVC_CODE,
    ],
    'value_get_account_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getAccount["credit"];
ZONELY_MVC_CODE,
    ],
    'if_get_settings_tfa_status_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($getSettings["tfa_status"] == 1) :
ZONELY_MVC_CODE,
    ],
    'value_get_account_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getAccount["tfa_status"] == 0) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'value_get_account_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getAccount["tfa_status"] == 1) ? 'selected="selected"' : null;
ZONELY_MVC_CODE,
    ],
    'end_if_users_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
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
                    echo $csrf->input('updateUsers');
ZONELY_MVC_CODE,
    ],
    'end_if_users_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
