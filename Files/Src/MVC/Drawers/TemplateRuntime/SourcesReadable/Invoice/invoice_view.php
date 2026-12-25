<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';

return [
    'prepare_invoice_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!isset($getAccount['id'])) {
    load('/404');
    exit;
}

$invoiceId = (int)(get('id') ?? 0);
if ($invoiceId <= 0) {
    load('/404');
    exit;
}

$invoiceAdminView = ((string)(get('admin') ?? '') === '1');
$invoiceLoggedUserId = (int)$getAccount['id'];

if ($invoiceAdminView) {
    $invoiceHasPermission = function_exists('getMergedPermissionsCheck') && (
        getMergedPermissionsCheck($invoiceLoggedUserId, 'histories') === 'true'
        || getMergedPermissionsCheck($invoiceLoggedUserId, 'licenses') === 'true'
        || getMergedPermissionsCheck($invoiceLoggedUserId, 'users') === 'true'
    );

    if (!$invoiceHasPermission) {
        load('/404');
        exit;
    }

    $invoiceStmt = $db->prepare('SELECT * FROM paymentlist WHERE id = ? LIMIT 1');
    $invoiceStmt->execute([$invoiceId]);
} else {
    $invoiceStmt = $db->prepare('SELECT * FROM paymentlist WHERE id = ? AND userid = ? LIMIT 1');
    $invoiceStmt->execute([$invoiceId, $invoiceLoggedUserId]);
}

$invoice = $invoiceStmt->fetch(PDO::FETCH_ASSOC);
if (!$invoice) {
    load('/404');
    exit;
}

$context = json_decode((string)($invoice['direct_purchase_data'] ?? ''), true);
if (!is_array($context)) {
    $context = [];
}

$pricing = isset($context['pricing']) && is_array($context['pricing'])
    ? $context['pricing']
    : [];
$finalizedPurchase = isset($context['finalized_purchase']) && is_array($context['finalized_purchase'])
    ? $context['finalized_purchase']
    : [];
$purchaseItems = isset($finalizedPurchase['items']) && is_array($finalizedPurchase['items'])
    ? $finalizedPurchase['items']
    : [];
if (isset($finalizedPurchase['summary']) && is_array($finalizedPurchase['summary'])) {
    $pricing = array_merge($pricing, $finalizedPurchase['summary']);
}

$isRenewal = strtolower(trim((string)($context['mode'] ?? ''))) === 'renewal';
$isPurchase = !$isRenewal
    && in_array(strtolower(trim((string)($context['mode'] ?? ''))), ['product', 'cart'], true)
    && !empty($purchaseItems);
$cashName = trim((string)(
    $context['cash_name']
    ?? $pricing['cash_name']
    ?? $getSettings['cashName']
    ?? _('Kredi')
));

$reference = trim((string)($context['invoice_reference'] ?? ''));
if ($reference === '') {
    $reference = ($isRenewal ? 'RNL-' : 'PAY-') . str_pad((string)$invoiceId, 8, '0', STR_PAD_LEFT);
} elseif (!$isRenewal && preg_match('/^INV-/i', $reference)) {
    // Eski kayıtları da kullanıcıya fatura numarası gibi göstermeyelim.
    $reference = 'PAY-' . substr($reference, 4);
}

$title = trim((string)($context['title'] ?? $pricing['display_name'] ?? $pricing['product_name'] ?? ''));
if ($title === '') {
    $title = $isRenewal
        ? _('Ürün Yenileme')
        : ($isPurchase ? _('Doğrudan Satın Alma') : ($cashName . ' ' . _('Yükleme İşlemi')));
}

$logo = mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], 'logo', 'logoType', 'logo');
$teamName = trim((string)($getSettings['team'] ?? ''));
if ($teamName === '') {
    $teamName = trim((string)($getSettings['siteName'] ?? ''));
}
if ($teamName === '') {
    $teamName = (string)($_SERVER['HTTP_HOST'] ?? 'Zonely');
}

$scheme = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
$host = trim((string)($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''));
$siteUrl = $host !== '' ? ($scheme . '://' . $host) : '';
$logoAbsolute = $siteUrl !== '' ? $siteUrl . $logo : $logo;

$paymentStatus = (int)($invoice['status'] ?? 0);
$deliveryStatus = (int)($invoice['direct_purchase_status'] ?? 0);
$statusKey = 'pending';
$statusLabel = _('Ödeme Bekleniyor');
$statusDescription = _('Ödeme henüz tamamlanmadı.');

if ($paymentStatus === 2) {
    $statusKey = 'refunded';
    $statusLabel = _('İade Edildi');
    $statusDescription = _('Bu ödeme iade edildi.');
} elseif ($paymentStatus === 1 && $isRenewal && $deliveryStatus === 3) {
    $statusKey = 'warning';
    $statusLabel = _('Ödeme Alındı');
    $statusDescription = _('Ödeme alındı, yenileme işlemi yeniden denenecek.');
} elseif ($paymentStatus === 1 && $isRenewal && $deliveryStatus === 1) {
    $statusKey = 'processing';
    $statusLabel = _('İşleniyor');
    $statusDescription = _('Ödeme alındı, yenileme uygulanıyor.');
} elseif ($paymentStatus === 1 && $isPurchase && in_array($deliveryStatus, [1, 5], true)) {
    $statusKey = 'processing';
    $statusLabel = _('Teslim Ediliyor');
    $statusDescription = _('Ödeme alındı, satın alınan ürünler teslim ediliyor.');
} elseif ($paymentStatus === 1 && $isPurchase && $deliveryStatus === 3) {
    $statusKey = 'warning';
    $statusLabel = _('Ödeme Alındı');
    $statusDescription = trim((string)($invoice['direct_purchase_error'] ?? '')) ?: _('Ödeme alındı ancak otomatik teslimat tamamlanamadı.');
} elseif ($paymentStatus === 1) {
    $statusKey = 'success';
    $statusLabel = $isPurchase ? _('Satın Alma Başarılı') : _('Ödeme Başarılı');
    $statusDescription = $isPurchase ? _('Ödeme ve ürün teslimatı başarıyla tamamlandı.') : _('Ödeme başarıyla tamamlandı.');
} elseif ($deliveryStatus === 4) {
    $statusKey = 'failed';
    $statusLabel = _('Ödeme Başarısız');
    $statusDescription = trim((string)($invoice['direct_purchase_error'] ?? '')) ?: _('İşlem tamamlanamadı; tekrar ödeme yapabilirsiniz.');
}

$money = static function ($value) use ($cashName) {
    return \ZonelyDisplayCurrency::format($value, $cashName);
};
$percent = static function ($value) {
    return rtrim(rtrim(number_format((float)$value, 2, ',', '.'), '0'), ',');
};
$h = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};
$dateText = static function ($value) {
    if (!$value) {
        return '-';
    }
    $timestamp = strtotime((string)$value);
    if ($timestamp === false) {
        return (string)$value;
    }
    return date('d.m.Y H:i', $timestamp);
};

$createdAt = (string)($invoice['created_at'] ?? '');
$completedAt = (string)($invoice['direct_purchase_completed_at'] ?? '');

$basePrice = round(max(0, (float)($pricing['base_price'] ?? 0)), 2);
$discountAmount = round(max(0, (float)($pricing['discount_amount'] ?? 0)), 2);
$netPrice = round(max(0, (float)($pricing['net_price'] ?? ($basePrice - $discountAmount))), 2);
$taxAmount = round(max(0, (float)($pricing['tax_amount'] ?? 0)), 2);
$cashbackAmount = round(max(0, (float)($pricing['cashback_amount'] ?? $context['cashback_amount'] ?? 0)), 2);
$durationDays = max(0, (int)($pricing['duration_days'] ?? $context['duration_days'] ?? 0));
$discountLabel = trim((string)($pricing['discount_source_label'] ?? ''));
$taxRate = max(0, (float)($pricing['tax_rate'] ?? 0));
$cashbackRate = max(0, (float)($pricing['cashback_rate'] ?? 0));

$paymentBaseAmount = round(max(0, (float)($invoice['payment_base_amount'] ?? 0)), 2);
$paymentCommissionAmount = round(max(0, (float)($invoice['payment_commission_amount'] ?? 0)), 2);
$paymentTotalAmount = round(max(0, (float)($invoice['payment_total_amount'] ?? 0)), 2);
$storedCredit = round(max(0, (float)($invoice['credit'] ?? 0)), 2);

if ($isRenewal || $isPurchase) {
    $invoiceTotal = round(max(0, (float)($pricing['total_price'] ?? $context['amount'] ?? $storedCredit)), 2);
} else {
    $invoiceTotal = $paymentTotalAmount > 0 ? $paymentTotalAmount : $storedCredit;
}

$balanceBefore = round(max(0, (float)($context['balance_before'] ?? 0)), 2);
$shortage = round(max(0, (float)($context['shortage'] ?? $paymentBaseAmount)), 2);
$balanceUsed = $isRenewal ? round(max(0, min($invoiceTotal, $balanceBefore)), 2) : 0.0;

$actionAmount = $paymentTotalAmount > 0
    ? $paymentTotalAmount
    : ($isRenewal && $shortage > 0 ? $shortage : $invoiceTotal);

$paymentLabel = _('Belirlenmedi');
$paymentValue = trim((string)($invoice['payment'] ?? ''));
if ($paymentValue === 'credit_balance') {
    $paymentLabel = _('Kredi Bakiyesi');
} elseif ($paymentValue !== '' && ctype_digit($paymentValue)) {
    try {
        $paymentMethodStmt = $db->prepare('SELECT title FROM payment WHERE id = ? LIMIT 1');
        $paymentMethodStmt->execute([(int)$paymentValue]);
        $paymentTitle = trim((string)$paymentMethodStmt->fetchColumn());
        if ($paymentTitle !== '') {
            $paymentLabel = $paymentTitle;
        }
    } catch (Throwable $e) {
        // Belge görünümünü ödeme yöntemi sorgusu yüzünden bozmayız.
    }
} elseif ($paymentValue !== '') {
    $paymentLabel = $paymentValue;
}

$invoiceOwner = $getAccount;
if ($invoiceAdminView && (int)($invoice['userid'] ?? 0) > 0 && (int)$invoice['userid'] !== $invoiceLoggedUserId) {
    try {
        $ownerStmt = $db->prepare('SELECT * FROM userslist WHERE id = ? LIMIT 1');
        $ownerStmt->execute([(int)$invoice['userid']]);
        $ownerRow = $ownerStmt->fetch(PDO::FETCH_ASSOC);
        if (is_array($ownerRow)) {
            $invoiceOwner = $ownerRow;
        }
    } catch (Throwable $e) {
    }
}

$customerNameParts = [];
$realName = trim((string)($invoiceOwner['realsubname'] ?? ''));
$lastName = trim((string)($invoiceOwner['lastname'] ?? ''));
if ($realName !== '' && $realName !== '0') {
    $customerNameParts[] = $realName;
}
if ($lastName !== '' && $lastName !== '0') {
    $customerNameParts[] = $lastName;
}
$customerName = trim(implode(' ', $customerNameParts));
if ($customerName === '') {
    $customerName = trim((string)($invoiceOwner['nick'] ?? $invoiceOwner['username'] ?? ('#' . ($invoiceOwner['id'] ?? $invoice['userid'] ?? 0))));
}
$customerEmail = trim((string)($invoiceOwner['email'] ?? ''));

$purchaseDetail = static function (array $item): string {
    $parts = [];
    $quantity = max(1, (int)($item['quantity'] ?? 1));
    $parts[] = $quantity . ' ' . _('adet');
    $options = isset($item['purchase_options']) && is_array($item['purchase_options']) ? $item['purchase_options'] : [];

    foreach (($options['variants'] ?? []) as $variant) {
        if (!is_array($variant)) continue;
        $name = trim((string)($variant['name'] ?? _('Varyant')));
        $value = trim((string)($variant['option_name'] ?? $variant['option_value'] ?? $variant['value'] ?? ''));
        if ($value !== '') $parts[] = $name . ': ' . $value;
    }
    foreach (($options['extras'] ?? []) as $extra) {
        if (!is_array($extra)) continue;
        $name = trim((string)($extra['name'] ?? _('Ekstra Hizmet')));
        $qty = max(1, (int)($extra['quantity'] ?? 1));
        $parts[] = $name . ' ×' . $qty;
    }
    foreach (($options['questions'] ?? []) as $question) {
        if (!is_array($question)) continue;
        $answer = $question['answer'] ?? null;
        if (is_array($answer)) {
            $answer = trim((string)($answer['name'] ?? $answer['url'] ?? ''));
        } elseif (is_bool($answer)) {
            $answer = $answer ? _('Evet') : _('Hayır');
        } else {
            $answer = trim((string)$answer);
        }
        if ($answer !== '') $parts[] = trim((string)($question['question'] ?? _('Soru'))) . ': ' . $answer;
    }
    return implode(' · ', $parts);
};

$purchaseBaseTotal = round(max(0, (float)($pricing['base_price'] ?? 0)), 2);
$purchaseDiscountTotal = round(max(0, (float)($pricing['discount_amount'] ?? 0)), 2);
$purchaseTaxTotal = round(max(0, (float)($pricing['tax_amount'] ?? 0)), 2);

$lineItems = [];
if ($isRenewal) {
    $lineItems[] = [
        'name' => $title,
        'detail' => $durationDays > 0 ? ($durationDays . ' ' . _('gün yenileme')) : _('Yenileme işlemi'),
        'amount' => $basePrice > 0 ? $basePrice : $invoiceTotal,
        'kind' => 'normal',
    ];

    if ($discountAmount > 0) {
        $lineItems[] = [
            'name' => _('İndirim'),
            'detail' => $discountLabel !== '' ? $discountLabel : _('Uygulanan indirim'),
            'amount' => -$discountAmount,
            'kind' => 'discount',
        ];
    }

    if ($taxAmount > 0) {
        $lineItems[] = [
            'name' => _('Vergi'),
            'detail' => $taxRate > 0 ? ('%' . $percent($taxRate)) : _('Vergi tutarı'),
            'amount' => $taxAmount,
            'kind' => 'normal',
        ];
    }
} elseif ($isPurchase) {
    foreach ($purchaseItems as $purchaseItem) {
        if (!is_array($purchaseItem)) continue;
        $lineItems[] = [
            'name' => trim((string)($purchaseItem['name'] ?? _('Ürün'))),
            'detail' => $purchaseDetail($purchaseItem),
            'amount' => round(max(0, (float)($purchaseItem['line_total'] ?? 0)), 2),
            'kind' => 'normal',
        ];
    }
} else {
    $creditAmount = $paymentBaseAmount > 0 ? $paymentBaseAmount : $storedCredit;
    $lineItems[] = [
        'name' => $cashName . ' ' . mvc_i18n_context('credit', 'Yükleme'),
        'detail' => _('Hesaba eklenecek bakiye'),
        'amount' => $creditAmount,
        'kind' => 'normal',
    ];
}

if ($paymentCommissionAmount > 0) {
    $lineItems[] = [
        'name' => _('Ödeme Yöntemi Ücreti'),
        'detail' => $paymentLabel,
        'amount' => $paymentCommissionAmount,
        'kind' => 'normal',
    ];
}

$pdfPath = strtok((string)($_SERVER['REQUEST_URI'] ?? ''), '?');
$pdfUrl = ($pdfPath !== '' ? $pdfPath : '') . '?id=' . $invoiceId . '&download=pdf' . ($invoiceAdminView ? '&admin=1' : '');
$canPay = $paymentStatus !== 1 && $paymentStatus !== 2;

$printLogo = $logoAbsolute;
$logoFile = __ROOT__ . $logo;
if (is_file($logoFile) && is_readable($logoFile)) {
    $extension = strtolower((string)pathinfo($logoFile, PATHINFO_EXTENSION));
    $mimeMap = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
    ];
    if (isset($mimeMap[$extension])) {
        $fileData = @file_get_contents($logoFile);
        if (is_string($fileData) && $fileData !== '') {
            $printLogo = 'data:' . $mimeMap[$extension] . ';base64,' . base64_encode($fileData);
        }
    }
}

if (!function_exists('zlRenderInvoicePaper')) {
    function zlRenderInvoicePaper(array $v, bool $document = false): string
    {
        extract($v, EXTR_SKIP);
        ob_start();
ZONELY_DRAWER_CODE,
    ],
    'value_is_renewal_is_purchase' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($isRenewal ? _('Yenileme') : ($isPurchase ? _('Satın Alma') : _('Bakiye')));
ZONELY_DRAWER_CODE,
    ],
    'value_payment_summary_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('ÖDEME ÖZETİ'));
ZONELY_DRAWER_CODE,
    ],
    'value_reference' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($reference);
ZONELY_DRAWER_CODE,
    ],
    'if_logo_src' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($logoSrc !== ''):
ZONELY_DRAWER_CODE,
    ],
    'value_logo_src' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($logoSrc);
ZONELY_DRAWER_CODE,
    ],
    'value_team_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($teamName);
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_team_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($teamName);
ZONELY_DRAWER_CODE,
    ],
    'if_site_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($siteUrl !== ''):
ZONELY_DRAWER_CODE,
    ],
    'value_site_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(preg_replace('#^https?://#', '', $siteUrl));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_operation_information' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('İşlem Bilgileri'));
ZONELY_DRAWER_CODE,
    ],
    'value_operation_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('İşlem No'));
ZONELY_DRAWER_CODE,
    ],
    'value_reference_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($reference);
ZONELY_DRAWER_CODE,
    ],
    'value_creation' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Oluşturma'));
ZONELY_DRAWER_CODE,
    ],
    'value_created_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($dateText($createdAt));
ZONELY_DRAWER_CODE,
    ],
    'value_payment' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Ödeme'));
ZONELY_DRAWER_CODE,
    ],
    'value_payment_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($paymentLabel);
ZONELY_DRAWER_CODE,
    ],
    'if_completed_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($completedAt !== ''):
ZONELY_DRAWER_CODE,
    ],
    'value_completion' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Tamamlanma'));
ZONELY_DRAWER_CODE,
    ],
    'value_completed_at' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($dateText($completedAt));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_customer_and_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Müşteri ve Durum'));
ZONELY_DRAWER_CODE,
    ],
    'value_customer' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Müşteri'));
ZONELY_DRAWER_CODE,
    ],
    'value_customer_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($customerName);
ZONELY_DRAWER_CODE,
    ],
    'if_customer_email' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($customerEmail !== ''):
ZONELY_DRAWER_CODE,
    ],
    'value_email_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('E-posta'));
ZONELY_DRAWER_CODE,
    ],
    'value_customer_email' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($customerEmail);
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Durum'));
ZONELY_DRAWER_CODE,
    ],
    'value_status_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($statusKey);
ZONELY_DRAWER_CODE,
    ],
    'value_status_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($statusLabel);
ZONELY_DRAWER_CODE,
    ],
    'value_status_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($statusDescription);
ZONELY_DRAWER_CODE,
    ],
    'value_description' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Açıklama'));
ZONELY_DRAWER_CODE,
    ],
    'value_amount_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Tutar'));
ZONELY_DRAWER_CODE,
    ],
    'loop_line_items_as_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
foreach ($lineItems as $item):
ZONELY_DRAWER_CODE,
    ],
    'value_item_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($item['name']);
ZONELY_DRAWER_CODE,
    ],
    'value_item_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($item['detail']);
ZONELY_DRAWER_CODE,
    ],
    'value_item_kind' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo ($item['kind'] ?? '') === 'discount' ? 'zl-a4-negative' : '';
ZONELY_DRAWER_CODE,
    ],
    'value_item_amount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(($item['amount'] < 0 ? '-' : '') . $money(abs($item['amount'])));
ZONELY_DRAWER_CODE,
    ],
    'end_loop_invoice_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endforeach;
ZONELY_DRAWER_CODE,
    ],
    'value_information_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Bilgilendirme'));
ZONELY_DRAWER_CODE,
    ],
    'value_is_renewal_is_purchase_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($isRenewal
                ? _('Yenileme süresi ödeme tamamlandıktan sonra mevcut süre devam ediyorsa onun üzerine, süre bittiyse ödeme anından itibaren eklenir.')
                : ($isPurchase
                    ? _('Bu özet, ödeme tamamlandığı anda teslim edilen ürünleri ve seçilen seçenekleri gösterir.')
                    : _('Ödeme onaylandığında satın alınan bakiye hesabınıza otomatik olarak eklenir.')));
ZONELY_DRAWER_CODE,
    ],
    'if_duration_days_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($durationDays > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_to_add_duration_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Eklenecek süre'));
ZONELY_DRAWER_CODE,
    ],
    'value_duration_days' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($durationDays . ' ' . _('gün'));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_is_renewal_balance_used_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($isRenewal && $balanceUsed > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_used_balance' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Kullanılan Bakiye'));
ZONELY_DRAWER_CODE,
    ],
    'value_balance_used' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($balanceUsed));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_is_renewal_shortage_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($isRenewal && $shortage > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_balance_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Yüklenecek Eksik Bakiye'));
ZONELY_DRAWER_CODE,
    ],
    'value_shortage' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($shortage));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_is_purchase_purchase_base_total_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($isPurchase && $purchaseBaseTotal > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_normal_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Normal Fiyat'));
ZONELY_DRAWER_CODE,
    ],
    'value_purchase_base_total' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($purchaseBaseTotal));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_is_purchase_purchase_discount_total_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($isPurchase && $purchaseDiscountTotal > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_total_discount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Toplam İndirim'));
ZONELY_DRAWER_CODE,
    ],
    'value_purchase_discount_total' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($purchaseDiscountTotal));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_is_purchase_purchase_tax_total_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($isPurchase && $purchaseTaxTotal > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_tax' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Vergi'));
ZONELY_DRAWER_CODE,
    ],
    'value_purchase_tax_total' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($purchaseTaxTotal));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_payment_commission_amount_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($paymentCommissionAmount > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_payment_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Ödeme Yöntemi Ücreti'));
ZONELY_DRAWER_CODE,
    ],
    'value_payment_commission_amount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($paymentCommissionAmount));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_is_renewal_is_purchase_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($isRenewal ? _('Yenileme Toplamı') : ($isPurchase ? _('Satın Alma Toplamı') : _('Ödenecek Toplam')));
ZONELY_DRAWER_CODE,
    ],
    'value_invoice_total' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($invoiceTotal));
ZONELY_DRAWER_CODE,
    ],
    'if_cashback_amount_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($cashbackAmount > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_payment_cashback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Ödeme sonrasında kazanılacak cashback'));
ZONELY_DRAWER_CODE,
    ],
    'value_cashback_amount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($cashbackAmount));
ZONELY_DRAWER_CODE,
    ],
    'if_cashback_rate_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($cashbackRate > 0):
ZONELY_DRAWER_CODE,
    ],
    'value_cashback_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($percent($cashbackRate));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_previous' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'if_document' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!$document):
ZONELY_DRAWER_CODE,
    ],
    'value_payment_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Ödeme İşlemleri'));
ZONELY_DRAWER_CODE,
    ],
    'value_can_pay' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($canPay ? _('Ödenecek Tutar') : _('İşlem Toplamı'));
ZONELY_DRAWER_CODE,
    ],
    'value_can_pay_action_amount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($money($canPay ? $actionAmount : $invoiceTotal));
ZONELY_DRAWER_CODE,
    ],
    'value_status_label_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($statusLabel);
ZONELY_DRAWER_CODE,
    ],
    'value_reference_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($reference);
ZONELY_DRAWER_CODE,
    ],
    'if_can_pay' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($canPay):
ZONELY_DRAWER_CODE,
    ],
    'value_payment_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Ödeme Yap'));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_pdf_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($pdfUrl);
ZONELY_DRAWER_CODE,
    ],
    'value_download_pdf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('PDF İndir'));
ZONELY_DRAWER_CODE,
    ],
    'value_close' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Kapat'));
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_document_only_payment_and_operation_summary_financial_document_or_invoice_instead_not_replace_required_document_seller_by_also_issued' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Bu belge yalnızca ödeme ve işlem özetidir; mali belge veya resmî fatura yerine geçmez. Gerekli resmî belge satıcı tarafından ayrıca düzenlenir.'));
ZONELY_DRAWER_CODE,
    ],
    'value_team_name_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h($teamName);
ZONELY_DRAWER_CODE,
    ],
    'prepare_fragment' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$fragment = (string)ob_get_clean();
        if ($document) {
            return '<!doctype html><html lang="tr"><head><meta charset="utf-8">'
                . '<meta name="viewport" content="width=device-width,initial-scale=1">'
                . '<title>' . $h($reference) . '</title></head>'
                . '<body style="margin:0;background:#fff">' . $fragment . '</body></html>';
        }
        return $fragment;
    }
}

$renderVars = compact(
    'h', 'money', 'percent', 'dateText', 'reference', 'isRenewal', 'isPurchase', 'teamName', 'siteUrl',
    'statusKey', 'statusLabel', 'statusDescription', 'createdAt', 'completedAt', 'paymentLabel',
    'customerName', 'customerEmail', 'lineItems', 'durationDays', 'balanceUsed', 'shortage',
    'paymentCommissionAmount', 'invoiceTotal', 'cashbackAmount', 'cashbackRate',
    'purchaseBaseTotal', 'purchaseDiscountTotal', 'purchaseTaxTotal',
    'canPay', 'actionAmount', 'pdfUrl'
);

if ((string)(get('download') ?? '') === 'pdf') {
    $renderVars['logoSrc'] = $printLogo;
    $documentHtml = zlRenderInvoicePaper($renderVars, true);

    $autoloadCandidates = [
        __ROOT__ . '/vendor/autoload.php',
        __ROOT__ . '/Files/vendor/autoload.php',
        __ROOT__ . '/Files/Libraries/vendor/autoload.php',
    ];
    foreach ($autoloadCandidates as $autoload) {
        if (is_file($autoload)) {
            require_once $autoload;
            if (class_exists('Dompdf\\Dompdf')) {
                break;
            }
        }
    }

    if (class_exists('Dompdf\\Dompdf')) {
        $options = new Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf\Dompdf($options);
        $dompdf->loadHtml($documentHtml, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($reference . '.pdf', ['Attachment' => true]);
        exit;
    }

    echo str_replace('</body>', '<script>window.addEventListener("load",function(){window.print();});</script></body>', $documentHtml);
    exit;
}

$renderVars['logoSrc'] = $logo;
$paperHtml = zlRenderInvoicePaper($renderVars, false);
ZONELY_DRAWER_CODE,
    ],
    'value_close_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $h(_('Kapat'));
ZONELY_DRAWER_CODE,
    ],
    'value_paper_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $paperHtml;
ZONELY_DRAWER_CODE,
    ],
    'if_can_pay_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if ($canPay):
ZONELY_DRAWER_CODE,
    ],
    'end_invoice_view_display' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
];
