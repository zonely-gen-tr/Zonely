<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';

return [
    'prepare_settings_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'








if (!defined('__ROOT__')) {
}

header('Content-Type: text/html; charset=UTF-8');





ob_start();
ob_end_clean();


if (!isset($getSettings) || !is_array($getSettings)) {
    $settingsStmt = $db->query('SELECT * FROM settings ORDER BY id DESC LIMIT 1');
    $getSettings = $settingsStmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

$addons = json_decode($getSettings['addons'] ?? '{}', true);
$addons = is_array($addons) ? $addons : [];

if (!function_exists('zonelyDrawerJsonArray')) {
    function zonelyDrawerJsonArray($value): array
    {
        for ($i = 0; $i < 3 && is_string($value); $i++) {
            $decoded = json_decode($value, true);
            if (!is_array($decoded) && !is_string($decoded)) {
                return [];
            }
            $value = $decoded;
        }

        return is_array($value) ? $value : [];
    }
}

if (!function_exists('zonelyDrawerNormalizeComparisonFeatures')) {
    function zonelyDrawerNormalizeComparisonFeatures($raw): array
    {
        $decoded = $raw;
        for ($round = 0; $round < 3 && is_string($decoded); $round++) {
            $trimmed = trim($decoded);
            if ($trimmed === '') {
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

        foreach (['features', 'comparisonFeatures', 'plugin_features'] as $containerKey) {
            if (!array_key_exists($containerKey, $decoded)) {
                continue;
            }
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

        if (isset($decoded['name']) || isset($decoded['feature']) || isset($decoded['values'])) {
            $decoded = [$decoded];
        }

        $features = [];
        $positions = [];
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

            $name = trim((string)($row['name'] ?? $row['feature'] ?? $row['title'] ?? ''));
            if ($name === '') {
                continue;
            }
            $descriptionRaw = $row['description'] ?? $row['desc'] ?? $row['detail'] ?? '';
            $description = is_scalar($descriptionRaw) ? trim((string)$descriptionRaw) : '';
            $values = $row['values'] ?? [];
            if (is_string($values)) {
                $valuesDecoded = json_decode($values, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $values = $valuesDecoded;
                }
            }
            $values = is_array($values) ? $values : [];
            $normalizedValues = [];
            foreach ($values as $index => $value) {
                if (is_scalar($value) || $value === null) {
                    $normalizedValues[(string)$index] = (string)($value ?? '');
                }
            }

            $plainName = trim(strip_tags($name));
            $key = function_exists('mb_strtolower')
                ? mb_strtolower($plainName, 'UTF-8')
                : strtolower($plainName);
            if (!isset($positions[$key])) {
                $positions[$key] = count($features);
                $features[] = [
                    'name' => $name,
                    'description' => $description,
                    'values' => $normalizedValues,
                ];
                continue;
            }

            $position = $positions[$key];
            if (($features[$position]['description'] ?? '') === '' && $description !== '') {
                $features[$position]['description'] = $description;
            }
            foreach ($normalizedValues as $index => $value) {
                if ((string)($features[$position]['values'][$index] ?? '') === '' && $value !== '') {
                    $features[$position]['values'][$index] = $value;
                }
            }
        }

        return array_values($features);
    }
}


if (!function_exists('zonelyDrawerLoadSalesOptions')) {
    function zonelyDrawerLoadSalesOptions(PDO $db, $variantRaw, $questionRaw, $extraRaw): array
    {
        $variantIds = array_values(array_unique(array_filter(array_map(
            'intval',
            zonelyDrawerJsonArray($variantRaw)
        ), static function ($id) {
            return $id > 0;
        })));

        $variants = [];
        if ($variantIds) {
            $placeholders = implode(',', array_fill(0, count($variantIds), '?'));
            try {
                $stmt = $db->prepare(
                    "SELECT id, name, identifier, type, row_order
                     FROM variants
                     WHERE id IN ($placeholders)
                     ORDER BY
                        CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
                        row_order ASC,
                        id ASC"
                );
                $stmt->execute($variantIds);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $optionsStmt = $db->prepare(
                    "SELECT id, variant_id, option_name, option_value, option_price, row_order
                     FROM variant_options
                     WHERE variant_id = ?
                     ORDER BY row_order ASC"
                );

                foreach ($rows as $row) {
                    $row['id'] = (int)$row['id'];
                    $row['type'] = in_array(($row['type'] ?? ''), ['dropdown', 'text', 'number'], true)
                        ? (string)$row['type']
                        : 'text';
                    $row['options'] = [];

                    if ($row['type'] === 'dropdown') {
                        $optionsStmt->execute([$row['id']]);
                        foreach ($optionsStmt->fetchAll(PDO::FETCH_ASSOC) as $option) {
                            $row['options'][] = [
                                'id' => (int)$option['id'],
                                'name' => (string)($option['option_name'] ?? ''),
                                'value' => (string)($option['option_value'] ?? ''),
                                'price' => round((float)($option['option_price'] ?? 0), 2),
                            ];
                        }
                    }

                    $variants[] = $row;
                }
            } catch (Throwable $e) {
                $variants = [];
            }
        }

        $allowedQuestionTypes = ['text', 'textarea', 'number', 'select', 'checkbox', 'date', 'file'];
        $questions = [];
        foreach (zonelyDrawerJsonArray($questionRaw) as $question) {
            if (!is_array($question)) {
                continue;
            }

            $title = trim((string)($question['question'] ?? $question['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $type = (string)($question['type'] ?? 'text');
            if (!in_array($type, $allowedQuestionTypes, true)) {
                $type = 'text';
            }

            $options = $question['options'] ?? [];
            if (!is_array($options)) {
                $options = preg_split('/\r\n|\r|\n/', (string)$options);
            }
            $options = array_values(array_unique(array_filter(array_map(
                static function ($value) {
                    return trim((string)$value);
                },
                $options
            ), static function ($value) {
                return $value !== '';
            })));

            $questions[] = [
                'question' => $title,
                'type' => $type,
                'required' => !empty($question['required']),
                'options' => $type === 'select' ? $options : [],
            ];
        }

        $extras = [];
        foreach (zonelyDrawerJsonArray($extraRaw) as $extra) {
            if (!is_array($extra)) {
                continue;
            }

            $name = trim((string)($extra['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $mode = (string)($extra['mode'] ?? $extra['selection'] ?? 'single');
            if (!in_array($mode, ['single', 'quantity'], true)) {
                $mode = 'single';
            }

            $extras[] = [
                'name' => $name,
                'price' => round(max(0, (float)($extra['price'] ?? 0)), 2),
                'mode' => $mode,
                'max_quantity' => $mode === 'quantity'
                    ? max(1, (int)($extra['max_quantity'] ?? $extra['maxQuantity'] ?? 1))
                    : 1,
                'required' => !empty($extra['required']),
                'description' => trim((string)($extra['description'] ?? '')),
            ];
        }

        return [
            'variants' => $variants,
            'questions' => $questions,
            'extras' => $extras,
        ];
    }
}

if (!function_exists('zonelyDrawerMinecraftText')) {
    function zonelyDrawerMinecraftText($text): string
    {
        $colors = [
            '0' => '#000000', '1' => '#0000AA', '2' => '#00AA00', '3' => '#00AAAA',
            '4' => '#AA0000', '5' => '#AA00AA', '6' => '#FFAA00', '7' => '#AAAAAA',
            '8' => '#555555', '9' => '#5555FF', 'a' => '#55FF55', 'b' => '#55FFFF',
            'c' => '#FF5555', 'd' => '#FF55FF', 'e' => '#FFFF55', 'f' => '#FFFFFF',
        ];

        $escaped = nl2br(htmlspecialchars((string)$text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
        $open = ['color' => 0, 'bold' => 0, 'strike' => 0, 'underline' => 0, 'italic' => 0];

        $escaped = preg_replace_callback('/§([0-9a-fklmnor])/i', static function ($match) use (&$open, $colors) {
            $code = strtolower($match[1]);
            if ($code === 'r') {
                $close = str_repeat('</i>', $open['italic'])
                    . str_repeat('</u>', $open['underline'])
                    . str_repeat('</s>', $open['strike'])
                    . str_repeat('</b>', $open['bold'])
                    . str_repeat('</span>', $open['color']);
                $open = ['color' => 0, 'bold' => 0, 'strike' => 0, 'underline' => 0, 'italic' => 0];
                return $close;
            }
            if ($code === 'l') { $open['bold']++; return '<b>'; }
            if ($code === 'm') { $open['strike']++; return '<s>'; }
            if ($code === 'n') { $open['underline']++; return '<u>'; }
            if ($code === 'o') { $open['italic']++; return '<i>'; }
            if (isset($colors[$code])) {
                $open['color']++;
                return '<span style="color:' . $colors[$code] . '">';
            }
            return '';
        }, $escaped);

        return $escaped
            . str_repeat('</i>', $open['italic'])
            . str_repeat('</u>', $open['underline'])
            . str_repeat('</s>', $open['strike'])
            . str_repeat('</b>', $open['bold'])
            . str_repeat('</span>', $open['color']);
    }
}

if (!function_exists('zonelyDrawerDateActive')) {
    function zonelyDrawerDateActive($expiry): bool
    {
        $expiry = trim((string)$expiry);
        if ($expiry === '' || $expiry === '1000-01-01 00:00:00') {
            return true;
        }

        $timestamp = strtotime($expiry);
        return $timestamp !== false && $timestamp > time();
    }
}

if (!function_exists('zonelyDrawerDiscountSelection')) {
    function zonelyDrawerDiscountSelection($raw): array
    {
        static $cache = [];

        $raw = trim((string)$raw);
        if (isset($cache[$raw])) {
            return $cache[$raw];
        }

        $selection = [
            'all' => $raw === '0',
            'items' => [],
        ];

        if ($raw === '' || $raw === '0') {
            return $cache[$raw] = $selection;
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $walk = function ($node, $group = '') use (&$walk, &$selection) {
                if (!is_array($node)) {
                    if (is_numeric($node)) {
                        $selection['items'][] = [
                            'product_id' => (int)$node,
                            'order' => null,
                            'group' => (string)$group,
                        ];
                    }
                    return;
                }

                $productId = $node['product_id'] ?? $node['id'] ?? null;
                if (is_numeric($productId)) {
                    $order = $node['order'] ?? null;
                    $selection['items'][] = [
                        'product_id' => (int)$productId,
                        'order' => is_numeric($order) ? (int)$order : null,
                        'group' => (string)$group,
                    ];
                    return;
                }

                foreach ($node as $key => $child) {
                    $walk($child, is_string($key) ? $key : $group);
                }
            };

            $walk($decoded);
            return $cache[$raw] = $selection;
        }

        foreach (preg_split('/\s*,\s*/', $raw, -1, PREG_SPLIT_NO_EMPTY) as $legacyId) {
            if (is_numeric($legacyId)) {
                $selection['items'][] = [
                    'product_id' => (int)$legacyId,
                    'order' => null,
                    'group' => 'legacy',
                ];
            }
        }

        return $cache[$raw] = $selection;
    }
}

if (!function_exists('zonelyDrawerGlobalDiscountApplies')) {
    function zonelyDrawerGlobalDiscountApplies(array $settings, int $productId, $order = null): bool
    {
        $rate = max(0.0, min(100.0, (float)($settings['globaldiscounts'] ?? 0)));
        if ($rate <= 0 || !zonelyDrawerDateActive($settings['globaldiscountsexpiry_at'] ?? '')) {
            return false;
        }

        $selection = zonelyDrawerDiscountSelection($settings['globaldiscountsProducts'] ?? '');
        if ($selection['all']) {
            return true;
        }

        $order = is_numeric($order) ? (int)$order : null;
        foreach ($selection['items'] as $item) {
            if ((int)$item['product_id'] !== $productId) {
                continue;
            }

            if ($item['order'] === null || $order === null || (int)$item['order'] === $order) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('zonelyDrawerCampaignIsLive')) {
    function zonelyDrawerCampaignIsLive(array $row): bool
    {
        $week = trim((string)($row['week'] ?? ''));
        $dayNumbers = [
            _('Pazartesi') => 1,
            _('Salı') => 2,
            _('Çarşamba') => 3,
            _('Perşembe') => 4,
            _('Cuma') => 5,
            _('Cumartesi') => 6,
            _('Pazar') => 7,
            'Monday' => 1,
            'Tuesday' => 2,
            'Wednesday' => 3,
            'Thursday' => 4,
            'Friday' => 5,
            'Saturday' => 6,
            'Sunday' => 7,
        ];

        if (!isset($dayNumbers[$week])) {
            return false;
        }

        $now = new DateTime();
        $today = (clone $now)->setTime(0, 0, 0);
        $daysUntil = ($dayNumbers[$week] - (int)$now->format('N') + 7) % 7;
        $campaignDate = (clone $today)->modify('+' . $daysUntil . ' days');
        $startTime = substr(trim((string)($row['start_date'] ?? '00:00')), 0, 5);
        $endTime = substr(trim((string)($row['end_date'] ?? '23:59')), 0, 5);

        $start = DateTime::createFromFormat('Y-m-d H:i', $campaignDate->format('Y-m-d') . ' ' . $startTime);
        $end = DateTime::createFromFormat('Y-m-d H:i', $campaignDate->format('Y-m-d') . ' ' . $endTime);

        if (!$start) {
            $start = (clone $campaignDate)->setTime(0, 0, 0);
        }
        if (!$end) {
            $end = (clone $campaignDate)->setTime(23, 59, 59);
        }
        if ($end <= $start) {
            $end->modify('+1 day');
        }

        $nowTs = $now->getTimestamp();
        return $nowTs >= $start->getTimestamp() && $nowTs < $end->getTimestamp();
    }
}

if (!function_exists('zonelyDrawerCampaignNormalizeItems')) {
    function zonelyDrawerCampaignNormalizeItems(array $data): array
    {
        $items = [];
        $sourceIndex = 0;

        foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $bucket) {
            foreach (($data[$bucket] ?? []) as $index => $item) {
                if (!is_array($item) || empty($item['product_id'])) {
                    continue;
                }

                $discountRaw = str_replace(',', '.', trim((string)($item['discount_rate'] ?? $item['price'] ?? 0)));
                $displayRaw = str_replace(',', '.', trim((string)($item['display_rate'] ?? $item['chance'] ?? 50)));
                $item['discount_rate'] = is_numeric($discountRaw)
                    ? max(0.0, min(100.0, (float)$discountRaw))
                    : 0.0;
                $item['display_rate'] = is_numeric($displayRaw)
                    ? max(0.0, min(100.0, (float)$displayRaw))
                    : 50.0;
                $item['stock'] = isset($item['stock']) ? (int)$item['stock'] : -1;
                $item['_bucket'] = $bucket;
                $item['_index'] = $index;
                $item['_source_index'] = $sourceIndex;
                $item['_sort_order'] = isset($item['sort_order']) ? (int)$item['sort_order'] : $sourceIndex;
                $items[] = $item;
                $sourceIndex++;
            }
        }

        usort($items, static function (array $left, array $right): int {
            $sort = ($left['_sort_order'] ?? 0) <=> ($right['_sort_order'] ?? 0);
            return $sort !== 0
                ? $sort
                : (($left['_source_index'] ?? 0) <=> ($right['_source_index'] ?? 0));
        });

        return $items;
    }
}

if (!function_exists('zonelyDrawerCampaignSelectItems')) {
    function zonelyDrawerCampaignSelectItems(array $items, int $limit, string $viewerIdentity, string $recordIdentity): array
    {
        $pool = array_values($items);
        $selected = [];
        $seed = hash('sha256', $viewerIdentity . '|' . $recordIdentity);
        $round = 0;

        while (!empty($pool) && count($selected) < max(1, $limit)) {
            $totalWeight = 0;
            foreach ($pool as $item) {
                $rate = max(0.0, min(100.0, (float)($item['display_rate'] ?? 50)));
                $totalWeight += max(0, (int)round($rate * 100));
            }
            if ($totalWeight <= 0) {
                break;
            }

            $number = (int)hexdec(substr(hash('sha256', $seed . '|' . $round), 0, 8));
            $ticket = ($number % $totalWeight) + 1;
            $running = 0;
            $selectedIndex = null;

            foreach ($pool as $index => $item) {
                $rate = max(0.0, min(100.0, (float)($item['display_rate'] ?? 50)));
                $running += max(0, (int)round($rate * 100));
                if ($ticket <= $running) {
                    $selectedIndex = $index;
                    break;
                }
            }

            if ($selectedIndex === null) {
                break;
            }

            $selected[] = $pool[$selectedIndex];
            array_splice($pool, $selectedIndex, 1);
            $round++;
        }

        return $selected;
    }
}

if (!function_exists('zonelyDrawerCampaignViewerIdentity')) {
    function zonelyDrawerCampaignViewerIdentity(): string
    {
        global $getAccount;

        if (!empty($getAccount['id'])) {
            return 'user:' . (int)$getAccount['id'];
        }

        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }

        if (empty($_SESSION['zonely_campaign_guest_identity'])) {
            $_SESSION['zonely_campaign_guest_identity'] = hash(
                'sha256',
                microtime(true)
                . '|'
                . mt_rand()
                . '|'
                . ($_SERVER['REMOTE_ADDR'] ?? '')
                . '|'
                . ($_SERVER['HTTP_USER_AGENT'] ?? '')
            );
        }

        return 'guest:' . (string)$_SESSION['zonely_campaign_guest_identity'];
    }
}

if (!function_exists('zonelyDrawerCampaignItem')) {
    function zonelyDrawerCampaignItem(PDO $db, int $productId, $order = null): array
    {
        static $campaignCache = null;

        if ($campaignCache === null) {
            $campaignCache = [
                'mode' => 'normal',
                'items' => [],
            ];

            try {
                $stmt = $db->query('SELECT * FROM campaings ORDER BY id ASC LIMIT 1');
                $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;

                if ($row && zonelyDrawerCampaignIsLive($row)) {
                    $data = zonelyDrawerJsonArray($row['dataJson'] ?? '[]');
                    $jsonSettings = isset($data['settings']) && is_array($data['settings'])
                        ? $data['settings']
                        : [];
                    $mode = (($row['selection_mode'] ?? '') === 'random')
                        ? 'random'
                        : ((($jsonSettings['selection_mode'] ?? $jsonSettings['display_mode'] ?? 'normal') === 'random')
                            ? 'random'
                            : 'normal');
                    $items = zonelyDrawerCampaignNormalizeItems($data);

                    if ($mode === 'random') {
                        $limit = (int)($row['random_display_count'] ?? 0);
                        if ($limit < 1) {
                            $limit = (int)($jsonSettings['random_display_count'] ?? $jsonSettings['random_count'] ?? 5);
                        }
                        $limit = max(1, $limit);
                        $recordIdentity = implode('|', [
                            (string)($row['id'] ?? 0),
                            (string)($row['updated_at'] ?? $row['created_at'] ?? ''),
                            (string)($row['week'] ?? ''),
                            (string)($row['start_date'] ?? ''),
                            (string)($row['end_date'] ?? ''),
                            (string)$limit,
                            date('o-W'),
                            hash('sha256', (string)($row['dataJson'] ?? '')),
                        ]);
                        $items = zonelyDrawerCampaignSelectItems(
                            $items,
                            $limit,
                            zonelyDrawerCampaignViewerIdentity(),
                            $recordIdentity
                        );
                    }

                    $campaignCache['mode'] = $mode;
                    $campaignCache['items'] = $items;
                }
            } catch (Throwable $e) {
                $campaignCache = [
                    'mode' => 'normal',
                    'items' => [],
                ];
            }
        }

        $order = is_numeric($order) ? (int)$order : null;
        foreach ($campaignCache['items'] as $item) {
            if ((int)($item['product_id'] ?? 0) !== $productId) {
                continue;
            }

            $itemOrder = array_key_exists('order', $item) && is_numeric($item['order'])
                ? (int)$item['order']
                : null;

            if ($order === null && $itemOrder !== null) {
                continue;
            }
            if ($order !== null && $itemOrder !== null && $itemOrder !== $order) {
                continue;
            }

            return [
                'mode' => $campaignCache['mode'],
                'item' => $item,
            ];
        }

        return [
            'mode' => $campaignCache['mode'],
            'item' => null,
        ];
    }
}

if (!function_exists('zonelyDrawerCalculatePrice')) {
    function zonelyDrawerCalculatePrice(
        float $basePrice,
        float $discountedPrice,
        $discountExpiry,
        $discountType,
        int $productId,
        $order,
        array $settings,
        ?array $campaignItem,
        bool $isFree = false
    ): array {
        $basePrice = round(max(0.0, $basePrice), 2);
        $discountedPrice = round(max(0.0, $discountedPrice), 2);

        if ($isFree) {
            $basePrice = 0.0;
            $discountedPrice = 0.0;
        }

        $taxRate = max(0.0, (float)($settings['commission'] ?? 0));
        $discountType = trim((string)$discountType);

        $productDiscountActive = !$isFree
            && $discountType !== 'none'
            && $discountedPrice > 0
            && $discountedPrice < $basePrice
            && zonelyDrawerDateActive($discountExpiry);

        $globalDiscountActive = !$isFree
            && zonelyDrawerGlobalDiscountApplies($settings, $productId, $order);

        $globalRate = max(0.0, min(100.0, (float)($settings['globaldiscounts'] ?? 0)));
        $candidates = ['normal' => $basePrice];

        if ($productDiscountActive) {
            $candidates['product'] = $discountedPrice;
        }

        if ($globalDiscountActive) {
            $candidates['global'] = round($basePrice * (100 - $globalRate) / 100, 2);
        }

        if (!$isFree && is_array($campaignItem)) {
            $campaignPrice = null;
            $campaignRate = null;

            foreach (['discount_rate', 'discount_percent', 'discount'] as $rateKey) {
                if (!array_key_exists($rateKey, $campaignItem)) {
                    continue;
                }

                $rateRaw = str_replace(',', '.', trim((string)$campaignItem[$rateKey]));
                if (is_numeric($rateRaw)) {
                    $campaignRate = max(0.0, min(100.0, (float)$rateRaw));
                    break;
                }
            }

            




            if ($campaignRate === null && array_key_exists('price', $campaignItem)) {
                $legacyRate = str_replace(',', '.', trim((string)$campaignItem['price']));
                if (is_numeric($legacyRate)) {
                    $campaignRate = max(0.0, min(100.0, (float)$legacyRate));
                }
            }

            if ($campaignRate !== null && $campaignRate > 0) {
                $campaignPrice = round($basePrice * (100 - $campaignRate) / 100, 2);
            } else {
                foreach (['campaign_price', 'final_price', 'sale_price', 'discounted_price'] as $priceKey) {
                    if (!array_key_exists($priceKey, $campaignItem)) {
                        continue;
                    }

                    $priceRaw = str_replace(',', '.', trim((string)$campaignItem[$priceKey]));
                    if (is_numeric($priceRaw)) {
                        $campaignPrice = round(max(0.0, (float)$priceRaw), 2);
                        break;
                    }
                }
            }

            if ($campaignPrice !== null && $campaignPrice < $basePrice) {
                $candidates['campaign'] = $campaignPrice;
            }
        }

        $finalBase = min($candidates);
        $source = array_search($finalBase, $candidates, true);
        if ($source === false) {
            $source = 'normal';
        }

        $originalTax = round($basePrice * $taxRate / 100, 2);
        $finalTax = round($finalBase * $taxRate / 100, 2);

        $originalWithTax = round($basePrice + $originalTax, 2);
        $finalWithTax = round($finalBase + $finalTax, 2);
        $discountAmount = round(max(0.0, $basePrice - $finalBase), 2);
        $totalSaving = round(max(0.0, $originalWithTax - $finalWithTax), 2);
        $discountRate = $basePrice > 0
            ? round(($discountAmount / $basePrice) * 100, 2)
            : 0.0;

        return [
            'base' => $basePrice,
            'final_base' => $finalBase,
            'tax_rate' => $taxRate,
            'original_tax' => $originalTax,
            'tax' => $finalTax,
            'original_with_tax' => $originalWithTax,
            'final_with_tax' => $finalWithTax,
            'discount_amount' => $discountAmount,
            'total_saving' => $totalSaving,
            'discount_rate' => $discountRate,
            'has_discount' => $finalBase < $basePrice,
            'source' => $source,
            'product_discount_active' => $productDiscountActive,
            'global_discount_active' => $globalDiscountActive,
            'campaign_discount_active' => isset($candidates['campaign']),
        ];
    }
}

if (!function_exists('zonelyDrawerFindGoldValue')) {
    function zonelyDrawerFindGoldValue(PDO $db, string $bucket, int $productId, $order = null): ?float
    {
        $order = is_numeric($order) ? (int)$order : null;

        try {
            $stmt = $db->query('SELECT gold, jsonProduct FROM golds ORDER BY id DESC');
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data = zonelyDrawerJsonArray($row['jsonProduct'] ?? '{}');
                foreach (($data[$bucket] ?? []) as $entry) {
                    if (!is_array($entry) || (int)($entry['product_id'] ?? 0) !== $productId) {
                        continue;
                    }

                    $entryOrder = array_key_exists('order', $entry) && is_numeric($entry['order'])
                        ? (int)$entry['order']
                        : null;

                    if ($entryOrder !== null && $order !== null && $entryOrder !== $order) {
                        continue;
                    }

                    return is_numeric($row['gold']) ? (float)$row['gold'] : null;
                }
            }
        } catch (Throwable $e) {
            return null;
        }

        return null;
    }
}

if (!function_exists('zonelyDrawerFindOption')) {
    function zonelyDrawerFindOption(array $items, $order = null): ?array
    {
        if ($order !== null && is_numeric($order)) {
            foreach ($items as $item) {
                if (is_array($item) && isset($item['order']) && (int)$item['order'] === (int)$order) {
                    return $item;
                }
            }
        }

        foreach ($items as $item) {
            if (is_array($item)) {
                return $item;
            }
        }

        return null;
    }
}

if (!function_exists('zonelyDrawerPacketNames')) {
    function zonelyDrawerPacketNames(PDO $db, array $packetData): array
    {
        $entries = [];
        $productIds = [];

        foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $bucket) {
            foreach (($packetData[$bucket] ?? []) as $entry) {
                if (!is_array($entry) || empty($entry['product_id'])) {
                    continue;
                }
                $entry['_bucket'] = $bucket;
                $entries[] = $entry;
                $productIds[] = (int)$entry['product_id'];
            }
        }

        $productIds = array_values(array_unique(array_filter($productIds)));
        if (!$productIds) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        $stmt = $db->prepare(
            "SELECT id, name, productType, gametype, plugin_data, skin_data, cosmetic_data
             FROM products
             WHERE id IN ($placeholders)"
        );
        $stmt->execute($productIds);

        $products = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $products[(int)$row['id']] = $row;
        }

        $names = [];
        foreach ($entries as $entry) {
            $productId = (int)$entry['product_id'];
            $product = $products[$productId] ?? null;
            if (!$product) {
                continue;
            }

            if (($product['productType'] ?? '') !== 'minecraft') {
                $names[] = ['html' => false, 'value' => (string)($product['name'] ?? '')];
                continue;
            }

            $gametype = (int)($product['gametype'] ?? 0);
            if ($gametype === 1) {
                $option = zonelyDrawerFindOption(
                    zonelyDrawerJsonArray($product['plugin_data'] ?? '[]'),
                    $entry['order'] ?? null
                );
                if ($option && trim((string)($option['name'] ?? '')) !== '') {
                    $names[] = ['html' => false, 'value' => (string)$option['name']];
                }
                continue;
            }

            if ($gametype === 2 || $gametype === 3) {
                $option = zonelyDrawerFindOption(
                    zonelyDrawerJsonArray($product['skin_data'] ?? '[]'),
                    $entry['order'] ?? null
                );
                if ($option) {
                    $mcName = trim((string)($option['mcname'] ?? ''));
                    $name = trim((string)($option['name'] ?? ''));
                    $names[] = [
                        'html' => false,
                        'value' => $mcName !== '' ? $mcName . ' ' . _('Skini') : $name,
                    ];
                }
                continue;
            }

            if ($gametype === 4) {
                $option = zonelyDrawerFindOption(
                    zonelyDrawerJsonArray($product['cosmetic_data'] ?? '[]'),
                    $entry['order'] ?? null
                );
                if ($option) {
                    $name = trim((string)($option['name'] ?? ''));
                    if ($name !== '') {
                        $names[] = ['html' => false, 'value' => $name];
                    } elseif (!empty($option['cosmetic_id'])) {
                        $names[] = [
                            'html' => true,
                            'value' => '<span class="cosmetic-container" data-id="'
                                . htmlspecialchars((string)$option['cosmetic_id'], ENT_QUOTES, 'UTF-8')
                                . '" data-type="'
                                . htmlspecialchars((string)($option['cosmetic_type'] ?? ''), ENT_QUOTES, 'UTF-8')
                                . '"><span class="cosmetic_text"></span></span>',
                        ];
                    }
                }
            }
        }

        return $names;
    }
}

if (!function_exists('zonelyDrawerError')) {
    function zonelyDrawerError($message): void
    {
        echo '<div class="zonely-drawer-error alert alert-danger" data-zonely-error="1">'
            . htmlspecialchars((string)$message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            . '</div>';
    }
}

$aliases = [
    'normal' => 'product',
    'packet-product' => 'packet',
    'skin_affiliation' => 'skin-affiliation',
    'gold' => 'gold-product',
];

// Wrapper tarafından belirlenen görünüm sorgu parametresinden daha önceliklidir.
// Böylece Minecraft/skin/kozmetik istekleri normal ürün görünümüne düşemez.
$forcedDrawerView = isset($zonelyDrawerView) ? trim((string)$zonelyDrawerView) : '';
$view = $forcedDrawerView !== ''
    ? $forcedDrawerView
    : trim((string)($_GET['view'] ?? $_GET['type'] ?? 'product'));
$view = $aliases[$view] ?? $view;

$allowedViews = [
    'product',
    'packet',
    'minecraft',
    'skin-affiliation',
    'skin',
    'cosmetic',
    'gold-product',
    'minecraft-gold',
    'skin-affiliation-gold',
    'skin-gold',
    'cosmetic-gold',
    'auction',
];

if (!in_array($view, $allowedViews, true)) {
    zonelyDrawerError(_('Geçersiz ürün gösterim türü.'));
    return;
}

$productId = (int)($_GET['id'] ?? 0);
$order = isset($_GET['order']) && $_GET['order'] !== '' ? (int)$_GET['order'] : null;
$isGold = strpos($view, 'gold') !== false;
$baseView = str_replace(['gold-', '-gold'], ['', ''], $view);
if ($view === 'gold-product') {
    $baseView = 'product';
}

if ($productId <= 0) {
    zonelyDrawerError(_('Geçersiz ürün bilgisi.'));
    return;
}

$model = [
    'view' => $view,
    'base_view' => $baseView,
    'is_gold' => $isGold,
    'product_id' => $productId,
    'order' => $order,
    'title' => '',
    'details' => '',
    'image' => '',
    'title_html' => false,
    'base_price' => 0.0,
    'discounted_price' => 0.0,
    'discount_expiry' => '1000-01-01 00:00:00',
    'discount_type' => 'none',
    'is_free' => false,
    'stock' => -1,
    'stock_visible' => false,
    'hide_stock' => false,
    'packet_names' => [],
    'buy_url' => '',
    'buy_fields' => [],
    'user_fields' => [],
    'cart_key' => null,
    'cart_value' => null,
    'cart_order' => null,
    'coupon_mode' => 'direct',
    'coupon_preview' => !$isGold,
    'dialog_class' => $baseView === 'product' || $baseView === 'packet'
        ? 'product-container-two'
        : 'product-container4',
    'gold_bucket' => 'normal',
    'sales_variants' => [],
    'sales_questions' => [],
    'sales_extras' => [],
    'comparison_items' => [],
    'comparison_features' => [],
];

try {
    if ($baseView === 'packet') {
        $stmt = $db->prepare(
            'SELECT PP.*, PP.id AS packet_id, PP.name AS packet_name, PP.products AS packet_products,
                    PC.slug AS category_slug
             FROM productpackets PP
             LEFT JOIN productcategories PC ON PC.id = PP.category_id
             WHERE PP.id = ?
             LIMIT 1'
        );
        $stmt->execute([$productId]);
        $packet = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$packet) {
            throw new RuntimeException(_('Ürün paketi bulunamadı.'));
        }

        if ((int)($packet['productsStatus'] ?? 0) === 1) {
            $expiry = strtotime((string)($packet['expiry_at'] ?? ''));
            if ($expiry !== false && $expiry < time()) {
                throw new RuntimeException(_('Bu ürün paketi süresi dolduğu için görüntülenemiyor.'));
            }
        }

        $model['title'] = (string)($packet['packet_name'] ?? '');
        $model['details'] = (string)($packet['details'] ?? '');
        if (!empty($packet['image_id']) && !empty($packet['image_type'])) {
            $model['image'] = '/Files/Assets/img/store/packets/' . rawurlencode((string)$packet['image_id']) . '.' . rawurlencode((string)$packet['image_type']);
        }
        $model['base_price'] = (float)($packet['price'] ?? 0);
        $model['discount_type'] = 'none';
        $model['packet_names'] = zonelyDrawerPacketNames(
            $db,
            zonelyDrawerJsonArray($packet['packet_products'] ?? '[]')
        );
        $model['buy_url'] = getControllers('Buys', 'Buy');
        $model['buy_fields']['packets_id'] = $productId;
        $model['user_fields'] = [];
        $model['cart_key'] = 'packets_id';
        $model['cart_value'] = $productId;
        $model['coupon_mode'] = 'percent';
    } elseif ($baseView === 'auction') {
        $stmt = $db->prepare(
            'SELECT AI.*, AUS.name AS server_name
             FROM auction_items AI
             LEFT JOIN auctionservers AUS ON AUS.id = AI.server_id
             WHERE AI.id = ?
               AND AI.approved = 1
               AND AI.buyer_user_id IS NULL
             LIMIT 1'
        );
        $stmt->execute([$productId]);
        $auction = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$auction) {
            throw new RuntimeException(_('Mezat ürünü bulunamadı veya daha önce satıldı.'));
        }

        $model['title_html'] = true;
        $model['title'] = zonelyDrawerMinecraftText($auction['custom_title'] ?? _('Mezat Ürünü'));

        $detailParts = [];
        if (trim((string)($auction['description'] ?? '')) !== '') {
            $detailParts[] = '<div class="zonely-auction-description">'
                . zonelyDrawerMinecraftText($auction['description'])
                . '</div>';
        }
        if (trim((string)($auction['server_name'] ?? '')) !== '') {
            $detailParts[] = '<div><strong>' . _('Sunucu') . ':</strong> '
                . htmlspecialchars((string)$auction['server_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '</div>';
        }
        if (trim((string)($auction['material'] ?? '')) !== '') {
            $detailParts[] = '<div><strong>' . _('Eşya') . ':</strong> '
                . htmlspecialchars((string)$auction['material'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '</div>';
        }
        if (trim((string)($auction['enchantments'] ?? '')) !== '') {
            $detailParts[] = '<div><strong>' . _('Büyüler') . ':</strong> '
                . htmlspecialchars((string)$auction['enchantments'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                . '</div>';
        }
        $detailParts[] = '<div><strong>' . _('Adet') . ':</strong> '
            . max(1, (int)($auction['quantity'] ?? 1))
            . '</div>';

        $model['details'] = implode('', $detailParts);
        if (trim((string)($auction['material'] ?? '')) !== '') {
            $model['image'] = 'https://minecraftitemids.com/item/128/' . rawurlencode((string)$auction['material']) . '.png';
        }
        $model['base_price'] = max(0.0, (float)($auction['credit_cost'] ?? 0));
        $model['discounted_price'] = max(0.0, (float)($auction['discounted_price'] ?? 0));
        $model['discount_expiry'] = $auction['discount_expiry'] ?? '1000-01-01 00:00:00';
        $model['discount_type'] = (string)($auction['discount_type'] ?? 'none');
        $model['stock'] = 1;
        $model['stock_visible'] = true;
        $model['hide_stock'] = false;
        $model['buy_url'] = getControllers('Buys', 'UnifiedBuy');
        $model['buy_fields']['auctionid'] = $productId;
        $model['user_fields'] = [];
        $model['cart_key'] = 'auctions_id';
        $model['cart_value'] = $productId;
        $model['coupon_mode'] = 'direct';
    } elseif ($baseView === 'product') {
        $stmt = $db->prepare(
            'SELECT P.*, P.id AS product_id, P.name AS product_name
             FROM products P
             WHERE P.id = ?
             LIMIT 1'
        );
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            throw new RuntimeException(_('Ürün bulunamadı.'));
        }

        $version = '';
        try {
            $versionStmt = $db->prepare('SELECT version FROM updates WHERE productid = ? ORDER BY id DESC LIMIT 1');
            $versionStmt->execute([$productId]);
            $version = trim((string)$versionStmt->fetchColumn());
        } catch (Throwable $e) {
            $version = '';
        }

        $model['title'] = trim((string)($product['product_name'] ?? '') . ' ' . $version);
        $model['details'] = (string)($product['details'] ?? '');
        if (!empty($product['image_id']) && !empty($product['image_type'])) {
            $model['image'] = '/Files/Assets/img/store/products/' . rawurlencode((string)$product['image_id']) . '.' . rawurlencode((string)$product['image_type']);
        }
        $model['base_price'] = (float)($product['price'] ?? 0);
        $model['discounted_price'] = (float)($product['discountedPrice'] ?? 0);
        $model['discount_expiry'] = $product['discountexpiry_at'] ?? '1000-01-01 00:00:00';
        $model['discount_type'] = $model['discounted_price'] > 0 ? 'fixed' : 'none';
        $model['is_free'] = (int)($product['paidFreeStatus'] ?? 0) === 1;
        $model['stock'] = (int)($product['stock'] ?? -1);
        $model['stock_visible'] = $model['stock'] !== -1;
        $model['gold_bucket'] = 'normal';

        $salesOptions = zonelyDrawerLoadSalesOptions(
            $db,
            $product['variant_ids'] ?? '[]',
            $product['product_questions'] ?? '[]',
            $product['extra_services'] ?? '[]'
        );
        $model['sales_variants'] = $salesOptions['variants'];
        $model['sales_questions'] = $salesOptions['questions'];
        $model['sales_extras'] = $salesOptions['extras'];

        if ($isGold) {
            $model['buy_url'] = getControllers('Buys', 'GoldBuy');
            $model['user_fields'] = [
                ['key' => 'domainadress', 'label' => _('Alan Adı'), 'placeholder' => _('Örnek') . ': example.com'],
            ];
        } else {
            $model['buy_url'] = getControllers('Buys', 'Buy');
            if (($addons['smmPanel'] ?? 0) == 1) {
                $model['user_fields'] = [
                    ['key' => 'smmDescription', 'label' => _('Açıklama'), 'placeholder' => _('Buraya gönderilecek sosyal konumu yazın.')],
                ];
            } else {
                $model['user_fields'] = [
                    ['key' => 'domainadress', 'label' => _('Alan Adı'), 'placeholder' => _('Örnek') . ': example.com'],
                    ['key' => 'licenseadress', 'label' => _('Lisans Adresi'), 'placeholder' => _('Sunucu sayısal IP adresi')],
                ];
            }
            $model['cart_key'] = 'productid';
            $model['cart_value'] = $productId;
        }

        $model['buy_fields']['productid'] = $productId;
    } else {
        $stmt = $db->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product || ($product['productType'] ?? '') !== 'minecraft') {
            throw new RuntimeException(_('Oyun içi ürün bulunamadı.'));
        }

        $expectedGameType = [
            'minecraft' => 1,
            'skin-affiliation' => 2,
            'skin' => 3,
            'cosmetic' => 4,
        ][$baseView] ?? 0;

        if ($expectedGameType > 0 && (int)($product['gametype'] ?? 0) !== $expectedGameType) {
            throw new RuntimeException(_('Ürün türü eşleşmiyor.'));
        }

        $dataColumn = $expectedGameType === 1
            ? 'plugin_data'
            : ($expectedGameType === 4 ? 'cosmetic_data' : 'skin_data');
        $items = zonelyDrawerJsonArray($product[$dataColumn] ?? '[]');
        $selected = zonelyDrawerFindOption($items, $order);

        if ($baseView === 'minecraft' && count($items) > 1) {
            $model['comparison_items'] = array_values(array_filter($items, static function ($item) {
                return is_array($item);
            }));
            $model['comparison_features'] = zonelyDrawerNormalizeComparisonFeatures($product['plugin_features'] ?? '[]');
        }

        if (!$selected) {
            throw new RuntimeException(_('Alt ürün bulunamadı.'));
        }

        $selectedOrder = isset($selected['order']) && is_numeric($selected['order'])
            ? (int)$selected['order']
            : $order;
        $model['order'] = $selectedOrder;

        if ($baseView === 'cosmetic' && trim((string)($selected['name'] ?? '')) === '' && !empty($selected['cosmetic_id'])) {
            $model['title_html'] = true;
            $model['title'] = '<span id="cosmetic_container_one" class="cosmetic-container" data-id="'
                . htmlspecialchars((string)$selected['cosmetic_id'], ENT_QUOTES, 'UTF-8')
                . '" data-type="'
                . htmlspecialchars((string)($selected['cosmetic_type'] ?? ''), ENT_QUOTES, 'UTF-8')
                . '"><span class="cosmetic_text"></span></span>';
        } elseif ($baseView === 'skin') {
            $mcName = trim((string)($selected['mcname'] ?? ''));
            $name = trim((string)($selected['name'] ?? ''));
            $skinTitle = trim($name . ' ' . $mcName);
            $model['title'] = $skinTitle !== '' ? $skinTitle . ' ' . _('Skini') : _('Oyun İçi Skin');
        } else {
            $model['title'] = trim((string)($selected['name'] ?? ''));
        }

        if ($baseView === 'cosmetic') {
            if ($model['title_html']) {
                $model['title'] .= ' <span class="zonely-cosmetic-title-suffix">' . _('Kozmetiği') . '</span>';
            } elseif (trim((string)$model['title']) !== '') {
                $model['title'] = trim((string)$model['title']) . ' ' . _('Kozmetiği');
            }
        }

        $model['details'] = (string)($selected['details'] ?? '');
        if (trim((string)($selected['image'] ?? '')) !== '') {
            $model['image'] = (string)$selected['image'];
        }
        $model['base_price'] = (float)($selected['price'] ?? 0);
        $model['discounted_price'] = (float)($selected['discounted_price'] ?? 0);
        $model['discount_expiry'] = $selected['discount_expiry'] ?? '1000-01-01 00:00:00';
        $model['discount_type'] = $selected['discount_type'] ?? 'none';
        $model['stock'] = (($selected['stock_type'] ?? 'unlimited') === 'limited')
            ? (int)($selected['stock'] ?? 0)
            : -1;
        $model['stock_visible'] = $model['stock'] !== -1;
        $model['gold_bucket'] = $expectedGameType === 1
            ? 'plugin_data'
            : ($expectedGameType === 4 ? 'cosmetic_data' : 'skin_data');

        $salesOptions = zonelyDrawerLoadSalesOptions(
            $db,
            $selected['variant_ids'] ?? $selected['variantIDs'] ?? [],
            $selected['product_questions'] ?? $selected['productQuestions'] ?? [],
            $selected['extra_services'] ?? $selected['extraServices'] ?? []
        );
        $model['sales_variants'] = $salesOptions['variants'];
        $model['sales_questions'] = $salesOptions['questions'];
        $model['sales_extras'] = $salesOptions['extras'];

        if ($baseView === 'minecraft') {
            $model['buy_url'] = getControllers('Buys', $isGold ? 'MinecraftGoldBuy' : 'MinecraftBuy');
            $model['buy_fields']['productid'] = $productId;
            $model['buy_fields']['orderid'] = $selectedOrder;
            if (!$isGold) {
                $model['cart_key'] = 'productid';
                $model['cart_value'] = $productId;
                $model['cart_order'] = $selectedOrder;
            }
        } elseif ($baseView === 'skin-affiliation') {
            $model['buy_url'] = getControllers('Buys', $isGold ? 'SkinAffiliationGoldBuy' : 'SkinAffiliationBuy');
            $model['buy_fields']['productid'] = $productId;
            if ($selectedOrder !== null) {
                $model['buy_fields']['orderid'] = $selectedOrder;
            }
            if (!$isGold) {
                $model['user_fields'] = [];
                $model['cart_key'] = 'skinaffiliation_id';
                $model['cart_value'] = $productId;
            }
        } elseif ($baseView === 'skin') {
            $model['buy_url'] = getControllers('Buys', $isGold ? 'SkinAffiliationGoldBuy' : 'SkinAffiliationBuy');
            $model['buy_fields']['productid'] = $productId;
            if (!$isGold) {
                $model['user_fields'] = [];
                $model['cart_key'] = 'skin_id';
                $model['cart_value'] = $productId;
            }
        } elseif ($baseView === 'cosmetic') {
            $model['buy_url'] = getControllers('Buys', $isGold ? 'CosmeticsGoldBuy' : 'CosmeticsBuy');
            $model['buy_fields']['productid'] = $productId;
            if (!$isGold) {
                $model['cart_key'] = 'cosmetic_id';
                $model['cart_value'] = $productId;
                $model['coupon_mode'] = 'percent';
            }
        }
    }
} catch (Throwable $e) {
    zonelyDrawerError($e->getMessage());
    return;
}






$model['buy_url'] = getControllers('Buys', 'UnifiedBuy');
$model['buy_fields'] = [
    'view'      => $baseView,
    'payment'   => $isGold ? 'gold' : 'credit',
    'productid' => $productId,
];

if ($baseView === 'auction') {
    // Eski istemcilerle uyumluluk için auctionid de gönderilir;
    // satın alma işlemini artık UnifiedBuy tamamlar.
    $model['buy_fields']['auctionid'] = $productId;
} elseif ($baseView === 'packet') {
    $model['buy_fields']['packets_id'] = $productId;

    if ($model['order'] !== null) {
        $model['buy_fields']['orderid'] = (int)$model['order'];
    }
}

$campaign = ['mode' => 'normal', 'item' => null];
if (!$isGold && !in_array($baseView, ['packet', 'auction'], true)) {
    $campaign = zonelyDrawerCampaignItem($db, $productId, $model['order']);
}

if (!$isGold && is_array($campaign['item'])) {
    if (($campaign['mode'] ?? 'normal') === 'normal' && array_key_exists('stock', $campaign['item'])) {
        $campaignStock = (int)$campaign['item']['stock'];
        $realStock = (int)$model['stock'];

        if ($campaignStock === -1) {
            $effectiveStock = $realStock;
        } elseif ($realStock === -1) {
            $effectiveStock = $campaignStock;
        } else {
            $effectiveStock = min($realStock, $campaignStock);
        }

        $model['stock'] = $effectiveStock;
        $model['stock_visible'] = $effectiveStock !== -1;
    }
    $model['hide_stock'] = ($campaign['mode'] ?? 'normal') === 'random';
}

if ($isGold) {
    $goldValue = zonelyDrawerFindGoldValue(
        $db,
        $model['gold_bucket'],
        $productId,
        $model['order']
    );

    if ($goldValue === null) {
        zonelyDrawerError(_('Bu ürün için Gold fiyatı bulunamadı.'));
        return;
    }

    $price = [
        'base' => $goldValue,
        'final_base' => $goldValue,
        'tax_rate' => 0.0,
        'original_tax' => 0.0,
        'tax' => 0.0,
        'original_with_tax' => $goldValue,
        'final_with_tax' => $goldValue,
        'discount_amount' => 0.0,
        'total_saving' => 0.0,
        'discount_rate' => 0.0,
        'has_discount' => false,
        'source' => 'gold',
        'product_discount_active' => false,
        'global_discount_active' => false,
        'campaign_discount_active' => false,
    ];
} else {
    $price = zonelyDrawerCalculatePrice(
        (float)$model['base_price'],
        (float)$model['discounted_price'],
        $model['discount_expiry'],
        $model['discount_type'],
        $productId,
        $model['order'],
        $getSettings,
        is_array($campaign['item']) ? $campaign['item'] : null,
        (bool)$model['is_free']
    );
}









$currencyName = $isGold
    ? _('Gold')
    : trim((string)($getSettings['cashName'] ?? _('Kredi')));

if (!$isGold && $currencyName === '') {
    $currencyName = _('Kredi');
}

$paymentCurrencyName = $currencyName;







$displayCurrencyCode = 'TRY';
$displayCurrencyRate = 1.0;
$displayCurrencySymbol = '₺';
$displayCurrencyPosition = 'suffix';

if ($isGold) {
    $displayCurrencyCode = 'GOLD';
    $displayCurrencyRate = 1.0;
    $displayCurrencySymbol = _('Gold');
    $displayCurrencyPosition = 'suffix';
} else {
    $requestedCurrencyCode = strtoupper(trim((string)($_COOKIE['active_currency'] ?? 'TRY')));
    $requestedCurrencyCode = preg_replace('/[^A-Z0-9_-]/', '', $requestedCurrencyCode);

    if ($requestedCurrencyCode === '') {
        $requestedCurrencyCode = 'TRY';
    }

    try {
        $currencyStmt = $db->prepare(
            'SELECT code, rate, symbol
             FROM currencies
             WHERE code = ?
               AND is_active = 1
             LIMIT 1'
        );
        $currencyStmt->execute([$requestedCurrencyCode]);
        $activeCurrency = $currencyStmt->fetch(PDO::FETCH_ASSOC);

        if (is_array($activeCurrency)) {
            $resolvedCode = mvc_currency_code($activeCurrency['code'] ?? 'TRY');
            $resolvedRate = (float)($activeCurrency['rate'] ?? 1);

            $displayCurrencyCode = $resolvedCode !== '' ? $resolvedCode : 'TRY';
            $displayCurrencyRate = $resolvedRate > 0 ? $resolvedRate : 1.0;
            $displayCurrencySymbol = mvc_currency_symbol(
                $displayCurrencyCode,
                $activeCurrency['symbol'] ?? ''
            );
            $displayCurrencyPosition = $displayCurrencyCode === 'TRY'
                ? 'suffix'
                : 'prefix';
        }
    } catch (Throwable $e) {
        $displayCurrencyCode = 'TRY';
        $displayCurrencyRate = 1.0;
        $displayCurrencySymbol = '₺';
        $displayCurrencyPosition = 'suffix';
    }
}

if (!$isGold) {
    $displayContext = \ZonelyDisplayCurrency::context();
    $displayCurrencyCode = $displayContext['code'];
    $displayCurrencyRate = $displayContext['rate'];
    $displayCurrencySymbol = mvc_currency_symbol($displayCurrencyCode, $displayContext['symbol']);
    $displayCurrencyPosition = $displayCurrencyCode === 'TRY' ? 'suffix' : 'prefix';
}
$GLOBALS['__ZONELY_DRAWER_DISPLAY_CURRENCY__'] = [
    'code' => $displayCurrencyCode,
    'rate' => $displayCurrencyRate,
    'symbol' => $displayCurrencySymbol,
    'position' => $displayCurrencyPosition,
];

$showSalesOptions = !$isGold && (
    !empty($model['sales_variants'])
    || !empty($model['sales_questions'])
    || !empty($model['sales_extras'])
);

$outOfStock = (int)$model['stock'] === 0;

// Adet seçimi arayüzden gelir; API tarafı daha sonra aynı `quantity` alanını kullanabilir.
$quantityMax = $baseView === 'auction'
    ? 1
    : (((int)$model['stock'] === 0) ? 1 : (((int)$model['stock'] > 0) ? (int)$model['stock'] : 99));
$quantityMax = max(1, min(999, $quantityMax));
$requestedQuantity = (int)($_GET['quantity'] ?? 1);
$quantity = max(1, min($quantityMax, $requestedQuantity));
$quantityKey = $view . ':' . $productId . ':' . ($model['order'] !== null ? (int)$model['order'] : '');
$sourceQuantityKey = preg_replace('/[^a-zA-Z0-9:_-]/', '', (string)($_GET['quantity_key'] ?? ''));
if ($sourceQuantityKey === '') {
    $sourceQuantityKey = $quantityKey;
}

$isPacketDrawer = $baseView === 'packet';
$isNormalProductDrawer = $baseView === 'product';
$isGameDrawer = !$isPacketDrawer && !$isNormalProductDrawer;
$showCoupon = !$isGold && !$isPacketDrawer;
$showUserFields = $isNormalProductDrawer && !empty($model['user_fields']);
$showStock = !$isGold && !$isPacketDrawer && !$model['hide_stock']
    && ($model['stock_visible'] || (int) $model['stock'] < 0);
$showTax = !$isGold && (float)$price['tax'] > 0;
$cashbackRate = !$isGold
    ? max(0.0, min(100.0, (float)($getSettings['cashback'] ?? 0)))
    : 0.0;
$showCashback = !$isGold && $cashbackRate > 0;
$initialCashbackAmount = $showCashback
    ? round((float)$price['final_with_tax'] * $quantity * $cashbackRate / 100, 2)
    : 0.0;
$showCart = !$isGold && $model['cart_key'] !== null;
$modalId = $isNormalProductDrawer ? 'prodduct_view' : 'category_edit';
$dialogClass = ($isNormalProductDrawer || $isPacketDrawer)
    ? 'product-container-two'
    : 'product-container4';

$compatibilityClasses = [
    'product' => 'inputProduct',
    'minecraft' => 'inputProduct',
    'skin-affiliation' => 'inputSkin',
    'skin' => 'inputOneSkin',
    'cosmetic' => 'inputCosmetic',
    'packet' => 'inputPackets',
    'auction' => 'inputAuctions',
];
$compatibilityClass = $compatibilityClasses[$baseView] ?? 'inputProduct';

if (!function_exists('zonelyDrawerFormatDisplayMoney')) {
    function zonelyDrawerFormatDisplayMoney($amount, bool $isGold, string $currencyLabel): string
    {
        if ($isGold) {
            return number_format((float)$amount, zonelyPriceDisplayDecimals(), ',', '.') . ' ' . _('Gold');
        }

        $creditAmount = max(0.0, (float)$amount);
        $creditLabel = htmlspecialchars(trim($currencyLabel), ENT_QUOTES, 'UTF-8');

        $display = $GLOBALS['__ZONELY_DRAWER_DISPLAY_CURRENCY__'] ?? [];
        $rate = (float)($display['rate'] ?? 1);
        if ($rate <= 0) {
            $rate = 1.0;
        }

        $code = mvc_currency_code($display['code'] ?? 'TRY');
        $symbol = mvc_currency_symbol($code, $display['symbol'] ?? '');

        $moneyAmount = number_format($creditAmount * $rate, zonelyPriceDisplayDecimals(), ',', '.');
        if (zonelyHideCurrencySymbol()) {
            return trim($moneyAmount . ' ' . htmlspecialchars($currencyLabel, ENT_QUOTES, 'UTF-8'));
        }
        $safeSymbol = htmlspecialchars($symbol, ENT_QUOTES, 'UTF-8');
        $moneyText = (($display['position'] ?? 'suffix') === 'prefix')
            ? trim($safeSymbol . ' ' . $moneyAmount)
            : trim($moneyAmount . ' ' . $safeSymbol);

        return trim($moneyText . ($creditLabel !== '' ? ' ' . $creditLabel : ''));


    }
}

if (!function_exists('zonelyDrawerFormatTopPrice')) {
    function zonelyDrawerFormatTopPrice(array $price, bool $isGold, string $currencyLabel): string
    {
        return zonelyDrawerFormatDisplayMoney($price['final_with_tax'], $isGold, $currencyLabel);
    }
}

if (!function_exists('zonelyDrawerFormatTotalPrice')) {
    function zonelyDrawerFormatTotalPrice(array $price, bool $isGold, string $currencyLabel): string
    {
        return zonelyDrawerFormatDisplayMoney($price['final_with_tax'], $isGold, $currencyLabel);
    }
}

if (!function_exists('zonelyDrawerDiscountSourceLabel')) {
    function zonelyDrawerDiscountSourceLabel(string $source): string
    {
        $labels = [
            'product' => _('Ürün İndirimi'),
            'global' => _('Toplu İndirim'),
            'campaign' => _('Kampanya İndirimi'),
        ];

        return $labels[$source] ?? _('İndirim');
    }
}
ZONELY_DRAWER_CODE,
    ],
    'value_dialog_class' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ' ' . $dialogClass;
ZONELY_DRAWER_CODE,
    ],
    'value_modal_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $modalId;
ZONELY_DRAWER_CODE,
    ],
    'value_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($view, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_base_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($baseView, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_is_gold' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $isGold ? 'gold' : 'credit';
ZONELY_DRAWER_CODE,
    ],
    'value_product_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $productId;
ZONELY_DRAWER_CODE,
    ],
    'value_model_order' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $model['order'] !== null ? (int)$model['order'] : '';
ZONELY_DRAWER_CODE,
    ],
    'value_model_buy_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$model['buy_url'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'controller_url_carts_cart_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(getControllers('Carts', 'CartView'), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_model_cart_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($model['cart_key'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_model_cart_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($model['cart_value'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_model_cart_order' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $model['cart_order'] !== null ? (int)$model['cart_order'] : '';
ZONELY_DRAWER_CODE,
    ],
    'value_model_coupon_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$model['coupon_mode'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_show_coupon' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $showCoupon ? '1' : '0';
ZONELY_DRAWER_CODE,
    ],
    'value_currency_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($currencyName, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_payment_currency_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($paymentCurrencyName, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_price_decimals' => [
        'kind' => 'php',
        'code' => 'echo zonelyPriceDisplayDecimals($getSettings ?? null);',
    ],
    'value_hide_currency_symbol' => [
        'kind' => 'php',
        'code' => 'echo (int)zonelyHideCurrencySymbol($getSettings ?? null);',
    ],
    'value_display_currency_code' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($displayCurrencyCode, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_display_currency_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format($displayCurrencyRate, 8, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_display_currency_symbol' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($displayCurrencySymbol, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_display_currency_position' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($displayCurrencyPosition, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_price_final_with_tax' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['final_with_tax'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_final_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['final_base'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['base'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_tax_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['tax_rate'], 4, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_original_with_tax' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['original_with_tax'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_discount_amount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['discount_amount'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_tax' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['tax'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_cashback_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format($cashbackRate, 4, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_final_with_tax_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['final_with_tax'] * $quantity, 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_show_sales_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $showSalesOptions ? '1' : '0';
ZONELY_DRAWER_CODE,
    ],
    'value_quantity_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($quantityKey, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_source_quantity_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($sourceQuantityKey, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_quantity_max' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $quantityMax;
ZONELY_DRAWER_CODE,
    ],
    'value_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $quantity;
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $outOfStock ? '1' : '0';
ZONELY_DRAWER_CODE,
    ],
    'value_settings_direct_purchase_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (!$isGold && (int)($getSettings['directPurchaseStatus'] ?? 0) === 1) ? '1' : '0';
ZONELY_DRAWER_CODE,
    ],
    'value_model_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(trim(strip_tags((string)$model['title'])), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_model_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$model['image'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'if_trim_string_model_image' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (trim((string)$model['image']) !== ''):
ZONELY_DRAWER_CODE,
    ],
    'value_model_image_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$model['image'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_model_title_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(trim(strip_tags((string)$model['title'])), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'else_product_view_unified' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_model_title_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($model['title_html']):
ZONELY_DRAWER_CODE,
    ],
    'value_model_title_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $model['title'];
ZONELY_DRAWER_CODE,
    ],
    'else_product_view_unified_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'value_model_title_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$model['title'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'render_product_comparison' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$comparisonItems = is_array($model['comparison_items'] ?? null) ? $model['comparison_items'] : [];
$comparisonFeatures = is_array($model['comparison_features'] ?? null) ? $model['comparison_features'] : [];

if ($baseView === 'minecraft' && !$isGold && count($comparisonItems) > 1 && !empty($comparisonFeatures)) {
    $comparisonColumns = count($comparisonItems);
    $currentOrder = $model['order'] !== null ? (int)$model['order'] : null;
    $comparisonTitle = htmlspecialchars(_('Özellik Karşılaştırması'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $featuresLabel = htmlspecialchars(_('Özellikler'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $viewLabel = htmlspecialchars(_('Görüntüle'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    echo '<section class="zonely-shop-unified-comparison" data-zonely-product-comparison="1">';
    echo '<div class="zonely-shop-unified-comparison-head"><h3>' . $comparisonTitle . '</h3><span>' . $comparisonColumns . '</span></div>';
    echo '<div class="zonely-shop-unified-comparison-scroll">';
    echo '<div class="zonely-shop-unified-comparison-grid" style="--zonely-comparison-columns:' . $comparisonColumns . '">';
    echo '<div class="zonely-shop-unified-comparison-corner">' . $featuresLabel . '</div>';

    foreach ($comparisonItems as $comparisonIndex => $comparisonItem) {
        if (!is_array($comparisonItem)) {
            continue;
        }

        $comparisonOrder = isset($comparisonItem['order']) && is_numeric($comparisonItem['order'])
            ? (int)$comparisonItem['order']
            : (int)$comparisonIndex;
        $comparisonName = trim((string)($comparisonItem['name'] ?? ''));
        if ($comparisonName === '') {
            $comparisonName = _('Ürün') . ' ' . ($comparisonIndex + 1);
        }
        $comparisonImage = trim((string)($comparisonItem['image'] ?? ''));
        $comparisonCampaign = zonelyDrawerCampaignItem($db, $productId, $comparisonOrder);
        $comparisonPrice = zonelyDrawerCalculatePrice(
            max(0.0, (float)($comparisonItem['price'] ?? 0)),
            max(0.0, (float)($comparisonItem['discounted_price'] ?? 0)),
            $comparisonItem['discount_expiry'] ?? '1000-01-01 00:00:00',
            $comparisonItem['discount_type'] ?? 'none',
            $productId,
            $comparisonOrder,
            $getSettings,
            is_array($comparisonCampaign['item'] ?? null) ? $comparisonCampaign['item'] : null,
            false
        );
        $comparisonPriceText = zonelyDrawerFormatDisplayMoney(
            (float)$comparisonPrice['final_with_tax'],
            false,
            $currencyName
        );
        $isCurrent = $currentOrder !== null && $currentOrder === $comparisonOrder;
        $cardClass = 'zonely-shop-unified-variant-card' . ($isCurrent ? ' is-current' : '');

        echo '<article class="' . $cardClass . '" data-order="' . $comparisonOrder . '">';
        echo '<div class="zonely-shop-unified-variant-media">';
        if ($comparisonImage !== '') {
            $safeImage = htmlspecialchars($comparisonImage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            echo '<img src="' . $safeImage . '" data-src="' . $safeImage . '" loading="lazy" decoding="async" alt="' . htmlspecialchars($comparisonName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
        } else {
            echo '<span class="zonely-shop-unified-variant-media-empty" aria-hidden="true">◇</span>';
        }
        echo '</div>';
        echo '<div class="zonely-shop-unified-variant-title zonely-shop-variant-title">' . htmlspecialchars($comparisonName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>';
        echo '<div class="zonely-shop-unified-variant-price">' . $comparisonPriceText . '</div>';
        echo '<button type="button" class="zonely-shop-unified-variant-view zonely-shop-card-action zonely-shop-card-action-buy zonely-product-view minecraftView" data-view="minecraft" data-id="' . $productId . '" data-order="' . $comparisonOrder . '"><span class="zonely-shop-card-action-label">' . $viewLabel . '</span></button>';
        echo '</article>';
    }

    foreach ($comparisonFeatures as $feature) {
        if (!is_array($feature)) {
            continue;
        }
        $featureName = trim((string)($feature['name'] ?? ''));
        if ($featureName === '') {
            continue;
        }
        $featureDescription = trim((string)($feature['description'] ?? ''));
        $featureValues = is_array($feature['values'] ?? null) ? $feature['values'] : [];
        $featureTitle = $featureDescription !== ''
            ? ' title="' . htmlspecialchars($featureDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"'
            : '';
        echo '<div class="zonely-shop-unified-feature-name"' . $featureTitle . '>' . htmlspecialchars($featureName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>';

        foreach ($comparisonItems as $comparisonIndex => $comparisonItem) {
            $comparisonOrder = is_array($comparisonItem) && isset($comparisonItem['order']) && is_numeric($comparisonItem['order'])
                ? (int)$comparisonItem['order']
                : (int)$comparisonIndex;
            $rawValue = $featureValues[(string)$comparisonIndex]
                ?? $featureValues[$comparisonIndex]
                ?? $featureValues[(string)$comparisonOrder]
                ?? $featureValues[$comparisonOrder]
                ?? '';
            $value = is_scalar($rawValue) || $rawValue === null ? trim((string)($rawValue ?? '')) : '';
            $normalized = function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
            $positive = in_array($normalized, ['+', '1', 'true', 'yes', 'evet', 'var', 'available', 'aktif'], true);
            $negative = in_array($normalized, ['-', '0', 'false', 'no', 'hayır', 'hayir', 'yok', 'none', 'unavailable', 'pasif'], true);
            $cellClass = 'zonely-shop-unified-feature-value' . ($positive ? ' is-positive' : ($negative ? ' is-negative' : ''));
            $displayValue = $positive ? '✓' : ($negative ? '×' : ($value !== '' ? $value : '—'));
            echo '<div class="' . $cellClass . '">' . htmlspecialchars($displayValue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>';
        }
    }

    echo '</div></div></section>';
}
ZONELY_DRAWER_CODE,
    ],
    'if_is_packet_drawer_trim_string_model_details' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!$isPacketDrawer && trim((string)$model['details']) !== ''):
ZONELY_DRAWER_CODE,
    ],
    'value_model_details' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $model['details'];
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_is_packet_drawer' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($isPacketDrawer):
ZONELY_DRAWER_CODE,
    ],
    'loop_model_packet_names_as_packet_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($model['packet_names'] as $packetName):
ZONELY_DRAWER_CODE,
    ],
    'if_empty_packet_name_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!empty($packetName['html'])):
ZONELY_DRAWER_CODE,
    ],
    'value_packet_name_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $packetName['value'];
ZONELY_DRAWER_CODE,
    ],
    'else_product_view_unified_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'value_packet_name_value_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$packetName['value'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_show_sales_options' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showSalesOptions):
ZONELY_DRAWER_CODE,
    ],
    'if_empty_model_sales_variants' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!empty($model['sales_variants'])):
ZONELY_DRAWER_CODE,
    ],
    'prepare_variant_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($model['sales_variants'] as $variantIndex => $variant):
ZONELY_DRAWER_CODE,
    ],
    'prepare_variant_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$variantType = (string)($variant['type'] ?? 'text');
                                $variantId = (int)($variant['id'] ?? 0);
                                $variantInputId = 'zonely_variant_' . $productId . '_' . $variantId . '_' . $variantIndex;
ZONELY_DRAWER_CODE,
    ],
    'value_variant_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $variantId;
ZONELY_DRAWER_CODE,
    ],
    'value_variant_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($variantType, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_variant_input_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($variantInputId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_variant_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($variant['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_variant_identifier' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($variant['identifier'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'if_variant_type_dropdown' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($variantType === 'dropdown'):
ZONELY_DRAWER_CODE,
    ],
    'value_variant_input_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($variantInputId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'loop_variant_options_as_option' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach (($variant['options'] ?? []) as $option):
ZONELY_DRAWER_CODE,
    ],
    'prepare_option_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$optionPrice = round((float)($option['price'] ?? 0), 2);
                                                    $optionLabel = trim((string)($option['name'] ?? ''));
                                                    if ($optionPrice != 0.0) {
                                                        $optionLabel .= ' (' . ($optionPrice > 0 ? '+' : '')
                                                            . zonelyDrawerFormatDisplayMoney($optionPrice, false, $currencyName) . ')';
                                                    }
ZONELY_DRAWER_CODE,
    ],
    'value_option_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)($option['id'] ?? 0);
ZONELY_DRAWER_CODE,
    ],
    'value_option_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($option['value'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_option_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($option['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_option_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format($optionPrice, 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_option_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($optionLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'elseif_variant_type_number' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
elseif ($variantType === 'number'):
ZONELY_DRAWER_CODE,
    ],
    'value_variant_input_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($variantInputId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'else_product_view_unified_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'value_variant_input_id_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($variantInputId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_empty_model_sales_questions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!empty($model['sales_questions'])):
ZONELY_DRAWER_CODE,
    ],
    'prepare_question_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($model['sales_questions'] as $questionIndex => $question):
ZONELY_DRAWER_CODE,
    ],
    'prepare_question_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$questionType = (string)($question['type'] ?? 'text');
                                $questionId = 'zonely_question_' . $productId . '_' . $questionIndex;
                                $questionRequired = !empty($question['required']);
ZONELY_DRAWER_CODE,
    ],
    'value_question_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)$questionIndex;
ZONELY_DRAWER_CODE,
    ],
    'value_question_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionType, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_question_required' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $questionRequired ? '1' : '0';
ZONELY_DRAWER_CODE,
    ],
    'value_question_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_question_question' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($question['question'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'if_question_required' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($questionRequired):
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_question_type_textarea' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($questionType === 'textarea'):
ZONELY_DRAWER_CODE,
    ],
    'value_question_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'elseif_question_type_select' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
elseif ($questionType === 'select'):
ZONELY_DRAWER_CODE,
    ],
    'value_question_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'loop_question_options_as_question_option' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach (($question['options'] ?? []) as $questionOption):
ZONELY_DRAWER_CODE,
    ],
    'value_question_option' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$questionOption, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_question_option_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$questionOption, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'elseif_question_type_checkbox' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
elseif ($questionType === 'checkbox'):
ZONELY_DRAWER_CODE,
    ],
    'value_question_id_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_question_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'elseif_question_type_file' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
elseif ($questionType === 'file'):
ZONELY_DRAWER_CODE,
    ],
    'value_question_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'else_product_view_unified_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'value_question_type_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $questionType === 'number' ? 'number' : ($questionType === 'date' ? 'date' : 'text');
ZONELY_DRAWER_CODE,
    ],
    'value_question_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_question_type_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $questionType === 'number' ? 'step="any"' : 'maxlength="5000"';
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_empty_model_sales_extras' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!empty($model['sales_extras'])):
ZONELY_DRAWER_CODE,
    ],
    'prepare_extra_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($model['sales_extras'] as $extraIndex => $extra):
ZONELY_DRAWER_CODE,
    ],
    'prepare_extra_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$extraMode = (string)($extra['mode'] ?? 'single');
                                $extraRequired = !empty($extra['required']);
                                $extraPrice = round((float)($extra['price'] ?? 0), 2);
                                $extraId = 'zonely_extra_' . $productId . '_' . $extraIndex;
ZONELY_DRAWER_CODE,
    ],
    'value_extra_index' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)$extraIndex;
ZONELY_DRAWER_CODE,
    ],
    'value_extra_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($extraMode, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_extra_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format($extraPrice, 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_extra_required' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $extraRequired ? '1' : '0';
ZONELY_DRAWER_CODE,
    ],
    'value_extra_max_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo max(1, (int)($extra['max_quantity'] ?? 1));
ZONELY_DRAWER_CODE,
    ],
    'value_extra_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($extraId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_extra_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)($extra['name'] ?? ''), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'if_extra_required' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($extraRequired):
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_trim_string_extra_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (trim((string)($extra['description'] ?? '')) !== ''):
ZONELY_DRAWER_CODE,
    ],
    'value_extra_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$extra['description'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_extra_price_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($extraPrice > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_extra_price_currency_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo zonelyDrawerFormatDisplayMoney($extraPrice, false, $currencyName);
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_extra_mode_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($extraMode === 'quantity'):
ZONELY_DRAWER_CODE,
    ],
    'value_extra_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($extraId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_extra_max_quantity_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo max(1, (int)($extra['max_quantity'] ?? 1));
ZONELY_DRAWER_CODE,
    ],
    'else_product_view_unified_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'value_extra_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($extraId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_extra_id_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($extraId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_display' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_is_gold' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!$isGold):
ZONELY_DRAWER_CODE,
    ],
    'value_price_base_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['base'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_base_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo zonelyDrawerFormatDisplayMoney($price['base'], false, $currencyName);
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_raw' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_show_sales_options_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showSalesOptions):
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_formatted' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_price_has_discount_is_gold' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($price['has_discount'] && !$isGold):
ZONELY_DRAWER_CODE,
    ],
    'value_price_source' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(zonelyDrawerDiscountSourceLabel((string)$price['source']), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_price_discount_amount_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['discount_amount'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_discount_amount_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo zonelyDrawerFormatDisplayMoney($price['discount_amount'], false, $currencyName);
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_original' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_show_tax' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showTax):
ZONELY_DRAWER_CODE,
    ],
    'value_price_tax_rate_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo rtrim(rtrim(number_format((float)$price['tax_rate'], 2, ',', '.'), '0'), ',');
ZONELY_DRAWER_CODE,
    ],
    'value_price_tax_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['tax'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_tax_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo zonelyDrawerFormatDisplayMoney($price['tax'], false, $currencyName);
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_selected' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_show_stock' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showStock):
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo 'zonely-shop-badge ' . ($outOfStock ? 'is-stock-empty' : ((int) $model['stock'] < 0 ? 'is-stock-ready is-stock-unlimited' : 'is-stock-ready is-stock-limited'));
ZONELY_DRAWER_CODE,
    ],
    'if_int_model_stock_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ((int)$model['stock'] === 0):
ZONELY_DRAWER_CODE,
    ],
    'elseif_int_model_stock_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
elseif ((int)$model['stock'] < 0):
ZONELY_DRAWER_CODE,
    ],
    'else_product_view_unified_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'value_model_stock' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)$model['stock'];
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_active' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_default' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_price_has_discount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $price['has_discount'] ? '' : 'display:none;';
ZONELY_DRAWER_CODE,
    ],
    'if_price_has_discount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($price['has_discount']):
ZONELY_DRAWER_CODE,
    ],
    'value_price_original_with_tax_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo zonelyDrawerFormatDisplayMoney($price['original_with_tax'], $isGold, $currencyName);
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_first' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_price_final_with_tax_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format((float)$price['final_with_tax'], 2, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_price_is_gold' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo zonelyDrawerFormatTotalPrice($price, $isGold, $currencyName);
ZONELY_DRAWER_CODE,
    ],
    'if_show_cashback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showCashback):
ZONELY_DRAWER_CODE,
    ],
    'value_cashback_rate_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo rtrim(rtrim(number_format($cashbackRate, 2, ',', '.'), '0'), ',');
ZONELY_DRAWER_CODE,
    ],
    'value_cashback_rate_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo number_format($cashbackRate, 4, '.', '');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_cashback_amount_currency_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo zonelyDrawerFormatDisplayMoney($initialCashbackAmount, false, $currencyName);
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_second' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_show_coupon' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showCoupon):
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_third' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_quantity_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($quantityKey, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_source_quantity_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($sourceQuantityKey, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_quantity_max_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $quantityMax;
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $outOfStock ? 'data-disabled="1"' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($outOfStock || $quantity <= 1) ? 'disabled' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_quantity_max_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $quantityMax;
ZONELY_DRAWER_CODE,
    ],
    'value_quantity_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $quantity;
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $outOfStock ? 'disabled' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $outOfStock ? 'disabled' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_dialog_class_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ' ' . $dialogClass;
ZONELY_DRAWER_CODE,
    ],
    'if_show_cart' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showCart):
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $outOfStock ? 'disabled aria-disabled="true" data-out-of-stock="1"' : '';
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_fourth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_is_game_drawer' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $isGameDrawer ? 'buyProductButton2' : 'buyProductButton';
ZONELY_DRAWER_CODE,
    ],
    'value_out_of_stock_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $outOfStock ? 'disabled aria-disabled="true"' : '';
ZONELY_DRAWER_CODE,
    ],
    'if_show_user_fields' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($showUserFields):
ZONELY_DRAWER_CODE,
    ],
    'loop_model_user_fields_as_field' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($model['user_fields'] as $field):
ZONELY_DRAWER_CODE,
    ],
    'prepare_legacy_ids' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$legacyIds = [
                            'smmDescription' => 'smmDescription',
                            'domainadress' => $isGold ? 'inputDomain' : 'inputDomain2',
                            'licenseadress' => 'inputAdress',
                        ];
                        $fieldId = $legacyIds[$field['key']] ?? ('zonely_buy_' . $field['key']);
ZONELY_DRAWER_CODE,
    ],
    'value_field_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_field_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_field_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_field_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($field['key'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_field_key_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($field['key'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_field_placeholder' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($field['placeholder'], ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_fifth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'prepare_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($model['buy_fields'] as $key => $value):
ZONELY_DRAWER_CODE,
    ],
    'value_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'end_loop_product_view_unified_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'value_product_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $productId;
ZONELY_DRAWER_CODE,
    ],
    'value_compatibility_class' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $compatibilityClass;
ZONELY_DRAWER_CODE,
    ],
    'value_product_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $productId;
ZONELY_DRAWER_CODE,
    ],
    'if_model_order_null' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($model['order'] !== null):
ZONELY_DRAWER_CODE,
    ],
    'value_model_order_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)$model['order'];
ZONELY_DRAWER_CODE,
    ],
    'value_model_order_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)$model['order'];
ZONELY_DRAWER_CODE,
    ],
    'end_product_view_unified_sixth' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
