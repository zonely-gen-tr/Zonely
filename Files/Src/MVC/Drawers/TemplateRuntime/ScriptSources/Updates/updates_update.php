<?php

return [
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'controller_url_updates_updates_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Updates", "UpdatesUpdateController");
ZONELY_MVC_CODE,
    ],
];
