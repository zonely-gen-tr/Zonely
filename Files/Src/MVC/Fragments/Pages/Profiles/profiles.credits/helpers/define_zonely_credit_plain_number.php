<?php

if (get("action") == 'send' && get("id")) {
    $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/data/load_receiver_account', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    $receiverAccount->execute(array(get("id")));
    $getReceiverAccount = $receiverAccount->fetch();
}
if (!isset($getAccount['id'])) {
    $next = $_SERVER['REQUEST_URI'] ?? '/';
    $next = preg_replace('#^https?://[^/]+#', '', $next);
    $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/headers/send_location', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    exit;
}
$__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/data/load_user_info', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$userInfo->execute(array($getAccount["id"]));
$getUserInfo = $userInfo->fetch();

$credit = null;
$creditid = 0;
$retryPaymentId = 0;
$directPurchaseEnabled = (int) ($getSettings['directPurchaseStatus'] ?? 0) === 1;
$directPurchasePostedContext = null;
$directPurchasePostActive = false;
$currentCreditBalance = max(0.0, (float) ($getAccount['credit'] ?? 0));
$creditCashName = trim((string) ($getSettings['cashName'] ?? _('Kredi')));
$creditMinPay = max(1.0, (float) ($getSettings['minPay'] ?? 1));
$creditMaxPay = max($creditMinPay, (float) ($getSettings['maxPay'] ?? 99999));
$creditPresetAmounts = array_values(array_filter([25, 50, 100, 250, 500, 1000], static function ($amount) use ($creditMinPay, $creditMaxPay) {
    return $amount >= $creditMinPay && $amount <= $creditMaxPay;
}));

if (!function_exists('zonelyCreditPlainNumber')) {
    function zonelyCreditPlainNumber($value): string
    {
        $value = round(max(0, (float) $value), 2);
        return number_format($value, $value == floor($value) ? 0 : 2, ',', '.');
    }
}

if (!function_exists('zonelyDirectCheckoutArray')) {
    function zonelyDirectCheckoutArray($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}

if (!function_exists('zonelyDirectCheckoutFindOrder')) {
    function zonelyDirectCheckoutFindOrder(array $items, $order): array
    {
        foreach ($items as $index => $item) {
            if (!is_array($item)) {
                continue;
            }
            $itemOrder = isset($item['order']) && is_numeric($item['order'])
                ? (int) $item['order']
                : (int) $index;
            if ($itemOrder === (int) $order) {
                return $item;
            }
        }
        return [];
    }
}

if (!function_exists('zonelyDirectCheckoutImage')) {
    function zonelyDirectCheckoutImage($value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        if (strpos($value, '//') === 0) {
            return 'https:' . $value;
        }
        if (preg_match('#^https?://#i', $value) || strpos($value, '/') === 0) {
            return $value;
        }
        if (strpos($value, 'Files/') === 0) {
            return '/' . $value;
        }
        return $value;
    }
}

if (!function_exists('zonelyDirectCheckoutEnrich')) {
    function zonelyDirectCheckoutEnrich(PDO $db, array $context): array
    {
        if (($context['mode'] ?? '') !== 'product') {
            return $context;
        }

        $payload = [];
        if (isset($context['unified_payload']) && is_array($context['unified_payload'])) {
            $payload = $context['unified_payload'];
        } elseif (isset($context['payload']) && is_array($context['payload'])) {
            $payload = $context['payload'];
        }

        $view = strtolower(trim((string) ($payload['view'] ?? $context['view'] ?? '')));
        $productId = (int) ($payload['productid']
            ?? $payload['auctionid']
            ?? $payload['auctions_id']
            ?? $payload['packets_id']
            ?? $context['product_id']
            ?? 0);
        $orderId = trim((string) ($payload['orderid'] ?? $context['order_id'] ?? ''));
        $quantity = max(1, min(99, (int) ($payload['quantity'] ?? $context['quantity'] ?? 1)));

        if ($view === '' || $productId <= 0) {
            $context['invalid_payload'] = 1;
            return $context;
        }

        $payload['view'] = $view;
        $payload['payment'] = 'credit';
        $payload['productid'] = (string) $productId;
        $payload['quantity'] = (string) $quantity;
        if ($orderId !== '') {
            $payload['orderid'] = $orderId;
        }
        if ($view === 'packet') {
            $payload['packets_id'] = (string) $productId;
        }
        if ($view === 'auction') {
            $payload['auctionid'] = (string) $productId;
            $payload['auctions_id'] = (string) $productId;
            $payload['quantity'] = '1';
            $quantity = 1;
        }

        $context['view'] = $view;
        $context['product_id'] = $productId;
        $context['order_id'] = $orderId;
        $context['quantity'] = $quantity;
        $context['payload'] = $payload;
        $context['unified_payload'] = $payload;

        $title = trim((string) ($context['title'] ?? ''));
        $image = zonelyDirectCheckoutImage($context['image'] ?? '');

        try {
            if ($view === 'packet') {
                $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/data/load_productpacket', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $stmt->execute([$productId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
                if (trim((string) ($row['name'] ?? '')) !== '') {
                    $title = trim((string) $row['name']);
                }
                if (!empty($row['image_id']) && !empty($row['image_type'])) {
                    $image = '/Files/Assets/img/store/packets/' . rawurlencode((string) $row['image_id']) . '.' . rawurlencode((string) $row['image_type']);
                }
            } elseif ($view === 'auction') {
                $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/data/load_auction_item', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $stmt->execute([$productId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
                $auctionTitle = preg_replace('/(?:§.|&[0-9a-fk-or])/i', '', (string) ($row['custom_title'] ?? ''));
                if (trim((string) $auctionTitle) !== '') {
                    $title = trim((string) $auctionTitle);
                }
                if (trim((string) ($row['material'] ?? '')) !== '') {
                    $image = 'https://minecraftitemids.com/item/128/' . rawurlencode((string) $row['material']) . '.png';
                }
            } else {
                $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/data/load_product', get_defined_vars());
                if (is_array($__mvcFragmentVars)) {
                    extract($__mvcFragmentVars, EXTR_OVERWRITE);
                }
                unset($__mvcFragmentVars);

                $stmt->execute([$productId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

                if ($view === 'product') {
                    if (trim((string) ($row['name'] ?? '')) !== '') {
                        $title = trim((string) $row['name']);
                    }
                    if (!empty($row['image_id']) && !empty($row['image_type'])) {
                        $image = '/Files/Assets/img/store/products/' . rawurlencode((string) $row['image_id']) . '.' . rawurlencode((string) $row['image_type']);
                    }
                } else {
                    $column = $view === 'minecraft' ? 'plugin_data' : ($view === 'cosmetic' ? 'cosmetic_data' : 'skin_data');
                    $selected = zonelyDirectCheckoutFindOrder(
                        zonelyDirectCheckoutArray($row[$column] ?? '[]'),
                        $orderId === '' ? 0 : (int) $orderId
                    );
                    if (trim((string) ($selected['name'] ?? '')) !== '') {
                        $title = trim((string) $selected['name']);
                    }
                    if (trim((string) ($selected['image'] ?? '')) !== '') {
                        $image = zonelyDirectCheckoutImage($selected['image']);
                    }
                    if ($image === '' && !empty($row['image_id']) && !empty($row['image_type'])) {
                        $image = '/Files/Assets/img/store/products/' . rawurlencode((string) $row['image_id']) . '.' . rawurlencode((string) $row['image_type']);
                    }
                }
            }
        } catch (Throwable $e) {
        }

        $context['title'] = $title !== '' ? $title : _('Satın alınacak ürün');
        $context['image'] = $image;
        return $context;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $credit = post("credit");
    $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/prepare/credit_id_raw', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    if ($creditIdRaw !== '' && ctype_digit($creditIdRaw)) {
        $creditid = (int) $creditIdRaw;
    }
    $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/prepare/retry_raw', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    if ($retryRaw !== '' && ctype_digit($retryRaw)) {
        $retryPaymentId = (int) $retryRaw;
        $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/data/load_retry_stmt_secondary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $retryStmt->execute([$retryPaymentId, (int) $getAccount['id']]);
        $retryRow = $retryStmt->fetch(PDO::FETCH_ASSOC);
        if ($retryRow) {
            $retryAmount = (float) ($retryRow['payment_base_amount'] ?? 0);
            if ($retryAmount <= 0)
                $retryAmount = (float) ($retryRow['credit'] ?? 0);
            if ($retryAmount > 0)
                $credit = round($retryAmount, 2);
        } else {
            $retryPaymentId = 0;
        }
    }
    $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/prepare/direct_purchase_post_active', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/prepare/direct_purchase_data_raw', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    if (is_string($directPurchaseDataRaw) && trim($directPurchaseDataRaw) !== '') {
        $decodedDirectPurchase = json_decode(html_entity_decode($directPurchaseDataRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
        if (is_array($decodedDirectPurchase)) {
            $createdAt = isset($decodedDirectPurchase['created_at']) ? (int) $decodedDirectPurchase['created_at'] : 0;
            $contextMode = strtolower(trim((string) ($decodedDirectPurchase['mode'] ?? '')));
            $maxAgeMs = $contextMode === 'renewal' ? (7 * 24 * 60 * 60 * 1000) : (2 * 60 * 60 * 1000);
            $isFresh = ($createdAt <= 0) || ((round(microtime(true) * 1000) - $createdAt) <= $maxAgeMs);

            if ($isFresh) {
                $directPurchasePostedContext = zonelyDirectCheckoutEnrich($db, $decodedDirectPurchase);
                $directPurchasePostActive = true;
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $retryRaw = trim((string) ($_GET['retry_payment_id'] ?? ''));
    if ($retryRaw !== '' && ctype_digit($retryRaw)) {
        $retryPaymentId = (int) $retryRaw;
        $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.credits/data/load_retry_stmt_primary', get_defined_vars());
        if (is_array($__mvcFragmentVars)) {
            extract($__mvcFragmentVars, EXTR_OVERWRITE);
        }
        unset($__mvcFragmentVars);

        $retryStmt->execute([$retryPaymentId, (int) $getAccount['id']]);
        $retryRow = $retryStmt->fetch(PDO::FETCH_ASSOC);
        if ($retryRow) {
            $retryAmount = (float) ($retryRow['payment_base_amount'] ?? 0);
            if ($retryAmount <= 0)
                $retryAmount = (float) ($retryRow['credit'] ?? 0);
            if ($retryAmount > 0)
                $credit = round($retryAmount, 2);
        } else {
            $retryPaymentId = 0;
        }
    }
}

$manualPaymentItemsForCredit = [];

if (!function_exists('zonelyManualPaymentItemsForCredit')) {
    function zonelyManualPaymentItemsForCredit($variablesRaw): array
    {
        $decodeJson = static function ($raw) {
            if (!is_string($raw) || trim($raw) === '') {
                return null;
            }

            if (strpos($raw, '&quot;') !== false) {
                $raw = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }

            $decoded = json_decode(trim($raw), true);
            return is_array($decoded) ? $decoded : null;
        };

        $variables = $decodeJson((string) $variablesRaw);
        if (!is_array($variables)) {
            return [];
        }

        $source = [];

        if (isset($variables['manual_json'])) {
            $manualJson = $decodeJson((string) $variables['manual_json']);
            if (is_array($manualJson)) {
                $source = $manualJson;
            }
        }

        if (!$source && isset($variables['manuel_json'])) {
            $manualJson = $decodeJson((string) $variables['manuel_json']);
            if (is_array($manualJson)) {
                $source = $manualJson;
            }
        }

        if (!$source) {
            $source = $variables;
        }

        if (isset($source['data']) && is_array($source['data'])) {
            $source = $source['data'];
        }

        $items = [];
        if (isset($source['items']) && is_array($source['items'])) {
            $items = $source['items'];
        } else {
            $keys = array_keys($source);
            $isList = ($source === [] || $keys === range(0, count($source) - 1));
            if ($isList) {
                $items = $source;
            }
        }

        $clean = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $title = trim((string) ($item['title'] ?? ''));
            $content = trim((string) ($item['content'] ?? ''));

            if ($title === '' && $content === '') {
                continue;
            }

            $clean[] = [
                'title' => $title,
                'content' => $content,
            ];
        }

        return $clean;
    }
}
