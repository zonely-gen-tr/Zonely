<?php

return [
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertSupportCenterSupportCenterCategories');
ZONELY_MVC_CODE,
    ],
];
