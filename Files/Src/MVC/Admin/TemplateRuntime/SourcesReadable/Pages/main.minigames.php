<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . '/Files/Middlewares/csrf/csrf.php');
$csrf = new CSRF('csrf-sessions', 'csrf-token');

if (isset($getAccount['id'])) {
    getMergedPermissionsSelected((int) $getAccount['id'], 'users');
}

$minigameControllerUrl = getControllers('Minigames', 'MinigamesController');
$minigameConsoleBuild = 'minigame-final-ui-v36.12';
$minigameServerPackageUrl = 'https://github.com/zonely-gen-tr/Zonely-Minigame/releases/latest';



if (!function_exists('mg_reward_admin_decode_json_array')) {
    function mg_reward_admin_decode_json_array($value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (!is_string($value) || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }
}

if (!function_exists('mg_reward_admin_build_tree')) {
    function mg_reward_admin_build_tree(array $categories): array
    {
        $byId = [];
        foreach ($categories as $category) {
            $category['children'] = [];
            $byId[(int) ($category['id'] ?? 0)] = $category;
        }

        $tree = [];
        foreach ($byId as $id => &$category) {
            $parentId = (int) ($category['parentID'] ?? 0);
            if ($parentId === 0 || !isset($byId[$parentId])) {
                $tree[$id] = &$category;
            } else {
                $byId[$parentId]['children'][$id] = &$category;
            }
        }
        unset($category);

        return $tree;
    }
}

if (!function_exists('mg_reward_admin_resolve_product_label')) {
    function mg_reward_admin_resolve_product_label(array $product): string
    {
        $fallback = trim((string) ($product['productName'] ?? ('#' . (int) ($product['id'] ?? 0))));
        $productType = strtolower(trim((string) ($product['productType'] ?? 'software')));
        $gameType = (int) ($product['gametype'] ?? 0);

        if ($productType !== 'minecraft') {
            return $fallback !== '' ? $fallback : 'Ürün';
        }

        $variantName = '';
        if ($gameType === 1) {
            foreach (mg_reward_admin_decode_json_array($product['plugin_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string) ($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        } elseif ($gameType === 2 || $gameType === 3) {
            foreach (mg_reward_admin_decode_json_array($product['skin_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string) ($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        } elseif ($gameType === 4) {
            foreach (mg_reward_admin_decode_json_array($product['cosmetic_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string) ($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        }

        return $variantName !== '' ? $variantName : ($fallback !== '' ? $fallback : 'Ürün');
    }
}

if (!function_exists('mg_reward_admin_render_product_tree')) {
    function mg_reward_admin_render_product_tree(
        array $tree,
        array $productsByCategory,
        int $depth = 0,
        array &$visited = []
    ): void {
        foreach ($tree as $category) {
            $categoryId = (int) ($category['id'] ?? 0);
            if ($categoryId <= 0 || isset($visited[$categoryId])) {
                continue;
            }

            $visited[$categoryId] = true;
            $prefix = str_repeat('— ', $depth);
            $label = htmlspecialchars(
                $prefix . (string) ($category['name'] ?? '-'),
                ENT_QUOTES,
                'UTF-8'
            );
            echo '<optgroup label="' . $label . '">';

            foreach ($productsByCategory[$categoryId] ?? [] as $product) {
                $productId = (int) ($product['id'] ?? 0);
                if ($productId <= 0) {
                    continue;
                }
                echo '<option value="' . $productId . '">'
                    . htmlspecialchars(
                        mg_reward_admin_resolve_product_label($product),
                        ENT_QUOTES,
                        'UTF-8'
                    )
                    . '</option>';
            }

            echo '</optgroup>';

            if (!empty($category['children']) && is_array($category['children'])) {
                mg_reward_admin_render_product_tree(
                    $category['children'],
                    $productsByCategory,
                    $depth + 1,
                    $visited
                );
            }
        }
    }
}

if (!function_exists('mg_reward_admin_build_product_variant_map')) {
    function mg_reward_admin_build_product_variant_map(array $products): array
    {
        $map = [];
        foreach ($products as $product) {
            $productId = (int) ($product['id'] ?? 0);
            if ($productId <= 0) {
                continue;
            }

            $productType = strtolower(trim((string) ($product['productType'] ?? 'software')));
            $gameType = (int) ($product['gametype'] ?? 0);
            $options = [];

            if ($productType === 'minecraft' && $gameType === 1) {
                foreach (mg_reward_admin_decode_json_array($product['plugin_data'] ?? '[]') as $index => $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $order = isset($item['order']) && is_numeric($item['order'])
                        ? (int) $item['order']
                        : ((int) $index + 1);
                    $name = trim((string) ($item['name'] ?? ''));
                    $options[] = [
                        'value' => 'plugin:' . $order,
                        'label' => $name !== '' ? ($name . ' (#' . $order . ')') : ('Plugin #' . $order),
                    ];
                }
            } elseif ($productType === 'minecraft' && ($gameType === 2 || $gameType === 3)) {
                foreach (mg_reward_admin_decode_json_array($product['skin_data'] ?? '[]') as $index => $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $name = trim((string) ($item['name'] ?? ''));
                    $options[] = [
                        'value' => 'skin:' . (int) $index,
                        'label' => $name !== '' ? $name : ('Skin #' . ((int) $index + 1)),
                    ];
                }
            } elseif ($productType === 'minecraft' && $gameType === 4) {
                foreach (mg_reward_admin_decode_json_array($product['cosmetic_data'] ?? '[]') as $index => $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $name = trim((string) ($item['name'] ?? ''));
                    $options[] = [
                        'value' => 'cosmetic:' . (int) $index,
                        'label' => $name !== '' ? $name : ('Kozmetik #' . ((int) $index + 1)),
                    ];
                }
            }

            $map[$productId] = [
                'id' => $productId,
                'label' => mg_reward_admin_resolve_product_label($product),
                'type' => $productType,
                'gametype' => $gameType,
                'options' => $options,
            ];
        }

        return $map;
    }
}

$mgRewardCategoryRows = [];
$mgRewardProductRows = [];
$mgRewardPluginServers = [];

try {
    $mgRewardCategoryStmt = $db->query(
        'SELECT `id`,`parentID`,`name` FROM `productcategories` '
        . 'ORDER BY `parentID`,`row_order`,`name`'
    );
    $mgRewardCategoryRows = $mgRewardCategoryStmt
        ? $mgRewardCategoryStmt->fetchAll(PDO::FETCH_ASSOC)
        : [];
} catch (Throwable $ignored) {
}

try {
    $mgRewardProductStmt = $db->query(
        'SELECT `id`,`name` AS `productName`,`categoryID`,`productType`,`gametype`,'
        . '`plugin_data`,`skin_data`,`cosmetic_data` FROM `products` ORDER BY `name`'
    );
    $mgRewardProductRows = $mgRewardProductStmt
        ? $mgRewardProductStmt->fetchAll(PDO::FETCH_ASSOC)
        : [];
} catch (Throwable $ignored) {
}

try {
    $mgRewardPluginServerStmt = $db->query(
        'SELECT `id`,`name` FROM `plugin_servers` ORDER BY `id` DESC'
    );
    $mgRewardPluginServers = $mgRewardPluginServerStmt
        ? $mgRewardPluginServerStmt->fetchAll(PDO::FETCH_ASSOC)
        : [];
} catch (Throwable $ignored) {
}

$mgRewardProductTree = mg_reward_admin_build_tree($mgRewardCategoryRows);
$mgRewardProductsByCategory = [];
foreach ($mgRewardProductRows as $mgRewardProductRow) {
    $mgRewardProductsByCategory[(int) ($mgRewardProductRow['categoryID'] ?? 0)][] = $mgRewardProductRow;
}
$mgRewardProductVariantMap = mg_reward_admin_build_product_variant_map($mgRewardProductRows);
ZONELY_MVC_CODE,
    ],
    'value_minigame_console_build' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($minigameConsoleBuild, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_minigame_controller_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($minigameControllerUrl, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('minigamesAction');
ZONELY_MVC_CODE,
    ],
    'value_minigame_server_package_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($minigameServerPackageUrl, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_minigame_server_package_url_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($minigameServerPackageUrl, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'prepare_mg_reward_visited_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$mgRewardVisitedProducts = [];
                                        mg_reward_admin_render_product_tree(
                                            $mgRewardProductTree,
                                            $mgRewardProductsByCategory,
                                            0,
                                            $mgRewardVisitedProducts
                                        );
ZONELY_MVC_CODE,
    ],
];
