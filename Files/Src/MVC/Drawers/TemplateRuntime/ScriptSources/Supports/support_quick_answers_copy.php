<?php

return [
    'controller_url_supports_quick_answers_copy_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "QuickAnswersCopyController");
ZONELY_DRAWER_CODE,
    ],
];
