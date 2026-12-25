<?php

return [
    'if_match' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$match):
ZONELY_MVC_CODE,
    ],
    'else_bettings_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_match' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$match['id'];
ZONELY_MVC_CODE,
    ],
    'value_match_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($match['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_match_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($match['home_team'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_match_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($match['away_team'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_match_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($match['odd_home'] ?? 1.75), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_match_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($match['odd_away'] ?? 1.75), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_match_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($match['min_bet'] ?? 1), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_match_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($match['max_bet'] ?? 50), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_starts_at_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($startsAtValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_status_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$statusOptions = [
                    'OPEN' => 'Seçime Açık',
                    'IN_PROGRESS' => 'Karşılaşma Başladı',
                    'WAITING_RESULT' => 'Sonuç Bekleniyor',
                    'FINISHED' => 'Dağıtım Bekliyor',
                    'DISTRIBUTED' => 'Dağıtıldı',
                ];
                $currentStatus = strtoupper((string)($match['status'] ?? 'OPEN'));
                foreach ($statusOptions as $value => $label):
ZONELY_MVC_CODE,
    ],
    'value_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_current_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $currentStatus === $value ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_bettings_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'prepare_winner_side' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$winnerSide = strtoupper((string)($match['winner_side'] ?? ''));
ZONELY_MVC_CODE,
    ],
    'value_winner_side' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $winnerSide === '' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_winner_side_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $winnerSide === 'HOME' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_winner_side_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $winnerSide === 'AWAY' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateBettings');
ZONELY_MVC_CODE,
    ],
    'end_if_bettings_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_match_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($match):
ZONELY_MVC_CODE,
    ],
    'end_if_bettings_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
