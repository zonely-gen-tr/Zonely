<?php

return [
    'controller_url_api_keys_api_key_get_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('ApiKeys', 'ApiKeyGetController');
ZONELY_MVC_CODE,
    ],
    'controller_url_api_keys_api_keys_reset_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('ApiKeys', 'ApiKeysResetController');
ZONELY_MVC_CODE,
    ],
    'controller_url_api_keys_api_status_toggle_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers('ApiKeys', 'ApiStatusToggleController');
ZONELY_MVC_CODE,
    ],
];
