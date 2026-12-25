<?php

return [
    'controller_url_supports_quick_answers_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "QuickAnswersUpdateController");
ZONELY_DRAWER_CODE,
    ],
];
