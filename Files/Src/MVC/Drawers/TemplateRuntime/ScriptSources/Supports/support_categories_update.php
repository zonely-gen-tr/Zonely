<?php

return [
    'controller_url_supports_categories_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers("Supports", "CategoriesUpdateController");
ZONELY_DRAWER_CODE,
    ],
];
