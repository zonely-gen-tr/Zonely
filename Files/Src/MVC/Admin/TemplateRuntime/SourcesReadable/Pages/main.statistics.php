<?php

return [
    'prepare_cash_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "histories");
$cashName = $getSettings["cashName"] ?? '';
ZONELY_MVC_CODE,
    ],
];
