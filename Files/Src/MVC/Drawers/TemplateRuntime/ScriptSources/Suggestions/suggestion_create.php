<?php

return [
    'controller_url_suggestions_user_create_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Suggestions", "UserCreateController");
ZONELY_DRAWER_CODE,
    ],
];
