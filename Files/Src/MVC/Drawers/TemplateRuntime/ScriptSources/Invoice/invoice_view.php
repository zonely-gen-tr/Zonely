<?php

return [
    'value_invoice_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo (int)$invoiceId;
ZONELY_DRAWER_CODE,
    ],
    'value_is_renewal' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $isRenewal ? 'true' : 'false';
ZONELY_DRAWER_CODE,
    ],
    'value_context' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
ZONELY_DRAWER_CODE,
    ],
    'value_invoice_direct_purchase_token' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo json_encode((string)($invoice['direct_purchase_token'] ?? ''));
ZONELY_DRAWER_CODE,
    ],
];
