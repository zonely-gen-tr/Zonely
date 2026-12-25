<?php

return [
    'controller_url_consultations_user_create_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Consultations", "UserCreateController");
ZONELY_DRAWER_CODE,
    ],
];
