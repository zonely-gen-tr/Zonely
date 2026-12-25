<?php

return [
    'render_shop_header_background' => [
        'kind' => 'php',
        'code' => '$shopHeaderBackground = mvc_settings_image_url((array) ($getSettings ?? []), \'header\');
if ($shopHeaderBackground !== \'\') {
    echo \'<img class="sarnel-store-cover-image" src="\' . htmlspecialchars($shopHeaderBackground, ENT_QUOTES, \'UTF-8\') . \'" alt="" decoding="async">\';
}',
    ],
    'render_unified_product_events' => [
        'kind' => 'php',
        'code' => '
$drawerRoot = mvc_core_themes_root() . \'/Drawers\';
\\Zonely\\MVC\\TemplateRuntime\\RuntimeContext::queue($drawerRoot . \'/Store/product_view_unified.php\', $drawerRoot);
\\Zonely\\MVC\\TemplateRuntime\\RuntimeContext::enterPending();
try {
    echo mvc_theme_plain_script_tag(\'Scripts/Store/product_view_unified.php\', \'inline_events\');
} finally {
    \\Zonely\\MVC\\TemplateRuntime\\RuntimeContext::leave();
}
',
    ],
    'prepare_mvcfragmentvars' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_settings\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_expiry_timestamp_cache' => [
        'kind' => 'php',
        'code' => '
if (!function_exists(\'zonelyShopDateIsActive\')) {
    function zonelyShopDateIsActive($expiry): bool
    {
        $expiry = trim((string) $expiry);
        if ($expiry === \'\' || $expiry === \'1000-01-01 00:00:00\') {
            return true;
        }

        $timestamp = strtotime($expiry);
        return $timestamp !== false && $timestamp > time();
    }
}

if (!function_exists(\'zonelyShopDiscountSelection\')) {
    function zonelyShopDiscountSelection($raw): array
    {
        static $cache = [];

        $raw = trim((string) $raw);
        if (isset($cache[$raw])) {
            return $cache[$raw];
        }

        $result = [
            \'all\' => ($raw === \'0\'),
            \'items\' => [],
        ];

        if ($raw === \'\' || $raw === \'0\') {
            return $cache[$raw] = $result;
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            foreach ($decoded as $group => $entries) {
                if (!is_array($entries)) {
                    continue;
                }

                foreach ($entries as $entry) {
                    if (is_numeric($entry)) {
                        $result[\'items\'][] = [
                            \'product_id\' => (int) $entry,
                            \'order\' => null,
                            \'group\' => (string) $group,
                        ];
                        continue;
                    }

                    if (!is_array($entry)) {
                        continue;
                    }

                    $productId = $entry[\'product_id\'] ?? $entry[\'id\'] ?? null;
                    if (!is_numeric($productId)) {
                        continue;
                    }

                    $order = $entry[\'order\'] ?? null;
                    $result[\'items\'][] = [
                        \'product_id\' => (int) $productId,
                        \'order\' => is_numeric($order) ? (int) $order : null,
                        \'group\' => (string) $group,
                    ];
                }
            }

            return $cache[$raw] = $result;
        }

        foreach (preg_split(\'/\\s*,\\s*/\', $raw, -1, PREG_SPLIT_NO_EMPTY) as $legacyId) {
            if (is_numeric($legacyId)) {
                $result[\'items\'][] = [
                    \'product_id\' => (int) $legacyId,
                    \'order\' => null,
                    \'group\' => \'legacy\',
                ];
            }
        }

        return $cache[$raw] = $result;
    }
}

if (!function_exists(\'zonelyShopDiscountProductIds\')) {
    function zonelyShopDiscountProductIds(array $settings): array
    {
        $selection = zonelyShopDiscountSelection($settings[\'globaldiscountsProducts\'] ?? \'\');
        if ($selection[\'all\']) {
            return [\'0\'];
        }

        $ids = [];
        foreach ($selection[\'items\'] as $item) {
            $ids[] = (string) $item[\'product_id\'];
        }

        return array_values(array_unique($ids));
    }
}

if (!function_exists(\'zonelyShopGlobalDiscountApplies\')) {
    function zonelyShopGlobalDiscountApplies(array $settings, $productId, $order = null): bool
    {
        $rate = max(0, min(100, (float) ($settings[\'globaldiscounts\'] ?? 0)));
        if ($rate <= 0 || !zonelyShopDateIsActive($settings[\'globaldiscountsexpiry_at\'] ?? \'\')) {
            return false;
        }

        $selection = zonelyShopDiscountSelection($settings[\'globaldiscountsProducts\'] ?? \'\');
        if ($selection[\'all\']) {
            return true;
        }

        $productId = (int) $productId;
        $order = is_numeric($order) ? (int) $order : null;

        foreach ($selection[\'items\'] as $item) {
            if ((int) $item[\'product_id\'] !== $productId) {
                continue;
            }

            if ($item[\'order\'] === null || $order === null || (int) $item[\'order\'] === $order) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists(\'zonelyShopCalculatePrice\')) {
    function zonelyShopCalculatePrice($basePrice, $discountedPrice, $discountExpiry, $productId, array $settings, $order = null): array
    {
        $basePrice = round(max(0, (float) $basePrice), 2);
        $discountedPrice = round(max(0, (float) $discountedPrice), 2);
        $taxRate = max(0, (float) ($settings[\'commission\'] ?? 0));

        $productDiscountActive = (
            $discountedPrice > 0
            && $discountedPrice < $basePrice
            && zonelyShopDateIsActive($discountExpiry)
        );

        $globalDiscountActive = zonelyShopGlobalDiscountApplies($settings, $productId, $order);
        $globalRate = max(0, min(100, (float) ($settings[\'globaldiscounts\'] ?? 0)));
        $globalPrice = $globalDiscountActive
            ? round($basePrice * (100 - $globalRate) / 100, 2)
            : $basePrice;

        $candidates = [\'normal\' => $basePrice];
        if ($productDiscountActive) {
            $candidates[\'product\'] = $discountedPrice;
        }
        if ($globalDiscountActive) {
            $candidates[\'global\'] = $globalPrice;
        }

        $finalBase = min($candidates);
        $discountSource = array_search($finalBase, $candidates, true);
        if ($discountSource === false) {
            $discountSource = \'normal\';
        }

        $originalTax = round($basePrice * $taxRate / 100, 2);
        $finalTax = round($finalBase * $taxRate / 100, 2);

        return [
            \'base\' => $basePrice,
            \'final_base\' => $finalBase,
            \'original_tax\' => $originalTax,
            \'tax\' => $finalTax,
            \'original_with_tax\' => round($basePrice + $originalTax, 2),
            \'final_with_tax\' => round($finalBase + $finalTax, 2),
            \'has_discount\' => $finalBase < $basePrice,
            \'product_discount_active\' => $productDiscountActive,
            \'global_discount_active\' => $globalDiscountActive,
            \'discount_source\' => $discountSource,
        ];
    }
}

if (!function_exists(\'zonelyShopAggregateOptions\')) {
    function zonelyShopAggregateOptions($items): array
    {
        $items = is_array($items) ? array_values($items) : [];
        $totalPrice = 0.0;
        $totalDiscounted = 0.0;
        $totalStock = 0;
        $limitedCount = 0;
        $unlimitedCount = 0;
        $minExpiry = null;
        $hasDiscount = false;

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $price = max(0, (float) ($item[\'price\'] ?? 0));
            $discounted = max(0, (float) ($item[\'discounted_price\'] ?? 0));
            $discountType = (string) ($item[\'discount_type\'] ?? \'none\');
            $expiry = $item[\'discount_expiry\'] ?? \'\';

            $itemDiscountActive = (
                $discountType !== \'none\'
                && $discounted > 0
                && $discounted < $price
                && zonelyShopDateIsActive($expiry)
            );

            $totalPrice += $price;
            $totalDiscounted += $itemDiscountActive ? $discounted : $price;

            if ($itemDiscountActive) {
                $hasDiscount = true;
                if ((string) $expiry !== \'\' && (string) $expiry !== \'1000-01-01 00:00:00\') {
                    $timestamp = strtotime((string) $expiry);
                    if ($timestamp !== false && ($minExpiry === null || $timestamp < $minExpiry)) {
                        $minExpiry = $timestamp;
                    }
                }
            }

            $stockType = (string) ($item[\'stock_type\'] ?? \'unlimited\');
            if ($stockType === \'limited\') {
                $limitedCount++;
                $totalStock += max(0, (int) ($item[\'stock\'] ?? 0));
            } else {
                $unlimitedCount++;
            }
        }

        $limitedOnly = $limitedCount > 0 && $unlimitedCount === 0;
        $first = $items[0] ?? [];

        return [
            \'total_price\' => round($totalPrice, 2),
            \'discounted_price\' => round($totalDiscounted, 2),
            \'has_discount\' => $hasDiscount && $totalDiscounted < $totalPrice,
            \'min_expiry\' => $minExpiry,
            \'stock_type\' => $limitedOnly ? \'limited\' : \'unlimited\',
            \'stock\' => $limitedOnly ? $totalStock : -1,
            \'out_of_stock\' => $limitedOnly && $totalStock <= 0,
            \'first\' => is_array($first) ? $first : [],
            \'first_order\' => is_array($first) && isset($first[\'order\']) ? $first[\'order\'] : null,
        ];
    }
}


if (!function_exists(\'zonelyShopRatingCheckedCount\')) {
    
    function zonelyShopRatingCheckedCount($db, $productId): int
    {
        static $cache = [];

        $productId = (int) $productId;
        if ($productId <= 0) {
            return 0;
        }

        if (array_key_exists($productId, $cache)) {
            return $cache[$productId];
        }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_review\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        $stmt->execute([$productId]);
        $counts = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $positive = max(0, (int) ($counts[\'positive_count\'] ?? 0));
        $negative = max(0, (int) ($counts[\'negative_count\'] ?? 0));

        if ($positive === 0 && $negative === 0) {
            return $cache[$productId] = 0;
        }

        if ($negative === 0) {
            return $cache[$productId] = 5;
        }

        $ratingRatio = (int) floor(($positive * 100) / $negative);
        return $cache[$productId] = ($ratingRatio < 50 ? 1 : ($ratingRatio > 50 ? 5 : 0));
    }
}

if (!function_exists(\'zonelyShopRenderRating\')) {
    
    function zonelyShopRenderRating($db, $productId): void
    {
        $checkedCount = zonelyShopRatingCheckedCount($db, $productId);
        $star = \'<span class="zl-rating-star" aria-hidden="true">&#9733;</span>\';
    }
}

if (!function_exists(\'zonelyShopFormatCredit\')) {
    function zonelyShopFormatCredit($amount): string
    {
        global $getSettings, $db;

        $creditName = trim((string)($getSettings[\'cashName\'] ?? _(\'Kredi\')));
        if ($creditName === \'\') {
            $creditName = _(\'Kredi\');
        }

        $creditAmount = max(0.0, (float)$amount);
        $activeCode = strtoupper(trim((string)($_COOKIE[\'active_currency\'] ?? \'TRY\')));
        $activeCode = preg_replace(\'/[^A-Z0-9_-]/\', \'\', $activeCode);
        if ($activeCode === \'\') {
            $activeCode = \'TRY\';
        }

        static $currencyCache = [];
        if (!array_key_exists($activeCode, $currencyCache)) {
            $currencyCache[$activeCode] = null;
            if (isset($db) && is_object($db)) {
                try {
                    $stmt = $db->prepare(\'SELECT code, rate, symbol FROM currencies WHERE code = ? AND is_active = 1 LIMIT 1\');
                    $stmt->execute([$activeCode]);
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if (is_array($row)) {
                        $currencyCache[$activeCode] = $row;
                    }
                } catch (Throwable $e) {
                    $currencyCache[$activeCode] = null;
                }
            }
        }

        $currency = $currencyCache[$activeCode];
        $rate = is_array($currency) ? (float)($currency[\'rate\'] ?? 1) : 1.0;
        if ($rate <= 0) {
            $rate = 1.0;
        }

        $resolvedCode = is_array($currency)
            ? strtoupper(trim((string)($currency[\'code\'] ?? $activeCode)))
            : $activeCode;
        if ($resolvedCode === \'\') {
            $resolvedCode = \'TRY\';
        }

        $rawSymbol = mvc_currency_symbol(
            $resolvedCode,
            is_array($currency) ? ($currency[\'symbol\'] ?? \'\') : \'\'
        );

        $moneyAmount = number_format($creditAmount * $rate, zonelyPriceDisplayDecimals(), \',\', \'.\');
        if (zonelyHideCurrencySymbol()) {
            return trim($moneyAmount . \' \' . htmlspecialchars($creditName, ENT_QUOTES, \'UTF-8\'));
        }
        $safeSymbol = htmlspecialchars($rawSymbol, ENT_QUOTES, \'UTF-8\');
        $moneyText = $resolvedCode === \'TRY\'
            ? $moneyAmount . \' \' . $safeSymbol
            : $safeSymbol . \' \' . $moneyAmount;

        return trim($moneyText . \' \' . htmlspecialchars($creditName, ENT_QUOTES, \'UTF-8\'));
    }
}


if (!function_exists(\'zonelyShopRenderPriceRibbon\')) {
    
    function zonelyShopRenderPriceRibbon(array $priceSummary, bool $compact = false): void
    {
        $oldPrice = (float) ($priceSummary[\'original_with_tax\'] ?? 0);
        $finalPrice = (float) ($priceSummary[\'final_with_tax\'] ?? $oldPrice);
        $hasDiscount = !empty($priceSummary[\'has_discount\']) && $finalPrice < $oldPrice;
        $sizeClass = $compact ? \' zl-shop-price--compact\' : \'\';

        echo \'<div class="zl-shop-product__price zl-shop-price\' . $sizeClass . \'">\';
        echo \'<span class="zl-shop-price__values">\';

        if ($hasDiscount) {
            echo \'<span class="zl-shop-price__old">\' . zonelyShopFormatCredit($oldPrice) . \'</span>\';
            echo \'<span class="zl-shop-price__separator" aria-hidden="true">/</span>\';
        }

        echo \'<strong class="zl-shop-price__current">\' . zonelyShopFormatCredit($finalPrice) . \'</strong>\';
        echo \'</span></div>\';
    }
}

if (!function_exists(\'zonelyShopSalesCount\')) {
    function zonelyShopSalesCount($db, $productId): int
    {
        static $cache = [];
        $productId = (int) $productId;
        if ($productId <= 0) {
            return 0;
        }
        if (isset($cache[$productId])) {
            return $cache[$productId];
        }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/count_licenses\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        $stmt->execute([$productId]);
        return $cache[$productId] = (int) $stmt->fetchColumn();
    }
}

if (!function_exists(\'zonelyShopRenderCardFooter\')) {
    
    function zonelyShopRenderCardFooter($db, $productId, $paidFreeStatus, bool $showSales): void
    {
        echo \'<div class="zl-shop-product__meta">\';

        if ((int) $paidFreeStatus === 1) {
            echo \'<div>\' . _(\'Ücretsiz!\') . \'</div>\';
        } else {
            echo \'<div>\';
            if ($showSales) {
                echo zonelyShopSalesCount($db, $productId) . \' \' . _(\'adet satıldı.\');
            }
            echo \'</div>\';
        }

        zonelyShopRenderRating($db, $productId);
        echo \'</div>\';
    }
}

if (!function_exists(\'zonelyShopRenderCartButton\')) {
    
    function zonelyShopRenderCartButton(string $inputClass, $productId, $order = null, bool $outOfStock = false): void
    {
        echo \'<input type="hidden" class="\' . htmlspecialchars($inputClass, ENT_QUOTES, \'UTF-8\') . \'" value="\' . (int) $productId . \'">\';
        if ($order !== null) {
            echo \'<input type="hidden" class="inputProductOrder" value="\' . (int) $order . \'">\';
        }

        echo \'<button type="button" class="zonely-add-to-cart btn btn-sm btn-light-success circle addToCartButton" data-buynow="false"\';
        if ($outOfStock) {
            echo \' disabled data-out-of-stock="1"\';
        }
        echo \'><span class="zl-shop-cart-plus" aria-hidden="true">+</span></button>\';
    }
}

if (!function_exists(\'zonelyShopRenderCardActions\')) {
    function zonelyShopRenderCardActions(string $view, $productId, $order = null, bool $outOfStock = false): void
    {
        $productId = (int) $productId;
        $orderValue = ($order !== null && $order !== \'\') ? (int) $order : null;

        $map = [
            \'minecraft\'        => [\'viewClass\' => \'minecraftView\',       \'inputClass\' => \'inputProduct\'],
            \'skin-affiliation\' => [\'viewClass\' => \'skinAffiliationView\', \'inputClass\' => \'inputSkin\'],
            \'skin\'             => [\'viewClass\' => \'skinView\',            \'inputClass\' => \'inputOneSkin\'],
            \'cosmetic\'         => [\'viewClass\' => \'cosmeticView\',        \'inputClass\' => \'inputCosmetic\'],
            \'product\'          => [\'viewClass\' => \'productView\',         \'inputClass\' => \'inputProduct\'],
            \'packet\'           => [\'viewClass\' => \'packetsView\',         \'inputClass\' => \'inputPackets\'],
        ];

        if (!isset($map[$view])) {
            return;
        }

        $config = $map[$view];
        $disabled = $outOfStock ? \' disabled aria-disabled="true" data-out-of-stock="1"\' : \'\';

        echo \'<input type="hidden" class="\' . htmlspecialchars($config[\'inputClass\'], ENT_QUOTES, \'UTF-8\') . \'" value="\' . $productId . \'">\';
        if ($orderValue !== null) {
            echo \'<input type="hidden" class="inputProductOrder" value="\' . $orderValue . \'">\';
        }

        echo \'<div class="zonely-shop-card-actions">\';
        echo \'<button type="button" class="zonely-shop-card-action zonely-shop-card-action-cart zonely-shop-card-cart-button zonely-add-to-cart addToCartButton"\'
            . \' data-buynow="false"\'
            . \' data-view="\' . htmlspecialchars($view, ENT_QUOTES, \'UTF-8\') . \'"\'
            . \' data-id="\' . $productId . \'"\'
            . \' data-quantity-key="\' . htmlspecialchars($view . \':\' . $productId . \':\' . ($orderValue !== null ? $orderValue : \'\'), ENT_QUOTES, \'UTF-8\') . \'"\';
        if ($orderValue !== null) {
            echo \' data-order="\' . $orderValue . \'"\';
        }
        echo $disabled . \'><span class="zonely-shop-card-action-label">\' . _(\'Sepete Ekle\') . \'</span></button>\';

        echo \'<button type="button" class="zonely-shop-card-action zonely-shop-card-action-buy zonely-product-view \'
            . htmlspecialchars($config[\'viewClass\'], ENT_QUOTES, \'UTF-8\') . \'"\'
            . \' data-view="\' . htmlspecialchars($view, ENT_QUOTES, \'UTF-8\') . \'"\'
            . \' data-id="\' . $productId . \'"\';
        if ($orderValue !== null) {
            echo \' data-order="\' . $orderValue . \'"\';
        }
        echo $disabled . \'><span class="zonely-shop-card-action-label">\' . _(\'Satın Al\') . \'</span></button>\';
        echo \'</div>\';
    }
}

if (!function_exists(\'zonelyShopRenderQuantityControl\')) {
    
    function zonelyShopRenderQuantityControl(string $view, $productId, $order = null, $stock = -1, bool $outOfStock = false, bool $renderActions = false): void
    {
        $productId = (int)$productId;
        $orderValue = $order !== null && $order !== \'\' ? (int)$order : null;
        $stock = (int)$stock;
        $max = $stock === 0 ? 1 : ($stock > 0 ? min(999, $stock) : 99);
        $max = max(1, $max);
        $key = $view . \':\' . $productId . \':\' . ($orderValue !== null ? $orderValue : \'\');
        $disabled = $outOfStock ? \' disabled aria-disabled="true"\' : \'\';

        echo \'<div class="zonely-shop-purchase-block">\';
        echo \'<div class="zonely-shop-quantity zonely-shop-quantity-card zonely-shop-quantity-card--compact"\'
            . \' data-quantity-key="\' . htmlspecialchars($key, ENT_QUOTES, \'UTF-8\') . \'"\'
            . \' data-view="\' . htmlspecialchars($view, ENT_QUOTES, \'UTF-8\') . \'"\'
            . \' data-id="\' . $productId . \'"\'
            . \' data-order="\' . ($orderValue !== null ? $orderValue : \'\') . \'"\'
            . \' data-max="\' . $max . \'"\'
            . ($outOfStock ? \' data-disabled="1"\' : \'\')
            . \'>\';
        echo \'<div class="input-group input-group-sm">\';
        echo \'<button type="button" class="btn btn-light-primary zonely-shop-quantity-minus" aria-label="\' . _(\'Azalt\') . \'"\' . $disabled . \'>−</button>\';
        echo \'<input type="number" class="form-control text-center fw-bold zonely-shop-quantity-input" min="1" max="\' . $max . \'" value="1" inputmode="numeric" readonly\' . $disabled . \'>\';
        echo \'<button type="button" class="btn btn-primary zonely-shop-quantity-plus" aria-label="\' . _(\'Artır\') . \'"\' . $disabled . \'>+</button>\';
        echo \'</div></div>\';

        if ($outOfStock || $stock === 0) {
            echo \'<div class="zonely-shop-quantity-stock is-empty">\' . _(\'Stokta kalmamış!\') . \'</div>\';
        } elseif ($stock > 0) {
            echo \'<div class="zonely-shop-quantity-stock is-available">\'
                . \'<span>\' . _(\'Stok\') . \':</span>\'
                . \'<strong>\' . $stock . \'</strong>\'
                . \'<span>\' . _(\'ürün\') . \'</span>\'
                . \'</div>\';
        }

        if ($renderActions) {
            zonelyShopRenderCardActions($view, $productId, $orderValue, $outOfStock);
        }

        echo \'</div>\';
    }
}

if (!function_exists(\'zonelyShopNormalizeComparisonFeatures\')) {
    function zonelyShopNormalizeComparisonFeatures($raw): array
    {
        $decoded = $raw;

        for ($decodeRound = 0; $decodeRound < 3 && is_string($decoded); $decodeRound++) {
            $trimmed = trim($decoded);
            if ($trimmed === \'\') {
                return [];
            }

            $next = json_decode($trimmed, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }
            $decoded = $next;
        }

        if (!is_array($decoded)) {
            return [];
        }

        foreach ([\'features\', \'comparisonFeatures\', \'plugin_features\'] as $containerKey) {
            if (isset($decoded[$containerKey])) {
                $nested = $decoded[$containerKey];
                if (is_string($nested)) {
                    $nestedDecoded = json_decode($nested, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $nested = $nestedDecoded;
                    }
                }
                if (is_array($nested)) {
                    $decoded = $nested;
                    break;
                }
            }
        }

        if (isset($decoded[\'name\']) || isset($decoded[\'feature\']) || isset($decoded[\'values\'])) {
            $decoded = [$decoded];
        }

        $features = [];
        $featurePositions = [];

        foreach ($decoded as $row) {
            if (is_string($row)) {
                $rowDecoded = json_decode($row, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $row = $rowDecoded;
                }
            }

            if (!is_array($row)) {
                continue;
            }

            $name = trim((string)($row[\'name\'] ?? $row[\'feature\'] ?? $row[\'title\'] ?? \'\'));
            if ($name === \'\') {
                continue;
            }

            $description = $row[\'description\'] ?? $row[\'desc\'] ?? $row[\'detail\'] ?? \'\';
            $description = is_scalar($description) ? trim((string)$description) : \'\';

            $values = $row[\'values\'] ?? [];
            if (is_string($values)) {
                $decodedValues = json_decode($values, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $values = $decodedValues;
                }
            }
            $values = is_array($values) ? $values : [];

            $normalizedValues = [];
            foreach ($values as $index => $value) {
                if (is_scalar($value) || $value === null) {
                    $normalizedValues[(string)$index] = (string)($value ?? \'\');
                }
            }

            $plainName = trim(strip_tags($name));
            $featureKey = function_exists(\'mb_strtolower\')
                ? mb_strtolower($plainName, \'UTF-8\')
                : strtolower($plainName);

            if (!array_key_exists($featureKey, $featurePositions)) {
                $featurePositions[$featureKey] = count($features);
                $features[] = [
                    \'name\' => $name,
                    \'description\' => $description,
                    \'values\' => $normalizedValues,
                ];
                continue;
            }

            $position = $featurePositions[$featureKey];

            if (($features[$position][\'description\'] ?? \'\') === \'\' && $description !== \'\') {
                $features[$position][\'description\'] = $description;
            }

            foreach ($normalizedValues as $index => $value) {
                $currentValue = (string)($features[$position][\'values\'][$index] ?? \'\');
                if ($currentValue === \'\' && $value !== \'\') {
                    $features[$position][\'values\'][$index] = $value;
                }
            }
        }

        return array_values($features);
    }
}

if (!function_exists(\'zonelyShopRenderProductList\')) {
    
    function zonelyShopRenderProductList($product, array $getSettings, $db): void
    {
        if (!is_iterable($product)) {
            return;
        }
',
    ],
    'loop_product_as_getproducts' => [
        'kind' => 'php',
        'code' => 'foreach ($product as $getProducts) : ',
    ],
    'if_getproducts_source_equal_product' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["source"] == "product") : ',
    ],
    'if_getproducts_producttype_equal_minecraft' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["productType"] == "minecraft"): ',
    ],
    'if_getproducts_gametype_equal' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["gametype"] == 1): ',
    ],
    'prepare_plugindata_productcount_optionsummary_totalprice_totaldiscounted_totalstock' => [
        'kind' => 'php',
        'code' => '                        $pluginData = json_decode($getProducts["plugin_data"], true);
                        $productCount = is_array($pluginData) ? count($pluginData) : 0;

                        $optionSummary = zonelyShopAggregateOptions($pluginData);
                        $totalPrice = $optionSummary[\'total_price\'];
                        $totalDiscounted = $optionSummary[\'discounted_price\'];
                        $totalStock = $optionSummary[\'stock\'];
                        $hasDiscount = $optionSummary[\'has_discount\'];
                        $minExpiry = $optionSummary[\'min_expiry\'];
                        $stockType = $optionSummary[\'stock_type\'];
                        $outOfStock = $optionSummary[\'out_of_stock\'];
                        $pd = $optionSummary[\'first\'];
                        $order = $optionSummary[\'first_order\'];
                        $variantDiscountExpiry = $hasDiscount ? \'1000-01-01 00:00:00\' : \'\';
                        $priceSummary = zonelyShopCalculatePrice(
                            $totalPrice,
                            $hasDiscount ? $totalDiscounted : 0,
                            $variantDiscountExpiry,
                            $getProducts[\'idx\'] ?? $getProducts[\'urunID\'],
                            $getSettings,
                            $order
                        );
                        $discountedPriceCheck = $priceSummary[\'product_discount_active\'];
                        $globaldiscountsCheck = $priceSummary[\'global_discount_active\'];
                        $baseNew = $priceSummary[\'final_base\'];
                        $baseNewPrice = $priceSummary[\'final_base\'];
                        $displayOld = $priceSummary[\'original_with_tax\'];
                        $displayNew = $priceSummary[\'final_with_tax\'];
                        ',
    ],
    'value_getsettings_filters_css_class' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-3 col-xxl-3 col-lg-12\' : \'col-md-2 col-xxl-3 col-lg-12\'; ',
    ],
    'if_productcount' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'end_productcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_primary' => [
        'kind' => 'php',
        'code' => 'if ($productCount > 1): ',
    ],
    'loop_plugindata_as_pd' => [
        'kind' => 'php',
        'code' => 'foreach (array_slice($pluginData, 0, 4) as $pd): ',
    ],
    'if_not_empty_pd_image' => [
        'kind' => 'php',
        'code' => 'if (!empty($pd["image"])): ',
    ],
    'value_pd_image_source' => [
        'kind' => 'php',
        'code' => 'echo filteredContent($pd["image"]); ',
    ],
    'end_not_empty_pd_image' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_plugindata_as_pd' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_productcount_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'loop_plugindata_as_pd_primary' => [
        'kind' => 'php',
        'code' => 'foreach (array_slice($pluginData, 0, 4) as $pd): ',
    ],
    'if_not_empty_pd_image_primary' => [
        'kind' => 'php',
        'code' => 'if (!empty($pd["image"])): ',
    ],
    'value_pd_image_data_src' => [
        'kind' => 'php',
        'code' => 'echo filteredContent($pd["image"]); ',
    ],
    'end_not_empty_pd_image_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_plugindata_as_pd_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_productcount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_tertiary' => [
        'kind' => 'php',
        'code' => 'if ($productCount > 1): ',
    ],
    'value_getproducts_categoryslug_url' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_url' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_url' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'end_productcount_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getproducts_paidfreestatus_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'if_productcount_alternate' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderpriceribbon' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderPriceRibbon($priceSummary); ',
    ],
    'end_productcount_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getproducts_paidfreestatus_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_detail' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'value_getproducts_product_id_data_id' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'value_pd_order_data_order' => [
        'kind' => 'php',
        'code' => 'echo $pd["order"]; ',
    ],
    'prepare_productnames' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_map(function ($pd) {
                                                        return filteredContent($pd["name"]);
                                                    }, $pluginData);

                                                    echo implode(", ", $productNames);
                                                    ',
    ],
    'else_productcount_detail' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_getproducts_categoryslug' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'prepare_productnames_primary' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_map(function ($pd) {
                                                        return filteredContent($pd["name"]);
                                                    }, $pluginData);

                                                    echo implode(", ", $productNames);
                                                    ',
    ],
    'end_productcount_detail' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_details' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["details"]), 60)); ',
    ],
    'if_productcount_item' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderquantitycontrol' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'minecraft\', $getProducts["urunID"], $order, $totalStock, $outOfStock, true); ',
    ],
    'end_productcount_item' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelyshoprendercardfooter' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderCardFooter($db, $getProducts["idx"], $getProducts["paidFreeStatus"], (int) $getSettings["filters"] === 1); ',
    ],
    'elseif_getproducts_gametype_equal' => [
        'kind' => 'php',
        'code' => 'elseif ($getProducts["gametype"] == 2): ',
    ],
    'prepare_skindata_productcount_optionsummary_totalprice_totaldiscounted_totalstock' => [
        'kind' => 'php',
        'code' => '                        $skinData = json_decode($getProducts["skin_data"], true);
                        $productCount = is_array($skinData) ? count($skinData) : 0;

                        $optionSummary = zonelyShopAggregateOptions($skinData);
                        $totalPrice = $optionSummary[\'total_price\'];
                        $totalDiscounted = $optionSummary[\'discounted_price\'];
                        $totalStock = $optionSummary[\'stock\'];
                        $hasDiscount = $optionSummary[\'has_discount\'];
                        $minExpiry = $optionSummary[\'min_expiry\'];
                        $stockType = $optionSummary[\'stock_type\'];
                        $outOfStock = $optionSummary[\'out_of_stock\'];
                        $pd = $optionSummary[\'first\'];
                        $order = $optionSummary[\'first_order\'];
                        $variantDiscountExpiry = $hasDiscount ? \'1000-01-01 00:00:00\' : \'\';
                        $priceSummary = zonelyShopCalculatePrice(
                            $totalPrice,
                            $hasDiscount ? $totalDiscounted : 0,
                            $variantDiscountExpiry,
                            $getProducts[\'idx\'] ?? $getProducts[\'urunID\'],
                            $getSettings,
                            $order
                        );
                        $discountedPriceCheck = $priceSummary[\'product_discount_active\'];
                        $globaldiscountsCheck = $priceSummary[\'global_discount_active\'];
                        $baseNew = $priceSummary[\'final_base\'];
                        $baseNewPrice = $priceSummary[\'final_base\'];
                        $displayOld = $priceSummary[\'original_with_tax\'];
                        $displayNew = $priceSummary[\'final_with_tax\'];
                        ',
    ],
    'value_getsettings_filters' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-3 col-xxl-3 col-lg-12\' : \'col-md-2 col-xxl-3 col-lg-12\'; ',
    ],
    'if_productcount_state' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'end_productcount_state' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_content' => [
        'kind' => 'php',
        'code' => 'if ($productCount > 1): ',
    ],
    'loop_skindata_as_pd' => [
        'kind' => 'php',
        'code' => 'foreach (array_slice($skinData, 0, 4) as $pd): ',
    ],
    'if_not_empty_pd_image_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!empty($pd["image"])): ',
    ],
    'value_pd_image' => [
        'kind' => 'php',
        'code' => 'echo filteredContent($pd["image"]); ',
    ],
    'end_not_empty_pd_image_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_skindata_as_pd' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_productcount_content' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'loop_skindata_as_pd_primary' => [
        'kind' => 'php',
        'code' => 'foreach (array_slice($skinData, 0, 4) as $pd): ',
    ],
    'if_not_empty_pd_image_alternate' => [
        'kind' => 'php',
        'code' => 'if (!empty($pd["image"])): ',
    ],
    'value_pd_image_primary' => [
        'kind' => 'php',
        'code' => 'echo filteredContent($pd["image"]); ',
    ],
    'end_not_empty_pd_image_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_skindata_as_pd_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_productcount_content' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_label' => [
        'kind' => 'php',
        'code' => 'if ($productCount > 1): ',
    ],
    'value_getproducts_categoryslug_primary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_primary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_primary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'end_productcount_label' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'if_productcount_action' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderpriceribbon_primary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderPriceRibbon($priceSummary); ',
    ],
    'end_productcount_action' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getproducts_paidfreestatus_not_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_result' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'value_getproducts_product_id' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'prepare_productnames_tertiary' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_map(function ($pd) {
                                                        return filteredContent($pd["name"]);
                                                    }, $skinData);

                                                    echo implode(", ", $productNames);
                                                    ',
    ],
    'else_productcount_result' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_getproducts_categoryslug_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'prepare_productnames_alternate' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_map(function ($pd) {
                                                        return filteredContent($pd["name"]);
                                                    }, $skinData);

                                                    echo implode(", ", $productNames);
                                                    ',
    ],
    'end_productcount_result' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_details_primary' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["details"]), 60)); ',
    ],
    'if_productcount_fallback' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderquantitycontrol_primary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'skin-affiliation\', $getProducts["urunID"], null, $totalStock, $outOfStock, true); ',
    ],
    'end_productcount_fallback' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelyshoprendercardfooter_primary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderCardFooter($db, $getProducts["idx"], $getProducts["paidFreeStatus"], (int) $getSettings["filters"] === 1); ',
    ],
    'elseif_getproducts_gametype_equal_primary' => [
        'kind' => 'php',
        'code' => 'elseif ($getProducts["gametype"] == 3): ',
    ],
    'prepare_skindata_productcount_optionsummary_totalprice_totaldiscounted_totalstock_primary' => [
        'kind' => 'php',
        'code' => '                        $skinData = json_decode($getProducts["skin_data"], true);
                        $productCount = is_array($skinData) ? count($skinData) : 0;

                        $optionSummary = zonelyShopAggregateOptions($skinData);
                        $totalPrice = $optionSummary[\'total_price\'];
                        $totalDiscounted = $optionSummary[\'discounted_price\'];
                        $totalStock = $optionSummary[\'stock\'];
                        $hasDiscount = $optionSummary[\'has_discount\'];
                        $minExpiry = $optionSummary[\'min_expiry\'];
                        $stockType = $optionSummary[\'stock_type\'];
                        $outOfStock = $optionSummary[\'out_of_stock\'];
                        $pd = $optionSummary[\'first\'];
                        $order = $optionSummary[\'first_order\'];
                        $variantDiscountExpiry = $hasDiscount ? \'1000-01-01 00:00:00\' : \'\';
                        $priceSummary = zonelyShopCalculatePrice(
                            $totalPrice,
                            $hasDiscount ? $totalDiscounted : 0,
                            $variantDiscountExpiry,
                            $getProducts[\'idx\'] ?? $getProducts[\'urunID\'],
                            $getSettings,
                            $order
                        );
                        $discountedPriceCheck = $priceSummary[\'product_discount_active\'];
                        $globaldiscountsCheck = $priceSummary[\'global_discount_active\'];
                        $baseNew = $priceSummary[\'final_base\'];
                        $baseNewPrice = $priceSummary[\'final_base\'];
                        $displayOld = $priceSummary[\'original_with_tax\'];
                        $displayNew = $priceSummary[\'final_with_tax\'];
                        ',
    ],
    'value_getsettings_filters_primary' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-3 col-xxl-3 col-lg-12\' : \'col-md-2 col-xxl-3 col-lg-12\'; ',
    ],
    'if_productcount_next' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'end_productcount_next' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_product_id_element_id' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'skin_fullskin_url_data_skin_url' => [
        'kind' => 'php',
        'code' => 'echo getControllers("Skin", "FullSkin") . "&productid=" . $getProducts["urunID"]; ',
    ],
    'if_productcount_additional' => [
        'kind' => 'php',
        'code' => 'if ($productCount > 1): ',
    ],
    'value_getproducts_categoryslug_alternate' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_alternate' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_alternate' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'end_productcount_additional' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_tertiary' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'if_productcount_extended' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderpriceribbon_tertiary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderPriceRibbon($priceSummary); ',
    ],
    'end_productcount_extended' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getproducts_paidfreestatus_not_equal_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_final' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'value_getproducts_product_id_primary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'prepare_productnames_detail' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_map(function ($pd) {
                                                        return filteredContent($pd["name"]);
                                                    }, $skinData);

                                                    echo implode(", ", $productNames);
                                                    echo $pd["mcname"];
                                                    ',
    ],
    'else_productcount_final' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_getproducts_categoryslug_detail' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_detail' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_detail' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'prepare_productnames_item' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_map(function ($pd) {
                                                        return filteredContent($pd["name"]);
                                                    }, $skinData);

                                                    echo implode(", ", $productNames);
                                                    ',
    ],
    'end_productcount_final' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_details_tertiary' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["details"]), 60)); ',
    ],
    'if_productcount_current' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderquantitycontrol_tertiary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'skin\', $getProducts["urunID"], null, $totalStock, $outOfStock, true); ',
    ],
    'end_productcount_current' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelyshoprendercardfooter_tertiary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderCardFooter($db, $getProducts["idx"], $getProducts["paidFreeStatus"], (int) $getSettings["filters"] === 1); ',
    ],
    'elseif_getproducts_gametype_equal_tertiary' => [
        'kind' => 'php',
        'code' => 'elseif ($getProducts["gametype"] == 4): ',
    ],
    'prepare_cosmeticdata_productcount_optionsummary_totalprice_totaldiscounted_totalstock' => [
        'kind' => 'php',
        'code' => '                        $cosmeticData = json_decode($getProducts["cosmetic_data"], true);
                        $productCount = is_array($cosmeticData) ? count($cosmeticData) : 0;

                        $optionSummary = zonelyShopAggregateOptions($cosmeticData);
                        $totalPrice = $optionSummary[\'total_price\'];
                        $totalDiscounted = $optionSummary[\'discounted_price\'];
                        $totalStock = $optionSummary[\'stock\'];
                        $hasDiscount = $optionSummary[\'has_discount\'];
                        $minExpiry = $optionSummary[\'min_expiry\'];
                        $stockType = $optionSummary[\'stock_type\'];
                        $outOfStock = $optionSummary[\'out_of_stock\'];
                        $pd = $optionSummary[\'first\'];
                        $order = $optionSummary[\'first_order\'];
                        $variantDiscountExpiry = $hasDiscount ? \'1000-01-01 00:00:00\' : \'\';
                        $priceSummary = zonelyShopCalculatePrice(
                            $totalPrice,
                            $hasDiscount ? $totalDiscounted : 0,
                            $variantDiscountExpiry,
                            $getProducts[\'idx\'] ?? $getProducts[\'urunID\'],
                            $getSettings,
                            $order
                        );
                        $discountedPriceCheck = $priceSummary[\'product_discount_active\'];
                        $globaldiscountsCheck = $priceSummary[\'global_discount_active\'];
                        $baseNew = $priceSummary[\'final_base\'];
                        $baseNewPrice = $priceSummary[\'final_base\'];
                        $displayOld = $priceSummary[\'original_with_tax\'];
                        $displayNew = $priceSummary[\'final_with_tax\'];
                        ',
    ],
    'value_getsettings_filters_tertiary' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-3 col-xxl-3 col-lg-12\' : \'col-md-2 col-xxl-3 col-lg-12\'; ',
    ],
    'if_productcount_active' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'end_productcount_active' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_product_id_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'value_cosmeticdata_data_id' => [
        'kind' => 'php',
        'code' => 'echo $cosmeticData[0]["cosmetic_id"]; ',
    ],
    'value_cosmeticdata_data_type' => [
        'kind' => 'php',
        'code' => 'echo $cosmeticData[0]["cosmetic_type"]; ',
    ],
    'if_productcount_default' => [
        'kind' => 'php',
        'code' => 'if ($productCount > 1): ',
    ],
    'value_getproducts_categoryslug_item' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_item' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_item' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'end_productcount_default' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_alternate' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'if_productcount_header' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderpriceribbon_alternate' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderPriceRibbon($priceSummary); ',
    ],
    'end_productcount_header' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getproducts_paidfreestatus_not_equal_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_productcount_body' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'value_getproducts_product_id_alternate' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'prepare_productnames_state' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_filter(array_map(function ($pd) {
                                                        return !empty($pd["name"]) ? filteredContent($pd["name"]) : null;
                                                    }, $cosmeticData));

                                                    if (!empty($productNames)) {
                                                        echo implode(", ", $productNames);
                                                    } else {
                                                    ',
    ],
    'value_getproducts_product_id_detail' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'value_cosmeticdata' => [
        'kind' => 'php',
        'code' => 'echo $cosmeticData[0]["cosmetic_id"]; ',
    ],
    'value_cosmeticdata_primary' => [
        'kind' => 'php',
        'code' => 'echo $cosmeticData[0]["cosmetic_type"]; ',
    ],
    'server_logic' => [
        'kind' => 'php',
        'code' => '                                                    }
                                                    ',
    ],
    'else_productcount_body' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_getproducts_categoryslug_state' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_state' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_state' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'prepare_productnames_content' => [
        'kind' => 'php',
        'code' => '                                                    $productNames = array_map(function ($pd) {
                                                        return filteredContent($pd["name"]);
                                                    }, $cosmeticData);

                                                    echo implode(", ", $productNames);
                                                    ',
    ],
    'end_productcount_body' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_details_alternate' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["details"]), 60)); ',
    ],
    'if_productcount_footer' => [
        'kind' => 'php',
        'code' => 'if ($productCount < 2): ',
    ],
    'run_zonelyshoprenderquantitycontrol_alternate' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'cosmetic\', $getProducts["urunID"], null, $totalStock, $outOfStock, true); ',
    ],
    'end_productcount_footer' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelyshoprendercardfooter_alternate' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderCardFooter($db, $getProducts["idx"], $getProducts["paidFreeStatus"], (int) $getSettings["filters"] === 1); ',
    ],
    'end_getproducts_gametype_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_getproducts_producttype_equal_software' => [
        'kind' => 'php',
        'code' => 'elseif ($getProducts["productType"] == "software"): ',
    ],
    'value_getsettings_filters_alternate' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-3 col-xxl-3 col-lg-12\' : \'col-md-2 col-xxl-3 col-lg-12\'; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_detail' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'end_getproducts_paidfreestatus_not_equal_detail' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_image_idx_getproducts_image_typex_data_src' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["image_idx"] . \'.\' . $getProducts["image_typex"]; ',
    ],
    'value_getproducts_categoryslug_content' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_content' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_content' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_item' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'prepare_pricesummary_discountedpricecheck_globaldiscountscheck_origbaseprice_basenewprice_origpricewithtax' => [
        'kind' => 'php',
        'code' => '                                        $priceSummary = zonelyShopCalculatePrice(
                                            $getProducts[\'price\'] ?? 0,
                                            $getProducts[\'discountedPrice\'] ?? 0,
                                            $getProducts[\'discountexpiry_at\'] ?? \'\',
                                            $getProducts[\'idx\'] ?? $getProducts[\'urunID\'],
                                            $getSettings
                                        );
                                        $discountedPriceCheck = $priceSummary[\'product_discount_active\'];
                                        $globaldiscountsCheck = $priceSummary[\'global_discount_active\'];
                                        $origBasePrice = $priceSummary[\'base\'];
                                        $baseNewPrice = $priceSummary[\'final_base\'];
                                        $origPriceWithTax = $priceSummary[\'original_with_tax\'];
                                        $newPriceWithTax = $priceSummary[\'final_with_tax\'];
                                        $outOfStock = ((int) ($getProducts[\'stock\'] ?? -1) !== -1 && (int) ($getProducts[\'stock\'] ?? 0) <= 0);
                                        ',
    ],
    'run_zonelyshoprenderpriceribbon_detail' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderPriceRibbon($priceSummary, true); ',
    ],
    'end_getproducts_paidfreestatus_not_equal_item' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_last_version_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getproducts_categoryslug_label' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_label' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_label' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'value_getproducts_namex' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["namex"]; ',
    ],
    'value_listlastversion_version' => [
        'kind' => 'php',
        'code' => 'echo $listLastVersion["version"]; ',
    ],
    'value_getproducts_details_detail' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["details"]), 60)); ',
    ],
    'if_getproducts_paidfreestatus_not_equal_state' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'run_zonelyshoprenderquantitycontrol_detail' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'product\', $getProducts["idx"], null, (int)($getProducts["stock"] ?? -1), $outOfStock, true); ',
    ],
    'end_getproducts_paidfreestatus_not_equal_state' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelyshoprendercardfooter_detail' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderCardFooter($db, $getProducts["idx"], $getProducts["paidFreeStatus"], (int) $getSettings["filters"] === 1); ',
    ],
    'end_prepare_mvcfragmentvars_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_getproducts_source_equal_packet' => [
        'kind' => 'php',
        'code' => 'elseif ($getProducts["source"] == "packet") : ',
    ],
    'prepare_ispacket_pricesummary_globaldiscountscheck_hasdiscount_baseprice' => [
        'kind' => 'php',
        'code' => '                $isPacket = $getProducts[\'source\'] === \'packet\';

                if ($isPacket && $getProducts[\'productStatus\'] == 1 && $getProducts[\'expiry_at\'] !== null && $getProducts[\'expiry_at\'] < date(\'Y-m-d H:i:s\')) {
                    continue;
                }

                $priceSummary = zonelyShopCalculatePrice(
                    $getProducts[\'price\'] ?? 0,
                    0,
                    \'\',
                    $getProducts[\'urunID\'] ?? $getProducts[\'idx\'],
                    $getSettings
                );
                $globaldiscountsCheck = $priceSummary[\'global_discount_active\'];
                $hasDiscount = $priceSummary[\'has_discount\'];
                $basePrice = $priceSummary[\'base\'];
                $newPrice = $priceSummary[\'final_base\'];
                $oldPrice = $priceSummary[\'original_with_tax\'];
                $finalPrice = $priceSummary[\'final_with_tax\'];

                $data = json_decode($getProducts["urunler"], true);

                $collectedImages = [];

                foreach ([\'normal\', \'plugin_data\', \'skin_data\', \'cosmetic_data\'] as $type) {
                    if (!empty($data[$type])) {
                        foreach ($data[$type] as $item) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_product_globaldiscountscheck_hasdiscount_baseprice\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                            $stmt->execute([\':catid\' => $item[\'product_id\']]);

                            if ($stmt->rowCount() > 0) {
                                foreach ($stmt as $prod) {
                                    if ($prod[\'source\'] === \'product\') {
                                        if ($prod[\'productType\'] === \'minecraft\') {
                                            switch ($prod[\'gametype\']) {
                                                case 1:
                                                    $pluginData = json_decode($prod[\'plugin_data\'] ?? \'[]\', true);
                                                    foreach ($pluginData as $entry) {
                                                        if (isset($entry[\'order\']) && (int)$entry[\'order\'] === (int)$item[\'order\']) {
                                                            if (!empty($entry[\'image\'])) {
                                                                $collectedImages[] = \'<img data-src="\' . filteredContent($entry[\'image\']) . \'" alt="" class="lozad mw-100 w-150px py-10">\';
                                                            }
                                                            break;
                                                        }
                                                    }
                                                    break;

                                                case 2:
                                                    $skinData = json_decode($prod[\'skin_data\'] ?? \'[]\', true);
                                                    foreach ($skinData as $pd) {
                                                        if (!empty($pd[\'image\'])) {
                                                            $collectedImages[] = \'<img data-src="\' . filteredContent($pd[\'image\']) . \'" alt="" class="lozad mw-100 w-150px py-10">\';
                                                        }
                                                    }
                                                    break;

                                                case 3:
                                                    $collectedImages[] = \'<div id="skin_container_\' . $prod[\'urunID\'] . \'" class="skin-container col-12 d-flex justify-content-center" data-skin-url="<?php echo getControllers("Skin", "FullSkin"); ?>&productid=\' . $prod[\'urunID\'] . \'" style="display:inline-block;"></div>\';
                                                    break;

                                                case 4:
                                                    $cosmeticData = json_decode($prod[\'cosmetic_data\'] ?? \'[]\', true);
                                                    if (!empty($cosmeticData[0][\'cosmetic_id\'])) {
                                                        $collectedImages[] =
                                                            \'<div id="cosmetic_container_\' . $prod[\'urunID\'] . \'" \' .
                                                            \'data-id="\' . $cosmeticData[0][\'cosmetic_id\'] . \'" \' .
                                                            \'data-type="\' . $cosmeticData[0][\'cosmetic_type\'] . \'" \' .
                                                            \'class="cosmetic-container" style="position: relative; display:inline-block; zoom:60%; height:400px;">\' .
                                                            \'<img id="lead-img" src="/Files/Assets/img/lead.png" alt="Lead" style="position:absolute; display:none; width:32px; height:78px;" />\' .
                                                            \'</div>\';
                                                    }
                                                    break;
                                            }
                                        } elseif ($prod[\'productType\'] === \'software\') {
                                            $collectedImages[] = \'<img data-src="/Files/Assets/img/store/products/\'
                                                . $prod[\'image_idx\'] . \'.\' . $prod[\'image_typex\']
                                                . \'" alt="" class="lozad mw-100 w-150px py-10">\';
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                $productCount = count($collectedImages);
                ',
    ],
    'value_getsettings_filters_detail' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-3 col-xxl-3 col-lg-12\' : \'col-md-2 col-xxl-3 col-lg-12\'; ',
    ],
    'if_productcount_link' => [
        'kind' => 'php',
        'code' => 'if ($productCount > 1): ',
    ],
    'loop_collectedimages_as_imghtml' => [
        'kind' => 'php',
        'code' => 'foreach (array_slice($collectedImages, 0, 4) as $imgHtml): ',
    ],
    'value_imghtml' => [
        'kind' => 'echo',
        'code' => ' $imgHtml ',
    ],
    'end_collectedimages_as_imghtml' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'elseif_productcount_equal' => [
        'kind' => 'php',
        'code' => 'elseif ($productCount === 1): ',
    ],
    'value_collectedimages' => [
        'kind' => 'echo',
        'code' => ' $collectedImages[0] ',
    ],
    'end_productcount_link' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelyshoprenderpriceribbon_item' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderPriceRibbon($priceSummary, true); ',
    ],
    'value_getproducts_categoryslug_action' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_product_id_url' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunID"]; ',
    ],
    'value_getproducts_namex_primary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["namex"]; ',
    ],
    'run_zonelyshoprenderquantitycontrol_item' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'packet\', $getProducts["packetsID"], null, -1, false, true); ',
    ],
    'run_zonelyshoprendercardfooter_item' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderCardFooter($db, $getProducts["idx"], $getProducts["paidFreeStatus"], (int) $getSettings["filters"] === 1); ',
    ],
    'end_getproducts_producttype_equal_minecraft' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getproducts_source_equal_product' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'server_logic_primary' => [
        'kind' => 'php',
        'code' => '    }
}

',
    ],
    'if_addons_smmpanel_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($addons["smmPanel"] != 1): ',
    ],
    'if_get_server_get_category_not_get_slug' => [
        'kind' => 'php',
        'code' => 'if ((get("server") || get("category")) && !get("slug")): ',
    ],
    'prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_products\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_queryproducts_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($queryProducts->rowCount() > 0): ',
    ],
    'prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_selected_status\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_sidebarparent_sidebarshowschildren' => [
        'kind' => 'php',
        'code' => 'if ($sidebarParent && $sidebarShowsChildren): ',
    ],
    'value_sidebarparent_slug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($sidebarParent[\'slug\'], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_current_id_sidebarparent_id_css_class' => [
        'kind' => 'echo',
        'code' => ' ($current && (int)$current[\'id\'] === (int)$sidebarParent[\'id\']) ? \'is-active\' : \'\' ',
    ],
    'end_sidebarparent_sidebarshowschildren' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'loop_cats_as_cat' => [
        'kind' => 'php',
        'code' => 'foreach ($cats as $cat): ',
    ],
    'value_cat_slug_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cat[\'slug\'], ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_current_id_cat_id_css_class' => [
        'kind' => 'echo',
        'code' => ' ($current && (int)$current[\'id\'] === (int)$cat[\'id\']) ? \'is-active\' : \'\' ',
    ],
    'value_cat_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($cat[\'name\'], ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_cats_as_cat' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_prepare_mvcfragmentvars_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_queryproducts_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_discountproducts' => [
        'kind' => 'php',
        'code' => '        $discountProducts = zonelyShopDiscountProductIds($getSettings);
        ',
    ],
    'prepare_active_categories_active_price_active_min_price_active_max_price_category_context_slug' => [
        'kind' => 'php',
        'code' => '        function renderFilterSidebar(): void
        {
            global $db, $getSettings;
            $aktifKategoriler = isset($_COOKIE[\'filter_kategoriler\']) ? explode(\',\', $_COOKIE[\'filter_kategoriler\']) : [];
            $aktifFiyat = $_COOKIE[\'filter_prices\'] ?? \'\';
            $aktifMinFiyat = $_COOKIE[\'filter_min_price\'] ?? 20;
            $aktifMaxFiyat = $_COOKIE[\'filter_max_price\'] ?? 80;

            $categoryContextSlug = get(\'server\') ?? get(\'category\');
            $categoryContext = null;

            if ($categoryContextSlug) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_category_context_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                $categoryContextStmt->execute([$categoryContextSlug]);
                $categoryContext = $categoryContextStmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }

            $categoryOrder = "
    ORDER BY
        CASE WHEN PC.row_order IS NULL THEN 1 ELSE 0 END,
        PC.row_order ASC,
        PC.id DESC
";

            if ($categoryContext) {
                $categoryRootId = (int)($categoryContext[\'parentID\'] ?? 0) > 0
                    ? (int)$categoryContext[\'parentID\']
                    : (int)$categoryContext[\'id\'];
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_listeners_extended\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                $listeners->execute([$categoryRootId, $categoryRootId]);
            } else {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_listeners_category_context_slug\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

            }
            $veriablesNotFound = \'<div class="alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column text-light pe-0 pe-sm-10"> <h5 class="mb-1 text-white">\' . _("Veri bulunamadı!") . \'</h5> <span>\' . _("Sistemimizde kayda değer bir veri bulunamadı!") . \'</span> </div> </div>\';

            $csrf = mvc_csrf();
            if ($getSettings["filters"] == 1) {
        ',
    ],
    'if_listeners_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($listeners->rowCount() > 0) : ',
    ],
    'loop_listeners_as_listenerslist' => [
        'kind' => 'php',
        'code' => 'foreach ($listeners as $listenersList): ',
    ],
    'prepare_category_id_checked_ischildcategory' => [
        'kind' => 'php',
        'code' => '                                                        $katID = (int)$listenersList["id"];
                                                        $checked = in_array((string)$katID, array_map(\'strval\', $aktifKategoriler), true) ? \'checked\' : \'\';
                                                        $isChildCategory = (int)($listenersList[\'parentID\'] ?? 0) > 0;
                                                        ',
    ],
    'value_ischildcategory_css_class' => [
        'kind' => 'echo',
        'code' => ' $isChildCategory ? \' is-child\' : \'\' ',
    ],
    'value_category_id_field_value' => [
        'kind' => 'php',
        'code' => 'echo $katID; ',
    ],
    'value_category_id_element_id' => [
        'kind' => 'php',
        'code' => 'echo $katID; ',
    ],
    'value_checked' => [
        'kind' => 'php',
        'code' => 'echo $checked; ',
    ],
    'value_category_id' => [
        'kind' => 'php',
        'code' => 'echo $katID; ',
    ],
    'value_listenerslist_name' => [
        'kind' => 'php',
        'code' => 'echo filteredContent($listenersList["name"]); ',
    ],
    'end_listeners_as_listenerslist' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_listeners_rowcount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_listeners_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_price_filter_options_key_checked_active_price' => [
        'kind' => 'php',
        'code' => '
                                            $fiyatSecenekleri = [
                                                \'hepsi\' => _(\'Hepsi\'),
                                                \'ucretsiz\' => _(\'Ücretsiz\'),
                                                \'indirimli\' => _(\'İndirimli\'),
                                                \'0-99\' => zonelyShopFormatCredit(0) . \' - \' . zonelyShopFormatCredit(99),
                                                \'100-999\' => zonelyShopFormatCredit(100) . \' - \' . zonelyShopFormatCredit(999),
                                                \'1000+\' => zonelyShopFormatCredit(1000) . \' \' . _(\'ve üzeri\')
                                            ];
                                            foreach ($fiyatSecenekleri as $key => $label):
                                                $checked = ($aktifFiyat === $key) ? \'checked\' : \'\';
                                            ',
    ],
    'value_key_field_value' => [
        'kind' => 'php',
        'code' => 'echo $key; ',
    ],
    'value_key_element_id' => [
        'kind' => 'php',
        'code' => 'echo $key; ',
    ],
    'value_checked_primary' => [
        'kind' => 'php',
        'code' => 'echo $checked; ',
    ],
    'value_key' => [
        'kind' => 'php',
        'code' => 'echo $key; ',
    ],
    'value_label' => [
        'kind' => 'php',
        'code' => 'echo $label; ',
    ],
    'end_prepare_mvcfragmentvars_tertiary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'value_active_min_price_field_value' => [
        'kind' => 'php',
        'code' => 'echo $aktifMinFiyat; ',
    ],
    'value_active_max_price_field_value' => [
        'kind' => 'php',
        'code' => 'echo $aktifMaxFiyat; ',
    ],
    'value_active_min_price' => [
        'kind' => 'php',
        'code' => 'echo zonelyShopFormatCredit($aktifMinFiyat); ',
    ],
    'value_active_max_price' => [
        'kind' => 'php',
        'code' => 'echo zonelyShopFormatCredit($aktifMaxFiyat); ',
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => 'echo $csrf->input(\'filtersCSRF\'); ',
    ],
    'server_logic_tertiary' => [
        'kind' => 'php',
        'code' => '            }
        }

        ',
    ],
    'if_get_action_equal_getall' => [
        'kind' => 'php',
        'code' => 'if (get("action") == "getAll") : ',
    ],
    'prepare_mvcfragmentvars_detail' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_goal_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_goalstmt_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($goalStmt->rowCount() > 0): ',
    ],
    'prepare_current_percent_deg' => [
        'kind' => 'php',
        'code' => 'foreach ($goalList as $goal):
                            $sumStmt->execute([$goal[\'created_at\']]);
                            $current = (float)$sumStmt->fetchColumn();
                            $percent = $goal[\'target\'] > 0
                                ? min(100, round(($current / $goal[\'target\']) * 100))
                                : 0;

                            $deg = ($percent * 1.8) - 90;
                            if ($deg < -90) $deg = -90;
                            if ($deg > 90) $deg = 90;
                        ',
    ],
    'value_goal_name' => [
        'kind' => 'echo',
        'code' => ' filteredContent($goal[\'name\']) ',
    ],
    'if_not_empty_goal_description' => [
        'kind' => 'php',
        'code' => 'if (!empty($goal[\'description\'])): ',
    ],
    'value_velux_goal_description_plain' => [
        'kind' => 'php',
        'code' => 'echo mvc_plain_description(html_entity_decode((string)($goal["description"] ?? ""), ENT_QUOTES | ENT_HTML5, "UTF-8"));',
    ],
    'value_goal_description' => [
        'kind' => 'echo',
        'code' => ' mvc_plain_description(html_entity_decode((string)($goal["description"] ?? ""), ENT_QUOTES | ENT_HTML5, "UTF-8")) ',
    ],
    'value_goal_description_plain' => [
        'kind' => 'php',
        'code' => 'echo mvc_plain_description(html_entity_decode((string)($goal["description"] ?? ""), ENT_QUOTES | ENT_HTML5, "UTF-8"));',
    ],
    'end_not_empty_goal_description' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_goal_is_required' => [
        'kind' => 'php',
        'code' => 'if (!empty($goal[\'is_required\'])): ',
    ],
    'end_not_empty_goal_is_required' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_percent_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$percent, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_deg' => [
        'kind' => 'echo',
        'code' => ' $deg ',
    ],
    'value_percent' => [
        'kind' => 'echo',
        'code' => ' $percent ',
    ],
    'value_current' => [
        'kind' => 'echo',
        'code' => ' zonelyShopFormatCredit($current) ',
    ],
    'value_goal_target' => [
        'kind' => 'echo',
        'code' => ' zonelyShopFormatCredit($goal[\'target\']) ',
    ],
    'end_prepare_current_percent_deg' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_goalstmt_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_item' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_listeners_tertiary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_listeners_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'if ($listeners->rowCount() > 0) : ',
    ],
    'loop_listeners_as_listenerslist_primary' => [
        'kind' => 'php',
        'code' => 'foreach ($listeners as $listenersList): ',
    ],
    'value_getsettings_filters_item' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-4 col-xxl-4 col-lg-12\' : \'col-md-3 col-xxl-3 col-lg-12\'; ',
    ],
    'value_listenerslist_slug_url' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["slug"]; ',
    ],
    'value_listenerslist_name_primary' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["name"]; ',
    ],
    'value_listenerslist_slug' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["slug"]; ',
    ],
    'value_listenerslist_image_id_listenerslist_image_type_data_src' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["image_id"] . \'.\' . $listenersList["image_type"]; ',
    ],
    'end_listeners_as_listenerslist_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_listeners_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_veriablesnotfound' => [
        'kind' => 'php',
        'code' => 'echo $veriablesNotFound; ',
    ],
    'end_listeners_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getsettings_popularproducts_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getSettings["popularProducts"] != 0): ',
    ],
    'prepare_mvcfragmentvars_state' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_start_of_month\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_product_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($product->rowCount() > 0) : ',
    ],
    'run_zonelyshoprenderproductlist' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderProductList($product, $getSettings, $db); ',
    ],
    'else_product_rowcount' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'text_no_product_purchases_this_month' => [
        'kind' => 'php',
        'code' => 'echo noDataAlert(
                                    _("Bu ay kimse ürün satın almamış."),
                                    _("Bu ay müşterimiz yok :(."),
                                    "bg-light-info"
                                ); ',
    ],
    'end_product_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_state' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'result_renderfiltersidebar' => [
        'kind' => 'php',
        'code' => 'echo renderFilterSidebar(); ',
    ],
    'elseif_get_action_equal_filters' => [
        'kind' => 'php',
        'code' => 'elseif (get("action") == "filters") : ',
    ],
    'prepare_mvcfragmentvars_content' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/build_dynamic_product_filter\', get_defined_vars(), mvc_tpl_current_legacy_dir(), mvc_tpl_current_legacy_file());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_product_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'if ($product->rowCount() > 0) : ',
    ],
    'run_zonelyshoprenderproductlist_primary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderProductList($product, $getSettings, $db); ',
    ],
    'else_product_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'prepare_veriablesnotfound' => [
        'kind' => 'php',
        'code' => '                                    $veriablesNotFound = \'<div class="alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column text-light pe-0 pe-sm-10"> <h5 class="mb-1 text-white">\' . _(\'Veri bulunamadı!\') . \'</h5> <span>\' . _(\'Sistemimizde kayda değer bir veri bulunamadı!\') . \'</span> </div> </div>\';
                                    echo $veriablesNotFound;
                                    ',
    ],
    'end_product_rowcount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'result_renderfiltersidebar_primary' => [
        'kind' => 'php',
        'code' => 'echo renderFilterSidebar(); ',
    ],
    'elseif_get_server' => [
        'kind' => 'php',
        'code' => 'elseif (get("server")) : ',
    ],
    'prepare_mvcfragmentvars_label' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_this_server\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getthisserver_parentid' => [
        'kind' => 'php',
        'code' => 'if ($getThisServer2["parentID"] > 0): ',
    ],
    'prepare_mvcfragmentvars_action' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_listeners_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_listeners_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'if ($listeners->rowCount() > 0) : ',
    ],
    'loop_listeners_as_listenerslist_tertiary' => [
        'kind' => 'php',
        'code' => 'foreach ($listeners as $listenersList): ',
    ],
    'value_getsettings_filters_state' => [
        'kind' => 'php',
        'code' => 'echo ($getSettings["filters"] == 1) ? \'col-md-4 col-xxl-4 col-lg-12\' : \'col-md-3 col-xxl-3 col-lg-12\'; ',
    ],
    'value_listenerslist_slug_primary' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["slug"]; ',
    ],
    'value_listenerslist_name_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["name"]; ',
    ],
    'value_listenerslist_slug_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["slug"]; ',
    ],
    'value_listenerslist_image_id_listenerslist_image_type' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["image_id"] . \'.\' . $listenersList["image_type"]; ',
    ],
    'end_listeners_as_listenerslist_tertiary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_listeners_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_veriablesnotfound_primary' => [
        'kind' => 'php',
        'code' => 'echo $veriablesNotFound; ',
    ],
    'end_listeners_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_action' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'if_thisserver_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($thisServer->rowCount() > 0) : ',
    ],
    'prepare_mvcfragmentvars_result' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_product_alternate\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_product_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'if ($product->rowCount() > 0) : ',
    ],
    'run_zonelyshoprenderproductlist_tertiary' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderProductList($product, $getSettings, $db); ',
    ],
    'else_product_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_product_rowcount_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_result' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_primary' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_prepare_mvcfragmentvars_result' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_thisserver_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'result_renderfiltersidebar_tertiary' => [
        'kind' => 'php',
        'code' => 'echo renderFilterSidebar(); ',
    ],
    'elseif_get_action_equal_gold_get_category_get' => [
        'kind' => 'php',
        'code' => 'elseif ((get("action") == "gold") && get("category") && get("productid") && get("slug")) : ',
    ],
    'prepare_productid_goldvalue_mvcfragmentvars_row_j' => [
        'kind' => 'php',
        'code' => '            $productId = intval(get(\'productid\'));

            $goldValue = null;
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_gold\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $j = json_decode($row[\'jsonProduct\'] ?? \'{}\', true);

                foreach ($j[\'normal\'] ?? [] as $entry) {
                    if (isset($entry[\'product_id\']) && intval($entry[\'product_id\']) === $productId) {
                        $goldValue = $row[\'gold\'];
                        break 2;
                    }
                }
            }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_product_goldvalue_row_j\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

            $product->execute(array(get("category"), get("productid"), get("slug")));
            $getProducts = $product->fetch();
            $discountProducts = zonelyShopDiscountProductIds($getSettings);
    ',
    ],
    'if_product_rowcount_alternate' => [
        'kind' => 'php',
        'code' => 'if ($product->rowCount() > 0) : ',
    ],
    'prepare_productprice' => [
        'kind' => 'php',
        'code' => '                $productPrice = $goldValue;
        ',
    ],
    'value_getproducts_product_image_getproducts_product_type_data_src' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunResim"] . \'.\' . $getProducts["urunType"]; ',
    ],
    'value_goldvalue' => [
        'kind' => 'php',
        'code' => 'echo $goldValue; ',
    ],
    'prepare_mvcfragmentvars_fallback' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_last_version_list_last_version\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_getproducts_product_name' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["urunIsim"]; ',
    ],
    'value_getproducts_init' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["init"]), 70)); ',
    ],
    'value_listlastversion_version_primary' => [
        'kind' => 'php',
        'code' => 'echo $listLastVersion["version"]; ',
    ],
    'value_getproducts_title' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["baslik"]), 200)); ',
    ],
    'request_productid_data_id' => [
        'kind' => 'php',
        'code' => 'echo get("productid"); ',
    ],
    'value_goldvalue_data_gold' => [
        'kind' => 'php',
        'code' => 'echo $goldValue; ',
    ],
    'value_productprice' => [
        'kind' => 'php',
        'code' => 'echo $productPrice; ',
    ],
    'prepare_mvcfragmentvars_next' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/increment_product_views_secondary\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'prepare_mvcfragmentvars_additional' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_product_updates\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_listeners' => [
        'kind' => 'php',
        'code' => 'echo $listeners->rowCount(); ',
    ],
    'value_listeners_primary' => [
        'kind' => 'php',
        'code' => 'echo $listeners->rowCount(); ',
    ],
    'prepare_mvcfragmentvars_extended' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_listed_main\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_listedmain' => [
        'kind' => 'php',
        'code' => 'echo $listedMain->rowCount(); ',
    ],
    'prepare_mvcfragmentvars_final' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_freeoach_prepare_final\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_freeoach_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($freeoach->rowCount() > 0) : ',
    ],
    'prepare_mvcfragmentvars_current' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_freeoach_prepare_current\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'loop_freeoach_as_geteach' => [
        'kind' => 'php',
        'code' => 'foreach ($freeoach as $getEach) : ',
    ],
    'value_geteach_imagename_data_src' => [
        'kind' => 'php',
        'code' => 'echo $getEach["imageName"]; ',
    ],
    'end_freeoach_as_geteach' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'prepare_mvcfragmentvars_active' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_freeoach_prepare_active\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'loop_freeoach_as_geteach_primary' => [
        'kind' => 'php',
        'code' => 'foreach ($freeoach as $getEach) : ',
    ],
    'value_geteach_imagename' => [
        'kind' => 'php',
        'code' => 'echo $getEach["imageName"]; ',
    ],
    'end_freeoach_as_geteach_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_prepare_mvcfragmentvars_active' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_gamempays' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["gamemodes"]; ',
    ],
    'value_getproducts_fork' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["fork"]; ',
    ],
    'prepare_somearray_key' => [
        'kind' => 'php',
        'code' => '                                        $someArray = json_decode(str_replace(\'&quot;\', \'"\', $getProducts["versions"]), true);
                                        foreach ($someArray as $key => $value) {
                                            echo (\'<div class="col-1 badge badge-lg badge-light-dark" style="font-size:17px;">\' . $value["value"] . \'</div>\');
                                        }
                                        ',
    ],
    'prepare_somearray_key_primary' => [
        'kind' => 'php',
        'code' => '                                        $someArray = json_decode(str_replace(\'&quot;\', \'"\', $getProducts["tags"]), true);
                                        foreach ($someArray as $key => $value) {
                                            echo (\'<div style="width:auto;" class="badge badge-lg badge-light-dark" style="font-size:17px;">#\' . $value["value"] . \'</div>\');
                                        }
                                        ',
    ],
    'value_getproducts_content' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["icerik"]; ',
    ],
    'value_getproducts_entry' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["entry"]; ',
    ],
    'prepare_somearray' => [
        'kind' => 'php',
        'code' => '$someArray = json_decode(str_replace(\'&quot;\', \'"\', $getProducts["videos"]), true); ',
    ],
    'loop_somearray_as_key_value' => [
        'kind' => 'php',
        'code' => 'foreach ($someArray as $key => $value) : ',
    ],
    'prepare_somearray_primary' => [
        'kind' => 'php',
        'code' => '$someArray2 = json_decode(str_replace(\'&quot;\', \'"\', $getProducts["videosImage"]), true); ',
    ],
    'loop_somearray_as_key_values' => [
        'kind' => 'php',
        'code' => 'foreach ($someArray2 as $key => $values) : ',
    ],
    'if_value_id_equal_values_id' => [
        'kind' => 'php',
        'code' => 'if ($value["id"] == $values["id"]) : ',
    ],
    'value_values_value' => [
        'kind' => 'php',
        'code' => 'echo $values["value"]; ',
    ],
    'value_value_url' => [
        'kind' => 'php',
        'code' => 'echo $value["value"]; ',
    ],
    'end_value_id_equal_values_id' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_somearray_as_key_values' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_somearray_as_key_value' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'prepare_mvcfragmentvars_default' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_agount\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getproducts_paidfreestatus_not_equal_content' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'value_productprice_primary' => [
        'kind' => 'php',
        'code' => 'echo $productPrice; ',
    ],
    'prepare_mvcfragmentvars_header' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_selected_rains_selected_fullable\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_geterfullable' => [
        'kind' => 'php',
        'code' => 'echo $geterFullable; ',
    ],
    'end_prepare_mvcfragmentvars_header' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_views' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["views"]; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_label' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'prepare_mvcfragmentvars_body' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_selected_rains_prepare_body\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'value_selectedrains' => [
        'kind' => 'php',
        'code' => 'echo $selectedRains->rowCount(); ',
    ],
    'if_getproducts_stock_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["stock"] != -1) : ',
    ],
    'if_getproducts_stock_equal' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["stock"] == 0) : ',
    ],
    'else_getproducts_stock_equal' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_getproducts_stock' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["stock"]; ',
    ],
    'end_getproducts_stock_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getproducts_stock_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_body' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_ossta' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getProducts["ossta"], 2); ',
    ],
    'value_listlastversion_created_kick' => [
        'kind' => 'php',
        'code' => 'echo convertTime($listLastVersion["created_at"], 2); ',
    ],
    'run_zonelyshoprenderrating' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderRating($db, $getProducts["urunID"]); ',
    ],
    'value_listedmain_primary' => [
        'kind' => 'php',
        'code' => 'echo $listedMain->rowCount(); ',
    ],
    'value_avatardisplay_data_src' => [
        'kind' => 'php',
        'code' => 'echo $avatarDisplay; ',
    ],
    'prepare_mvcfragmentvars_footer' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_documentent_online\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_documententonline_rowcount' => [
        'kind' => 'php',
        'code' => 'if ($documententOnline->rowCount() > 0) : ',
    ],
    'value_getdocumententonline_created_kick_title' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getDocumententOnline["created_at"]); ',
    ],
    'end_documententonline_rowcount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckissue_id_user_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["id"]; ',
    ],
    'value_getcheckissue_id' => [
        'kind' => 'php',
        'code' => 'echo $getCheckIssue["id"]; ',
    ],
    'value_getproducts_developerid' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeThree($getProducts["developerID"]); ',
    ],
    'prepare_avatardisplay' => [
        'kind' => 'php',
        'code' => '                                        $avatarDisplay = getUserAvatar($getCheckIssue["id"]);
                                        ',
    ],
    'prepare_mvcfragmentvars_link' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_profiles\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_getprofiles_minecraft_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["minecraft"] == null) : ',
    ],
    'else_getprofiles_minecraft_equal' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'value_getprofiles_minecraft_data_src' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'end_getprofiles_minecraft_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_developerid_primary' => [
        'kind' => 'php',
        'code' => 'echo getUserPermDisplayNameOppositeTwo($getProducts["developerID"]); ',
    ],
    'if_getprofiles_instagram_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["instagram"] != null) : ',
    ],
    'value_getprofiles_instagram_url' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["instagram"]; ',
    ],
    'end_getprofiles_instagram_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_facebook_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["facebook"] != null) : ',
    ],
    'value_getprofiles_facebook_url' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["facebook"]; ',
    ],
    'end_getprofiles_facebook_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_twitter_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["twitter"] != null) : ',
    ],
    'value_getprofiles_twitter_url' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["twitter"]; ',
    ],
    'end_getprofiles_twitter_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getcheckissue_joined_at' => [
        'kind' => 'php',
        'code' => 'echo convertTime($getCheckIssue["katilimTarihi"], 2, false); ',
    ],
    'if_getprofiles_location_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["location"] != null) : ',
    ],
    'value_getprofiles_location' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["location"]; ',
    ],
    'end_getprofiles_location_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_minecraft_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["minecraft"] != null) : ',
    ],
    'value_getprofiles_minecraft' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'value_getprofiles_minecraft_primary' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["minecraft"]; ',
    ],
    'end_getprofiles_minecraft_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getprofiles_discord_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($getprofiles["discord"] != null) : ',
    ],
    'value_getprofiles_discord' => [
        'kind' => 'php',
        'code' => 'echo $getprofiles["discord"]; ',
    ],
    'end_getprofiles_discord_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_mvcfragmentvars_title' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_product2\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_product_rowcount_detail' => [
        'kind' => 'php',
        'code' => 'if ($product2->rowCount() > 0) : ',
    ],
    'loop_product_as_getproductss' => [
        'kind' => 'php',
        'code' => 'foreach ($product2 as $getProductss) : ',
    ],
    'value_getproductss_image_id_getproductss_image_type_data_src' => [
        'kind' => 'php',
        'code' => 'echo $getProductss["image_id"] . \'.\' . $getProductss["image_type"]; ',
    ],
    'value_getproducts_categoryslug_result' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["categorySlug"]; ',
    ],
    'value_getproducts_idx_action' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_getproducts_slugx_action' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["slugx"]; ',
    ],
    'end_product_as_getproductss' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_product_rowcount_detail' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_title' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_get_category_get_productid_get_slug' => [
        'kind' => 'php',
        'code' => 'elseif (get("category") && get("productid") && get("slug")) : ',
    ],
    'prepare_mvcfragmentvars_message' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_product_get_products\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_product_rowcount_item' => [
        'kind' => 'php',
        'code' => 'if ($product->rowCount() > 0) : ',
    ],
    'render_product_route_meta' => [
        'kind' => 'php',
        'code' => 'if (is_array($getProducts) && !empty($getProducts[\'urunID\'])) {
    $zonelyProductRouteView = \'product\';
    if (($getProducts[\'productType\'] ?? \'\') === \'minecraft\') {
    $zonelyProductRouteView = [
        1 => \'minecraft\',
        2 => \'skin-affiliation\',
        3 => \'skin\',
        4 => \'cosmetic\',
    ][(int)($getProducts[\'gametype\'] ?? 0)] ?? \'minecraft\';
    } elseif (($getProducts[\'source\'] ?? \'\') === \'packet\') {
        $zonelyProductRouteView = \'packet\';
    }
    echo \'<span hidden data-zonely-product-route-meta data-id=\' . (int)$getProducts[\'urunID\']
        . \' data-view=\' . htmlspecialchars($zonelyProductRouteView, ENT_QUOTES, \'UTF-8\')
        . \'></span>\';
} ',
    ],
    'if_getproducts_producttype_equal_software' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["productType"] == "software") : ',
    ],
    'prepare_productid_pricesummary_productprice_outofstock_decpaymenttalist' => [
        'kind' => 'php',
        'code' => '                    $productId = (int)$getProducts[\'urunID\'];
                    $priceSummary = zonelyShopCalculatePrice(
                        $getProducts[\'price\'] ?? 0,
                        $getProducts[\'discountedPrice\'] ?? 0,
                        $getProducts[\'discountexpiry_at\'] ?? \'\',
                        $productId,
                        $getSettings
                    );
                    $productPrice = (float)$priceSummary[\'final_with_tax\'];
                    $outOfStock = ((int)($getProducts[\'stock\'] ?? -1) !== -1 && (int)($getProducts[\'stock\'] ?? 0) <= 0);

                    $decodeMetaList = static function ($value): array {
                        $decoded = json_decode(str_replace(\'&quot;\', \'"\', (string)$value), true);
                        if (!is_array($decoded)) return [];
                        $result = [];
                        foreach ($decoded as $entry) {
                            if (is_array($entry)) {
                                $item = trim((string)($entry[\'value\'] ?? $entry[\'name\'] ?? \'\'));
                            } else {
                                $item = trim((string)$entry);
                            }
                            if ($item !== \'\') $result[] = $item;
                        }
                        return array_values(array_unique($result));
                    };

                    $versions = $decodeMetaList($getProducts[\'versions\'] ?? \'[]\');
                    $tags = $decodeMetaList($getProducts[\'tags\'] ?? \'[]\');
                    $videos = json_decode(str_replace(\'&quot;\', \'"\', (string)($getProducts[\'videos\'] ?? \'[]\')), true);
                    $videoImages = json_decode(str_replace(\'&quot;\', \'"\', (string)($getProducts[\'videosImage\'] ?? \'[]\')), true);
                    $videos = is_array($videos) ? array_values($videos) : [];
                    $videoImages = is_array($videoImages) ? array_values($videoImages) : [];
                    $videoImageMap = [];
                    foreach ($videoImages as $videoImage) {
                        if (is_array($videoImage) && isset($videoImage[\'id\'])) {
                            $videoImageMap[(string)$videoImage[\'id\']] = (string)($videoImage[\'value\'] ?? \'\');
                        }
                    }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_gallery_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $galleryStmt->execute([$productId]);
                    $galleryImages = $galleryStmt->fetchAll(PDO::FETCH_COLUMN);
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_updates_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $updatesStmt->execute([$productId]);
                    $productUpdates = $updatesStmt->fetchAll(PDO::FETCH_ASSOC);
                    $latestUpdate = $productUpdates[0] ?? [];
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/count_reviews\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $reviewStatsStmt->execute([$productId]);
                    $reviewStats = $reviewStatsStmt->fetch(PDO::FETCH_ASSOC) ?: [\'review_count\' => 0, \'rating_avg\' => 0];
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_reviews_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $reviewsStmt->execute([$productId]);
                    $productReviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/count_productlicenses\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $salesStmt->execute([$productId]);
                    $salesCount = (int)$salesStmt->fetchColumn();
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_download_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $downloadStmt->execute([$productId]);
                    $downloadCount = (int)$downloadStmt->fetchColumn();
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_developer_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $developerStmt->execute([(int)($getProducts[\'developerID\'] ?? 0)]);
                    $developer = $developerStmt->fetch(PDO::FETCH_ASSOC) ?: [];
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_profile_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $profileStmt->execute([(int)($getProducts[\'developerID\'] ?? 0)]);
                    $developerProfile = $profileStmt->fetch(PDO::FETCH_ASSOC) ?: [];
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_related_stmt\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                    $relatedStmt->execute([(int)($getProducts[\'categoryID\'] ?? 0), $productId]);
                    $relatedProducts = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);

                    $viewCookie = \'forkDownloasd-\' . $productId;
                    if (!isset($_COOKIE[$viewCookie])) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/increment_product_views_productprice_outofstock_decpaymenttalist\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                        $getProducts[\'views\'] = (int)($getProducts[\'views\'] ?? 0) + 1;
                        if (!headers_sent()) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/cookies/update_cookie\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                        }
                    }

                    $productImage = \'/Files/Assets/img/store/products/\'
                        . rawurlencode((string)$getProducts[\'urunResim\']) . \'.\'
                        . rawurlencode((string)$getProducts[\'urunType\']);
                    $developerId = (int)($getProducts[\'developerID\'] ?? 0);
                    $developerAvatar = $developerId > 0 ? getUserAvatar($developerId) : \'\';
                    $tabPrefix = \'zl-digital-\' . $productId . \'-\';
                    $ratingAverage = round((float)($reviewStats[\'rating_avg\'] ?? 0), 1);
                    $reviewCount = (int)($reviewStats[\'review_count\'] ?? 0);
                    $digitalViewCount = max(0, (int)($getProducts[\'views\'] ?? 0));
                    $digitalDownloadRate = $digitalViewCount > 0 ? min(100, (int)round(($downloadCount / $digitalViewCount) * 100)) : 0;
                    $digitalSalesRate = $digitalViewCount > 0 ? min(100, (int)round(($salesCount / $digitalViewCount) * 100)) : 0;
                    $digitalRatingRate = min(100, max(0, (int)round(($ratingAverage / 5) * 100)));
            ',
    ],
    'value_productimage_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($productImage, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getproducts_product_name_alt_text' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$getProducts[\'urunIsim\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'text_free_digital_product' => [
        'kind' => 'echo',
        'code' => ' (int)$getProducts[\'paidFreeStatus\'] === 1 ? _(\'Ücretsiz Dijital Ürün\') : _(\'Dijital Ürün\'); ',
    ],
    'if_not_empty_latestupdate_version' => [
        'kind' => 'php',
        'code' => 'if (!empty($latestUpdate[\'version\'])): ',
    ],
    'value_latestupdate_version' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$latestUpdate[\'version\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_latestupdate_version' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_getproducts_categoryslug' => [
        'kind' => 'php',
        'code' => 'if (!empty($getProducts[\'categorySlug\'])): ',
    ],
    'value_getproducts_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)($getProducts[\'name\'] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_getproducts_categoryslug' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_product_name_primary' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$getProducts[\'urunIsim\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_getproducts_title_getproducts_init' => [
        'kind' => 'echo',
        'code' => ' emoji(limitText(strip_tags((string)($getProducts[\'baslik\'] ?? $getProducts[\'init\'] ?? \'\')), 280)); ',
    ],
    'value_getproducts_views_primary' => [
        'kind' => 'echo',
        'code' => ' number_format((int)($getProducts[\'views\'] ?? 0), 0, \',\', \'.\'); ',
    ],
    'value_downloadcount' => [
        'kind' => 'echo',
        'code' => ' number_format($downloadCount, 0, \',\', \'.\'); ',
    ],
    'value_salescount' => [
        'kind' => 'echo',
        'code' => ' number_format($salesCount, 0, \',\', \'.\'); ',
    ],
    'value_ratingaverage' => [
        'kind' => 'echo',
        'code' => ' number_format($ratingAverage, 1, \',\', \'.\'); ',
    ],
    'text_review_count' => [
        'kind' => 'echo',
        'code' => ' sprintf(_(\'%d değerlendirme\'), $reviewCount); ',
    ],
    'if_getproducts_paidfreestatus_equal' => [
        'kind' => 'php',
        'code' => 'if ((int)$getProducts[\'paidFreeStatus\'] === 1): ',
    ],
    'else_getproducts_paidfreestatus_equal' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'if_pricesummary_has_discount' => [
        'kind' => 'php',
        'code' => 'if ($priceSummary[\'has_discount\']): ',
    ],
    'value_pricesummary_original_with_tax' => [
        'kind' => 'echo',
        'code' => ' zonelyShopFormatCredit($priceSummary[\'original_with_tax\']); ',
    ],
    'end_pricesummary_has_discount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_pricesummary_final_with_tax' => [
        'kind' => 'echo',
        'code' => ' zonelyShopFormatCredit($priceSummary[\'final_with_tax\']); ',
    ],
    'if_pricesummary_has_discount_primary' => [
        'kind' => 'php',
        'code' => 'if ($priceSummary[\'has_discount\']): ',
    ],
    'end_pricesummary_has_discount_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_getproducts_paidfreestatus_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_action' => [
        'kind' => 'php',
        'code' => 'if ((int)$getProducts[\'paidFreeStatus\'] !== 1): ',
    ],
    'run_zonelyshoprenderquantitycontrol_state' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'product\', $productId, null, (int)($getProducts[\'stock\'] ?? -1), $outOfStock); ',
    ],
    'if_getproducts_stock_equal_primary' => [
        'kind' => 'php',
        'code' => 'if ((int)($getProducts[\'stock\'] ?? -1) === -1): ',
    ],
    'elseif_outofstock' => [
        'kind' => 'php',
        'code' => 'elseif ($outOfStock): ',
    ],
    'else_getproducts_stock_equal_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_getproducts_stock_primary' => [
        'kind' => 'echo',
        'code' => ' (int)$getProducts[\'stock\']; ',
    ],
    'end_getproducts_stock_equal_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_productid_field_value' => [
        'kind' => 'echo',
        'code' => ' $productId; ',
    ],
    'value_outofstock_css_class' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \' disabled\' : \'\'; ',
    ],
    'value_productid_data_id' => [
        'kind' => 'echo',
        'code' => ' $productId; ',
    ],
    'value_outofstock' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \'data-out-of-stock="1" aria-disabled="true"\' : \'\'; ',
    ],
    'text_stock_or_buy_label' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? _(\'Stokta Yok\') : _(\'Satın Al\'); ',
    ],
    'value_outofstock_primary' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \' disabled\' : \'\'; ',
    ],
    'value_productid' => [
        'kind' => 'echo',
        'code' => ' $productId; ',
    ],
    'value_outofstock_tertiary' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \'data-out-of-stock="1" aria-disabled="true"\' : \'\'; ',
    ],
    'else_getproducts_paidfreestatus_not_equal_action' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_getproducts_downloadurl_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$getProducts[\'downloadURL\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_getproducts_paidfreestatus_not_equal_action' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_tabprefix_target' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'value_tabprefix' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'value_tabprefix_primary' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'value_videos' => [
        'kind' => 'echo',
        'code' => ' count($videos); ',
    ],
    'value_tabprefix_tertiary' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'value_productupdates' => [
        'kind' => 'echo',
        'code' => ' count($productUpdates); ',
    ],
    'value_tabprefix_alternate' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'value_reviewcount' => [
        'kind' => 'echo',
        'code' => ' $reviewCount; ',
    ],
    'value_tabprefix_element_id' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'if_galleryimages' => [
        'kind' => 'php',
        'code' => 'if ($galleryImages): ',
    ],
    'value_galleryimages_data_single' => [
        'kind' => 'echo',
        'code' => ' count($galleryImages) > 1 ? \'0\' : \'1\'; ',
    ],
    'text_product_gallery_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_(\'Ürün galerisi\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'loop_galleryimages_as_galleryindex_galleryimage' => [
        'kind' => 'php',
        'code' => 'foreach ($galleryImages as $galleryIndex => $galleryImage): ',
    ],
    'value_galleryimage_url' => [
        'kind' => 'echo',
        'code' => ' rawurlencode((string)$galleryImage); ',
    ],
    'value_galleryindex_css_class' => [
        'kind' => 'echo',
        'code' => ' $galleryIndex === 0 ? \' is-active\' : \'\'; ',
    ],
    'value_galleryindex_data_about_slide' => [
        'kind' => 'echo',
        'code' => ' $galleryIndex; ',
    ],
    'value_galleryimage_data_src' => [
        'kind' => 'echo',
        'code' => ' rawurlencode((string)$galleryImage); ',
    ],
    'end_galleryimages_as_galleryindex_galleryimage' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'if_count_galleryimages' => [
        'kind' => 'php',
        'code' => 'if (count($galleryImages) > 1): ',
    ],
    'text_previous_image_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_(\'Önceki görsel\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'text_next_image_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(_(\'Sonraki görsel\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_count_galleryimages' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_galleryimages' => [
        'kind' => 'echo',
        'code' => ' count($galleryImages); ',
    ],
    'loop_galleryimages_as_galleryindex_galleryimage_primary' => [
        'kind' => 'php',
        'code' => 'foreach ($galleryImages as $galleryIndex => $galleryImage): ',
    ],
    'value_galleryindex' => [
        'kind' => 'echo',
        'code' => ' $galleryIndex === 0 ? \' is-active\' : \'\'; ',
    ],
    'value_galleryindex_data_about_dot' => [
        'kind' => 'echo',
        'code' => ' $galleryIndex; ',
    ],
    'text_gallery_image_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(sprintf(_(\'%d. görsel\'), $galleryIndex + 1), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_galleryimages_as_galleryindex_galleryimage_primary' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_galleryimages' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'text_product_description_not_found' => [
        'kind' => 'echo',
        'code' => ' $getProducts[\'icerik\'] ?: \'<div class="zl-digital-empty">\' . _(\'Ürün açıklaması bulunamadı.\') . \'</div>\'; ',
    ],
    'if_tags' => [
        'kind' => 'php',
        'code' => 'if ($tags): ',
    ],
    'loop_tags_as_tag' => [
        'kind' => 'php',
        'code' => 'foreach ($tags as $tag): ',
    ],
    'value_tag' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($tag, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_tags_as_tag' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_tags' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_tabprefix_detail' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'text_not_specified' => [
        'kind' => 'echo',
        'code' => ' $getProducts[\'gamemodes\'] ?: _(\'Belirtilmemiş\'); ',
    ],
    'text_not_specified_primary' => [
        'kind' => 'echo',
        'code' => ' $getProducts[\'fork\'] ?: _(\'Belirtilmemiş\'); ',
    ],
    'if_versions_foreach_versions_as_version' => [
        'kind' => 'php',
        'code' => 'if ($versions): foreach ($versions as $version): ',
    ],
    'value_version' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($version, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'server_logic_alternate' => [
        'kind' => 'php',
        'code' => 'endforeach;
                                                                                                                                                                                                                        else: ',
    ],
    'end_getproducts_producttype_equal_software' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'text_extra_requirement_information_not_found' => [
        'kind' => 'echo',
        'code' => ' $getProducts[\'entry\'] ?: \'<div class="zl-digital-empty">\' . _(\'Ek gereksinim bilgisi bulunamadı.\') . \'</div>\'; ',
    ],
    'value_tabprefix_item' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'if_videos' => [
        'kind' => 'php',
        'code' => 'if ($videos): ',
    ],
    'loop_videos_as_video' => [
        'kind' => 'php',
        'code' => 'foreach ($videos as $video): ',
    ],
    'prepare_videoid_videourl_videocover' => [
        'kind' => 'php',
        'code' => '                                                $videoId = is_array($video) ? (string)($video[\'id\'] ?? \'\') : \'\';
                                                $videoUrl = is_array($video) ? (string)($video[\'value\'] ?? \'\') : \'\';
                                                $videoCover = $videoImageMap[$videoId] ?? \'\';
                                                if ($videoUrl === \'\') continue;
                                                ',
    ],
    'value_videourl_url' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($videoUrl, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_videocover' => [
        'kind' => 'echo',
        'code' => ' $videoCover !== \'\' ? \'background-image:url(\\\'\' . htmlspecialchars($videoCover, ENT_QUOTES, \'UTF-8\') . \'\\\')\' : \'\'; ',
    ],
    'end_videos_as_video' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_videos' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_videos' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_tabprefix_state' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'if_productupdates' => [
        'kind' => 'php',
        'code' => 'if ($productUpdates): ',
    ],
    'loop_productupdates_as_update' => [
        'kind' => 'php',
        'code' => 'foreach ($productUpdates as $update): ',
    ],
    'value_update_version_update_version' => [
        'kind' => 'echo',
        'code' => ' !empty($update[\'version\']) ? \' · v\' . htmlspecialchars((string)$update[\'version\'], ENT_QUOTES, \'UTF-8\') : \'\'; ',
    ],
    'value_update_created_kick_update_created_kick' => [
        'kind' => 'echo',
        'code' => ' !empty($update[\'created_at\']) ? convertTime($update[\'created_at\'], 2) : \'\'; ',
    ],
    'value_update_content' => [
        'kind' => 'echo',
        'code' => ' $update[\'content\'] ?? \'\'; ',
    ],
    'value_update_downloads' => [
        'kind' => 'echo',
        'code' => ' number_format((int)($update[\'downloads\'] ?? 0), 0, \',\', \'.\'); ',
    ],
    'end_productupdates_as_update' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_productupdates' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_productupdates' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_tabprefix_content' => [
        'kind' => 'echo',
        'code' => ' $tabPrefix; ',
    ],
    'if_productreviews' => [
        'kind' => 'php',
        'code' => 'if ($productReviews): ',
    ],
    'loop_productreviews_as_review' => [
        'kind' => 'php',
        'code' => 'foreach ($productReviews as $review): ',
    ],
    'prepare_reviewuserid_reviewrating_reviewcontent' => [
        'kind' => 'php',
        'code' => '                                                $reviewUserId = (int)($review[\'userid\'] ?? $review[\'author_id\'] ?? 0);
                                                $reviewRating = max(0, min(5, (int)($review[\'rating\'] ?? 0)));
                                                $reviewContent = (string)($review[\'content\'] ?? $review[\'comment\'] ?? $review[\'message\'] ?? \'\');
                                                ',
    ],
    'value_reviewuserid_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars(getUserAvatar($reviewUserId), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_reviewuserid' => [
        'kind' => 'echo',
        'code' => ' getUserProfileLinkTwo($reviewUserId); ',
    ],
    'value_reviewrating' => [
        'kind' => 'echo',
        'code' => ' str_repeat(\'★\', $reviewRating) . str_repeat(\'☆\', 5 - $reviewRating); ',
    ],
    'value_review_created_kick_review_created_kick' => [
        'kind' => 'echo',
        'code' => ' !empty($review[\'created_at\']) ? convertTime($review[\'created_at\'], 2) : \'\'; ',
    ],
    'value_reviewcontent' => [
        'kind' => 'echo',
        'code' => ' emoji($reviewContent); ',
    ],
    'end_productreviews_as_review' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_productreviews' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_productreviews' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_developeravatar_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($developerAvatar !== \'\'): ',
    ],
    'value_developeravatar_data_src' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($developerAvatar, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_developeravatar_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'text_unknown' => [
        'kind' => 'echo',
        'code' => ' $developerId > 0 ? getUserProfileLinkTwo($developerId) : _(\'Bilinmiyor\'); ',
    ],
    'text_participation' => [
        'kind' => 'echo',
        'code' => ' !empty($developer[\'created_at\']) ? _(\'Katılım\') . \': \' . convertTime($developer[\'created_at\'], 2, false) : \'\'; ',
    ],
    'if_not_empty_developerprofile_minecraft' => [
        'kind' => 'php',
        'code' => 'if (!empty($developerProfile[\'minecraft\'])): ',
    ],
    'value_developerprofile_minecraft' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$developerProfile[\'minecraft\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_developerprofile_minecraft' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_developerprofile_location' => [
        'kind' => 'php',
        'code' => 'if (!empty($developerProfile[\'location\'])): ',
    ],
    'value_developerprofile_location' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$developerProfile[\'location\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_developerprofile_location' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_developerprofile_discord' => [
        'kind' => 'php',
        'code' => 'if (!empty($developerProfile[\'discord\'])): ',
    ],
    'value_developerprofile_discord' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$developerProfile[\'discord\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'end_not_empty_developerprofile_discord' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_getproducts_ossta_primary' => [
        'kind' => 'echo',
        'code' => ' convertTime($getProducts[\'ossta\'], 2); ',
    ],
    'text_none_primary' => [
        'kind' => 'echo',
        'code' => ' !empty($latestUpdate[\'created_at\']) ? convertTime($latestUpdate[\'created_at\'], 2) : _(\'Yok\'); ',
    ],
    'value_latestupdate_version_latestupdate_version' => [
        'kind' => 'echo',
        'code' => ' !empty($latestUpdate[\'version\']) ? \'v\' . htmlspecialchars((string)$latestUpdate[\'version\'], ENT_QUOTES, \'UTF-8\') : \'-\'; ',
    ],
    'value_digitaldownloadrate' => [
        'kind' => 'echo',
        'code' => ' $digitalDownloadRate ',
    ],
    'value_digitaldownloadrate_primary' => [
        'kind' => 'echo',
        'code' => ' $digitalDownloadRate ',
    ],
    'value_digitalsalesrate' => [
        'kind' => 'echo',
        'code' => ' $digitalSalesRate ',
    ],
    'value_digitalsalesrate_primary' => [
        'kind' => 'echo',
        'code' => ' $digitalSalesRate ',
    ],
    'value_ratingaverage_primary' => [
        'kind' => 'echo',
        'code' => ' number_format($ratingAverage, 1, \',\', \'.\') ',
    ],
    'value_digitalratingrate' => [
        'kind' => 'echo',
        'code' => ' $digitalRatingRate ',
    ],
    'value_digitalratingrate_primary' => [
        'kind' => 'echo',
        'code' => ' $digitalRatingRate ',
    ],
    'value_ratingaverage_tertiary' => [
        'kind' => 'echo',
        'code' => ' number_format($ratingAverage, 1, \',\', \'.\') ',
    ],
    'text_review_count_primary' => [
        'kind' => 'echo',
        'code' => ' sprintf(_(\'%d değerlendirme\'), $reviewCount); ',
    ],
    'if_relatedproducts' => [
        'kind' => 'php',
        'code' => 'if ($relatedProducts): ',
    ],
    'loop_relatedproducts_as_related' => [
        'kind' => 'php',
        'code' => 'foreach ($relatedProducts as $related): ',
    ],
    'value_related_categoryslug_url' => [
        'kind' => 'echo',
        'code' => ' rawurlencode((string)$related[\'categorySlug\']); ',
    ],
    'value_related_id_url' => [
        'kind' => 'echo',
        'code' => ' (int)$related[\'id\']; ',
    ],
    'value_related_slug_url' => [
        'kind' => 'echo',
        'code' => ' rawurlencode((string)$related[\'slug\']); ',
    ],
    'value_related_image_id_data_src' => [
        'kind' => 'echo',
        'code' => ' rawurlencode((string)$related[\'image_id\']); ',
    ],
    'value_related_image_type_data_src' => [
        'kind' => 'echo',
        'code' => ' rawurlencode((string)$related[\'image_type\']); ',
    ],
    'value_related_name' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars((string)$related[\'name\'], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_related_details' => [
        'kind' => 'echo',
        'code' => ' emoji(limitText(strip_tags((string)$related[\'details\']), 42)); ',
    ],
    'end_relatedproducts_as_related' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_relatedproducts' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_product_rowcount_item' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'prepare_plugindata_featuresdata_columncount' => [
        'kind' => 'php',
        'code' => '                                $pluginData = json_decode($getProducts["plugin_data"], true);
                                $pluginData = is_array($pluginData) ? array_values($pluginData) : [];

                                $featuresData = zonelyShopNormalizeComparisonFeatures(
                                    $getProducts["plugin_features"] ?? []
                                );

                                $columnCount = count($pluginData);
                                foreach ($featuresData as $featureRow) {
                                    if (!empty($featureRow[\'values\']) && is_array($featureRow[\'values\'])) {
                                        $columnCount = max($columnCount, count($featureRow[\'values\']));
                                    }
                                }

                                ',
    ],
    'if_not_empty_plugindata' => [
        'kind' => 'php',
        'code' => 'if (!empty($pluginData)): ',
    ],
    'value_columncount_data_columns' => [
        'kind' => 'echo',
        'code' => ' (int)$columnCount ',
    ],
    'value_columncount' => [
        'kind' => 'echo',
        'code' => ' (int)$columnCount ',
    ],
    'loop_for_items' => [
        'kind' => 'php',
        'code' => 'for ($variantIndex = 0; $variantIndex < $columnCount; $variantIndex++): ',
    ],
    'if_not_has_plugindata_variantindex_not_is_array_plugindata' => [
        'kind' => 'php',
        'code' => 'if (!isset($pluginData[$variantIndex]) || !is_array($pluginData[$variantIndex])): ',
    ],
    'server_logic_detail' => [
        'kind' => 'php',
        'code' => 'continue; ',
    ],
    'end_not_has_plugindata_variantindex_not_is_array_plugindata' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'prepare_pd_price_discounted_discountexpiry_discounttype_stocktype' => [
        'kind' => 'php',
        'code' => '                                                $pd = $pluginData[$variantIndex];
                                                $price = max(0, (float) ($pd[\'price\'] ?? 0));
                                                $discounted = max(0, (float) ($pd[\'discounted_price\'] ?? 0));
                                                $discountExpiry = $pd[\'discount_expiry\'] ?? \'\';
                                                $discountType = (string) ($pd[\'discount_type\'] ?? \'none\');
                                                $stockType = (string) ($pd[\'stock_type\'] ?? \'unlimited\');
                                                $stock = $stockType === \'limited\' ? max(0, (int) ($pd[\'stock\'] ?? 0)) : -1;
                                                $order = $pd[\'order\'] ?? null;
                                                $itemDiscountPrice = $discountType !== \'none\' ? $discounted : 0;
                                                $priceSummary = zonelyShopCalculatePrice(
                                                    $price,
                                                    $itemDiscountPrice,
                                                    $discountExpiry,
                                                    $getProducts[\'idx\'] ?? $getProducts[\'urunID\'],
                                                    $getSettings,
                                                    $order
                                                );
                                                $outOfStock = $stockType === \'limited\' && $stock <= 0;
                                                $variantName = trim((string)($pd[\'name\'] ?? \'\'));
                                                $variantDetails = trim(strip_tags((string)($pd[\'details\'] ?? \'\')));
                                                ',
    ],
    'value_getproducts_product_id_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)$getProducts["urunID"], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_pd_order_field_value' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($pd["order"] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_pd_image_tertiary' => [
        'kind' => 'php',
        'code' => 'echo filteredContent($pd["image"] ?? \'\'); ',
    ],
    'value_variantname_alt_text' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($variantName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_variantdetails_css_class' => [
        'kind' => 'echo',
        'code' => ' $variantDetails !== \'\' ? \' has-tooltip zonely-shop-css-tooltip\' : \'\' ',
    ],
    'value_variantdetails_variantname' => [
        'kind' => 'echo',
        'code' => ' $variantDetails !== \'\' ? \'data-tooltip="\' . htmlspecialchars($variantDetails, ENT_QUOTES, \'UTF-8\') . \'" tabindex="0" aria-label="\' . htmlspecialchars($variantName . \': \' . $variantDetails, ENT_QUOTES, \'UTF-8\') . \'"\' : \'tabindex="-1"\' ',
    ],
    'value_variantname' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars($variantName, ENT_QUOTES, \'UTF-8\'); ',
    ],
    'if_variantdetails_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($variantDetails !== \'\'): ',
    ],
    'end_variantdetails_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelyshoprenderquantitycontrol_content' => [
        'kind' => 'php',
        'code' => 'zonelyShopRenderQuantityControl(\'minecraft\', $getProducts["urunID"], $pd["order"] ?? null, $stock, $outOfStock); ',
    ],
    'if_pricesummary_has_discount_tertiary' => [
        'kind' => 'php',
        'code' => 'if ($priceSummary[\'has_discount\']): ',
    ],
    'value_pricesummary_original_with_tax_primary' => [
        'kind' => 'echo',
        'code' => ' zonelyShopFormatCredit($priceSummary[\'original_with_tax\']) ',
    ],
    'end_pricesummary_has_discount_tertiary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_pricesummary_final_with_tax_primary' => [
        'kind' => 'echo',
        'code' => ' zonelyShopFormatCredit($priceSummary[\'final_with_tax\']) ',
    ],
    'value_outofstock_alternate' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \'disabled aria-disabled="true" data-out-of-stock="1"\' : \'\' ',
    ],
    'value_getproducts_product_id_item' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)$getProducts["urunID"], ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_pd_order' => [
        'kind' => 'php',
        'code' => 'echo htmlspecialchars((string)($pd["order"] ?? \'\'), ENT_QUOTES, \'UTF-8\'); ',
    ],
    'value_outofstock_detail' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \'disabled aria-disabled="true" data-out-of-stock="1"\' : \'\' ',
    ],
    'end_for_items' => [
        'kind' => 'php',
        'code' => 'endfor; ',
    ],
    'else_not_empty_plugindata' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_not_empty_plugindata' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_not_empty_featuresdata_columncount' => [
        'kind' => 'php',
        'code' => 'if (!empty($featuresData) && $columnCount > 0): ',
    ],
    'value_columncount_primary' => [
        'kind' => 'echo',
        'code' => ' (int)$columnCount ',
    ],
    'value_columncount_tertiary' => [
        'kind' => 'echo',
        'code' => ' (int)$columnCount ',
    ],
    'loop_for_items_primary' => [
        'kind' => 'php',
        'code' => 'for ($i = 0; $i < $columnCount; $i++): ',
    ],
    'prepare_columnname' => [
        'kind' => 'php',
        'code' => '                                                $columnName = trim((string)($pluginData[$i][\'name\'] ?? \'\'));
                                                if ($columnName === \'\') {
                                                    $columnName = _(\'Ürün\') . \' \' . ($i + 1);
                                                }
                                                ',
    ],
    'value_columnname' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($columnName, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_for_items_primary' => [
        'kind' => 'php',
        'code' => 'endfor; ',
    ],
    'loop_featuresdata_as_feature' => [
        'kind' => 'php',
        'code' => 'foreach ($featuresData as $feature): ',
    ],
    'prepare_fname_desc' => [
        'kind' => 'php',
        'code' => '                                                $fname = filteredContent($feature["name"] ?? \'\');
                                                $desc = $feature["description"] ?? $feature["desc"] ?? $feature["detail"] ?? \'\';
                                                $desc = is_string($desc) ? trim(strip_tags($desc)) : \'\';
                                                ',
    ],
    'value_fname' => [
        'kind' => 'echo',
        'code' => ' $fname ',
    ],
    'if_desc_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($desc !== \'\'): ',
    ],
    'value_desc_data_tooltip' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($desc, ENT_QUOTES, \'UTF-8\') ',
    ],
    'value_desc_aria_label' => [
        'kind' => 'echo',
        'code' => ' htmlspecialchars($desc, ENT_QUOTES, \'UTF-8\') ',
    ],
    'end_desc_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'loop_for_items_tertiary' => [
        'kind' => 'php',
        'code' => 'for ($i = 0; $i < $columnCount; $i++): ',
    ],
    'prepare_value_symbol_textvalue_ispositive' => [
        'kind' => 'php',
        'code' => '                                                    $value = $feature["values"][$i] ?? \'\';
                                                    $value = is_scalar($value) ? trim((string)$value) : \'\';
                                                    $symbol = substr($value, 0, 1);
                                                    $isPositive = ($symbol === \'+\');
                                                    $isNegative = ($symbol === \'-\');
                                                    $textValue = ($isPositive || $isNegative) ? trim(substr($value, 1)) : $value;
                                                    ',
    ],
    'if_ispositive' => [
        'kind' => 'php',
        'code' => 'if ($isPositive): ',
    ],
    'elseif_isnegative' => [
        'kind' => 'php',
        'code' => 'elseif ($isNegative): ',
    ],
    'end_ispositive' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_textvalue_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($textValue !== \'\'): ',
    ],
    'value_textvalue' => [
        'kind' => 'echo',
        'code' => ' filteredContent($textValue) ',
    ],
    'end_textvalue_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_for_items_tertiary' => [
        'kind' => 'php',
        'code' => 'endfor; ',
    ],
    'end_featuresdata_as_feature' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'elseif_empty_featuresdata' => [
        'kind' => 'php',
        'code' => 'elseif (empty($featuresData)): ',
    ],
    'end_not_empty_featuresdata_columncount' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_product_rowcount_item' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_message' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_tertiary' => [
        'kind' => 'php',
        'code' => 'load("/shop"); ',
    ],
    'end_prepare_mvcfragmentvars_message' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_link' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'run_load_alternate' => [
        'kind' => 'php',
        'code' => 'load("/404"); ',
    ],
    'end_prepare_mvcfragmentvars_link' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'else_prepare_mvcfragmentvars_footer' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'prepare_mvcfragmentvars_status' => [
        'kind' => 'php',
        'code' => 'if (!function_exists(\'mvc_fragment\')) { require_once __ROOT__ . \'/Files/Src/MVC/bootstrap.php\'; }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_listeners_prepare_status\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);
',
    ],
    'if_listeners_rowcount_alternate' => [
        'kind' => 'php',
        'code' => 'if ($listeners->rowCount() > 0) : ',
    ],
    'loop_listeners_as_listenerslist_alternate' => [
        'kind' => 'php',
        'code' => 'foreach ($listeners as $listenersList): ',
    ],
    'value_listenerslist_slug_alternate' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["slug"]; ',
    ],
    'value_listenerslist_name_alternate' => [
        'kind' => 'php',
        'code' => 'echo $listenersList["name"]; ',
    ],
    'prepare_mvcfragmentvars_pricesummary_discountedpricecheck_globaldiscountscheck_origbaseprice' => [
        'kind' => 'php',
        'code' => '$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.shop/data/load_product_discountedpricecheck_globaldiscountscheck_origbaseprice\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

                                $product->execute([\':catid\' => $listenersList["id"]]);

                                if ($product->rowCount() > 0) {
                                    foreach ($product as $getProducts) {
                                        $priceSummary = zonelyShopCalculatePrice(
                                            $getProducts[\'price\'] ?? 0,
                                            $getProducts[\'discountedPrice\'] ?? 0,
                                            $getProducts[\'discountexpiry_at\'] ?? \'\',
                                            $getProducts[\'idx\'] ?? $getProducts[\'urunID\'],
                                            $getSettings
                                        );
                                        $discountedPriceCheck = $priceSummary[\'product_discount_active\'];
                                        $globaldiscountsCheck = $priceSummary[\'global_discount_active\'];
                                        $origBasePrice = $priceSummary[\'base\'];
                                        $baseNewPrice = $priceSummary[\'final_base\'];
                                        $origPriceWithTax = $priceSummary[\'original_with_tax\'];
                                        $newPriceWithTax = $priceSummary[\'final_with_tax\'];
                                        $outOfStock = ((int) ($getProducts[\'stock\'] ?? -1) !== -1 && (int) ($getProducts[\'stock\'] ?? 0) <= 0);
                                ',
    ],
    'value_getproducts_image_idx_getproducts_image_typex' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["image_idx"] . \'.\' . $getProducts["image_typex"]; ',
    ],
    'value_getproducts_namex_tertiary' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["namex"]; ',
    ],
    'value_getproducts_details_item' => [
        'kind' => 'php',
        'code' => 'echo emoji(limitText(strip_tags($getProducts["details"]), 50)); ',
    ],
    'if_getproducts_stock_not_equal_getproducts_stock_equal' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["stock"] != -1 && $getProducts["stock"] == 0): ',
    ],
    'end_getproducts_stock_not_equal_getproducts_stock_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_discountedpricecheck_globaldiscountscheck' => [
        'kind' => 'php',
        'code' => 'if ($discountedPriceCheck || $globaldiscountsCheck): ',
    ],
    'value_origpricewithtax' => [
        'kind' => 'php',
        'code' => 'echo zonelyShopFormatCredit($origPriceWithTax); ',
    ],
    'value_newpricewithtax' => [
        'kind' => 'php',
        'code' => 'echo zonelyShopFormatCredit($newPriceWithTax); ',
    ],
    'else_discountedpricecheck_globaldiscountscheck' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_origpricewithtax_primary' => [
        'kind' => 'php',
        'code' => 'echo zonelyShopFormatCredit($origPriceWithTax); ',
    ],
    'end_discountedpricecheck_globaldiscountscheck' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_getproducts_paidfreestatus_not_equal_result' => [
        'kind' => 'php',
        'code' => 'if ($getProducts["paidFreeStatus"] != 1): ',
    ],
    'value_outofstock_item' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \' disabled\' : \'\' ',
    ],
    'value_getproducts_idx_data_id' => [
        'kind' => 'php',
        'code' => 'echo $getProducts["idx"]; ',
    ],
    'value_outofstock_state' => [
        'kind' => 'echo',
        'code' => ' $outOfStock ? \'data-out-of-stock="1" aria-disabled="true"\' : \'\' ',
    ],
    'else_getproducts_paidfreestatus_not_equal_result' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'end_getproducts_paidfreestatus_not_equal_result' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'server_logic_item' => [
        'kind' => 'php',
        'code' => '                                    }
                                }
                                ',
    ],
    'end_listeners_as_listenerslist_alternate' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'else_listeners_rowcount_alternate' => [
        'kind' => 'php',
        'code' => 'else : ',
    ],
    'end_listeners_rowcount_alternate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_prepare_mvcfragmentvars_status' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
];
