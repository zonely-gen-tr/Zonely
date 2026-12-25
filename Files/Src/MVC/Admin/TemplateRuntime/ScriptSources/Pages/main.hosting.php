<?php

return [
    'controller_url_hosting_hosting_list_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Hosting", "HostingListController");
ZONELY_MVC_CODE,
    ],
];
