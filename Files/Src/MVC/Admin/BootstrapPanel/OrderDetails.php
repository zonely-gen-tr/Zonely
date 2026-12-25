<?php

if (!function_exists('ov_e')) {
    function ov_e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('ov_price')) {
    function ov_price($value): string
    {
        if (function_exists('formatPriceAdmin')) {
            return formatPriceAdmin((float) $value);
        }
        if (function_exists('formatPrice')) {
            return formatPrice((float) $value);
        }
        return number_format((float) $value, 2, '.', ',');
    }
}

if (!function_exists('ov_time')) {
    function ov_time($value): string
    {
        if (!$value) {
            return '-';
        }
        if (function_exists('convertTime')) {
            return convertTime($value, 2, true);
        }
        return ov_e($value);
    }
}

if (!function_exists('ov_status_badge')) {
    function ov_status_badge(array $order): string
    {
        $suspend = (int) ($order['suspendStatus'] ?? 0);
        if ($suspend > 0) {
            return '<span class="badge badge-light-warning">' . \mvc_translate('Askıda') . '</span>';
        }
        return '<span class="badge badge-light-success">' . \mvc_translate('Başarılı') . '</span>';
    }
}

if (!function_exists('ov_json_array')) {
    function ov_json_array($raw): array
    {
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}

if (!function_exists('ov_table_exists')) {
    function ov_table_exists(PDO $pdo, string $table): bool
    {
        static $cache = [];

        if (array_key_exists($table, $cache)) {
            return $cache[$table];
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
            return $cache[$table] = false;
        }

        try {
            $stmt = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($table));
            return $cache[$table] = (bool) ($stmt && $stmt->fetchColumn());
        } catch (Throwable $e) {
            return $cache[$table] = false;
        }
    }
}

if (!function_exists('ov_purchase_answer')) {
    function ov_purchase_answer($answer): array
    {
        if (is_array($answer)) {
            $url = trim((string) ($answer['url'] ?? ''));
            $name = trim((string) ($answer['name'] ?? ''));
            return ['text' => $name !== '' ? $name : ($url !== '' ? basename($url) : '-'), 'url' => $url];
        }
        if (is_bool($answer))
            return ['text' => $answer ? \mvc_translate('Evet') : \mvc_translate('Hayır'), 'url' => ''];
        $value = trim((string) $answer);
        return ['text' => $value !== '' ? $value : '-', 'url' => ''];
    }
}

if (!function_exists('ov_purchase_variant_value')) {
    function ov_purchase_variant_value(array $variant): string
    {
        $value = trim((string) ($variant['option_name'] ?? $variant['option_value'] ?? $variant['value'] ?? ''));
        return $value !== '' ? $value : '-';
    }
}

if (!function_exists('ov_apply_purchase_snapshot_pricing')) {
    function ov_apply_purchase_snapshot_pricing(array $pricing, array $snapshot): array
    {
        $recorded = isset($snapshot['pricing']) && is_array($snapshot['pricing']) ? $snapshot['pricing'] : [];
        if (!$recorded)
            return $pricing;

        $base = round(max(0, (float) ($recorded['product_base_unit'] ?? 0) + (float) ($recorded['modifier_unit'] ?? 0)), 2);
        $subtotalBeforeCoupon = round(max(0, (float) ($recorded['subtotal_before_coupon_unit'] ?? $base)), 2);
        $coupon = round(max(0, (float) ($recorded['coupon_amount_unit'] ?? 0)), 2);
        $net = round(max(0, $subtotalBeforeCoupon - $coupon), 2);
        $tax = round(max(0, (float) ($recorded['tax_unit'] ?? 0)), 2);
        $paid = round(max(0, (float) ($recorded['unit_total'] ?? ($net + $tax))), 2);
        $discount = round(max(0, $base - $net), 2);

        $pricing['base_price'] = $base;
        $pricing['net_price'] = $net;
        $pricing['discount_amount'] = $discount;
        $pricing['discount_rate'] = $base > 0 ? round(($discount / $base) * 100, 2) : 0.0;
        $pricing['discount_label'] = $coupon > 0 ? \mvc_translate('Kupon ve Diğer İndirimler') : \mvc_translate('Uygulanan İndirim');
        $pricing['tax_rate'] = round(max(0, (float) ($recorded['tax_rate'] ?? 0)), 2);
        $pricing['tax_amount'] = $tax;
        $pricing['paid_total'] = $paid;
        $pricing['net_cost'] = round(max(0, $paid - (float) ($pricing['bonus_amount'] ?? 0)), 2);
        $pricing['has_recorded_price'] = true;
        return $pricing;
    }
}

if (!function_exists('ov_selected_product_from_payload')) {
    function ov_selected_product_from_payload(array $order): array
    {
        $productName = trim((string) ($order['product_name'] ?? $order['name'] ?? $order['productName'] ?? '-'));
        $categoryName = trim((string) ($order['category_name'] ?? $order['categoryName'] ?? ''));
        $basePrice = null;
        $discountedPrice = 0.0;
        $discountExpiry = '';
        $discountType = 'none';

        $productType = (string) ($order['productType'] ?? '');
        $gameType = (int) ($order['gametype'] ?? 0);
        $subOrder = (string) ($order['product_license_minecraft'] ?? $order['subOrder'] ?? $order['minecraft'] ?? '');

        $applySelectedItem = static function (array $selected) use (&$basePrice, &$discountedPrice, &$discountExpiry, &$discountType): void {
            $basePrice = (float) ($selected['price'] ?? $selected['base_price'] ?? 0);
            $discountedPrice = (float) ($selected['discounted_price'] ?? $selected['discountedPrice'] ?? $selected['sale_price'] ?? 0);
            $discountExpiry = (string) ($selected['discount_expiry'] ?? $selected['discountexpiry_at'] ?? $selected['discountExpiry'] ?? '');
            $discountType = (string) ($selected['discount_type'] ?? $selected['discountType'] ?? ($discountedPrice > 0 ? 'unlimited' : 'none'));
        };

        if ($productType === 'minecraft') {
            if ($gameType === 1) {
                $items = ov_json_array($order['plugin_data'] ?? '');
                $selected = null;
                foreach ($items as $item) {
                    if (is_array($item) && isset($item['order']) && (string) $item['order'] === $subOrder) {
                        $selected = $item;
                        break;
                    }
                }
                if (!$selected && isset($items[0]) && is_array($items[0])) {
                    $selected = $items[0];
                }
                if (is_array($selected)) {
                    $productName = trim((string) ($selected['name'] ?? $productName));
                    $categoryName = trim((string) ($selected['category'] ?? $selected['category_name'] ?? $selected['group'] ?? $categoryName));
                    $applySelectedItem($selected);
                }
            } elseif ($gameType === 2 || $gameType === 3) {
                $items = ov_json_array($order['skin_data'] ?? '');
                $selected = isset($items[0]) && is_array($items[0]) ? $items[0] : null;
                if (is_array($selected)) {
                    if ($gameType === 3 && !empty($selected['mcname'])) {
                        $productName = trim((string) $selected['mcname']) . ' Skini';
                    } else {
                        $productName = trim((string) ($selected['name'] ?? $productName));
                    }
                    $categoryName = trim((string) ($selected['category'] ?? $selected['category_name'] ?? $selected['group'] ?? $categoryName));
                    $applySelectedItem($selected);
                }
            } elseif ($gameType === 4) {
                $items = ov_json_array($order['cosmetic_data'] ?? '');
                $selected = isset($items[0]) && is_array($items[0]) ? $items[0] : null;
                if (is_array($selected)) {
                    $productName = trim((string) ($selected['name'] ?? $productName));
                    if ($productName === '' && !empty($selected['cosmetic_type'])) {
                        $productName = ucfirst((string) $selected['cosmetic_type']) . ' Kozmetiği';
                    }
                    $categoryName = trim((string) ($selected['category'] ?? $selected['category_name'] ?? $selected['group'] ?? $categoryName));
                    $applySelectedItem($selected);
                }
            }
        }

        if ($basePrice === null || $basePrice <= 0) {
            $basePrice = max(0, (float) ($order['price'] ?? 0));
            $discountedPrice = max(0, (float) ($order['discountedPrice'] ?? $order['discounted_price'] ?? 0));
            $discountExpiry = (string) ($order['discountexpiry_at'] ?? $order['discount_expiry'] ?? '');
            $discountType = (string) ($order['discountType'] ?? $order['discount_type'] ?? ($discountedPrice > 0 ? 'unlimited' : 'none'));
        }

        if ($categoryName === '') {
            $categoryName = trim((string) ($order['category'] ?? $order['categoryTitle'] ?? '-'));
        }

        return [
            'name' => $productName !== '' ? $productName : '-',
            'category' => $categoryName !== '' ? $categoryName : '-',
            'base_price' => round(max(0, (float) $basePrice), 2),
            'discounted_price' => round(max(0, (float) $discountedPrice), 2),
            'discount_expiry' => $discountExpiry,
            'discount_type' => $discountType,
            'order' => $subOrder !== '' && is_numeric($subOrder) ? (int) $subOrder : null,
        ];
    }
}

if (!function_exists('ov_try_category_lookup')) {
    function ov_try_category_lookup(PDO $pdo, array $order, string $fallback): string
    {
        if ($fallback !== '-' && trim($fallback) !== '') {
            return $fallback;
        }

        $candidateColumns = ['categoryid', 'categoryID', 'category_id', 'productCategory', 'productCategoryID', 'category'];
        $categoryId = null;
        foreach ($candidateColumns as $column) {
            if (isset($order[$column]) && is_numeric($order[$column]) && (int) $order[$column] > 0) {
                $categoryId = (int) $order[$column];
                break;
            }
        }

        if (!$categoryId) {
            return $fallback;
        }

        $tables = ['productcategories', 'productcategory', 'categories', 'product_categories'];
        foreach ($tables as $table) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE id = ? LIMIT 1");
                $stmt->execute([$categoryId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$row) {
                    continue;
                }
                foreach (['name', 'title', 'category', 'slug'] as $nameColumn) {
                    if (!empty($row[$nameColumn])) {
                        return (string) $row[$nameColumn];
                    }
                }
            } catch (Throwable $e) {
                continue;
            }
        }

        return $fallback;
    }
}

if (!function_exists('ov_date_active_at')) {
    function ov_date_active_at($expiry, int $timestamp): bool
    {
        $expiry = trim((string) $expiry);
        if ($expiry === '' || $expiry === '1000-01-01 00:00:00') {
            return true;
        }
        $expiryTimestamp = strtotime($expiry);
        return $expiryTimestamp !== false && $expiryTimestamp >= $timestamp;
    }
}

if (!function_exists('ov_global_discount_applies')) {
    function ov_global_discount_applies($raw, int $productId, $order = null): bool
    {
        $raw = trim((string) $raw);
        if ($raw === '0') {
            return true;
        }
        if ($raw === '') {
            return false;
        }

        $wantedOrder = is_numeric($order) ? (int) $order : null;
        $matches = static function ($id, $itemOrder = null) use ($productId, $wantedOrder): bool {
            if (!is_numeric($id) || (int) $id !== $productId) {
                return false;
            }
            $itemOrder = is_numeric($itemOrder) ? (int) $itemOrder : null;
            return $itemOrder === null || $wantedOrder === null || $itemOrder === $wantedOrder;
        };

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $found = false;
            $walk = static function ($node) use (&$walk, &$found, $matches): void {
                if ($found) {
                    return;
                }
                if (!is_array($node)) {
                    if ($matches($node, null)) {
                        $found = true;
                    }
                    return;
                }

                $id = $node['product_id'] ?? $node['id'] ?? null;
                if ($id !== null && $matches($id, $node['order'] ?? null)) {
                    $found = true;
                    return;
                }
                foreach ($node as $child) {
                    $walk($child);
                    if ($found) {
                        return;
                    }
                }
            };
            $walk($decoded);
            return $found;
        }

        foreach (preg_split('/\s*,\s*/', $raw, -1, PREG_SPLIT_NO_EMPTY) as $id) {
            if ($matches($id, null)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('ov_campaign_price_at')) {
    function ov_campaign_price_at(PDO $pdo, array $order, float $basePrice): array
    {
        $empty = ['active' => false, 'rate' => 0.0, 'price' => 0.0, 'id' => 0];
        if ($basePrice <= 0) {
            return $empty;
        }

        $timestamp = strtotime((string) ($order['order_created_at'] ?? $order['created_at'] ?? ''));
        if ($timestamp === false) {
            return $empty;
        }

        $days = [
            'Monday' => \mvc_translate('Pazartesi'),
            'Tuesday' => \mvc_translate('Salı'),
            'Wednesday' => \mvc_translate('Çarşamba'),
            'Thursday' => \mvc_translate('Perşembe'),
            'Friday' => \mvc_translate('Cuma'),
            'Saturday' => \mvc_translate('Cumartesi'),
            'Sunday' => \mvc_translate('Pazar'),
        ];
        $week = $days[date('l', $timestamp)] ?? date('l', $timestamp);
        $time = date('H:i', $timestamp);
        $productId = (int) ($order['product_id'] ?? $order['product_license_product_id'] ?? $order['productid'] ?? 0);
        $wantedOrder = $order['product_license_minecraft'] ?? $order['subOrder'] ?? null;
        $wantedOrder = is_numeric($wantedOrder) ? (int) $wantedOrder : null;

        try {
            $stmt = $pdo->prepare('SELECT id, dataJson, selection_mode, start_date, end_date FROM campaings WHERE week = ? ORDER BY id DESC');
            $stmt->execute([$week]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return $empty;
        }

        foreach ($rows as $row) {
            $start = substr(trim((string) ($row['start_date'] ?? '00:00')), 0, 5);
            $end = substr(trim((string) ($row['end_date'] ?? '23:59')), 0, 5);
            $active = $start <= $end
                ? ($time >= $start && $time <= $end)
                : ($time >= $start || $time <= $end);
            if (!$active) {
                continue;
            }

            $data = ov_json_array($row['dataJson'] ?? '');
            foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $bucket) {
                foreach (($data[$bucket] ?? []) as $item) {
                    if (!is_array($item) || (int) ($item['product_id'] ?? 0) !== $productId) {
                        continue;
                    }
                    $itemOrder = isset($item['order']) && is_numeric($item['order']) ? (int) $item['order'] : null;
                    if ($wantedOrder === null && $itemOrder !== null) {
                        continue;
                    }
                    if ($wantedOrder !== null && $itemOrder !== null && $wantedOrder !== $itemOrder) {
                        continue;
                    }

                    $rate = null;
                    foreach (['discount_rate', 'discount_percent', 'discount', 'price'] as $key) {
                        if (!array_key_exists($key, $item)) {
                            continue;
                        }
                        $raw = str_replace(',', '.', trim((string) $item[$key]));
                        if (is_numeric($raw)) {
                            $rate = max(0.0, min(100.0, (float) $raw));
                            break;
                        }
                    }
                    if ($rate !== null && $rate > 0) {
                        return [
                            'active' => true,
                            'rate' => round($rate, 2),
                            'price' => round($basePrice * (100 - $rate) / 100, 2),
                            'id' => (int) ($row['id'] ?? 0),
                        ];
                    }
                }
            }
        }

        return $empty;
    }
}

if (!function_exists('ov_recursive_value')) {
    function ov_recursive_value($node, array $keys)
    {
        if (!is_array($node)) {
            return null;
        }
        foreach ($keys as $key) {
            if (array_key_exists($key, $node) && !is_array($node[$key]) && !is_object($node[$key]) && $node[$key] !== '') {
                return $node[$key];
            }
        }
        foreach (['pricing', 'price_details', 'purchase_pricing', 'summary', 'metadata', 'data'] as $preferred) {
            if (isset($node[$preferred]) && is_array($node[$preferred])) {
                $value = ov_recursive_value($node[$preferred], $keys);
                if ($value !== null) {
                    return $value;
                }
            }
        }
        foreach ($node as $value) {
            if (is_array($value)) {
                $found = ov_recursive_value($value, $keys);
                if ($found !== null) {
                    return $found;
                }
            }
        }
        return null;
    }
}

if (!function_exists('ov_pricing_documents')) {
    function ov_pricing_documents(array $order): array
    {
        $documents = [$order];
        foreach ($order as $key => $raw) {
            if (!is_string($raw)) {
                continue;
            }
            $trimmed = trim($raw);
            if ($trimmed === '' || ($trimmed[0] !== '{' && $trimmed[0] !== '[')) {
                continue;
            }
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                $documents[] = $decoded;
            }
        }
        return $documents;
    }
}

if (!function_exists('ov_doc_value')) {
    function ov_doc_value(array $documents, array $keys)
    {
        foreach ($documents as $document) {
            $value = ov_recursive_value($document, $keys);
            if ($value !== null) {
                return $value;
            }
        }
        return null;
    }
}

if (!function_exists('ov_percent')) {
    function ov_percent($value): string
    {
        $formatted = number_format((float) $value, 2, '.', '');
        return rtrim(rtrim($formatted, '0'), '.');
    }
}

if (!function_exists('ov_build_price_summary')) {
    function ov_build_price_summary(PDO $pdo, array $order, array $selected, array $settings): array
    {
        $documents = ov_pricing_documents($order);
        $purchaseTimestamp = strtotime((string) ($order['order_created_at'] ?? $order['created_at'] ?? ''));
        if ($purchaseTimestamp === false) {
            $purchaseTimestamp = time();
        }

        $explicitBase = ov_doc_value($documents, ['base_price', 'normal_price', 'original_price', 'subtotal']);
        $basePrice = is_numeric($explicitBase) ? max(0, (float) $explicitBase) : max(0, (float) $selected['base_price']);
        $basePrice = round($basePrice, 2);

        $taxRateRaw = ov_doc_value($documents, ['tax_rate', 'commission_rate', 'tax_percent']);
        $taxRate = is_numeric($taxRateRaw)
            ? max(0, (float) $taxRateRaw)
            : max(0, (float) ($settings['commission'] ?? 0));
        $taxRate = round($taxRate, 2);

        $productDiscountPrice = 0.0;
        if (
            (float) $selected['discounted_price'] > 0 &&
            (float) $selected['discounted_price'] < $basePrice &&
            ov_date_active_at($selected['discount_expiry'] ?? '', $purchaseTimestamp)
        ) {
            $productDiscountPrice = round((float) $selected['discounted_price'], 2);
        }

        $globalPrice = 0.0;
        $globalRate = max(0, min(100, (float) ($settings['globaldiscounts'] ?? 0)));
        $globalExpiry = (string) ($settings['globaldiscountsexpiry_at'] ?? '');
        $productId = (int) ($order['product_id'] ?? $order['product_license_product_id'] ?? $order['productid'] ?? 0);
        if (
            $basePrice > 0 &&
            $globalRate > 0 &&
            ov_date_active_at($globalExpiry, $purchaseTimestamp) &&
            ov_global_discount_applies($settings['globaldiscountsProducts'] ?? '', $productId, $selected['order'] ?? null)
        ) {
            $globalPrice = round($basePrice * (100 - $globalRate) / 100, 2);
        }

        $campaign = ov_campaign_price_at($pdo, $order, $basePrice);
        $fallbackNet = $basePrice;
        foreach ([$productDiscountPrice, $globalPrice, (float) $campaign['price']] as $candidate) {
            if ($candidate > 0 && $candidate < $fallbackNet) {
                $fallbackNet = $candidate;
            }
        }

        $recordedFound = !empty($order['recorded_purchase_id']) && is_numeric($order['recorded_purchase_price'] ?? null);
        $paidTotalRaw = ov_doc_value($documents, ['total_price', 'unit_total', 'paid_amount', 'paid_total']);
        if ($recordedFound) {
            $paidTotal = max(0, (float) $order['recorded_purchase_price']);
        } elseif (is_numeric($paidTotalRaw)) {
            $paidTotal = max(0, (float) $paidTotalRaw);
        } else {
            $paidTotal = $fallbackNet + round($fallbackNet * $taxRate / 100, 2);
        }
        $paidTotal = round($paidTotal, 2);

        $explicitNet = ov_doc_value($documents, ['net_price', 'discounted_total', 'net_amount']);
        if (is_numeric($explicitNet)) {
            $netPrice = max(0, (float) $explicitNet);
        } elseif ($taxRate > 0 && $paidTotal > 0) {
            $netPrice = $paidTotal / (1 + ($taxRate / 100));
        } else {
            $netPrice = $paidTotal;
        }
        $netPrice = round(max(0, $netPrice), 2);

        $taxAmountRaw = ov_doc_value($documents, ['tax_amount', 'commission_amount']);
        $taxAmount = is_numeric($taxAmountRaw)
            ? max(0, (float) $taxAmountRaw)
            : max(0, $paidTotal - $netPrice);
        $taxAmount = round($taxAmount, 2);

        $discountAmountRaw = ov_doc_value($documents, ['discount_amount', 'total_discount', 'campaign_discount_amount']);
        $discountAmount = is_numeric($discountAmountRaw)
            ? max(0, (float) $discountAmountRaw)
            : max(0, $basePrice - $netPrice);
        $discountAmount = round($discountAmount, 2);

        $discountRateRaw = ov_doc_value($documents, ['discount_rate', 'discount_percent', 'campaign_discount_rate']);
        $discountRate = is_numeric($discountRateRaw)
            ? max(0, (float) $discountRateRaw)
            : ($basePrice > 0 ? ($discountAmount / $basePrice) * 100 : 0);
        $discountRate = round($discountRate, 2);

        $sourceRaw = strtolower(trim((string) (ov_doc_value($documents, ['discount_source', 'price_source']) ?? '')));
        $sourceLabelRaw = trim((string) (ov_doc_value($documents, ['discount_source_label', 'discount_label', 'campaign_name']) ?? ''));
        $couponAmount = ov_doc_value($documents, ['coupon_amount', 'coupon_discount_amount']);
        $couponAmount = is_numeric($couponAmount) ? max(0, (float) $couponAmount) : 0.0;

        $source = $sourceRaw;
        $tolerance = 0.06;
        if ($source === '' && $discountAmount > 0) {
            if ($couponAmount > 0) {
                $source = 'coupon';
            } elseif (!empty($campaign['active']) && abs($netPrice - (float) $campaign['price']) <= $tolerance) {
                $source = 'campaign';
            } elseif ($globalPrice > 0 && abs($netPrice - $globalPrice) <= $tolerance) {
                $source = 'global';
            } elseif ($productDiscountPrice > 0 && abs($netPrice - $productDiscountPrice) <= $tolerance) {
                $source = 'product';
            } else {
                $source = 'discount';
            }
        }

        $labels = [
            'product' => \mvc_translate('Ürün İndirimi'),
            'global' => \mvc_translate('Toplu İndirim'),
            'campaign' => \mvc_translate('Kampanya İndirimi'),
            'coupon' => \mvc_translate('Kupon İndirimi'),
            'discount' => \mvc_translate('İndirim'),
            'normal' => \mvc_translate('İndirim'),
        ];
        $discountLabel = $sourceLabelRaw !== '' ? $sourceLabelRaw : ($labels[$source] ?? \mvc_translate('İndirim'));

        $bonusAmountRaw = ov_doc_value($documents, ['cashback_amount', 'bonus_credit_amount', 'bonus_credit', 'bonus_amount']);
        $bonusRateRaw = ov_doc_value($documents, ['cashback_rate', 'bonus_credit_rate', 'bonus_rate']);
        $bonusExplicit = is_numeric($bonusAmountRaw);
        $bonusRate = is_numeric($bonusRateRaw)
            ? max(0, min(100, (float) $bonusRateRaw))
            : max(0, min(100, (float) ($settings['cashback'] ?? 0)));
        $bonusAmount = $bonusExplicit
            ? max(0, (float) $bonusAmountRaw)
            : (($paidTotal > 0 && $bonusRate > 0) ? round($paidTotal * $bonusRate / 100, 2) : 0.0);
        $bonusAmount = round($bonusAmount, 2);

        return [
            'base_price' => $basePrice,
            'net_price' => $netPrice,
            'discount_amount' => $discountAmount,
            'discount_rate' => $discountRate,
            'discount_source' => $source,
            'discount_label' => $discountLabel,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'paid_total' => $paidTotal,
            'bonus_rate' => round($bonusRate, 2),
            'bonus_amount' => $bonusAmount,
            'bonus_estimated' => !$bonusExplicit && $bonusAmount > 0,
            'net_cost' => round(max(0, $paidTotal - $bonusAmount), 2),
            'has_recorded_price' => $recordedFound,
        ];
    }
}

function ov_load_order(PDO $db, int $orderId, bool $ovSelfView = false, int $ovLoggedUserId = 0): array
{
    $purchaseOptionsSelect = ov_table_exists($db, 'productpurchaseoptions')
        ? "(
                SELECT PPO.options_json
                FROM productpurchaseoptions PPO
                WHERE PPO.productlicenses_id = C.id
                ORDER BY PPO.id DESC
                LIMIT 1
            )"
        : "NULL";

    $hasBuyerInfo = ov_table_exists($db, 'userinfo');
    $buyerInfoSelect = $hasBuyerInfo
        ? 'UI.phone AS buyer_phone, UI.tcno AS buyer_tcno, UI.adress AS buyer_address'
        : 'NULL AS buyer_phone, NULL AS buyer_tcno, NULL AS buyer_address';
    $buyerInfoJoin = $hasBuyerInfo ? 'LEFT JOIN userinfo UI ON UI.userid = L.userid' : '';
    $hasPurchaseHistory = ov_table_exists($db, 'lastedbuys');
    $purchaseIdSelect = $hasPurchaseHistory ? "(
        SELECT LB.id FROM lastedbuys LB
        WHERE LB.userid = L.userid AND LB.productid = COALESCE(C.productid, L.productid)
          AND LB.created_at BETWEEN DATE_SUB(L.created_at, INTERVAL 5 MINUTE)
                                AND DATE_ADD(L.created_at, INTERVAL 5 MINUTE)
        ORDER BY ABS(TIMESTAMPDIFF(SECOND, LB.created_at, L.created_at)) ASC, LB.id DESC LIMIT 1
    )" : 'NULL';
    $purchasePriceSelect = $hasPurchaseHistory ? "(
        SELECT LB.price FROM lastedbuys LB
        WHERE LB.userid = L.userid AND LB.productid = COALESCE(C.productid, L.productid)
          AND LB.created_at BETWEEN DATE_SUB(L.created_at, INTERVAL 5 MINUTE)
                                AND DATE_ADD(L.created_at, INTERVAL 5 MINUTE)
        ORDER BY ABS(TIMESTAMPDIFF(SECOND, LB.created_at, L.created_at)) ASC, LB.id DESC LIMIT 1
    )" : 'NULL';

    try {
        $stmt = $db->prepare("
        SELECT
            L.*,
            L.id AS order_id,
            L.created_at AS order_created_at,
            L.userid AS order_user_id,
            C.id AS product_license_id,
            C.minecraft AS product_license_minecraft,
            C.productid AS product_license_product_id,
            P.*,
            P.id AS product_id,
            P.name AS product_name,
            A.id AS buyer_id,
            A.subname AS buyer_subname,
            A.email AS buyer_email,
            A.credit AS buyer_credit,
            A.lastlogin AS buyer_lastlogin,
            {$buyerInfoSelect},
            {$purchaseIdSelect} AS recorded_purchase_id,
            {$purchasePriceSelect} AS recorded_purchase_price,

            {$purchaseOptionsSelect} AS purchase_options_json
        FROM licenses L
        LEFT JOIN productlicenses C ON C.id = L.productlicenses_id
        INNER JOIN products P ON P.id = COALESCE(C.productid, L.productid)
        INNER JOIN userslist A ON A.id = L.userid
        {$buyerInfoJoin}
        WHERE L.id = ?
        " . ($ovSelfView ? "AND L.userid = ?" : "") . "
        LIMIT 1
    ");
        $stmt->execute($ovSelfView ? [$orderId, $ovLoggedUserId] : [$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        $orderLoadError = '';
    } catch (Throwable $e) {
        $order = false;
        $orderLoadError = $e->getMessage();
    }

    if ($order && $ovSelfView && (int) ($order['order_user_id'] ?? $order['buyer_id'] ?? 0) !== $ovLoggedUserId) {
        $order = false;
        $orderLoadError = '';
    }

    return [$order, $orderLoadError];
}
