<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "campaing");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$stmt = $db->prepare("
    SELECT week, start_date, end_date, selection_mode, random_display_count, dataJson
    FROM campaings
    WHERE userid = ?
    LIMIT 1
");
$stmt->execute([$getAccount['id']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$campaignSettings = [
    'selection_mode'       => 'normal',
    'random_display_count' => 5
];

$existingItems = [];

if ($row) {
    $data = json_decode($row['dataJson'], true);
    $data = is_array($data) ? $data : [];

    $settings = isset($data['settings']) && is_array($data['settings'])
        ? $data['settings']
        : [];

     
    $savedMode = isset($row['selection_mode'])
        ? (string)$row['selection_mode']
        : '';

    if (!in_array($savedMode, ['normal', 'random'], true)) {
        $savedMode = $settings['selection_mode']
            ?? $settings['display_mode']
            ?? 'normal';
    }

    $campaignSettings['selection_mode'] = $savedMode === 'random'
        ? 'random'
        : 'normal';

    $columnRandomCount = isset($row['random_display_count'])
        ? (int)$row['random_display_count']
        : 0;

    $savedRandomDisplayCount = $columnRandomCount > 0
        ? $columnRandomCount
        : (int)(
            $settings['random_display_count']
            ?? $settings['random_count']
            ?? 5
        );

    $campaignSettings['random_display_count'] = $savedRandomDisplayCount > 0
        ? $savedRandomDisplayCount
        : 5;

    $merged = array_merge(
        $data['normal']        ?? [],
        $data['plugin_data']   ?? [],
        $data['skin_data']     ?? [],
        $data['cosmetic_data'] ?? []
    );

    usort($merged, function ($a, $b) {
        $left  = $a['sort_order'] ?? $a['order'] ?? 0;
        $right = $b['sort_order'] ?? $b['order'] ?? 0;
        return $left <=> $right;
    });

    $existingItems = $merged;
}

$stmt = $db->query("
    SELECT id, parentID, name
    FROM productcategories
    ORDER BY parentID, row_order, name
");
$categoriesRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categoriesById = [];
foreach ($categoriesRaw as $category) {
    $category['children'] = [];
    $categoriesById[$category['id']] = $category;
}

$categoryTree = [];
foreach ($categoriesById as $categoryId => &$category) {
    if ((int)$category['parentID'] === 0) {
        $categoryTree[$categoryId] = &$category;
    } elseif (isset($categoriesById[$category['parentID']])) {
        $categoriesById[$category['parentID']]['children'][$categoryId] = &$category;
    }
}
unset($category);

$stmt = $db->query("
    SELECT id, name AS productName, categoryID, plugin_data, skin_data, cosmetic_data
    FROM products
");
$allProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$productsByCategory = [];
foreach ($allProducts as $product) {
    $productsByCategory[(int)$product['categoryID']][] = $product;
}

$currentSelectionMode = $campaignSettings['selection_mode'];
$currentRandomCount = $campaignSettings['random_display_count'];
$isRandomMode = $currentSelectionMode === 'random';
ZONELY_MVC_CODE,
    ],
    'value_admin_main_campaigns' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (new CSRF('csrf-sessions', 'csrf-token'))->input('updateCampaings');
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo !$isRandomMode ? 'is-active' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo !$isRandomMode ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isRandomMode ? 'is-active' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isRandomMode ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo !$isRandomMode ? 'hidden' : '';
ZONELY_MVC_CODE,
    ],
    'value_current_random_count' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$currentRandomCount;
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo !$isRandomMode ? 'disabled' : '';
ZONELY_MVC_CODE,
    ],
    'prepare_days' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$days = ['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'];
                        $currentWeek = $row['week'] ?? '';

                        foreach ($days as $day):
                            $selected = $day === $currentWeek ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_day' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($day, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $selected;
ZONELY_MVC_CODE,
    ],
    'value_day_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($day);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_campaigns' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_row' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($row['start_date'] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_row_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($row['end_date'] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isRandomMode ? 'is-random' : '';
ZONELY_MVC_CODE,
    ],
    'run_admin_main_campaigns' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderTree($categoryTree, $productsByCategory);
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isRandomMode ? 'is-random' : '';
ZONELY_MVC_CODE,
    ],
    'if_empty_existing_items' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!empty($existingItems)):
ZONELY_MVC_CODE,
    ],
    'loop_foreach_existing_items_as_index_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($existingItems as $index => $item):
ZONELY_MVC_CODE,
    ],
    'prepare_product_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$productId = (int)($item['product_id'] ?? 0);
                        $productOrder = isset($item['order']) ? (int)$item['order'] : null;
                        $selectedValue = $productOrder !== null
                            ? $productId . ':' . $productOrder
                            : (string)$productId;

                         
                        $savedDiscountRate = $item['discount_rate']
                            ?? $item['price']
                            ?? '';

                        $savedDisplayRate = $item['display_rate']
                            ?? $item['chance']
                            ?? 50;
ZONELY_MVC_CODE,
    ],
    'value_is_random_mode_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isRandomMode ? 'is-random' : '';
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
    'prepare_visited' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visited = [];
                                    renderTree(
                                        $categoryTree,
                                        $productsByCategory,
                                        0,
                                        $visited,
                                        $selectedValue
                                    );
ZONELY_MVC_CODE,
    ],
    'value_index_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_saved_discount_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($savedDiscountRate, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_index_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($item['stock'] ?? '', ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'value_index_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$index;
ZONELY_MVC_CODE,
    ],
    'value_saved_display_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($savedDisplayRate, ENT_QUOTES);
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_campaigns_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_campaigns' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
