<?php

return [
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_users_users_messages_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Users", "UsersMessagesUpdateController");
ZONELY_DRAWER_CODE,
    ],
];
