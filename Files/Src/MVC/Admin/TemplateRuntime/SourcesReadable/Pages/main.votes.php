<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "routefilters");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

$voteSettings = [
    'top_players_count' => 10,
    'show_rewards' => 1,
];
$supportedVoteSites = [
    'topg.org',
    'minecraft-mp.com',
    'minecraft-server.net',
    'topminecraft.io',
    'topminecraft.click',
    'trackyserver.com',
    'serveurliste.com',
    'serveur-minecraft-vote.fr',
    'liste-serv-minecraft.fr',
    'serveurs-minecraft.org',
    'serveurs-mc.net',
    'serveur-minecraft.fr',
    'serveur-minecraft.com',
    'serveursminecraft.org',
    'liste-serveurs.fr',
    'minecraft-italia.net',
    'gamemonitoring.ru',
    'minecraft-server.eu',
    'minecraftpocket-servers.com',
    'discordtop.net',
    'hytale-servs.fr',
    'hytale-servers.best',
    'gmod-servers.com',
    'ark-servers.net',
    'rust-servers.net',
    'tf2-servers.com',
    'unturned-servers.net',
    'counter-strike-servers.net',
    'serveur-prive.net',
    'serveur-prive-impulsion.net',
    'top-serveurs.net',
    'serveur-hytale.gg',
    'top-games.net',
    'liste-serveurs-minecraft.org',
    'playbase.pro',
    'mctop.su',
    'topcraft.club',
    'hotmc.ru',
    'mineserv.top',
    'minecraftrating.ru',
    'gtop100.com',
    'xtremetop100.com',
    'arena-top100.com',
];
$voteCategoryRows = [];
$voteProductRows = [];
$votePluginServers = [];

if (!function_exists('vt_admin_build_tree')) {
    function vt_admin_build_tree(array $categories): array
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

if (!function_exists('vt_admin_decode_json_array')) {
    function vt_admin_decode_json_array($value): array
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

if (!function_exists('vt_admin_resolve_product_label')) {
    function vt_admin_resolve_product_label(array $product): string
    {
        $fallback = trim((string)($product['productName'] ?? ('#' . (int)($product['id'] ?? 0))));
        $productType = strtolower(trim((string)($product['productType'] ?? 'software')));
        $gameType = (int)($product['gametype'] ?? 0);

        if ($productType !== 'minecraft') {
            return $fallback !== '' ? $fallback : 'Ürün';
        }

        $variantName = '';
        if ($gameType === 1) {
            foreach (vt_admin_decode_json_array($product['plugin_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string)($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        } elseif ($gameType === 2 || $gameType === 3) {
            foreach (vt_admin_decode_json_array($product['skin_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string)($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        } elseif ($gameType === 4) {
            foreach (vt_admin_decode_json_array($product['cosmetic_data'] ?? '[]') as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $variantName = trim((string)($item['name'] ?? ''));
                if ($variantName !== '') {
                    break;
                }
            }
        }

        return $variantName !== '' ? $variantName : ($fallback !== '' ? $fallback : 'Ürün');
    }
}

if (!function_exists('vt_admin_render_product_tree')) {
    function vt_admin_render_product_tree(array $tree, array $productsByCategory, int $depth = 0, array &$visited = [], ?string $selectedValue = null): void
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
                $productId = (string)(int)($product['id'] ?? 0);
                if ($productId === '0') {
                    continue;
                }
                $productName = htmlspecialchars(vt_admin_resolve_product_label($product), ENT_QUOTES, 'UTF-8');
                $selected = ($selectedValue !== null && $selectedValue === $productId) ? ' selected' : '';
                echo '<option value="' . $productId . '"' . $selected . '>' . $productName . '</option>';
            }

            if (!empty($category['children']) && is_array($category['children'])) {
                vt_admin_render_product_tree($category['children'], $productsByCategory, $depth + 1, $visited, $selectedValue);
            }

            echo '</optgroup>';
        }
    }
}

if (!function_exists('vt_admin_build_product_variant_map')) {
    function vt_admin_build_product_variant_map(array $products): array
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
                foreach (vt_admin_decode_json_array($product['plugin_data'] ?? '[]') as $index => $item) {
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
                foreach (vt_admin_decode_json_array($product['skin_data'] ?? '[]') as $index => $item) {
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
                foreach (vt_admin_decode_json_array($product['cosmetic_data'] ?? '[]') as $index => $item) {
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

try {
    $settingsStmt = $db->query("SELECT `setting_key`, `setting_value` FROM `votes_settings`");
    foreach (($settingsStmt ? $settingsStmt->fetchAll(PDO::FETCH_ASSOC) : []) as $row) {
        $key = trim((string)($row['setting_key'] ?? ''));
        if ($key === 'top_players_count') {
            $voteSettings['top_players_count'] = max(1, (int)($row['setting_value'] ?? 10));
        } elseif ($key === 'show_rewards') {
            $voteSettings['show_rewards'] = (int)($row['setting_value'] ?? 1) === 1 ? 1 : 0;
        }
    }

    $categoriesStmt = $db->query("
        SELECT `id`, `parentID`, `name`
        FROM `productcategories`
        ORDER BY `parentID`, `row_order`, `name`
    ");
    $voteCategoryRows = $categoriesStmt ? $categoriesStmt->fetchAll(PDO::FETCH_ASSOC) : [];

    $productsStmt = $db->query("
        SELECT `id`, `name` AS `productName`, `categoryID`, `productType`, `gametype`, `plugin_data`, `skin_data`, `cosmetic_data`
        FROM `products`
        ORDER BY `name`
    ");
    $voteProductRows = $productsStmt ? $productsStmt->fetchAll(PDO::FETCH_ASSOC) : [];

    $serversStmt = $db->query("SELECT `id`, `name` FROM `plugin_servers` ORDER BY `id` DESC");
    $votePluginServers = $serversStmt ? $serversStmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $ignored) {
}

$voteProductTree = vt_admin_build_tree($voteCategoryRows);
$voteProductsByCategory = [];
foreach ($voteProductRows as $voteProductRow) {
    $voteProductsByCategory[(int)($voteProductRow['categoryID'] ?? 0)][] = $voteProductRow;
}
$voteProductVariantMap = vt_admin_build_product_variant_map($voteProductRows);
ZONELY_MVC_CODE,
    ],
    'value_supported_vote_sites' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo count($supportedVoteSites);
ZONELY_MVC_CODE,
    ],
    'loop_foreach_supported_vote_sites_as_supported_vote_site' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($supportedVoteSites as $supportedVoteSite):
ZONELY_MVC_CODE,
    ],
    'value_supported_vote_site' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($supportedVoteSite, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_votes' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_vote_settings' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$voteSettings['top_players_count'];
ZONELY_MVC_CODE,
    ],
    'value_vote_settings_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$voteSettings['show_rewards'] === 1 ? 'checked' : '';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('saveVotesSettings');
ZONELY_MVC_CODE,
    ],
    'prepare_visited_vote_products_create' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$visitedVoteProductsCreate = [];
                    vt_admin_render_product_tree($voteProductTree, $voteProductsByCategory, 0, $visitedVoteProductsCreate);
ZONELY_MVC_CODE,
    ],
    'value_csrf_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('insertVotesSite');
ZONELY_MVC_CODE,
    ],
];
