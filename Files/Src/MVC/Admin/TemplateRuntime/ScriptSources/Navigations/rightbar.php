<?php

return [
    'controller_url_supports_supports_total_viewing_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Supports", "SupportsTotalViewingController");
ZONELY_MVC_CODE,
    ],
];
