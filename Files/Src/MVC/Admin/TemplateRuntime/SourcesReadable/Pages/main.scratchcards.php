<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "routefilters");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

if (!function_exists('sc_admin_build_tree')) {
    function sc_admin_build_tree(array $categories): array
    {
        $byId = [];
        foreach ($categories as $category) {
            $category['children'] = [];
            $byId[(int)$category['id']] = $category;
        }

        $tree = [];
        foreach ($byId as $id => &$category) {
            $parentId = (int)($category['parentID'] ?? 0);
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

if (!function_exists('sc_admin_render_product_tree')) {
    function sc_admin_render_product_tree(array $tree, array $productsByCategory, int $depth = 0, array &$visited = [], ?string $selectedValue = null): void
    {
        if (function_exists('renderTree')) {
            renderTree($tree, $productsByCategory, $depth, $visited, $selectedValue);
            return;
        }

        foreach ($tree as $category) {
            $categoryId = (int)($category['id'] ?? 0);
            if ($categoryId <= 0 || isset($visited[$categoryId])) {
                continue;
            }

            $visited[$categoryId] = true;
            $prefix = str_repeat('&nbsp;&nbsp;&nbsp;', $depth);
            $label = htmlspecialchars((string)($category['name'] ?? '-'), ENT_QUOTES, 'UTF-8');
            echo '<optgroup label="' . $prefix . $label . '">';

            foreach ($productsByCategory[$categoryId] ?? [] as $product) {
                $productId = (int)($product['id'] ?? 0);
                if ($productId <= 0) {
                    continue;
                }
                $productName = htmlspecialchars(sc_admin_resolve_product_label($product), ENT_QUOTES, 'UTF-8');
                $selected = ($selectedValue !== null && $selectedValue === (string)$productId) ? ' selected' : '';
                echo '<option value="' . $productId . '"' . $selected . '>' . $productName . '</option>';
            }

            if (!empty($category['children']) && is_array($category['children'])) {
                sc_admin_render_product_tree($category['children'], $productsByCategory, $depth + 1, $visited, $selectedValue);
            }

            echo '</optgroup>';
        }
    }
}

if (!function_exists('sc_admin_decode_json_array')) {
    function sc_admin_decode_json_array($value): array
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

if (!function_exists('sc_admin_resolve_product_label')) {
    function sc_admin_resolve_product_label(array $product): string
    {
        $fallback = trim((string)($product['productName'] ?? ('#' . (int)($product['id'] ?? 0))));
        $productType = strtolower(trim((string)($product['productType'] ?? 'software')));
        $gameType = (int)($product['gametype'] ?? 0);

        if ($productType !== 'minecraft') {
            return $fallback !== '' ? $fallback : 'Urun';
        }

        $variantName = '';
        if ($gameType === 1) {
            foreach (sc_admin_decode_json_array($product['plugin_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string)($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        } elseif ($gameType === 2 || $gameType === 3) {
            foreach (sc_admin_decode_json_array($product['skin_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string)($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        } elseif ($gameType === 4) {
            foreach (sc_admin_decode_json_array($product['cosmetic_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string)($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        }

        return $variantName !== '' ? $variantName : ($fallback !== '' ? $fallback : 'Urun');
    }
}

if (!function_exists('sc_admin_build_product_variant_map')) {
    function sc_admin_build_product_variant_map(array $products): array
    {
        $map = [];

        foreach ($products as $product) {
            $productId = (int)($product['id'] ?? 0);
            if ($productId <= 0) {
                continue;
            }

            $productType = strtolower(trim((string)($product['productType'] ?? 'software')));
            $gameType = (int)($product['gametype'] ?? 0);
            $options = [];

            if ($productType === 'minecraft' && $gameType === 1) {
                foreach (sc_admin_decode_json_array($product['plugin_data'] ?? '[]') as $index => $item) {
                    if (!is_array($item)) {
                        continue;
                    }

                    $order = isset($item['order']) && is_numeric($item['order']) ? (int)$item['order'] : ($index + 1);
                    $name = trim((string)($item['name'] ?? ''));
                    $options[] = [
                        'value' => 'plugin:' . $order,
                        'label' => $name !== '' ? ($name . ' (#' . $order . ')') : ('Plugin #' . $order),
                    ];
                }
            } elseif ($productType === 'minecraft' && ($gameType === 2 || $gameType === 3)) {
                foreach (sc_admin_decode_json_array($product['skin_data'] ?? '[]') as $index => $item) {
                    if (!is_array($item)) {
                        continue;
                    }

                    $name = trim((string)($item['name'] ?? ''));
                    $options[] = [
                        'value' => 'skin:' . $index,
                        'label' => $name !== '' ? $name : ('Skin #' . ($index + 1)),
                    ];
                }
            } elseif ($productType === 'minecraft' && $gameType === 4) {
                foreach (sc_admin_decode_json_array($product['cosmetic_data'] ?? '[]') as $index => $item) {
                    if (!is_array($item)) {
                        continue;
                    }

                    $name = trim((string)($item['name'] ?? ''));
                    $options[] = [
                        'value' => 'cosmetic:' . $index,
                        'label' => $name !== '' ? $name : ('Kozmetik #' . ($index + 1)),
                    ];
                }
            }

            $map[$productId] = [
                'id' => $productId,
                'type' => $productType,
                'gametype' => $gameType,
                'options' => $options,
            ];
        }

        return $map;
    }
}

$categoryRows = [];
$productRows = [];

try {
    $categoryStmt = $db->query("
        SELECT id, parentID, name
        FROM productcategories
        ORDER BY parentID, row_order, name
    ");
    $categoryRows = $categoryStmt ? $categoryStmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

try {
    $productStmt = $db->query("
        SELECT id, name AS productName, categoryID, productType, gametype, plugin_data, skin_data, cosmetic_data
        FROM products
        ORDER BY name
    ");
    $productRows = $productStmt ? $productStmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

$productTree = sc_admin_build_tree($categoryRows);
$productsByCategory = [];
foreach ($productRows as $productRow) {
    $productsByCategory[(int)($productRow['categoryID'] ?? 0)][] = $productRow;
}
$productVariantMap = sc_admin_build_product_variant_map($productRows);
$pluginServers = [];
try {
    $pluginServerStmt = $db->query("SELECT id, name FROM plugin_servers ORDER BY id DESC");
    $pluginServers = $pluginServerStmt ? $pluginServerStmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}
ZONELY_MVC_CODE,
    ],
    'prepare_visited_products' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedProducts = [];
                        sc_admin_render_product_tree($productTree, $productsByCategory, 0, $visitedProducts);
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertScratchcards');
ZONELY_MVC_CODE,
    ],
];
