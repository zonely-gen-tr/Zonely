<?php

return [
    'prepare_next_mvcfragmentvars_decpayd_expiry' => [
        'kind' => 'php',
        'code' => 'if (!isset($getAccount[\'id\'])) {
    $next = $_SERVER[\'REQUEST_URI\'] ?? \'/profile\';
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.campaigns/headers/send_location\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

    exit;
}

if (!function_exists(\'zonelyCampaignEsc\')) {
    function zonelyCampaignEsc($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, \'UTF-8\');
    }
}

if (!function_exists(\'zonelyCampaignDecode\')) {
    function zonelyCampaignDecode($value): array
    {
        if (is_array($value)) return array_values($value);
        $decoded = json_decode((string)$value, true);
        if (is_string($decoded)) $decoded = json_decode($decoded, true);
        return is_array($decoded) ? array_values($decoded) : [];
    }
}

if (!function_exists(\'zonelyCampaignDateIsActive\')) {
    function zonelyCampaignDateIsActive($expiry): bool
    {
        $expiry = trim((string)$expiry);
        if ($expiry === \'\' || $expiry === \'1000-01-01 00:00:00\') return true;
        $timestamp = strtotime($expiry);
        return $timestamp !== false && $timestamp > time();
    }
}

if (!function_exists(\'zonelyCampaignDiscountSelection\')) {
    function zonelyCampaignDiscountSelection($raw): array
    {
        static $cache = [];
        $raw = trim((string)$raw);
        if (isset($cache[$raw])) return $cache[$raw];

        $result = [\'all\' => $raw === \'0\', \'items\' => []];
        if ($raw === \'\' || $raw === \'0\') return $cache[$raw] = $result;

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            foreach ($decoded as $entries) {
                if (!is_array($entries)) continue;
                foreach ($entries as $entry) {
                    if (is_numeric($entry)) {
                        $result[\'items\'][] = [\'product_id\' => (int)$entry, \'order\' => null];
                        continue;
                    }
                    if (!is_array($entry)) continue;
                    $productId = $entry[\'product_id\'] ?? $entry[\'id\'] ?? null;
                    if (!is_numeric($productId)) continue;
                    $order = $entry[\'order\'] ?? null;
                    $result[\'items\'][] = [
                        \'product_id\' => (int)$productId,
                        \'order\' => is_numeric($order) ? (int)$order : null,
                    ];
                }
            }
            return $cache[$raw] = $result;
        }

        foreach (preg_split(\'/\\s*,\\s*/\', $raw, -1, PREG_SPLIT_NO_EMPTY) as $id) {
            if (is_numeric($id)) $result[\'items\'][] = [\'product_id\' => (int)$id, \'order\' => null];
        }
        return $cache[$raw] = $result;
    }
}

if (!function_exists(\'zonelyCampaignGlobalDiscountApplies\')) {
    function zonelyCampaignGlobalDiscountApplies(array $settings, int $productId, $order = null): bool
    {
        $rate = max(0, min(100, (float)($settings[\'globaldiscounts\'] ?? 0)));
        if ($rate <= 0 || !zonelyCampaignDateIsActive($settings[\'globaldiscountsexpiry_at\'] ?? \'\')) return false;

        $selection = zonelyCampaignDiscountSelection($settings[\'globaldiscountsProducts\'] ?? \'\');
        if ($selection[\'all\']) return true;

        $order = is_numeric($order) ? (int)$order : null;
        foreach ($selection[\'items\'] as $selected) {
            if ((int)$selected[\'product_id\'] !== $productId) continue;
            if ($selected[\'order\'] === null || $order === null || (int)$selected[\'order\'] === $order) return true;
        }
        return false;
    }
}

if (!function_exists(\'zonelyCampaignCalculatePrice\')) {
    function zonelyCampaignCalculatePrice($basePrice, $discountedPrice, $discountExpiry, $campaignRate, $productId, array $settings, $order = null): array
    {
        $basePrice = round(max(0, (float)$basePrice), 2);
        $discountedPrice = round(max(0, (float)$discountedPrice), 2);
        $campaignRate = max(0, min(100, (float)$campaignRate));
        $globalRate = max(0, min(100, (float)($settings[\'globaldiscounts\'] ?? 0)));
        $taxRate = max(0, (float)($settings[\'commission\'] ?? 0));
        $candidates = [\'normal\' => $basePrice];

        if ($discountedPrice > 0 && $discountedPrice < $basePrice && zonelyCampaignDateIsActive($discountExpiry)) {
            $candidates[\'product\'] = $discountedPrice;
        }
        if (zonelyCampaignGlobalDiscountApplies($settings, (int)$productId, $order)) {
            $candidates[\'global\'] = round($basePrice * (100 - $globalRate) / 100, 2);
        }
        if ($campaignRate > 0) {
            $candidates[\'campaign\'] = round($basePrice * (100 - $campaignRate) / 100, 2);
        }

        $finalBase = min($candidates);
        $source = array_search($finalBase, $candidates, true);
        return [
            \'base\' => $basePrice,
            \'final_base\' => $finalBase,
            \'original_with_tax\' => round($basePrice + round($basePrice * $taxRate / 100, 2), 2),
            \'final_with_tax\' => round($finalBase + round($finalBase * $taxRate / 100, 2), 2),
            \'has_discount\' => $finalBase < $basePrice,
            \'source\' => $source === false ? \'normal\' : $source,
        ];
    }
}

if (!function_exists(\'zonelyCampaignNormalizeItems\')) {
    function zonelyCampaignNormalizeItems(array $data): array
    {
        $items = [];
        $index = 0;
        foreach ([\'normal\', \'plugin_data\', \'skin_data\', \'cosmetic_data\'] as $type) {
            foreach (($data[$type] ?? []) as $item) {
                if (!is_array($item) || empty($item[\'product_id\'])) continue;
                $discount = str_replace(\',\', \'.\', (string)($item[\'discount_rate\'] ?? $item[\'price\'] ?? 0));
                $display = str_replace(\',\', \'.\', (string)($item[\'display_rate\'] ?? $item[\'chance\'] ?? 50));
                $item[\'discount_rate\'] = is_numeric($discount) ? max(0, min(100, (float)$discount)) : 0;
                $item[\'display_rate\'] = is_numeric($display) ? max(0, min(100, (float)$display)) : 50;
                $item[\'stock\'] = isset($item[\'stock\']) ? (int)$item[\'stock\'] : -1;
                $item[\'_source_index\'] = $index;
                $item[\'_sort_order\'] = isset($item[\'sort_order\']) ? (int)$item[\'sort_order\'] : $index;
                $items[] = $item;
                $index++;
            }
        }
        usort($items, static function ($a, $b) {
            $sort = ($a[\'_sort_order\'] ?? 0) <=> ($b[\'_sort_order\'] ?? 0);
            return $sort !== 0 ? $sort : (($a[\'_source_index\'] ?? 0) <=> ($b[\'_source_index\'] ?? 0));
        });
        return $items;
    }
}

if (!function_exists(\'zonelyCampaignSelectItems\')) {
    function zonelyCampaignSelectItems(array $items, int $limit, string $viewerIdentity, string $recordIdentity): array
    {
        $pool = array_values($items);
        $selected = [];
        $seed = hash(\'sha256\', $viewerIdentity . \'|\' . $recordIdentity);
        $round = 0;

        while ($pool && count($selected) < max(1, $limit)) {
            $totalWeight = 0;
            foreach ($pool as $item) $totalWeight += max(0, (int)round(max(0, min(100, (float)($item[\'display_rate\'] ?? 50))) * 100));
            if ($totalWeight <= 0) break;

            $number = (int)hexdec(substr(hash(\'sha256\', $seed . \'|\' . $round), 0, 8));
            $ticket = ($number % $totalWeight) + 1;
            $running = 0;
            $selectedIndex = null;

            foreach ($pool as $index => $item) {
                $running += max(0, (int)round(max(0, min(100, (float)($item[\'display_rate\'] ?? 50))) * 100));
                if ($ticket <= $running) {
                    $selectedIndex = $index;
                    break;
                }
            }
            if ($selectedIndex === null) break;
            $selected[] = $pool[$selectedIndex];
            array_splice($pool, $selectedIndex, 1);
            $round++;
        }
        return $selected;
    }
}

if (!function_exists(\'zonelyCampaignBuildCard\')) {
    function zonelyCampaignBuildCard(array $product, array $item, array $settings, string $selectionMode): ?array
    {
        $id = (int)($product[\'id\'] ?? 0);
        if ($id < 1) return null;

        $card = [
            \'id\' => $id,
            \'order\' => null,
            \'kind\' => \'software\',
            \'view_class\' => \'productView\',
            \'input_class\' => \'inputProduct\',
            \'title\' => (string)($product[\'name\'] ?? \'\'),
            \'description\' => (string)($product[\'details\'] ?? \'\'),
            \'images\' => [],
            \'direct_buy\' => true,
            \'show_product_link\' => true,
            \'paid\' => (int)($product[\'paidFreeStatus\'] ?? 0) !== 1,
            \'campaign_rate\' => (float)($item[\'discount_rate\'] ?? 0),
            \'campaign_stock\' => (int)($item[\'stock\'] ?? -1),
            \'show_stock\' => $selectionMode === \'normal\',
            \'detail_url\' => \'/shop/\' . rawurlencode((string)($product[\'categorySlug\'] ?? \'\')) . \'/\' . $id . \'/\' . rawurlencode((string)($product[\'slug\'] ?? \'\')),
            \'base_price\' => (float)($product[\'price\'] ?? 0),
            \'discounted_price\' => (float)($product[\'discountedPrice\'] ?? 0),
            \'discount_expiry\' => (string)($product[\'discountexpiry_at\'] ?? \'\'),
            \'ribbon_width\' => 130,
            \'image_wrapper_class\' => \'overlay-wrapper rounded text-center\',
            \'title_wrapper_class\' => \'text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column\',
        ];

        if (!empty($product[\'image_id\']) && !empty($product[\'image_type\'])) {
            $card[\'images\'][] = \'/Files/Assets/img/store/products/\' . $product[\'image_id\'] . \'.\' . $product[\'image_type\'];
        }

        if ((string)($product[\'productType\'] ?? \'\') === \'minecraft\') {
            $gameType = (int)($product[\'gametype\'] ?? 0);
            $card[\'show_product_link\'] = false;
            $card[\'ribbon_width\'] = 150;
            $card[\'image_wrapper_class\'] = \'overlay-wrapper rounded text-center py-12\';
            $card[\'title_wrapper_class\'] = \'text-center mt-5 mb-5 d-flex flex-column\';

            if ($gameType === 1) {
                $options = zonelyCampaignDecode($product[\'plugin_data\'] ?? \'[]\');
                $wantedOrder = isset($item[\'order\']) && is_numeric($item[\'order\']) ? (int)$item[\'order\'] : null;
                $selected = null;
                foreach ($options as $option) {
                    if ($wantedOrder !== null && isset($option[\'order\']) && (int)$option[\'order\'] === $wantedOrder) {
                        $selected = $option;
                        break;
                    }
                }
                if (!$selected) $selected = $options[0] ?? null;
                if (!is_array($selected)) return null;

                $card[\'kind\'] = \'minecraft\';
                $card[\'view_class\'] = \'minecraftView\';
                $card[\'input_class\'] = \'inputProduct\';
                $card[\'order\'] = isset($selected[\'order\']) ? (int)$selected[\'order\'] : $wantedOrder;
                $card[\'title\'] = (string)($selected[\'name\'] ?? $card[\'title\']);
                $card[\'images\'] = !empty($selected[\'image\']) ? [(string)$selected[\'image\']] : [];
                $card[\'base_price\'] = (float)($selected[\'price\'] ?? 0);
                $card[\'discounted_price\'] = (float)($selected[\'discounted_price\'] ?? 0);
                $card[\'discount_expiry\'] = (string)($selected[\'discount_expiry\'] ?? \'\');
            } elseif (in_array($gameType, [2, 3], true)) {
                $options = zonelyCampaignDecode($product[\'skin_data\'] ?? \'[]\');
                if (!$options) return null;
                $first = $options[0];
                $card[\'kind\'] = $gameType === 2 ? \'skin-affiliation\' : \'skin\';
                $card[\'view_class\'] = $gameType === 2 ? \'skinAffiliationView\' : \'skinView\';
                $card[\'input_class\'] = $gameType === 2 ? \'inputSkin\' : \'inputOneSkin\';
                $card[\'direct_buy\'] = count($options) < 2;
                $card[\'title\'] = implode(\', \', array_values(array_filter(array_map(static function ($row) {
                    return trim((string)($row[\'name\'] ?? $row[\'mcname\'] ?? \'\'));
                }, $options))));
                if ($gameType === 3 && count($options) === 1 && !empty($first[\'mcname\'])) $card[\'title\'] = (string)$first[\'mcname\'] . \' \' . _(\'Skini\');
                $card[\'images\'] = array_values(array_filter(array_map(static function ($row) { return $row[\'image\'] ?? null; }, array_slice($options, 0, 4))));
                $card[\'base_price\'] = (float)($first[\'price\'] ?? 0);
                $card[\'discounted_price\'] = (float)($first[\'discounted_price\'] ?? 0);
                $card[\'discount_expiry\'] = (string)($first[\'discount_expiry\'] ?? \'\');
            } elseif ($gameType === 4) {
                $options = zonelyCampaignDecode($product[\'cosmetic_data\'] ?? \'[]\');
                if (!$options) return null;
                $first = $options[0];
                $card[\'kind\'] = \'cosmetic\';
                $card[\'view_class\'] = \'cosmeticView\';
                $card[\'input_class\'] = \'inputCosmetic\';
                $card[\'direct_buy\'] = count($options) < 2;
                $card[\'title\'] = implode(\', \', array_values(array_filter(array_map(static function ($row) {
                    return trim((string)($row[\'name\'] ?? \'\'));
                }, $options))));
                if (count($options) === 1 && !empty($first[\'name\'])) $card[\'title\'] = (string)$first[\'name\'] . \' \' . _(\'Kozmetiği\');
                $card[\'images\'] = array_values(array_filter(array_map(static function ($row) { return $row[\'image\'] ?? null; }, array_slice($options, 0, 4))));
                $card[\'base_price\'] = (float)($first[\'price\'] ?? 0);
                $card[\'discounted_price\'] = (float)($first[\'discounted_price\'] ?? 0);
                $card[\'discount_expiry\'] = (string)($first[\'discount_expiry\'] ?? \'\');
            } else {
                return null;
            }
        }

        $card[\'price\'] = zonelyCampaignCalculatePrice(
            $card[\'base_price\'],
            $card[\'discounted_price\'],
            $card[\'discount_expiry\'],
            $card[\'campaign_rate\'],
            $id,
            $settings,
            $card[\'order\']
        );
        return $card;
    }
}

if (!function_exists(\'zonelyCampaignRenderPlusIcon\')) {
    function zonelyCampaignRenderPlusIcon(): void
    {
        echo \'<span class="svg-icon svg-icon-muted svg-icon-17x"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.3" d="M3 13V11C3 10.4 3.4 10 4 10H20C20.6 10 21 10.4 21 11V13C21 13.6 20.6 14 20 14H4C3.4 14 3 13.6 3 13Z" fill="currentColor"/><path d="M13 21H11C10.4 21 10 20.6 10 20V4C10 3.4 10.4 3 11 3H13C13.6 3 14 3.4 14 4V20C14 20.6 13.6 21 13 21Z" fill="currentColor"/></svg></span>\';
    }
}

if (!function_exists(\'zonelyCampaignRenderRating\')) {
    function zonelyCampaignRenderRating(int $checked): void
    {
        $path = \'M11.1359 4.48359C11.5216 3.82132 12.4784 3.82132 12.8641 4.48359L15.011 8.16962C15.1523 8.41222 15.3891 8.58425 15.6635 8.64367L19.8326 9.54646C20.5816 9.70867 20.8773 10.6186 20.3666 11.1901L17.5244 14.371C17.3374 14.5803 17.2469 14.8587 17.2752 15.138L17.7049 19.382C17.7821 20.1445 17.0081 20.7069 16.3067 20.3978L12.4032 18.6777C12.1463 18.5645 11.8537 18.5645 11.5968 18.6777L7.69326 20.3978C6.99192 20.7069 6.21789 20.1445 6.2951 19.382L6.7248 15.138C6.75308 14.8587 6.66264 14.5803 6.47558 14.371L3.63339 11.1901C3.12273 10.6186 3.41838 9.70867 4.16744 9.54646L8.3365 8.64367C8.61089 8.58425 8.84767 8.41222 8.98897 8.16962L11.1359 4.48359Z\';
        echo \'<div class="rating">\';
        for ($i = 1; $i <= 5; $i++) {
            echo \'<div class="rating-label\' . ($i <= $checked ? \' checked\' : \'\') . \'"><span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="\' . $path . \'" fill="currentColor"></path></svg></span></div>\';
        }
        echo \'</div>\';
    }
}
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.campaigns/data/load_campaings\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

$readCampaings = $campaings ? $campaings->fetch(PDO::FETCH_ASSOC) : false;
if (!$readCampaings) {
    echo alertError(_(\'Kampanya bulunamadı.\'));
} else {
    $data = json_decode($readCampaings[\'dataJson\'] ?? \'[]\', true);
    $data = is_array($data) ? $data : [];
    $jsonSettings = isset($data[\'settings\']) && is_array($data[\'settings\']) ? $data[\'settings\'] : [];
    $selectionMode = ($readCampaings[\'selection_mode\'] ?? \'\') === \'random\'
        ? \'random\'
        : (($jsonSettings[\'selection_mode\'] ?? $jsonSettings[\'display_mode\'] ?? \'normal\') === \'random\' ? \'random\' : \'normal\');
    $randomDisplayCount = (int)($readCampaings[\'random_display_count\'] ?? 0);
    if ($randomDisplayCount < 1) $randomDisplayCount = (int)($jsonSettings[\'random_display_count\'] ?? $jsonSettings[\'random_count\'] ?? 5);
    $randomDisplayCount = max(1, $randomDisplayCount);
    $campaignItems = zonelyCampaignNormalizeItems($data);

    if ($selectionMode === \'random\') {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) @session_start();
        if (!empty($getAccount[\'id\'])) {
            $viewerIdentity = \'user:\' . (int)$getAccount[\'id\'];
        } else {
            if (empty($_SESSION[\'zonely_campaign_guest_identity\'])) {
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.campaigns/template/prepare_next_decpayd_expiry\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

            }
            $viewerIdentity = \'guest:\' . (string)$_SESSION[\'zonely_campaign_guest_identity\'];
        }
        $recordIdentity = implode(\'|\', [
            (string)($readCampaings[\'id\'] ?? 0),
            (string)($readCampaings[\'updated_at\'] ?? $readCampaings[\'created_at\'] ?? \'\'),
            (string)($readCampaings[\'week\'] ?? \'\'),
            (string)($readCampaings[\'start_date\'] ?? \'\'),
            (string)($readCampaings[\'end_date\'] ?? \'\'),
            (string)$randomDisplayCount,
            date(\'o-W\'),
            hash(\'sha256\', (string)($readCampaings[\'dataJson\'] ?? \'\')),
        ]);
        $campaignItems = zonelyCampaignSelectItems($campaignItems, $randomDisplayCount, $viewerIdentity, $recordIdentity);
    }

    foreach ($campaignItems as $index => &$campaignItem) $campaignItem[\'_campaign_index\'] = $index;
    unset($campaignItem);

    $ids = array_values(array_unique(array_filter(array_map(static function ($item) {
        return (int)($item[\'product_id\'] ?? 0);
    }, $campaignItems))));
    $productsById = $salesById = $ratingById = $versionById = [];

    if ($ids) {
        $in = implode(\',\', array_fill(0, count($ids), \'?\'));
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.campaigns/data/load_product\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        $stmt->execute($ids);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) $productsById[(int)$row[\'id\']] = $row;
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.campaigns/data/load_license\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        $stmt->execute($ids);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) $salesById[(int)$row[\'productid\']] = (int)$row[\'total\'];
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.campaigns/data/load_review\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        $stmt->execute($ids);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $positive = (int)$row[\'positive_count\'];
            $negative = (int)$row[\'negative_count\'];
            $ratio = $negative > 0 ? (int)floor($positive * 100 / $negative) : ($positive > 0 ? 100 : 0);
            $ratingById[(int)$row[\'productid\']] = $ratio < 50 ? 1 : ($ratio > 50 ? 5 : 0);
        }
$__mvcFragmentVars = mvc_fragment(\'Pages/Main/main.campaigns/data/load_update\', get_defined_vars());
if (is_array($__mvcFragmentVars)) { extract($__mvcFragmentVars, EXTR_OVERWRITE); }
unset($__mvcFragmentVars);

        $stmt->execute($ids);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) $versionById[(int)$row[\'productid\']] = (string)($row[\'version\'] ?? \'\');
    }

    $cards = [];
    foreach ($campaignItems as $item) {
        $id = (int)$item[\'product_id\'];
        if (!isset($productsById[$id])) continue;
        $card = zonelyCampaignBuildCard($productsById[$id], $item, $getSettings, $selectionMode);
        if (!$card) continue;
        $card[\'item\'] = $item;
        $card[\'sales\'] = $salesById[$id] ?? 0;
        $card[\'rating\'] = $ratingById[$id] ?? 0;
        $card[\'version\'] = $versionById[$id] ?? \'\';
        $cards[] = $card;
    }

    $weekDay = (string)($readCampaings[\'week\'] ?? _(\'Pazartesi\'));
    $startTime = (string)($readCampaings[\'start_date\'] ?? \'00:00\');
    $endTime = (string)($readCampaings[\'end_date\'] ?? \'23:59\');
    $now = new DateTime();
    $today = (clone $now)->setTime(0, 0, 0);
    $daysNumber = [
        _(\'Pazartesi\') => 1, _(\'Salı\') => 2, _(\'Çarşamba\') => 3, _(\'Perşembe\') => 4,
        _(\'Cuma\') => 5, _(\'Cumartesi\') => 6, _(\'Pazar\') => 7,
    ];
    $daysUntil = (($daysNumber[$weekDay] ?? 1) - (int)$now->format(\'N\') + 7) % 7;
    $campaignDate = (clone $today)->modify(\'+\' . $daysUntil . \' days\');
    $campaignStart = DateTime::createFromFormat(\'Y-m-d H:i\', $campaignDate->format(\'Y-m-d\') . \' \' . $startTime) ?: (clone $campaignDate)->setTime(0, 0, 0);
    $campaignEnd = DateTime::createFromFormat(\'Y-m-d H:i\', $campaignDate->format(\'Y-m-d\') . \' \' . $endTime) ?: (clone $campaignDate)->setTime(23, 59, 59);
    if ($campaignEnd <= $campaignStart) $campaignEnd->modify(\'+1 day\');

    $nowTs = $now->getTimestamp();
    if ($nowTs < $campaignStart->getTimestamp()) {
        $label = _(\'Başlamasına Kalan Süre\');
        $targetTimestamp = $campaignStart->getTimestamp();
        $isLive = false;
    } elseif ($nowTs < $campaignEnd->getTimestamp()) {
        $label = _(\'Bitimine Kalan Süre\');
        $targetTimestamp = $campaignEnd->getTimestamp();
        $isLive = true;
    } else {
        $label = _(\'Kampanya Sona Erdi\');
        $targetTimestamp = $nowTs;
        $isLive = false;
    }
',
    ],
    'run_zonelypagestylesheet' => [
        'kind' => 'php',
        'code' => 'echo mvc_theme_plain_style_tag(\'Styles/Main/main.campaigns.php\', get_defined_vars(), \'data-zonely-page-style="1"\'); ',
    ],
    'value_weekday' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($weekDay) ',
    ],
    'value_label' => [
        'kind' => 'echo',
        'code' => ' $label ',
    ],
    'if_islive' => [
        'kind' => 'php',
        'code' => 'if ($isLive): ',
    ],
    'loop_cards_as_card' => [
        'kind' => 'php',
        'code' => 'foreach ($cards as $card): ',
    ],
    'prepare_item_index_accents_accent_delay_price' => [
        'kind' => 'php',
        'code' => '                        $item = $card[\'item\'];
                        $index = (int)($item[\'_campaign_index\'] ?? 0);
                        $accents = [
                            [\'accent\' => \'campaign-accent-warning\', \'badge\' => \'text-bg-warning\'],
                            [\'accent\' => \'campaign-accent-primary\', \'badge\' => \'text-bg-primary\'],
                            [\'accent\' => \'campaign-accent-danger\', \'badge\' => \'text-bg-danger\'],
                        ];
                        $accent = $accents[$index % count($accents)];
                        $delay = min($index * .12, 1.2);
                        $price = $card[\'price\'];
                        $singleImage = count($card[\'images\']) < 2;
                        ',
    ],
    'value_accent_css_class' => [
        'kind' => 'echo',
        'code' => ' $accent[\'accent\']; ',
    ],
    'value_delay' => [
        'kind' => 'echo',
        'code' => ' number_format($delay, 2, \'.\', \'\'); ',
    ],
    'if_card_paid_card_campaign_rate' => [
        'kind' => 'php',
        'code' => 'if ($card[\'paid\'] && $card[\'campaign_rate\'] > 0): ',
    ],
    'value_accent_badge_css_class' => [
        'kind' => 'echo',
        'code' => ' $accent[\'badge\']; ',
    ],
    'value_card_campaign_rate' => [
        'kind' => 'echo',
        'code' => ' rtrim(rtrim(number_format($card[\'campaign_rate\'], 2, \'.\', \'\'), \'0\'), \'.\'); ',
    ],
    'end_card_paid_card_campaign_rate' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_card_direct_buy_card_kind_not_equal_software' => [
        'kind' => 'php',
        'code' => 'if ($card[\'direct_buy\'] && ($card[\'kind\'] !== \'software\' || $card[\'paid\'])): ',
    ],
    'value_card_input_class_css_class' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($card[\'input_class\']); ',
    ],
    'value_card_id_field_value' => [
        'kind' => 'echo',
        'code' => ' (int)$card[\'id\']; ',
    ],
    'if_card_order_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($card[\'order\'] !== null): ',
    ],
    'value_card_order_field_value' => [
        'kind' => 'echo',
        'code' => ' (int)$card[\'order\']; ',
    ],
    'end_card_order_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'run_zonelycampaignrenderplusicon' => [
        'kind' => 'php',
        'code' => 'zonelyCampaignRenderPlusIcon(); ',
    ],
    'end_card_direct_buy_card_kind_not_equal_software' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_card_image_wrapper_class_css_class' => [
        'kind' => 'echo',
        'code' => ' $card[\'image_wrapper_class\']; ',
    ],
    'if_not_singleimage' => [
        'kind' => 'php',
        'code' => 'if (!$singleImage): ',
    ],
    'loop_card_images_as_image' => [
        'kind' => 'php',
        'code' => 'foreach ($card[\'images\'] as $image): ',
    ],
    'value_image_source' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc(filteredContent($image)); ',
    ],
    'end_card_images_as_image' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'elseif_not_empty_card_images' => [
        'kind' => 'php',
        'code' => 'elseif (!empty($card[\'images\'][0])): ',
    ],
    'value_card_images_data_src' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc(filteredContent($card[\'images\'][0])); ',
    ],
    'end_not_singleimage' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_card_kind_equal_software' => [
        'kind' => 'php',
        'code' => 'if ($card[\'kind\'] === \'software\'): ',
    ],
    'value_card_detail_url' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($card[\'detail_url\']); ',
    ],
    'if_card_paid' => [
        'kind' => 'php',
        'code' => 'if ($card[\'paid\']): ',
    ],
    'value_card_id_data_id' => [
        'kind' => 'echo',
        'code' => ' (int)$card[\'id\']; ',
    ],
    'end_card_paid' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'elseif_card_direct_buy' => [
        'kind' => 'php',
        'code' => 'elseif ($card[\'direct_buy\']): ',
    ],
    'value_card_view_class_css_class' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($card[\'view_class\']); ',
    ],
    'value_card_id' => [
        'kind' => 'echo',
        'code' => ' (int)$card[\'id\']; ',
    ],
    'value_card_order_card_order' => [
        'kind' => 'echo',
        'code' => ' $card[\'order\'] !== null ? \' data-order="\' . (int)$card[\'order\'] . \'"\' : \'\'; ',
    ],
    'else_card_kind_equal_software' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_card_detail_url_alternate' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($card[\'detail_url\']); ',
    ],
    'end_card_kind_equal_software' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_card_paid_primary' => [
        'kind' => 'php',
        'code' => 'if ($card[\'paid\']): ',
    ],
    'if_card_show_stock_card_campaign_stock_not_equal' => [
        'kind' => 'php',
        'code' => 'if ($card[\'show_stock\'] && $card[\'campaign_stock\'] !== -1): ',
    ],
    'if_card_campaign_stock_equal' => [
        'kind' => 'php',
        'code' => 'if ($card[\'campaign_stock\'] === 0): ',
    ],
    'else_card_campaign_stock_equal' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_card_campaign_stock' => [
        'kind' => 'echo',
        'code' => ' (int)$card[\'campaign_stock\']; ',
    ],
    'end_card_campaign_stock_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_card_show_stock_card_campaign_stock_not_equal' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'if_card_kind_equal_software_card_direct_buy' => [
        'kind' => 'php',
        'code' => 'if ($card[\'kind\'] === \'software\' || $card[\'direct_buy\']): ',
    ],
    'value_card_ribbon_width' => [
        'kind' => 'echo',
        'code' => ' (int)$card[\'ribbon_width\']; ',
    ],
    'value_price_original_with_tax' => [
        'kind' => 'echo',
        'code' => ' formatPrice($price[\'original_with_tax\']); ',
    ],
    'value_card_kind_css_class' => [
        'kind' => 'echo',
        'code' => ' $card[\'kind\'] === \'software\' ? \'text-primary fw-bolder\' : \'fw-bolder text-primary\'; ',
    ],
    'value_price_final_with_tax' => [
        'kind' => 'echo',
        'code' => ' formatPrice($price[\'final_with_tax\']); ',
    ],
    'end_card_kind_equal_software_card_direct_buy' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'end_card_paid_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_card_title_wrapper_class_css_class' => [
        'kind' => 'echo',
        'code' => ' $card[\'title_wrapper_class\']; ',
    ],
    'if_card_kind_equal_software_primary' => [
        'kind' => 'php',
        'code' => 'if ($card[\'kind\'] === \'software\'): ',
    ],
    'value_card_detail_url_primary' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($card[\'detail_url\']); ',
    ],
    'value_card_title' => [
        'kind' => 'echo',
        'code' => ' filteredContent($card[\'title\']); ',
    ],
    'value_card_version_card_version' => [
        'kind' => 'echo',
        'code' => ' $card[\'version\'] !== \'\' ? \' \' . zonelyCampaignEsc($card[\'version\']) : \'\'; ',
    ],
    'elseif_card_direct_buy_primary' => [
        'kind' => 'php',
        'code' => 'elseif ($card[\'direct_buy\']): ',
    ],
    'value_card_view_class' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($card[\'view_class\']); ',
    ],
    'value_card_id_primary' => [
        'kind' => 'echo',
        'code' => ' (int)$card[\'id\']; ',
    ],
    'value_card_order_card_order_primary' => [
        'kind' => 'echo',
        'code' => ' $card[\'order\'] !== null ? \' data-order="\' . (int)$card[\'order\'] . \'"\' : \'\'; ',
    ],
    'value_card_title_primary' => [
        'kind' => 'echo',
        'code' => ' filteredContent($card[\'title\']); ',
    ],
    'else_card_kind_equal_software_primary' => [
        'kind' => 'php',
        'code' => 'else: ',
    ],
    'value_card_detail_url_tertiary' => [
        'kind' => 'echo',
        'code' => ' zonelyCampaignEsc($card[\'detail_url\']); ',
    ],
    'value_card_title_tertiary' => [
        'kind' => 'echo',
        'code' => ' filteredContent($card[\'title\']); ',
    ],
    'end_card_kind_equal_software_primary' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'value_card_description' => [
        'kind' => 'echo',
        'code' => ' emoji(_(limitText(strip_tags($card[\'description\']), 60))); ',
    ],
    'text_quantity_sold' => [
        'kind' => 'echo',
        'code' => ' $card[\'paid\'] ? ((int)$card[\'sales\'] . \' \' . _(\'adet satıldı.\')) : _(\'Ücretsiz!\'); ',
    ],
    'run_zonelycampaignrenderrating' => [
        'kind' => 'php',
        'code' => 'zonelyCampaignRenderRating((int)$card[\'rating\']); ',
    ],
    'end_cards_as_card' => [
        'kind' => 'php',
        'code' => 'endforeach; ',
    ],
    'end_islive' => [
        'kind' => 'php',
        'code' => 'endif; ',
    ],
    'server_logic' => [
        'kind' => 'php',
        'code' => '} ',
    ],
];
