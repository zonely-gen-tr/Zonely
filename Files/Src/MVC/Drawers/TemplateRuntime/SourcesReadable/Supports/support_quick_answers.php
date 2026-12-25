<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "support");
ZONELY_DRAWER_CODE,
    ],
    'csrf_insert_support_quick_answers_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('insertSupportQuickAnswers');
ZONELY_DRAWER_CODE,
    ],
];
