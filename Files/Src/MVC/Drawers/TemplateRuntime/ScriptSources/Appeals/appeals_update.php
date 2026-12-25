<?php

return [
    'loop_foreach_get_questions_as_q' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($getQuestions as $q):
ZONELY_MVC_CODE,
    ],
    'value_q' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo json_encode($q, JSON_UNESCAPED_UNICODE);
ZONELY_MVC_CODE,
    ],
    'end_loop_appeals_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'controller_url_appeals_appeals_update_controller' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo getControllers("Appeals", "AppealsUpdateController");
ZONELY_MVC_CODE,
    ],
];
