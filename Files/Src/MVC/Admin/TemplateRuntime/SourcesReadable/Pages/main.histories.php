<?php

return [
    'prepare_history_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount['id'], 'histories');
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$historyCsrf = new CSRF('csrf-sessions', 'csrf-token');
ZONELY_MVC_CODE,
    ],
    'value_history_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $historyCsrf->input('filtersHistoryActions');
ZONELY_MVC_CODE,
    ],
];
