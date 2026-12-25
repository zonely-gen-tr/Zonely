<?php

return [
    'if_crate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$crate):
ZONELY_MVC_CODE,
    ],
    'else_crates_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'value_crate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$crate['id'];
ZONELY_MVC_CODE,
    ],
    'prepare_cover_preview' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$coverPreview = !empty($crate['cover_image']) ? (string)$crate['cover_image'] : '/Files/Assets/media/svg/avatars/blank.svg';
ZONELY_MVC_CODE,
    ],
    'value_crate_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($crate['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_crate_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($crate['color'] ?? '#7ccc6f'), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_crate_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$crate['id'];
ZONELY_MVC_CODE,
    ],
    'value_cover_preview' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($coverPreview, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_cover_preview_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($coverPreview, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_crate_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strtoupper((string)($crate['pricing_type'] ?? 'FREE')) === 'FREE' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_crate_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strtoupper((string)($crate['pricing_type'] ?? 'FREE')) === 'PAID' ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_crate_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strtoupper((string)($crate['pricing_type'] ?? 'FREE')) === 'PAID' ? '' : ' d-none';
ZONELY_MVC_CODE,
    ],
    'value_crate_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($crate['price_amount'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_visited_products_update_template' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedProductsUpdateTemplate = [];
                    \Zonely\MVC\Drawers\Core\AdminEditRecord::renderProductTree($productTree, $productsByCategory, 0, $visitedProductsUpdateTemplate);
ZONELY_MVC_CODE,
    ],
    'if_empty_rewards' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (empty($rewards)):
ZONELY_MVC_CODE,
    ],
    'prepare_visited_products_empty' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedProductsEmpty = [];
                      \Zonely\MVC\Drawers\Core\AdminEditRecord::renderProductTree($productTree, $productsByCategory, 0, $visitedProductsEmpty);
ZONELY_MVC_CODE,
    ],
    'else_crates_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'loop_foreach_rewards_as_reward' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($rewards as $reward):
ZONELY_MVC_CODE,
    ],
    'prepare_reward_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$rewardType = strtoupper(trim((string)($reward['type'] ?? 'CREDIT')));
                if (!in_array($rewardType, ['CREDIT', 'PRODUCT', 'COMMAND', 'PASS'], true)) {
                    $rewardType = 'CREDIT';
                }
                $isCredit = $rewardType === 'CREDIT';
                $isProduct = $rewardType === 'PRODUCT';
                $isCommand = $rewardType === 'COMMAND';
                $isPass = $rewardType === 'PASS';
                $rewardProductId = isset($reward['product_id']) ? (int)$reward['product_id'] : 0;
                $rewardVariant = trim((string)($reward['product_variant'] ?? ''));
                $rewardServersJson = htmlspecialchars(json_encode($reward['servers'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
                $rewardVariantMeta = $productVariantMap[$rewardProductId] ?? ['options' => []];
                $rewardVariantCount = isset($rewardVariantMeta['options']) && is_array($rewardVariantMeta['options']) ? count($rewardVariantMeta['options']) : 0;
                $showRewardVariant = $isProduct && $rewardVariantCount > 1;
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
    'value_is_pass' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isPass ? ' selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_credit_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCredit ? '' : ' d-none';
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
    'value_is_product_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isProduct ? '' : ' disabled';
ZONELY_MVC_CODE,
    ],
    'prepare_visited_products_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedProductsSelected = [];
                        \Zonely\MVC\Drawers\Core\AdminEditRecord::renderProductTree(
                            $productTree,
                            $productsByCategory,
                            0,
                            $visitedProductsSelected,
                            isset($reward['product_id']) ? (string)(int)$reward['product_id'] : null
                        );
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
    'end_loop_crates_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_if_crates_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_crate_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($crate['open_interval'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_crate_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)($crate['usage_limit'] ?? 0), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateCrates');
ZONELY_MVC_CODE,
    ],
    'end_if_crates_update_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_crate_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($crate):
ZONELY_MVC_CODE,
    ],
    'end_if_crates_update_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_crate_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($crate):
ZONELY_MVC_CODE,
    ],
    'end_if_crates_update_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
