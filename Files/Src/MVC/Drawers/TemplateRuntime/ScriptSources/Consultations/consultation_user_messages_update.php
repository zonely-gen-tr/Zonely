<?php

return [
    'value_request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo get("id");
ZONELY_DRAWER_CODE,
    ],
    'controller_url_consultations_messages_user_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Consultations", "MessagesUserUpdateController");
ZONELY_DRAWER_CODE,
    ],
];
