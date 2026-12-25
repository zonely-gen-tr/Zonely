<?php

return [
    'if_mystery_box' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$mysteryBox):
ZONELY_MVC_CODE,
    ],
    'else_mysteryboxes_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_mystery_box' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$mysteryBox['id'];
ZONELY_MVC_CODE,
    ],
    'value_mystery_box_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($mysteryBox['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_mystery_box_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($mysteryBox['box_count'] ?? 25), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_mystery_box_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($mysteryBox['scoreboard_limit'] ?? 5), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_mystery_box_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($mysteryBox['min_bet'] ?? 1), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_mystery_box_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($mysteryBox['max_bet'] ?? 50), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'loop_foreach_difficulties_as_key_difficulty' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($difficulties as $key => $difficulty):
ZONELY_MVC_CODE,
    ],
    'value_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo !empty($difficulty['enabled']) ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_difficulty_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$difficulty['label'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$difficulty['label'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$difficulty['multiplier'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_key_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_difficulty_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$difficulty['chance'], ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_mysteryboxes_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateMysteryBoxes');
ZONELY_MVC_CODE,
    ],
    'end_if_mysteryboxes_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_mystery_box_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($mysteryBox):
ZONELY_MVC_CODE,
    ],
    'end_if_mysteryboxes_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
