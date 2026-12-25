<?php

return [
    'controller_url_carts_cart_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers('Carts', 'CartView');
ZONELY_DRAWER_CODE,
    ],
    'controller_url_carts_carts_user_list' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo getControllers('Carts', 'CartsUserList');
ZONELY_DRAWER_CODE,
    ],
    'value_credit_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode((string)($creditName ?? ($getSettings['cashName'] ?? 'Kredi')), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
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
    'value_active_currency_code' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode((string)($activeCurrencyCode ?? ($_COOKIE['active_currency'] ?? 'TRY')), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_DRAWER_CODE,
    ],
    'value_display_currency_symbol' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode((string)($displayCurrencySymbol ?? ($activeCurrencyCode ?? ($_COOKIE['active_currency'] ?? 'TRY'))), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_DRAWER_CODE,
    ],
    'value_settings_direct_purchase_status' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)($getSettings['directPurchaseStatus'] ?? 0) === 1 ? 'true' : 'false';
ZONELY_DRAWER_CODE,
    ],
    'value_direct_cart_key' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode((string)($directCartKey ?? (function_exists('getIP') ? getIP() : '')), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_DRAWER_CODE,
    ],
    'value_settings_cash_name' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode((string)($getSettings['cashName'] ?? _('kredi')), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
ZONELY_DRAWER_CODE,
    ],
];
