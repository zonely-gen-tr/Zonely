<?php
return function (array $__scope) {
    extract($__scope, EXTR_SKIP);
    $__config = array();
    $__config['json_manualpaymentitemsforcredit'] = mvc_script_normalize((json_encode($manualPaymentItemsForCredit ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)), true);
    $__config['directpurchaseenabled'] = mvc_script_normalize(($directPurchaseEnabled ? 'true' : 'false'), true);
    $__config['directpurchasepostactive'] = mvc_script_normalize(($directPurchasePostActive ? 'true' : 'false'), true);
    $__config['json_directpurchasepostedcontext'] = mvc_script_normalize((json_encode($directPurchasePostedContext, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)), true);
    $__config['json_currentcreditbalance'] = mvc_script_normalize((json_encode($currentCreditBalance)), true);
    $__config['json_creditcashname'] = mvc_script_normalize((json_encode($creditCashName, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    $__config['json_result_max'] = mvc_script_normalize((json_encode(max(0, (float)($getSettings['creditbonus'] ?? 0)))), true);
    $__config['json_creditminpay'] = mvc_script_normalize((json_encode($creditMinPay)), true);
    $__config['json_creditmaxpay'] = mvc_script_normalize((json_encode($creditMaxPay)), true);
    $__config['request_action'] = mvc_script_normalize(((get('action') === 'alert' && get('result') === 'success') ? 'true' : 'false'), true);
    $__config['credits_directpurchasestatuscontroller_url'] = mvc_script_normalize((json_encode(getControllers('Credits', 'DirectPurchaseStatusController'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    $__config['buys_unifiedbuy_url'] = mvc_script_normalize((json_encode(getControllers('Buys', 'UnifiedBuy'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)), true);
    $__config['json_result_content'] = mvc_script_normalize((json_encode(_("Ödeme işlemine geçmeden önce hesabınızdaki e-posta adresinin ödeme sırasında kullanacağınız adresle aynı olduğundan emin olun. E-posta adresiniz güncel değilse önce profilinizden değiştirebilirsiniz."), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)), true);
    $__config['credits_creditsaddcontroller_url'] = mvc_script_normalize((getControllers("Credits", "CreditsAddController")), false);
    $__config['credits_creditsaddcontroller_url_primary'] = mvc_script_normalize((getControllers("Credits", "CreditsAddController")), false);
    return $__config;
};
