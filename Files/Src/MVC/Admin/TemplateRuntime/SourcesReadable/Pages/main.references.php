<?php

return [
    'run_admin_main_references' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "references");
ZONELY_MVC_CODE,
    ],
    'if_get_target_references' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("target") == 'references') :
ZONELY_MVC_CODE,
    ],
    'if_get_action_get_all' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("action") == 'getAll') :
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
            $csrf = new CSRF('csrf-sessions', 'csrf-token');
            echo $csrf->input('insertReferences');
ZONELY_MVC_CODE,
    ],
    'elseif_elseif_get_action_delete_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
elseif (get("action") == 'delete' && get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_deletelastedbuys' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$deletelastedbuys = $db->prepare("DELETE FROM wReferences WHERE id = ?");
    $deletelastedbuys->execute(array(get("id")));
    load("/admin/referencess");
ZONELY_MVC_CODE,
    ],
    'else_admin_main_references' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_references_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_references' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'else_admin_main_references_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'run_admin_main_references_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
load('/404');
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_references_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
