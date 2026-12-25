<?php

return [
    'if_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'if (get("action") == \'getAll\') : ',
    ],
    'elseif_get_action_equal_bans' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == \'bans\') : ',
    ],
    'elseif_get_action_equal_mutes' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == \'mutes\') : ',
    ],
    'elseif_get_action_equal_warnings' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == \'warnings\') : ',
    ],
    'else_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'result_go' => [
        'kind' => 'php',
        'code' => 'echo go("/404"); ',
    ],
    'end_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
