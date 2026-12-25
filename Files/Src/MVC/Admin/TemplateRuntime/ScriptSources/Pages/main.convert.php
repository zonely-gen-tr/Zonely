<?php

return [
    'controller_url_convert_convert_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Convert", "ConvertController");
ZONELY_MVC_CODE,
    ],
];
