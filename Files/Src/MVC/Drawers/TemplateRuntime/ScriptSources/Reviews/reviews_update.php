<?php

return [
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'controller_url_reviews_reviews_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Reviews", "ReviewsUpdateController");
ZONELY_MVC_CODE,
    ],
];
