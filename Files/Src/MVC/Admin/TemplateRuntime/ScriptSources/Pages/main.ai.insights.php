<?php

return [
    'controller_url_ai_insights' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AI", "Insights");
ZONELY_MVC_CODE,
    ],
    'controller_url_ai_upload' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AI", "upload");
ZONELY_MVC_CODE,
    ],
    'controller_url_ai_xml' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AI", "xml");
ZONELY_MVC_CODE,
    ],
    'controller_url_ai_delete' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("AI", "delete");
ZONELY_MVC_CODE,
    ],
];
