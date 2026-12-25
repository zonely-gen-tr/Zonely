<?php

return [
    'if_hunt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$hunt):
ZONELY_MVC_CODE,
    ],
    'else_hunt_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_hunt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$hunt['id'];
ZONELY_MVC_CODE,
    ],
    'value_hunt_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['reward_amount'] ?? 1), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['description'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$hunt['id'];
ZONELY_MVC_CODE,
    ],
    'value_hunt_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['image_url'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_empty_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($huntEmptyImage, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_preview' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($huntPreview, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['image_url'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_start_at_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($startAtValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_end_at_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($endAtValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['spawn_min_delay'] ?? 20), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['spawn_max_delay'] ?? 60), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['priority'] ?? 1), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['cooldown_seconds'] ?? 300), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['daily_limit'] ?? 5), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_hunt_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($hunt['global_cap'] ?? 0), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'additional_value_hunt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($hunt['is_active'] ?? 1) === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'extended_additional_value_hunt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($hunt['show_leaderboard'] ?? 1) === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateHunt');
ZONELY_MVC_CODE,
    ],
    'end_if_hunt_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_hunt_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($hunt):
ZONELY_MVC_CODE,
    ],
    'end_if_hunt_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
