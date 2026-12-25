<?php

return [
    'controller_url_search_search_admin_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Search", "SearchAdminController");
ZONELY_MVC_CODE,
    ],
];
