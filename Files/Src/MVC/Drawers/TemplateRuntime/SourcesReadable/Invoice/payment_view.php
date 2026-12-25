<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';

return [
    'if_payment_missing' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!$payment):
ZONELY_MVC_CODE,
    ],
    'render_payment_billing_information' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$billing = pv_json($payment['billing_information'] ?? '');
if ($billing) {
    if (!function_exists("p2_load_ZonelyBilling")) { $__p2Unit = "@boot"; require __ROOT__."/Files/Controllers/ControllersAll.php"; } \p2_load_ZonelyBilling();
    echo '<section class="payment-section"><h3 class="payment-section-title">' . pv_e(_('Fatura Bilgileri')) . '</h3>';
    echo ZonelyBilling::snapshotDetails($billing, ZonelyBilling::enabled((array)($getSettings ?? []))), '</section>';
}
ZONELY_MVC_CODE,
    ],
    'value_record_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$recordId;
ZONELY_MVC_CODE,
    ],
    'run_payment_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
goto payment_view_assets;
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'prepare_buyer_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$buyerId = (int)($payment['buyer_id'] ?? 0);
$buyerAvatar = function_exists('getUserAvatar') ? getUserAvatar($buyerId) : '/Files/Assets/img/default_avatar.png';
$buyerFrame = function_exists('getUserAvatarFrameUrl') ? (getUserAvatarFrameUrl($buyerId) ?? '') : '';
$buyerNameHtml = function_exists('getUserProfileLink') ? getUserProfileLink($buyerId) : ('#' . $buyerId);

$methodTitleRaw = trim((string)($payment['payment_title'] ?? ''));
if ($methodTitleRaw === '') $methodTitleRaw = trim((string)($payment['payment_api_name'] ?? ''));
if ($methodTitleRaw === '') $methodTitleRaw = trim((string)($payment['payment_api_raw'] ?? $payment['payment_method_raw'] ?? ''));
if ($methodTitleRaw === '') $methodTitleRaw = _('Ödeme yöntemi');

$methodTitle = pv_e($methodTitleRaw);
$apiSlug = trim((string)($payment['payment_api_raw'] ?? $payment['payment_api'] ?? ''));
$paymentType = pv_payment_type_label($payment['payment_type'] ?? ($payment['lastcredit_type'] ?? ''));

if ($source === 'invoice') {
    $statusBadge = pv_status_badge($payment['payment_status'] ?? 0, $payment['direct_purchase_status'] ?? 0);
    $renewalType = strtolower(trim((string)($context['renewal_type'] ?? $context['view'] ?? '')));
    $mode = strtolower(trim((string)($context['mode'] ?? '')));
    $isRenewal = $mode === 'renewal' || $renewalType !== '';
    $isDirectSale = !$isRenewal && in_array($mode, ['product', 'cart'], true) && !empty($purchaseItems);

    $operationTitle = trim((string)($context['title'] ?? $pricing['display_name'] ?? $pricing['product_name'] ?? ''));
    if ($operationTitle === '') {
        $operationTitle = $isRenewal
            ? pv_renewal_label($renewalType)
            : ($isDirectSale ? _('Doğrudan Satın Alma') : _('Ödeme İşlemi'));
    }

    $basePrice = round(max(0, (float)($pricing['base_price'] ?? 0)), 2);
    $discountAmount = round(max(0, (float)($pricing['discount_amount'] ?? 0)), 2);
    $discountRate = round(max(0, (float)($pricing['discount_rate'] ?? 0)), 2);
    $discountLabel = trim((string)($pricing['discount_source_label'] ?? ''));
    $netPrice = round(max(0, (float)($pricing['net_price'] ?? ($basePrice - $discountAmount))), 2);
    $taxRate = round(max(0, (float)($pricing['tax_rate'] ?? 0)), 2);
    $taxAmount = round(max(0, (float)($pricing['tax_amount'] ?? 0)), 2);
    $operationTotal = round(max(0, (float)($pricing['total_price'] ?? $context['amount'] ?? $payment['payment_base_amount'] ?? $payment['credit'] ?? 0)), 2);
    $cashbackRate = round(max(0, (float)($pricing['cashback_rate'] ?? 0)), 2);
    $cashbackAmount = round(max(0, (float)($pricing['cashback_amount'] ?? $context['cashback_amount'] ?? 0)), 2);
    $durationDays = max(0, (int)($pricing['duration_days'] ?? $context['duration_days'] ?? 0));

    $providerBase = round(max(0, (float)($payment['payment_base_amount'] ?? $context['payment_amount'] ?? 0)), 2);
    if ($providerBase <= 0) $providerBase = $operationTotal;
    $providerFee = round(max(0, (float)($payment['payment_commission_amount'] ?? $context['payment_commission_amount'] ?? 0)), 2);
    $providerTotal = round(max(0, (float)($payment['payment_total_amount'] ?? $context['payment_total_amount'] ?? 0)), 2);
    if ($providerTotal <= 0) $providerTotal = round(max(0, (float)($payment['credit'] ?? ($providerBase + $providerFee))), 2);
} else {
    $statusBadge = pv_status_badge($payment['payment_status'] ?? 0);
    $paymentPrice = round(max(0, (float)($payment['payment_price'] ?? 0)), 2);
    $paymentGain = round(max(0, (float)($payment['payment_gain'] ?? $paymentPrice)), 2);
}
ZONELY_MVC_CODE,
    ],
    'value_payment' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$payment['payment_row_id'];
ZONELY_MVC_CODE,
    ],
    'value_buyer_avatar' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($buyerAvatar);
ZONELY_MVC_CODE,
    ],
    'if_buyer_frame' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($buyerFrame !== '') :
ZONELY_MVC_CODE,
    ],
    'value_buyer_frame' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($buyerFrame);
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_buyer_name_html' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $buyerNameHtml;
ZONELY_MVC_CODE,
    ],
    'value_buyer_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $buyerId;
ZONELY_MVC_CODE,
    ],
    'value_method_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $methodTitle;
ZONELY_MVC_CODE,
    ],
    'value_api_slug' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($apiSlug ?: '-');
ZONELY_MVC_CODE,
    ],
    'value_payment_type' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($paymentType);
ZONELY_MVC_CODE,
    ],
    'if_source_invoice' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($source === 'invoice') :
ZONELY_MVC_CODE,
    ],
    'value_status_badge' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $statusBadge;
ZONELY_MVC_CODE,
    ],
    'value_payment_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_time($payment['payment_created_at'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_operation_title' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($operationTitle);
ZONELY_MVC_CODE,
    ],
    'if_base_price_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($basePrice > 0) :
ZONELY_MVC_CODE,
    ],
    'value_base_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(\ZonelyDisplayCurrency::format($basePrice, $cashName));
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_discount_amount_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($discountAmount > 0) :
ZONELY_MVC_CODE,
    ],
    'prepare_discount_text' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$discountText = '-' . \ZonelyDisplayCurrency::format($discountAmount, $cashName);
                        if ($discountRate > 0) $discountText .= ' (%' . pv_price($discountRate) . ')';
ZONELY_MVC_CODE,
    ],
    'value_discount_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($discountLabel !== '' ? $discountLabel : _('İndirim'));
ZONELY_MVC_CODE,
    ],
    'value_discount_text' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($discountText);
ZONELY_MVC_CODE,
    ],
    'value_net_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(\ZonelyDisplayCurrency::format($netPrice, $cashName));
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_tax_amount_0_tax_rate_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($taxAmount > 0 || $taxRate > 0) :
ZONELY_MVC_CODE,
    ],
    'value_tax_rate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $taxRate > 0 ? ' (%' . pv_e(pv_price($taxRate)) . ')' : '';
ZONELY_MVC_CODE,
    ],
    'value_tax_amount' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(\ZonelyDisplayCurrency::format($taxAmount, $cashName));
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_cashback_amount_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($cashbackAmount > 0) :
ZONELY_MVC_CODE,
    ],
    'prepare_cashback_text' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$cashbackText = '+' . \ZonelyDisplayCurrency::format($cashbackAmount, $cashName) . ($cashbackRate > 0 ? ' (%' . pv_price($cashbackRate) . ')' : '');
ZONELY_MVC_CODE,
    ],
    'value_cashback_text' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($cashbackText);
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'if_duration_days_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($durationDays > 0) :
ZONELY_MVC_CODE,
    ],
    'value_duration_days' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (int)$durationDays;
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_is_renewal' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isRenewal ? _('Yenileme Toplamı') : _('İşlem Tutarı');
ZONELY_MVC_CODE,
    ],
    'value_operation_total' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(\ZonelyDisplayCurrency::format($operationTotal, $cashName));
ZONELY_MVC_CODE,
    ],
    'if_is_direct_sale' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($isDirectSale) :
ZONELY_MVC_CODE,
    ],
    'loop_foreach_purchase_items_as_purchase_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($purchaseItems as $purchaseItem) :
ZONELY_MVC_CODE,
    ],
    'if_is_array_purchase_item_continue_item_quantity_max_1_int_purchase' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!is_array($purchaseItem)) continue;
                                $itemQuantity = max(1, (int)($purchaseItem['quantity'] ?? 1));
                                $itemOptions = isset($purchaseItem['purchase_options']) && is_array($purchaseItem['purchase_options'])
                                    ? $purchaseItem['purchase_options']
                                    : [];
ZONELY_MVC_CODE,
    ],
    'value_purchase_item' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($purchaseItem['name'] ?? _('Ürün'));
ZONELY_MVC_CODE,
    ],
    'value_item_quantity' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $itemQuantity;
ZONELY_MVC_CODE,
    ],
    'value_purchase_item_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(\ZonelyDisplayCurrency::format($purchaseItem['line_total'] ?? 0, $cashName));
ZONELY_MVC_CODE,
    ],
    'loop_foreach_item_options_variants_as_variant' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (($itemOptions['variants'] ?? []) as $variant) :
ZONELY_MVC_CODE,
    ],
    'if_is_array_variant_continue' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!is_array($variant)) continue;
ZONELY_MVC_CODE,
    ],
    'value_variant' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($variant['name'] ?? _('Varyant'));
ZONELY_MVC_CODE,
    ],
    'value_variant_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(pv_purchase_option_value($variant));
ZONELY_MVC_CODE,
    ],
    'if_float_variant_price_difference_0_0_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ((float)($variant['price_difference'] ?? 0) != 0.0) :
ZONELY_MVC_CODE,
    ],
    'value_variant_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo (float)$variant['price_difference'] > 0 ? '+' : '';
ZONELY_MVC_CODE,
    ],
    'value_variant_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(\ZonelyDisplayCurrency::format($variant['price_difference'], $cashName));
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_payment_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_item_options_extras_as_extra' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (($itemOptions['extras'] ?? []) as $extra) :
ZONELY_MVC_CODE,
    ],
    'if_is_array_extra_continue' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!is_array($extra)) continue;
ZONELY_MVC_CODE,
    ],
    'value_extra' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($extra['name'] ?? _('Ekstra Hizmet'));
ZONELY_MVC_CODE,
    ],
    'value_extra_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo max(1, (int)($extra['quantity'] ?? 1));
ZONELY_MVC_CODE,
    ],
    'value_extra_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(\ZonelyDisplayCurrency::format($extra['line_total'] ?? 0, $cashName));
ZONELY_MVC_CODE,
    ],
    'end_loop_payment_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'loop_foreach_item_options_questions_as_question' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach (($itemOptions['questions'] ?? []) as $question) :
ZONELY_MVC_CODE,
    ],
    'if_is_array_question_continue_answer_info_pv_purchase_answer_questio' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (!is_array($question)) continue;
                                        $answerInfo = pv_purchase_answer($question['answer'] ?? null);
ZONELY_MVC_CODE,
    ],
    'value_question' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($question['question'] ?? _('Soru'));
ZONELY_MVC_CODE,
    ],
    'if_answer_info_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($answerInfo['url'] !== '') :
ZONELY_MVC_CODE,
    ],
    'value_answer_info' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($answerInfo['url']);
ZONELY_MVC_CODE,
    ],
    'value_answer_info_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($answerInfo['text']);
ZONELY_MVC_CODE,
    ],
    'else_payment_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'value_answer_info_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo nl2br(pv_e($answerInfo['text']));
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'end_loop_payment_view_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_loop_payment_view_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_provider_base' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(pv_price($providerBase) . ' ₺');
ZONELY_MVC_CODE,
    ],
    'if_provider_fee_0' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($providerFee > 0) :
ZONELY_MVC_CODE,
    ],
    'value_provider_fee' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(pv_price($providerFee) . ' ₺');
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_provider_total' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e(pv_price($providerTotal) . ' ₺');
ZONELY_MVC_CODE,
    ],
    'value_payment_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($payment['payment_method_raw'] ?? '-');
ZONELY_MVC_CODE,
    ],
    'else_payment_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else :
ZONELY_MVC_CODE,
    ],
    'value_status_badge_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $statusBadge;
ZONELY_MVC_CODE,
    ],
    'value_payment_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_time($payment['payment_created_at'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_payment_price' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_price($paymentPrice);
ZONELY_MVC_CODE,
    ],
    'value_payment_gain' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_price($paymentGain);
ZONELY_MVC_CODE,
    ],
    'value_cash_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($cashName);
ZONELY_MVC_CODE,
    ],
    'end_if_payment_view_next' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
    'value_payment_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($payment['buyer_email'] ?? '-');
ZONELY_MVC_CODE,
    ],
    'value_payment_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($payment['buyer_phone'] ?: '-');
ZONELY_MVC_CODE,
    ],
    'value_payment_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($payment['buyer_tcno'] ?: '-');
ZONELY_MVC_CODE,
    ],
    'value_payment_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($payment['buyer_created_ip'] ?: '-');
ZONELY_MVC_CODE,
    ],
    'value_cash_name_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($cashName);
ZONELY_MVC_CODE,
    ],
    'value_payment_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_price((float)($payment['buyer_credit'] ?? 0));
ZONELY_MVC_CODE,
    ],
    'value_payment_summary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_time($payment['buyer_lastlogin'] ?? '');
ZONELY_MVC_CODE,
    ],
    'value_payment_current' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo pv_e($payment['buyer_address'] ?: '-');
ZONELY_MVC_CODE,
    ],
    'run_payment_view_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
payment_view_assets:
ZONELY_MVC_CODE,
    ],
];
