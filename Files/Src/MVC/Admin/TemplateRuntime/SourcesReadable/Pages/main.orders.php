<?php

return [
    'prepare_account' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "licenses");

$account = $db->prepare("SELECT * FROM userslist WHERE id = ?");
$account->execute(array($getAdmin["id"]));
$getAccount = $account->fetch();

$settings = $db->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
$getSettings = $settings->fetch();
$addons = json_decode($getSettings["addons"], true);
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
ZONELY_MVC_CODE,
    ],
    'if_get_target_license' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'license') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'if_addons_smm_panel_0_1' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (($addons["smmPanel"] ?? 0) == 1):
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_orders' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('moveProducts');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_orders_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_orders' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_orders' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_orders_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
