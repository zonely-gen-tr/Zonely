<?php

return [
    'if_site' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$site):
ZONELY_MVC_CODE,
    ],
    'else_votes_site_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_site' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$site['id'];
ZONELY_MVC_CODE,
    ],
    'value_site_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_site_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($site['is_enabled'] ?? 1) === 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_site_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($site['is_enabled'] ?? 1) !== 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_site_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['description'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_site_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['url_template'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_vote_reward_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $voteRewardType === 'CREDIT' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_vote_reward_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $voteRewardType === 'PRODUCT' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_vote_reward_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $voteRewardType === 'COMMAND' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_vote_reward_type_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $voteRewardType === 'CREDIT' ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_site_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['reward_amount'] ?? 10), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_vote_reward_type_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $voteRewardType === 'PRODUCT' ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'prepare_visited_vote_products_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedVoteProductsUpdate = [];
                      $selectedVoteProductId = (int)($site['product_id'] ?? 0) > 0 ? (string)(int)$site['product_id'] : null;
                      \Zonely\MVC\Drawers\Core\AdminEditRecord::renderProductTree($voteProductTree, $voteProductsByCategory, 0, $visitedVoteProductsUpdate, $selectedVoteProductId);
ZONELY_MVC_CODE,
    ],
    'value_site_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['product_variant'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_vote_reward_type_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $voteRewardType === 'COMMAND' ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_site_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['reward_servers_json'] ?? '[]'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_delay_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$delayMode = strtoupper((string)($site['delay_mode'] ?? 'INTERVAL'));
ZONELY_MVC_CODE,
    ],
    'value_delay_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $delayMode !== 'DAILY' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_delay_mode_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $delayMode === 'DAILY' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_site_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['delay_minutes'] ?? 720), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_reset_time_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($resetTimeValue, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_verify_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$verifyType = strtoupper((string)($site['verify_type'] ?? 'AUTO'));
            if (!in_array($verifyType, ['AUTO', 'PINGBACK', 'NONE'], true)) {
                $verifyType = 'AUTO';
            }
ZONELY_MVC_CODE,
    ],
    'value_verify_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($verifyType, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_site_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['verify_url'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_site_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['verify_success_value'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_site_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['verify_json_path'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'additional_value_site' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($site['secret_key'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateVotesSite');
ZONELY_MVC_CODE,
    ],
    'end_if_votes_site_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_site_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($site):
ZONELY_MVC_CODE,
    ],
    'end_if_votes_site_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
