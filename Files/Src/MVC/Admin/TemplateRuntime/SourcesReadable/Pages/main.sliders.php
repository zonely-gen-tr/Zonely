<?php

return [
    'run_admin_main_sliders' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "sliders");
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertSliders');
ZONELY_MVC_CODE,
    ],
];
