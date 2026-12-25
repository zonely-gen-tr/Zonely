<?php

return [
    'if_daily_chest' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$dailyChest):
ZONELY_MVC_CODE,
    ],
    'else_dailychests_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_daily_chest' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$dailyChest['id'];
ZONELY_MVC_CODE,
    ],
    'value_daily_chest_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($dailyChest['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_daily_chest_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strtoupper((string)($dailyChest['pricing_type'] ?? 'FREE')) === 'FREE' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_daily_chest_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strtoupper((string)($dailyChest['pricing_type'] ?? 'FREE')) === 'PAID' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_daily_chest_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strtoupper((string)($dailyChest['pricing_type'] ?? 'FREE')) === 'PAID' ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_daily_chest_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($dailyChest['price_amount'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_visited_products_template' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedProductsTemplate = [];
                          \Zonely\MVC\Drawers\Core\AdminEditRecord::renderProductTree($productTree, $productsByCategory, 0, $visitedProductsTemplate);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_rewards_as_index_reward' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($rewards as $index => $reward):
ZONELY_MVC_CODE,
    ],
    'prepare_reward_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rewardType = strtoupper((string)($reward['type'] ?? 'CREDIT'));
                    if (!in_array($rewardType, ['CREDIT', 'PRODUCT', 'COMMAND'], true)) {
                        $rewardType = 'CREDIT';
                    }
                    $isCredit = $rewardType === 'CREDIT';
                    $isProduct = $rewardType === 'PRODUCT';
                    $isCommand = $rewardType === 'COMMAND';
                    $rewardProductId = isset($reward['product_id']) ? (int)$reward['product_id'] : 0;
                    $rewardVariant = trim((string)($reward['product_variant'] ?? ''));
                    $rewardServersJson = htmlspecialchars(json_encode($reward['servers'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
                    $rewardVariantMeta = $productVariantMap[$rewardProductId] ?? ['options' => []];
                    $rewardVariantCount = isset($rewardVariantMeta['options']) && is_array($rewardVariantMeta['options']) ? count($rewardVariantMeta['options']) : 0;
                    $showRewardVariant = $isProduct && $rewardVariantCount > 1;
ZONELY_MVC_CODE,
    ],
    'value_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_index_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_is_credit' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCredit ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_product' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isProduct ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_command' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCommand ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_credit_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCredit ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_index_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_reward' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($reward['credit_amount'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_is_credit_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCredit ? '' : ' disabled';
ZONELY_MVC_CODE,
    ],
    'value_is_product_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isProduct ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_index_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_is_product_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isProduct ? '' : ' disabled';
ZONELY_MVC_CODE,
    ],
    'prepare_visited_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedProducts = [];
                            \Zonely\MVC\Drawers\Core\AdminEditRecord::renderProductTree($productTree, $productsByCategory, 0, $visitedProducts, (string)($reward['product_id'] ?? ''));
ZONELY_MVC_CODE,
    ],
    'value_index_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_reward_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($reward['chance'] ?? '1'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_show_reward_variant' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $showRewardVariant ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_index_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_reward_variant' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($rewardVariant, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_show_reward_variant_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $showRewardVariant ? '' : ' disabled';
ZONELY_MVC_CODE,
    ],
    'value_is_command_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCommand ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_index_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_reward_servers_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $rewardServersJson;
ZONELY_MVC_CODE,
    ],
    'value_is_command_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCommand ? '' : ' disabled';
ZONELY_MVC_CODE,
    ],
    'end_loop_dailychests_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_daily_chest_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($dailyChest['show_history'] ?? 1) === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_daily_chest_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)($dailyChest['show_last_opened'] ?? 1) === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateDailyChests');
ZONELY_MVC_CODE,
    ],
    'end_if_dailychests_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_daily_chest_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($dailyChest):
ZONELY_MVC_CODE,
    ],
    'end_if_dailychests_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
