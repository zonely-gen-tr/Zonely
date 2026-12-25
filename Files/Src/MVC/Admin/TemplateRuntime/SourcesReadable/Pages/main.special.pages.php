<?php

return [
    'run_admin_main_special_pages' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "specialpages");
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertSpecialPages');
ZONELY_MVC_CODE,
    ],
];
