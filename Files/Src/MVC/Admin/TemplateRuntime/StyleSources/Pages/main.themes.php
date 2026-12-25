<?php

return [
    'value_t' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($t['anim_cards_easing']);
ZONELY_MVC_CODE,
    ],
    'value_t_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['anim_hover_duration'];
ZONELY_MVC_CODE,
    ],
    'value_t_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['skeleton_duration'];
ZONELY_MVC_CODE,
    ],
    'value_t_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$t['skeleton_radius'];
ZONELY_MVC_CODE,
    ],
];
