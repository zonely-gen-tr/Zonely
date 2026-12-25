<?php
require_once __DIR__.'/../../../../I18n/Runtime.php';

return [
    'prepare_smm_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
ob_start();
ob_end_clean();
$smmMode = (($addons["smmPanel"] ?? 0) == 1);
$directCartKey = getIP();






$creditName = trim((string)($getSettings['cashName'] ?? _('Kredi')));
if ($creditName === '') {
    $creditName = _('Kredi');
}

$activeCurrencyCode = strtoupper(trim((string)($_COOKIE['active_currency'] ?? 'TRY')));
$activeCurrencyCode = preg_replace('/[^A-Z0-9_-]/', '', $activeCurrencyCode);
if ($activeCurrencyCode === '') {
    $activeCurrencyCode = 'TRY';
}

$currencySymbolMap = [
    'TRY' => '₺',
    'USD' => '$',
    'EUR' => '€',
    'GBP' => '£',
    'JPY' => '¥',
    'CNY' => '¥',
    'RUB' => '₽',
    'AZN' => '₼',
    'SAR' => '﷼',
    'AED' => 'د.إ',
    'CHF' => 'CHF',
    'CAD' => 'C$',
    'AUD' => 'A$',
];
$displayCurrencySymbol = $currencySymbolMap[$activeCurrencyCode] ?? $activeCurrencyCode;
$initialMoneyLabel = \ZonelyDisplayCurrency::format(0, $creditName);
ZONELY_DRAWER_CODE,
    ],
    'loop_cart_view_items' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
for ($i = 0; $i < 3; $i++):
ZONELY_DRAWER_CODE,
    ],
    'end_loop_cart_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endfor;
ZONELY_DRAWER_CODE,
    ],
    'if_smm_mode' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
if (!$smmMode):
ZONELY_DRAWER_CODE,
    ],
    'else_cart_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
else:
ZONELY_DRAWER_CODE,
    ],
    'end_cart_view' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
endif;
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_tertiary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'value_initial_money_label_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars($initialMoneyLabel, ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
];
