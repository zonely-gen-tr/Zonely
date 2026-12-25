<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_goals' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$goals = $db->prepare("SELECT * FROM goals WHERE id = ?");
    $goals->execute(array(get("id")));
    $getGoals = $goals->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_goals' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGoals['active'] ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_goals_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGoals['active'] ? '' : 'style="display:none;"';
ZONELY_MVC_CODE,
    ],
    'value_get_goals_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getGoals['name']);
ZONELY_MVC_CODE,
    ],
    'value_get_goals_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getGoals['description']);
ZONELY_MVC_CODE,
    ],
    'value_get_goals_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int) $getGoals['current'];
ZONELY_MVC_CODE,
    ],
    'value_get_goals_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int) $getGoals['target'];
ZONELY_MVC_CODE,
    ],
    'value_get_goals_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGoals['repeatable'] ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_goals_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getGoals['is_required'] ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updateGoals');
ZONELY_MVC_CODE,
    ],
    'end_if_goals_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
