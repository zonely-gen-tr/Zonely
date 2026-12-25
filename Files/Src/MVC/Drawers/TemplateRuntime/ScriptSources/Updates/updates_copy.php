<?php

return [
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'controller_url_updates_updates_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Updates", "UpdatesCopyController");
ZONELY_MVC_CODE,
    ],
];
